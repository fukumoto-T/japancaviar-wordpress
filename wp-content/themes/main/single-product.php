<?php get_header(); ?>

<main role="main" class="contents single_content">
	<article>
		<div class="mv">
			<div class="mv__inner">
				<h1 class="txt_bold ttl product__ttl"><span><?php the_title(); ?></span></h1>
			</div>
		</div>
		<section class="content">
			<div class="mb_s">

				<?php the_field('product-details-post'); ?>

			</div>
			<div class="content__inner content__inner--s">
				<a href="https://biz.japancaviar.jp/" target="_blank">
					<img src="<?php echo get_template_directory_uri(); ?>/images/product/bcart_link.png" alt="会員制仕入れ専門サイト" class="visibility--s">
					<img src="<?php echo get_template_directory_uri(); ?>/images/product/bcart_link_sp.png" alt="会員制仕入れ専門サイト" class="hidden--s">
				</a>
			</div>
		</section>


		<section class="content other_product">
			<div class="content__inner">
				<h4 class="txt_bold other_product__ttl">OTHER PRODUCT</h4>
				<ul class="lineup_item">

					<?php get_template_part( 'include/product-content'); ?>

				</ul>

				<div class="content__inner--s btn_area">
					<p class="center--xs btn_01 btn_01--download"><a href="<?php echo get_template_directory_uri(); ?>/data/productlist_v2.pdf" target="_blank"><span>全商品カタログ</span></a></p>
					<p class="center--xs btn_01 btn_01--arrow"><a href="<?php echo get_post_type_archive_link('product'); ?>"><span>商品一覧へ</span></a></p>
				</div>
			</div>
		</section>
	</article>
</main>

<?php get_footer(); ?>
