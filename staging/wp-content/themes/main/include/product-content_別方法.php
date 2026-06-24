<?php
$locale = get_locale();

$args = array(
    'posts_per_page' => 9,
    'suppress_filters' => false,
    'post_type' => 'product',
    'lang' => $locale
);
$posts = get_posts( $args );

?>

<?php /* 中文 */ ?>
<?php if($locale == "zh_TW"):

    foreach ( $posts as $post ): // ループの開始
        setup_postdata( $post ); // 記事データの取得?>

        <?php the_field('product-details-archive'); ?>

    <?php endforeach; wp_reset_postdata(); ?>


<?php /* 英語 */ ?>
<?php elseif($locale == "en_US"):

    foreach ( $posts as $post ): // ループの開始
        setup_postdata( $post ); // 記事データの取得 ?>

        <?php the_field('product-details-archive'); ?>

    <?php endforeach; wp_reset_postdata(); ?>


<?php else:

    foreach ( $posts as $post ): // ループの開始
        setup_postdata( $post ); // 記事データの取得 ?>

        <?php the_field('product-details-archive'); ?>

    <?php endforeach; wp_reset_postdata(); ?>

<?php endif; ?>

