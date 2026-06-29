# SPEC: トップ「お知らせ」横スクロール帯 デザイン改修 ― for Claude Code v2

> 作成: 2026-06-29 / 起点: `SPEC_top-news-bar_for-ClaudeCode_v1`（実装済・ステージング検証済）
> 目的: お知らせ横スクロール帯の **見た目・操作性** を IKEA トップのカルーセル（参考スクショあり）を手本に改修。加えて **TOP専用サムネイル** の設定機能を追加する。
> v1→v2 差分: ①色を `#171717` に確定 ②表示枚数を調整（常時6件以上を前提） ③**TOP専用サムネ機能（⑧）を新規追加**（管理画面・render に手を入れる）。

---

## 0. 前提・ガードレール（`CLAUDE.md` 準拠）

- PHP / WordPress / プラグインのアップグレード禁止。URL・パーマリンク変更禁止。レガシー近代化禁止。**ACF v4 依存を増やさない**。シークレット非コミット。feature ブランチ。**1ステップずつ確認**。PHP は **7.0 互換**（アロー関数 `fn()` 不可。`??`・短縮配列は可）。
- **①〜⑦は CSS/JS のみ**で完結（マークアップ非変更）。
- **⑧（TOP専用サムネ）のみ** render 関数・admin に手を入れる。ただし **既存マークアップ構造・既存オプション `jc_top_news` は変更しない**（後方互換）。

### 編集対象ファイル（実ファイル名はリポジトリで確認）
| 区分 | ファイル | 対象項目 |
|---|---|---|
| スタイル | `include/top-news/assets/top-news.css` | ①〜⑤⑦ |
| スクリプト | `include/top-news/assets/top-news.js` | ③④ |
| テーマCSS | `wp-content/themes/main/css/top.css` | ⑥（`.lineup` 実値変更） |
| render | `include/top-news/`（render 関数のファイル） | ⑧ |
| 管理画面 | `include/top-news/admin.php` | ⑧ |

### 既存マークアップ（v1・①〜⑦では変更しない）
```html
<section class="content top_news" aria-label="お知らせ">
  <div class="content__inner content__inner--m">
    <div class="top_news__head"><h2 class="ttl ttl_primary"><span>お知らせ</span></h2></div>
    <div class="top_news__viewport">
      <ul class="top_news__track">
        <li class="top_news__card">
          <a href="...">
            <figure class="top_news__thumb"><img ... /></figure>
            <time class="en top_news__date">2026/06/25</time>
            <h3 class="top_news__ttl">タイトル</h3>
          </a>
        </li>
      </ul>
    </div>
    <div class="top_news__controls">
      <div class="top_news__nav">
        <button type="button" class="top_news__arrow top_news__arrow--prev" aria-label="前へ"></button>
        <button type="button" class="top_news__arrow top_news__arrow--next" aria-label="次へ"></button>
      </div>
      <div class="top_news__bar" aria-hidden="true"><span class="top_news__bar_thumb"></span></div>
    </div>
    <p class="btn_more top_news__more"><a href="...">MORE VIEW</a></p>
  </div>
</section>
```

### 既存トークン
`font-size:62.5%`（1rem=10px）/ アクセント `#7a88a9` / 境界 `#e4e4e4` / BP 768・992・1200・1440。**濃色は本改修で `#171717` に統一**。

### 変更要望サマリ（8点）
| # | 内容 | 種別 |
|---|---|---|
| ① | `.top_news__head` を非表示 | CSS |
| ② | PC で左右の縦ラインを hero 幅に合わせる＋右端カードをチラ見せ | CSS（hero 幅は Claude Code が実測） |
| ③ | スクロールバーを IKEA 調（濃色 `#171717`）＋マウスドラッグ可 | CSS + JS |
| ④ | 左右矢印を IKEA 調（濃色 `#171717`）・サムネ両脇縦中央へ | CSS + JS |
| ⑤ | サムネに枠線 `1px #e4e4e4`＋角丸 `15px`（角の背景・影対策） | CSS |
| ⑥ | PC で `.lineup` の `padding-top: 200px` → `50px` | CSS |
| ⑦ | `.top_news__ttl` を明朝→ゴシック（繊細さ維持） | CSS |
| ⑧ | **TOP専用サムネ**（管理画面で設定／無ければ既存アイキャッチ） | render + 管理画面 |

---

## ① 見出しを非表示
```css
.top_news__head { display: none; }
```

---

## ② PC: 左右ラインを hero 幅に合わせる＋右端チラ見せ

> **【Claude Code 実測】** `.mv` / `.mv_slide` の PC 実効 max-width・左右ガターを DevTools で読み取り、`--tn-hero-max` と左右 padding を一致させる。ステージングで hero とお知らせ帯の左右端が縦一直線か目視確認。

```css
@media (min-width: 992px) {
  .top_news .content__inner--m {
    max-width: var(--tn-hero-max, 1200px);  /* hero 実測に合わせ確定 */
    margin-left: auto; margin-right: auto;
    padding-left: 0; padding-right: 0;       /* hero にガターがあれば同値に */
  }
}
```

**表示枚数（#3 反映・常時6件以上を前提）** ― カード幅を「N.x 枚」割り付けにして N+1 枚目を見切れさせる。ワイド画面ほど多く見せる:
```css
.top_news { --tn-gap: 24px; }            /* 既存トラック gap と一致させる */
.top_news__track { gap: var(--tn-gap); }

.top_news__card { flex: 0 0 auto; scroll-snap-align: start; }

@media (min-width: 992px)  { .top_news__card { width: calc((100% - 3 * var(--tn-gap)) / 3.3); } } /* 約3枚+チラ見 */
@media (min-width: 1200px) { .top_news__card { width: calc((100% - 4 * var(--tn-gap)) / 4.3); } } /* 約4枚+チラ見 */
@media (min-width: 1440px) { .top_news__card { width: calc((100% - 5 * var(--tn-gap)) / 5.3); } } /* 約5枚+チラ見 */
```
- 末尾の `.3` がチラ見せ分。表示枚数は除数で調整可。**常時6件以上ある前提**なので、ワイドでも必ずスクロール余地が残る。
- スクロール量を増やしたい（=もっと派手に動かしたい）場合は各除数を下げる（例 1440 を 4.3 に）。
- viewport に `scroll-snap-type: x mandatory;` が無ければ追加: `.top_news__viewport { scroll-snap-type: x mandatory; }`

---

## ③ スクロールバー（IKEA 調＋ドラッグ可）

### CSS
```css
.top_news__controls { margin-top: 20px; }   /* 矢印は絶対配置に出すので、この行はバーのみ */

.top_news__bar {
  position: relative; width: 100%; height: 6px;
  background: #e4e4e4; border-radius: 999px; cursor: pointer;
}
.top_news__bar_thumb {
  position: absolute; left: 0; top: 0; height: 100%;
  min-width: 40px; border-radius: 999px;
  background: #171717;       /* 濃色（確定） */
  cursor: grab; touch-action: none;
}
.top_news__bar_thumb:active { cursor: grabbing; }
```

### JS（`top-news.js` の `init(root)` 内に追記。既存 `bar`/`thumb`/`track`/`update()` を流用）
```js
// --- スクロールバーのドラッグ操作 ---
if (bar && thumb) {
  var dragging = false, startX = 0, startScroll = 0;

  thumb.addEventListener('pointerdown', function (e) {
    dragging = true; startX = e.clientX; startScroll = track.scrollLeft;
    try { thumb.setPointerCapture(e.pointerId); } catch (err) {}
    document.body.style.userSelect = 'none'; e.preventDefault();
  });
  thumb.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    var maxScroll = track.scrollWidth - track.clientWidth;
    var travel = bar.clientWidth - thumb.offsetWidth;
    if (travel <= 0 || maxScroll <= 0) return;
    track.scrollLeft = startScroll + (e.clientX - startX) * (maxScroll / travel);
  });
  function endDrag(e) {
    if (!dragging) return; dragging = false;
    try { thumb.releasePointerCapture(e.pointerId); } catch (err) {}
    document.body.style.userSelect = '';
  }
  thumb.addEventListener('pointerup', endDrag);
  thumb.addEventListener('pointercancel', endDrag);

  // トラックの余白クリックでジャンプ（任意）
  bar.addEventListener('pointerdown', function (e) {
    if (e.target === thumb) return;
    var rect = bar.getBoundingClientRect();
    var travel = bar.clientWidth - thumb.offsetWidth;
    var maxScroll = track.scrollWidth - track.clientWidth;
    if (travel <= 0 || maxScroll <= 0) return;
    var ratio = Math.min(1, Math.max(0, (e.clientX - rect.left - thumb.offsetWidth / 2) / travel));
    track.scrollTo({ left: ratio * maxScroll, behavior: 'smooth' });
  });
}
```
- ドラッグで `scrollLeft` を変えると既存 `update()`（scroll 連動）がつまみ位置を再描画するため二重制御にならない。

---

## ④ 左右矢印（IKEA 調・サムネ両脇縦中央）

### JS（`top-news.js` の `init(root)` 内に追記）
```js
function setThumbHeightVar() {
  var fig = track.querySelector('.top_news__thumb');
  if (fig) root.style.setProperty('--tn-thumb-h', fig.getBoundingClientRect().height + 'px');
}
setThumbHeightVar();
window.addEventListener('resize', setThumbHeightVar);
window.addEventListener('load', setThumbHeightVar);  // 画像読込後のズレ防止
```

### CSS
```css
.top_news .content__inner--m { position: relative; }  /* 矢印の絶対配置基準 */

.top_news__arrow {
  position: absolute; top: calc(var(--tn-thumb-h, 200px) / 2);
  transform: translateY(-50%); z-index: 3;
  width: 44px; height: 44px; padding: 0; border: none; border-radius: 50%;
  background: #171717;        /* 濃色（確定） */
  cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,.18);
  transition: background .2s ease, opacity .2s ease;
}
.top_news__arrow:hover { background: #333; }
.top_news__arrow:disabled { opacity: 0; pointer-events: none; }  /* 端で消す（残すなら opacity:.35） */

.top_news__arrow::before {
  content: ""; position: absolute; left: 50%; top: 50%;
  width: 10px; height: 10px;
  border-style: solid; border-color: #fff; border-width: 2px 2px 0 0;
}
.top_news__arrow--prev { left: 0; }
.top_news__arrow--prev::before { transform: translate(-35%, -50%) rotate(-135deg); }
.top_news__arrow--next { right: 0; }
.top_news__arrow--next::before { transform: translate(-65%, -50%) rotate(45deg); }
```
- 矢印が DOM 上で `.top_news__controls` 内にあっても、絶対配置で `.content__inner--m` 基準に浮かせるため DOM 変更不要。
- `left:0 / right:0` は inner（hero 幅）の端。少し外へ出す場合は `left:-22px` 等で微調整（ページ右端で見切れないこと）。

---

## ⑤ サムネ枠線＋角丸（角の背景・影対策）
```css
.top_news__thumb {
  margin: 0; border: 1px solid #e4e4e4; border-radius: 15px;
  overflow: hidden; background: transparent; line-height: 0;
}
.top_news__thumb img {
  display: block; width: 100%; height: 100%;
  object-fit: cover; border-radius: inherit;   /* Safari の角ハミ出し対策 */
}
```
- `overflow:hidden`+`border-radius` を figure に、`img` に `border-radius:inherit`、figure 背景透明。**影は付けない**（要望どおり）。影を付けたい場合のみ figure ではなくカード側に置く。
- 角に隙間が残る環境では `.top_news__thumb { transform: translateZ(0); }` を追加。

---

## ⑥ PC: `.lineup` の上余白 200px → 50px

> **【Claude Code 対応】** `top.css` 等で **トップページの `.lineup` の `padding-top: 200px`** を特定し **実値を `50px`** に変更。`.lineup` が共用なら既存スコープ（例 `body.home .lineup`）に合わせ、PC 限定で変更すること。
```css
@media (min-width: 992px) { .lineup { padding-top: 50px; } /* was 200px */ }
```

---

## ⑦ `.top_news__ttl` をゴシックに
```css
.top_news__ttl {
  font-family: "Hiragino Kaku Gothic ProN","Hiragino Sans",
               "Yu Gothic Medium","YuGothic",Meiryo,system-ui,sans-serif; /* 端末標準＝Webフォント追加なし */
  font-weight: 400;          /* 繊細に。弱い場合のみ 500。700 不可 */
  letter-spacing: 0.03em; line-height: 1.6;
}
```

---

## ⑧【新規】TOP専用サムネイル機能

**狙い**: 帯に出すサムネを、管理画面で **TOP専用画像** に差し替えられるようにする。未設定なら従来どおり投稿のアイキャッチ、それも無ければ noimage。

### 8-1. 設計（確定方針）
- **保存**: 新オプション `jc_top_news_thumbs` = `array( 投稿ID(ja) => 添付ID )`。既存 `jc_top_news`（並び順ID）は**変更しない**（後方互換）。**ACF 不使用**。撤去は2オプション削除のみ。
- **キーは ja（キュレーション元）の投稿ID**。TOP専用サムネは **ja/en/tw 共通**（画像は言語非依存の想定）。
  - ※言語別サムネが必要になった場合は `jc_top_news_thumbs` を `array(投稿ID => array(locale => 添付ID))` に拡張する（本スペックの範囲外）。
- **画像サイズ**: 出力は登録済み `JC_TOP_NEWS_IMAGE` を使用（カードと同じクロップに揃える）。手動選択画像で当該サイズが未生成の場合に備え、運用で「サムネ再生成」を案内（任意）。
- **解決順（render）**: ① `jc_top_news_thumbs[ja_id]` → ② 投稿のアイキャッチ → ③ noimage。

### 8-2. render 関数の改修（ペアリングしてマップ参照）
既存の `jc_top_news_get_ids()`（ja の並び順ID）と `jc_top_news_resolve_for_locale()`（同順で 1:1 にロケール解決）を流用し、`resolved_id => ja_id` の対応表を作る。

```php
function jc_top_news_render() {
    $ja_ids = jc_top_news_get_ids();
    if ( empty( $ja_ids ) ) { return; }

    $resolved_ids = jc_top_news_resolve_for_locale( $ja_ids ); // 同じ並び順で 1:1

    // resolved_id => ja_id の対応表（TOP専用サムネは ja_id で引く）
    $ja_by_resolved = array();
    for ( $i = 0; $i < count( $ja_ids ); $i++ ) {
        if ( isset( $resolved_ids[ $i ] ) ) {
            $ja_by_resolved[ (int) $resolved_ids[ $i ] ] = (int) $ja_ids[ $i ];
        }
    }

    $thumbs = get_option( 'jc_top_news_thumbs', array() );
    if ( ! is_array( $thumbs ) ) { $thumbs = array(); }

    $q = new WP_Query( array(
        'post_type'           => 'post',
        'post__in'            => $resolved_ids,
        'orderby'             => 'post__in',
        'posts_per_page'      => count( $resolved_ids ),
        'no_found_rows'       => true,
        'ignore_sticky_posts' => true,
    ) );
    if ( ! $q->have_posts() ) { wp_reset_postdata(); return; }

    $noimg = get_template_directory_uri() . '/images/common/img_noimage.svg';
    ?>
    <section class="content top_news" aria-label="お知らせ">
      <div class="content__inner content__inner--m">
        <div class="top_news__head"><h2 class="ttl ttl_primary"><span>お知らせ</span></h2></div>
        <div class="top_news__viewport">
          <ul class="top_news__track">
            <?php while ( $q->have_posts() ) : $q->the_post();
                $rid       = get_the_ID();
                $ja_id     = isset( $ja_by_resolved[ $rid ] ) ? $ja_by_resolved[ $rid ] : $rid;
                $thumb_id  = ( ! empty( $thumbs[ $ja_id ] ) ) ? (int) $thumbs[ $ja_id ] : 0;
            ?>
            <li class="top_news__card">
              <a href="<?php the_permalink(); ?>">
                <figure class="top_news__thumb">
                  <?php
                  if ( $thumb_id ) {
                      echo wp_get_attachment_image( $thumb_id, JC_TOP_NEWS_IMAGE, false, array( 'alt' => '', 'loading' => 'lazy' ) );
                  } elseif ( has_post_thumbnail() ) {
                      the_post_thumbnail( JC_TOP_NEWS_IMAGE, array( 'alt' => '', 'loading' => 'lazy' ) );
                  } else { ?>
                      <img src="<?php echo esc_url( $noimg ); ?>" alt="No image" loading="lazy" />
                  <?php } ?>
                </figure>
                <time class="en top_news__date"><?php echo esc_html( get_post_time( 'Y/m/d' ) ); ?></time>
                <h3 class="top_news__ttl"><?php the_title(); ?></h3>
              </a>
            </li>
            <?php endwhile; ?>
          </ul>
        </div>
        <div class="top_news__controls">
          <div class="top_news__nav">
            <button type="button" class="top_news__arrow top_news__arrow--prev" aria-label="前へ"></button>
            <button type="button" class="top_news__arrow top_news__arrow--next" aria-label="次へ"></button>
          </div>
          <div class="top_news__bar" aria-hidden="true"><span class="top_news__bar_thumb"></span></div>
        </div>
        <p class="btn_more top_news__more">
          <a href="<?php $cat = get_category_by_slug( JC_TOP_NEWS_CATEGORY ); echo $cat ? esc_url( get_category_link( $cat->cat_ID ) ) : '#'; ?>">MORE VIEW</a>
        </p>
      </div>
    </section>
    <?php
    wp_reset_postdata();
}
```
> マークアップ自体は v1 と同一（figure 内の出力分岐のみ追加）。**それ以外の DOM は変えない**。

### 8-3. 管理画面（`admin.php`）の改修

**(a) メディアアップローダーを読み込む**（「トップお知らせ」管理ページのフックで）:
```php
// 管理ページ表示時のみ
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    // v1 で使っている当該ページの $hook 判定に合わせること
    if ( /* このページのときだけ */ false ) { return; }
    wp_enqueue_media();
} );
```

**(b) 選択済みリストの各行に、TOP専用サムネの選択UIを追加**（右側＝表示する投稿の各行）:
```php
<?php
// $post_id は選択済み投稿のID（ja）。既存の選択リスト描画ループ内に追記する想定
$thumbs   = get_option( 'jc_top_news_thumbs', array() );
$thumb_id = ( is_array( $thumbs ) && ! empty( $thumbs[ $post_id ] ) ) ? (int) $thumbs[ $post_id ] : 0;
$thumb_src = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : '';
?>
<div class="jc-tn-thumb" data-postid="<?php echo (int) $post_id; ?>">
  <input type="hidden" name="jc_top_news_thumb[<?php echo (int) $post_id; ?>]"
         class="jc-tn-thumb-input" value="<?php echo (int) $thumb_id; ?>" />
  <img class="jc-tn-thumb-preview" src="<?php echo esc_url( $thumb_src ); ?>"
       alt="" style="width:60px;height:60px;object-fit:cover;<?php echo $thumb_id ? '' : 'display:none;'; ?>" />
  <button type="button" class="button jc-tn-thumb-pick">TOP用サムネを選択</button>
  <button type="button" class="button-link jc-tn-thumb-clear" <?php echo $thumb_id ? '' : 'style="display:none;"'; ?>>解除</button>
</div>
```

**(c) 保存処理**（既存の保存ハンドラ内・nonce 検証後に追記）:
```php
// 既存の jc_top_news（並び順ID）保存の直後に
$selected_ids = jc_top_news_get_ids(); // 保存後の選択ID（並び順配列）
$posted = isset( $_POST['jc_top_news_thumb'] ) && is_array( $_POST['jc_top_news_thumb'] )
        ? $_POST['jc_top_news_thumb'] : array();

$thumb_map = array();
foreach ( $selected_ids as $pid ) {              // 選択中の投稿だけを残す（孤児を掃除）
    $pid = (int) $pid;
    if ( ! empty( $posted[ $pid ] ) ) {
        $thumb_map[ $pid ] = (int) $posted[ $pid ];
    }
}
update_option( 'jc_top_news_thumbs', $thumb_map );
```

**(d) 管理画面JS**（`admin.php` 同梱の管理JS、または wp_add_inline_script）:
```js
jQuery(function ($) {
  var frame;
  $(document).on('click', '.jc-tn-thumb-pick', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.jc-tn-thumb');
    frame = wp.media({ title: 'TOP用サムネイルを選択', multiple: false,
                       library: { type: 'image' }, button: { text: 'この画像を使う' } });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      var src = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
      $wrap.find('.jc-tn-thumb-input').val(a.id);
      $wrap.find('.jc-tn-thumb-preview').attr('src', src).show();
      $wrap.find('.jc-tn-thumb-clear').show();
    });
    frame.open();
  });
  $(document).on('click', '.jc-tn-thumb-clear', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.jc-tn-thumb');
    $wrap.find('.jc-tn-thumb-input').val('');
    $wrap.find('.jc-tn-thumb-preview').hide().attr('src', '');
    $(this).hide();
  });
});
```
> 上記は v1 の admin 実装にスポット統合する前提の参照コード。**実 admin.php の保存フロー・nonce・選択リスト描画箇所に合わせて差し込むこと**（行番号は実ファイルで確定）。

---

## 受け入れ基準（全項目）

1. [ ] 「お知らせ」見出しが全言語で非表示。
2. [ ] PC で帯の左右端が hero スライドと縦一直線（ステージング目視）。
3. [ ] PC で右端カードが見切れ、続きがあると視認できる。表示枚数はワイドで約5枚＋チラ見。
4. [ ] スクロールバーが IKEA 調（明トラック＋濃色 `#171717` つまみ）。
5. [ ] つまみを**マウスでドラッグ**して横スクロールでき、ドラッグ中にページが縦スクロールしない。
6. [ ] 左右矢印が**サムネ画像の縦中央・帯の左右両端**に濃色 `#171717` 丸＋白シェブロンで表示。1枚分スムーズスクロール。端で消える。
7. [ ] サムネに枠線 `1px #e4e4e4`＋角丸 `15px`。**角に背景色・影のハミ出しなし**（Safari 含む）。
8. [ ] PC で `.content__inner--m` と `.lineup` の間隔が `padding-top: 50px` 相当。他ページに副作用なし。
9. [ ] `.top_news__ttl` がゴシック体・過度な太字でない。
10. [ ] **管理画面でTOP専用サムネを設定/解除でき、保存が反映される**。
11. [ ] **TOP専用サムネ設定時はそれを表示、未設定時は投稿アイキャッチ、無ければ noimage** の順で出る。
12. [ ] TOP専用サムネが ja/en/tw で共通表示される（タイトル・リンクは各言語の投稿）。
13. [ ] 既存オプション `jc_top_news`（並び順）に影響なし。選択解除した投稿のサムネ設定は保存時に掃除される。
14. [ ] スマホで指スワイプ横スクロールが従来どおり動作。新規Webフォント／外部リクエストの追加なし。

---

## 実装ログ（必須）

`_dev/implementation-logs/` に記録。記載: 編集ファイルと差分概要 / ②で確定した hero 実測幅・各BPの除数 / ⑥で特定した既存ルールの場所とスコープ / Safari 角ハミ出しの有無と対処 / ⑧で `wp_enqueue_media()` を差した admin フック・保存ハンドラの位置 / ステージング目視（左右ライン・チラ見せ・ドラッグ・TOP専用サムネ反映・en/tw 共通表示）。

---

## 確定事項（v2）
- hero 幅: **Claude Code が実測して合わせる**＋ステージング目視。
- 濃色: **`#171717`**（つまみ・矢印）。
- 表示枚数: **常時6件以上を前提**に、992→約3.3 / 1200→約4.3 / 1440→約5.3 枚（除数で調整可）。
- TOP専用サムネ: **ja/en/tw 共通**で実装（言語別が必要なら別途拡張）。
