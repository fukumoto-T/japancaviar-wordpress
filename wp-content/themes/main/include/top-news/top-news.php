<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once __DIR__ . '/helpers.php';
if ( is_admin() ) {
    require_once __DIR__ . '/admin.php';
}

/* 帯カード用の画像サイズ（既存の正方形120pxとは別に大きめを用意） */
add_action( 'after_setup_theme', 'jc_top_news_image_size' );
function jc_top_news_image_size() {
    // 既定は 1:1。WFに合わせて福元が調整可。crop=true。
    add_image_size( 'top-news-card', 600, 600, true );
}

/* フロント資産（トップのみ） */
add_action( 'wp_enqueue_scripts', 'jc_top_news_front_assets' );
function jc_top_news_front_assets() {
    if ( ! ( is_front_page() || is_home() ) ) { return; }
    $base = get_template_directory_uri() . '/include/top-news/assets';
    wp_enqueue_style( 'jc-top-news', $base . '/top-news.css', array(), '1.1.1' );
    wp_enqueue_script( 'jc-top-news', $base . '/top-news.js', array(), '1.1.1', true );
}

/* 管理画面資産（当該ページのみ） */
add_action( 'admin_enqueue_scripts', 'jc_top_news_admin_assets' );
function jc_top_news_admin_assets( $hook ) {
    // 当該ページの hook 名（toplevel_page_jc-top-news）を想定。jc-top-news を含むかで判定。
    if ( strpos( $hook, 'jc-top-news' ) === false ) { return; }
    $base = get_template_directory_uri() . '/include/top-news/assets';
    wp_enqueue_media(); // TOP専用サムネのメディア選択（⑧）
    wp_enqueue_style( 'jc-top-news-admin', $base . '/top-news-admin.css', array(), '1.1.0' );
    wp_enqueue_script( 'jquery-ui-sortable' ); // WP同梱
    wp_enqueue_script( 'jc-top-news-admin', $base . '/top-news-admin.js', array( 'jquery', 'jquery-ui-sortable' ), '1.1.0', true );
}
