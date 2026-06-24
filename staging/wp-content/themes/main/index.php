<?php get_header(); ?>

<?php if ($locale == 'zh_TW') : ?>
	<?php get_template_part('include/index-content-tw'); ?>
<?php elseif ($locale == 'en_US') : ?>
	<?php get_template_part('include/index-content-en'); ?>
<?php else : ?>
	<?php get_template_part('include/index-content-ja'); ?>
<?php endif; ?>

<?php get_footer(); ?>

<?php wp_footer(); ?>
<!-- swiper設定用js -->
<script>
	let mySwiper = new Swiper('.post-slider', {
		// デフォルトの設定
		slidesPerView: 1,
		spaceBetween: 0,
		loop: true,
		breakpoints: {
			640: {
				slidesPerView: 2,
				spaceBetween: 5,
				loop: true
			},
			980: {
				slidesPerView: 3,
				spaceBetween: 10,
				loop: true
			}
		},
		navigation: {
			nextEl: '.swiper-button-next',
			prevEl: '.swiper-button-prev',
		},
	})
</script>
</body>

</html>