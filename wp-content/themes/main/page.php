<?php get_header(); ?>

<main role="main" class="contents">
	<article>
		<div class="mv">
			<div class="mv__inner">
				<?php if(have_posts()):while(have_posts()):the_post() ?>
					    <?php $parent_id = $post->post_parent; ?>
					    <?php if (!$parent_id) : // 親ページの処理 ?>
					        <h1 class="mv__ttl"><?php the_title(); ?></h1>
					    <?php else : // 子ページの処理 ?>
					        <?php
					            $parent = get_page($parent_id);
					            $parent_title = $parent->post_title;
					        ?>
					        <h1 class="mv__ttl"><?php echo $parent->post_title ?></h1>
					    <?php endif; ?>
					<?php endwhile;endif; ?>
			</div>
		</div>
		<?php if(have_posts()): while(have_posts()): the_post(); ?>

			<?php remove_filter('the_content', 'wpautop'); ?>
			<?php the_content(); ?>

		<?php endwhile; endif; ?>
	</article>
</main>

<?php get_footer(); ?>