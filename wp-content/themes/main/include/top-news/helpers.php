<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* 定数（指示なき場合の既定）
------------------------------------------ */
if ( ! defined( 'JC_TOP_NEWS_CATEGORY' ) ) define( 'JC_TOP_NEWS_CATEGORY', 'news' );
if ( ! defined( 'JC_TOP_NEWS_TARGET' ) )   define( 'JC_TOP_NEWS_TARGET', 10 );
if ( ! defined( 'JC_TOP_NEWS_IMAGE' ) )    define( 'JC_TOP_NEWS_IMAGE', 'top-news-card' );

/**
 * 表示するID配列を決める（キュレーション＋自動補完）。
 * - オプション jc_top_news の順序を最優先（固定順）。
 * - 公開済み かつ news カテゴリの投稿のみ採用。
 * - 件数が JC_TOP_NEWS_TARGET 未満なら、未収録の最新お知らせを新しい順に補完。
 * - オプションが空なら結果的に「最新 TARGET 件」になる。
 *
 * @return int[] 投稿ID配列（ja 基準）
 */
function jc_top_news_get_ids() {
    $curated = get_option( 'jc_top_news', array() );
    if ( ! is_array( $curated ) ) { $curated = array(); }
    $curated = array_values( array_filter( array_map( 'absint', $curated ) ) );

    $ids = array();
    foreach ( $curated as $id ) {
        $p = get_post( $id );
        if ( $p && $p->post_status === 'publish' && has_category( JC_TOP_NEWS_CATEGORY, $p ) ) {
            $ids[] = (int) $id;
        }
    }
    $ids = array_values( array_unique( $ids ) );

    $need = JC_TOP_NEWS_TARGET - count( $ids );
    if ( $need > 0 ) {
        $fill = get_posts( array(
            'category_name'    => JC_TOP_NEWS_CATEGORY,
            'posts_per_page'   => $need,
            'post__not_in'     => $ids ? $ids : array( 0 ),
            'orderby'          => 'date',
            'order'            => 'DESC',
            'no_found_rows'    => true,
            'fields'           => 'ids',
            'suppress_filters' => false,
        ) );
        $ids = array_merge( $ids, array_map( 'intval', $fill ) );
    }
    return $ids;
}

/**
 * 現在ロケールへの解決（Bogo）。
 * - ja（既定）はそのまま。
 * - en/tw は各IDの翻訳に差し替え。翻訳が無ければ元（ja）記事をフォールバック表示。
 * - bogo_get_post_translations() が無い環境では素通り。
 *
 * @param int[] $ids
 * @return int[]
 */
function jc_top_news_resolve_for_locale( $ids ) {
    $locale = get_locale();
    if ( $locale === 'ja' || ! function_exists( 'bogo_get_post_translations' ) ) {
        return $ids;
    }
    $resolved = array();
    foreach ( $ids as $id ) {
        $translations = bogo_get_post_translations( $id ); // locale をキーにした配列
        if ( is_array( $translations ) && isset( $translations[ $locale ] ) && ! empty( $translations[ $locale ]->ID ) ) {
            $resolved[] = (int) $translations[ $locale ]->ID;
        } else {
            $resolved[] = (int) $id; // フォールバック：元記事（帯を空にしない）
        }
    }
    return $resolved;
}

/**
 * 描画関数（partial から呼ぶ唯一の入口）。
 * アイテムが0件なら何も出力しない。
 */
function jc_top_news_render() {
    $ja_ids = jc_top_news_get_ids();
    if ( empty( $ja_ids ) ) { return; }

    $resolved_ids = jc_top_news_resolve_for_locale( $ja_ids ); // 同じ並び順で 1:1

    // resolved_id => ja_id の対応表（TOP専用サムネは ja_id で引く）
    $ja_by_resolved = array();
    for ( $i = 0; $i < count( $ja_ids ); $i++ ) {
        if ( isset( $resolved_ids[ $i ] ) ) {
            $ja_by_resolved[ (int) $resolved_ids[ $i ] ] = (int) $ja_ids[ $i ];
        }
    }

    // TOP専用サムネのマップ（ja_id => 添付ID）。既存 jc_top_news とは別オプション
    $thumbs = get_option( 'jc_top_news_thumbs', array() );
    if ( ! is_array( $thumbs ) ) { $thumbs = array(); }

    $q = new WP_Query( array(
        'post_type'           => 'post',
        'post__in'            => $resolved_ids,
        'orderby'             => 'post__in', // 並び順を厳守
        'posts_per_page'      => count( $resolved_ids ),
        'no_found_rows'       => true,
        'ignore_sticky_posts' => true,
    ) );
    if ( ! $q->have_posts() ) { wp_reset_postdata(); return; }

    $noimg = get_template_directory_uri() . '/images/common/img_noimage.svg';
    ?>
    <section class="content top_news" aria-label="お知らせ">
        <div class="content__inner content__inner--m">
            <div class="top_news__head">
                <h2 class="ttl ttl_primary"><span>お知らせ</span></h2>
            </div>

            <div class="top_news__viewport">
                <ul class="top_news__track">
                    <?php while ( $q->have_posts() ) : $q->the_post();
                        $rid      = get_the_ID();
                        $ja_id    = isset( $ja_by_resolved[ $rid ] ) ? $ja_by_resolved[ $rid ] : $rid;
                        $thumb_id = ( ! empty( $thumbs[ $ja_id ] ) ) ? (int) $thumbs[ $ja_id ] : 0;
                    ?>
                    <li class="top_news__card">
                        <a href="<?php the_permalink(); ?>">
                            <figure class="top_news__thumb">
                                <?php
                                if ( $thumb_id ) { // ① TOP専用サムネ
                                    echo wp_get_attachment_image( $thumb_id, JC_TOP_NEWS_IMAGE, false, array( 'alt' => '', 'loading' => 'lazy' ) );
                                } elseif ( has_post_thumbnail() ) { // ② 投稿アイキャッチ
                                    the_post_thumbnail( JC_TOP_NEWS_IMAGE, array( 'alt' => '', 'loading' => 'lazy' ) );
                                } else { // ③ noimage ?>
                                    <img src="<?php echo esc_url( $noimg ); ?>" alt="No image" loading="lazy" />
                                <?php } ?>
                            </figure>
                            <time class="en top_news__date"><?php echo esc_html( get_post_time( 'Y/m/d' ) ); ?></time>
                            <h3 class="top_news__ttl"><?php the_title(); ?></h3>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <div class="top_news__controls">
                <div class="top_news__nav">
                    <button type="button" class="top_news__arrow top_news__arrow--prev" aria-label="前へ"></button>
                    <button type="button" class="top_news__arrow top_news__arrow--next" aria-label="次へ"></button>
                </div>
                <div class="top_news__bar" aria-hidden="true">
                    <span class="top_news__bar_thumb"></span>
                </div>
            </div>

            <p class="btn_more top_news__more">
                <a href="<?php $cat = get_category_by_slug( JC_TOP_NEWS_CATEGORY ); echo $cat ? esc_url( get_category_link( $cat->cat_ID ) ) : '#'; ?>">MORE VIEW</a>
            </p>
        </div>
    </section>
    <?php
    wp_reset_postdata();
}
