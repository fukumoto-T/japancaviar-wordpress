<?php
$locale = get_locale();

if ('zh_TW' == $locale ) {
    $args = array(
    'posts_per_page' => 9,
    'suppress_filters' => false, //フィルタ実行
    'post_type' => 'product',
    'lang' => 'zh_TW' // 中文のみ出力
    );
} elseif('en_US' == $locale) {
    $args = array(
    'posts_per_page' => 9,
    'suppress_filters' => false, //フィルタ実行
    'post_type' => 'product',
    'lang' => 'en_US' // 英語のみ出力
    );
} else {
    $args = array(
    'posts_per_page' => 9,
    'suppress_filters' => false, //フィルタ実行
    'post_type' => 'product',
    'lang' => 'ja' //日本語のみ出力
    );
}

$productPosts = get_posts( $args );
foreach ( $productPosts as $post ) :
setup_postdata( $post ); ?>

    <?php the_field('product-details-archive'); ?>

<?php endforeach; wp_reset_postdata(); ?>