<?php get_header(); ?>

<?php if ($locale == 'zh_TW') : ?>
	<?php get_template_part('include/index-content-tw'); ?>
<?php elseif ($locale == 'en_US') : ?>
	<?php get_template_part('include/index-content-en'); ?>
<?php else : ?>
	<?php get_template_part('include/index-content-ja'); ?>
<?php endif; ?>

<?php get_footer(); ?>