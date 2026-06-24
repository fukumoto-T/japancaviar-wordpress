<?php

// ソース上のwpのバージョンを非表示（セキュリティ対策）
remove_action('wp_head', 'wp_generator');


// remove_filter('the_content', 'wpautop');

// 自動変換を無効
remove_filter('the_title', 'wptexturize');
remove_filter('the_content', 'wptexturize');

// 固定ページのみ自動整形機能を無効化
function disable_page_wpautop()
{
    if (is_page()) remove_filter('the_content', 'wpautop');
}
add_action('wp', 'disable_page_wpautop');


/* js,cssに付与されるwpバージョンを削除
------------------------------------------ */
function remove_cssjs_ver($src)
{
    if (strpos($src, '?ver=')) $src = remove_query_arg('ver', $src);
    return $src;
}
add_filter('script_loader_src', 'remove_cssjs_ver', 10, 2);
add_filter('style_loader_src', 'remove_cssjs_ver', 10, 2);


/* アイキャッチ
------------------------------------------ */
/* 画像有効 */
add_theme_support('post-thumbnails');
add_image_size('news-thumbnails', 120, 120, array('center', 'center'));
add_image_size('product-thumbnails', 540, 334, array('center', 'center'));


/* 絵文字機能停止
------------------------------------------ */
function disable_emojis()
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
}
add_action('init', 'disable_emojis');


/* 管理画面内の見た目をカスタマイズ
------------------------------------------ */
/*  カスタムフィールド（固定ページcss）*/
function my_admin_print_styles()
{
?>
    <style>
        /* カスタムフィールド */
        #acf-page-css {
            max-width: 300px;
        }

        .post-type-product div#postdivrich {
            display: none;
        }
    </style>
    <?php
}
add_action('admin_print_styles', 'my_admin_print_styles');


/* ウィジェット
------------------------------------------ */
if (function_exists('register_sidebar')) {

    register_sidebar(array(
        'name' => 'サイドバー1',
        'id' => 'sidebar1',
        'before_widget' => '<div>',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => 'サイドバー2',
        'id' => 'sidebar2',
        'before_widget' => '<div>',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => 'サイドバー3',
        'id' => 'sidebar3',
        'before_widget' => '<div>',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));
}



/* jQueryの読み込み
------------------------------------------ */
if (!is_admin()) {
    function load_external_jQuery()
    {
        wp_deregister_script('jquery'); //あらかじめ登録されているjQueryを解除

        $url = 'https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js'; //チェックするGoogle CNDのURL
        $test_url = @fopen($url, 'r'); //Google CDNが利用可能かチェック
        if ($test_url !== false) {
            //Google CDNが利用可能であればGoogle Hosted LibrariesのjQueryを登録
            wp_register_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js', array(), NULL, false);
        } else {
            //Google CDNが利用不可であればローカルのjQueryを登録する
            $local_url = get_template_directory_uri() . "/js/jquery.min.js";
            wp_register_script('jquery', $local_url, array(), NULL, false);
        }
        wp_enqueue_script('matchHeight', get_template_directory_uri() . "/js/jquery.matchHeight-min.js", array('jquery'), NULL, true);
        wp_enqueue_script('slick', get_template_directory_uri() . "/js/jquery.slick.min.js", array('jquery'), NULL, true);
        wp_enqueue_script('common-js', get_template_directory_uri() . "/js/common.js", array('jquery'), NULL, true);
        wp_enqueue_script('about-js', get_template_directory_uri() . "/js/content.about.js?v=1.0.0", array('jquery'), NULL, true);

        if (is_page('inquiry')) {
            wp_enqueue_script('validationEngine', get_template_directory_uri() . "/js/jquery.validationEngine.js", array('jquery'), NULL, true);
            wp_enqueue_script('validationEngine-ja', get_template_directory_uri() . "/js/jquery.validationEngine-ja.js", array('jquery'), NULL, true);
        }
        if (get_post_type() == 'product') {
            wp_enqueue_script('product-filter', get_template_directory_uri() . "/js/product-filter.js", array('jquery'), NULL, true);
        }
    }
    add_action('wp_enqueue_scripts', 'load_external_jQuery');
}


/* 固定ページでのタグ省略
------------------------------------------ */
// img パス省略  <img src="[tpl_url]/images/~>
function shortcode_template_directory()
{
    return get_template_directory_uri();
}
add_shortcode('tpl_url', 'shortcode_template_directory');

// a パス省略
function shortcode_homeurl()
{
    return home_url();
}
add_shortcode('url', 'shortcode_homeurl');

// Retina対応するために必要
function imagepassshort($arg)
{
    $content = str_replace('"images/', '"' . get_template_directory_uri() . '/images/', $arg);
    $content = str_replace(',images/', ',' . get_template_directory_uri() . '/images/', $content);
    return $content;
}
add_action('the_content', 'imagepassshort');


/* title属性　消去
------------------------------------------ */
function delete_list_categories_title_attribute($output)
{
    $output = preg_replace('/ title="[^"]*"/', '', $output);
    return $output;
}
add_filter('wp_list_categories', 'delete_list_categories_title_attribute');


/* 固定ページにphp読み込み
------------------------------------------ */
function Include_my_php($params = array())
{
    extract(shortcode_atts(array(
        'file' => 'default'
    ), $params));
    ob_start();
    include(get_theme_root() . '/' . get_template() . "/include/$file.php");
    return ob_get_clean();
}
add_shortcode('myphp', 'Include_my_php');


/* 投稿一覧表示件数
------------------------------------------ */
function change_posts_per_page($query)
{
    if (is_admin() || !$query->is_main_query())
        return;

    if ($query->is_category()) {
        $query->set('posts_per_page', '10');
    }
    if ($query->is_post_type_archive('product')) {
        $query->set('posts_per_page', '30');
    }
}
add_action('pre_get_posts', 'change_posts_per_page');



/* カスタム投稿
------------------------------------------ */
function my_post_type1()
{
    register_post_type(
        'product',
        array(
            'label' => 'ラインナップ',
            'public' => true,
            'has_archive' => true,
            'menu_position' => 5
        )
    );
    register_taxonomy(
        'product-cat',
        'product',
        array(
            'label' => 'カテゴリ',
            'labels' => array(
                'all_items' => 'カテゴリ一覧',
                'add_new_item' => '新規カテゴリを追加'
            ),
            'hierarchical' => true,

            'rewrite' => array('slug' => 'product/category')
        )
    );
}
add_action('init', 'my_post_type1');

/* カテゴリページURLをリライト */
add_rewrite_rule('product/category/([^/]+)/?$', 'index.php?product-cat=$matches[1]', 'top');


/* 投稿一覧のmeta設定
------------------------------------------ */
// function my_description($description) {
//     if (is_post_type_archive('hoge1')) {
//         /* hoge1 */
//         $description = 'hoge1のディスクリプションが入ります。';
//     } else if (is_post_type_archive('hoge2')) {
//         /* hoge2 */
//         $description = 'hoge2のディスクリプションが入ります。';
//     }
//     return $description;
// }
// add_filter('aioseop_description', 'my_description');

// function my_keywords($keywords){
//     if(is_post_type_archive('hoge1')){
//     $keywords = 'hoge1のキーワードが入ります。';
//     }
//     return $keywords;
// }
// add_filter('aioseop_keywords', 'my_keywords');

/* /category/を削除するために、パーマリンクで.ベースにした時に有効 */
function my_canonical($canonical)
{
    if (is_archive()) {
        $canonical = home_url() . '/news/';
    }
    return $canonical;
}
add_filter('aioseop_canonical_url', 'my_canonical');


/* 最上階層の固定ページスラッグを取得
------------------------------------------ */
function ps_get_root_page($cur_post, $cnt = 0)
{

    if ($cnt > 100) {
        return false;
    }
    $cnt++;

    if ($cur_post->post_parent == 0) {

        $root_page = $cur_post;
    } else {

        $root_page = ps_get_root_page(get_post($cur_post->post_parent), $cnt);
    }
    return $root_page;
}


/* 最上階層の固定ページタイトルを取得
------------------------------------------ */
function get_toplevel_page_title()
{
    if (!is_page()) {
        return '';
    }

    global $post;
    $p = $post;
    while ($p->post_parent != 0) {
        $p = get_post($p->post_parent);
    }
    return $p->post_title;
}


/* スマホ判別
------------------------------------------ */
function is_mobile()
{
    $useragents = array(
        'iPhone', // iPhone
        'iPod', // iPod touch
        'Android.*Mobile', // 1.5+ Android *** Only mobile
        'Windows.*Phone', // *** Windows Phone
        'dream', // Pre 1.5 Android
        'CUPCAKE', // 1.5+ Android
        'blackberry9500', // Storm
        'blackberry9530', // Storm
        'blackberry9520', // Storm v2
        'blackberry9550', // Storm v2
        'blackberry9800', // Torch
        'webOS', // Palm Pre Experimental
        'incognito', // Other iPhone browser
        'webmate' // Other iPhone browser
    );
    $pattern = '/' . implode('|', $useragents) . '/i';
    return preg_match($pattern, $_SERVER['HTTP_USER_AGENT']);
}


/* カスタム投稿リビジョン機能追加
------------------------------------------ */
function my_custom_revision()
{
    add_post_type_support('product', 'revisions');
}
add_action('init', 'my_custom_revision');


/* カスタム投稿 Bogo対応
------------------------------------------ */
add_filter('bogo_localizable_post_types', 'add_localizable_post_types', 10, 1);
function add_localizable_post_types($localizable)
{
    $localizable[] = 'product';
    return $localizable;
}


function add_slider_files()
{
    //スタイルシートの読み込み
    wp_enqueue_style('swiper-style', 'https://unpkg.com/swiper/swiper-bundle.min.css');

    //JavaScript の読み込み
    wp_enqueue_script('swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', '', '', true);
}
add_action('wp_enqueue_scripts', 'add_slider_files');


function slider_scripts()
{
    wp_enqueue_script('slider', get_template_directory_uri() . '/slider.js', array('jquery'));
}
add_action('wp_enqueue_scripts', 'slider_scripts');



// カテゴリ別新着
function cat_post_list($show_num, $cat_id)
{
    global $post;
    $args = array('posts_per_page' => $show_num, 'cat' => $cat_id);
    $myposts = get_posts($args);
    foreach ($myposts as $post) {
        setup_postdata($post);
    ?>
        <li>
            <?php the_post_thumbnail(array(100, 100), array('alt' => get_the_title())); ?>
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </li>
<?php
    }
    wp_reset_postdata();
}

