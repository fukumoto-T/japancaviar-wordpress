# 実装ログ：トップお知らせ帯 v3（ドラッグ/ホイール横スクロール＋角丸調整）

- 実施日: 2026-06-29
- 担当: Claude Code（Opus 4.8 / 1M context）
- ブランチ: `feature/top-news-bar`（v2 から継続・差分追加）
- 対象SPEC: `_dev/specs/SPEC_top-news-redesign_for-ClaudeCode_v3.md`
- 種別: **JS / CSS のみ**（マークアップ・render・admin・PHPロジックは不変。PHPは版数文字列のみ）

---

## 1. 変更ファイルと差分

| ファイル | 項目 | 変更概要 |
|---|---|---|
| `include/top-news/assets/top-news.js` | ⑨⑩ | `init(root)` に「マウスドラッグ横スクロール（⑨）」と「マウスホイール横スクロール（⑩）」を追記。 |
| `include/top-news/assets/top-news.css` | ⑤改・⑨ | サムネ `border-radius:15px→5px`。`.top_news__track` のスナップを `mandatory→proximity`、`cursor:grab`、`.is-grabbing{cursor:grabbing;user-select:none}`、`track img{user-drag:none}` を追加。 |
| `include/top-news/top-news.php` | 版数 | フロントアセット版数 `1.1.0 → 1.1.1`（キャッシュ更新のみ）。admin 側は変更なしのため 1.1.0 のまま。 |

### snap-type の配置
- **v2 時点で snap-type は実スクロール要素 `.top_news__track` に既に置いていた**（viewport ではない）。よって SPEC の「viewport→track へ移す」対応は**不要**。`mandatory → proximity` への値変更のみ実施。
- `.top_news__card { scroll-snap-align: start }` は v2 から存在。維持。

### ⑨ ドラッグ実装の要点（SPEC 準拠）
- `pointerType==='mouse' && button===0` のみ介入 → **タッチ/ペンは従来どおりネイティブscroll**（スマホ指スワイプ不干渉）。
- 移動 6px 超で `moved=true`、capture フェーズの `click` で `preventDefault+stopPropagation` → **ドラッグ後のリンク遷移を抑止**。ほぼ動かさないクリックは従来どおり遷移。
- ドラッグ中 `scroll-snap-type:none`、離して元値へ復帰 → proximity で最寄りカードへ整列。
- `setPointerCapture` でトラック外まで出ても継続。`dragstart` 抑止で画像ゴースト防止。

### ⑩ ホイール実装の要点（SPEC 準拠）
- 縦ホイール `deltaY` を `scrollLeft` に変換。`|deltaX|>|deltaY|`（トラックパッド水平入力）はネイティブに委譲（二重スクロール回避）。
- **端で同方向はそのまま縦ページスクロールに戻す**（`preventDefault` しない＝閉じ込めなし）。
- `deltaMode===1`（行モード）は ×16 補正。`passive:false` で `preventDefault` 有効化。

---

## 2. 競合チェック
- ③つまみドラッグ（`.top_news__bar_thumb`）・矢印（`.top_news__arrow`）は別要素。`scrollLeft` 変化で既存 `update()`（scroll連動）がつまみ位置・矢印disabledを再計算 → 連動維持。
- CSS の `cursor:grab/grabbing` はトラック用とバーつまみ用が別セレクタで併存（衝突なし）。

---

## 3. 受け入れ基準（v3 追加分）の結果

凡例: ✅=コード上確認 / ⚠️=コード上満たすが実機未検証

| # | 項目 | 結果 | 備考 |
|---|---|---|---|
| 1 | PCでカードをマウスドラッグ→横スライド | ⚠️ | pointer(mouse)で実装。実機未検証。 |
| 2 | 離すと最寄りへ軽く整列（proximity） | ⚠️ | snap復帰で実現。 |
| 3 | ドラッグでは遷移しない／クリックは遷移 | ⚠️ | 6pxしきい値＋capture click抑止。 |
| 4 | ドラッグ中にテキスト選択/画像ゴーストなし | ✅ | `.is-grabbing{user-select:none}`＋`user-drag:none`＋`dragstart`抑止。 |
| 5 | PCでホイール横スクロール | ⚠️ | deltaY→scrollLeft。実機未検証。 |
| 6 | 端で同方向→ページ縦スクロール復帰 | ⚠️ | 端判定で preventDefault せず return。 |
| 7 | トラックパッド水平スワイプは従来どおり | ⚠️ | `|deltaX|>|deltaY|` で委譲。 |
| 8 | タッチ（スマホ）は従来どおり指スワイプ | ✅ | `pointerType==='mouse'` 限定でドラッグ処理を回避。 |
| 9 | サムネ角丸 5px（枠線・角対策維持） | ✅ | `border-radius:5px`、border/overflow/透明背景は維持。 |
| 10 | ③つまみ・矢印・バー連動が正常 | ⚠️ | 別要素＋update()連動。実機未検証。 |

> JS は `node --check` 通過。**実機検証（⑨⑩のドラッグ遷移抑止・端のページ復帰・タッチ非干渉・角丸見た目）は未実施**（ローカルに PHP/WP 稼働環境なし）。ステージングで要確認。

---

## 4. アップロード対象（Cyberduck・v2 と同手順）
- `include/top-news/assets/top-news.js`（上書き）
- `include/top-news/assets/top-news.css`（上書き）
- `include/top-news/top-news.php`（上書き）
- 版数 1.1.1 で CSS/JS キャッシュは自動更新。

## 4b. 不具合修正（v3.0.1 / 同日）

**症状（福元報告）**: v3 適用後、マウスホイール・カードドラッグは機能するが、**カードのクリックでリンク先へ遷移しなくなった**。

**原因**: `pointerdown` の時点で `track.setPointerCapture()` を呼んでいたため、ただのクリックでもポインタがトラックに捕捉され、直後の `click` イベントがリンク `<a>` ではなく**捕捉要素（track）へ再ターゲット**され、ネイティブのリンク遷移が発生しなくなっていた（ホイール・ドラッグは別経路のため正常に見えた）。

**修正**: `setPointerCapture` と `scroll-snap-type:none` / `is-grabbing` の付与を、**`pointermove` で 6px を超え「ドラッグ確定」した時のみ**に移動。プレーンクリックでは捕捉しない＝ `<a>` のネイティブ遷移が復活。ドラッグ時のみ捕捉＋ capture フェーズ `click` 抑止が働く。`endDrag` の `releasePointerCapture` も `moved` 時のみ実行。

- 変更ファイル: `top-news.js`（ドラッグ確定ロジック）／`top-news.php`（版数 1.1.1 → **1.1.2**）。
- `node --check` 通過。受け入れ基準 #3（ドラッグは遷移せず・クリックは遷移）を満たす実装に修正。要ステージング再確認。

## 5. ロールバック（v3分のみ）
- `top-news.js` / `top-news.css` / `top-news.php` を v2 コミットへ戻す（`git checkout <v2commit> -- <file>`）。
- もしくは: CSSの `proximity→mandatory`・`border-radius:5px→15px`・grab/drag系削除、JSの⑨⑩ブロック削除、版数 1.1.1→1.1.0。
