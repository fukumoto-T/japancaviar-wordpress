<?php
$locale = get_locale();
// Bogo（翻訳）で言語によって条件分岐させるためのコード
?>

<?php if ($locale == 'zh_TW') : ?>
	<?php get_template_part('include/footer-content-tw'); ?>
<?php elseif ($locale == 'en_US') : ?>
	<?php get_template_part('include/footer-content-en'); ?>
<?php else : ?>
	<?php get_template_part('include/footer-content-ja'); ?>
<?php endif; ?>

<?php wp_footer(); ?>

<?php if (is_page('inquiry')) : ?>
	<script>
		jQuery(function() {
			jQuery("form").validationEngine();
		});
	</script>
<?php endif; ?>

</body>

</html>