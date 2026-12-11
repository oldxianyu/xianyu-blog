<?php
$latest_post = null;
$wp_title = '在浅蓝与暖黄之间，搭一座数字花园';
$wp_excerpt = '记录如何用半透明玻璃卡片墙、柔和渐变光晕与极简交互，为自己打造一处安静耐看的个人空间。';
$wp_date = '2026/12/08';
$wp_link = home_url('/');
$wp_cover = '';
$wq = new WP_Query(array('posts_per_page' => 1, 'post_status' => 'publish'));
if ($wq->have_posts()) {
    $wq->the_post();
    $latest_post = get_post();
    $wp_title = get_the_title();
    $wp_excerpt = wp_strip_all_tags(get_the_excerpt(), true);
    if ($wp_excerpt === '') { $wp_excerpt = wp_trim_words(wp_strip_all_tags(get_the_content(), true), 40); }
    $wp_date = get_the_date('Y/m/d');
    $wp_link = get_permalink();
    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium');
    if ($thumb) { $wp_cover = $thumb; }
    wp_reset_postdata();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Xianyu · Deep Space Digital Garden</title>
  <meta name="description" content="Xianyu 的个人数字花园 — 深空蓝玻璃拟态 Bento 主页与 3D 实时访客地球" />
  <link rel="preconnect" href="https://b2.502211.xyz" crossorigin />
  <link rel="preload" href="https://b2.502211.xyz/file/xianyub2/wp-assets/countries-110m.json" as="fetch" crossorigin />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
  <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" /></noscript>
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('xy-theme');
        document.documentElement.dataset.theme = saved === 'day' ? 'day' : 'night';
      } catch (_) {
        document.documentElement.dataset.theme = 'night';
      }
    })();
  </script>
  <style>
    /* =========================================================================
     * 主题核心变量配置 (Deep Space Cyber Blue · Crafted Edition)
     * ========================================================================= */
    :root {
      /* 背景底色与环境弥散光斑 */
      --bg-deep-start: #030712;
      --bg-deep-mid: #061024;
      --bg-deep-end: #0a1936;
      --glow-top-left: rgba(14, 165, 233, 0.17);
      --glow-top-right: rgba(56, 189, 248, 0.11);
      --glow-bottom-right: rgba(37, 99, 235, 0.14);

      /* 三层玻璃表面层级（主卡 / 仪器卡 / 轻交互卡） */
      --card-bg-hero: linear-gradient(155deg, rgba(16, 30, 58, 0.78) 0%, rgba(9, 17, 36, 0.72) 100%);
      --card-bg: linear-gradient(160deg, rgba(14, 25, 48, 0.68) 0%, rgba(8, 15, 32, 0.64) 100%);
      --card-bg-instrument: linear-gradient(160deg, rgba(9, 18, 38, 0.82) 0%, rgba(6, 12, 26, 0.84) 100%);
      --card-bg-subtle: rgba(12, 23, 45, 0.56);

      --card-blur: 22px;
      --card-border: rgba(125, 211, 252, 0.14);
      --card-border-strong: rgba(56, 189, 248, 0.24);
      --card-border-hover: rgba(125, 211, 252, 0.44);
      --card-rim-top: inset 0 1px 0 rgba(224, 242, 254, 0.16);
      --card-rim-subtle: inset 0 1px 0 rgba(186, 230, 253, 0.1);
      --card-shadow: 0 18px 42px -20px rgba(0, 4, 15, 0.82), 0 1px 0 rgba(255, 255, 255, 0.02);
      --card-shadow-hover: 0 24px 52px -18px rgba(2, 132, 199, 0.34), 0 0 0 1px rgba(56, 189, 248, 0.18);
      --card-radius: 24px;
      --card-radius-sm: 18px;

      /* 文字与强调色 */
      --text-primary: #F1F7FF;
      --text-secondary: #9BB0CC;
      --text-muted: #647B9A;
      --accent-start: #0284C7;
      --accent-mid: #0EA5E9;
      --accent-end: #38BDF8;
      --accent-ice: #7DD3FC;
      --accent-frost: #E0F2FE;
      --accent-gradient: linear-gradient(135deg, var(--accent-start) 0%, var(--accent-mid) 45%, var(--accent-end) 100%);
      --accent-glow: 0 8px 26px -6px rgba(14, 165, 233, 0.56);
      --clock-glow: 0 0 18px rgba(56, 189, 248, 0.45);

      /* 社交与控件表面 */
      --control-bg: rgba(15, 29, 58, 0.66);
      --control-bg-hover: rgba(14, 165, 233, 0.16);
      --control-border: rgba(125, 211, 252, 0.16);
      --control-border-hover: rgba(125, 211, 252, 0.55);

      /* 物理动效与层级 */
      --z-bg: 0;
      --z-fx: 5;
      --z-main: 10;
      --z-fab: 40;
      --z-splash: 100;
      --z-toast: 200;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'PingFang SC', 'Hiragino Sans GB', 'Microsoft YaHei', sans-serif;
      color: var(--text-primary);
      background-color: var(--bg-deep-start);
      overscroll-behavior-y: contain;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      scroll-behavior: smooth;
    }

    body {
      min-height: 100vh;
      background:
        radial-gradient(ellipse 95% 65% at 50% -10%, var(--bg-deep-end) 0%, var(--bg-deep-mid) 42%, var(--bg-deep-start) 82%);
      color: var(--text-primary);
      overflow-x: hidden;
      overscroll-behavior-y: contain;
      position: relative;
    }

    /* 锁定底层页面滚动（3D 地球开屏激活时） */
    body.splash-locked {
      overflow: hidden !important;
      height: 100vh;
      touch-action: none;
    }

    /* =========================================================================
     * 深空环境层：弥散极光 + 细腻星尘点阵
     * ========================================================================= */
    .space-ambient {
      position: fixed;
      inset: 0;
      z-index: var(--z-bg);
      pointer-events: none;
      overflow: hidden;
    }

    .space-ambient::before,
    .space-ambient::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
    }

    .space-ambient::before {
      width: 68vw;
      height: 68vw;
      max-width: 920px;
      max-height: 920px;
      top: -28vw;
      left: -14vw;
      background: radial-gradient(circle, var(--glow-top-left) 0%, rgba(14, 165, 233, 0.04) 45%, transparent 70%);
      filter: blur(28px);
    }

    .space-ambient::after {
      width: 64vw;
      height: 64vw;
      max-width: 860px;
      max-height: 860px;
      bottom: -24vw;
      right: -14vw;
      background: radial-gradient(circle, var(--glow-bottom-right) 0%, rgba(56, 189, 248, 0.04) 45%, transparent 70%);
      filter: blur(32px);
    }

    .space-grid-overlay {
      position: fixed;
      inset: 0;
      z-index: var(--z-bg);
      pointer-events: none;
      background-image:
        radial-gradient(rgba(186, 230, 253, 0.13) 1px, transparent 1px),
        radial-gradient(rgba(56, 189, 248, 0.08) 1px, transparent 1px);
      background-size: 36px 36px, 72px 72px;
      background-position: 0 0, 18px 18px;
      mask-image: radial-gradient(ellipse 90% 80% at 50% 35%, rgba(0, 0, 0, 0.55), transparent 88%);
      -webkit-mask-image: radial-gradient(ellipse 90% 80% at 50% 35%, rgba(0, 0, 0, 0.55), transparent 88%);
    }

    /* 鼠标光晕与星光轨迹画布 */
    .cursor-halo {
      position: fixed;
      top: 0;
      left: 0;
      width: 440px;
      height: 440px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(14, 165, 233, 0.13) 0%, rgba(56, 189, 248, 0.045) 36%, transparent 70%);
      transform: translate3d(-50%, -50%, 0);
      pointer-events: none;
      z-index: var(--z-fx);
      opacity: 0;
      transition: opacity 0.35s ease;
      will-change: transform;
    }

    .cursor-halo.visible {
      opacity: 1;
    }

    #sparkle-canvas {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 120;
    }

    /* =========================================================================
     * 3D 地球实时访客开屏层
     * ========================================================================= */
    #globe-splash {
      position: fixed;
      inset: 0;
      z-index: var(--z-splash);
      background: radial-gradient(ellipse 100% 90% at 50% 44%, #071631 0%, #030712 74%, #01040b 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      overscroll-behavior-y: contain;
      user-select: none;
      -webkit-user-select: none;
      will-change: transform, opacity;
      transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #globe-splash.dragging {
      transition: none !important;
    }

    #globe-splash.dismissed {
      opacity: 0;
      transform: translate3d(0, -100%, 0);
      pointer-events: none;
      visibility: hidden;
    }

    #globe-splash::before {
      content: '';
      position: absolute;
      width: 86vmax;
      height: 86vmax;
      background: radial-gradient(circle, rgba(14, 165, 233, 0.16) 0%, rgba(59, 130, 246, 0.06) 38%, transparent 66%);
      pointer-events: none;
      z-index: 0;
    }

    #globe-stage {
      position: absolute;
      inset: 0;
      z-index: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      will-change: transform;
      cursor: grab;
    }

    #globe-stage:active {
      cursor: grabbing;
    }

    #globe-container {
      width: 100%;
      height: 100%;
      position: relative;
    }

    .splash-header {
      position: absolute;
      top: max(20px, env(safe-area-inset-top));
      left: 24px;
      right: 24px;
      z-index: 5;
      display: flex;
      align-items: center;
      justify-content: space-between;
      pointer-events: none;
      gap: 12px;
    }

    .splash-brand-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 8px 14px;
      border-radius: 999px;
      background: rgba(8, 18, 38, 0.66);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(125, 211, 252, 0.22);
      box-shadow: var(--card-rim-subtle);
      font-size: 11.5px;
      font-weight: 600;
      letter-spacing: 0.08em;
      color: var(--text-primary);
      pointer-events: auto;
    }

    .pulse-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #38BDF8;
      box-shadow: 0 0 10px #38BDF8, 0 0 20px rgba(56, 189, 248, 0.65);
      animation: pulseBeacon 2.2s infinite ease-in-out;
      flex-shrink: 0;
    }

    @keyframes pulseBeacon {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.38); opacity: 0.62; }
    }

    .splash-skip-btn {
      pointer-events: auto;
      appearance: none;
      border: 1px solid rgba(125, 211, 252, 0.26);
      background: rgba(12, 23, 46, 0.64);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      color: var(--text-primary);
      font-size: 12px;
      font-weight: 500;
      padding: 8px 15px;
      border-radius: 999px;
      cursor: pointer;
      transition: all 0.25s ease;
      white-space: nowrap;
    }

    .splash-skip-btn:hover {
      border-color: rgba(125, 211, 252, 0.6);
      background: rgba(14, 165, 233, 0.2);
      box-shadow: 0 0 20px rgba(14, 165, 233, 0.3);
    }

    .hub-node-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 11px;
      border-radius: 999px;
      background: rgba(6, 14, 30, 0.78);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(56, 189, 248, 0.5);
      color: #F0F7FF;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.03em;
      white-space: nowrap;
      box-shadow: 0 6px 20px rgba(2, 132, 199, 0.38), 0 0 12px rgba(56, 189, 248, 0.28);
      transform: translate(-50%, -140%);
      pointer-events: none;
    }

    .hub-node-tag .hub-ping {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: #7DD3FC;
      box-shadow: 0 0 8px #38BDF8;
    }

    .visitor-node-tag {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 9px;
      border-radius: 999px;
      background: rgba(8, 22, 46, 0.74);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(186, 230, 253, 0.55);
      color: #E0F2FE;
      font-size: 10px;
      font-weight: 600;
      white-space: nowrap;
      box-shadow: 0 0 14px rgba(125, 211, 252, 0.35);
      transform: translate(-50%, -135%);
      pointer-events: none;
    }

    .splash-footer {
      position: absolute;
      bottom: max(28px, env(safe-area-inset-bottom));
      left: 50%;
      transform: translateX(-50%);
      z-index: 6;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      width: min(92vw, 480px);
      pointer-events: none;
    }

    .visitor-capsule {
      pointer-events: auto;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 18px;
      border-radius: 999px;
      background: rgba(9, 19, 40, 0.76);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(125, 211, 252, 0.28);
      box-shadow: var(--card-rim-subtle), 0 12px 30px -8px rgba(2, 132, 199, 0.32);
      color: var(--text-primary);
      font-size: 13px;
      font-weight: 500;
      max-width: 100%;
      text-align: center;
    }

    .visitor-capsule strong {
      color: var(--accent-ice);
      font-weight: 600;
    }

    .swipe-enter-trigger {
      pointer-events: auto;
      appearance: none;
      border: none;
      background: transparent;
      color: rgba(240, 247, 255, 0.88);
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 0.06em;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      padding: 6px 14px;
      transition: color 0.2s ease, transform 0.2s ease;
    }

    .swipe-enter-trigger:hover {
      color: #7DD3FC;
    }

    .swipe-hint-text {
      text-shadow: 0 0 14px rgba(56, 189, 248, 0.55);
      animation: breatheGlow 2.4s ease-in-out infinite;
    }

    @keyframes breatheGlow {
      0%, 100% { opacity: 0.72; transform: translateY(0); }
      50% { opacity: 1; transform: translateY(3px); }
    }

    .charge-track {
      width: 180px;
      height: 4px;
      border-radius: 999px;
      background: rgba(148, 163, 184, 0.18);
      overflow: hidden;
      border: 1px solid rgba(56, 189, 248, 0.16);
    }

    .charge-fill {
      width: 0%;
      height: 100%;
      border-radius: 999px;
      background: var(--accent-gradient);
      box-shadow: 0 0 12px rgba(56, 189, 248, 0.85);
      will-change: width;
    }

    /* =========================================================================
     * 主页角落切回 3D 地球悬浮按钮
     * ========================================================================= */
    .globe-reopen-fab {
      position: fixed;
      right: 22px;
      bottom: max(22px, env(safe-area-inset-bottom));
      z-index: var(--z-fab);
      width: 46px;
      height: 46px;
      border-radius: 15px;
      border: 1px solid rgba(125, 211, 252, 0.28);
      background: rgba(10, 20, 42, 0.78);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      color: var(--accent-ice);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: var(--card-rim-subtle), 0 12px 28px -6px rgba(2, 132, 199, 0.36);
      opacity: 0;
      transform: translateY(16px) scale(0.9);
      pointer-events: none;
      transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .globe-reopen-fab.visible {
      opacity: 1;
      transform: translateY(0) scale(1);
      pointer-events: auto;
    }

    .globe-reopen-fab:hover {
      border-color: rgba(125, 211, 252, 0.65);
      color: var(--text-primary);
      transform: translateY(-2px) scale(1.04);
      box-shadow: var(--card-rim-top), 0 14px 32px -6px rgba(14, 165, 233, 0.5);
    }

    .globe-reopen-fab svg {
      width: 21px;
      height: 21px;
      transition: transform 0.6s ease;
    }

    .globe-reopen-fab:hover svg {
      transform: rotate(35deg);
    }

    /* =========================================================================
     * Bento 卡片墙主布局
     * ========================================================================= */
    .page-wrapper {
      position: relative;
      z-index: var(--z-main);
      max-width: 1320px;
      margin: 0 auto;
      padding: 28px 24px 56px;
      display: grid;
      grid-template-columns: 246px minmax(0, 1fr);
      gap: 22px;
      align-items: start;
    }

    /* 通用玻璃卡片基类 + 顶部镜面高光 + 3D 倾斜容器 */
    .bento-card {
      position: relative;
      background: var(--card-bg);
      backdrop-filter: blur(var(--card-blur));
      -webkit-backdrop-filter: blur(var(--card-blur));
      border: 1px solid var(--card-border);
      border-radius: var(--card-radius);
      box-shadow: var(--card-rim-top), var(--card-shadow);
      overflow: hidden;
      transition:
        border-color 0.28s ease,
        box-shadow 0.3s ease,
        transform 0.22s cubic-bezier(0.2, 0.8, 0.2, 1);
      transform-style: preserve-3d;
      will-change: transform;
    }

    .bento-card.surface-hero {
      background: var(--card-bg-hero);
      border-color: var(--card-border-strong);
    }

    .bento-card.surface-instrument {
      background: var(--card-bg-instrument);
      box-shadow: var(--card-rim-subtle), var(--card-shadow);
    }

    .bento-card.surface-subtle {
      background: var(--card-bg-subtle);
      box-shadow: var(--card-rim-subtle), var(--card-shadow);
    }

    /* 鼠标跟随高光层 */
    .bento-card::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: inherit;
      pointer-events: none;
      opacity: 0;
      background: radial-gradient(
        460px circle at var(--mx, 50%) var(--my, 50%),
        rgba(56, 189, 248, 0.13),
        transparent 56%
      );
      transition: opacity 0.32s ease;
    }

    .bento-card:hover {
      border-color: var(--card-border-hover);
      box-shadow: var(--card-rim-top), var(--card-shadow-hover);
    }

    .bento-card:hover::after {
      opacity: 1;
    }

    .card-kicker {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-muted);
    }

    .badge-soft {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 0.05em;
      color: var(--accent-ice);
      background: rgba(14, 165, 233, 0.14);
      border: 1px solid rgba(125, 211, 252, 0.24);
      padding: 3px 9px;
      border-radius: 999px;
    }

    /* -------------------------------------------------------------------------
     * 1. 左侧导航卡（紧凑自适应高度，彻底告别底部大段空白）
     * ------------------------------------------------------------------------- */
    .sidebar-card {
      position: sticky;
      top: 24px;
      padding: 20px 16px 18px;
      display: flex;
      flex-direction: column;
      gap: 18px;
      height: auto;
    }

    .sidebar-top-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .profile-block {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .avatar-ring {
      width: 44px;
      height: 44px;
      border-radius: 14px;
      padding: 1.5px;
      background: linear-gradient(135deg, #7DD3FC 0%, #0EA5E9 52%, #1D4ED8 100%);
      box-shadow: 0 0 20px rgba(14, 165, 233, 0.34);
      flex-shrink: 0;
    }

    .avatar-inner {
      width: 100%;
      height: 100%;
      border-radius: 12.5px;
      background: radial-gradient(circle at 30% 25%, #122b57, #050d20 75%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 15px;
      color: var(--text-primary);
      letter-spacing: -0.02em;
    }

    .profile-meta {
      min-width: 0;
    }

    .profile-name-row {
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .profile-meta h1 {
      font-size: 16px;
      font-weight: 700;
      color: var(--text-primary);
      letter-spacing: -0.015em;
      line-height: 1.2;
    }

    .profile-meta p {
      font-size: 11.5px;
      color: var(--text-secondary);
      margin-top: 3px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sidebar-mobile-actions {
      display: none;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
    }

    .sidebar-divider {
      height: 1px;
      background: linear-gradient(90deg, rgba(125, 211, 252, 0.18) 0%, rgba(125, 211, 252, 0.04) 100%);
    }

    .nav-menu {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .nav-label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.14em;
      color: var(--text-muted);
      padding: 0 10px 4px;
    }

    .nav-link {
      position: relative;
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 10px 12px;
      border-radius: 13px;
      color: var(--text-secondary);
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 500;
      border: 1px solid transparent;
      transition: all 0.22s ease;
    }

    .nav-link svg {
      width: 17px;
      height: 17px;
      flex-shrink: 0;
      opacity: 0.78;
      transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .nav-link:hover {
      color: var(--text-primary);
      background: rgba(56, 189, 248, 0.08);
      border-color: rgba(125, 211, 252, 0.16);
    }

    .nav-link:hover svg {
      opacity: 1;
    }

    .nav-link.active {
      color: var(--accent-frost);
      background: linear-gradient(90deg, rgba(14, 165, 233, 0.24) 0%, rgba(56, 189, 248, 0.08) 100%);
      border-color: rgba(125, 211, 252, 0.34);
      box-shadow: inset 0 1px 0 rgba(224, 242, 254, 0.14), 0 8px 20px -10px rgba(14, 165, 233, 0.65);
      font-weight: 600;
    }

    .nav-link.active::before {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      transform: translateY(-50%);
      width: 3px;
      height: 18px;
      border-radius: 0 4px 4px 0;
      background: linear-gradient(180deg, #E0F2FE 0%, #38BDF8 100%);
      box-shadow: 0 0 10px rgba(56, 189, 248, 0.85);
    }

    .nav-link.active svg {
      color: var(--accent-ice);
      opacity: 1;
    }

    /* 侧栏节点遥测小面板 */
    .sidebar-telemetry {
      padding: 12px 12px;
      border-radius: 14px;
      background: rgba(5, 12, 27, 0.56);
      border: 1px solid rgba(125, 211, 252, 0.12);
      display: flex;
      flex-direction: column;
      gap: 9px;
    }

    .telemetry-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 11px;
      color: var(--text-secondary);
    }

    .telemetry-status {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-weight: 600;
      color: var(--text-primary);
    }

    .telemetry-coords {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      color: var(--text-muted);
      display: flex;
      align-items: center;
      justify-content: space-between;
      letter-spacing: 0.03em;
    }

    .earth-mini-btn {
      appearance: none;
      border: 1px solid rgba(125, 211, 252, 0.24);
      background: rgba(14, 165, 233, 0.12);
      color: var(--accent-ice);
      font-size: 11px;
      font-weight: 600;
      padding: 4px 9px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .earth-mini-btn:hover {
      background: rgba(14, 165, 233, 0.24);
      border-color: rgba(125, 211, 252, 0.55);
      color: var(--text-primary);
    }

    .sidebar-footer {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .write-cta {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px 14px;
      border-radius: 13px;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      color: var(--accent-frost);
      background: var(--accent-gradient);
      border: 1px solid rgba(186, 230, 253, 0.28);
      box-shadow: var(--accent-glow);
      transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
    }

    .write-cta:hover {
      transform: translateY(-1px);
      filter: brightness(1.06);
      box-shadow: 0 12px 28px -6px rgba(56, 189, 248, 0.65);
    }

    /* -------------------------------------------------------------------------
     * 右侧 12 列 Bento 主网格（疏密有度，层次分明）
     * ------------------------------------------------------------------------- */
    .bento-grid {
      display: grid;
      grid-template-columns: repeat(12, minmax(0, 1fr));
      gap: 18px;
      align-items: stretch;
    }

    /* -------------------------------------------------------------------------
     * 2. 顶部艺术卡（视觉主锚点：电影级深空星轨观测站）
     * ------------------------------------------------------------------------- */
    .art-card {
      grid-column: span 8;
      min-height: 274px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 20px 24px 22px;
    }

    .art-visual {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
    }

    .art-visual svg {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .art-card:hover .art-visual svg {
      transform: scale(1.035);
    }

    /* 星轨缓慢旋转呼吸动画 */
    .star-trails-spin {
      transform-origin: 690px 104px;
      animation: starTrailDrift 88s linear infinite;
    }

    @keyframes starTrailDrift {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .star-twinkle {
      animation: twinkleStar 4.2s ease-in-out infinite;
    }

    .star-twinkle.d2 { animation-delay: 1.4s; }
    .star-twinkle.d3 { animation-delay: 2.8s; }

    @keyframes twinkleStar {
      0%, 100% { opacity: 0.45; }
      50% { opacity: 1; }
    }

    .art-scrim {
      position: absolute;
      inset: 0;
      background:
        linear-gradient(180deg, rgba(3, 8, 22, 0.22) 0%, rgba(3, 8, 22, 0.08) 42%, rgba(3, 7, 18, 0.86) 100%),
        linear-gradient(90deg, rgba(3, 8, 22, 0.62) 0%, transparent 56%);
      z-index: 1;
      pointer-events: none;
    }

    .art-hud-top {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .art-tag {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--accent-frost);
      background: rgba(5, 14, 34, 0.62);
      border: 1px solid rgba(125, 211, 252, 0.3);
      padding: 5px 11px;
      border-radius: 999px;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }

    .art-coord-pill {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      color: rgba(186, 230, 253, 0.82);
      background: rgba(5, 14, 34, 0.46);
      border: 1px solid rgba(125, 211, 252, 0.18);
      padding: 4px 10px;
      border-radius: 999px;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }

    .art-content {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 16px;
      margin-top: auto;
    }

    .art-title {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.025em;
      color: var(--text-primary);
      line-height: 1.26;
      text-shadow: 0 4px 20px rgba(2, 8, 23, 0.72);
    }

    .art-subtitle {
      font-size: 13px;
      color: rgba(214, 232, 252, 0.82);
      margin-top: 6px;
      line-height: 1.55;
      max-width: 440px;
    }

    /* -------------------------------------------------------------------------
     * 3. 七段时钟卡（精密深空仪表盘风格）
     * ------------------------------------------------------------------------- */
    .clock-card {
      grid-column: span 4;
      min-height: 274px;
      padding: 20px 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }

    .clock-display-well {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 18px 12px;
      border-radius: 16px;
      background:
        radial-gradient(circle at 50% 50%, rgba(14, 165, 233, 0.11) 0%, rgba(4, 10, 24, 0.75) 78%);
      border: 1px solid rgba(125, 211, 252, 0.12);
      box-shadow: inset 0 2px 16px rgba(0, 4, 15, 0.65);
    }

    .seven-seg-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      filter: drop-shadow(0 0 12px rgba(56, 189, 248, 0.44));
    }

    .seg-digit {
      width: 26px;
      height: 48px;
      flex-shrink: 0;
    }

    .seg-digit.sm {
      width: 18px;
      height: 34px;
      align-self: flex-end;
      margin-bottom: 2px;
      opacity: 0.9;
    }

    .seg-digit .seg {
      fill: rgba(148, 163, 184, 0.08);
      transition: fill 0.14s ease;
    }

    .seg-digit .seg.on {
      fill: #F1F7FF;
    }

    .seg-digit.sm .seg.on {
      fill: #7DD3FC;
    }

    .seg-colon {
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 9px;
      padding: 0 2px;
    }

    .seg-colon span {
      width: 4px;
      height: 4px;
      border-radius: 50%;
      background: #38BDF8;
      box-shadow: 0 0 10px rgba(56, 189, 248, 0.9);
      transition: opacity 0.2s ease;
    }

    .seg-colon.dim span {
      opacity: 0.22;
    }

    .clock-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      color: var(--text-secondary);
      padding-top: 2px;
    }

    .clock-meta strong {
      color: var(--text-primary);
      font-weight: 600;
      text-shadow: var(--clock-glow);
    }

    /* -------------------------------------------------------------------------
     * 4. Hi 问候卡（核心身份卡：舒展排版 + 标签矩阵）
     * ------------------------------------------------------------------------- */
    .hi-card {
      grid-column: span 7;
      padding: 26px 26px 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 18px;
    }

    .hi-top-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }

    .hi-greeting-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      width: fit-content;
      padding: 5px 12px;
      border-radius: 999px;
      background: rgba(14, 165, 233, 0.13);
      border: 1px solid rgba(125, 211, 252, 0.26);
      font-size: 12px;
      font-weight: 500;
      color: var(--accent-ice);
    }

    .hi-title {
      font-size: 32px;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: var(--text-primary);
      line-height: 1.18;
    }

    .hi-title .accent-name {
      background: linear-gradient(115deg, #FFFFFF 8%, #BAE6FD 48%, #38BDF8 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hi-desc {
      font-size: 14px;
      line-height: 1.76;
      color: var(--text-secondary);
      margin-top: 10px;
      max-width: 520px;
    }

    .hi-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 14px;
    }

    .hi-tag-chip {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: rgba(186, 230, 253, 0.85);
      padding: 4px 10px;
      border-radius: 8px;
      background: rgba(15, 29, 58, 0.62);
      border: 1px solid rgba(125, 211, 252, 0.14);
    }

    .hi-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      padding-top: 4px;
    }

    .btn-primary-glow {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 10px 18px;
      border-radius: 12px;
      background: var(--accent-gradient);
      color: var(--accent-frost);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      border: 1px solid rgba(186, 230, 253, 0.24);
      box-shadow: var(--accent-glow);
      transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .btn-primary-glow:hover {
      transform: translateY(-1px);
      filter: brightness(1.06);
      box-shadow: 0 12px 28px -6px rgba(56, 189, 248, 0.66);
    }

    .btn-ghost-dark {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 10px 16px;
      border-radius: 12px;
      background: var(--control-bg);
      border: 1px solid var(--control-border);
      color: var(--text-primary);
      font-size: 13px;
      font-weight: 500;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.22s ease;
    }

    .btn-ghost-dark:hover {
      border-color: var(--control-border-hover);
      background: var(--control-bg-hover);
    }

    /* -------------------------------------------------------------------------
     * 5 & 6. 社交按钮 + 星光点赞（紧凑饱满组合列）
     * ------------------------------------------------------------------------- */
    .social-like-col {
      grid-column: span 5;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .social-card {
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      gap: 13px;
    }

    .social-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }

    .social-square {
      height: 52px;
      padding: 0 12px;
      border-radius: 14px;
      background: var(--control-bg);
      border: 1px solid var(--control-border);
      color: var(--text-primary);
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 10px;
      text-decoration: none;
      cursor: pointer;
      font-size: 12.5px;
      font-weight: 500;
      transition: all 0.24s ease;
    }

    .social-square svg {
      width: 18px;
      height: 18px;
      color: var(--accent-ice);
      flex-shrink: 0;
      transition: transform 0.24s ease, color 0.24s ease;
    }

    .social-square span {
      color: var(--text-secondary);
      font-size: 12.5px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .social-square:hover {
      border-color: var(--control-border-hover);
      background: var(--control-bg-hover);
      box-shadow: 0 0 20px rgba(56, 189, 248, 0.22);
      transform: translateY(-1px);
    }

    .social-square:hover svg {
      color: var(--accent-frost);
      transform: scale(1.08);
    }

    .social-square:hover span {
      color: var(--text-primary);
    }

    /* 点赞卡：横向精巧结构，杜绝大块空白孤立感 */
    .like-card {
      flex: 1;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      cursor: pointer;
      user-select: none;
    }

    .like-left {
      display: flex;
      align-items: center;
      gap: 14px;
      min-width: 0;
    }

    .like-btn-circle {
      width: 48px;
      height: 48px;
      border-radius: 15px;
      border: 1px solid rgba(125, 211, 252, 0.26);
      background: rgba(14, 165, 233, 0.13);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent-ice);
      transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
      position: relative;
      flex-shrink: 0;
    }

    .like-card:hover .like-btn-circle {
      border-color: rgba(125, 211, 252, 0.72);
      background: rgba(14, 165, 233, 0.24);
      transform: scale(1.06);
    }

    .like-card.liked .like-btn-circle {
      background: var(--accent-gradient);
      color: #F0F7FF;
      border-color: transparent;
      box-shadow: 0 0 24px rgba(56, 189, 248, 0.56);
    }

    .like-text-group {
      min-width: 0;
    }

    .like-count-row {
      display: flex;
      align-items: baseline;
      gap: 6px;
    }

    .like-count {
      font-family: 'JetBrains Mono', monospace;
      font-size: 22px;
      font-weight: 700;
      color: var(--text-primary);
      line-height: 1.1;
    }

    .like-unit {
      font-size: 11px;
      color: var(--text-muted);
      font-family: 'JetBrains Mono', monospace;
    }

    .like-caption {
      font-size: 12px;
      color: var(--text-secondary);
      margin-top: 3px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .like-action-pill {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 600;
      color: var(--accent-ice);
      padding: 6px 11px;
      border-radius: 10px;
      background: rgba(14, 165, 233, 0.12);
      border: 1px solid rgba(125, 211, 252, 0.2);
      flex-shrink: 0;
      transition: all 0.2s ease;
    }

    .like-card:hover .like-action-pill {
      background: rgba(14, 165, 233, 0.22);
      border-color: rgba(125, 211, 252, 0.5);
    }

    .like-burst {
      position: absolute;
      font-size: 12px;
      font-weight: 700;
      color: #BAE6FD;
      pointer-events: none;
      animation: floatUpFade 0.85s ease-out forwards;
    }

    @keyframes floatUpFade {
      0% { opacity: 1; transform: translateY(0) scale(0.9); }
      100% { opacity: 0; transform: translateY(-34px) scale(1.15); }
    }

    /* -------------------------------------------------------------------------
     * 7. 最新文章卡（编辑级视觉呈现，整卡直跳真实文章页）
     * ------------------------------------------------------------------------- */
    .latest-post-card {
      grid-column: span 7;
      display: flex;
      flex-direction: column;
      text-decoration: none;
      color: inherit;
      padding: 0;
      min-height: 332px;
    }

    .post-cover-wrap {
      position: relative;
      height: 158px;
      overflow: hidden;
      border-bottom: 1px solid rgba(125, 211, 252, 0.14);
      background: #061229;
    }

    .post-cover-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(0.8) contrast(1.06);
      transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1), filter 0.4s ease;
    }

    .latest-post-card:hover .post-cover-wrap img {
      transform: scale(1.045);
      filter: brightness(0.88) contrast(1.08);
    }

    .post-cover-fallback {
      position: relative;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      padding: 18px 24px;
      background:
        radial-gradient(ellipse 68% 95% at 84% 18%, rgba(56, 189, 248, 0.28) 0%, rgba(14, 165, 233, 0.08) 45%, transparent 72%),
        radial-gradient(ellipse 50% 70% at 15% 85%, rgba(37, 99, 235, 0.24) 0%, transparent 65%),
        linear-gradient(135deg, #071530 0%, #040b1c 100%);
      overflow: hidden;
    }

    .post-cover-fallback::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(186, 230, 253, 0.18) 1px, transparent 1px);
      background-size: 22px 22px;
      opacity: 0.35;
      pointer-events: none;
    }

    .post-fallback-meta {
      position: relative;
      z-index: 1;
    }

    .post-fallback-code {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: var(--accent-ice);
      letter-spacing: 0.14em;
    }

    .post-fallback-sub {
      font-size: 12.5px;
      color: var(--text-secondary);
      margin-top: 5px;
    }

    .post-badge-float {
      position: absolute;
      top: 14px;
      left: 18px;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 11px;
      border-radius: 999px;
      background: rgba(4, 11, 26, 0.72);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(125, 211, 252, 0.3);
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 0.08em;
      color: var(--accent-frost);
    }

    .post-body {
      padding: 22px 24px 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
      flex: 1;
    }

    .post-title {
      font-size: 21px;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: var(--text-primary);
      line-height: 1.36;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      transition: color 0.2s ease;
    }

    .latest-post-card:hover .post-title {
      color: var(--accent-frost);
    }

    .post-excerpt {
      font-size: 13.5px;
      line-height: 1.72;
      color: var(--text-secondary);
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .post-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 12px;
      margin-top: auto;
      border-top: 1px solid rgba(125, 211, 252, 0.11);
      font-size: 12px;
      color: var(--text-secondary);
    }

    .post-date {
      font-family: 'JetBrains Mono', monospace;
      color: var(--text-muted);
    }

    .post-read-more {
      color: var(--accent-ice);
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: transform 0.22s ease, color 0.22s ease;
    }

    .latest-post-card:hover .post-read-more {
      transform: translateX(4px);
      color: var(--accent-frost);
    }

    /* -------------------------------------------------------------------------
     * 8. 月度日历卡（与最新文章卡等高呼应）
     * ------------------------------------------------------------------------- */
    .calendar-card {
      grid-column: span 5;
      padding: 20px 22px 18px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
    }

    .cal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .cal-month-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--text-primary);
      letter-spacing: -0.01em;
    }

    .cal-nav {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .cal-btn {
      width: 28px;
      height: 28px;
      border-radius: 9px;
      border: 1px solid var(--control-border);
      background: var(--control-bg);
      color: var(--text-secondary);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 12px;
      font-weight: 600;
      transition: all 0.2s ease;
    }

    .cal-btn:hover {
      color: var(--text-primary);
      border-color: var(--control-border-hover);
      background: var(--control-bg-hover);
    }

    .cal-weekdays,
    .cal-days {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 4px;
      text-align: center;
    }

    .cal-weekdays span {
      font-size: 11px;
      font-weight: 600;
      color: var(--text-muted);
      padding-bottom: 4px;
    }

    .cal-day {
      aspect-ratio: 1;
      max-height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 500;
      border-radius: 10px;
      color: var(--text-secondary);
      transition: all 0.18s ease;
      margin: 0 auto;
      width: 100%;
    }

    .cal-day.current-month {
      color: rgba(241, 247, 255, 0.86);
    }

    .cal-day.weekend {
      color: rgba(155, 176, 204, 0.66);
    }

    .cal-day.other-month {
      color: rgba(100, 123, 154, 0.34);
    }

    .cal-day.today {
      background: var(--accent-gradient);
      color: #FFFFFF;
      font-weight: 700;
      box-shadow: 0 4px 16px rgba(14, 165, 233, 0.56);
    }

    .cal-day.current-month:not(.today):hover {
      background: rgba(56, 189, 248, 0.14);
      color: var(--text-primary);
    }

    .cal-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 10px;
      border-top: 1px solid rgba(125, 211, 252, 0.1);
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: var(--text-muted);
    }

    .cal-footer strong {
      color: var(--accent-ice);
      font-weight: 600;
    }

    /* -------------------------------------------------------------------------
     * 9. 随机推荐卡（轻盈引文卡）
     * ------------------------------------------------------------------------- */
    .recommend-card {
      grid-column: span 5;
      padding: 20px 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }

    .rec-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }

    .shuffle-btn {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 5px 10px;
      border-radius: 9px;
      border: 1px solid var(--control-border);
      background: var(--control-bg);
      color: var(--accent-ice);
      font-size: 11.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.22s ease;
    }

    .shuffle-btn:hover {
      border-color: var(--control-border-hover);
      background: var(--control-bg-hover);
      color: var(--accent-frost);
    }

    .shuffle-btn.spinning svg {
      animation: spinOnce 0.45s ease;
    }

    @keyframes spinOnce {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .rec-content {
      position: relative;
      padding-left: 14px;
      border-left: 2px solid rgba(56, 189, 248, 0.42);
      transition: opacity 0.22s ease;
    }

    .rec-content.fading {
      opacity: 0;
    }

    .rec-tag {
      display: inline-block;
      font-size: 10.5px;
      font-weight: 600;
      color: var(--accent-ice);
      background: rgba(14, 165, 233, 0.14);
      border: 1px solid rgba(125, 211, 252, 0.2);
      padding: 2px 8px;
      border-radius: 6px;
      margin-bottom: 8px;
    }

    .rec-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--text-primary);
      line-height: 1.38;
      margin-bottom: 6px;
    }

    .rec-desc {
      font-size: 12.5px;
      line-height: 1.66;
      color: var(--text-secondary);
    }

    /* -------------------------------------------------------------------------
     * 10. 音乐小卡（舒展深空黑胶播放器）
     * ------------------------------------------------------------------------- */
    .music-card {
      grid-column: span 7;
      padding: 20px 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 16px;
    }

    .music-top {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .vinyl-disc {
      width: 58px;
      height: 58px;
      border-radius: 50%;
      background:
        conic-gradient(from 40deg, rgba(186, 230, 253, 0.22) 0deg, transparent 40deg, transparent 180deg, rgba(56, 189, 248, 0.2) 210deg, transparent 250deg),
        radial-gradient(circle at center, #060e20 0 17%, #38BDF8 18% 22%, #0a1730 23% 44%, rgba(125, 211, 252, 0.26) 45% 46.5%, #071226 47% 72%, rgba(56, 189, 248, 0.18) 73% 74%, #050c1d 75% 100%);
      border: 1px solid rgba(125, 211, 252, 0.34);
      box-shadow: 0 0 22px rgba(14, 165, 233, 0.28);
      flex-shrink: 0;
      animation: vinylSpin 9s linear infinite;
      animation-play-state: paused;
    }

    .music-card.playing .vinyl-disc {
      animation-play-state: running;
    }

    @keyframes vinylSpin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .music-info {
      flex: 1;
      min-width: 0;
    }

    .music-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--text-primary);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .music-artist {
      font-size: 12.5px;
      color: var(--text-secondary);
      margin-top: 3px;
    }

    .music-bars {
      display: flex;
      align-items: flex-end;
      gap: 3px;
      height: 20px;
      padding: 0 2px;
    }

    .music-bars span {
      width: 3px;
      height: 6px;
      border-radius: 999px;
      background: var(--accent-gradient);
      transition: height 0.2s ease;
    }

    .music-card.playing .music-bars span {
      animation: eqBounce 0.9s ease-in-out infinite alternate;
    }

    .music-card.playing .music-bars span:nth-child(2) { animation-delay: 0.2s; }
    .music-card.playing .music-bars span:nth-child(3) { animation-delay: 0.45s; }
    .music-card.playing .music-bars span:nth-child(4) { animation-delay: 0.15s; }

    @keyframes eqBounce {
      0% { height: 4px; }
      100% { height: 20px; }
    }

    .music-progress-row {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: var(--text-muted);
    }

    .music-progress-bar {
      flex: 1;
      height: 6px;
      border-radius: 999px;
      background: rgba(148, 163, 184, 0.16);
      cursor: pointer;
      overflow: hidden;
      position: relative;
    }

    .music-progress-fill {
      width: 0%;
      height: 100%;
      border-radius: 999px;
      background: var(--accent-gradient);
      box-shadow: 0 0 12px rgba(56, 189, 248, 0.72);
    }

    .music-controls {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .music-btn-group {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .music-ctrl-btn {
      width: 34px;
      height: 34px;
      border-radius: 11px;
      border: 1px solid var(--control-border);
      background: var(--control-bg);
      color: var(--text-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .music-ctrl-btn:hover {
      border-color: var(--control-border-hover);
      background: var(--control-bg-hover);
    }

    .music-ctrl-btn.play-main {
      width: 38px;
      height: 38px;
      background: var(--accent-gradient);
      border-color: rgba(186, 230, 253, 0.28);
      box-shadow: var(--accent-glow);
    }

    .music-mode-hint {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: var(--text-muted);
      letter-spacing: 0.04em;
    }

    /* Toast 提示 */
    .toast-banner {
      position: fixed;
      top: 22px;
      left: 50%;
      transform: translate(-50%, -24px);
      z-index: var(--z-toast);
      padding: 10px 18px;
      border-radius: 999px;
      background: rgba(8, 18, 38, 0.9);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(125, 211, 252, 0.42);
      color: var(--text-primary);
      font-size: 13px;
      font-weight: 500;
      box-shadow: 0 12px 30px -6px rgba(2, 132, 199, 0.42);
      opacity: 0;
      pointer-events: none;
      transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .toast-banner.show {
      opacity: 1;
      transform: translate(-50%, 0);
    }

    /* =========================================================================
     * 响应式精密适配（平板 / 手机桌面模式 / 手机竖屏）
     * ========================================================================= */
    @media (max-width: 1120px) {
      .page-wrapper {
        grid-template-columns: 1fr;
        padding: 20px 18px 68px;
        gap: 18px;
      }

      /* 侧栏优雅变形为顶部紧凑导航头，彻底消除左侧长空白柱 */
      .sidebar-card {
        position: static;
        padding: 16px 18px;
        gap: 14px;
      }

      .sidebar-mobile-actions {
        display: flex;
      }

      .sidebar-divider,
      .nav-label,
      .sidebar-telemetry,
      .sidebar-footer {
        display: none;
      }

      .nav-menu {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
      }

      .nav-link {
        justify-content: center;
        padding: 9px 10px;
        font-size: 13px;
      }

      .nav-link.active::before {
        display: none;
      }

      .art-card { grid-column: span 8; min-height: 252px; }
      .clock-card { grid-column: span 4; min-height: 252px; }
      .hi-card { grid-column: span 7; }
      .social-like-col { grid-column: span 5; }
      .latest-post-card { grid-column: span 7; }
      .calendar-card { grid-column: span 5; }
      .recommend-card { grid-column: span 5; }
      .music-card { grid-column: span 7; }
    }

    @media (max-width: 820px) {
      .bento-grid {
        gap: 15px;
      }

      .art-card,
      .clock-card,
      .hi-card,
      .social-like-col,
      .latest-post-card,
      .calendar-card,
      .recommend-card,
      .music-card {
        grid-column: span 12;
      }

      .clock-card {
        min-height: 206px;
      }

      .social-like-col {
        gap: 15px;
      }
    }

    @media (max-width: 560px) {
      .page-wrapper {
        padding: 14px 14px 72px;
        gap: 14px;
      }

      .bento-card {
        border-radius: 20px;
      }

      .sidebar-card {
        padding: 14px;
        gap: 12px;
      }

      .nav-menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
      }

      .nav-link {
        padding: 9px 8px;
        font-size: 12.5px;
      }

      .art-card {
        min-height: 236px;
        padding: 16px 18px 18px;
      }

      .art-coord-pill {
        display: none;
      }

      .art-title {
        font-size: 20px;
      }

      .art-subtitle {
        font-size: 12.5px;
      }

      .hi-card {
        padding: 20px 18px;
      }

      .hi-title {
        font-size: 26px;
      }

      .post-cover-wrap {
        height: 138px;
      }

      .post-body {
        padding: 18px;
      }

      .post-title {
        font-size: 18px;
      }

      .calendar-card,
      .recommend-card,
      .music-card,
      .social-card {
        padding: 18px;
      }

      .like-card {
        padding: 15px 18px;
      }

      .splash-header {
        left: 14px;
        right: 14px;
      }

      .splash-brand-pill span:last-child {
        font-size: 10.5px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
      }
    }

    /* -------------------------------------------------------------------------
     * 11. 服务器状态卡（Komari 实时节点监控 · Deep Space Cyber Blue 2.0）
     * ------------------------------------------------------------------------- */
    .server-status-card {
      grid-column: span 12;
      background: rgba(13, 22, 42, 0.62);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(56, 189, 248, 0.16);
      padding: 22px 24px 24px;
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .srv-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      position: relative;
      z-index: 1;
    }

    .srv-title-group {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .srv-icon-badge {
      width: 38px;
      height: 38px;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.22), rgba(56, 189, 248, 0.08));
      border: 1px solid rgba(56, 189, 248, 0.28);
      color: #38BDF8;
      flex-shrink: 0;
      box-shadow: 0 0 18px rgba(14, 165, 233, 0.18);
    }

    .srv-title-text {
      display: flex;
      flex-direction: column;
      gap: 2px;
      min-width: 0;
    }

    .srv-title {
      font-size: 17px;
      font-weight: 700;
      color: #F0F7FF;
      letter-spacing: -0.01em;
      line-height: 1.25;
    }

    .srv-subtitle {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 500;
      letter-spacing: 0.1em;
      color: #94A3B8;
      text-transform: uppercase;
    }

    .srv-header-right {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }

    .srv-summary-pill {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 12px;
      border-radius: 999px;
      background: rgba(15, 29, 58, 0.72);
      border: 1px solid rgba(56, 189, 248, 0.2);
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 600;
      color: #F0F7FF;
    }

    .srv-summary-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #2DD4BF;
      box-shadow: 0 0 10px rgba(45, 212, 191, 0.85);
      animation: srvPulse 2.2s ease-in-out infinite;
    }

    .srv-summary-dot.is-offline {
      background: #94A3B8;
      box-shadow: none;
      animation: none;
    }

    .srv-summary-dot.is-warn {
      background: #FBBF24;
      box-shadow: 0 0 10px rgba(251, 191, 36, 0.75);
    }

    @keyframes srvPulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.55; transform: scale(0.85); }
    }

    .srv-channel-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(14, 165, 233, 0.1);
      border: 1px solid rgba(56, 189, 248, 0.18);
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 500;
      color: #38BDF8;
    }

    .srv-panel-link {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 6px 11px;
      border-radius: 999px;
      background: rgba(15, 29, 58, 0.65);
      border: 1px solid rgba(56, 189, 248, 0.18);
      font-size: 12px;
      font-weight: 500;
      color: #94A3B8;
      text-decoration: none;
      transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease;
    }

    .srv-panel-link:hover {
      color: #F0F7FF;
      border-color: rgba(56, 189, 248, 0.45);
      background: rgba(14, 165, 233, 0.16);
    }

    .srv-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(238px, 1fr));
      gap: 12px;
      position: relative;
      z-index: 1;
    }

    .srv-node {
      position: relative;
      display: flex;
      flex-direction: column;
      gap: 11px;
      padding: 14px 15px;
      border-radius: 16px;
      background: rgba(8, 15, 32, 0.64);
      border: 1px solid rgba(56, 189, 248, 0.14);
      transition: border-color 0.22s ease, background 0.22s ease, transform 0.22s ease;
    }

    .srv-node:hover {
      border-color: rgba(56, 189, 248, 0.34);
      background: rgba(11, 21, 44, 0.78);
      transform: translateY(-2px);
    }

    .srv-node.is-offline {
      opacity: 0.72;
      border-color: rgba(148, 163, 184, 0.14);
    }

    .srv-node.is-offline:hover {
      opacity: 0.88;
      border-color: rgba(248, 113, 113, 0.28);
    }

    .srv-node-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }

    .srv-node-identity {
      display: flex;
      align-items: center;
      gap: 7px;
      min-width: 0;
    }

    .srv-node-flag {
      font-size: 15px;
      line-height: 1;
      flex-shrink: 0;
    }

    .srv-node-name {
      font-size: 14px;
      font-weight: 700;
      color: #F0F7FF;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .srv-status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 2px 8px;
      border-radius: 999px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 600;
      flex-shrink: 0;
    }

    .srv-status-badge.online {
      color: #2DD4BF;
      background: rgba(45, 212, 191, 0.12);
      border: 1px solid rgba(45, 212, 191, 0.28);
    }

    .srv-status-badge.offline {
      color: #F87171;
      background: rgba(248, 113, 113, 0.1);
      border: 1px solid rgba(248, 113, 113, 0.24);
    }

    .srv-status-badge.warning {
      color: #FBBF24;
      background: rgba(251, 191, 36, 0.13);
      border: 1px solid rgba(251, 191, 36, 0.32);
    }

    .srv-status-badge i {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: currentColor;
      display: inline-block;
    }

    /* 延迟高亮区（重点突出） */
    .srv-latency-box {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 8px;
      padding: 9px 11px;
      border-radius: 11px;
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(15, 23, 42, 0.65) 100%);
      border: 1px solid rgba(56, 189, 248, 0.16);
    }

    .srv-latency-main {
      display: flex;
      align-items: baseline;
      gap: 6px;
      min-width: 0;
    }

    .srv-latency-label {
      font-size: 11px;
      color: #94A3B8;
      font-weight: 500;
    }

    .srv-latency-val {
      font-family: 'JetBrains Mono', monospace;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: -0.02em;
      line-height: 1.1;
    }

    .srv-latency-val.lat-good { color: #34D399; text-shadow: 0 0 12px rgba(52, 211, 153, 0.32); }
    .srv-latency-val.lat-mid  { color: #38BDF8; text-shadow: 0 0 12px rgba(56, 189, 248, 0.32); }
    .srv-latency-val.lat-warn { color: #FBBF24; text-shadow: 0 0 12px rgba(251, 191, 36, 0.28); }
    .srv-latency-val.lat-bad  { color: #F87171; text-shadow: 0 0 12px rgba(248, 113, 113, 0.3); }
    .srv-latency-val.lat-none { color: #64748B; }

    .srv-loss-tag {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 600;
      white-space: nowrap;
    }

    .srv-loss-tag.loss-ok   { color: #34D399; }
    .srv-loss-tag.loss-warn { color: #FBBF24; }
    .srv-loss-tag.loss-bad  { color: #F87171; }
    .srv-loss-tag.loss-none { color: #64748B; }

    /* CPU / 内存条 */
    .srv-bars {
      display: flex;
      flex-direction: column;
      gap: 7px;
    }

    .srv-bar-row {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .srv-bar-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 11px;
      color: #94A3B8;
    }

    .srv-bar-val {
      font-family: 'JetBrains Mono', monospace;
      font-weight: 600;
      color: #F0F7FF;
      font-size: 11px;
    }

    .srv-bar-track {
      height: 5px;
      width: 100%;
      border-radius: 999px;
      background: rgba(148, 163, 184, 0.14);
      overflow: hidden;
    }

    .srv-bar-fill {
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, #0EA5E9, #38BDF8);
      transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .srv-bar-fill.is-ram {
      background: linear-gradient(90deg, #0284C7, #2DD4BF);
    }

    .srv-bar-fill.is-warn {
      background: linear-gradient(90deg, #F59E0B, #FBBF24);
    }

    .srv-bar-fill.is-high {
      background: linear-gradient(90deg, #EF4444, #F87171);
    }

    /* 负载 & 上下行速率 */
    .srv-meta-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding-top: 8px;
      border-top: 1px solid rgba(56, 189, 248, 0.1);
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      color: #94A3B8;
      flex-wrap: wrap;
    }

    .srv-meta-item {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
    }

    .srv-net-up   { color: #38BDF8; }
    .srv-net-down { color: #2DD4BF; }

    /* 兜底 / 加载态 */
    .srv-state-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 28px 16px;
      border-radius: 16px;
      background: rgba(8, 15, 32, 0.48);
      border: 1px dashed rgba(56, 189, 248, 0.2);
      text-align: center;
      position: relative;
      z-index: 1;
    }

    .srv-state-title {
      font-size: 14px;
      font-weight: 600;
      color: #F0F7FF;
    }

    .srv-state-desc {
      font-size: 12px;
      color: #94A3B8;
    }

    .srv-retry-btn {
      margin-top: 4px;
      padding: 6px 14px;
      border-radius: 999px;
      border: 1px solid rgba(56, 189, 248, 0.34);
      background: rgba(14, 165, 233, 0.14);
      color: #38BDF8;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .srv-retry-btn:hover {
      background: rgba(14, 165, 233, 0.26);
      border-color: rgba(56, 189, 248, 0.6);
      color: #F0F7FF;
    }

    @media (max-width: 820px) {
      .server-status-card {
        grid-column: span 12;
      }
      .srv-grid {
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
      }
    }

    @media (max-width: 560px) {
      .server-status-card {
        padding: 18px;
        gap: 14px;
      }
      .srv-grid {
        grid-template-columns: 1fr;
      }
      .srv-channel-pill {
        display: none;
      }
    }

    /* =========================================================================
     * 12. 日/夜双模式切换按钮（收纳进导航栏 + 地球开屏右上角）与平滑过渡
     * ========================================================================= */
    .page-wrapper {
      padding-bottom: 86px;
    }

    .sidebar-header-actions {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
    }

    .sidebar-theme-btn {
      height: 32px;
      padding: 0 10px 0 8px;
      font-size: 11.5px;
      gap: 6px;
    }

    @media (min-width: 1121px) {
      .sidebar-theme-btn {
        width: 34px;
        height: 34px;
        padding: 0;
        justify-content: center;
      }
      .sidebar-theme-btn .theme-label {
        display: none;
      }
    }

    .splash-header-actions {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      pointer-events: auto;
    }

    .theme-toggle-btn {
      pointer-events: auto;
      appearance: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      height: 36px;
      padding: 0 13px 0 10px;
      border-radius: 999px;
      border: 1px solid rgba(125, 211, 252, 0.28);
      background: rgba(12, 23, 46, 0.68);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      box-shadow: var(--card-rim-subtle), 0 8px 22px -10px rgba(2, 132, 199, 0.42);
      color: var(--text-primary);
      font-family: inherit;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.02em;
      cursor: pointer;
      transition:
        background 0.32s ease,
        border-color 0.28s ease,
        color 0.28s ease,
        box-shadow 0.3s ease,
        transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
      white-space: nowrap;
      user-select: none;
    }

    .theme-toggle-btn:hover {
      border-color: rgba(125, 211, 252, 0.62);
      background: rgba(14, 165, 233, 0.22);
      box-shadow: var(--card-rim-top), 0 10px 26px -8px rgba(56, 189, 248, 0.45);
      transform: translateY(-1px);
    }

    .theme-toggle-btn:active {
      transform: translateY(0) scale(0.97);
    }

    .theme-toggle-btn:focus-visible {
      outline: 2px solid var(--accent-end);
      outline-offset: 2px;
    }

    .theme-icon-wrap {
      position: relative;
      width: 17px;
      height: 17px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .theme-icon-wrap svg {
      position: absolute;
      inset: 0;
      width: 17px;
      height: 17px;
      transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
    }

    /* 夜间模式：显示月亮图标，隐藏太阳图标 */
    .theme-icon-moon {
      opacity: 1;
      transform: rotate(0deg) scale(1);
      color: #7DD3FC;
    }

    .theme-icon-sun {
      opacity: 0;
      transform: rotate(-90deg) scale(0.5);
      color: #F59E0B;
    }

    /* 日间模式：显示太阳图标，隐藏月亮图标 */
    html[data-theme="day"] .theme-icon-moon {
      opacity: 0;
      transform: rotate(90deg) scale(0.5);
    }

    html[data-theme="day"] .theme-icon-sun {
      opacity: 1;
      transform: rotate(0deg) scale(1);
    }

    /* 切换时的平滑过渡（避免对渐变背景强行插值导致白闪） */
    html.theme-transitioning body,
    html.theme-transitioning .bento-card,
    html.theme-transitioning .sidebar-telemetry,
    html.theme-transitioning .nav-link,
    html.theme-transitioning .clock-display-well,
    html.theme-transitioning .seg-digit .seg,
    html.theme-transitioning .social-square,
    html.theme-transitioning .like-btn-circle,
    html.theme-transitioning .cal-day,
    html.theme-transitioning .music-ctrl-btn,
    html.theme-transitioning .srv-node,
    html.theme-transitioning .srv-latency-box,
    html.theme-transitioning .srv-summary-pill,
    html.theme-transitioning .srv-panel-link,
    html.theme-transitioning .srv-state-box,
    html.theme-transitioning .splash-brand-pill,
    html.theme-transitioning .splash-skip-btn,
    html.theme-transitioning .visitor-capsule,
    html.theme-transitioning .globe-reopen-fab,
    html.theme-transitioning .art-visual-day,
    html.theme-transitioning .toast-banner {
      transition:
        background-color 0.28s ease,
        color 0.24s ease,
        border-color 0.26s ease,
        box-shadow 0.28s ease,
        fill 0.24s ease !important;
    }

    /* 顶部艺术卡：日间晴空层（夜间隐藏，日间淡入） */
    .art-visual-day {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.45s ease;
    }

    .art-visual-day svg {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .art-card:hover .art-visual-day svg {
      transform: scale(1.035);
    }

    /* =========================================================================
     * 13. 日间模式（浅蓝暖黄数字花园 · 原浅色版配色全模块适配）
     *     底色 #d4e8f3 | 品牌色 #2fcbe7 | 主文字 #5B423F | 次要文字 #8b7667
     * ========================================================================= */
    html[data-theme="day"] {
      --bg-deep-start: #d4e8f3;
      --bg-deep-mid: #dff0f8;
      --bg-deep-end: #eef7fc;
      --glow-top-left: rgba(255, 224, 138, 0.62);
      --glow-top-right: rgba(47, 203, 231, 0.32);
      --glow-bottom-right: rgba(47, 203, 231, 0.34);

      /* 白色半透明玻璃卡片层级 */
      --card-bg-hero: linear-gradient(155deg, rgba(255, 255, 255, 0.84) 0%, rgba(248, 252, 255, 0.76) 100%);
      --card-bg: linear-gradient(160deg, rgba(255, 255, 255, 0.76) 0%, rgba(247, 252, 255, 0.68) 100%);
      --card-bg-instrument: linear-gradient(160deg, rgba(255, 255, 255, 0.82) 0%, rgba(242, 249, 253, 0.76) 100%);
      --card-bg-subtle: rgba(255, 255, 255, 0.72);

      --card-border: rgba(255, 255, 255, 0.82);
      --card-border-strong: rgba(47, 203, 231, 0.34);
      --card-border-hover: rgba(47, 203, 231, 0.62);
      --card-rim-top: inset 0 1px 0 rgba(255, 255, 255, 0.96);
      --card-rim-subtle: inset 0 1px 0 rgba(255, 255, 255, 0.86);
      --card-shadow: 0 14px 36px -18px rgba(91, 66, 63, 0.16), 0 2px 10px -2px rgba(47, 203, 231, 0.1);
      --card-shadow-hover: 0 22px 46px -16px rgba(47, 203, 231, 0.28), 0 0 0 1px rgba(47, 203, 231, 0.26);

      /* 文字与品牌强调色 */
      --text-primary: #5B423F;
      --text-secondary: #8b7667;
      --text-muted: #9e8a7c;
      --accent-start: #16b2cf;
      --accent-mid: #2fcbe7;
      --accent-end: #5ad9f0;
      --accent-ice: #0e8da8;
      --accent-frost: #ffffff;
      --accent-gradient: linear-gradient(135deg, #16b2cf 0%, #2fcbe7 52%, #5ad9f0 100%);
      --accent-glow: 0 8px 24px -6px rgba(47, 203, 231, 0.52);
      --clock-glow: none;

      /* 控件表面 */
      --control-bg: rgba(255, 255, 255, 0.68);
      --control-bg-hover: rgba(47, 203, 231, 0.14);
      --control-border: rgba(47, 203, 231, 0.24);
      --control-border-hover: rgba(47, 203, 231, 0.58);
      color-scheme: light;
    }

    html[data-theme="day"] body {
      background:
        radial-gradient(ellipse 78% 58% at 14% 6%, rgba(255, 232, 163, 0.56) 0%, rgba(255, 232, 163, 0.16) 44%, transparent 74%),
        radial-gradient(ellipse 76% 58% at 88% 10%, rgba(47, 203, 231, 0.3) 0%, rgba(125, 219, 240, 0.12) 45%, transparent 74%),
        radial-gradient(ellipse 84% 60% at 50% 98%, rgba(255, 240, 194, 0.45) 0%, transparent 68%),
        #d4e8f3;
    }

    html[data-theme="day"] .space-ambient::before {
      background: radial-gradient(circle, rgba(255, 224, 138, 0.58) 0%, rgba(255, 238, 186, 0.2) 46%, transparent 72%);
    }

    html[data-theme="day"] .space-ambient::after {
      background: radial-gradient(circle, rgba(47, 203, 231, 0.32) 0%, rgba(125, 219, 240, 0.12) 46%, transparent 72%);
    }

    html[data-theme="day"] .space-grid-overlay {
      background-image:
        radial-gradient(rgba(91, 66, 63, 0.08) 1px, transparent 1px),
        radial-gradient(rgba(47, 203, 231, 0.16) 1px, transparent 1px);
    }

    html[data-theme="day"] .cursor-halo {
      background: radial-gradient(circle, rgba(47, 203, 231, 0.16) 0%, rgba(255, 216, 122, 0.11) 38%, transparent 70%);
    }

    html[data-theme="day"] .bento-card::after {
      background: radial-gradient(
        460px circle at var(--mx, 50%) var(--my, 50%),
        rgba(47, 203, 231, 0.13),
        transparent 56%
      );
    }

    html[data-theme="day"] .pulse-dot {
      background: #2fcbe7;
      box-shadow: 0 0 8px rgba(47, 203, 231, 0.85), 0 0 16px rgba(47, 203, 231, 0.45);
    }

    html[data-theme="day"] .badge-soft {
      color: #0e8da8;
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.3);
    }

    /* 日间切换按钮 */
    html[data-theme="day"] .theme-toggle-btn {
      background: rgba(255, 255, 255, 0.8);
      border-color: rgba(47, 203, 231, 0.34);
      color: #5B423F;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95), 0 8px 20px -10px rgba(91, 66, 63, 0.2);
    }

    html[data-theme="day"] .theme-toggle-btn:hover {
      background: rgba(255, 255, 255, 0.96);
      border-color: #2fcbe7;
      box-shadow: inset 0 1px 0 #ffffff, 0 10px 24px -8px rgba(47, 203, 231, 0.36);
    }

    /* 日间：3D 地球开屏层（浅空背景 + 黄蓝光晕） */
    html[data-theme="day"] #globe-splash {
      background:
        radial-gradient(ellipse 80% 60% at 18% 14%, rgba(255, 232, 163, 0.56) 0%, transparent 65%),
        radial-gradient(ellipse 75% 58% at 84% 82%, rgba(47, 203, 231, 0.34) 0%, transparent 66%),
        radial-gradient(ellipse 100% 90% at 50% 44%, #eef7fc 0%, #d4e8f3 66%, #c2dfef 100%);
    }

    html[data-theme="day"] #globe-splash::before {
      background: radial-gradient(circle, rgba(255, 232, 163, 0.36) 0%, rgba(47, 203, 231, 0.16) 42%, transparent 68%);
    }

    html[data-theme="day"] .splash-brand-pill,
    html[data-theme="day"] .splash-skip-btn,
    html[data-theme="day"] .visitor-capsule {
      background: rgba(255, 255, 255, 0.78);
      border-color: rgba(47, 203, 231, 0.34);
      color: #5B423F;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95), 0 10px 26px -10px rgba(91, 66, 63, 0.16);
    }

    html[data-theme="day"] .splash-skip-btn:hover {
      background: rgba(255, 255, 255, 0.95);
      border-color: #2fcbe7;
      box-shadow: 0 8px 22px -6px rgba(47, 203, 231, 0.38);
    }

    html[data-theme="day"] .hub-node-tag {
      background: rgba(255, 255, 255, 0.88);
      border-color: rgba(47, 203, 231, 0.6);
      color: #5B423F;
      box-shadow: 0 6px 18px rgba(91, 66, 63, 0.14), 0 0 10px rgba(47, 203, 231, 0.22);
    }

    html[data-theme="day"] .hub-node-tag .hub-ping {
      background: #2fcbe7;
      box-shadow: 0 0 8px rgba(47, 203, 231, 0.8);
    }

    html[data-theme="day"] .visitor-node-tag {
      background: rgba(255, 255, 255, 0.86);
      border-color: rgba(245, 158, 11, 0.55);
      color: #5B423F;
      box-shadow: 0 4px 14px rgba(91, 66, 63, 0.14);
    }

    html[data-theme="day"] .swipe-enter-trigger {
      color: #5B423F;
    }

    html[data-theme="day"] .swipe-enter-trigger:hover {
      color: #0e8da8;
    }

    html[data-theme="day"] .swipe-hint-text {
      text-shadow: 0 1px 10px rgba(255, 255, 255, 0.85);
    }

    html[data-theme="day"] .charge-track {
      background: rgba(91, 66, 63, 0.12);
      border-color: rgba(47, 203, 231, 0.3);
    }

    html[data-theme="day"] .charge-fill {
      box-shadow: 0 0 10px rgba(47, 203, 231, 0.65);
    }

    html[data-theme="day"] .globe-reopen-fab {
      background: rgba(255, 255, 255, 0.84);
      border-color: rgba(47, 203, 231, 0.36);
      color: #0e8da8;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95), 0 10px 24px -8px rgba(91, 66, 63, 0.2);
    }

    html[data-theme="day"] .globe-reopen-fab:hover {
      border-color: #2fcbe7;
      color: #5B423F;
      background: rgba(255, 255, 255, 0.96);
      box-shadow: inset 0 1px 0 #ffffff, 0 12px 26px -6px rgba(47, 203, 231, 0.4);
    }

    /* 日间：左侧导航卡 */
    html[data-theme="day"] .avatar-ring {
      background: linear-gradient(135deg, #2fcbe7 0%, #7de4f5 52%, #f8d477 100%);
      box-shadow: 0 6px 18px -4px rgba(47, 203, 231, 0.42);
    }

    html[data-theme="day"] .avatar-inner {
      background: radial-gradient(circle at 30% 25%, #ffffff, #dff3fb 78%);
      color: #5B423F;
    }

    html[data-theme="day"] .sidebar-divider {
      background: linear-gradient(90deg, rgba(47, 203, 231, 0.28) 0%, rgba(91, 66, 63, 0.06) 100%);
    }

    html[data-theme="day"] .nav-link:hover {
      color: #5B423F;
      background: rgba(47, 203, 231, 0.1);
      border-color: rgba(47, 203, 231, 0.24);
    }

    html[data-theme="day"] .nav-link.active {
      color: #0b7a93;
      background: linear-gradient(90deg, rgba(47, 203, 231, 0.22) 0%, rgba(47, 203, 231, 0.06) 100%);
      border-color: rgba(47, 203, 231, 0.36);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 6px 16px -10px rgba(47, 203, 231, 0.45);
    }

    html[data-theme="day"] .nav-link.active::before {
      background: linear-gradient(180deg, #5ad9f0 0%, #16b2cf 100%);
      box-shadow: 0 0 8px rgba(47, 203, 231, 0.65);
    }

    html[data-theme="day"] .nav-link.active svg {
      color: #0e8da8;
    }

    html[data-theme="day"] .sidebar-telemetry {
      background: rgba(255, 255, 255, 0.62);
      border-color: rgba(47, 203, 231, 0.22);
    }

    html[data-theme="day"] .earth-mini-btn {
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.34);
      color: #0e8da8;
    }

    html[data-theme="day"] .earth-mini-btn:hover {
      background: rgba(47, 203, 231, 0.24);
      border-color: #2fcbe7;
      color: #5B423F;
    }

    html[data-theme="day"] .write-cta {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.45);
    }

    html[data-theme="day"] .write-cta:hover {
      box-shadow: 0 12px 26px -6px rgba(47, 203, 231, 0.6);
    }

    /* 日间：顶部艺术卡 */
    html[data-theme="day"] .art-visual-day {
      opacity: 1;
    }

    html[data-theme="day"] .art-scrim {
      background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.12) 45%, rgba(255, 255, 255, 0.84) 100%),
        linear-gradient(90deg, rgba(255, 255, 255, 0.46) 0%, transparent 58%);
    }

    html[data-theme="day"] .art-tag {
      color: #5B423F;
      background: rgba(255, 255, 255, 0.78);
      border-color: rgba(47, 203, 231, 0.36);
    }

    html[data-theme="day"] .art-coord-pill {
      color: #5B423F;
      background: rgba(255, 255, 255, 0.7);
      border-color: rgba(47, 203, 231, 0.28);
    }

    html[data-theme="day"] .art-title {
      color: #5B423F;
      text-shadow: 0 2px 14px rgba(255, 255, 255, 0.85);
    }

    html[data-theme="day"] .art-subtitle {
      color: #8b7667;
    }

    /* 日间：七段时钟卡 */
    html[data-theme="day"] .clock-display-well {
      background:
        radial-gradient(circle at 50% 50%, rgba(47, 203, 231, 0.12) 0%, rgba(235, 246, 252, 0.9) 78%);
      border-color: rgba(47, 203, 231, 0.24);
      box-shadow: inset 0 2px 12px rgba(91, 66, 63, 0.06);
    }

    html[data-theme="day"] .seven-seg-wrap {
      filter: drop-shadow(0 0 8px rgba(47, 203, 231, 0.24));
    }

    html[data-theme="day"] .seg-digit .seg {
      fill: rgba(91, 66, 63, 0.08);
    }

    html[data-theme="day"] .seg-digit .seg.on {
      fill: #5B423F;
    }

    html[data-theme="day"] .seg-digit.sm .seg.on {
      fill: #16a8c6;
    }

    html[data-theme="day"] .seg-colon span {
      background: #2fcbe7;
      box-shadow: 0 0 8px rgba(47, 203, 231, 0.65);
    }

    /* 日间：Hi 问候卡 */
    html[data-theme="day"] .hi-greeting-pill {
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.34);
      color: #0e8da8;
    }

    html[data-theme="day"] .hi-title .accent-name {
      background: linear-gradient(115deg, #0e8da8 8%, #2fcbe7 56%, #18b3d1 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    html[data-theme="day"] .hi-tag-chip {
      color: #5B423F;
      background: rgba(255, 255, 255, 0.72);
      border-color: rgba(91, 66, 63, 0.12);
    }

    html[data-theme="day"] .btn-primary-glow {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.42);
    }

    html[data-theme="day"] .btn-primary-glow:hover {
      box-shadow: 0 12px 26px -6px rgba(47, 203, 231, 0.58);
    }

    /* 日间：社交按钮与点赞卡 */
    html[data-theme="day"] .social-square svg {
      color: #16a8c6;
    }

    html[data-theme="day"] .social-square span {
      color: #5B423F;
    }

    html[data-theme="day"] .social-square:hover {
      background: rgba(255, 255, 255, 0.94);
      box-shadow: 0 8px 20px -6px rgba(47, 203, 231, 0.28);
    }

    html[data-theme="day"] .social-square:hover svg {
      color: #0e8da8;
    }

    html[data-theme="day"] .like-btn-circle {
      border-color: rgba(47, 203, 231, 0.34);
      background: rgba(47, 203, 231, 0.13);
      color: #16a8c6;
    }

    html[data-theme="day"] .like-card:hover .like-btn-circle {
      border-color: #2fcbe7;
      background: rgba(47, 203, 231, 0.22);
    }

    html[data-theme="day"] .like-card.liked .like-btn-circle {
      color: #ffffff;
      box-shadow: 0 6px 20px -4px rgba(47, 203, 231, 0.56);
    }

    html[data-theme="day"] .like-action-pill {
      color: #0e8da8;
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.3);
    }

    html[data-theme="day"] .like-card:hover .like-action-pill {
      background: rgba(47, 203, 231, 0.24);
      border-color: #2fcbe7;
    }

    html[data-theme="day"] .like-burst {
      color: #0e8da8;
    }

    /* 日间：最新文章卡 */
    html[data-theme="day"] .post-cover-wrap {
      background: #e4f3fa;
      border-bottom-color: rgba(47, 203, 231, 0.22);
    }

    html[data-theme="day"] .post-cover-wrap img {
      filter: brightness(0.98) contrast(1.02);
    }

    html[data-theme="day"] .latest-post-card:hover .post-cover-wrap img {
      filter: brightness(1.02) contrast(1.04);
    }

    html[data-theme="day"] .post-cover-fallback {
      background:
        radial-gradient(ellipse 68% 95% at 84% 18%, rgba(47, 203, 231, 0.28) 0%, rgba(47, 203, 231, 0.08) 48%, transparent 74%),
        radial-gradient(ellipse 56% 78% at 18% 82%, rgba(255, 224, 138, 0.48) 0%, transparent 68%),
        linear-gradient(135deg, #eef7fc 0%, #d4e8f3 100%);
    }

    html[data-theme="day"] .post-cover-fallback::before {
      background-image: radial-gradient(rgba(91, 66, 63, 0.12) 1px, transparent 1px);
    }

    html[data-theme="day"] .post-cover-fallback svg circle {
      stroke: rgba(14, 141, 168, 0.45);
    }

    html[data-theme="day"] .post-cover-fallback svg circle:last-child {
      fill: #2fcbe7;
      stroke: none;
    }

    html[data-theme="day"] .post-badge-float {
      background: rgba(255, 255, 255, 0.86);
      border-color: rgba(47, 203, 231, 0.36);
      color: #5B423F;
    }

    html[data-theme="day"] .latest-post-card:hover .post-title {
      color: #0e8da8;
    }

    html[data-theme="day"] .post-footer {
      border-top-color: rgba(91, 66, 63, 0.1);
    }

    html[data-theme="day"] .latest-post-card:hover .post-read-more {
      color: #16b2cf;
    }

    /* 日间：月度日历卡 */
    html[data-theme="day"] .cal-day.current-month {
      color: #5B423F;
    }

    html[data-theme="day"] .cal-day.weekend {
      color: #8b7667;
    }

    html[data-theme="day"] .cal-day.other-month {
      color: rgba(139, 118, 103, 0.38);
    }

    html[data-theme="day"] .cal-day.today {
      color: #ffffff;
      box-shadow: 0 4px 14px rgba(47, 203, 231, 0.48);
    }

    html[data-theme="day"] .cal-day.current-month:not(.today):hover {
      background: rgba(47, 203, 231, 0.16);
      color: #5B423F;
    }

    html[data-theme="day"] .cal-footer {
      border-top-color: rgba(91, 66, 63, 0.1);
    }

    /* 日间：随机推荐卡 */
    html[data-theme="day"] .shuffle-btn:hover {
      color: #5B423F;
    }

    html[data-theme="day"] .rec-content {
      border-left-color: rgba(47, 203, 231, 0.58);
    }

    html[data-theme="day"] .rec-tag {
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.28);
      color: #0e8da8;
    }

    /* 日间：音乐小卡 */
    html[data-theme="day"] .vinyl-disc {
      background:
        conic-gradient(from 40deg, rgba(255, 255, 255, 0.65) 0deg, transparent 42deg, transparent 180deg, rgba(47, 203, 231, 0.3) 210deg, transparent 250deg),
        radial-gradient(circle at center, #ffffff 0 17%, #2fcbe7 18% 23%, #4a3a38 24% 44%, rgba(255, 255, 255, 0.28) 45% 46.5%, #5b4744 47% 72%, rgba(47, 203, 231, 0.24) 73% 74%, #3d2e2c 75% 100%);
      border-color: rgba(47, 203, 231, 0.42);
      box-shadow: 0 8px 20px -6px rgba(91, 66, 63, 0.24);
    }

    html[data-theme="day"] .music-progress-bar {
      background: rgba(91, 66, 63, 0.12);
    }

    html[data-theme="day"] .music-progress-fill {
      box-shadow: 0 0 8px rgba(47, 203, 231, 0.5);
    }

    html[data-theme="day"] .music-ctrl-btn.play-main {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.45);
    }

    /* 日间：Toast 提示 */
    html[data-theme="day"] .toast-banner {
      background: rgba(255, 255, 255, 0.92);
      border-color: rgba(47, 203, 231, 0.44);
      color: #5B423F;
      box-shadow: 0 12px 28px -8px rgba(91, 66, 63, 0.18);
    }

    /* 日间：卡魔拉服务器状态模块（Komari 实时监控） */
    html[data-theme="day"] .server-status-card {
      background: linear-gradient(160deg, rgba(255, 255, 255, 0.8) 0%, rgba(246, 252, 255, 0.72) 100%);
      border-color: rgba(255, 255, 255, 0.84);
    }

    html[data-theme="day"] .srv-icon-badge {
      background: linear-gradient(135deg, rgba(47, 203, 231, 0.2), rgba(255, 232, 163, 0.28));
      border-color: rgba(47, 203, 231, 0.34);
      color: #0e8da8;
      box-shadow: 0 4px 14px -4px rgba(47, 203, 231, 0.28);
    }

    html[data-theme="day"] .srv-title {
      color: #5B423F;
    }

    html[data-theme="day"] .srv-subtitle {
      color: #8b7667;
    }

    html[data-theme="day"] .srv-summary-pill {
      background: rgba(255, 255, 255, 0.78);
      border-color: rgba(47, 203, 231, 0.3);
      color: #5B423F;
    }

    html[data-theme="day"] .srv-summary-dot {
      background: #10b981;
      box-shadow: 0 0 8px rgba(16, 185, 129, 0.55);
    }

    html[data-theme="day"] .srv-summary-dot.is-offline {
      background: #a18e80;
      box-shadow: none;
    }

    html[data-theme="day"] .srv-summary-dot.is-warn {
      background: #d97706;
      box-shadow: 0 0 8px rgba(217, 119, 6, 0.5);
    }

    html[data-theme="day"] .srv-channel-pill {
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.3);
      color: #0e8da8;
    }

    html[data-theme="day"] .srv-panel-link {
      background: rgba(255, 255, 255, 0.76);
      border-color: rgba(47, 203, 231, 0.26);
      color: #8b7667;
    }

    html[data-theme="day"] .srv-panel-link:hover {
      color: #5B423F;
      border-color: #2fcbe7;
      background: rgba(255, 255, 255, 0.96);
    }

    html[data-theme="day"] .srv-node {
      background: rgba(255, 255, 255, 0.72);
      border-color: rgba(47, 203, 231, 0.22);
      box-shadow: 0 6px 18px -12px rgba(91, 66, 63, 0.16);
    }

    html[data-theme="day"] .srv-node:hover {
      border-color: rgba(47, 203, 231, 0.55);
      background: rgba(255, 255, 255, 0.92);
    }

    html[data-theme="day"] .srv-node.is-offline {
      border-color: rgba(139, 118, 103, 0.22);
    }

    html[data-theme="day"] .srv-node-name {
      color: #5B423F;
    }

    html[data-theme="day"] .srv-status-badge.online {
      color: #059669;
      background: rgba(16, 185, 129, 0.12);
      border-color: rgba(16, 185, 129, 0.3);
    }

    html[data-theme="day"] .srv-status-badge.offline {
      color: #dc2626;
      background: rgba(239, 68, 68, 0.1);
      border-color: rgba(239, 68, 68, 0.26);
    }

    html[data-theme="day"] .srv-status-badge.warning {
      color: #d97706;
      background: rgba(245, 158, 11, 0.14);
      border-color: rgba(245, 158, 11, 0.32);
    }

    html[data-theme="day"] .srv-latency-box {
      background: linear-gradient(135deg, rgba(47, 203, 231, 0.11) 0%, rgba(255, 246, 222, 0.62) 100%);
      border-color: rgba(47, 203, 231, 0.24);
    }

    html[data-theme="day"] .srv-latency-label,
    html[data-theme="day"] .srv-bar-head,
    html[data-theme="day"] .srv-meta-row,
    html[data-theme="day"] .srv-state-desc {
      color: #8b7667;
    }

    html[data-theme="day"] .srv-latency-val.lat-good { color: #059669; text-shadow: none; }
    html[data-theme="day"] .srv-latency-val.lat-mid  { color: #0e8da8; text-shadow: none; }
    html[data-theme="day"] .srv-latency-val.lat-warn { color: #d97706; text-shadow: none; }
    html[data-theme="day"] .srv-latency-val.lat-bad  { color: #dc2626; text-shadow: none; }
    html[data-theme="day"] .srv-latency-val.lat-none { color: #9e8a7c; }

    html[data-theme="day"] .srv-loss-tag.loss-ok   { color: #059669; }
    html[data-theme="day"] .srv-loss-tag.loss-warn { color: #d97706; }
    html[data-theme="day"] .srv-loss-tag.loss-bad  { color: #dc2626; }
    html[data-theme="day"] .srv-loss-tag.loss-none { color: #9e8a7c; }

    html[data-theme="day"] .srv-bar-val,
    html[data-theme="day"] .srv-state-title {
      color: #5B423F;
    }

    html[data-theme="day"] .srv-bar-track {
      background: rgba(91, 66, 63, 0.1);
    }

    html[data-theme="day"] .srv-bar-fill {
      background: linear-gradient(90deg, #16b2cf, #2fcbe7);
    }

    html[data-theme="day"] .srv-bar-fill.is-ram {
      background: linear-gradient(90deg, #0e8da8, #14b8a6);
    }

    html[data-theme="day"] .srv-meta-row {
      border-top-color: rgba(91, 66, 63, 0.1);
    }

    html[data-theme="day"] .srv-net-up   { color: #0e8da8; }
    html[data-theme="day"] .srv-net-down { color: #0d9488; }

    html[data-theme="day"] .srv-state-box {
      background: rgba(255, 255, 255, 0.62);
      border-color: rgba(47, 203, 231, 0.34);
    }

    html[data-theme="day"] .srv-retry-btn {
      background: rgba(47, 203, 231, 0.14);
      border-color: rgba(47, 203, 231, 0.38);
      color: #0e8da8;
    }

    html[data-theme="day"] .srv-retry-btn:hover {
      background: #2fcbe7;
      border-color: #2fcbe7;
      color: #ffffff;
    }

    @media (max-width: 1120px) {
      .top-nav-bar {
        padding: 14px 18px 0;
      }
      .page-wrapper {
        padding-top: 12px;
      }
    }

    @media (max-width: 560px) {
      .top-nav-bar {
        padding: 12px 14px 0;
      }
      .splash-header-actions {
        gap: 6px;
      }
      .theme-toggle-btn {
        height: 33px;
        padding: 0 10px;
        font-size: 11.5px;
      }
      #splash-theme-toggle .theme-label {
        display: none;
      }
    }
  </style>
</head>
<body class="splash-locked">
  <!-- 深空环境弥散光斑与星尘微网格 -->
  <div class="space-ambient" aria-hidden="true"></div>
  <div class="space-grid-overlay" aria-hidden="true"></div>

  <!-- 鼠标光晕与星光轨迹画布 -->
  <div class="cursor-halo" id="cursor-halo" aria-hidden="true"></div>
  <canvas id="sparkle-canvas" aria-hidden="true"></canvas>

  <!-- Toast 通知 -->
  <div class="toast-banner" id="toast-banner" role="status" aria-live="polite"></div>

  <!-- =======================================================================
       3D 地球实时访客开屏层
       ======================================================================= -->
  <section id="globe-splash" aria-label="3D 地球实时访客视图">
    <div class="splash-header">
      <div class="splash-brand-pill">
        <span class="pulse-dot"></span>
        <span>XIANYU · DEEP SPACE NETWORK</span>
      </div>
      <div class="splash-header-actions">
        <button
          type="button"
          class="theme-toggle-btn"
          id="splash-theme-toggle"
          data-theme-toggle
          aria-label="切换日间或夜间模式"
          aria-pressed="false"
          title="切换日间/夜间模式"
        >
          <span class="theme-icon-wrap" aria-hidden="true">
            <svg class="theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="4"></circle>
              <path d="M12 2v2"></path>
              <path d="M12 20v2"></path>
              <path d="m4.93 4.93 1.41 1.41"></path>
              <path d="m17.66 17.66 1.41 1.41"></path>
              <path d="M2 12h2"></path>
              <path d="M20 12h2"></path>
              <path d="m6.34 17.66-1.41 1.41"></path>
              <path d="m19.07 4.93-1.41 1.41"></path>
            </svg>
            <svg class="theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
            </svg>
          </span>
          <span class="theme-label">夜间</span>
        </button>
        <button type="button" class="splash-skip-btn" id="splash-skip-btn">直接进入主页 →</button>
      </div>
    </div>

    <div id="globe-stage">
      <div id="globe-container"></div>
    </div>

    <div class="splash-footer">
      <div class="visitor-capsule" id="visitor-capsule">
        <span>🌐 实时连接 · 正在解析来自 <strong id="visitor-city-label">深空星域</strong> 的访客信号…</span>
      </div>
      <button type="button" class="swipe-enter-trigger" id="swipe-enter-btn" aria-label="向下滑动或点击进入主页">
        <span class="swipe-hint-text">↑ 上滑或滚轮下滑翻页进入主页</span>
        <div class="charge-track" aria-hidden="true">
          <div class="charge-fill" id="swipe-charge-fill"></div>
        </div>
      </button>
    </div>
  </section>

  <!-- 主页角落小巧的暗黑玻璃地球切回按钮 -->
  <button
    type="button"
    class="globe-reopen-fab"
    id="globe-reopen-fab"
    title="切回 3D 实时访客地球"
    aria-label="切回 3D 实时访客地球"
  >
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="10"></circle>
      <path d="M2 12h20"></path>
      <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
    </svg>
  </button>

  <!-- =======================================================================
       Bento 卡片墙主页面
       ======================================================================= -->
  <main class="page-wrapper" id="bento-main">
    <!-- 1. 左侧导航卡（紧凑无空洞，窄屏自动变形为顶部精致导航条） -->
    <aside class="bento-card surface-hero sidebar-card tilt-card" aria-label="主导航">
      <div class="sidebar-top-row">
        <div class="profile-block">
          <div class="avatar-ring">
            <div class="avatar-inner">XY</div>
          </div>
          <div class="profile-meta">
            <div class="profile-name-row">
              <h1>Xianyu</h1>
              <span class="pulse-dot" style="width:6px;height:6px;" title="主节点在线"></span>
            </div>
            <p>Deep Space Garden</p>
          </div>
        </div>

        <div class="sidebar-header-actions">
          <button
            type="button"
            class="theme-toggle-btn sidebar-theme-btn"
            id="theme-toggle-btn"
            data-theme-toggle
            aria-label="切换日间或夜间模式"
            aria-pressed="false"
            title="切换日间/夜间模式"
          >
            <span class="theme-icon-wrap" aria-hidden="true">
              <svg class="theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M12 2v2"></path>
                <path d="M12 20v2"></path>
                <path d="m4.93 4.93 1.41 1.41"></path>
                <path d="m17.66 17.66 1.41 1.41"></path>
                <path d="M2 12h2"></path>
                <path d="M20 12h2"></path>
                <path d="m6.34 17.66-1.41 1.41"></path>
                <path d="m19.07 4.93-1.41 1.41"></path>
              </svg>
              <svg class="theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
              </svg>
            </span>
            <span class="theme-label">夜间</span>
          </button>

          <div class="sidebar-mobile-actions">
            <button type="button" class="earth-mini-btn" id="mobile-earth-btn">3D 地球</button>
            <a href="/wp-admin/post-new.php" class="earth-mini-btn" style="text-decoration:none;background:var(--accent-gradient);color:#F0F7FF;border-color:transparent;">写文章</a>
          </div>
        </div>
      </div>

      <div class="sidebar-divider" aria-hidden="true"></div>

      <nav class="nav-menu">
        <div class="nav-label">Navigation</div>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
            <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
            <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
            <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
          </svg>
          <span>首页总览</span>
        </a>
        <a href="/articles/" class="nav-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
          </svg>
          <span>近期文章</span>
        </a>
        <a href="https://github.com/oldxianyu" target="_blank" rel="noopener noreferrer" class="nav-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="16 18 22 12 16 6"></polyline>
            <polyline points="8 6 2 12 8 18"></polyline>
          </svg>
          <span>开源项目</span>
        </a>
        <a href="#latest-article" class="nav-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
          </svg>
          <span>精选动态</span>
        </a>
      </nav>

      <div class="sidebar-telemetry">
        <div class="telemetry-head">
          <span class="telemetry-status">
            <span class="pulse-dot" style="width:6px;height:6px;"></span>
            主节点在线
          </span>
          <button type="button" class="earth-mini-btn" id="sidebar-earth-btn">3D 地球</button>
        </div>
        <div class="telemetry-coords">
          <span>36.65°N · 117.00°E</span>
          <span>JINAN</span>
        </div>
      </div>

      <div class="sidebar-footer">
        <a href="/wp-admin/post-new.php" class="write-cta">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 20h9"></path>
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
          </svg>
          <span>写文章</span>
        </a>
      </div>
    </aside>

    <!-- 右侧 12 列 Bento 卡片网格 -->
    <div class="bento-grid">
      <!-- 2. 顶部艺术卡（电影级星空 / 星轨观测站） -->
      <article class="bento-card surface-hero art-card tilt-card">
        <div class="art-visual" aria-hidden="true">
          <svg viewBox="0 0 960 400" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="dsSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#030a1c" />
                <stop offset="45%" stop-color="#071b3d" />
                <stop offset="100%" stop-color="#030918" />
              </linearGradient>
              <radialGradient id="nebulaCyan" cx="72%" cy="26%" r="58%">
                <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.52" />
                <stop offset="36%" stop-color="#0EA5E9" stop-opacity="0.22" />
                <stop offset="72%" stop-color="#1E3A8A" stop-opacity="0.08" />
                <stop offset="100%" stop-color="#030712" stop-opacity="0" />
              </radialGradient>
              <radialGradient id="nebulaIndigo" cx="22%" cy="32%" r="54%">
                <stop offset="0%" stop-color="#60A5FA" stop-opacity="0.34" />
                <stop offset="48%" stop-color="#1D4ED8" stop-opacity="0.14" />
                <stop offset="100%" stop-color="#030712" stop-opacity="0" />
              </radialGradient>
              <radialGradient id="horizonGlow" cx="68%" cy="88%" r="55%">
                <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.46" />
                <stop offset="45%" stop-color="#0284C7" stop-opacity="0.16" />
                <stop offset="100%" stop-color="#030712" stop-opacity="0" />
              </radialGradient>
              <linearGradient id="trailBright" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#E0F2FE" stop-opacity="0.92" />
                <stop offset="55%" stop-color="#38BDF8" stop-opacity="0.45" />
                <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0" />
              </linearGradient>
              <linearGradient id="trailSoft" x1="1" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#7DD3FC" stop-opacity="0.58" />
                <stop offset="70%" stop-color="#38BDF8" stop-opacity="0.16" />
                <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0" />
              </linearGradient>
              <linearGradient id="meteorGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.95" />
                <stop offset="35%" stop-color="#7DD3FC" stop-opacity="0.55" />
                <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0" />
              </linearGradient>
              <linearGradient id="ridgeFar" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#0c2852" stop-opacity="0.92" />
                <stop offset="100%" stop-color="#030916" stop-opacity="0.98" />
              </linearGradient>
              <linearGradient id="ridgeNear" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#071936" />
                <stop offset="100%" stop-color="#020611" />
              </linearGradient>
            </defs>

            <!-- 深空底色与星云极光 -->
            <rect width="960" height="400" fill="url(#dsSky)" />
            <rect width="960" height="400" fill="url(#nebulaCyan)" />
            <rect width="960" height="400" fill="url(#nebulaIndigo)" />
            <rect width="960" height="400" fill="url(#horizonGlow)" />

            <!-- 同心旋转星轨群（以右上天极 690,104 为圆心） -->
            <g class="star-trails-spin" fill="none" stroke-linecap="round">
              <circle cx="690" cy="104" r="56" stroke="url(#trailBright)" stroke-width="1.3" stroke-dasharray="68 290" />
              <circle cx="690" cy="104" r="94" stroke="url(#trailSoft)" stroke-width="1.1" stroke-dasharray="140 450" transform="rotate(42 690 104)" />
              <circle cx="690" cy="104" r="136" stroke="url(#trailBright)" stroke-width="1.5" stroke-dasharray="210 650" transform="rotate(118 690 104)" />
              <circle cx="690" cy="104" r="182" stroke="url(#trailSoft)" stroke-width="1.0" stroke-dasharray="260 880" transform="rotate(196 690 104)" />
              <circle cx="690" cy="104" r="236" stroke="url(#trailBright)" stroke-width="1.4" stroke-dasharray="320 1160" transform="rotate(260 690 104)" />
              <circle cx="690" cy="104" r="296" stroke="url(#trailSoft)" stroke-width="1.15" stroke-dasharray="380 1480" transform="rotate(310 690 104)" />
              <circle cx="690" cy="104" r="364" stroke="rgba(125,211,252,0.22)" stroke-width="1" stroke-dasharray="420 1860" transform="rotate(16 690 104)" />
              <circle cx="690" cy="104" r="438" stroke="rgba(56,189,248,0.16)" stroke-width="1.2" stroke-dasharray="520 2240" transform="rotate(140 690 104)" />
              <circle cx="690" cy="104" r="520" stroke="rgba(186,230,253,0.12)" stroke-width="0.9" stroke-dasharray="480 2800" transform="rotate(215 690 104)" />
            </g>

            <!-- 北极星核心光晕 -->
            <circle cx="690" cy="104" r="34" fill="#38BDF8" opacity="0.16" />
            <circle cx="690" cy="104" r="14" fill="#7DD3FC" opacity="0.34" />
            <circle cx="690" cy="104" r="3.4" fill="#FFFFFF" />
            <path d="M690 82 L690 126 M668 104 L712 104" stroke="#E0F2FE" stroke-width="0.9" opacity="0.65" />

            <!-- 划破深空的细微流星 -->
            <line x1="340" y1="68" x2="215" y2="128" stroke="url(#meteorGrad)" stroke-width="1.6" stroke-linecap="round" />
            <circle cx="340" cy="68" r="2.2" fill="#FFFFFF" />

            <!-- 多层次繁星点阵 -->
            <g fill="#E0F2FE">
              <circle class="star-twinkle" cx="84" cy="64" r="1.5" />
              <circle cx="146" cy="118" r="1.0" opacity="0.65" />
              <circle class="star-twinkle d2" cx="212" cy="48" r="1.8" />
              <circle cx="288" cy="144" r="1.1" opacity="0.58" />
              <circle cx="378" cy="102" r="1.3" opacity="0.78" />
              <circle class="star-twinkle d3" cx="462" cy="54" r="1.7" />
              <circle cx="534" cy="134" r="1.1" opacity="0.62" />
              <circle cx="602" cy="66" r="1.4" opacity="0.82" />
              <circle class="star-twinkle" cx="792" cy="58" r="1.7" />
              <circle cx="858" cy="116" r="1.2" opacity="0.72" />
              <circle class="star-twinkle d2" cx="904" cy="76" r="1.5" />
              <circle cx="118" cy="182" r="1.2" opacity="0.52" />
              <circle cx="426" cy="176" r="1.0" opacity="0.5" />
              <circle cx="826" cy="186" r="1.3" opacity="0.68" />
              <circle cx="556" cy="196" r="1.1" opacity="0.48" />
            </g>

            <!-- 行星大气发光弧线 -->
            <path d="M -40 330 Q 480 218 1000 326" fill="none" stroke="rgba(125,211,252,0.34)" stroke-width="1.4" />
            <path d="M -40 336 Q 480 226 1000 332" fill="none" stroke="rgba(14,165,233,0.18)" stroke-width="5" />

            <!-- 深空观测山脉双层剪影 -->
            <path d="M0 322 L128 258 L244 294 L392 232 L544 286 L688 226 L824 276 L960 238 L960 400 L0 400 Z" fill="url(#ridgeFar)" />
            <path d="M0 352 L176 286 L342 332 L506 270 L674 322 L836 274 L960 314 L960 400 L0 400 Z" fill="url(#ridgeNear)" />
          </svg>
        </div>
        <div class="art-visual-day" aria-hidden="true">
          <svg viewBox="0 0 960 400" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="daySky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#e8f6fd" />
                <stop offset="52%" stop-color="#d4e8f3" />
                <stop offset="100%" stop-color="#f7ebd2" />
              </linearGradient>
              <radialGradient id="daySunGlow" cx="72%" cy="28%" r="54%">
                <stop offset="0%" stop-color="#fff4c4" stop-opacity="0.95" />
                <stop offset="32%" stop-color="#fde39b" stop-opacity="0.58" />
                <stop offset="68%" stop-color="#2fcbe7" stop-opacity="0.16" />
                <stop offset="100%" stop-color="#d4e8f3" stop-opacity="0" />
              </radialGradient>
              <radialGradient id="dayCyanGlow" cx="22%" cy="24%" r="50%">
                <stop offset="0%" stop-color="#2fcbe7" stop-opacity="0.34" />
                <stop offset="58%" stop-color="#89def2" stop-opacity="0.12" />
                <stop offset="100%" stop-color="#d4e8f3" stop-opacity="0" />
              </radialGradient>
              <linearGradient id="dayRidgeFar" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#8ccfe6" stop-opacity="0.65" />
                <stop offset="100%" stop-color="#c6e4f2" stop-opacity="0.92" />
              </linearGradient>
              <linearGradient id="dayRidgeNear" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#a8dcef" stop-opacity="0.72" />
                <stop offset="100%" stop-color="#eef7fc" stop-opacity="0.96" />
              </linearGradient>
            </defs>
            <rect width="960" height="400" fill="url(#daySky)" />
            <rect width="960" height="400" fill="url(#daySunGlow)" />
            <rect width="960" height="400" fill="url(#dayCyanGlow)" />
            <!-- 暖阳与晴空光环 -->
            <circle cx="690" cy="106" r="72" fill="#ffe9a6" opacity="0.36" />
            <circle cx="690" cy="106" r="38" fill="#fff4cc" opacity="0.76" />
            <circle cx="690" cy="106" r="18" fill="#ffffff" opacity="0.96" />
            <!-- 柔和云带 -->
            <path d="M 80 148 Q 165 118 250 146 Q 318 124 388 150 Q 438 140 480 158 L 80 158 Z" fill="#ffffff" opacity="0.58" />
            <path d="M 520 182 Q 610 154 700 178 Q 775 156 855 184 L 520 184 Z" fill="#ffffff" opacity="0.5" />
            <!-- 晴空大气弧线 -->
            <path d="M -40 326 Q 480 220 1000 322" fill="none" stroke="rgba(47,203,231,0.34)" stroke-width="1.6" />
            <!-- 远近浅蓝山脉 -->
            <path d="M0 322 L128 258 L244 294 L392 232 L544 286 L688 226 L824 276 L960 238 L960 400 L0 400 Z" fill="url(#dayRidgeFar)" />
            <path d="M0 352 L176 286 L342 332 L506 270 L674 322 L836 274 L960 314 L960 400 L0 400 Z" fill="url(#dayRidgeNear)" />
          </svg>
        </div>
        <div class="art-scrim" aria-hidden="true"></div>

        <div class="art-hud-top">
          <div class="art-tag">
            <span class="pulse-dot" style="width:6px;height:6px;"></span>
            <span id="art-theme-badge">DEEP SPACE · CYBER BLUE</span>
          </div>
          <div class="art-coord-pill">OBSERVATORY // 36.65°N</div>
        </div>

        <div class="art-content">
          <div>
            <h2 class="art-title">星轨与代码的静谧观测站</h2>
            <p class="art-subtitle">在午夜蓝与电光青之间，记录思考、交互设计与长期主义折腾日志</p>
          </div>
        </div>
      </article>

      <!-- 3. 七段时钟卡 -->
      <section class="bento-card surface-instrument clock-card tilt-card" aria-label="实时七段数字时钟">
        <div class="card-kicker">
          <span>LOCAL CLOCK</span>
          <span class="badge-soft">UTC+8</span>
        </div>
        <div class="clock-display-well">
          <div class="seven-seg-wrap" id="seven-seg-clock" aria-live="off"></div>
        </div>
        <div class="clock-meta">
          <strong id="clock-date-str">----/--/--</strong>
          <span id="clock-weekday-str">---</span>
        </div>
      </section>

      <!-- 4. Hi 问候卡 -->
      <section class="bento-card surface-hero hi-card tilt-card" aria-label="个人简介与问候">
        <div class="hi-top-row">
          <div class="hi-greeting-pill">
            <span class="pulse-dot" style="width:6px;height:6px;"></span>
            <span id="dynamic-greeting">欢迎光临数字花园</span>
          </div>
          <span class="badge-soft">ONLINE</span>
        </div>

        <div>
          <h2 class="hi-title">Hi, I'm <span class="accent-name">xianyu</span></h2>
          <p class="hi-desc">
            热爱折腾全栈开发、交互视觉与个人工具的独立探索者。这里收纳我的技术笔记、生活碎片与实时星际访客轨迹。
          </p>
          <div class="hi-tags" aria-label="关注方向">
            <span class="hi-tag-chip"># Full-Stack</span>
            <span class="hi-tag-chip"># UI Craft</span>
            <span class="hi-tag-chip"># Digital Garden</span>
          </div>
        </div>

        <div class="hi-actions">
          <a href="/articles/" class="btn-primary-glow">浏览近期文章 →</a>
          <a href="/wp-admin/post-new.php" class="btn-ghost-dark">写新文章</a>
        </div>
      </section>

      <!-- 5 & 6. 社交按钮 + 点赞卡 -->
      <div class="social-like-col">
        <section class="bento-card surface-subtle social-card tilt-card" aria-label="社交与快捷入口">
          <div class="card-kicker">
            <span>CONNECT</span>
            <span class="badge-soft">4 Links</span>
          </div>
          <div class="social-grid">
            <a
              href="https://github.com/oldxianyu"
              target="_blank"
              rel="noopener noreferrer"
              class="social-square"
              title="访问 GitHub (@oldxianyu)"
            >
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.522 2 12 2z"/>
              </svg>
              <span>GitHub</span>
            </a>

            <button
              type="button"
              class="social-square"
              id="copy-email-btn"
              title="点击复制邮箱 zangbangyu@gmail.com"
            >
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
              <span>复制邮箱</span>
            </button>

            <a href="/articles/" class="social-square" title="近期文章列表">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
              </svg>
              <span>文章归档</span>
            </a>

            <a href="/wp-admin/post-new.php" class="social-square" title="发布新文章">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
              </svg>
              <span>写文章</span>
            </a>
          </div>
        </section>

        <section class="bento-card surface-subtle like-card tilt-card" id="like-card" role="button" tabindex="0" aria-label="给博客点赞">
          <div class="like-left">
            <div class="like-btn-circle" id="like-btn-circle">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
              </svg>
            </div>
            <div class="like-text-group">
              <div class="like-count-row">
                <span class="like-count" id="like-count">128</span>
                <span class="like-unit">STARS</span>
              </div>
              <div class="like-caption" id="like-caption">点亮一颗星光</div>
            </div>
          </div>
          <span class="like-action-pill">+1 ✦</span>
        </section>
      </div>

      <!-- 7. 最新文章卡（整卡直跳真实文章页） -->
      <a
        href="<?php echo esc_url($wp_link); ?>"
        class="bento-card surface-hero latest-post-card tilt-card"
        id="latest-article"
        aria-label="阅读最新文章：<?php echo esc_attr($wp_title); ?>"
      >
        <div class="post-cover-wrap">
          <span class="post-badge-float">✦ LATEST POST</span>
          <?php if (!empty($wp_cover)) : ?>
            <img src="<?php echo esc_url($wp_cover); ?>" alt="<?php echo esc_attr($wp_title); ?>" loading="lazy" />
          <?php else : ?>
            <div class="post-cover-fallback" aria-hidden="true">
              <div class="post-fallback-meta">
                <div class="post-fallback-code">SIGNAL // <?php echo esc_html($wp_date); ?></div>
                <div class="post-fallback-sub">Xianyu's Writing Stream</div>
              </div>
              <svg width="86" height="86" viewBox="0 0 86 86" fill="none" style="position:relative;z-index:1;opacity:0.78;">
                <circle cx="43" cy="43" r="34" stroke="rgba(125,211,252,0.34)" stroke-width="1.1" stroke-dasharray="5 5" />
                <circle cx="43" cy="43" r="22" stroke="rgba(56,189,248,0.52)" stroke-width="1.2" />
                <circle cx="43" cy="43" r="10" fill="rgba(14,165,233,0.18)" stroke="#7DD3FC" stroke-width="1.2" />
                <circle cx="43" cy="43" r="3.5" fill="#E0F2FE" />
              </svg>
            </div>
          <?php endif; ?>
        </div>
        <div class="post-body">
          <h3 class="post-title"><?php echo esc_html($wp_title); ?></h3>
          <p class="post-excerpt"><?php echo esc_html($wp_excerpt); ?></p>
          <div class="post-footer">
            <span class="post-date"><?php echo esc_html($wp_date); ?></span>
            <span class="post-read-more">阅读全文 →</span>
          </div>
        </div>
      </a>

      <!-- 8. 日历卡 -->
      <section class="bento-card surface-instrument calendar-card tilt-card" aria-label="月度日历">
        <div class="cal-header">
          <span class="cal-month-title" id="cal-month-title">2026年 12月</span>
          <div class="cal-nav">
            <button type="button" class="cal-btn" id="cal-prev" aria-label="上个月">‹</button>
            <button type="button" class="cal-btn" id="cal-today" aria-label="回到今天" title="回到今天">今</button>
            <button type="button" class="cal-btn" id="cal-next" aria-label="下个月">›</button>
          </div>
        </div>
        <div>
          <div class="cal-weekdays" aria-hidden="true">
            <span>日</span><span>一</span><span>二</span><span>三</span><span>四</span><span>五</span><span>六</span>
          </div>
          <div class="cal-days" id="cal-days-grid"></div>
        </div>
        <div class="cal-footer">
          <span>YEAR PROGRESS</span>
          <strong id="cal-year-progress">--%</strong>
        </div>
      </section>

      <!-- 9. 随机推荐卡 -->
      <section class="bento-card surface-subtle recommend-card tilt-card" aria-label="随机推荐">
        <div class="rec-header">
          <span class="card-kicker">RANDOM PICK</span>
          <button type="button" class="shuffle-btn" id="shuffle-rec-btn">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="23 4 23 10 17 10"></polyline>
              <polyline points="1 20 1 14 7 14"></polyline>
              <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
            </svg>
            <span>换一条</span>
          </button>
        </div>
        <div class="rec-content" id="rec-content">
          <span class="rec-tag" id="rec-tag">灵感</span>
          <div class="rec-title" id="rec-title">加载中…</div>
          <p class="rec-desc" id="rec-desc"></p>
        </div>
      </section>

      <!-- 10. 音乐小卡 -->
      <section class="bento-card surface-instrument music-card tilt-card" id="music-card" aria-label="深空音乐播放器">
        <div class="music-top">
          <div class="vinyl-disc" aria-hidden="true"></div>
          <div class="music-info">
            <div class="music-title" id="music-title">Midnight Orbit</div>
            <div class="music-artist" id="music-artist">Xianyu Ambient Synth</div>
          </div>
          <div class="music-bars" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
          </div>
        </div>

        <div class="music-progress-row">
          <span id="music-time-cur">00:00</span>
          <div class="music-progress-bar" id="music-progress-bar" role="slider" aria-label="播放进度" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div class="music-progress-fill" id="music-progress-fill"></div>
          </div>
          <span id="music-time-dur">03:20</span>
        </div>

        <div class="music-controls">
          <div class="music-btn-group">
            <button type="button" class="music-ctrl-btn" id="music-prev" aria-label="上一首">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
            </button>
            <button type="button" class="music-ctrl-btn play-main" id="music-play" aria-label="播放或暂停">
              <svg id="music-play-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <button type="button" class="music-ctrl-btn" id="music-next" aria-label="下一首">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
            </button>
          </div>
          <span class="music-mode-hint" id="music-mode-hint">DEEP SPACE SYNTH</span>
        </div>
      </section>

      <!-- 11. 服务器状态卡（Komari 实时监控） -->
      <section class="bento-card server-status-card" id="server-status-card" aria-label="服务器实时状态">
        <div class="srv-header">
          <div class="srv-title-group">
            <span class="srv-icon-badge" aria-hidden="true">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="7" rx="2"/>
                <rect x="2" y="14" width="20" height="7" rx="2"/>
                <line x1="6" y1="6.5" x2="6.01" y2="6.5"/>
                <line x1="6" y1="17.5" x2="6.01" y2="17.5"/>
              </svg>
            </span>
            <div class="srv-title-text">
              <h2 class="srv-title">服务器状态</h2>
              <span class="srv-subtitle">KOMARI LIVE TELEMETRY</span>
            </div>
          </div>

          <div class="srv-header-right">
            <span class="srv-summary-pill" id="srv-summary-pill">
              <span class="srv-summary-dot is-offline" id="srv-summary-dot" aria-hidden="true"></span>
              <span id="srv-summary-text">在线 — / —</span>
            </span>
            <span class="srv-channel-pill" id="srv-channel-pill">连接中</span>
            <a class="srv-panel-link" href="https://komari.uamme.com" target="_blank" rel="noopener noreferrer">
              <span>面板</span>
              <span aria-hidden="true">↗</span>
            </a>
          </div>
        </div>

        <div id="srv-body">
          <div class="srv-state-box">
            <div class="srv-state-title">正在连接节点监控…</div>
            <div class="srv-state-desc">正在获取 Komari 实时节点与延迟数据</div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <!-- 3D 地球依赖（托管至 b2.502211.xyz 边缘强缓存，异常时自动降级为内置 Canvas 3D 地球） -->
  <script src="https://b2.502211.xyz/file/xianyub2/wp-assets/topojson-client.min.js" defer></script>
  <script src="https://b2.502211.xyz/file/xianyub2/wp-assets/globe.gl.min.js" defer></script>

  <script>
    /* =========================================================================
     * 全局配置中心 (CONFIG)
     * 中心节点坐标、主题色变量、物理阻尼参数、触发阈值、回弹刚度统一抽离于此
     * ========================================================================= */
    const CONFIG = {
      centerNode: {
        lat: 36.65,
        lng: 117.0,
        city: '济南',
        label: '📍 XIANYU · 主节点在线'
      },
      theme: {
        deepStart: '#030712',
        deepEnd: '#0a1936',
        accentStart: '#0284C7',
        accentEnd: '#38BDF8',
        accentIce: '#7DD3FC',
        visitorGlow: '#E0F2FE',
        globeOcean: '#05122b',
        globeLand: 'rgba(14, 165, 233, 0.38)',
        globeBorder: 'rgba(56, 189, 248, 0.65)',
        atmosphere: '#0EA5E9'
      },
      physics: {
        damping: 0.62,            // 非线性阻尼系数 (0~1，越小阻力越强)
        threshold: 0.22,          // 触发解锁的屏幕高度比例 (22%)
        velocityThreshold: 0.85,  // 快速猛滑触发阈值 (px/ms)
        stiffness: 0.14,          // 松手回弹弹簧刚度
        springFriction: 0.78,     // 弹簧摩擦衰减
        wheelReleaseMs: 180       // 滚轮停顿多久后触发弹性回弹
      },
      geoApis: [
        'https://ipapi.co/json/',
        'https://api.ip.sb/geoip'
      ],
      worldTopoUrl: 'https://b2.502211.xyz/file/xianyub2/wp-assets/countries-110m.json',
      worldTopoUrls: [
        'https://b2.502211.xyz/file/xianyub2/wp-assets/countries-110m.json',
        'https://cdn.jsdelivr.net/npm/world-atlas@2/countries-110m.json',
        'https://unpkg.com/world-atlas@2/countries-110m.json'
      ],
      // 15 个全球/国内历史访客城市兜底坐标
      historyVisitors: [
        { city: '北京', lat: 39.9042, lng: 116.4074 },
        { city: '上海', lat: 31.2304, lng: 121.4737 },
        { city: '深圳', lat: 22.5431, lng: 114.0579 },
        { city: '杭州', lat: 30.2741, lng: 120.1551 },
        { city: '成都', lat: 30.5728, lng: 104.0668 },
        { city: '广州', lat: 23.1291, lng: 113.2644 },
        { city: '香港', lat: 22.3193, lng: 114.1694 },
        { city: '东京', lat: 35.6762, lng: 139.6503 },
        { city: '新加坡', lat: 1.3521, lng: 103.8198 },
        { city: '首尔', lat: 37.5665, lng: 126.9780 },
        { city: '伦敦', lat: 51.5072, lng: -0.1276 },
        { city: '法兰克福', lat: 50.1109, lng: 8.6821 },
        { city: '纽约', lat: 40.7128, lng: -74.0060 },
        { city: '旧金山', lat: 37.7749, lng: -122.4194 },
        { city: '悉尼', lat: -33.8688, lng: 151.2093 }
      ],
      links: {
        articles: '/articles/',
        writePost: '/wp-admin/post-new.php',
        github: 'https://github.com/oldxianyu',
        email: 'zangbangyu@gmail.com'
      },
      recommendations: [
        { tag: '系统设计', title: '把复杂留给底层，把平静留给界面', desc: '好的个人主页像深夜的控制台：信息密度克制，光影层次清晰，随时进入心流。' },
        { tag: '书单推荐', title: '《设计心理学》与交互反馈', desc: '非线性阻尼与弹簧回弹之所以让人愉悦，是因为它们遵循了真实世界的惯性与张力。' },
        { tag: '效率工具', title: '用 Bento Grid 组织数字资产', desc: '将时钟、日历、近文与音乐收进模块化玻璃格中，一眼掌控个人节奏。' },
        { tag: '技术随笔', title: 'WebGL 与渐进增强的优雅降级', desc: '当外部 CDN 或定位接口不可达时，静默切换至本地兜底数据，让体验始终在线。' },
        { tag: '深空灵感', title: 'Pale Blue Dot · 暗淡蓝点', desc: '在宇宙尺度上，每一次跨越经纬度的 HTTP 请求，都是一束穿越星海的微光。' }
      ],
      // 支持填入真实音频 src（留空则自动启用 Web Audio 深空氛围合成器）
      musicTracks: [
        { title: 'Midnight Orbit', artist: 'Xianyu Ambient Synth', duration: 200, freqs: [220, 277.18, 329.63, 440], src: '' },
        { title: 'Cyber Blue Horizon', artist: 'Deep Space Lo-Fi', duration: 185, freqs: [196, 246.94, 293.66, 392], src: '' },
        { title: 'Signal From 36.65°N', artist: 'Jinan Night Station', duration: 214, freqs: [174.61, 220, 261.63, 349.23], src: '' }
      ]
    };

    /* =========================================================================
     * 工具函数：Toast 提示
     * ========================================================================= */
    let toastTimer = null;
    function showToast(msg) {
      const el = document.getElementById('toast-banner');
      if (!el) return;
      el.textContent = msg;
      el.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => el.classList.remove('show'), 2400);
    }

    /* =========================================================================
     * 0. 日/夜双模式切换控制器（xy-theme 持久化 + 跨页同步 + 平滑过渡）
     * ========================================================================= */
    (function initThemeController() {
      const THEME_KEY = 'xy-theme';
      const root = document.documentElement;
      const toggleBtns = Array.from(document.querySelectorAll('[data-theme-toggle]'));
      let transitionTimer = null;

      function normalizeTheme(val) {
        return val === 'day' ? 'day' : 'night';
      }

      function readSavedTheme() {
        try {
          return normalizeTheme(localStorage.getItem(THEME_KEY));
        } catch (_) {
          return 'night';
        }
      }

      function syncToggleButtons(theme) {
        const isDay = theme === 'day';
        toggleBtns.forEach((btn) => {
          btn.setAttribute('aria-pressed', String(isDay));
          btn.setAttribute('aria-label', isDay ? '当前日间模式，点击切换为夜间模式' : '当前夜间模式，点击切换为日间模式');
          btn.setAttribute('title', isDay ? '切换为夜间模式' : '切换为日间模式');
          const labelEl = btn.querySelector('.theme-label');
          if (labelEl) {
            labelEl.textContent = isDay ? '日间' : '夜间';
          }
        });
        const artBadgeEl = document.getElementById('art-theme-badge');
        if (artBadgeEl) {
          artBadgeEl.textContent = isDay ? 'SOLAR HORIZON · DAYLIGHT' : 'DEEP SPACE · CYBER BLUE';
        }
      }

      function applyTheme(theme, options) {
        const opts = options || {};
        const next = normalizeTheme(theme);

        if (opts.animate) {
          root.classList.add('theme-transitioning');
          clearTimeout(transitionTimer);
          transitionTimer = setTimeout(() => {
            root.classList.remove('theme-transitioning');
          }, 500);
        }

        root.dataset.theme = next;
        syncToggleButtons(next);

        if (opts.persist) {
          try {
            localStorage.setItem(THEME_KEY, next);
          } catch (_) {}
        }

        window.dispatchEvent(new CustomEvent('xy-theme-change', { detail: { theme: next } }));

        if (opts.notify) {
          showToast(next === 'day' ? '已切换至日间模式 ☀' : '已切换至夜间深空模式 ☾');
        }
      }

      toggleBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          const current = normalizeTheme(root.dataset.theme);
          const next = current === 'day' ? 'night' : 'day';
          applyTheme(next, { animate: true, persist: true, notify: true });
        });
      });

      window.addEventListener('storage', (e) => {
        if (e.key === THEME_KEY) {
          applyTheme(normalizeTheme(e.newValue), { animate: true, persist: false, notify: false });
        }
      });

      // 初始化按钮状态与 dataset.theme 一致（未存过默认 'night'）
      applyTheme(readSavedTheme(), { animate: false, persist: false, notify: false });
    })();

    /* =========================================================================
     * 1. 七段数字时钟 + 动态问候
     * ========================================================================= */
    (function initClock() {
      const SEG_MAP = {
        '0': [1,1,1,1,1,1,0],
        '1': [0,1,1,0,0,0,0],
        '2': [1,1,0,1,1,0,1],
        '3': [1,1,1,1,0,0,1],
        '4': [0,1,1,0,0,1,1],
        '5': [1,0,1,1,0,1,1],
        '6': [1,0,1,1,1,1,1],
        '7': [1,1,1,0,0,0,0],
        '8': [1,1,1,1,1,1,1],
        '9': [1,1,1,1,0,1,1]
      };

      const SEG_POLYS = [
        '6,2 22,2 24,4 22,6 6,6 4,4',
        '24,6 26,8 26,22 24,24 22,22 22,8',
        '24,26 26,28 26,42 24,44 22,42 22,28',
        '6,44 22,44 24,46 22,48 6,48 4,46',
        '4,26 6,28 6,42 4,44 2,42 2,28',
        '4,6 6,8 6,22 4,24 2,22 2,8',
        '6,23 22,23 24,25 22,27 6,27 4,25'
      ];

      function createDigitSvg(isSmall) {
        const ns = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('viewBox', '0 0 28 50');
        svg.setAttribute('class', isSmall ? 'seg-digit sm' : 'seg-digit');
        SEG_POLYS.forEach(pts => {
          const p = document.createElementNS(ns, 'polygon');
          p.setAttribute('points', pts);
          p.setAttribute('class', 'seg');
          svg.appendChild(p);
        });
        return svg;
      }

      function createColon() {
        const div = document.createElement('div');
        div.className = 'seg-colon';
        div.innerHTML = '<span></span><span></span>';
        return div;
      }

      const container = document.getElementById('seven-seg-clock');
      const digits = [
        createDigitSvg(false), createDigitSvg(false),
        createDigitSvg(false), createDigitSvg(false),
        createDigitSvg(true),  createDigitSvg(true)
      ];
      const colon1 = createColon();
      const colon2 = createColon();
      container.append(digits[0], digits[1], colon1, digits[2], digits[3], colon2, digits[4], digits[5]);

      function setDigit(svg, char) {
        const states = SEG_MAP[char] || SEG_MAP['0'];
        const segs = svg.querySelectorAll('.seg');
        for (let i = 0; i < 7; i++) {
          segs[i].classList.toggle('on', Boolean(states[i]));
        }
      }

      const WEEKDAYS = ['Sun · 周日', 'Mon · 周一', 'Tue · 周二', 'Wed · 周三', 'Thu · 周四', 'Fri · 周五', 'Sat · 周六'];
      const dateEl = document.getElementById('clock-date-str');
      const weekdayEl = document.getElementById('clock-weekday-str');
      const greetEl = document.getElementById('dynamic-greeting');

      function tick() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        const str = h + m + s;
        for (let i = 0; i < 6; i++) setDigit(digits[i], str[i]);

        const dim = now.getSeconds() % 2 === 1;
        colon1.classList.toggle('dim', dim);
        colon2.classList.toggle('dim', dim);

        const y = now.getFullYear();
        const mo = String(now.getMonth() + 1).padStart(2, '0');
        const d = String(now.getDate()).padStart(2, '0');
        dateEl.textContent = `${y}/${mo}/${d}`;
        weekdayEl.textContent = WEEKDAYS[now.getDay()];

        const hr = now.getHours();
        if (hr < 6) greetEl.textContent = '深夜好 · 愿星光伴你写代码';
        else if (hr < 11) greetEl.textContent = '早安 · 开启今日数字漫游';
        else if (hr < 14) greetEl.textContent = '午安 · 记得小憩片刻';
        else if (hr < 18) greetEl.textContent = '下午好 · 保持好奇与专注';
        else greetEl.textContent = '晚上好 · 欢迎来到深空花园';
      }

      tick();
      setInterval(tick, 1000);
    })();

    /* =========================================================================
     * 2. 月度日历逻辑 + 年度进度
     * ========================================================================= */
    (function initCalendar() {
      const today = new Date();
      let viewYear = today.getFullYear();
      let viewMonth = today.getMonth();

      const titleEl = document.getElementById('cal-month-title');
      const gridEl = document.getElementById('cal-days-grid');
      const yearProgEl = document.getElementById('cal-year-progress');

      // 计算今年已过百分比
      const startOfYear = new Date(today.getFullYear(), 0, 1);
      const endOfYear = new Date(today.getFullYear() + 1, 0, 1);
      const pct = Math.min(100, Math.max(0, ((today - startOfYear) / (endOfYear - startOfYear)) * 100));
      if (yearProgEl) yearProgEl.textContent = `${pct.toFixed(1)}%`;

      function render() {
        titleEl.textContent = `${viewYear}年 ${viewMonth + 1}月`;
        gridEl.innerHTML = '';

        const firstDay = new Date(viewYear, viewMonth, 1).getDay();
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        const prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();

        for (let i = firstDay - 1; i >= 0; i--) {
          const cell = document.createElement('div');
          cell.className = 'cal-day other-month';
          cell.textContent = prevMonthDays - i;
          gridEl.appendChild(cell);
        }

        for (let d = 1; d <= daysInMonth; d++) {
          const cell = document.createElement('div');
          const dow = (firstDay + d - 1) % 7;
          cell.className = 'cal-day current-month' + (dow === 0 || dow === 6 ? ' weekend' : '');
          if (
            viewYear === today.getFullYear() &&
            viewMonth === today.getMonth() &&
            d === today.getDate()
          ) {
            cell.classList.add('today');
          }
          cell.textContent = d;
          gridEl.appendChild(cell);
        }

        const totalCells = firstDay + daysInMonth;
        const remainder = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
        for (let n = 1; n <= remainder; n++) {
          const cell = document.createElement('div');
          cell.className = 'cal-day other-month';
          cell.textContent = n;
          gridEl.appendChild(cell);
        }
      }

      document.getElementById('cal-prev').addEventListener('click', () => {
        viewMonth--;
        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
        render();
      });
      document.getElementById('cal-next').addEventListener('click', () => {
        viewMonth++;
        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
        render();
      });
      document.getElementById('cal-today').addEventListener('click', () => {
        viewYear = today.getFullYear();
        viewMonth = today.getMonth();
        render();
      });

      render();
    })();

    /* =========================================================================
     * 3. 邮箱复制 + 点赞卡 + 随机推荐卡
     * ========================================================================= */
    (function initWidgets() {
      const copyBtn = document.getElementById('copy-email-btn');
      copyBtn.addEventListener('click', async () => {
        const email = CONFIG.links.email;
        try {
          if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(email);
          } else {
            const ta = document.createElement('textarea');
            ta.value = email;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            ta.remove();
          }
          showToast(`已复制邮箱：${email}`);
        } catch (_) {
          showToast(`邮箱地址：${email}`);
        }
      });

      // 点赞卡
      const LIKE_KEY = 'xianyu_darkspace_likes_v1';
      const LIKED_KEY = 'xianyu_darkspace_liked_flag_v1';
      const likeCard = document.getElementById('like-card');
      const likeCountEl = document.getElementById('like-count');
      const likeCaptionEl = document.getElementById('like-caption');
      const likeCircle = document.getElementById('like-btn-circle');

      let count = parseInt(localStorage.getItem(LIKE_KEY) || '128', 10);
      let hasLiked = localStorage.getItem(LIKED_KEY) === '1';

      function syncLikeUI() {
        likeCountEl.textContent = count;
        likeCard.classList.toggle('liked', hasLiked);
        likeCaptionEl.textContent = hasLiked ? '感谢你的星光支持 ✦' : '点亮一颗星光';
      }

      function triggerLike() {
        count += 1;
        hasLiked = true;
        localStorage.setItem(LIKE_KEY, String(count));
        localStorage.setItem(LIKED_KEY, '1');
        syncLikeUI();

        const burst = document.createElement('span');
        burst.className = 'like-burst';
        burst.textContent = '+1 ✦';
        likeCircle.appendChild(burst);
        setTimeout(() => burst.remove(), 900);
      }

      likeCard.addEventListener('click', triggerLike);
      likeCard.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          triggerLike();
        }
      });
      syncLikeUI();

      // 随机推荐卡
      let recIdx = Math.floor(Math.random() * CONFIG.recommendations.length);
      const recContent = document.getElementById('rec-content');
      const recTag = document.getElementById('rec-tag');
      const recTitle = document.getElementById('rec-title');
      const recDesc = document.getElementById('rec-desc');
      const shuffleBtn = document.getElementById('shuffle-rec-btn');

      function renderRec(idx) {
        const item = CONFIG.recommendations[idx];
        recTag.textContent = item.tag;
        recTitle.textContent = item.title;
        recDesc.textContent = item.desc;
      }

      shuffleBtn.addEventListener('click', () => {
        shuffleBtn.classList.remove('spinning');
        void shuffleBtn.offsetWidth;
        shuffleBtn.classList.add('spinning');
        recContent.classList.add('fading');
        setTimeout(() => {
          recIdx = (recIdx + 1) % CONFIG.recommendations.length;
          renderRec(recIdx);
          recContent.classList.remove('fading');
        }, 180);
      });
      renderRec(recIdx);
    })();

    /* =========================================================================
     * 4. 音乐小卡（支持自定义 MP3 与 Web Audio 深空氛围合成器无缝兜底）
     * ========================================================================= */
    (function initMusicPlayer() {
      const card = document.getElementById('music-card');
      const titleEl = document.getElementById('music-title');
      const artistEl = document.getElementById('music-artist');
      const curEl = document.getElementById('music-time-cur');
      const durEl = document.getElementById('music-time-dur');
      const fillEl = document.getElementById('music-progress-fill');
      const barEl = document.getElementById('music-progress-bar');
      const playBtn = document.getElementById('music-play');
      const playIcon = document.getElementById('music-play-icon');
      const prevBtn = document.getElementById('music-prev');
      const nextBtn = document.getElementById('music-next');

      let trackIdx = 0;
      let isPlaying = false;
      let elapsed = 0;
      let timer = null;
      let audioEl = null;
      let audioCtx = null;
      let synthNodes = [];

      function fmtTime(sec) {
        const s = Math.max(0, Math.floor(sec));
        return `${String(Math.floor(s / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
      }

      function stopSynth() {
        synthNodes.forEach(n => {
          try { n.stop ? n.stop() : n.disconnect(); } catch (_) {}
        });
        synthNodes = [];
      }

      function startSynth(freqs) {
        stopSynth();
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!AudioContext) return;
        if (!audioCtx) audioCtx = new AudioContext();
        if (audioCtx.state === 'suspended') audioCtx.resume();

        const master = audioCtx.createGain();
        master.gain.setValueAtTime(0.001, audioCtx.currentTime);
        master.gain.exponentialRampToValueAtTime(0.055, audioCtx.currentTime + 1.2);

        const filter = audioCtx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.value = 680;
        filter.connect(master);
        master.connect(audioCtx.destination);

        freqs.forEach((f, i) => {
          const osc = audioCtx.createOscillator();
          const gain = audioCtx.createGain();
          osc.type = i % 2 === 0 ? 'sine' : 'triangle';
          osc.frequency.value = f;
          gain.gain.value = 0.22 / freqs.length;
          osc.connect(gain);
          gain.connect(filter);
          osc.start();
          synthNodes.push(osc, gain);
        });
        synthNodes.push(filter, master);
      }

      function syncTrackUI() {
        const track = CONFIG.musicTracks[trackIdx];
        titleEl.textContent = track.title;
        artistEl.textContent = track.artist;
        curEl.textContent = fmtTime(elapsed);
        durEl.textContent = fmtTime(track.duration);
        const pct = Math.min(100, (elapsed / track.duration) * 100);
        fillEl.style.width = `${pct}%`;
        barEl.setAttribute('aria-valuenow', String(Math.round(pct)));
      }

      function updatePlayButton() {
        card.classList.toggle('playing', isPlaying);
        playIcon.innerHTML = isPlaying
          ? '<path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>'
          : '<path d="M8 5v14l11-7z"/>';
      }

      function playCurrent() {
        const track = CONFIG.musicTracks[trackIdx];
        isPlaying = true;
        updatePlayButton();

        if (track.src) {
          stopSynth();
          if (!audioEl) audioEl = new Audio();
          if (audioEl.src !== track.src) audioEl.src = track.src;
          audioEl.currentTime = elapsed;
          audioEl.play().catch(() => startSynth(track.freqs));
        } else {
          startSynth(track.freqs);
        }

        clearInterval(timer);
        timer = setInterval(() => {
          if (!isPlaying) return;
          elapsed += 0.5;
          if (elapsed >= track.duration) {
            elapsed = 0;
            trackIdx = (trackIdx + 1) % CONFIG.musicTracks.length;
            playCurrent();
            return;
          }
          syncTrackUI();
        }, 500);
      }

      function pauseCurrent() {
        isPlaying = false;
        updatePlayButton();
        clearInterval(timer);
        if (audioEl) audioEl.pause();
        stopSynth();
      }

      playBtn.addEventListener('click', () => (isPlaying ? pauseCurrent() : playCurrent()));
      prevBtn.addEventListener('click', () => {
        trackIdx = (trackIdx - 1 + CONFIG.musicTracks.length) % CONFIG.musicTracks.length;
        elapsed = 0;
        syncTrackUI();
        if (isPlaying) playCurrent();
      });
      nextBtn.addEventListener('click', () => {
        trackIdx = (trackIdx + 1) % CONFIG.musicTracks.length;
        elapsed = 0;
        syncTrackUI();
        if (isPlaying) playCurrent();
      });
      barEl.addEventListener('click', e => {
        const rect = barEl.getBoundingClientRect();
        const ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
        elapsed = ratio * CONFIG.musicTracks[trackIdx].duration;
        if (audioEl && CONFIG.musicTracks[trackIdx].src) audioEl.currentTime = elapsed;
        syncTrackUI();
      });

      syncTrackUI();
    })();

    /* =========================================================================
     * 5. 暗黑深空主题交互特效：鼠标光晕 + 轨迹星光 + 卡片 3D 倾斜
     * ========================================================================= */
    (function initPointerEffects() {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const isCoarsePointer = window.matchMedia('(pointer: coarse)').matches;
      if (reducedMotion || isCoarsePointer) return;

      const halo = document.getElementById('cursor-halo');
      let hx = -500, hy = -500, tx = -500, ty = -500;

      const canvas = document.getElementById('sparkle-canvas');
      const ctx = canvas.getContext('2d');
      let particles = [];
      let lastSpawn = 0;

      function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
      }
      resizeCanvas();
      window.addEventListener('resize', resizeCanvas, { passive: true });

      window.addEventListener('pointermove', e => {
        tx = e.clientX;
        ty = e.clientY;
        halo.classList.add('visible');

        const now = performance.now();
        if (now - lastSpawn > 28 && particles.length < 48) {
          lastSpawn = now;
          const isDay = document.documentElement.dataset.theme === 'day';
          particles.push({
            x: e.clientX + (Math.random() - 0.5) * 8,
            y: e.clientY + (Math.random() - 0.5) * 8,
            vx: (Math.random() - 0.5) * 0.7,
            vy: (Math.random() - 0.5) * 0.7 - 0.25,
            size: Math.random() * 2.1 + 1,
            alpha: isDay ? 0.85 : 0.9,
            hue: isDay
              ? (Math.random() > 0.42 ? '47, 203, 231' : '245, 184, 65')
              : (Math.random() > 0.4 ? '56, 189, 248' : '186, 230, 253')
          });
        }
      }, { passive: true });

      window.addEventListener('pointerleave', () => halo.classList.remove('visible'));

      function animateFx() {
        hx += (tx - hx) * 0.14;
        hy += (ty - hy) * 0.14;
        halo.style.transform = `translate3d(${hx}px, ${hy}px, 0) translate(-50%, -50%)`;

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = particles.length - 1; i >= 0; i--) {
          const p = particles[i];
          p.x += p.vx;
          p.y += p.vy;
          p.alpha -= 0.028;
          if (p.alpha <= 0) {
            particles.splice(i, 1);
            continue;
          }
          ctx.save();
          ctx.globalAlpha = p.alpha;
          ctx.fillStyle = `rgb(${p.hue})`;
          ctx.shadowBlur = 8;
          ctx.shadowColor = `rgba(${p.hue}, 0.85)`;
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();
        }
        requestAnimationFrame(animateFx);
      }
      requestAnimationFrame(animateFx);

      // 卡片 3D 倾斜与高光跟随（克制丝滑）
      const cards = document.querySelectorAll('.tilt-card');
      cards.forEach(card => {
        card.addEventListener('pointermove', e => {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          const px = (x / rect.width) - 0.5;
          const py = (y / rect.height) - 0.5;
          const rotY = px * 5.8;
          const rotX = -py * 5.8;

          card.style.setProperty('--mx', `${x}px`);
          card.style.setProperty('--my', `${y}px`);
          card.style.transform = `perspective(1000px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) translateZ(2px)`;
        });

        card.addEventListener('pointerleave', () => {
          card.style.transform = '';
        });
      });
    })();

    /* =========================================================================
     * 6. 3D 地球实时访客开屏层 + 物理阻尼下滑切屏控制器
     * ========================================================================= */
    (function initGlobeSplash() {
      const splashEl = document.getElementById('globe-splash');
      const stageEl = document.getElementById('globe-stage');
      const containerEl = document.getElementById('globe-container');
      const chargeFillEl = document.getElementById('swipe-charge-fill');
      const visitorCapsuleEl = document.getElementById('visitor-capsule');
      const reopenFab = document.getElementById('globe-reopen-fab');
      const skipBtn = document.getElementById('splash-skip-btn');
      const swipeBtn = document.getElementById('swipe-enter-btn');
      const sidebarEarthBtn = document.getElementById('sidebar-earth-btn');
      const mobileEarthBtn = document.getElementById('mobile-earth-btn');

      let globeInstance = null;
      let isDismissed = false;
      let currentVisitor = null;

      const phys = {
        rawPull: 0,
        offset: 0,
        velocity: 0,
        progress: 0,
        isTouching: false,
        isPullGesture: false,
        startX: 0,
        startY: 0,
        lastY: 0,
        lastTime: 0,
        wheelTimer: null,
        springRaf: null
      };

      function getThresholdPx() {
        return Math.max(120, window.innerHeight * CONFIG.physics.threshold);
      }

      function computeDampedOffset(rawPx) {
        const clamped = Math.max(0, rawPx);
        return Math.pow(clamped, CONFIG.physics.damping) * 4.2;
      }

      function applySplashTransform() {
        const thresholdPx = getThresholdPx();
        const prog = Math.max(0, Math.min(1, phys.rawPull / thresholdPx));
        phys.progress = prog;

        // 鼠标下滑 / 手指上滑时，地球开屏层同步向上翻页揭幕
        splashEl.style.transform = `translate3d(0, ${(-phys.offset).toFixed(2)}px, 0)`;
        splashEl.style.opacity = String((1 - prog * 0.22).toFixed(3));
        stageEl.style.transform = `translate3d(0, ${(phys.offset * 0.14).toFixed(2)}px, 0)`;
        chargeFillEl.style.width = `${(prog * 100).toFixed(1)}%`;
      }

      function cancelSpring() {
        if (phys.springRaf) {
          cancelAnimationFrame(phys.springRaf);
          phys.springRaf = null;
        }
      }

      function runSpringBack() {
        cancelSpring();
        splashEl.classList.add('dragging');
        const step = () => {
          const force = -phys.rawPull * CONFIG.physics.stiffness;
          phys.velocity = (phys.velocity + force) * CONFIG.physics.springFriction;
          phys.rawPull += phys.velocity;
          if (phys.rawPull < 0) {
            phys.rawPull = 0;
            phys.velocity = 0;
          }
          phys.offset = computeDampedOffset(phys.rawPull);
          applySplashTransform();

          if (Math.abs(phys.rawPull) < 0.4 && Math.abs(phys.velocity) < 0.4) {
            phys.rawPull = 0;
            phys.offset = 0;
            phys.velocity = 0;
            applySplashTransform();
            splashEl.classList.remove('dragging');
            phys.springRaf = null;
            return;
          }
          phys.springRaf = requestAnimationFrame(step);
        };
        phys.springRaf = requestAnimationFrame(step);
      }

      function dismissSplash() {
        if (isDismissed) return;
        isDismissed = true;
        cancelSpring();
        clearTimeout(phys.wheelTimer);

        splashEl.classList.remove('dragging');
        splashEl.style.transform = '';
        splashEl.style.opacity = '';
        stageEl.style.transform = '';
        chargeFillEl.style.width = '100%';
        splashEl.classList.add('dismissed');
        document.body.classList.remove('splash-locked');
        syncReopenFabVisibility();

        if (globeInstance && globeInstance.controls) {
          globeInstance.controls().autoRotate = false;
        }
      }

      function reopenSplash() {
        isDismissed = false;
        cancelSpring();
        phys.rawPull = 0;
        phys.offset = 0;
        phys.velocity = 0;
        phys.progress = 0;

        splashEl.classList.remove('dragging', 'dismissed');
        splashEl.style.transform = '';
        splashEl.style.opacity = '';
        stageEl.style.transform = '';
        chargeFillEl.style.width = '0%';
        document.body.classList.add('splash-locked');
        reopenFab.classList.remove('visible');

        if (globeInstance && globeInstance.controls) {
          globeInstance.controls().autoRotate = true;
        }
      }

      function syncReopenFabVisibility() {
        const showFab = isDismissed && (window.scrollY || window.pageYOffset || 0) > 240;
        reopenFab.classList.toggle('visible', showFab);
      }
      window.addEventListener('scroll', syncReopenFabVisibility, { passive: true });

      skipBtn.addEventListener('click', dismissSplash);
      swipeBtn.addEventListener('click', dismissSplash);
      reopenFab.addEventListener('click', reopenSplash);
      if (sidebarEarthBtn) sidebarEarthBtn.addEventListener('click', reopenSplash);
      if (mobileEarthBtn) mobileEarthBtn.addEventListener('click', reopenSplash);

      splashEl.addEventListener('wheel', e => {
        if (isDismissed) return;
        e.preventDefault();
        cancelSpring();
        splashEl.classList.add('dragging');

        const delta = e.deltaY;
        if (delta > 0) {
          phys.rawPull += delta * 0.58;
        } else {
          phys.rawPull = Math.max(0, phys.rawPull + delta * 0.4);
        }
        phys.offset = computeDampedOffset(phys.rawPull);
        applySplashTransform();

        if (phys.rawPull >= getThresholdPx() || delta > 140) {
          dismissSplash();
          return;
        }

        clearTimeout(phys.wheelTimer);
        phys.wheelTimer = setTimeout(() => {
          if (!isDismissed && phys.rawPull > 0) runSpringBack();
        }, CONFIG.physics.wheelReleaseMs);
      }, { passive: false });

      splashEl.addEventListener('touchstart', e => {
        if (isDismissed || e.touches.length !== 1) return;
        cancelSpring();
        phys.isTouching = true;
        phys.isPullGesture = false;
        phys.startX = e.touches[0].clientX;
        phys.startY = e.touches[0].clientY;
        phys.lastY = phys.startY;
        phys.lastTime = performance.now();
      }, { passive: true });

      splashEl.addEventListener('touchmove', e => {
        if (isDismissed || !phys.isTouching || e.touches.length !== 1) return;
        const curX = e.touches[0].clientX;
        const curY = e.touches[0].clientY;
        const dx = curX - phys.startX;
        const dy = curY - phys.startY;

        if (!phys.isPullGesture) {
          // 手指向上滑动（dy < 0）触发地球页上翻进入博客主页
          if (dy < -14 && Math.abs(dy) > Math.abs(dx) * 1.25) {
            phys.isPullGesture = true;
            splashEl.classList.add('dragging');
          } else {
            return;
          }
        }

        e.preventDefault();
        phys.rawPull = Math.max(0, -dy);
        phys.offset = computeDampedOffset(phys.rawPull);
        applySplashTransform();

        const now = performance.now();
        const dt = Math.max(1, now - phys.lastTime);
        phys.velocity = -(curY - phys.lastY) / dt;
        phys.lastY = curY;
        phys.lastTime = now;
      }, { passive: false });

      splashEl.addEventListener('touchend', () => {
        if (!phys.isTouching) return;
        phys.isTouching = false;
        if (!phys.isPullGesture) return;

        const reachedDist = phys.rawPull >= getThresholdPx();
        const reachedVel = phys.velocity >= CONFIG.physics.velocityThreshold && phys.rawPull > 42;
        if (reachedDist || reachedVel) {
          dismissSplash();
        } else {
          phys.velocity = 0;
          runSpringBack();
        }
      }, { passive: true });

      async function fetchWithTimeout(url, timeoutMs) {
        const ctrl = new AbortController();
        const id = setTimeout(() => ctrl.abort(), timeoutMs);
        try {
          const res = await fetch(url, { signal: ctrl.signal });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return await res.json();
        } finally {
          clearTimeout(id);
        }
      }

      async function detectVisitorGeo() {
        for (const api of CONFIG.geoApis) {
          try {
            const data = await fetchWithTimeout(api, 3800);
            const lat = parseFloat(data.latitude ?? data.lat);
            const lng = parseFloat(data.longitude ?? data.lon ?? data.lng);
            const city = data.city || data.region || data.country_name || data.country;
            if (Number.isFinite(lat) && Number.isFinite(lng) && city) {
              return { city, lat, lng, isLive: true };
            }
          } catch (_) {
            // 静默降级到下一个接口
          }
        }
        const fallback = CONFIG.historyVisitors[Math.floor(Math.random() * 7)];
        return { city: fallback.city, lat: fallback.lat, lng: fallback.lng, isLive: true };
      }

      function updateVisitorCapsule(city) {
        visitorCapsuleEl.innerHTML = `<span>🌐 实时连接 · 来自 <strong>${city}</strong> 的访客已接入</span>`;
      }

      function isDayTheme() {
        return document.documentElement.dataset.theme === 'day';
      }

      function getGlobePalette(day) {
        if (day) {
          return {
            atmosphere: '#2fcbe7',
            ocean: '#9bd8f0',
            emissive: '#cdebf8',
            emissiveIntensity: 0.35,
            opacity: 0.94,
            hexDot: 'rgba(14, 141, 168, 0.72)',
            polyCap: 'rgba(255, 255, 255, 0.42)',
            polySide: 'rgba(47, 203, 231, 0.16)',
            polyStroke: 'rgba(47, 203, 231, 0.65)',
            arcCurrent: ['#f59e0b', '#2fcbe7', '#0e8da8'],
            arcHistory: ['rgba(14, 141, 168, 0.75)', 'rgba(47, 203, 231, 0.55)'],
            hubPoint: '#0e8da8',
            visitorPoint: '#f59e0b',
            ringCurrent: (t) => `rgba(245, 158, 11, ${(1 - t).toFixed(2)})`,
            ringHistory: (t) => `rgba(47, 203, 231, ${((1 - t) * 0.75).toFixed(2)})`
          };
        }
        return {
          atmosphere: CONFIG.theme.atmosphere,
          ocean: CONFIG.theme.globeOcean,
          emissive: '#030d24',
          emissiveIntensity: 0.55,
          opacity: 0.88,
          hexDot: 'rgba(56, 189, 248, 0.52)',
          polyCap: 'rgba(8, 28, 64, 0.22)',
          polySide: 'rgba(14, 165, 233, 0.08)',
          polyStroke: 'rgba(56, 189, 248, 0.42)',
          arcCurrent: ['#E0F2FE', '#7DD3FC', '#38BDF8'],
          arcHistory: ['rgba(14,165,233,0.9)', 'rgba(56,189,248,0.65)'],
          hubPoint: '#7DD3FC',
          visitorPoint: '#E0F2FE',
          ringCurrent: (t) => `rgba(224, 242, 254, ${(1 - t).toFixed(2)})`,
          ringHistory: (t) => `rgba(56, 189, 248, ${((1 - t) * 0.75).toFixed(2)})`
        };
      }

      function buildGlobeDatasets(liveVisitor) {
        const pal = getGlobePalette(isDayTheme());
        const hub = CONFIG.centerNode;
        const visitors = CONFIG.historyVisitors.map(v => ({ ...v, isCurrent: false }));
        if (liveVisitor) {
          visitors.push({ ...liveVisitor, isCurrent: true });
        }

        const arcs = visitors.map((v, idx) => ({
          startLat: hub.lat,
          startLng: hub.lng,
          endLat: v.lat,
          endLng: v.lng,
          isCurrent: v.isCurrent,
          dashTime: v.isCurrent ? 1400 : 2100 + (idx % 5) * 320,
          color: v.isCurrent ? pal.arcCurrent : pal.arcHistory
        }));

        const points = [
          {
            lat: hub.lat,
            lng: hub.lng,
            altitude: 0.24,
            radius: 0.58,
            color: pal.hubPoint
          }
        ];
        if (liveVisitor) {
          points.push({
            lat: liveVisitor.lat,
            lng: liveVisitor.lng,
            altitude: 0.14,
            radius: 0.48,
            color: pal.visitorPoint
          });
        }

        const rings = visitors.map(v => ({
          lat: v.lat,
          lng: v.lng,
          maxR: v.isCurrent ? 6.5 : 3.2,
          propagationSpeed: v.isCurrent ? 2.8 : 1.5,
          repeatPeriod: v.isCurrent ? 950 : 1900,
          isCurrent: v.isCurrent
        }));
        rings.push({
          lat: hub.lat,
          lng: hub.lng,
          maxR: 7.2,
          propagationSpeed: 2.2,
          repeatPeriod: 1100,
          isCurrent: true
        });

        const htmlLabels = [
          { lat: hub.lat, lng: hub.lng, text: hub.label, type: 'hub' }
        ];
        if (liveVisitor) {
          htmlLabels.push({
            lat: liveVisitor.lat,
            lng: liveVisitor.lng,
            text: `✦ 当前访客 · ${liveVisitor.city}`,
            type: 'visitor'
          });
        }

        return { arcs, points, rings, htmlLabels };
      }

      async function mountGlobeGL() {
        const w = containerEl.clientWidth || window.innerWidth;
        const h = containerEl.clientHeight || window.innerHeight;
        let hasCountries = false;

        const initPal = getGlobePalette(isDayTheme());
        const world = Globe()(containerEl)
          .width(w)
          .height(h)
          .backgroundColor('rgba(0,0,0,0)')
          .showAtmosphere(true)
          .atmosphereColor(initPal.atmosphere)
          .atmosphereAltitude(0.22)
          .pointOfView({ lat: 28, lng: 108, altitude: w < 640 ? 2.55 : 2.1 }, 0);

        function applyGlobeTheme() {
          const pal = getGlobePalette(isDayTheme());
          world.atmosphereColor(pal.atmosphere);
          const mat = world.globeMaterial();
          if (mat) {
            mat.color.set(pal.ocean);
            mat.emissive.set(pal.emissive);
            mat.emissiveIntensity = pal.emissiveIntensity;
            mat.transparent = true;
            mat.opacity = pal.opacity;
            mat.shininess = 18;
          }
          if (hasCountries) {
            world
              .hexPolygonColor(() => pal.hexDot)
              .polygonCapColor(() => pal.polyCap)
              .polygonSideColor(() => pal.polySide)
              .polygonStrokeColor(() => pal.polyStroke);
          }
          world.ringColor(d => (d.isCurrent ? pal.ringCurrent : pal.ringHistory));
        }

        applyGlobeTheme();

        const controls = world.controls();
        controls.autoRotate = true;
        controls.autoRotateSpeed = 0.52;
        controls.enableZoom = false;
        controls.enablePan = false;

        // 陆地拓扑双 CDN 备源加载，失败时静默保持半透明球体 + 流光弧线
        const topoUrls = Array.isArray(CONFIG.worldTopoUrls) && CONFIG.worldTopoUrls.length
          ? CONFIG.worldTopoUrls
          : [CONFIG.worldTopoUrl];
        for (const topoUrl of topoUrls) {
          try {
            const topo = await fetchWithTimeout(topoUrl, 4500);
            if (window.topojson && topo && topo.objects && topo.objects.countries) {
              const countries = window.topojson.feature(topo, topo.objects.countries).features;
              const pal = getGlobePalette(isDayTheme());
              hasCountries = true;
              world
                .hexPolygonsData(countries)
                .hexPolygonResolution(3)
                .hexPolygonMargin(0.42)
                .hexPolygonUseDots(true)
                .hexPolygonColor(() => pal.hexDot)
                .polygonsData(countries)
                .polygonCapColor(() => pal.polyCap)
                .polygonSideColor(() => pal.polySide)
                .polygonStrokeColor(() => pal.polyStroke)
                .polygonAltitude(0.005);
              break;
            }
          } catch (_) {
            // 尝试下一个备源
          }
        }

        world
          .arcColor(d => d.color)
          .arcAltitudeAutoScale(0.38)
          .arcStroke(d => (d.isCurrent ? 0.95 : 0.42))
          .arcDashLength(0.45)
          .arcDashGap(0.28)
          .arcDashInitialGap(() => Math.random())
          .arcDashAnimateTime(d => d.dashTime)
          .pointAltitude(d => d.altitude)
          .pointRadius(d => d.radius)
          .pointColor(d => d.color)
          .ringColor(d => {
            const pal = getGlobePalette(isDayTheme());
            return d.isCurrent ? pal.ringCurrent : pal.ringHistory;
          })
          .ringMaxRadius(d => d.maxR)
          .ringPropagationSpeed(d => d.propagationSpeed)
          .ringRepeatPeriod(d => d.repeatPeriod)
          .htmlElementsData([])
          .htmlElement(d => {
            const el = document.createElement('div');
            el.className = d.type === 'hub' ? 'hub-node-tag' : 'visitor-node-tag';
            el.innerHTML = d.type === 'hub'
              ? `<span class="hub-ping"></span><span>${d.text}</span>`
              : `<span>${d.text}</span>`;
            return el;
          });

        function applyData(liveVisitor) {
          const ds = buildGlobeDatasets(liveVisitor);
          world
            .arcsData(ds.arcs)
            .pointsData(ds.points)
            .ringsData(ds.rings)
            .htmlElementsData(ds.htmlLabels);
        }

        applyData(null);
        globeInstance = world;

        window.addEventListener('xy-theme-change', () => {
          applyGlobeTheme();
          applyData(currentVisitor);
        });

        window.addEventListener('resize', () => {
          if (!globeInstance) return;
          globeInstance
            .width(containerEl.clientWidth || window.innerWidth)
            .height(containerEl.clientHeight || window.innerHeight);
        }, { passive: true });

        currentVisitor = await detectVisitorGeo();
        updateVisitorCapsule(currentVisitor.city);
        applyData(currentVisitor);
      }

      async function mountCanvasFallbackGlobe() {
        const canvas = document.createElement('canvas');
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        containerEl.appendChild(canvas);
        const ctx = canvas.getContext('2d');

        let rotY = -1.85;
        let isDrag = false;
        let lastX = 0;

        canvas.addEventListener('pointerdown', e => { isDrag = true; lastX = e.clientX; });
        window.addEventListener('pointerup', () => { isDrag = false; });
        window.addEventListener('pointermove', e => {
          if (!isDrag || isDismissed) return;
          rotY += (e.clientX - lastX) * 0.006;
          lastX = e.clientX;
        });

        function project(lat, lng, radius, cx, cy) {
          const phi = (90 - lat) * Math.PI / 180;
          const theta = (lng + 180) * Math.PI / 180 + rotY;
          const x = -radius * Math.sin(phi) * Math.cos(theta);
          const y = radius * Math.cos(phi);
          const z = radius * Math.sin(phi) * Math.sin(theta);
          return { x: cx + x, y: cy - y, z };
        }

        const dots = [];
        for (let lat = -75; lat <= 75; lat += 10) {
          for (let lng = -180; lng < 180; lng += 12) {
            dots.push({ lat, lng });
          }
        }

        function draw() {
          const dpr = Math.min(window.devicePixelRatio || 1, 2);
          const w = containerEl.clientWidth || window.innerWidth;
          const h = containerEl.clientHeight || window.innerHeight;
          if (canvas.width !== w * dpr || canvas.height !== h * dpr) {
            canvas.width = w * dpr;
            canvas.height = h * dpr;
          }
          ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
          ctx.clearRect(0, 0, w, h);

          if (!isDismissed && !isDrag) rotY += 0.0032;

          const day = isDayTheme();
          const cx = w / 2;
          const cy = h / 2 - 12;
          const r = Math.min(w, h) * 0.31;

          const atmo = ctx.createRadialGradient(cx, cy, r * 0.82, cx, cy, r * 1.24);
          atmo.addColorStop(0, day ? 'rgba(47, 203, 231, 0.3)' : 'rgba(14, 165, 233, 0.24)');
          atmo.addColorStop(0.6, day ? 'rgba(255, 224, 138, 0.16)' : 'rgba(14, 165, 233, 0.07)');
          atmo.addColorStop(1, 'transparent');
          ctx.fillStyle = atmo;
          ctx.beginPath();
          ctx.arc(cx, cy, r * 1.24, 0, Math.PI * 2);
          ctx.fill();

          const sphere = ctx.createRadialGradient(cx - r * 0.3, cy - r * 0.3, r * 0.1, cx, cy, r);
          sphere.addColorStop(0, day ? 'rgba(232, 248, 255, 0.94)' : 'rgba(14, 42, 92, 0.85)');
          sphere.addColorStop(1, day ? 'rgba(142, 214, 239, 0.92)' : 'rgba(4, 10, 24, 0.94)');
          ctx.fillStyle = sphere;
          ctx.beginPath();
          ctx.arc(cx, cy, r, 0, Math.PI * 2);
          ctx.fill();
          ctx.strokeStyle = day ? 'rgba(47, 203, 231, 0.65)' : 'rgba(56, 189, 248, 0.35)';
          ctx.lineWidth = 1.2;
          ctx.stroke();

          dots.forEach(d => {
            const p = project(d.lat, d.lng, r, cx, cy);
            if (p.z > 0) {
              ctx.fillStyle = day
                ? `rgba(14, 141, 168, ${(0.22 + (p.z / r) * 0.48).toFixed(2)})`
                : `rgba(56, 189, 248, ${(0.14 + (p.z / r) * 0.42).toFixed(2)})`;
              ctx.beginPath();
              ctx.arc(p.x, p.y, 1.35, 0, Math.PI * 2);
              ctx.fill();
            }
          });

          const hubP = project(CONFIG.centerNode.lat, CONFIG.centerNode.lng, r, cx, cy);
          const list = currentVisitor ? [...CONFIG.historyVisitors, { ...currentVisitor, isCurrent: true }] : CONFIG.historyVisitors;
          list.forEach(v => {
            const vp = project(v.lat, v.lng, r, cx, cy);
            if (hubP.z > -r * 0.2 || vp.z > -r * 0.2) {
              ctx.strokeStyle = day
                ? (v.isCurrent ? 'rgba(245, 158, 11, 0.9)' : 'rgba(14, 141, 168, 0.38)')
                : (v.isCurrent ? 'rgba(224, 242, 254, 0.85)' : 'rgba(56, 189, 248, 0.34)');
              ctx.lineWidth = v.isCurrent ? 1.8 : 0.9;
              ctx.beginPath();
              ctx.moveTo(hubP.x, hubP.y);
              ctx.quadraticCurveTo(cx, cy - r * 0.45, vp.x, vp.y);
              ctx.stroke();
            }
          });

          if (hubP.z > 0) {
            ctx.fillStyle = day ? '#0e8da8' : '#7DD3FC';
            ctx.beginPath();
            ctx.arc(hubP.x, hubP.y, 4.5, 0, Math.PI * 2);
            ctx.fill();
          }

          requestAnimationFrame(draw);
        }
        requestAnimationFrame(draw);

        currentVisitor = await detectVisitorGeo();
        updateVisitorCapsule(currentVisitor.city);
      }

      function bootGlobe() {
        if (typeof window.Globe === 'function') {
          try {
            Promise.resolve(mountGlobeGL()).catch(() => {
              containerEl.innerHTML = '';
              mountCanvasFallbackGlobe();
            });
          } catch (_) {
            containerEl.innerHTML = '';
            mountCanvasFallbackGlobe();
          }
        } else {
          mountCanvasFallbackGlobe();
        }
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootGlobe, { once: true });
      } else {
        bootGlobe();
      }
    })();

    /* =========================================================================
     * 7. 服务器状态模块（Komari 实时监控：/api/nodes + wss://.../api/clients + 延迟/丢包）
     * ========================================================================= */
    (function initKomariServerStatus() {
      try {
        const cardEl = document.getElementById('server-status-card');
        const bodyEl = document.getElementById('srv-body');
        const summaryDotEl = document.getElementById('srv-summary-dot');
        const summaryTextEl = document.getElementById('srv-summary-text');
        const channelPillEl = document.getElementById('srv-channel-pill');
        if (!cardEl || !bodyEl || !summaryDotEl || !summaryTextEl || !channelPillEl) return;

        // 卡片鼠标跟随高光（与现有 Bento 卡视觉一致，无 3D 变形保证数据清晰）
        cardEl.addEventListener('pointermove', (e) => {
          try {
            const rect = cardEl.getBoundingClientRect();
            cardEl.style.setProperty('--mx', `${e.clientX - rect.left}px`);
            cardEl.style.setProperty('--my', `${e.clientY - rect.top}px`);
          } catch (_) {}
        });

        const KOMARI_ORIGIN = 'https://komari.uamme.com';
        const KOMARI_WS_URL = 'wss://komari.uamme.com/api/clients';
        const FETCH_TIMEOUT_MS = 8000;
        const WS_POLL_MS = 5000;
        const PING_REFRESH_MS = 30000;
        const RECENT_FALLBACK_MS = 10000;
        const ONLINE_STALE_MS = 120000;

        const state = {
          nodes: [],
          onlineSet: new Set(),
          reports: Object.create(null),
          pingMap: Object.create(null), // uuid -> { latencyMs: number|null, lossPct: number|null }
          ws: null,
          wsLastFrameAt: 0,
          wsPollTimer: null,
          wsReconnectTimer: null,
          pingTimer: null,
          recentFallbackTimer: null,
          destroyed: false,
          mode: 'connecting', // 'ws' | 'http' | 'connecting' | 'error'
          hasRealtime: false
        };

        function escapeHtml(str) {
          return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
        }

        function clampPercent(val) {
          const n = Number(val);
          if (!Number.isFinite(n)) return null;
          return Math.max(0, Math.min(100, n));
        }

        function formatSpeed(bytesPerSec) {
          const n = Number(bytesPerSec);
          if (!Number.isFinite(n) || n < 0) return null;
          if (n < 1024) return `${Math.round(n)} B/s`;
          if (n < 1024 * 1024) return `${(n / 1024).toFixed(1)} KB/s`;
          if (n < 1024 * 1024 * 1024) return `${(n / (1024 * 1024)).toFixed(2)} MB/s`;
          return `${(n / (1024 * 1024 * 1024)).toFixed(2)} GB/s`;
        }

        function getBarLevelClass(pct, isRam) {
          if (pct == null) return isRam ? 'is-ram' : '';
          if (pct >= 90) return 'is-high';
          if (pct >= 75) return 'is-warn';
          return isRam ? 'is-ram' : '';
        }

        function getLatencyClass(ms) {
          if (ms == null || !Number.isFinite(ms)) return 'lat-none';
          if (ms < 60) return 'lat-good';
          if (ms < 150) return 'lat-mid';
          if (ms < 260) return 'lat-warn';
          return 'lat-bad';
        }

        function getLossClass(lossPct) {
          if (lossPct == null || !Number.isFinite(lossPct)) return 'loss-none';
          if (lossPct <= 0) return 'loss-ok';
          if (lossPct < 30) return 'loss-warn';
          return 'loss-bad';
        }

        function formatLoss(lossPct) {
          if (lossPct == null || !Number.isFinite(lossPct)) return '—';
          const rounded = Math.round(lossPct * 10) / 10;
          return `${rounded}%`;
        }

        async function fetchJsonWithTimeout(url, options, timeoutMs) {
          const controller = typeof AbortController === 'function' ? new AbortController() : null;
          const timer = controller ? setTimeout(() => {
            try { controller.abort(); } catch (_) {}
          }, timeoutMs || FETCH_TIMEOUT_MS) : null;

          try {
            const fetchOpts = Object.assign({ mode: 'cors', cache: 'no-store' }, options || {});
            if (controller) fetchOpts.signal = controller.signal;
            const res = await fetch(url, fetchOpts);
            if (!res || !res.ok) throw new Error(`HTTP ${res ? res.status : 'ERR'}`);
            return await res.json();
          } finally {
            if (timer) clearTimeout(timer);
          }
        }

        function renderFallback(reasonText) {
          try {
            state.mode = 'error';
            summaryDotEl.className = 'srv-summary-dot is-offline';
            summaryTextEl.textContent = '在线 — / —';
            channelPillEl.textContent = '暂不可达';
            bodyEl.innerHTML =
              '<div class="srv-state-box">' +
                '<div class="srv-state-title">暂未获取到状态</div>' +
                `<div class="srv-state-desc">${escapeHtml(reasonText || '监控接口暂不可达或受跨域策略限制，不影响其他模块使用')}</div>` +
                '<button type="button" class="srv-retry-btn" id="srv-retry-btn">重新获取</button>' +
              '</div>';
            const retryBtn = document.getElementById('srv-retry-btn');
            if (retryBtn) {
              retryBtn.addEventListener('click', () => {
                boot();
              });
            }
          } catch (_) {}
        }

        function updateHeader() {
          try {
            const total = state.nodes.length;
            let onlineCount = 0;
            for (let i = 0; i < total; i++) {
              if (state.onlineSet.has(state.nodes[i].uuid)) onlineCount++;
            }

            if (total === 0) {
              summaryDotEl.className = 'srv-summary-dot is-offline';
              summaryTextEl.textContent = '在线 — / —';
            } else if (!state.hasRealtime) {
              summaryDotEl.className = 'srv-summary-dot is-warn';
              summaryTextEl.textContent = `节点 ${total} 台`;
            } else {
              summaryDotEl.className = onlineCount > 0 ? 'srv-summary-dot' : 'srv-summary-dot is-offline';
              summaryTextEl.textContent = `在线 ${onlineCount} / ${total}`;
            }

            if (state.mode === 'ws') {
              channelPillEl.textContent = 'WS 实时';
            } else if (state.mode === 'http') {
              channelPillEl.textContent = 'HTTP 轮询';
            } else if (state.mode === 'connecting') {
              channelPillEl.textContent = '连接中';
            } else {
              channelPillEl.textContent = '暂不可达';
            }
          } catch (_) {}
        }

        function renderNodes() {
          try {
            if (!state.nodes.length) {
              renderFallback('暂未获取到节点列表');
              return;
            }
            updateHeader();

            // 在线节点优先，其余按 Komari weight 排序
            const sorted = state.nodes.slice().sort((a, b) => {
              const aOn = state.onlineSet.has(a.uuid) ? 1 : 0;
              const bOn = state.onlineSet.has(b.uuid) ? 1 : 0;
              if (aOn !== bOn) return bOn - aOn;
              const aw = Number.isFinite(Number(a.weight)) ? Number(a.weight) : 9999;
              const bw = Number.isFinite(Number(b.weight)) ? Number(b.weight) : 9999;
              return aw - bw;
            });

            const cardsHtml = sorted.map((node) => {
              const uuid = node.uuid;
              const isOnline = state.onlineSet.has(uuid);
              const report = state.reports[uuid] || null;
              const ping = state.pingMap[uuid] || null;

              const flag = (node.region && String(node.region).trim()) ? escapeHtml(node.region) : '🌐';
              const name = escapeHtml(node.name || uuid.slice(0, 8));

              // 延迟与丢包（来自真实接口，无数据绝不编造）
              const latencyMs = (ping && Number.isFinite(ping.latencyMs)) ? ping.latencyMs : null;
              const lossPct = (ping && Number.isFinite(ping.lossPct)) ? ping.lossPct : null;
              const latencyText = latencyMs != null ? `${Math.round(latencyMs)} ms` : '—';
              const latencyCls = getLatencyClass(latencyMs);
              const lossText = formatLoss(lossPct);
              const lossCls = getLossClass(lossPct);

              // CPU
              const cpuPct = (isOnline && report && report.cpu) ? clampPercent(report.cpu.usage) : null;
              const cpuText = cpuPct != null ? `${cpuPct.toFixed(1)}%` : '—';
              const cpuWidth = cpuPct != null ? `${cpuPct.toFixed(1)}%` : '0%';
              const cpuBarCls = getBarLevelClass(cpuPct, false);

              // 内存
              let ramPct = null;
              if (isOnline && report && report.ram) {
                const ramTotal = Number(report.ram.total) || Number(node.mem_total) || 0;
                const ramUsed = Number(report.ram.used);
                if (ramTotal > 0 && Number.isFinite(ramUsed)) {
                  ramPct = clampPercent((ramUsed / ramTotal) * 100);
                }
              }
              const ramText = ramPct != null ? `${ramPct.toFixed(1)}%` : '—';
              const ramWidth = ramPct != null ? `${ramPct.toFixed(1)}%` : '0%';
              const ramBarCls = getBarLevelClass(ramPct, true);

              // 负载（接口有则显示）
              let loadHtml = '';
              if (isOnline && report && report.load && Number.isFinite(Number(report.load.load1))) {
                loadHtml = `<span class="srv-meta-item">负载 ${Number(report.load.load1).toFixed(2)}</span>`;
              }

              // 上下行速率（接口有则显示）
              let netHtml = '';
              if (isOnline && report && report.network) {
                const upStr = formatSpeed(report.network.up);
                const downStr = formatSpeed(report.network.down);
                if (upStr || downStr) {
                  netHtml =
                    '<span class="srv-meta-item">' +
                      (upStr ? `<span class="srv-net-up">↑ ${escapeHtml(upStr)}</span>` : '') +
                      (upStr && downStr ? ' ' : '') +
                      (downStr ? `<span class="srv-net-down">↓ ${escapeHtml(downStr)}</span>` : '') +
                    '</span>';
                }
              }

              const metaRowHtml = (loadHtml || netHtml)
                ? `<div class="srv-meta-row">${loadHtml}${netHtml}</div>`
                : '';

              // 节点状态语义：高丢包/全丢包且无延迟时显示黄色异常态
              const isPacketLossWarn = isOnline && (
                (lossPct != null && lossPct >= 100) ||
                (lossPct != null && lossPct >= 50 && latencyMs == null)
              );
              const statusCls = !isOnline ? 'offline' : (isPacketLossWarn ? 'warning' : 'online');
              const statusText = !isOnline ? '离线' : (isPacketLossWarn ? '丢包异常' : '在线');

              return (
                `<article class="srv-node${isOnline ? '' : ' is-offline'}">` +
                  '<div class="srv-node-top">' +
                    '<div class="srv-node-identity">' +
                      `<span class="srv-node-flag" aria-hidden="true">${flag}</span>` +
                      `<span class="srv-node-name" title="${name}">${name}</span>` +
                    '</div>' +
                    `<span class="srv-status-badge ${statusCls}"><i aria-hidden="true"></i>${statusText}</span>` +
                  '</div>' +

                  '<div class="srv-latency-box">' +
                    '<div class="srv-latency-main">' +
                      '<span class="srv-latency-label">延迟</span>' +
                      `<span class="srv-latency-val ${latencyCls}">${latencyText}</span>` +
                    '</div>' +
                    `<span class="srv-loss-tag ${lossCls}">丢包 ${lossText}</span>` +
                  '</div>' +

                  '<div class="srv-bars">' +
                    '<div class="srv-bar-row">' +
                      `<div class="srv-bar-head"><span>CPU</span><span class="srv-bar-val">${cpuText}</span></div>` +
                      `<div class="srv-bar-track"><div class="srv-bar-fill ${cpuBarCls}" style="width:${cpuWidth}"></div></div>` +
                    '</div>' +
                    '<div class="srv-bar-row">' +
                      `<div class="srv-bar-head"><span>内存</span><span class="srv-bar-val">${ramText}</span></div>` +
                      `<div class="srv-bar-track"><div class="srv-bar-fill ${ramBarCls}" style="width:${ramWidth}"></div></div>` +
                    '</div>' +
                  '</div>' +

                  metaRowHtml +
                '</article>'
              );
            }).join('');

            bodyEl.innerHTML = `<div class="srv-grid">${cardsHtml}</div>`;
          } catch (_) {
            renderFallback('状态渲染异常');
          }
        }

        function applyWsPayload(raw) {
          try {
            const parsed = typeof raw === 'string' ? JSON.parse(raw) : raw;
            if (!parsed || typeof parsed !== 'object') return;
            const payload = (parsed.data && (Array.isArray(parsed.data.online) || (parsed.data.data && typeof parsed.data.data === 'object')))
              ? parsed.data
              : parsed;

            if (Array.isArray(payload.online)) {
              state.onlineSet = new Set(payload.online);
            }
            if (payload.data && typeof payload.data === 'object') {
              Object.keys(payload.data).forEach((uuid) => {
                if (payload.data[uuid] && typeof payload.data[uuid] === 'object') {
                  state.reports[uuid] = payload.data[uuid];
                }
              });
            }
            state.wsLastFrameAt = Date.now();
            state.hasRealtime = true;
            state.mode = 'ws';
            renderNodes();
          } catch (_) {}
        }

        async function fetchRecentFallback() {
          try {
            if (!state.nodes.length || state.destroyed) return;
            const results = await Promise.allSettled(
              state.nodes.map((n) =>
                fetchJsonWithTimeout(`${KOMARI_ORIGIN}/api/recent/${encodeURIComponent(n.uuid)}`, { method: 'GET' }, FETCH_TIMEOUT_MS)
                  .then((json) => ({ uuid: n.uuid, json }))
              )
            );
            let anySuccess = false;
            const now = Date.now();
            results.forEach((r) => {
              if (r.status !== 'fulfilled' || !r.value) return;
              const { uuid, json } = r.value;
              const arr = json && Array.isArray(json.data) ? json.data : [];
              if (arr.length > 0 && arr[0] && typeof arr[0] === 'object') {
                anySuccess = true;
                const latest = arr[0];
                state.reports[uuid] = latest;
                const ts = latest.updated_at ? Date.parse(latest.updated_at) : NaN;
                if (Number.isFinite(ts) && (now - ts) <= ONLINE_STALE_MS) {
                  state.onlineSet.add(uuid);
                } else {
                  state.onlineSet.delete(uuid);
                }
              }
            });
            if (anySuccess) {
              state.hasRealtime = true;
              if (state.mode !== 'ws') state.mode = 'http';
              renderNodes();
            }
          } catch (_) {}
        }

        // 延迟 & 丢包获取：优先 POST /api/rpc2 (public:getPingMetricStats)，失败则降级 GET /api/records/ping
        async function loadPingStats() {
          try {
            if (!state.nodes.length || state.destroyed) return;
            const uuids = state.nodes.map((n) => n.uuid);

            // 方案 A：Komari 面板实际使用的 JSON-RPC2 聚合接口
            try {
              const rpcJson = await fetchJsonWithTimeout(
                `${KOMARI_ORIGIN}/api/rpc2`,
                {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({
                    jsonrpc: '2.0',
                    method: 'public:getPingMetricStats',
                    params: { hours: 1, entity_ids: uuids },
                    id: 1
                  })
                },
                FETCH_TIMEOUT_MS
              );

              const rows = rpcJson && rpcJson.result && Array.isArray(rpcJson.result.stats)
                ? rpcJson.result.stats
                : null;

              if (rows) {
                const agg = Object.create(null);
                rows.forEach((row) => {
                  if (!row || !row.entity_id) return;
                  const id = String(row.entity_id);
                  if (!agg[id]) agg[id] = { total: 0, valid: 0, weighted: 0 };
                  const attempts = Math.max(0, Number(row.total) || 0);
                  const success = Math.min(attempts, Math.max(0, Number(row.valid) || 0));
                  agg[id].total += attempts;
                  agg[id].valid += success;
                  const avgVal = Number(row.avg);
                  if (success > 0 && Number.isFinite(avgVal)) {
                    agg[id].weighted += success * avgVal;
                  }
                });

                const nextMap = Object.create(null);
                uuids.forEach((id) => {
                  const item = agg[id];
                  if (item && item.total > 0) {
                    nextMap[id] = {
                      latencyMs: item.valid > 0 ? (item.weighted / item.valid) : null,
                      lossPct: ((item.total - item.valid) / item.total) * 100
                    };
                  } else {
                    nextMap[id] = { latencyMs: null, lossPct: null };
                  }
                });
                state.pingMap = nextMap;
                renderNodes();
                return;
              }
            } catch (_) {
              // 若 POST /api/rpc2 受 CORS 预检或网络影响，自动降级到 GET /api/records/ping
            }

            // 方案 B：GET /api/records/ping?uuid=...&hours=1（简单 GET 请求）
            try {
              const results = await Promise.allSettled(
                uuids.map((id) =>
                  fetchJsonWithTimeout(`${KOMARI_ORIGIN}/api/records/ping?uuid=${encodeURIComponent(id)}&hours=1`, { method: 'GET' }, FETCH_TIMEOUT_MS)
                    .then((json) => ({ id, json }))
                )
              );
              let anyPing = false;
              const nextMap = Object.create(null);
              results.forEach((r) => {
                if (r.status !== 'fulfilled' || !r.value) return;
                const { id, json } = r.value;
                const records = json && json.data && Array.isArray(json.data.records) ? json.data.records : [];
                if (records.length > 0) {
                  anyPing = true;
                  let validCount = 0;
                  let sum = 0;
                  records.forEach((rec) => {
                    const v = Number(rec && rec.value);
                    if (Number.isFinite(v) && v >= 0) {
                      validCount++;
                      sum += v;
                    }
                  });
                  nextMap[id] = {
                    latencyMs: validCount > 0 ? (sum / validCount) : null,
                    lossPct: ((records.length - validCount) / records.length) * 100
                  };
                }
              });
              if (anyPing) {
                state.pingMap = nextMap;
                renderNodes();
              }
            } catch (_) {}
          } catch (_) {}
        }

        function closeWs() {
          try {
            if (state.wsPollTimer) { clearInterval(state.wsPollTimer); state.wsPollTimer = null; }
            if (state.wsReconnectTimer) { clearTimeout(state.wsReconnectTimer); state.wsReconnectTimer = null; }
            if (state.ws) {
              state.ws.onopen = null;
              state.ws.onmessage = null;
              state.ws.onerror = null;
              state.ws.onclose = null;
              try { state.ws.close(); } catch (_) {}
              state.ws = null;
            }
          } catch (_) {}
        }

        function connectWs() {
          try {
            closeWs();
            if (state.destroyed || typeof WebSocket !== 'function') {
              fetchRecentFallback();
              return;
            }
            const ws = new WebSocket(KOMARI_WS_URL);
            state.ws = ws;

            ws.onopen = () => {
              try {
                if (ws.readyState === 1) ws.send('get');
                if (state.wsPollTimer) clearInterval(state.wsPollTimer);
                state.wsPollTimer = setInterval(() => {
                  try {
                    if (!document.hidden && state.ws && state.ws.readyState === 1) {
                      state.ws.send('get');
                    }
                  } catch (_) {}
                }, WS_POLL_MS);
              } catch (_) {}
            };

            ws.onmessage = (evt) => {
              applyWsPayload(evt && evt.data);
            };

            ws.onerror = () => {
              try {
                if (!state.hasRealtime) fetchRecentFallback();
              } catch (_) {}
            };

            ws.onclose = () => {
              try {
                if (state.wsPollTimer) { clearInterval(state.wsPollTimer); state.wsPollTimer = null; }
                if (!state.destroyed) {
                  if (!state.hasRealtime) fetchRecentFallback();
                  state.wsReconnectTimer = setTimeout(() => {
                    if (!state.destroyed) connectWs();
                  }, 15000);
                }
              } catch (_) {}
            };
          } catch (_) {
            fetchRecentFallback();
          }
        }

        function clearAllTimers() {
          closeWs();
          if (state.pingTimer) { clearInterval(state.pingTimer); state.pingTimer = null; }
          if (state.recentFallbackTimer) { clearTimeout(state.recentFallbackTimer); state.recentFallbackTimer = null; }
        }

        async function boot() {
          try {
            clearAllTimers();
            state.mode = 'connecting';
            state.hasRealtime = false;
            summaryDotEl.className = 'srv-summary-dot is-offline';
            summaryTextEl.textContent = '在线 — / —';
            channelPillEl.textContent = '连接中';
            bodyEl.innerHTML =
              '<div class="srv-state-box">' +
                '<div class="srv-state-title">正在连接节点监控…</div>' +
                '<div class="srv-state-desc">正在获取 Komari 实时节点与延迟数据</div>' +
              '</div>';

            const nodesJson = await fetchJsonWithTimeout(`${KOMARI_ORIGIN}/api/nodes`, { method: 'GET' }, FETCH_TIMEOUT_MS);
            const rawList = nodesJson && Array.isArray(nodesJson.data) ? nodesJson.data : null;
            if (!rawList || rawList.length === 0) {
              renderFallback('暂未获取到节点数据');
              return;
            }

            state.nodes = rawList.filter((n) => n && n.uuid && !n.hidden);
            if (state.nodes.length === 0) {
              renderFallback('当前无可展示的公开节点');
              return;
            }

            renderNodes();
            connectWs();
            loadPingStats();

            // 若 WS 3.5 秒内未推帧，先用 /api/recent/{uuid} 补齐一次
            state.recentFallbackTimer = setTimeout(() => {
              if (!state.destroyed && !state.hasRealtime) {
                fetchRecentFallback();
              }
            }, 3500);

            // 每 30 秒刷新一次延迟与丢包均值
            state.pingTimer = setInterval(() => {
              if (!document.hidden && !state.destroyed) {
                loadPingStats();
                // 若 WS 长时间无帧，定期走 HTTP 兜底
                if (state.mode !== 'ws' || (Date.now() - state.wsLastFrameAt) > RECENT_FALLBACK_MS * 2) {
                  fetchRecentFallback();
                }
              }
            }, PING_REFRESH_MS);
          } catch (_) {
            renderFallback('监控接口暂不可达或受跨域策略限制，不影响其他模块使用');
          }
        }

        window.addEventListener('pagehide', () => {
          state.destroyed = true;
          clearAllTimers();
        });

        boot();
      } catch (_) {}
    })();
  </script>
</body>
</html>
