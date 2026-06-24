<main role="main" class="contents contents--test">
    <article>

        <div class="mv">
            <div class="mv__inner">
                <div class="mv_slide">


                    <!--
                    <div class="mv_slide__item_00">
                        <a href="https://store.japancaviar.jp/collections/mothersday2026?utm_source=top_banner&utm_medium=banner&utm_campaign=mothersday2026" target="_blank">
                            <div class="mv_slide__txt mv_slide__txt--below">
                                <p class="mv_slide__txt_m" style="color: #333333;">ありがとうを、<br>特別な体験に</p>
                                <p class="mv_slide__btn_dark" style="color: #333333;">母の日特集はこちら</p>
                            </div>
                        </a>
                    </div>
                    -->



                    <!--
                    <div class="mv_slide__item_00_1">
                        <a href="https://store.japancaviar.jp/collections/miyazaki" target="_blank">
                            <div class="mv_slide__txt mv_slide__txt--below"></div>
                        </a>
                    </div>
                    -->
                    <div class="mv_slide__item_01">
                        <a href="https://store.japancaviar.jp/blogs/recipe/" target="_blank">
                            <div class="mv_slide__txt mv_slide__txt--below">
                                <p class="mv_slide__txt_m" style="color: #333333;">キャビアのおいしい食べ方と<br>レシピを公開</p>
                                <p class="mv_slide__btn_dark" style="color: #333333;">詳しくはこちら</p>
                            </div>
                        </a>
                    </div>

                    <!--
                    <div class="mv_slide__item_03"></div>
                    <div class="mv_slide__item_04"></div>
                    -->
                    <div class="mv_slide__item_05">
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

        <?php if ( function_exists( 'jc_top_news_render' ) ) { jc_top_news_render(); } ?>

        <?php if (in_category('10th_anniversary')) : ?>
        <section class="infomartion">
            <div class="content__inner content__inner--m">
                <?php
					$anniversary = [
						'category_name' => '10th_anniversary',
						'numberposts' => 10
					];
					?>
                <div class="anniversary">
                    <ul class="anniversary__post js-anniversary">
                        <?php $anniversary_post = get_posts($anniversary);
							foreach ($anniversary_post as $post) : setup_postdata($post); ?>
                        <li>
                            <a href="<?php the_permalink(); ?>">
                                <div class="anniversary__post--img">
                                    <img src="<?php the_post_thumbnail_url(); ?>" alt="">
                                </div>
                                <p class="anniversary__post--title"><?php echo mb_substr($post->post_title, 0, 36); ?></p>
                                <p class="visibility--s news_list__txt" style="margin-top: 10px;"><?php
																											if (mb_strlen($post->post_content, 'UTF-8') > 36) {
																												$content = str_replace('\n', '', mb_substr(strip_tags($post->post_content), 0, 36, 'UTF-8'));
																												echo $content . '...';
																											} else {
																												echo str_replace('\n', '', strip_tags($post->post_content));
																											}
																											?></p>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="anniversary__post--more btn_more">
                        <a href="<? $cat = get_category_by_slug('10th_anniversary');
										echo get_category_link($cat->cat_ID); ?>/">MORE VIEW</a>
                    </p>
                </div>
            </div>
        </section>
        <?php endif; ?>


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
                                <p>「宮崎キャビア1983」、「1983 J.CAVIAR」は、日本の感性から生まれたクラフトキャビアブランドです。<br class="visibility--s">私たちは、日本で初めて「クラフトキャビア」という言葉を使い、<br class="visibility--s">少量の岩塩のみで長期熟成させる純国産キャビアを手作業で丁寧に仕上げています。</p>
                                <p>しかし、この独自のキャビアを実現するためには、他にはない環境が必要でした。<br class="visibility--s">私たちは、自然な味わいを最大限に引き出すために保存料や添加物を一切使わず、<br class="visibility--s">少量の岩塩だけでキャビアを長期熟成させるという挑戦に挑みました。<br class="visibility--s">この野心的なプロジェクトの出発点は、まず「雑菌に影響されない最もクリーンな環境」を作ることでした。<br class="visibility--s">私たちは、極限まで衛生を保ちながら、繊細で痛みやすい魚卵を熟成させるための専用加工場を、<br class="visibility--s">ゼロから設計し建設することから始めました。</p>
                                <p>その加工場は、単なる生産施設ではありません。<br class="visibility--s">厳密に管理された空間で、チョウザメの卵がゆっくりと時間をかけて熟成される場所であり、<br class="visibility--s">キャビアにとって理想的な「眠りのベッド」です。<br class="visibility--s">私たちは、まるで魔法をかけるかのように、魚卵が完璧な状態に達するその瞬間まで見守り続け、<br class="visibility--s">熟成した旨味が十分に引き出された理想のタイミングで、お客様のもとへお届けしています。<br class="visibility--s">しかも、これを保存料や添加物を一切加えずに実現しているのです。</p>
                                <p>こうして生まれた「宮崎キャビア1983」、「1983 J.CAVIAR」は、G7サミットでの連続採用に加え、<br class="visibility--s">大手航空会社のファーストクラスや、5つ星・3つ星ホテル、<br class="visibility--s">そしてニューヨークをはじめとする世界の名だたる都市でも<br class="visibility--s">提供される国際的なブランドに成長しました。</p>
                                <p>さらに、私たちはキャビアを「熟成された魚卵」と捉え、<br class="visibility--s">日本の伝統的な食材である昆布や醤油との融合にも挑戦しています。<br class="visibility--s">こうして生まれたのが和風キャビアです。<br class="visibility--s">特に和の旨味を活かしたキャビアは、多くの料理人との共創によって開発され、<br class="visibility--s">今では最も人気のある商品となっています。<br class="visibility--s">この新しいキャビアは、昆布の繊細なミネラルや日本古来の発酵調味料である醤油とともに、<br class="visibility--s">これまでにない味わいを世界中の美食家に提供しています。</p>
                                <p>私たちは、この美しい輝きを放つキャビアを、<br class="visibility--s">限られた人々だけでなく、より多くの人の食卓へ届けたいと願っています。<br class="visibility--s">「宮崎キャビア1983」、「1983 J.CAVIAR」は、挑戦と創造の結晶として、<br class="visibility--s">あなたの特別なひとときを豊かに彩ります。<br class="visibility--s">かけがえのない瞬間を大切にしたい、そんな思いにふけながら。</p>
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
                                        <dd>宮崎キャビア 1983 発売開始</dd>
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
                                        <dd>Ｇ７伊勢志摩サミットで<br>「宮崎キャビア 1983」が採用される</dd>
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
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2023.svg" alt="2023年"></p>
                                <div class="history_list__desc">
                                    <dl class="history_list__child">
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/5.svg" alt="5月"></dt>
                                        <dd>G7広島サミットで「宮崎キャビア1983」が採用される</dd>
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/5.svg" alt="5月"></dt>
                                        <dd>EU HACCP取得（厚生労働省 KY23001）</dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="history_list__box--img">
                                <p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2023.png" alt=""></p>
                            </div>
                        </li>
                        <!--20241003-->
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/2024.svg" alt="2024年"></p>
                                <div class="history_list__desc">
                                    <dl class="history_list__child">
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num/9.svg" alt="9月"></dt>
                                        <dd>9月15日が「日本のキャビアの日」に制定される</dd>
                                    </dl>
                                </div>
                            </div>
                        </li>
                        <!--//20241003-->
                    </ol>
                </section>
            </div>
        </section>

        <?php get_template_part('include/strength-content'); ?>

    </article>

</main>
