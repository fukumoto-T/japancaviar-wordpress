<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', 'jc_top_news_admin_menu' );
function jc_top_news_admin_menu() {
    add_menu_page(
        'トップお知らせ', 'トップお知らせ', 'edit_posts',
        'jc-top-news', 'jc_top_news_admin_page', 'dashicons-megaphone', 26
    );
}

function jc_top_news_admin_page() {
    if ( ! current_user_can( 'edit_posts' ) ) { wp_die( '権限がありません。' ); }

    // 保存
    if ( isset( $_POST['jc_top_news_submit'] ) ) {
        check_admin_referer( 'jc_top_news_save', 'jc_top_news_nonce' );
        $raw = isset( $_POST['jc_top_news_ids'] ) ? wp_unslash( $_POST['jc_top_news_ids'] ) : '';
        $ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
        $clean = array();
        foreach ( $ids as $id ) {
            $p = get_post( $id );
            if ( $p && $p->post_status === 'publish' && has_category( JC_TOP_NEWS_CATEGORY, $p ) ) {
                $clean[] = (int) $id;
            }
        }
        $clean = array_values( array_unique( $clean ) );
        update_option( 'jc_top_news', $clean );
        echo '<div class="notice notice-success is-dismissible"><p>保存しました。</p></div>';
    }

    $selected_ids = get_option( 'jc_top_news', array() );
    if ( ! is_array( $selected_ids ) ) { $selected_ids = array(); }
    $selected_ids = array_values( array_filter( array_map( 'absint', $selected_ids ) ) );

    // 候補（最新50・newsカテゴリ）
    $candidates = get_posts( array(
        'category_name'  => JC_TOP_NEWS_CATEGORY,
        'posts_per_page' => 50,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ) );

    // 表示中（順序どおり）。get_posts は順序保持しないため post__in + orderby
    $selected_posts = array();
    if ( $selected_ids ) {
        $selected_posts = get_posts( array(
            'post__in'       => $selected_ids,
            'orderby'        => 'post__in',
            'posts_per_page' => count( $selected_ids ),
            'no_found_rows'  => true,
        ) );
    }

    // PHP 7.0 互換：クロージャは可（アロー関数は不可）
    $render_row = function( $post, $context ) {
        $thumb = get_the_post_thumbnail( $post->ID, array( 48, 48 ) );
        if ( ! $thumb ) { $thumb = '<span class="jc-tn-noimg"></span>'; }
        $btn = ( $context === 'cand' )
            ? '<button type="button" class="button jc-tn-add">追加</button>'
            : '<button type="button" class="button jc-tn-remove">削除</button>';
        printf(
            '<li class="jc-tn-item" data-id="%d"><span class="jc-tn-thumb">%s</span><span class="jc-tn-meta"><span class="jc-tn-date">%s</span><span class="jc-tn-title">%s</span></span>%s</li>',
            (int) $post->ID,
            $thumb,
            esc_html( get_post_time( 'Y/m/d', false, $post ) ),
            esc_html( get_the_title( $post ) ),
            $btn
        );
    };
    ?>
    <div class="wrap jc-tn-wrap">
        <h1>トップお知らせ（横スクロール帯）</h1>
        <p>トップの「お知らせ」帯に出す記事を選び、ドラッグで順番を固定できます。空のままだと最新のお知らせが自動表示されます（目標 <?php echo (int) JC_TOP_NEWS_TARGET; ?> 件まで自動補完）。</p>

        <form method="post">
            <?php wp_nonce_field( 'jc_top_news_save', 'jc_top_news_nonce' ); ?>
            <input type="hidden" name="jc_top_news_ids" id="jc_top_news_ids"
                   value="<?php echo esc_attr( implode( ',', $selected_ids ) ); ?>">

            <div class="jc-tn-cols">
                <div class="jc-tn-col">
                    <h2>候補（最新のお知らせ）</h2>
                    <input type="text" class="jc-tn-filter regular-text" placeholder="タイトルで絞り込み">
                    <ul class="jc-tn-list jc-tn-candidates">
                        <?php foreach ( $candidates as $post ) { $render_row( $post, 'cand' ); } ?>
                    </ul>
                </div>
                <div class="jc-tn-col">
                    <h2>表示中（ドラッグで並び替え）</h2>
                    <ul class="jc-tn-list jc-tn-selected">
                        <?php foreach ( $selected_posts as $post ) { $render_row( $post, 'sel' ); } ?>
                    </ul>
                </div>
            </div>

            <p><button type="submit" name="jc_top_news_submit" class="button button-primary">保存する</button></p>
        </form>
    </div>
    <?php
}
