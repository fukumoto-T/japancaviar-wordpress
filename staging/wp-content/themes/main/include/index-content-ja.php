<main role="main" class="contents contents--test">
	<article>

		<div class="mv">
			<div class="mv__inner">
				<div class="mv_slide">
					<div class="mv_slide__item_test"></div>
					<div class="mv_slide__item_02"></div>
					<div class="mv_slide__item_03"></div>
					<div class="mv_slide__item_04">
						<a href="https://biz.japancaviar.jp/" target="_blank">
							<div class="mv_slide__txt mv_slide__txt--below">
								<p class="mv_slide__txt_m">ジャパンキャビアが運営する<br>キャビア・厳選食材の<br>事業者様向け仕入れ専門サイト</p>
								<p class="mv_slide__btn">詳しくはこちら</p>
							</div>
						</a>
					</div>
					<?php /* 2021.10.08 CommentOut Yoshida
					<div class="mv_slide__item_01"></div>
					*/ ?>
				</div>
			</div>
		</div>

		<section class="content news">
			<div class="content__inner content__inner--m">
				<div class="news_area">
					<div class="news_area__ttl">
						<h2 class="ttl ttl_primary"><span>お知らせ</span></h2>
					</div>
					<?php get_template_part('post_by_category'); ?>

					<script src="https://cdnjs.cloudflare.com/ajax/libs/bxslider/4.2.15/jquery.bxslider.min.js"></script>

					<script>
						$(document).ready(function() {
							$('.post_by_category_slider').bxSlider({
								controls: false,
								pager: true,
								pagerCustom: '.pager',
								auto: false,
								adaptiveHeight: true,
								touchEnabled: false
							});
						});
					</script>

					<?php
					$pbc_id = '1,5,6'; // カテゴリーIDを,（カンマ）区切りで入れる
					$pbc_num = 1; // カテゴリーごとに表示する最大記事数
					if (!$pbc_id == "") {
						$taxonomy_name = 'category'; // タクソノミーのスラッグ名（「投稿」ならcategory）
						$post_type = 'post'; // カスタム投稿のスラッグ名（「投稿」ならpost）
						$args = array(
							'orderby' => 'name',
							'hierarchical' => false,
							'include' => $pbc_id,
						);
						$taxonomys = get_terms($taxonomy_name, $args);
						if (!is_wp_error($taxonomys) && count($taxonomys)) :
					?>
							<section class="post_by_category">
								<div class="pager">
									<?php $i = 0;
									foreach ($taxonomys as $taxonomy) {
										echo '<a href="" data-slide-index="' . $i . '">' . esc_html($taxonomy->name) . '</a>';
										$i++;
									} ?>
								</div>
								<div class="post_by_category_slider">
									<?php foreach ($taxonomys as $taxonomy) :
										$url = get_term_link($taxonomy->slug, $taxonomy_name);
										$tax_posts = get_posts(array(
											'post_type' => $post_type,
											'posts_per_page' => $pbc_num,
											'tax_query' => array(
												array(
													'taxonomy' => $taxonomy_name,
													'terms' => array($taxonomy->slug),
													'field' => 'slug',
													'include_children' => true,
													'operator' => 'IN'
												)
											)
										));
										if ($tax_posts) :
									?>
											<div class="slide">
												<?php $v = 0;
												foreach ($tax_posts as $tax_post) :
													$v++;
												?>
													<article>
														<a href="<?php echo get_permalink($tax_post->ID); ?>">
															<?php get_template_part('slider'); ?> </a>
													</article>
												<?php endforeach; // $tax_posts as $tax_post
												wp_reset_postdata(); ?>

												<?php if ($v >= $pbc_num) : // 最大記事数が表示されたらカテゴリーページへのリンクを表示する 
												?>
													<p class="btn_more"><a href="<? $cat = get_category_by_slug('news');
																					echo get_category_link($cat->cat_ID); ?>/">MORE VIEW</a></p>
												<?php endif; ?>

											</div>
									<?php endif; // $tax_posts
									endforeach; // $taxonomys as $taxonomy
									?>
									<!-- /.post_by_category_slider -->
								</div>
							</section>
						<?php endif; // !is_wp_error($taxonomys) && count($taxonomys) 
						?>
					<?php } ?>

				</div>
			</div>
		</section>

		<section class="content news">
			<div class="content__inner content__inner--m">
				<div class="news_area">
					<div class="news_area__ttl">
						<h2 class="ttl ttl_primary"><span>お知らせ</span></h2>
					</div>
					<?php get_template_part('post_by_category'); ?>

					<script src="https://cdnjs.cloudflare.com/ajax/libs/bxslider/4.2.15/jquery.bxslider.min.js"></script>

					<script>
						$(document).ready(function() {
							$('.post_by_category_slider').bxSlider({
								controls: false,
								pager: true,
								pagerCustom: '.pager',
								auto: false,
								adaptiveHeight: true,
								touchEnabled: false
							});
						});
					</script>

					<?php
					$pbc_id = '1,5,6'; // カテゴリーIDを,（カンマ）区切りで入れる
					$pbc_num = 4; // カテゴリーごとに表示する最大記事数
					if (!$pbc_id == "") {
						$taxonomy_name = 'category'; // タクソノミーのスラッグ名（「投稿」ならcategory）
						$post_type = 'post'; // カスタム投稿のスラッグ名（「投稿」ならpost）
						$args = array(
							'orderby' => 'name',
							'hierarchical' => false,
							'include' => $pbc_id,
						);
						$taxonomys = get_terms($taxonomy_name, $args);
						if (!is_wp_error($taxonomys) && count($taxonomys)) :
					?>
							<section class="post_by_category">
								<div class="pager">
									<?php $i = 0;
									foreach ($taxonomys as $taxonomy) {
										echo '<a href="" data-slide-index="' . $i . '">' . esc_html($taxonomy->name) . '</a>';
										$i++;
									} ?>
								</div>
								<div class="post_by_category_slider">
									<?php foreach ($taxonomys as $taxonomy) :
										$url = get_term_link($taxonomy->slug, $taxonomy_name);
										$tax_posts = get_posts(array(
											'post_type' => $post_type,
											'posts_per_page' => $pbc_num,
											'tax_query' => array(
												array(
													'taxonomy' => $taxonomy_name,
													'terms' => array($taxonomy->slug),
													'field' => 'slug',
													'include_children' => true,
													'operator' => 'IN'
												)
											)
										));
										if ($tax_posts) :
									?>
											<div class="slide">
												<?php $v = 0;
												foreach ($tax_posts as $tax_post) :
													$v++;
												?>
													<article>
														<a href="<?php echo get_permalink($tax_post->ID); ?>">
															<?php $image_id = get_post_thumbnail_id($tax_post->ID);
															if ($image_id) :
																$image = wp_get_attachment_image_src($image_id, 'thumbnail');
																$post_thumbnail = $image[0];
															?>
																<figure class="thumb"><img src="<?php echo $post_thumbnail ?>" alt=""></figure><br>
																<?php
																if (mb_strlen($post->post_content, 'UTF-8') > 60) {
																	$content = str_replace('\n', '', mb_substr(strip_tags($post->post_content), 0, 60, 'UTF-8'));
																	echo $content . '...';
																} else {
																	echo str_replace('\n', '', strip_tags($post->post_content));
																}
																?>
															<?php endif; ?>
															<?php echo get_the_title($tax_post->ID); ?>
														</a>
													</article>
												<?php endforeach; // $tax_posts as $tax_post
												wp_reset_postdata(); ?>

												<?php if ($v >= $pbc_num) : // 最大記事数が表示されたらカテゴリーページへのリンクを表示する 
												?>
													<p class="btn_more"><a href="<? $cat = get_category_by_slug('news');
																					echo get_category_link($cat->cat_ID); ?>/">MORE VIEW</a></p>
												<?php endif; ?>

											</div>
									<?php endif; // $tax_posts
									endforeach; // $taxonomys as $taxonomy
									?>
									<!-- /.post_by_category_slider -->
								</div>
							</section>
						<?php endif; // !is_wp_error($taxonomys) && count($taxonomys) 
						?>
					<?php } ?>

				</div>
			</div>
		</section>

		<section class="content lineup">
			<div class="content__inner">
				<h2 class="ttl ttl_primary"><span>ラインナップ</span></h2>

				<ul class="lineup_item">

					<?php get_template_part('include/product-content'); ?>

				</ul>

				<div class="content__inner--s btn_area">
					<!-- <p class="center--xs btn_01 btn_01--download"><a href="<?php echo get_template_directory_uri(); ?>/data/productlist_v2.pdf" target="_blank"><span>全商品カタログ</span></a></p> -->
					<p class="center--xs btn_01 btn_01--arrow"><a href="<?php echo get_post_type_archive_link('product'); ?>"><span>商品一覧へ</span></a></p>
				</div>
			</div>
		</section>

		<section class="content news">
			<div class="content__inner content__inner--m">
				<div class="news_area">
					<div class="news_area__ttl">
						<h2 class="ttl ttl_primary"><span>お知らせ</span></h2>
					</div>
					<div class="news_area__content">
						<ul class="news_list">
							<?php $posts01 = new WP_Query(array('category_name' => 'news', 'posts_per_page' => 3, 'no_found_rows' => true)); ?>
							<?php if ($posts01->have_posts()) : while ($posts01->have_posts()) : $posts01->the_post(); ?>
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
													<h3 class="news_list__ttl"><?php the_title(); ?></h3>
													<p class="visibility--s news_list__txt"><?php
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
							<?php wp_reset_postdata(); ?>
						</ul>
						<p class="btn_more"><a href="<? $cat = get_category_by_slug('news');
														echo get_category_link($cat->cat_ID); ?>/">MORE VIEW</a></p>
					</div>
				</div>
			</div>
		</section>

		<section id="concept" class="content history">
			<div class="content__inner content__inner--s">
				<section>
					<div class="center--m history_concept">
						<p class="history_concept__img"><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_01.png" alt=""></p>
						<h2 class="ttl ttl_primary"><span>日本のクラフト･キャビア</span></h2>
						<div class="toggle_box toggle_box_animated">
							<div class="toggle_box__content txt_box history__txt">
								<p>1983 J.CAVIAR は、日本の感性から生まれたクラフト・キャビアのブランドです。<br>私たちは、日本で初めてクラフトキャビアという言葉を使い始めました。<br>クラフトキャビアとは、キャビアマイスターが丁寧な手作業と技術で<br class="visibility--s">手間を惜しまずこだわりを持って作った純国産熟成フレッシュキャビアと定義しました。</p>

								<p>私たちは、豊かな自然と農村が広がる九州地方・宮崎県の、<br class="visibility--s">清廉な伏流水と健康的な飼料で、我が子を慈しむようにチョウザメを育てています。</p>
								<p>その素晴らしいファームのチョウザメから丁寧に採卵された魚卵は、<br class="visibility--s">極限まで控えた少量の岩塩のみを加えた後、特別なベッドで心地よい眠りにつきます。<br>そして、魔法のようにその眠りを覚ますことなくテイスティングを行い、<br class="visibility--s">熟成した旨味が十分に引き出された理想的なタイミングで、お客様のもとへお届けしています。<br>しかも、それを保存料や添加物を一切使用せず実現しています。<br>私たちは、この厳しい条件を年間を通じて満たすために、先端技術を駆使した、<br class="visibility--s">この上なくクリーンな環境を維持できる加工場を設計し建設することから始めました。</p>
								<p>私たちの創造への情熱はそれだけではありません。<br>キャビアを「魚の卵を熟成させたもの」と捉えることで、<br class="visibility--s">日本食に受け継がれてきた伝統文化と、マッシュアップすることにもチャレンジしています。<br>例えば、京料理の基本となる昆布の繊細なミネラルを浸透させ、新たな魚卵の旨味を引き出したキャビア。<br>さらに、岩塩だけではなく、日本古来の大豆発酵調味料である醤油だけで熟成したキャビア。<br>今まで世界に存在しなかった、まったく新しいキャビアを、日本を代表する卓越した料理人と共創しています。</p>
								<p>私たちの原点に遡ると、1983年キャビアの本場ロシアから友好の証として、<br class="visibility--s">日本政府へ寄贈された200匹のベステルを、宮崎県水産試験場が導入したことに起因します。<br>私たちは、この1983年を日本のキャビア元年として捉え、感謝と誇りを持ってブランド名に冠しました。<br>2013年に初となる商品「宮崎キャビア1983」を世に送り出し、その3年後には、<br class="visibility--s">G7伊勢志摩サミットにおいて訪日されたVIPをもてなす晩餐会で採用される栄誉をいただきました。<br>今では、日本を代表するキャビア・ブランドとして、国内の３つ星レストランを初め、<br class="visibility--s">ニューヨーク、ラスベガス、香港など海外でも採用の輪が広がっています。</p>
								<p>私たち、「1983 J.CAVIAR」はキャビアを通じて、世界中の文化とハーモニーを生む存在でありたい。<br>そして、キャビアをごく限られた人だけでなく、さらに多くの人のテーブルへと届けたい。<br>そう願いながら、この美しい輝きを放つ一粒のキャビアの宇宙と真摯に向き合い続けます。<br>挑戦と創造の結晶であるこのクラフト・キャビアは、あなたの幸福な一皿のためにあるのだから。</p>
							</div>
							<div class="toggle_box__more">
								<p class="open">もっと見る</p>
							</div>
						</div>
					</div>
				</section>
				<section>
					<h2 id="history" class="ttl ttl_primary"><span>歴史</span></h2>
					<div class="center--xs txt_box history__txt history_beginning">
						<p>宮崎県にチョウザメがやってきたのは<br class="hidden--s">1983年のこと。<br>
							それから30年の歳月を経た2013年、<br class="hidden--s">日本で唯一の本格熟成キャビア、<br>
							メイド・イン・宮崎の<br>
							「宮崎キャビア1983」が誕生しました。</p>
					</div>
					<ol class="history_list">
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/1983.svg" alt="1983年"></p>
								<p class="history_list__desc">宮崎県水産試験場に水産庁経由でベステル導入</p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/1988.svg" alt="1988年"></p>
								<p class="history_list__desc">宮崎県水産試験場が宮崎で育ったチョウザメから<br class="visibility--s">初めてキャビアを製造</p>
							</div>
							<div class="history_list__box--img">
								<p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_1988.png" alt=""></p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/1991.svg" alt="1991年"></p>
								<p class="history_list__desc">宮崎県水産試験場がベステルの人工ふ化に成功<br>（国に続き2例目）</p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2004.svg" alt="2004年"></p>
								<p class="history_list__desc">シロチョウザメの完全養殖に成功<br>⺠間でのシロチョウザメ養殖がスタート</p>
							</div>
							<div class="history_list__box--img">
								<p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2004.png" alt=""></p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2011.svg" alt="2011年"></p>
								<p class="history_list__desc">シロチョウザメの孵化技術の確立<br>（年間５万尾の安定した種苗生産体制）</p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2013.svg" alt="2013年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img class="history_list__num-4" src="<?php echo get_template_directory_uri(); ?>/images/top/num/4.svg" alt="4月"></dt>
										<dd>宮崎キャビア事業協同組合設立</dd>
										<dt><img class="history_list__num-11" src="<?php echo get_template_directory_uri(); ?>/images/top/num/11.svg" alt="11月"></dt>
										<dd>MIYAZAKI CAVIAR 1983 発売開始</dd>
									</dl>
								</div>
							</div>
							<div class="history_list__box--img">
								<p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2013.png" alt=""></p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2016.svg" alt="2016年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/5.svg" alt="5月"></dt>
										<dd>Ｇ７伊勢志摩サミットで<br>「MIYAZAKI CAVIAR 1983」が採用</dd>
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/5.svg" alt="5月"></dt>
										<dd>ジャパンキャビア株式会社に組織変更</dd>
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/11.svg" alt="11月"></dt>
										<dd>本社屋兼加工生産工場建設・本店移転</dd>
									</dl>
								</div>
							</div>
							<div class="history_list__box--img">
								<p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2016.png" alt=""></p>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2017.svg" alt="2017年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/3.svg" alt="3月"></dt>
										<dd>国産キャビアとして香港に初輸出</dd>
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/4.svg" alt="4月"></dt>
										<dd>日本ギフト大賞最高賞を受賞</dd>
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/12.svg" alt="12月"></dt>
										<dd>国産キャビアとして台湾に初輸出</dd>
									</dl>
								</div>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2018.svg" alt="2018年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/1.svg" alt="1月"></dt>
										<dd>中国向け輸出水産食品施設認定</dd>
									</dl>
								</div>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2019.svg" alt="2019年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/4.svg" alt="4月"></dt>
										<dd>対米HACCP取得<br />米国への本格輸出開始</dd>
									</dl>
								</div>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2020.svg" alt="2020年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/4.svg" alt="4月"></dt>
										<dd>ジャパンキャビア独自の熟成容器が完成</dd>
									</dl>
								</div>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2021.svg" alt="2021年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/7.svg" alt="7月"></dt>
										<dd>1983 J.CAVIAR 発売開始</dd>
									</dl>
								</div>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2022.svg" alt="2022年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/4.svg" alt="4月"></dt>
										<dd>テキスト</dd>
									</dl>
								</div>
							</div>
						</li>
						<li>
							<div class="history_list__box--txt">
								<p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2023.svg" alt="2023年"></p>
								<div class="history_list__desc">
									<dl class="history_list__child">
										<dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/5.svg" alt="5月"></dt>
										<dd>テキスト</dd>
									</dl>
								</div>
							</div>
						</li>
					</ol>
				</section>
			</div>
		</section>

		<?php get_template_part('include/strength-content'); ?>

	</article>

</main>