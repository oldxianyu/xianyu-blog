<?php
/**
 * Plugin Name: B2 Media Offload (Xianyu)
 * Description: 自动将 WordPress 媒体库同步至 Backblaze B2 (S3 兼容 API) 并重写为自定义加速域名直链，内置可视化管理面板与 B2 实时图床画廊（支持浏览 Obsidian_img 与 wp-media）。
 * Version: 1.2.0
 * Author: Xianyu
 */

if (!defined('ABSPATH')) {
    exit;
}

class Xianyu_B2_Media_Offload {
    const OPTION_KEY = 'b2_media_offload_settings';
    const META_FLAG  = '_b2_offloaded';
    const NONCE_ACT  = 'b2_media_offload_ajax';

    private static $instance = null;

    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_filter('wp_handle_upload', array($this, 'on_handle_upload'), 20, 2);
        add_filter('wp_generate_attachment_metadata', array($this, 'on_generate_metadata'), 20, 2);
        add_filter('wp_get_attachment_url', array($this, 'filter_attachment_url'), 20, 2);
        add_filter('wp_calculate_image_srcset', array($this, 'filter_image_srcset'), 20, 5);
        add_action('delete_attachment', array($this, 'on_delete_attachment'), 20, 1);

        add_action('admin_menu', array($this, 'register_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_ajax_b2_media_test_connection', array($this, 'ajax_test_connection'));
        add_action('wp_ajax_b2_media_sync_all', array($this, 'ajax_sync_all'));
    }

    public function get_settings() {
        $defaults = array(
            'enabled'         => 1,
            'endpoint'        => 'https://s3.us-west-004.backblazeb2.com',
            'region'          => 'us-west-004',
            'bucket'          => '',
            'prefix'          => 'wp-media',
            'obsidian_prefix' => 'Obsidian_img',
            'public_base'     => '',
            'access_key'      => '',
            'secret_key'      => '',
            'delete_local'    => 0,
        );
        $saved = get_option(self::OPTION_KEY, array());
        if (!is_array($saved)) {
            $saved = array();
        }
        return wp_parse_args($saved, $defaults);
    }

    public function is_ready($cfg = null) {
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        return !empty($cfg['enabled'])
            && !empty($cfg['endpoint'])
            && !empty($cfg['region'])
            && !empty($cfg['bucket'])
            && !empty($cfg['access_key'])
            && !empty($cfg['secret_key']);
    }

    public function get_public_base_url($cfg = null) {
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        if (!empty($cfg['public_base'])) {
            return rtrim($cfg['public_base'], '/');
        }
        $endpoint = rtrim($cfg['endpoint'], '/');
        $host = preg_replace('#^https?://#i', '', $endpoint);
        return 'https://' . $cfg['bucket'] . '.' . $host;
    }

    public function build_object_key($relative_upload_path, $cfg = null) {
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        $rel = ltrim(str_replace('\\', '/', $relative_upload_path), '/');
        $prefix = trim((string) $cfg['prefix'], '/');
        return $prefix !== '' ? ($prefix . '/' . $rel) : $rel;
    }

    private function encode_s3_path($path) {
        $segments = explode('/', ltrim($path, '/'));
        $encoded = array_map('rawurlencode', $segments);
        return '/' . implode('/', $encoded);
    }

    /**
     * 使用 AWS Signature V4 签名向 Backblaze B2 S3 兼容接口发起 PUT / DELETE / GET 请求
     */
    public function s3_request($method, $object_key, $body = '', $content_type = 'application/octet-stream', $cfg = null, $query_params = array()) {
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        if (!$this->is_ready($cfg)) {
            return new WP_Error('b2_not_configured', 'B2 Media Offload is not configured.');
        }

        $endpoint = rtrim($cfg['endpoint'], '/');
        $host     = preg_replace('#^https?://#i', '', $endpoint);
        $region   = $cfg['region'];
        $bucket   = $cfg['bucket'];
        $ak       = $cfg['access_key'];
        $sk       = $cfg['secret_key'];

        $path_str      = ($object_key !== '') ? ($bucket . '/' . ltrim($object_key, '/')) : $bucket;
        $canonical_uri = $this->encode_s3_path($path_str);

        $canonical_query = '';
        if (!empty($query_params) && is_array($query_params)) {
            ksort($query_params);
            $parts = array();
            foreach ($query_params as $k => $v) {
                $parts[] = rawurlencode((string) $k) . '=' . rawurlencode((string) $v);
            }
            $canonical_query = implode('&', $parts);
        }

        $amz_date     = gmdate('Ymd\THis\Z');
        $date_stamp   = gmdate('Ymd');
        $payload_hash = hash('sha256', ($method === 'PUT') ? $body : '');

        $canonical_headers = "host:{$host}\n"
            . "x-amz-content-sha256:{$payload_hash}\n"
            . "x-amz-date:{$amz_date}\n";
        $signed_headers = 'host;x-amz-content-sha256;x-amz-date';

        $canonical_request = "{$method}\n{$canonical_uri}\n{$canonical_query}\n{$canonical_headers}\n{$signed_headers}\n{$payload_hash}";
        $algorithm         = 'AWS4-HMAC-SHA256';
        $credential_scope  = "{$date_stamp}/{$region}/s3/aws4_request";
        $string_to_sign    = "{$algorithm}\n{$amz_date}\n{$credential_scope}\n" . hash('sha256', $canonical_request);

        $k_date    = hash_hmac('sha256', $date_stamp, 'AWS4' . $sk, true);
        $k_region  = hash_hmac('sha256', $region, $k_date, true);
        $k_service = hash_hmac('sha256', 's3', $k_region, true);
        $k_signing = hash_hmac('sha256', 'aws4_request', $k_service, true);
        $signature = hash_hmac('sha256', $string_to_sign, $k_signing);

        $auth_header = "{$algorithm} Credential={$ak}/{$credential_scope}, SignedHeaders={$signed_headers}, Signature={$signature}";

        $headers = array(
            'x-amz-date'           => $amz_date,
            'x-amz-content-sha256' => $payload_hash,
            'Authorization'        => $auth_header,
        );
        if ($method === 'PUT') {
            $headers['Content-Type']  = $content_type ?: 'application/octet-stream';
            $headers['Cache-Control'] = 'public, max-age=31536000';
        }

        $url = $endpoint . $canonical_uri . ($canonical_query !== '' ? ('?' . $canonical_query) : '');
        $response = wp_remote_request($url, array(
            'method'  => $method,
            'timeout' => 30,
            'headers' => $headers,
            'body'    => ($method === 'PUT') ? $body : null,
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $code = (int) wp_remote_retrieve_response_code($response);
        if ($code < 200 || $code >= 300) {
            return new WP_Error('b2_http_error', 'B2 S3 HTTP ' . $code . ': ' . wp_remote_retrieve_body($response));
        }

        return ($method === 'GET') ? wp_remote_retrieve_body($response) : true;
    }

    /**
     * 通过 S3 ListObjectsV2 列出 B2 指定前缀下的文件对象
     */
    public function list_b2_objects($prefix, $max_keys = 120, $cfg = null) {
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        if (!$this->is_ready($cfg)) {
            return array();
        }

        $clean_prefix = trim((string) $prefix, '/');
        $query = array(
            'list-type' => '2',
            'max-keys'  => (string) max(1, min(200, (int) $max_keys)),
        );
        if ($clean_prefix !== '') {
            $query['prefix'] = $clean_prefix . '/';
        }

        $xml_body = $this->s3_request('GET', '', '', '', $cfg, $query);
        if (is_wp_error($xml_body) || !is_string($xml_body) || $xml_body === '') {
            return array();
        }

        $prev = libxml_use_internal_errors(true);
        $xml  = simplexml_load_string($xml_body);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        if (!$xml || empty($xml->Contents)) {
            return array();
        }

        $pub_base = $this->get_public_base_url($cfg);
        $items    = array();
        $img_exts = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'avif', 'bmp');

        foreach ($xml->Contents as $obj) {
            $key  = (string) $obj->Key;
            $size = (int) $obj->Size;
            $mod  = (string) $obj->LastModified;
            if ($key === '' || substr($key, -1) === '/') {
                continue;
            }
            $base = basename($key);
            $ext  = strtolower(pathinfo($base, PATHINFO_EXTENSION));
            $ts   = $mod ? strtotime($mod) : 0;

            $items[] = array(
                'key'       => $key,
                'name'      => $base,
                'url'       => $pub_base . $this->encode_s3_path($key),
                'size'      => $size,
                'size_text' => size_format($size, 1),
                'ts'        => $ts,
                'date'      => $ts ? wp_date('Y-m-d H:i', $ts) : '—',
                'is_image'  => in_array($ext, $img_exts, true),
                'ext'       => strtoupper($ext ?: 'FILE'),
                'source'    => $clean_prefix ?: 'root',
            );
        }

        // 最新上传排前面
        usort($items, function ($a, $b) {
            return $b['ts'] <=> $a['ts'];
        });

        return $items;
    }

    public function upload_local_file($local_file, $relative_path, $mime_type = '') {
        if (!is_readable($local_file)) {
            return new WP_Error('b2_file_unreadable', 'Local file not readable: ' . $local_file);
        }
        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg)) {
            return false;
        }
        $body = file_get_contents($local_file);
        if ($body === false) {
            return new WP_Error('b2_file_read_failed', 'Failed to read file: ' . $local_file);
        }
        if ($mime_type === '') {
            $ft = wp_check_filetype($local_file);
            $mime_type = !empty($ft['type']) ? $ft['type'] : 'application/octet-stream';
        }
        $key = $this->build_object_key($relative_path, $cfg);
        return $this->s3_request('PUT', $key, $body, $mime_type, $cfg);
    }

    public function on_handle_upload($upload, $context = '') {
        if (!is_array($upload) || !empty($upload['error']) || empty($upload['file'])) {
            return $upload;
        }
        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg)) {
            return $upload;
        }

        $uploads = wp_get_upload_dir();
        $basedir = rtrim(str_replace('\\', '/', $uploads['basedir']), '/');
        $file    = str_replace('\\', '/', $upload['file']);
        if (strpos($file, $basedir . '/') !== 0) {
            return $upload;
        }

        $relative = substr($file, strlen($basedir) + 1);
        $mime     = !empty($upload['type']) ? $upload['type'] : '';
        $res      = $this->upload_local_file($upload['file'], $relative, $mime);

        if (!is_wp_error($res) && $res === true) {
            $key = $this->build_object_key($relative, $cfg);
            $upload['url'] = $this->get_public_base_url($cfg) . $this->encode_s3_path($key);
        }

        return $upload;
    }

    public function on_generate_metadata($metadata, $attachment_id) {
        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg)) {
            return $metadata;
        }

        $uploads = wp_get_upload_dir();
        $basedir = rtrim($uploads['basedir'], '/\\');
        $attached_file = get_post_meta($attachment_id, '_wp_attached_file', true);
        if (empty($attached_file)) {
            return $metadata;
        }

        $relative_main = ltrim(str_replace('\\', '/', $attached_file), '/');
        $local_main    = $basedir . '/' . $relative_main;
        $uploaded_ok   = false;

        if (is_readable($local_main)) {
            $res = $this->upload_local_file($local_main, $relative_main);
            if ($res === true) {
                $uploaded_ok = true;
            }
        }

        if (!empty($metadata['sizes']) && is_array($metadata['sizes'])) {
            $subdir = dirname($relative_main);
            if ($subdir === '.' || $subdir === '/') {
                $subdir = '';
            }
            foreach ($metadata['sizes'] as $size_info) {
                if (empty($size_info['file'])) {
                    continue;
                }
                $rel_thumb   = ($subdir !== '' ? $subdir . '/' : '') . $size_info['file'];
                $local_thumb = $basedir . '/' . $rel_thumb;
                if (is_readable($local_thumb)) {
                    $mime = !empty($size_info['mime-type']) ? $size_info['mime-type'] : '';
                    $this->upload_local_file($local_thumb, $rel_thumb, $mime);
                }
            }
        }

        if ($uploaded_ok) {
            update_post_meta($attachment_id, self::META_FLAG, '1');
            if (!empty($cfg['delete_local']) && is_writable($local_main)) {
                @unlink($local_main);
            }
        }

        return $metadata;
    }

    public function filter_attachment_url($url, $attachment_id) {
        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg)) {
            return $url;
        }
        if (get_post_meta($attachment_id, self::META_FLAG, true) !== '1') {
            return $url;
        }
        $attached_file = get_post_meta($attachment_id, '_wp_attached_file', true);
        if (empty($attached_file)) {
            return $url;
        }
        $key = $this->build_object_key($attached_file, $cfg);
        return $this->get_public_base_url($cfg) . $this->encode_s3_path($key);
    }

    public function filter_image_srcset($sources, $size_array, $image_src, $image_meta, $attachment_id) {
        if (!is_array($sources) || empty($sources)) {
            return $sources;
        }
        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg) || get_post_meta($attachment_id, self::META_FLAG, true) !== '1') {
            return $sources;
        }
        $uploads = wp_get_upload_dir();
        $baseurl = rtrim($uploads['baseurl'], '/');

        foreach ($sources as $width => $source) {
            if (!empty($source['url']) && strpos($source['url'], $baseurl . '/') === 0) {
                $rel = substr($source['url'], strlen($baseurl) + 1);
                $key = $this->build_object_key($rel, $cfg);
                $sources[$width]['url'] = $this->get_public_base_url($cfg) . $this->encode_s3_path($key);
            }
        }
        return $sources;
    }

    public function on_delete_attachment($attachment_id) {
        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg) || get_post_meta($attachment_id, self::META_FLAG, true) !== '1') {
            return;
        }
        $attached_file = get_post_meta($attachment_id, '_wp_attached_file', true);
        if (!empty($attached_file)) {
            $this->s3_request('DELETE', $this->build_object_key($attached_file, $cfg), '', '', $cfg);
        }
        $metadata = wp_get_attachment_metadata($attachment_id);
        if (!empty($metadata['sizes']) && is_array($metadata['sizes']) && !empty($attached_file)) {
            $subdir = dirname(str_replace('\\', '/', $attached_file));
            if ($subdir === '.' || $subdir === '/') {
                $subdir = '';
            }
            foreach ($metadata['sizes'] as $size_info) {
                if (empty($size_info['file'])) {
                    continue;
                }
                $rel_thumb = ($subdir !== '' ? $subdir . '/' : '') . $size_info['file'];
                $this->s3_request('DELETE', $this->build_object_key($rel_thumb, $cfg), '', '', $cfg);
            }
        }
    }

    /* =========================================================================
     * AJAX 可视化交互接口：连通性测试 & 存量一键同步
     * ========================================================================= */
    public function ajax_test_connection() {
        check_ajax_referer(self::NONCE_ACT, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => '权限不足'));
        }

        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg)) {
            wp_send_json_error(array('message' => 'B2 配置未完整或未启用'));
        }

        $t0 = microtime(true);
        $test_key = $this->build_object_key('_dashboard_ping_' . time() . '.txt', $cfg);
        $put = $this->s3_request('PUT', $test_key, 'b2-dashboard-ok', 'text/plain', $cfg);
        if (is_wp_error($put)) {
            wp_send_json_error(array('message' => '上传失败：' . $put->get_error_message()));
        }

        $pub_url = $this->get_public_base_url($cfg) . $this->encode_s3_path($test_key);
        $get = wp_remote_get($pub_url, array('timeout' => 15));
        $get_code = is_wp_error($get) ? 0 : (int) wp_remote_retrieve_response_code($get);

        $this->s3_request('DELETE', $test_key, '', '', $cfg);
        $elapsed_ms = (int) round((microtime(true) - $t0) * 1000);

        if ($get_code !== 200) {
            wp_send_json_error(array(
                'message' => "上传成功，但公开直链（{$pub_url}）返回 HTTP {$get_code}（耗时 {$elapsed_ms} ms）",
            ));
        }

        wp_send_json_success(array(
            'message' => "B2 上传、自定义域名公开直链（HTTP 200）与删除全链路正常！往返耗时 {$elapsed_ms} ms",
        ));
    }

    public function ajax_sync_all() {
        check_ajax_referer(self::NONCE_ACT, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => '权限不足'));
        }

        $cfg = $this->get_settings();
        if (!$this->is_ready($cfg)) {
            wp_send_json_error(array('message' => 'B2 配置未完整或未启用'));
        }

        $attachments = get_posts(array(
            'post_type'      => 'attachment',
            'post_status'    => 'inherit',
            'posts_per_page' => -1,
        ));

        $synced = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($attachments as $att) {
            if (get_post_meta($att->ID, self::META_FLAG, true) === '1') {
                $skipped++;
                continue;
            }
            $meta = wp_get_attachment_metadata($att->ID);
            $this->on_generate_metadata(is_array($meta) ? $meta : array(), $att->ID);
            if (get_post_meta($att->ID, self::META_FLAG, true) === '1') {
                $synced++;
            } else {
                $failed++;
            }
        }

        wp_send_json_success(array(
            'message' => "同步完成：新上传 {$synced} 个，已跳过 {$skipped} 个，失败 {$failed} 个。",
            'synced'  => $synced,
            'skipped' => $skipped,
            'failed'  => $failed,
        ));
    }

    /* =========================================================================
     * WordPress 后台可视化控制台（支持浏览 Obsidian_img + wp-media）
     * ========================================================================= */
    public function register_admin_menu() {
        add_options_page(
            'B2 媒体图床控制台',
            'B2 媒体图床',
            'manage_options',
            'b2-media-offload',
            array($this, 'render_settings_page')
        );
    }

    public function register_settings() {
        register_setting('b2_media_offload_group', self::OPTION_KEY, array($this, 'sanitize_settings'));
    }

    public function sanitize_settings($input) {
        $old = $this->get_settings();
        $out = array();
        $out['enabled']         = !empty($input['enabled']) ? 1 : 0;
        $out['endpoint']        = esc_url_raw(trim($input['endpoint'] ?? $old['endpoint']));
        $out['region']          = sanitize_text_field(trim($input['region'] ?? $old['region']));
        $out['bucket']          = sanitize_text_field(trim($input['bucket'] ?? $old['bucket']));
        $out['prefix']          = trim(sanitize_text_field($input['prefix'] ?? $old['prefix']), '/');
        $out['obsidian_prefix'] = trim(sanitize_text_field($input['obsidian_prefix'] ?? $old['obsidian_prefix']), '/');
        $out['public_base']     = esc_url_raw(trim($input['public_base'] ?? $old['public_base']));
        $out['access_key']      = sanitize_text_field(trim($input['access_key'] ?? $old['access_key']));
        $new_secret             = trim((string) ($input['secret_key'] ?? ''));
        $out['secret_key']      = ($new_secret !== '') ? $new_secret : $old['secret_key'];
        $out['delete_local']    = !empty($input['delete_local']) ? 1 : 0;
        return $out;
    }

    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        $cfg   = $this->get_settings();
        $ready = $this->is_ready($cfg);
        $nonce = wp_create_nonce(self::NONCE_ACT);

        $wp_prefix  = trim((string) $cfg['prefix'], '/');
        $obs_prefix = trim((string) $cfg['obsidian_prefix'], '/');

        $obs_items = $ready && $obs_prefix !== '' ? $this->list_b2_objects($obs_prefix, 100, $cfg) : array();
        $wp_items  = $ready && $wp_prefix !== '' ? $this->list_b2_objects($wp_prefix, 100, $cfg) : array();
        $all_items = array_merge($obs_items, $wp_items);
        usort($all_items, function ($a, $b) {
            return $b['ts'] <=> $a['ts'];
        });

        $total_bytes = 0;
        foreach ($all_items as $it) {
            $total_bytes += (int) $it['size'];
        }
        ?>
        <style>
            .b2-dash { max-width: 1160px; margin-top: 16px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
            .b2-hero {
                background: linear-gradient(135deg, #071631 0%, #0d2550 55%, #0a1b3d 100%);
                color: #f0f7ff; border-radius: 16px; padding: 22px 26px; margin-bottom: 18px;
                display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;
                box-shadow: 0 12px 30px -12px rgba(7, 22, 49, 0.55);
            }
            .b2-hero h1 { color: #f0f7ff; margin: 0 0 6px; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
            .b2-hero p { margin: 0; color: #9bb0cc; font-size: 13px; }
            .b2-hero code { background: rgba(56, 189, 248, 0.16); color: #bae6fd; padding: 2px 6px; border-radius: 6px; }
            .b2-pill { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
            .b2-pill.ok { background: rgba(45, 212, 191, 0.16); color: #5eead4; border: 1px solid rgba(45, 212, 191, 0.35); }
            .b2-pill.off { background: rgba(248, 113, 113, 0.16); color: #fca5a5; border: 1px solid rgba(248, 113, 113, 0.35); }
            .b2-actions { display: flex; gap: 10px; flex-wrap: wrap; }
            .b2-btn {
                border: 1px solid rgba(125, 211, 252, 0.35); background: rgba(14, 165, 233, 0.18); color: #e0f2fe;
                padding: 9px 15px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;
                transition: all 0.2s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
            }
            .b2-btn:hover { background: rgba(14, 165, 233, 0.34); color: #fff; }
            .b2-btn.primary { background: linear-gradient(135deg, #0284c7, #38bdf8); border-color: transparent; color: #fff; }
            .b2-btn:disabled { opacity: 0.6; cursor: wait; }

            .b2-notice-bar { display: none; padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
            .b2-notice-bar.show { display: block; }
            .b2-notice-bar.ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
            .b2-notice-bar.err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

            .b2-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
            .b2-stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
            .b2-stat-label { font-size: 12px; color: #64748b; margin-bottom: 6px; font-weight: 500; }
            .b2-stat-val { font-size: 24px; font-weight: 700; color: #0f172a; line-height: 1.2; }
            .b2-stat-sub { font-size: 11.5px; color: #64748b; margin-top: 6px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }

            .b2-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px; margin-bottom: 18px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
            .b2-panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 12px; flex-wrap: wrap; }
            .b2-panel-head h2 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }

            .b2-tabs { display: inline-flex; gap: 6px; background: #f1f5f9; padding: 4px; border-radius: 10px; }
            .b2-tab {
                border: none; background: transparent; color: #475569; padding: 6px 12px; border-radius: 8px;
                font-size: 12.5px; font-weight: 600; cursor: pointer; transition: all 0.18s ease;
            }
            .b2-tab.active { background: #fff; color: #0284c7; box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08); }

            .b2-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
            .b2-item {
                border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; background: #f8fafc;
                display: flex; flex-direction: column; transition: transform 0.18s ease, box-shadow 0.18s ease;
            }
            .b2-item.hidden { display: none; }
            .b2-item:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.14); }
            .b2-thumb {
                height: 138px; background: #0f172a; display: flex; align-items: center; justify-content: center;
                position: relative; overflow: hidden;
            }
            .b2-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
            .b2-thumb-file { color: #7dd3fc; font-size: 12px; font-family: monospace; padding: 6px 10px; border: 1px dashed rgba(125,211,252,0.4); border-radius: 8px; }
            .b2-item-badge {
                position: absolute; top: 8px; right: 8px; padding: 2px 8px; border-radius: 999px;
                font-size: 10.5px; font-weight: 600; backdrop-filter: blur(6px);
            }
            .b2-item-badge.obs { background: rgba(124, 58, 237, 0.88); color: #fff; }
            .b2-item-badge.wp { background: rgba(14, 165, 233, 0.88); color: #fff; }
            .b2-item-body { padding: 10px 12px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
            .b2-item-title { font-size: 12.5px; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .b2-item-meta { font-size: 11px; color: #64748b; display: flex; justify-content: space-between; }
            .b2-item-btns { display: flex; gap: 5px; margin-top: auto; padding-top: 4px; }
            .b2-mini-btn {
                flex: 1; text-align: center; padding: 5px 6px; font-size: 11px; font-weight: 600;
                border-radius: 7px; border: 1px solid #cbd5e1; background: #fff; color: #334155;
                cursor: pointer; text-decoration: none;
            }
            .b2-mini-btn:hover { border-color: #0284c7; color: #0284c7; background: #f0f9ff; }
            .b2-empty { text-align: center; padding: 34px 16px; color: #64748b; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; font-size: 13.5px; }
            @media (max-width: 900px) { .b2-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        </style>

        <div class="wrap b2-dash">
            <div class="b2-hero">
                <div>
                    <h1>
                        <span>Backblaze B2 媒体图床控制台</span>
                        <span class="b2-pill <?php echo $ready ? 'ok' : 'off'; ?>">
                            <?php echo $ready ? '● 已连接并启用' : '● 未启用或配置不完整'; ?>
                        </span>
                    </h1>
                    <p>存储桶：<code><?php echo esc_html($cfg['bucket'] ?: '未设置'); ?></code> · 区域：<code><?php echo esc_html($cfg['region']); ?></code> · 加速域名：<code><?php echo esc_html($this->get_public_base_url($cfg)); ?></code></p>
                </div>
                <div class="b2-actions">
                    <button type="button" class="b2-btn" id="b2-btn-test">测试 B2 连通性</button>
                    <button type="button" class="b2-btn primary" id="b2-btn-sync">一键同步 WP 存量媒体</button>
                    <a class="b2-btn" href="<?php echo esc_url(admin_url('media-new.php')); ?>">上传新媒体</a>
                </div>
            </div>

            <div class="b2-notice-bar" id="b2-notice-bar"></div>

            <div class="b2-stats">
                <div class="b2-stat-card">
                    <div class="b2-stat-label">B2 图床文件总数</div>
                    <div class="b2-stat-val"><?php echo count($all_items); ?></div>
                    <div class="b2-stat-sub">实时拉取自 xianyub2</div>
                </div>
                <div class="b2-stat-card">
                    <div class="b2-stat-label">Obsidian 图床图片</div>
                    <div class="b2-stat-val"><?php echo count($obs_items); ?></div>
                    <div class="b2-stat-sub">/<?php echo esc_html($obs_prefix); ?>/（共享复用）</div>
                </div>
                <div class="b2-stat-card">
                    <div class="b2-stat-label">WordPress 托管媒体</div>
                    <div class="b2-stat-val"><?php echo count($wp_items); ?></div>
                    <div class="b2-stat-sub">/<?php echo esc_html($wp_prefix); ?>/</div>
                </div>
                <div class="b2-stat-card">
                    <div class="b2-stat-label">当前列表总占用</div>
                    <div class="b2-stat-val"><?php echo esc_html($total_bytes > 0 ? size_format($total_bytes, 1) : '0 B'); ?></div>
                    <div class="b2-stat-sub">B2 免费额度：10 GB</div>
                </div>
            </div>

            <div class="b2-panel">
                <div class="b2-panel-head">
                    <h2>B2 实时图床画廊（共享复用中心）</h2>
                    <div class="b2-tabs" role="tablist">
                        <button type="button" class="b2-tab active" data-filter="all">全部 (<?php echo count($all_items); ?>)</button>
                        <button type="button" class="b2-tab" data-filter="obs">Obsidian 图床 (<?php echo count($obs_items); ?>)</button>
                        <button type="button" class="b2-tab" data-filter="wp">WordPress 媒体 (<?php echo count($wp_items); ?>)</button>
                    </div>
                </div>
                <?php if (empty($all_items)) : ?>
                    <div class="b2-empty">
                        当前 <code><?php echo esc_html($obs_prefix); ?>/</code> 与 <code><?php echo esc_html($wp_prefix); ?>/</code> 目录下暂无文件。
                    </div>
                <?php else : ?>
                    <div class="b2-gallery" id="b2-gallery-grid">
                        <?php foreach ($all_items as $it) :
                            $cat = ($it['source'] === $obs_prefix) ? 'obs' : 'wp';
                        ?>
                            <div class="b2-item" data-cat="<?php echo esc_attr($cat); ?>">
                                <div class="b2-thumb">
                                    <?php if ($it['is_image']) : ?>
                                        <img src="<?php echo esc_url($it['url']); ?>" alt="<?php echo esc_attr($it['name']); ?>" loading="lazy" />
                                    <?php else : ?>
                                        <span class="b2-thumb-file"><?php echo esc_html($it['ext']); ?></span>
                                    <?php endif; ?>
                                    <span class="b2-item-badge <?php echo esc_attr($cat); ?>">
                                        <?php echo ($cat === 'obs') ? 'Obsidian' : 'WordPress'; ?>
                                    </span>
                                </div>
                                <div class="b2-item-body">
                                    <div class="b2-item-title" title="<?php echo esc_attr($it['key']); ?>"><?php echo esc_html($it['name']); ?></div>
                                    <div class="b2-item-meta">
                                        <span><?php echo esc_html($it['size_text']); ?></span>
                                        <span><?php echo esc_html($it['date']); ?></span>
                                    </div>
                                    <div class="b2-item-btns">
                                        <button type="button" class="b2-mini-btn b2-copy-btn" data-copy="<?php echo esc_url($it['url']); ?>">复制链接</button>
                                        <button type="button" class="b2-mini-btn b2-copy-btn" data-copy="<?php echo esc_attr('![](' . $it['url'] . ')'); ?>">复制 MD</button>
                                        <a class="b2-mini-btn" href="<?php echo esc_url($it['url']); ?>" target="_blank" rel="noopener">查看</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="b2-panel">
                <div class="b2-panel-head">
                    <h2>连接与存储参数配置</h2>
                </div>
                <form method="post" action="options.php">
                    <?php settings_fields('b2_media_offload_group'); ?>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">启用 B2 图床</th>
                            <td><label><input type="checkbox" name="<?php echo self::OPTION_KEY; ?>[enabled]" value="1" <?php checked(1, $cfg['enabled']); ?> /> 自动上传新媒体并输出 B2 外链</label></td>
                        </tr>
                        <tr>
                            <th scope="row">S3 Endpoint</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[endpoint]" value="<?php echo esc_attr($cfg['endpoint']); ?>" /></td>
                        </tr>
                        <tr>
                            <th scope="row">Region</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[region]" value="<?php echo esc_attr($cfg['region']); ?>" /></td>
                        </tr>
                        <tr>
                            <th scope="row">Bucket 名称</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[bucket]" value="<?php echo esc_attr($cfg['bucket']); ?>" /></td>
                        </tr>
                        <tr>
                            <th scope="row">WordPress 上传目录前缀</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[prefix]" value="<?php echo esc_attr($cfg['prefix']); ?>" /></td>
                        </tr>
                        <tr>
                            <th scope="row">Obsidian 共享图床目录</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[obsidian_prefix]" value="<?php echo esc_attr($cfg['obsidian_prefix']); ?>" /><p class="description">用于画廊直接读取你 Obsidian Image Upload Toolkit 上传的图片。</p></td>
                        </tr>
                        <tr>
                            <th scope="row">公开访问前缀 URL</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[public_base]" value="<?php echo esc_attr($cfg['public_base']); ?>" placeholder="https://b2.502211.xyz/file/xianyub2" /></td>
                        </tr>
                        <tr>
                            <th scope="row">Access Key ID</th>
                            <td><input type="text" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[access_key]" value="<?php echo esc_attr($cfg['access_key']); ?>" /></td>
                        </tr>
                        <tr>
                            <th scope="row">Secret Access Key</th>
                            <td><input type="password" class="regular-text" name="<?php echo self::OPTION_KEY; ?>[secret_key]" value="" placeholder="<?php echo !empty($cfg['secret_key']) ? '已保存（留空则保持不变）' : '请输入 Secret Access Key'; ?>" /></td>
                        </tr>
                        <tr>
                            <th scope="row">删除本地原图</th>
                            <td><label><input type="checkbox" name="<?php echo self::OPTION_KEY; ?>[delete_local]" value="1" <?php checked(1, $cfg['delete_local']); ?> /> 上传至 B2 成功后删除服务器本地文件（建议默认关闭）</label></td>
                        </tr>
                    </table>
                    <?php submit_button('保存 B2 图床配置'); ?>
                </form>
            </div>
        </div>

        <script>
        (function() {
            const ajaxUrl = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
            const nonce   = <?php echo wp_json_encode($nonce); ?>;
            const bar     = document.getElementById('b2-notice-bar');
            const testBtn = document.getElementById('b2-btn-test');
            const syncBtn = document.getElementById('b2-btn-sync');

            function showNotice(msg, isOk) {
                bar.textContent = msg;
                bar.className = 'b2-notice-bar show ' + (isOk ? 'ok' : 'err');
            }

            async function postAjax(action, btn, loadingText) {
                const orig = btn.textContent;
                btn.disabled = true;
                btn.textContent = loadingText;
                try {
                    const fd = new FormData();
                    fd.append('action', action);
                    fd.append('nonce', nonce);
                    const res = await fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' });
                    const data = await res.json();
                    showNotice((data && data.data && data.data.message) ? data.data.message : '操作已完成', Boolean(data && data.success));
                    if (action === 'b2_media_sync_all' && data && data.success && data.data && data.data.synced > 0) {
                        setTimeout(() => window.location.reload(), 900);
                    }
                } catch (e) {
                    showNotice('请求异常：' + e.message, false);
                } finally {
                    btn.disabled = false;
                    btn.textContent = orig;
                }
            }

            if (testBtn) testBtn.addEventListener('click', () => postAjax('b2_media_test_connection', testBtn, '测试中…'));
            if (syncBtn) syncBtn.addEventListener('click', () => postAjax('b2_media_sync_all', syncBtn, '同步中…'));

            document.querySelectorAll('.b2-tab').forEach((tab) => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.b2-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    const filter = tab.getAttribute('data-filter');
                    document.querySelectorAll('#b2-gallery-grid .b2-item').forEach((card) => {
                        const match = (filter === 'all') || (card.getAttribute('data-cat') === filter);
                        card.classList.toggle('hidden', !match);
                    });
                });
            });

            document.querySelectorAll('.b2-copy-btn').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const text = btn.getAttribute('data-copy') || '';
                    const orig = btn.textContent;
                    try {
                        await navigator.clipboard.writeText(text);
                        btn.textContent = '已复制 ✓';
                        setTimeout(() => { btn.textContent = orig; }, 1400);
                    } catch (_) {
                        window.prompt('请手动复制：', text);
                    }
                });
            });
        })();
        </script>
        <?php
    }
}

Xianyu_B2_Media_Offload::instance();
