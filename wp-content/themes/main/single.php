<?php get_header(); ?>

<main role="main" class="contents single_content">
	<article>
		<div class="mv">
			<div class="mv__inner">
				<p class="ttl mv__ttl"><span>お知らせ</span></p>
			</div>
		</div>
		<section class="content">
			<div class="content__inner content__inner--s">
				<?php if(have_posts()): while(have_posts()): the_post(); ?>

					<div class="post_meta">
						<time class="en news__date"><?php echo get_post_time('Y/m/d'); ?></time>
						<h1 class="ttl news__ttl"><?php the_title(); ?></h1>
						<ul class="en prev_next">
							<?php if (get_previous_post()):?><li class="prev_next--prev"><?php previous_post_link('%link', 'PREV'); ?></li><?php endif; ?>
							<?php if (get_next_post()):?><li class="prev_next--next"><?php next_post_link('%link', 'NEXT'); ?></li><?php endif; ?>
						</ul>
					</div>

					<div class="post_content">
						<?php the_content(); ?>
					</div>

					<div class="post_footer">
						<div class="prev_next">
							<ul class="prev_next__item">
							  	<li class="prev_box"><?php
									$previous_post = get_previous_post();

									if (!empty( $previous_post )):
										$prev_thum = get_the_post_thumbnail($previous_post->ID, array(60,60) );
									?>
							  			<a href="<?php echo get_permalink( $previous_post->ID ); ?>" data-mh="prev_next-1">
									  		<div class="prev_next__thum">
									  			<?php if($prev_thum){ echo $prev_thum; } else {
													echo '<img src="' . get_template_directory_uri() . '/images/common/img_noimage.svg' . '"alt="No image" />';
													} ?>
											</div>
											<div class="prev_next__txt"><?php
												 if(is_mobile()): ?>前の記事<?php else: ?><?php echo $previous_post->post_title; ?><?php endif; ?></div>
										</a>
								<?php endif; ?></li>

								<li class="home_box"><a href="<?php echo home_url(); ?>/news/" data-mh="prev_next-1"><i class="ico-home"></i><span>ホーム</span></a></li>

							  	<li class="next_box"><?php
									$next_post = get_next_post();
									if (!empty( $next_post )):
										$next_thum = get_the_post_thumbnail($next_post->ID, array(60,60) );
									?>
							  			<a href="<?php echo get_permalink( $next_post->ID ); ?>" data-mh="prev_next-1">
											<div class="prev_next__txt"><?php
											 if(is_mobile()): ?>次の記事<?php else: ?><?php echo $next_post->post_title; ?><?php endif; ?></div>
									  		<div class="prev_next__thum">
									  			<?php if($next_thum){ echo $next_thum; } else {
													echo '<img src="' . get_template_directory_uri() . '/images/common/img_noimage.svg' . '"alt="No image" />';
													} ?>
											</div>
										</a>
								<?php endif; ?></li>
							</ul>

						</div>
					</div>

				<?php endwhile; endif; ?>
			</div>
		</section>
	</article>
</main>

<?php get_footer(); ?>