<?php get_header(); ?>

<main role="main" class="contents archive_content">
	<article>
		<div class="mv">
			<div class="mv__inner">
				<h1 class="ttl mv__ttl"><?php if($locale == 'zh_TW'): ?>排隊<?php elseif($locale == 'en_US'): ?>Lineup<?php else: ?>ラインナップ<?php endif; ?></h1>
			</div>
		</div>

		<section class="content">
			<div class="content__inner">
				<?php /*<ul class="filter lineup_category">
					<li role="button" data-filter="all" class="active">すべて</li>
					<li role="button" data-filter="caviar">キャビア</li>
					<li role="button" data-filter="combination">セット商品</li>
					<li role="button" data-filter="relation">関連商品</li>
				</ul> */ ?>

				<?php
					// カスタム分類名
					$taxonomy = 'product-cat';

					// パラメータ
					$args = array(
					    // 子タームの投稿数を親タームに含める
					    'pad_counts' => true,

					    // 投稿記事がないタームも取得
					    'hide_empty' => false,

						//トップレベルのタームのみ
						'parent' => 0,

						//子タームを含めない
						'hierarchical' => 0

					);

					// カスタム分類のタームのリストを取得
					$terms = get_terms( $taxonomy , $args);

					if ( count( $terms ) != 0 ) {
					    echo '<ul class="filter lineup_category">';
					    echo '<li role="button" data-filter="all" class="active">すべて - All Products</li>';

					    // タームのリスト $terms を $term に格納してループ
					    foreach ( $terms as $term ) {

					        // タームのURLを取得
					        $term = sanitize_term( $term, $taxonomy );
					        $term_link = get_term_link( $term, $taxonomy );
					        if ( is_wp_error( $term_link ) ) {
					            continue;
					        }

					        // 子タームの場合はCSSクラス付与
					        if( $term->parent != 0 ) {
					            echo '<li role="button" data-filter="' . $term->slug . '">' . $term->name;
					        } else {
					            echo '<li role="button" data-filter="' . $term->slug . '">' . $term->name;
					        }
					        echo '</li>';
					    }

					echo '</ul>';
					}
				?>

				<ul class="lineup_item">
					<?php if(have_posts()): while(have_posts()): the_post(); ?>

					<?php the_field('product-details-archive'); ?>

					<?php endwhile; endif; ?>
				</ul>
			</div>

			<div class="other_product mb_s">
				<div class="content__inner--s btn_area">
					<p class="center--xs btn_01 btn_01--download"><a href="<?php echo get_template_directory_uri(); ?>/data/productlist_v2.pdf" target="_blank"><span>全商品カタログ</span></a></p>
					<p class="center--xs btn_01 btn_01--arrow"><a href="<?php echo get_post_type_archive_link('product'); ?>"><span>商品一覧へ</span></a></p>
				</div>
			</div>
			<div class="content__inner content__inner--s">
				<a href="https://biz.japancaviar.jp/" target="_blank">
					<img src="<?php echo get_template_directory_uri(); ?>/images/product/bcart_link.png" alt="会員制仕入れ専門サイト" class="visibility--s">
					<img src="<?php echo get_template_directory_uri(); ?>/images/product/bcart_link_sp.png" alt="会員制仕入れ専門サイト" class="hidden--s">
				</a>
			</div>
		</section>

	</article>
</main>

<?php get_footer(); ?>
