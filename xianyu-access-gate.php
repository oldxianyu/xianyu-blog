<?php
/**
 * Plugin Name: Xianyu Access Gate (访客权限门禁与邮件授权)
 * Description: 控制游客仅能浏览指定公开文章，未授权访问受限/私密文章时展示深空蓝玻璃门禁页，支持登录、访客授权码及一键邮件/站内申请授权。
 * Version: 1.0.0
 * Author: Xianyu
 */

if (!defined('ABSPATH')) {
    exit;
}

class Xianyu_Access_Gate {
    const OPTION_KEY   = 'xianyu_access_gate_settings';
    const REQUESTS_KEY = 'xianyu_access_gate_requests';
    const META_MODE    = '_xianyu_access_mode'; // '', 'public', 'restricted'
    const COOKIE_NAME  = 'xianyu_guest_pass';

    private static $instance = null;

    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // 查询列表过滤（未授权游客彻底隐藏受限文章）
        add_action('pre_get_posts', array($this, 'filter_queries'), 20);
        // 拦截单篇受限/私密文章直链，呈现深空蓝门禁页
        add_action('template_redirect', array($this, 'handle_gate_and_actions'), 5);
        // 防止通过 REST API 泄露受限文章内容
        add_filter('rest_post_query', array($this, 'filter_rest_query'), 20, 2);
        // 支持授权码解锁后的私密文章读取
        add_filter('posts_results', array($this, 'allow_authorized_private_single'), 20, 2);

        // 后台设置页与文章单篇权限开关
        add_action('admin_menu', array($this, 'register_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('add_meta_boxes', array($this, 'add_post_metabox'));
        add_action('save_post', array($this, 'save_post_metabox'));
    }

    public function get_settings() {
        $defaults = array(
            'enabled'             => 1,
            'contact_email'       => 'zangbangyu@gmail.com',
            'restricted_cats'     => array(),
            'access_codes'        => "XIANYU-VIP-2026",
            'gate_title'          => '此文章仅对授权访客开放',
            'gate_subtitle'       => '你可以登录账号、输入访客授权码，或直接发邮件向站长申请阅读权限。',
            'cookie_days'         => 7,
        );
        $saved = get_option(self::OPTION_KEY, array());
        if (!is_array($saved)) {
            $saved = array();
        }
        return wp_parse_args($saved, $defaults);
    }

    public function get_valid_codes($cfg = null) {
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        $lines = preg_split('/\r\n|\r|\n/', (string) ($cfg['access_codes'] ?? ''));
        $codes = array();
        foreach ($lines as $line) {
            $c = trim($line);
            if ($c !== '') {
                $codes[] = $c;
            }
        }
        return array_values(array_unique($codes));
    }

    private function sign_code($code) {
        return hash_hmac('sha256', 'xianyu_gate|' . $code, wp_salt('auth'));
    }

    public function is_visitor_authorized($cfg = null) {
        if (is_user_logged_in()) {
            return true;
        }
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        if (empty($_COOKIE[self::COOKIE_NAME])) {
            return false;
        }
        $cookie_val = (string) $_COOKIE[self::COOKIE_NAME];
        foreach ($this->get_valid_codes($cfg) as $code) {
            if (hash_equals($this->sign_code($code), $cookie_val)) {
                return true;
            }
        }
        return false;
    }

    public function is_post_restricted($post, $cfg = null) {
        $post = get_post($post);
        if (!$post || $post->post_type !== 'post') {
            return false;
        }
        if ($cfg === null) {
            $cfg = $this->get_settings();
        }
        if (empty($cfg['enabled'])) {
            return false;
        }

        // 私密文章始终受限
        if ($post->post_status === 'private') {
            return true;
        }

        // 单篇显式覆盖设置
        $mode = get_post_meta($post->ID, self::META_MODE, true);
        if ($mode === 'public') {
            return false;
        }
        if ($mode === 'restricted') {
            return true;
        }

        // 分类规则
        $restricted_cats = array_map('intval', (array) ($cfg['restricted_cats'] ?? array()));
        if (!empty($restricted_cats)) {
            $post_cats = wp_get_post_categories($post->ID, array('fields' => 'ids'));
            if (!empty(array_intersect($restricted_cats, array_map('intval', (array) $post_cats)))) {
                return true;
            }
        }

        return false;
    }

    /**
     * 未授权游客在首页、/articles/、归档、搜索列表中彻底隐藏受限文章
     */
    public function filter_queries($query) {
        if (is_admin() || !$query->is_main_query()) {
            return;
        }
        $cfg = $this->get_settings();
        if (empty($cfg['enabled']) || $this->is_visitor_authorized($cfg)) {
            return;
        }
        if ($query->is_singular()) {
            return;
        }

        // 排除受限分类
        $restricted_cats = array_map('intval', (array) ($cfg['restricted_cats'] ?? array()));
        if (!empty($restricted_cats)) {
            $existing = (array) $query->get('category__not_in');
            $query->set('category__not_in', array_unique(array_merge($existing, $restricted_cats)));
        }

        // 排除单篇标记为 restricted 的文章
        $meta_query = (array) $query->get('meta_query');
        $meta_query[] = array(
            'relation' => 'OR',
            array('key' => self::META_MODE, 'compare' => 'NOT EXISTS'),
            array('key' => self::META_MODE, 'value' => 'restricted', 'compare' => '!='),
        );
        $query->set('meta_query', $meta_query);
    }

    public function filter_rest_query($args, $request) {
        $cfg = $this->get_settings();
        if (empty($cfg['enabled']) || $this->is_visitor_authorized($cfg)) {
            return $args;
        }
        $restricted_cats = array_map('intval', (array) ($cfg['restricted_cats'] ?? array()));
        if (!empty($restricted_cats)) {
            $existing = isset($args['category__not_in']) ? (array) $args['category__not_in'] : array();
            $args['category__not_in'] = array_unique(array_merge($existing, $restricted_cats));
        }
        return $args;
    }

    /**
     * 持有有效访客授权码的访客，可以直接阅读私密文章（免登录）
     */
    public function allow_authorized_private_single($posts, $query) {
        if (is_admin() || is_user_logged_in() || !$query->is_main_query() || !$query->is_singular()) {
            return $posts;
        }
        $cfg = $this->get_settings();
        if (empty($cfg['enabled']) || !$this->is_visitor_authorized($cfg)) {
            return $posts;
        }
        if (!empty($posts) && $posts[0]->post_status === 'private') {
            $posts[0]->post_status = 'publish';
        }
        return $posts;
    }

    /**
     * 处理授权码提交、站内邮件申请表单，以及拦截未授权单篇受限/私密文章
     */
    public function handle_gate_and_actions() {
        if (is_admin()) {
            return;
        }
        $cfg = $this->get_settings();
        if (empty($cfg['enabled'])) {
            return;
        }

        // 退出访客授权态
        if (isset($_GET['xianyu_gate_logout']) && $_GET['xianyu_gate_logout'] === '1') {
            setcookie(self::COOKIE_NAME, '', time() - 3600, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true);
            wp_safe_redirect(remove_query_arg('xianyu_gate_logout'));
            exit;
        }

        $gate_feedback = array('type' => '', 'msg' => '');

        // 处理 POST 表单（授权码解锁 / 站内申请授权）
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['xianyu_gate_action'])) {
            $action = sanitize_text_field($_POST['xianyu_gate_action']);
            $nonce  = isset($_POST['xianyu_gate_nonce']) ? (string) $_POST['xianyu_gate_nonce'] : '';

            if (wp_verify_nonce($nonce, 'xianyu_gate_form')) {
                if ($action === 'unlock_code') {
                    $input_code = trim((string) ($_POST['access_code'] ?? ''));
                    $matched = false;
                    foreach ($this->get_valid_codes($cfg) as $valid) {
                        if ($input_code !== '' && hash_equals($valid, $input_code)) {
                            $matched = true;
                            $days = max(1, (int) ($cfg['cookie_days'] ?? 7));
                            setcookie(
                                self::COOKIE_NAME,
                                $this->sign_code($valid),
                                time() + ($days * DAY_IN_SECONDS),
                                COOKIEPATH ?: '/',
                                COOKIE_DOMAIN,
                                is_ssl(),
                                true
                            );
                            $_COOKIE[self::COOKIE_NAME] = $this->sign_code($valid);
                            break;
                        }
                    }
                    if ($matched) {
                        $redirect = !empty($_POST['redirect_to']) ? esc_url_raw($_POST['redirect_to']) : home_url('/');
                        wp_safe_redirect($redirect);
                        exit;
                    } else {
                        $gate_feedback = array('type' => 'error', 'msg' => '授权码无效或已过期，请核对后重试，或直接发邮件向站长申请。');
                    }
                } elseif ($action === 'request_access') {
                    $req_name   = sanitize_text_field(trim((string) ($_POST['req_name'] ?? '')));
                    $req_email  = sanitize_email(trim((string) ($_POST['req_email'] ?? '')));
                    $req_reason = sanitize_textarea_field(trim((string) ($_POST['req_reason'] ?? '')));
                    $req_post   = sanitize_text_field(trim((string) ($_POST['req_post_title'] ?? '')));
                    $req_url    = esc_url_raw(trim((string) ($_POST['req_post_url'] ?? '')));

                    if ($req_email === '' || !is_email($req_email)) {
                        $gate_feedback = array('type' => 'error', 'msg' => '请填写有效的联系邮箱，方便站长回复授权码。');
                    } else {
                        $requests = get_option(self::REQUESTS_KEY, array());
                        if (!is_array($requests)) {
                            $requests = array();
                        }
                        array_unshift($requests, array(
                            'time'   => current_time('Y-m-d H:i:s'),
                            'name'   => $req_name ?: '匿名访客',
                            'email'  => $req_email,
                            'post'   => $req_post ?: '受限文章',
                            'url'    => $req_url,
                            'reason' => $req_reason ?: '申请阅读权限',
                        ));
                        $requests = array_slice($requests, 0, 100);
                        update_option(self::REQUESTS_KEY, $requests, false);

                        // 尝试通过 wp_mail 发送邮件通知（若服务器未配 SMTP 也不影响站内记录保存）
                        $to = $cfg['contact_email'] ?: 'zangbangyu@gmail.com';
                        $subject = '[Xianyu Blog] 新的文章访问授权申请：' . ($req_post ?: '受限内容');
                        $body = "申请人：{$req_name}\n联系邮箱：{$req_email}\n申请文章：{$req_post}\n文章链接：{$req_url}\n申请说明：{$req_reason}\n时间：" . current_time('Y-m-d H:i:s');
                        @wp_mail($to, $subject, $body);

                        $gate_feedback = array('type' => 'success', 'msg' => '授权申请已记录！站长审核后会通过邮件回复你授权码，你也可以直接发送邮件加速联系。');
                    }
                }
            }
        }

        if ($this->is_visitor_authorized($cfg)) {
            return;
        }

        // 检查当前是否命中受限公开文章，或者命中了原本会 404 的私密文章直链
        $target_post = null;
        if (is_singular('post')) {
            $p = get_queried_object();
            if ($p && $this->is_post_restricted($p, $cfg)) {
                $target_post = $p;
            }
        } elseif (is_404()) {
            $target_post = $this->find_private_post_from_request();
        }

        if ($target_post) {
            $this->render_gate_page($target_post, $cfg, $gate_feedback);
            exit;
        }
    }

    /**
     * 当未登录游客直接访问某篇 private 文章的链接（/?p=113 或 /slug/）时，识别出对应文章以便展示门禁页而非 404
     */
    private function find_private_post_from_request() {
        global $wpdb;
        if (!empty($_GET['p']) && ctype_digit((string) $_GET['p'])) {
            $p = get_post((int) $_GET['p']);
            if ($p && $p->post_type === 'post' && $p->post_status === 'private') {
                return $p;
            }
        }
        $req_path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
        if ($req_path !== '') {
            $segments = explode('/', $req_path);
            $last = rawurldecode(end($segments));
            if ($last !== '') {
                $pid = $wpdb->get_var($wpdb->prepare(
                    "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'private' AND post_name = %s LIMIT 1",
                    $last
                ));
                if ($pid) {
                    return get_post((int) $pid);
                }
            }
        }
        return null;
    }

    private function render_gate_page($post, $cfg, $feedback) {
        status_header(403);
        nocache_headers();

        $current_url = (is_ssl() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/');
        $login_url   = wp_login_url($current_url);
        $email       = $cfg['contact_email'] ?: 'zangbangyu@gmail.com';
        $post_title  = get_the_title($post);
        $post_date   = get_the_date('Y/m/d', $post);
        $mailto_subj = rawurlencode('申请访问博客文章：《' . $post_title . '》');
        $mailto_body = rawurlencode("你好 Xianyu，\n\n我希望申请阅读你的受限文章《{$post_title}》：\n{$current_url}\n\n我的称呼/说明：");
        $mailto_href = "mailto:{$email}?subject={$mailto_subj}&body={$mailto_body}";
        $nonce       = wp_create_nonce('xianyu_gate_form');
        ?>
        <!DOCTYPE html>
        <html lang="zh-CN">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>需要访问授权 · <?php echo esc_html($post_title); ?> · Xianyu</title>
            <style>
                :root {
                    --bg-start: #030712;
                    --bg-end: #0a1936;
                    --card-bg: rgba(12, 23, 46, 0.78);
                    --border: rgba(125, 211, 252, 0.22);
                    --text: #f1f7ff;
                    --muted: #9bb0cc;
                    --accent: linear-gradient(135deg, #0284c7 0%, #0ea5e9 45%, #38bdf8 100%);
                }
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body {
                    min-height: 100vh;
                    font-family: -apple-system, BlinkMacSystemFont, "PingFang SC", "Microsoft YaHei", sans-serif;
                    color: var(--text);
                    background: radial-gradient(ellipse 95% 70% at 50% -10%, var(--bg-end), var(--bg-start) 78%);
                    display: flex; align-items: center; justify-content: center;
                    padding: 24px 16px;
                }
                .gate-card {
                    width: min(100%, 560px);
                    background: var(--card-bg);
                    backdrop-filter: blur(22px);
                    -webkit-backdrop-filter: blur(22px);
                    border: 1px solid var(--border);
                    border-radius: 24px;
                    padding: 30px 28px 26px;
                    box-shadow: inset 0 1px 0 rgba(224,242,254,0.16), 0 24px 60px -20px rgba(0,4,15,0.85);
                }
                .gate-badge {
                    display: inline-flex; align-items: center; gap: 7px;
                    padding: 5px 12px; border-radius: 999px;
                    font-size: 11.5px; font-weight: 600; color: #7dd3fc;
                    background: rgba(14, 165, 233, 0.14); border: 1px solid rgba(125, 211, 252, 0.28);
                    margin-bottom: 14px;
                }
                h1 { font-size: 22px; font-weight: 800; line-height: 1.35; margin-bottom: 8px; }
                .gate-post-meta {
                    font-size: 13px; color: var(--muted); padding: 10px 14px; border-radius: 12px;
                    background: rgba(5, 12, 27, 0.56); border: 1px solid rgba(125, 211, 252, 0.12);
                    margin: 12px 0 18px;
                }
                .gate-post-meta strong { color: #e0f2fe; }
                .gate-desc { font-size: 13.5px; line-height: 1.65; color: var(--muted); margin-bottom: 18px; }
                .gate-alert {
                    padding: 10px 14px; border-radius: 12px; font-size: 13px; margin-bottom: 16px;
                }
                .gate-alert.error { background: rgba(239,68,68,0.14); border: 1px solid rgba(248,113,113,0.35); color: #fecaca; }
                .gate-alert.success { background: rgba(16,185,129,0.14); border: 1px solid rgba(52,211,153,0.35); color: #a7f3d0; }

                .gate-section {
                    padding: 16px; border-radius: 16px;
                    background: rgba(6, 14, 32, 0.55); border: 1px solid rgba(125, 211, 252, 0.14);
                    margin-bottom: 14px;
                }
                .gate-sec-title { font-size: 13px; font-weight: 700; color: #bae6fd; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; }
                .gate-row { display: flex; gap: 10px; flex-wrap: wrap; }
                input[type="text"], input[type="email"], input[type="password"], textarea {
                    width: 100%; padding: 10px 13px; border-radius: 11px;
                    border: 1px solid rgba(125, 211, 252, 0.22);
                    background: rgba(10, 20, 42, 0.78); color: var(--text);
                    font-size: 13.5px; outline: none; font-family: inherit;
                }
                input:focus, textarea:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18); }
                .btn {
                    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
                    padding: 10px 16px; border-radius: 11px; font-size: 13px; font-weight: 600;
                    cursor: pointer; text-decoration: none; border: 1px solid rgba(125, 211, 252, 0.26);
                    background: rgba(15, 29, 58, 0.72); color: var(--text); transition: all 0.2s ease;
                    white-space: nowrap;
                }
                .btn:hover { border-color: #7dd3fc; background: rgba(14, 165, 233, 0.2); }
                .btn.primary { background: var(--accent); border-color: transparent; color: #fff; box-shadow: 0 8px 22px -6px rgba(14,165,233,0.52); }
                .btn.primary:hover { filter: brightness(1.06); }
                .gate-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 14px; font-size: 12.5px; }
                .gate-footer a { color: #7dd3fc; text-decoration: none; }
                .gate-footer a:hover { text-decoration: underline; }
                details summary { cursor: pointer; font-size: 12.5px; color: #7dd3fc; margin-top: 10px; user-select: none; }
                .req-form { display: grid; gap: 9px; margin-top: 10px; }
            </style>
        </head>
        <body>
            <main class="gate-card">
                <div class="gate-badge">🔒 ACCESS GATE · 授权阅读</div>
                <h1><?php echo esc_html($cfg['gate_title']); ?></h1>
                <p class="gate-desc"><?php echo esc_html($cfg['gate_subtitle']); ?></p>

                <div class="gate-post-meta">
                    目标文章：<strong><?php echo esc_html($post_title); ?></strong>
                    <span style="margin-left:8px;opacity:0.75;">(<?php echo esc_html($post_date); ?>)</span>
                </div>

                <?php if (!empty($feedback['msg'])) : ?>
                    <div class="gate-alert <?php echo esc_attr($feedback['type']); ?>">
                        <?php echo esc_html($feedback['msg']); ?>
                    </div>
                <?php endif; ?>

                <!-- 方式 1：输入访客授权码 -->
                <section class="gate-section">
                    <div class="gate-sec-title"><span>方式一：输入访客授权码</span></div>
                    <form method="post" class="gate-row">
                        <input type="hidden" name="xianyu_gate_action" value="unlock_code" />
                        <input type="hidden" name="xianyu_gate_nonce" value="<?php echo esc_attr($nonce); ?>" />
                        <input type="hidden" name="redirect_to" value="<?php echo esc_url($current_url); ?>" />
                        <input type="password" name="access_code" placeholder="输入站长提供的授权码…" style="flex:1;min-width:180px;" required />
                        <button type="submit" class="btn primary">验证解锁</button>
                    </form>
                </section>

                <!-- 方式 2：登录账号 或 发邮件申请授权 -->
                <section class="gate-section">
                    <div class="gate-sec-title"><span>方式二：登录或发邮件向站长申请授权</span></div>
                    <div class="gate-row">
                        <a href="<?php echo esc_url($login_url); ?>" class="btn primary">登录 WordPress 账号</a>
                        <a href="<?php echo esc_attr($mailto_href); ?>" class="btn">发邮件申请授权</a>
                        <button type="button" class="btn" id="copy-owner-email" data-email="<?php echo esc_attr($email); ?>">复制邮箱</button>
                    </div>
                    <details>
                        <summary>没有本地邮件客户端？点击这里直接站内提交申请 →</summary>
                        <form method="post" class="req-form">
                            <input type="hidden" name="xianyu_gate_action" value="request_access" />
                            <input type="hidden" name="xianyu_gate_nonce" value="<?php echo esc_attr($nonce); ?>" />
                            <input type="hidden" name="req_post_title" value="<?php echo esc_attr($post_title); ?>" />
                            <input type="hidden" name="req_post_url" value="<?php echo esc_url($current_url); ?>" />
                            <input type="text" name="req_name" placeholder="你的称呼（选填）" />
                            <input type="email" name="req_email" placeholder="你的邮箱（必填，用于接收授权码）" required />
                            <textarea name="req_reason" rows="2" placeholder="简短说明来意（选填）"></textarea>
                            <button type="submit" class="btn primary">提交授权申请</button>
                        </form>
                    </details>
                </section>

                <div class="gate-footer">
                    <a href="<?php echo esc_url(home_url('/')); ?>">← 返回深空首页</a>
                    <span style="color:#647b9a;">站长邮箱：<?php echo esc_html($email); ?></span>
                </div>
            </main>
            <script>
                (function() {
                    const btn = document.getElementById('copy-owner-email');
                    if (!btn) return;
                    btn.addEventListener('click', async () => {
                        const em = btn.getAttribute('data-email');
                        try {
                            await navigator.clipboard.writeText(em);
                            btn.textContent = '已复制 ✓';
                            setTimeout(() => { btn.textContent = '复制邮箱'; }, 1600);
                        } catch (_) {
                            window.prompt('站长邮箱：', em);
                        }
                    });
                })();
            </script>
        </body>
        </html>
        <?php
    }

    /* =========================================================================
     * 后台可视化管理面板（设置 → 访客权限门禁） & 单篇文章权限开关
     * ========================================================================= */
    public function register_admin_menu() {
        add_options_page(
            '访客权限门禁设置',
            '访客权限门禁',
            'manage_options',
            'xianyu-access-gate',
            array($this, 'render_admin_page')
        );
    }

    public function register_settings() {
        register_setting('xianyu_access_gate_group', self::OPTION_KEY, array($this, 'sanitize_settings'));
    }

    public function sanitize_settings($input) {
        $old = $this->get_settings();
        $out = array();
        $out['enabled']         = !empty($input['enabled']) ? 1 : 0;
        $out['contact_email']   = sanitize_email(trim($input['contact_email'] ?? $old['contact_email'])) ?: 'zangbangyu@gmail.com';
        $out['restricted_cats'] = !empty($input['restricted_cats']) && is_array($input['restricted_cats'])
            ? array_values(array_unique(array_map('intval', $input['restricted_cats'])))
            : array();
        $out['access_codes']    = trim(sanitize_textarea_field($input['access_codes'] ?? $old['access_codes']));
        $out['gate_title']      = sanitize_text_field(trim($input['gate_title'] ?? $old['gate_title']));
        $out['gate_subtitle']   = sanitize_text_field(trim($input['gate_subtitle'] ?? $old['gate_subtitle']));
        $out['cookie_days']     = max(1, min(90, (int) ($input['cookie_days'] ?? 7)));
        return $out;
    }

    public function render_admin_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        if (isset($_POST['clear_gate_requests']) && check_admin_referer('xianyu_clear_requests')) {
            update_option(self::REQUESTS_KEY, array(), false);
            echo '<div class="notice notice-success"><p>已清空授权申请记录。</p></div>';
        }
        $cfg      = $this->get_settings();
        $cats     = get_categories(array('hide_empty' => false));
        $requests = get_option(self::REQUESTS_KEY, array());
        if (!is_array($requests)) {
            $requests = array();
        }
        ?>
        <div class="wrap" style="max-width:960px;">
            <h1>访客权限门禁与邮件授权</h1>
            <p>未登录且未输入有效授权码的游客，在首页和 <code>/articles/</code> 列表中<strong>完全看不到受限文章</strong>；若直接访问受限或私密文章链接，则会看到深空蓝门禁页，引导登录、输入授权码或向你发邮件申请。</p>

            <form method="post" action="options.php" style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px 24px;margin:16px 0;">
                <?php settings_fields('xianyu_access_gate_group'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">启用访客门禁</th>
                        <td><label><input type="checkbox" name="<?php echo self::OPTION_KEY; ?>[enabled]" value="1" <?php checked(1, $cfg['enabled']); ?> /> 开启游客访问分级控制</label></td>
                    </tr>
                    <tr>
                        <th scope="row">受限分类（游客不可见）</th>
                        <td>
                            <?php foreach ($cats as $c) : ?>
                                <label style="display:inline-block;margin-right:16px;margin-bottom:6px;">
                                    <input type="checkbox" name="<?php echo self::OPTION_KEY; ?>[restricted_cats][]" value="<?php echo (int) $c->term_id; ?>" <?php checked(in_array((int) $c->term_id, (array) $cfg['restricted_cats'], true)); ?> />
                                    <?php echo esc_html($c->name); ?> (<?php echo (int) $c->count; ?>)
                                </label>
                            <?php endforeach; ?>
                            <p class="description">除所选受限分类外，所有 <code>私密（private）</code> 文章也会自动受门禁保护。单篇文章可在编辑页右侧栏单独放行或加锁。</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">访客授权码（每行一个）</th>
                        <td>
                            <textarea name="<?php echo self::OPTION_KEY; ?>[access_codes]" rows="4" class="regular-text" style="font-family:monospace;"><?php echo esc_textarea($cfg['access_codes']); ?></textarea>
                            <p class="description">把任意一行授权码发给获批访客即可免登录阅读受限内容；删除某行授权码后，对应访客的浏览权限立即失效。</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">授权有效天数</th>
                        <td><input type="number" min="1" max="90" name="<?php echo self::OPTION_KEY; ?>[cookie_days]" value="<?php echo (int) $cfg['cookie_days']; ?>" class="small-text" /> 天</td>
                    </tr>
                    <tr>
                        <th scope="row">接收申请的站长邮箱</th>
                        <td><input type="email" name="<?php echo self::OPTION_KEY; ?>[contact_email]" value="<?php echo esc_attr($cfg['contact_email']); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row">门禁页主标题</th>
                        <td><input type="text" name="<?php echo self::OPTION_KEY; ?>[gate_title]" value="<?php echo esc_attr($cfg['gate_title']); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row">门禁页说明文案</th>
                        <td><input type="text" name="<?php echo self::OPTION_KEY; ?>[gate_subtitle]" value="<?php echo esc_attr($cfg['gate_subtitle']); ?>" class="large-text" /></td>
                    </tr>
                </table>
                <?php submit_button('保存门禁设置'); ?>
            </form>

            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px 24px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <h2 style="margin:0;">游客站内授权申请记录（<?php echo count($requests); ?> 条）</h2>
                    <?php if (!empty($requests)) : ?>
                        <form method="post" style="margin:0;">
                            <?php wp_nonce_field('xianyu_clear_requests'); ?>
                            <button type="submit" name="clear_gate_requests" value="1" class="button">清空记录</button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php if (empty($requests)) : ?>
                    <p style="color:#64748b;">暂无游客提交授权申请。</p>
                <?php else : ?>
                    <table class="widefat striped">
                        <thead>
                            <tr><th>时间</th><th>称呼</th><th>联系邮箱</th><th>申请文章</th><th>说明</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $r) : ?>
                                <tr>
                                    <td><?php echo esc_html($r['time'] ?? ''); ?></td>
                                    <td><?php echo esc_html($r['name'] ?? ''); ?></td>
                                    <td><a href="mailto:<?php echo esc_attr($r['email'] ?? ''); ?>"><?php echo esc_html($r['email'] ?? ''); ?></a></td>
                                    <td><a href="<?php echo esc_url($r['url'] ?? '#'); ?>" target="_blank"><?php echo esc_html($r['post'] ?? ''); ?></a></td>
                                    <td><?php echo esc_html($r['reason'] ?? ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    public function add_post_metabox() {
        add_meta_box(
            'xianyu_access_gate_box',
            '访客访问权限',
            array($this, 'render_post_metabox'),
            'post',
            'side',
            'high'
        );
    }

    public function render_post_metabox($post) {
        wp_nonce_field('xianyu_access_gate_meta', 'xianyu_access_gate_meta_nonce');
        $mode = get_post_meta($post->ID, self::META_MODE, true);
        ?>
        <p style="margin-top:4px;">控制未登录游客是否可直接阅读本文：</p>
        <select name="xianyu_access_mode" style="width:100%;">
            <option value="" <?php selected('', $mode); ?>>默认（跟随分类与私密状态）</option>
            <option value="public" <?php selected('public', $mode); ?>>允许游客公开浏览</option>
            <option value="restricted" <?php selected('restricted', $mode); ?>>需要登录或授权码</option>
        </select>
        <?php
    }

    public function save_post_metabox($post_id) {
        if (!isset($_POST['xianyu_access_gate_meta_nonce']) || !wp_verify_nonce($_POST['xianyu_access_gate_meta_nonce'], 'xianyu_access_gate_meta')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        $val = isset($_POST['xianyu_access_mode']) ? sanitize_text_field($_POST['xianyu_access_mode']) : '';
        if (in_array($val, array('public', 'restricted'), true)) {
            update_post_meta($post_id, self::META_MODE, $val);
        } else {
            delete_post_meta($post_id, self::META_MODE);
        }
    }
}

Xianyu_Access_Gate::instance();
