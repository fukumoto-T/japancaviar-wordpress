<?php get_header(); ?>

<style>
	.notfound .mv__inner {
		max-width: none;
	}
	.notfound .notfound__txt {
		margin-bottom: 80px;
	}
	.notfound .notfound__txt p {
		text-align: center;
		line-height: 2.2;
	}
</style>


<main role="main" class="contents notfound">
	<article>
		<div class="mv">
			<div class="mv__inner">
				<h1 class="mv__ttl">ページが見つかりません。</h1>
			</div>
		</div>

		<section class="content">
			<div class="content__inner content__inner--s">
				<div class="notfound__txt">
					<p>お探しのページは一時的にアクセスできない状態にあるか、移動もしくは削除された可能性があります。<br>お手数ですが、トップページへ戻りお探しください。
					</p>
				</div>

				<p class="center--s btn_01 btn_01--arrow"><a href="<?php echo esc_url( get_home_url() ); ?>"><span>トップページへ戻る</span></a></p>
			</div>
		</section>

	</article>

</main>

<?php get_footer(); ?>
