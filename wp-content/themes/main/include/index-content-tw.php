<main role="main" class="contents contents--test">
    <article>

        <div class="mv">
            <div class="mv__inner">
                <div class="mv_slide">
                    <div class="mv_slide__item_01">
                        <div class="mv_slide__txt mv_slide__txt--below">
                            <p class="mv_slide__txt_s">
                                JAPAN CAVIAR, Inc. 開發了一種獨特的魚子醬生產方法。我們將傳統的歐洲深度睡眠方法與日本料理或和食中使用的保鮮方法結合。這種原創技術的融合使我們能夠強調魚子醬的味道和成熟度，使我們培育的魚子醬更加濃鬱和柔滑。這些因素使得我們的魚子醬在日本非常受歡迎，自2017年開始出口以來，MIYAZAKI CAVIAR 1983一直令世界各地的廚師和美食家著迷。我們竭盡全力確保無論您身在何處，都能享受到這種日本的味道！
                            </p>
                        </div>
                    </div>
                    <div class="mv_slide__item_02">
                        <a href="https://biz.japancaviar.jp/" target="_blank">
                            <div class="mv_slide__txt mv_slide__txt--below">
                                <p class="mv_slide__txt_m">ジャパンキャビアが運営する<br>キャビア・厳選食材の<br>事業者様向け仕入れ専門サイト</p>
                                <p class="mv_slide__btn">詳しくはこちら</p>
                            </div>
                        </a>
                    </div>
                    <!-- <div class="mv_slide__item_03">
						<a href="https://biz.japancaviar.jp/list.php?c_id=18" target="_blank">
							<div class="mv_slide__txt mv_slide__txt--above">
								<p class="mv_slide__txt_m">キャビアがまるごと入った<br>熟成キャビア醤油</p>
								<p class="mv_slide__btn">詳しくはこちら</p>
							</div>
						</a>
					</div>
					<div class="mv_slide__item_04">
						<a href="https://biz.japancaviar.jp/list.php?c_id=20" target="_blank">
							<div class="mv_slide__txt mv_slide__txt--above">
								<p class="mv_slide__txt_l">Caviar Salt</p>
								<p class="mv_slide__txt_s">宮崎キャビア1983とシチリア産岩塩を<br>ブレンドしました。</p>
								<p class="mv_slide__btn">詳しくはこちら</p>
							</div>
						</a>
					</div> -->
                </div>
            </div>
        </div>

        <?php if ( function_exists( 'jc_top_news_render' ) ) { jc_top_news_render(); } ?>

        <section class="content lineup">
            <div class="content__inner">
                <h2 class="ttl ttl_primary"><span>排隊</span></h2>

                <ul class="lineup_item">

                    <?php get_template_part( 'include/product-content'); ?>

                </ul>

                <div class="content__inner--s btn_area">
                    <p class="center--xs btn_01 btn_01--download"><a href="<?php echo get_template_directory_uri(); ?>/data/productlist_v2.pdf" target="_blank"><span>全商品カタログ</span></a></p>
                    <p class="center--xs btn_01 btn_01--arrow"><a href="<?php echo get_post_type_archive_link('product'); ?>"><span>商品一覧へ</span></a></p>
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
                                <p>1983 J.CAVIAR は、日本の感性から生まれたクラフト・キャビアのブランドです。<br>
                                    私たちは、豊かな自然と農村が広がる九州地方・宮崎県に16のファームを有し、<br>
                                    シロチョウザメ、バエリ、ベステル、ロシア、コチョウザメの5魚種を、<br class="visibility--s">清廉な伏流水と健康的な飼料で、我が子を慈しむように育てています。</p>
                                <p>その素晴らしいファームのチョウザメから丁寧に採卵された魚卵は、<br class="visibility--s">極限まで控えた少量の岩塩のみを加えた後、特別なベッドで心地よい眠りにつきます。<br>そして、魔法のようにその眠りを覚ますことなくテイスティングを行い、<br>熟成した旨味が十分に引き出された理想的なタイミングで、お客様のもとへお届けしています。<br>
                                    しかも、それを保存料や添加物を一切使用せず実現しています。<br>
                                    私たちは、この厳しい条件を年間を通じて満たすために、先端技術を駆使した、<br>この上なくクリーンな環境を維持できる加工場を設計し建設することから始めました。</p>
                                <p>私たちの創造への情熱はそれだけではありません。<br class="visibility--s">
                                    キャビアを「魚の卵を熟成させたもの」と捉えることで、<br class="visibility--s">日本食に受け継がれてきた伝統文化と、マッシュアップすることにもチャレンジしています。<br>例えば、京料理の基本となる昆布の繊細なミネラルを浸透させ、新たな魚卵の旨味を引き出したキャビア。<br>
                                    さらに、岩塩だけではなく、日本古来の大豆発酵調味料である醤油だけで熟成したキャビア。<br>
                                    今まで世界に存在しなかった、まったく新しいキャビアを、日本を代表する卓越した料理人と共創しています。</p>
                                <p>私たちの原点に遡ると、1983年キャビアの本場ロシアから友好の証として、<br class="visibility--s">日本政府へ寄贈された200匹のベステルを、宮崎県水産試験場が導入したことに起因します。<br>
                                    私たちは、この1983年を日本のキャビア元年として捉え、感謝と誇りを持ってブランド名に冠しました。<br class="visibility--s">
                                    2013年に初となる商品「宮崎キャビア1983」を世に送り出し、その3年後には、<br>G7伊勢志摩サミットにおいて訪日されたVIPをもてなす晩餐会で採用される栄誉をいただきました。<br>
                                    今では、日本を代表するキャビア・ブランドとして、国内の３つ星レストランを初め、<br>ニューヨーク、ラスベガス、香港など海外でも採用の輪が広がっています。</p>
                                <p>私たち、「1983 J.CAVIAR」はキャビアを通じて、世界中の文化とハーモニーを生む存在でありたい。<br>そして、キャビアをごく限られた人だけでなく、さらに多くの人のテーブルへと届けたい。<br>
                                    そう願いながら、この美しい輝きを放つ一粒のキャビアの宇宙と真摯に向き合い続けます。<br>
                                    挑戦と創造の結晶であるこのクラフト・キャビアは、あなたの幸福な一皿のためにあるのだから。</p>
                            </div>
                            <div class="toggle_box__more">
                                <p class="open">もっと見る</p>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <h2 id="history" class="ttl ttl_primary"><span>歷史</span></h2>
                    <div class="center--xs txt_box history__txt history_beginning">
                        <p>鱘魚引進到宮崎縣的時間是在1983年。<br>
                            此後經過30年的時間，到2013年終於誕生了日本唯一的正宗醃製魚子醬：宮崎製造的「宮崎魚子醬1983」。</p>
                    </div>
                    <ol class="history_list">
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_1983.png" alt="1983年"></p>
                                <p class="history_list__desc">經由水產廳，將貝氏鱘(bester)引進到宮崎縣水產試驗場</p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_1988.png" alt="1988年"></p>
                                <p class="history_list__desc">宮崎縣水產試驗場首次使用在宮崎境內培育的鱘魚製造魚子醬</p>
                            </div>
                            <div class="history_list__box--img">
                                <p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_1988.png" alt=""></p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_1991.png" alt="1991年"></p>
                                <p class="history_list__desc">宮崎縣水產試驗場成功貝氏鱘(bester)的人工孵化（繼國家之後的第2例）</p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_2004.png" alt="2004年"></p>
                                <p class="history_list__desc">成功白鱘魚的100%人工養殖<br>開啟民營企業養殖白鱘魚</p>
                            </div>
                            <div class="history_list__box--img">
                                <p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2004.png" alt=""></p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_2011.png" alt="2011年"></p>
                                <p class="history_list__desc">確立白鱘魚的孵化技術（年産５萬尾的穩定的魚苗生產機制）</p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_2013.png" alt="2013年"></p>
                                <div class="history_list__desc">
                                    <dl class="history_list__child">
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_4.png" alt="4月"></dt>
                                        <dd>成立宮崎魚子醬事業合作協會</dd>
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_11.png" alt="11月"></dt>
                                        <dd>開始上市銷售MIYAZAKI CAVIAR 1983</dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="history_list__box--img">
                                <p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2013.png" alt=""></p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_2016.png" alt="2016年"></p>
                                <div class="history_list__desc">
                                    <dl class="history_list__child">
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_5.png" alt="5月"></dt>
                                        <dd>在伊勢志摩G7峰會上採用「MIYAZAKI CAVIAR 1983」</dd>
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_5.png" alt="5月"></dt>
                                        <dd>組織變更為JAPAN魚子醬株式會社</dd>
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_11.png" alt="11月"></dt>
                                        <dd>建設總公司辦公樓兼加工生產工廠，搬遷總店</dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="history_list__box--img">
                                <p><img src="<?php echo get_template_directory_uri(); ?>/images/top/img_history_2016.png" alt=""></p>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_2017.png" alt="2017年"></p>
                                <div class="history_list__desc">
                                    <dl class="history_list__child">
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_3.png" alt="3月"></dt>
                                        <dd>作為日本國產魚子醬首次出口到香港</dd>
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_4.png" alt="4月"></dt>
                                        <dd>榮獲日本禮品大獎賽最高獎項</dd>
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_12.png" alt="12月"></dt>
                                        <dd>作為日本國產魚子醬首次出口到臺灣</dd>
                                    </dl>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="history_list__box--txt">
                                <p class="history_list__num"><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_2019.png" alt="2019年"></p>
                                <div class="history_list__desc">
                                    <dl class="history_list__child">
                                        <dt><img src="<?php echo get_template_directory_uri(); ?>/images/top/num_history_4.png" alt="4月"></dt>
                                        <dd>取得出口美國市場的HACCP<br />開始正式出口美國</dd>
                                    </dl>
                                </div>
                            </div>
                        </li>
                    </ol>
                </section>
            </div>
        </section>

        <?php get_template_part( 'include/strength-content'); ?>

    </article>
</main>
