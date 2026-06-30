# SPEC（差分・統合）: トップ「お知らせ」帯 v5 ― スナップ無効化＋PCスクロールバー調整

> 作成: 2026-06-29 / 起点: v3（`https://www.japancaviar.jp/topnews-test/` で検証中）
> 位置づけ: **v4 を本スペックに統合**。Claude Code は本 v5 のみ見れば足りる。
> 種別: **CSS のみ**。JS / マークアップ / render / admin は変更しない。

## 背景
v3 のホイール／ドラッグ自由スクロールが staging でもたつく。原因は **`scroll-snap-type` がホイール時に毎回スナップし直す**こと。対策として **スナップを `none` に切る**（自由スクロール機能はそのまま残す）。あわせて v4 の **PC スクロールバー細さ・幅調整** を同梱する。
※ `scroll-behavior` は今回変更しない（指示どおり snap のみ）。

## 対象ファイル
| ファイル | 変更 |
|---|---|
| `include/top-news/assets/top-news.css` | A: スナップ `proximity → none` ／ B: PC スクロールバーの高さ・最大幅・中央寄せ |
| `include/top-news/top-news.php` | アセット版数 → **1.1.2**（キャッシュ更新のみ） |

`top-news.js` は **変更なし**（後述）。

---

## A. もたつき対策 ― スナップを無効化

`top-news.css`：v3 で `.top_news__track` に入れた `scroll-snap-type: x proximity;` を **`none`** に変更。
```css
.top_news__track {
  scroll-snap-type: none;   /* v3 の x proximity から変更。ホイール/ドラッグのもたつき解消 */
}
/* .top_news__card の scroll-snap-align: start はそのままで可（none下では不活性。将来スナップ復活も容易） */
```

補足:
- **JS は変更不要**。ドラッグ処理（⑨）は pointerdown で `scrollSnapType='none'`、pointerup で元の値（インラインは空＝CSS の `none`）に戻すだけなので、`none` 化と矛盾せず正常動作する。
- 矢印の1枚送りは `scrollBy({behavior:'smooth'})` で**カード境界に着地**＝スナップ無しでも整列は維持。
- 自由スクロール（ホイール/ドラッグ/スワイプ）はカード途中で止まり得るが、これは想定どおり。
- **モバイルも対象**（スワイプもフリースクロールに）。モバイルだけ proximity を残したい場合は、この1行を `@media (min-width:992px)` 内に閉じる（今回はPC・モバイルとも `none`）。
- **もしホイールがまだカクつく場合の次の手**（今回は実施しない）: `.top_news__track { scroll-behavior: auto; }` を追加（矢印のスムーズ送りは JS 側で担保されるため見た目は維持される）。

---

## B. PC スクロールバーの細さ・幅（v4 統合）

PC で、スクロールバーを **上部ヒーローのインジケーター（中央の細いピル）と同程度の太さ**にし、**左右いっぱいに広げない**。

`top-news.css`（PC スコープ）:
```css
@media (min-width: 992px) {
  .top_news__bar {
    height: 4px;          /* ★ヒーローのインジケーター厚みに合わせる（実測確認） */
    max-width: 280px;     /* 左右いっぱいに広げない。短さは要調整 */
    margin-left: auto;    /* 中央寄せ（ヒーロー指標と同じ中央配置） */
    margin-right: auto;
  }
}
```

> **【Claude Code 実測】** ヒーローのページネーション指標（`.mv` 配下の `.slick-dots` のピル等）の**高さ（太さ）を読み取り、`.top_news__bar` の `height` を一致**させる。`4px` は仮値。
>
> **調整ノブ**: `max-width:280px` が「全幅にしない」短さ。staging 目視で詰める。左寄せにしたい場合は `margin-left:0;`。

補足:
- つまみ（`.top_news__bar_thumb`）は `height:100%` のためバーを 4px にすれば自動で 4px のピルに。色 `#171717`・角丸は維持。
- ドラッグ／クリックジャンプの JS は `bar.clientWidth` を都度参照するため、**バーが短くなってもそのまま機能**（JS変更なし）。

---

## 受け入れ基準（v5）
1. [ ] PC でホイール横スクロールのもたつきが解消している。
2. [ ] ドラッグ／ホイール／矢印／スマホスワイプが引き続き動作する（矢印はカード境界に着地）。
3. [ ] PC でスクロールバーがヒーローのインジケーターと同程度に細い。
4. [ ] PC でスクロールバーが左右いっぱいに広がらず、中央に短く収まる。
5. [ ] つまみのドラッグ・トラッククリックジャンプが動作する。
6. [ ] スマホで横スワイプが従来どおり動作する。

## 実装ログ
`_dev/implementation-logs/` に追記: A=snap を track 側で none 化したこと（viewport 側に残骸が無いか確認）／B=実測したヒーロー指標の高さ・採用 `max-width`・配置／版数 1.1.2／staging でのもたつき再検証結果。

## アップロード
更新は **`top-news.css` / `top-news.php`** の2ファイル。Cyberduck 手順は従来同様（`include/top-news/assets/` に css、`include/top-news/` に php を上書き）。版数 1.1.2 で CSS キャッシュ更新。
