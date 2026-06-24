<?php get_header(); ?>

<main role="main" class="contents single_content">
	<article>
		<div class="mv">
			<div class="mv__inner">
				<h1 class="ttl mv__ttl"><?php if ($locale == 'zh_TW') : ?>新聞<?php elseif ($locale == 'en_US') : ?>News<?php elseif (is_category('10th_anniversary')) : ?>10周年の特別なお知らせ<?php else : ?>お知らせ<?php endif; ?></h1>
			</div>
		</div>
		<section class="content">
			<div class="content__inner">

				<?php if ($locale == 'zh_TW') : ?>
					<p class="center--xs mb_m">對不起。 沒有您要找的文章</p>
					<p class="center--xs btn_01 btn_01--arrow"><a href="<?php echo home_url(); ?>"><span>HOME</span></a></p>
				<?php elseif ($locale == 'en_US') : ?>
					<p class="center--xs mb_m">I'm sorry. No article you are looking for.</p>
					<p class="center--xs btn_01 btn_01--arrow"><a href="<?php echo home_url(); ?>"><span>HOME</span></a></p>
				<?php endif; ?>

				<ul class="news_list">

					<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
							<li>
								<a href="<?php the_permalink(); ?>">
									<div class="news_list__inner">
										<div class="news_list__box_thum"><span><?php
																				if (has_post_thumbnail()) {
																					the_post_thumbnail('news-thumbnails');
																				} else {
																					echo '<img src="' . get_template_directory_uri() . '/images/common/img_noimage.svg' . '"alt="No image" />';
																				}; ?>
											</span></div>
										<div class="news_list__box_txt">
											<time class="en news_list__date"><?php echo get_post_time('Y/m/d'); ?></time>
											<h3 class="news_list__ttl" data-mh="news-list-1"><?php the_title(); ?></h3>
											<p class="visibility--s news_list__txt" data-mh="news-list-2"><?php
																											if (mb_strlen($post->post_content, 'UTF-8') > 60) {
																												$content = str_replace('\n', '', mb_substr(strip_tags($post->post_content), 0, 60, 'UTF-8'));
																												echo $content . '...';
																											} else {
																												echo str_replace('\n', '', strip_tags($post->post_content));
																											}
																											?></p>
										</div>
									</div>
								</a>
							</li>
					<?php endwhile;
					endif; ?>

				</ul>
				<div class="en"><?php if (function_exists('wp_pagenavi')) {
									wp_pagenavi();
								} ?></div>
			</div>
		</section>
	</article>
</main>

<?php get_footer(); ?>