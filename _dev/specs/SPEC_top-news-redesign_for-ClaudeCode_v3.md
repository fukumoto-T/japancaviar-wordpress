# SPEC（差分）: トップ「お知らせ」帯 v3 ― ドラッグ/ホイール横スクロール＋角丸調整

> 作成: 2026-06-29 / 起点: `SPEC_top-news-redesign_for-ClaudeCode_v2`（実装済・`feature/top-news-bar`）
> 位置づけ: v2 への **差分追加**。v2 実装はそのまま、下記 3 点のみ追記・変更する。
> 種別: **JS / CSS のみ**（マークアップ・render・admin は変更しない）。PHP は触らない。

## 0. 対象ファイル
| ファイル | 項目 |
|---|---|
| `include/top-news/assets/top-news.js` | ⑨ ドラッグスクロール / ⑩ ホイール横スクロール |
| `include/top-news/assets/top-news.css` | ⑤改 角丸 5px / スナップを proximity に / grab カーソル・画像ドラッグ抑止 |
| `include/top-news/top-news.php` | アセット版数 1.1.0 → **1.1.1**（キャッシュ更新のみ） |

## 0-1. 変更要望（3点）
| # | 内容 |
|---|---|
| ⑨ | PC：カードエリアを**マウスドラッグ**して横スクロール（掴んで動かす） |
| ⑩ | PC：カードエリア上で**マウスホイール**を回すと横スクロール |
| ⑤改 | サムネの `border-radius` を **15px → 5px** |

## 0-2. 前提（v1/v2 から）
- 横スクロールの**実スクロール要素は `.top_news__track`**（`scrollLeft / scrollWidth / clientWidth` を持つ要素）。本差分の JS/CSS はすべて `track` を対象にする。
- 既存の③スクロールバーつまみドラッグ（`.top_news__bar_thumb`）・矢印（`.top_news__arrow`）とは別要素なので競合しない。

---

## ⑤改 サムネ角丸を 5px に
`top-news.css` の該当値を変更:
```css
.top_news__thumb { border-radius: 5px; }   /* 15px → 5px */
.top_news__thumb img { border-radius: inherit; }
```
- 枠線 `1px #e4e4e4` / `overflow:hidden` / 背景透明 / 影なし は v2 のまま維持（角の背景・影ハミ出し対策は継続）。

---

## スナップ方式の変更（⑨⑩の前提）
自由スクロール（ドラッグ/ホイール）と `mandatory` は引き戻しでカクつくため、**スクロール要素のスナップを `proximity`** にする。矢印の1枚送り（`scrollBy`）は影響を受けない。
```css
.top_news__track { scroll-snap-type: x proximity; }   /* mandatory だった場合は変更。viewport 側にあれば track へ移す */
.top_news__card  { scroll-snap-align: start; }          /* 既存。無ければ追加 */
```
> v2 で snap-type を `.top_news__viewport` に置いていた場合は、**実スクロール要素 `.top_news__track` 側に移す**こと（でないとドラッグ中のスナップ制御が効かない）。

---

## ⑨ カードエリアのマウスドラッグで横スクロール（PC・マウスのみ）

### CSS（`top-news.css`）
```css
.top_news__track { cursor: grab; }
.top_news__track.is-grabbing { cursor: grabbing; user-select: none; }
.top_news__track img { -webkit-user-drag: none; user-drag: none; }  /* 画像ゴーストドラッグ抑止 */
```

### JS（`top-news.js` の `init(root)` 内に追記。`track` は既存変数）
```js
// --- ⑨ カードエリアのマウスドラッグで横スクロール（PC・マウスのみ）---
(function () {
  var down = false, moved = false, startX = 0, startScroll = 0, snapPrev = '';
  var THRESHOLD = 6; // これ未満の移動はクリック扱い

  track.addEventListener('pointerdown', function (e) {
    if (e.pointerType !== 'mouse' || e.button !== 0) return; // タッチ/ペン・右/中クリック除外
    down = true; moved = false;
    startX = e.clientX; startScroll = track.scrollLeft;
    snapPrev = track.style.scrollSnapType;
    track.style.scrollSnapType = 'none';          // ドラッグ中はスナップ無効
    track.classList.add('is-grabbing');
    try { track.setPointerCapture(e.pointerId); } catch (err) {}
  });

  track.addEventListener('pointermove', function (e) {
    if (!down) return;
    var dx = e.clientX - startX;
    if (!moved && Math.abs(dx) > THRESHOLD) moved = true;
    if (moved) { track.scrollLeft = startScroll - dx; e.preventDefault(); }
  });

  function endDrag(e) {
    if (!down) return;
    down = false;
    track.style.scrollSnapType = snapPrev || '';  // 復帰→近接スナップで最寄りに整列
    track.classList.remove('is-grabbing');
    try { track.releasePointerCapture(e.pointerId); } catch (err) {}
  }
  track.addEventListener('pointerup', endDrag);
  track.addEventListener('pointercancel', endDrag);

  // ドラッグ後のクリックでリンク遷移を抑止（capture で <a> より先に走らせる）
  track.addEventListener('click', function (e) {
    if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; }
  }, true);

  // 画像のネイティブドラッグ（ゴースト）を抑止
  track.addEventListener('dragstart', function (e) { e.preventDefault(); });
})();
```
要点:
- `pointerType==='mouse'` のみ介入。**タッチは従来どおりネイティブscroll**（指スワイプ＝受け入れ基準維持）。
- 6px 超動いたらクリック遷移を抑止＝「ドラッグしたのにページ遷移」を防ぐ。タップ/クリックは従来どおりリンク有効。
- ドラッグ中は `scroll-snap-type:none`、離したら復帰して最寄りカードへ近接スナップ。
- `setPointerCapture` でトラック外まで出てもドラッグ継続。

---

## ⑩ マウスホイールで横スクロール（PC）

### JS（`top-news.js` の `init(root)` 内に追記）
```js
// --- ⑩ マウスホイールで横スクロール（PC）---
track.addEventListener('wheel', function (e) {
  var maxScroll = track.scrollWidth - track.clientWidth;
  if (maxScroll <= 0) return;                              // 横スクロール不可なら何もしない
  if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;     // 水平入力(トラックパッド等)はネイティブに任せる
  if (e.deltaY === 0) return;

  var atStart = track.scrollLeft <= 0;
  var atEnd   = track.scrollLeft >= maxScroll - 1;
  // 端でさらに同方向なら、ページの縦スクロールに戻す（スクロール閉じ込め回避）
  if ((e.deltaY < 0 && atStart) || (e.deltaY > 0 && atEnd)) return;

  var factor = (e.deltaMode === 1) ? 16 : 1;               // 行モード補正
  track.scrollLeft += e.deltaY * factor;
  e.preventDefault();                                       // 縦ページスクロールを抑止して横に充てる
}, { passive: false });
```
要点:
- 縦ホイールを横スクロールへ変換。**水平入力（トラックパッドの横スワイプ等）はネイティブのまま**。
- **端まで来たら `preventDefault` せず通常の縦スクロールに戻す**＝帯でページが止まらない。
- `passive:false`（preventDefault のため必須）。

---

## 競合・整合チェック
- ③つまみドラッグ（`.top_news__bar_thumb`）・矢印クリックは別要素＝影響なし。ドラッグ/ホイールで `scrollLeft` が変わると既存 `update()`（scroll連動）がつまみ位置・矢印 disabled を再計算する。
- スナップは `proximity` に統一。矢印の1枚送りは `scrollBy(card幅+gap)` で従来どおり境界に着地。

---

## 受け入れ基準（v3 追加分）
1. [ ] PC でカードエリアを**マウスでドラッグ**すると横にスライドする。
2. [ ] ドラッグして離すと最寄りカードへ軽く整列する（proximity）。
3. [ ] **ドラッグ操作ではリンク遷移しない**／**ただのクリック（=ほぼ動かさない）では従来どおり記事へ遷移**する。
4. [ ] ドラッグ中にテキスト選択・画像ゴーストドラッグが起きない。
5. [ ] PC でカードエリア上の**マウスホイール**で横スクロールできる。
6. [ ] 帯が**端まで来たら**、続けて同方向に回すと**ページが通常どおり縦スクロール**する（閉じ込めなし）。
7. [ ] トラックパッドの水平スワイプは従来どおり動く（二重スクロールしない）。
8. [ ] **タッチ（スマホ）は従来どおり**指スワイプで横スクロールできる（ドラッグ処理が干渉しない）。
9. [ ] サムネの角丸が **5px** になっている（枠線・角ハミ出し対策は維持）。
10. [ ] ③つまみドラッグ・矢印・スクロールバー連動が引き続き正常。

## 実装ログ（必須）
`_dev/implementation-logs/` に追記。記載: 変更ファイルと差分 / snap-type を track に置いたか（viewport から移したか）/ アセット版数 1.1.1 / 実機での ⑨⑩ 挙動（ドラッグ遷移抑止・端のページスクロール復帰・タッチ非干渉）/ 角丸5px の見た目。

## アップロード
v3 で更新するのは **`top-news.js` / `top-news.css` / `top-news.php`** の3ファイル。Cyberduck 手順は v2 と同じ（`include/top-news/assets/` に js・css、`include/top-news/` に php を上書き）。版数 1.1.1 で CSS/JS キャッシュは自動更新。
