# 実装ログ：トップお知らせ横スクロール帯 v1

- 実施日: 2026-06-24
- 担当: Claude Code（Opus 4.8 / 1M context）
- 対象ブランチ: `feature/top-news-bar`（※後述「ブランチ・バージョン管理」参照）
- 対象SPEC: `_dev/specs/SPEC_top-news-bar_for-ClaudeCode_v1.md`
- 種別: フロント追加機能（URL変更なし・SEO移行に影響なし・完全に追加/撤去可能）

---

## 1. 変更ファイル一覧

### 新規（隔離フォルダ `wp-content/themes/main/include/top-news/`）
| ファイル | 役割 |
|---|---|
| `top-news/top-news.php` | ローダ。require + 画像サイズ `top-news-card` 登録 + フロント/管理 enqueue。 |
| `top-news/helpers.php` | 定数定義、ID取得（キュレーション＋自動補完）、Bogoロケール解決、描画関数 `jc_top_news_render()`。 |
| `top-news/admin.php` | 管理画面「トップお知らせ」（メニュー追加・候補/表示中の2カラムUI・保存処理 nonce/権限/サニタイズ）。 |
| `top-news/assets/top-news.css` | フロント帯スタイル（名前空間 `.top_news`、可視枚数CSS変数、scroll-snap、矢印、進捗バー）。 |
| `top-news/assets/top-news.js` | フロント帯挙動（バニラJS：矢印スクロール・進捗バー連動・端で矢印 disabled）。 |
| `top-news/assets/top-news-admin.css` | 管理画面スタイル（2カラム・行・サムネ・sortable placeholder）。 |
| `top-news/assets/top-news-admin.js` | 管理画面の追加/削除/並べ替え（jQuery UI Sortable）/絞り込み/submit時にID反映。 |

### 編集（最小・1行追記のみ）
| ファイル | 変更内容 |
|---|---|
| `wp-content/themes/main/functions.php` | 末尾（Bogo対応ブロックの直後）に `require_once .../include/top-news/top-news.php;` を追記。 |
| `include/index-content-ja.php` | hero `.mv` 直後に描画呼び出し1行を追記。 |
| `include/index-content-en.php` | 同上。 |
| `include/index-content-tw.php` | 同上。 |

---

## 2. partial 挿入位置（実際に挿入した箇所）

各 partial の hero `.mv` 閉じ `</div>` の直後に、次の1行を挿入：
```php
<?php if ( function_exists( 'jc_top_news_render' ) ) { jc_top_news_render(); } ?>
```

| ファイル | `.mv` 閉じ `</div>`（編集前の行） | 挿入直後にある要素 | 結果 |
|---|---|---|---|
| `index-content-ja.php` | 55行目 | 旧57行目 `<?php if (in_category('10th_anniversary'))` | 55行目の直後に挿入（`.infomartion` 条件分岐の手前） |
| `index-content-en.php` | 39行目 | 旧40行目 `<section class="content lineup">` | 39行目の直後に挿入（`.lineup` の手前） |
| `index-content-tw.php` | 41行目 | 旧42行目 `<section class="content lineup">` | 41行目の直後に挿入（`.lineup` の手前） |

いずれも SPEC §7-5 の行番号・位置基準と一致。

---

## 3. 実行したコマンド

- `find` でファイル構成確認。
- **`php -l`（lint）は実行できず**：このローカル環境に PHP CLI が存在しない（`php` / MAMP / Local いずれも未検出）。
- WordPress 稼働サーバーもこのフォルダ単体には無いため、ブラウザ実機確認も未実施。
- → 構文・PHP 7.0 互換は**手動レビューで確認**（下記 §5）。実機検証は福元環境（ステージング/本番テーマ反映先）で要実施。

---

## 4. 受け入れ基準（§10）の結果

凡例：✅=確認済 / ⚠️=コード上は満たすが実機未検証 / ❌=未達 / ⏳=要実機確認

| # | 項目 | 結果 | 備考 |
|---|---|---|---|
| 1 | hero直下・lineup手前に帯表示（ja/en/tw） | ⚠️ | 3 partial とも正位置に挿入済み。描画はコード上成立。実機表示は要確認。 |
| 2 | 管理画面で追加/削除・保存反映 | ⚠️ | admin.php 実装済み。保存→option更新→再描画はコード上成立。実機未検証。 |
| 3 | ドラッグ並べ替え→順序どおり表示 | ⚠️ | sortable + submit時ID反映 + `orderby=post__in`。実機未検証。 |
| 4 | 空なら最新自動表示／TARGET未満で補完 | ⚠️ | `jc_top_news_get_ids()` で実装。 |
| 5 | カードクリックで `/news/<slug>.html` へ | ⚠️ | `the_permalink()` 使用。既存パーマリンク設定に追従。 |
| 6 | サムネ `top-news-card`、無ければ noimage | ⚠️ | `img_noimage.svg` 実在を確認済み。サムネは要再生成（§運用メモ参照）。 |
| 7 | en/tw 翻訳切替・無ければjaフォールバック・空にしない | ⚠️ | `jc_top_news_resolve_for_locale()` + `function_exists` ガード。Bogo 3.5 の戻り値仕様は実機要確認（SPEC §12）。 |
| 8 | スマホ指スワイプ横スクロール | ⚠️ | ネイティブ overflow-x + scroll-snap。実機未検証。 |
| 9 | 矢印で1枚分スクロール・バー連動・端で無効化 | ⚠️ | top-news.js 実装済み。実機未検証。 |
| 10 | JS無効でも横スクロール機能 | ✅ | スクロールはCSSネイティブ。JSは矢印/バーのみ。設計上保証。 |
| 11 | 既存セクションに回帰なし | ⚠️ | 既存コードは無改変（追記のみ）。下部 `.news` 縦リスト等は残置。実機回帰確認推奨。 |
| 12 | CSS/JSはトップのみ／管理資産は当該ページのみ | ✅ | `is_front_page()||is_home()` ガード、admin hook に `jc-top-news` 判定。 |
| 13 | PHPエラー/Notice なし・PHP 7.0.33動作 | ⏳ | **`php -l`未実行（CLI不在）**。手動レビュー済（§5）。WP_DEBUG有効化での実機確認が必須。 |
| 14 | nonce・権限・サニタイズ・出力エスケープ | ✅ | `check_admin_referer` / `current_user_can('edit_posts')` / `absint`+カテゴリ検証 / `esc_*`。 |
| 15 | 撤去でクリーンに戻る | ✅ | フォルダ削除＋functions.php 1行＋partial 各1行＋option `jc_top_news` 削除（手順は§6）。 |

> 総括：**実装はSPEC通り完了。コードレベルは満たすが、実機（PHP 7.0.33 / WP 5.5.3 / 各ロケール / 各画面幅）での動作確認が未実施**。この環境に PHP・WPサーバーが無いため。福元環境での検証をお願いしたい。

---

## 5. 手動レビュー（PHP 7.0 互換チェック）

- アロー関数 `fn()` 不使用（admin.php の `$render_row` は**無名関数=クロージャ**で7.0可）。✅
- `str_contains` / `str_starts_with` 不使用（`strpos(...)===false` を使用）。✅
- typed properties・`??=` 不使用。`??` も未使用。✅
- 配列は `array()` 記法、`[]` リテラルは partial内の既存スタイルに合わせ未使用。✅
- `add_image_size` は `after_setup_theme` で登録。✅
- 出力は `esc_html` / `esc_url` / `esc_attr` 済み。✅

---

## 6. ロールバック手順（撤去）

```sh
# 1) 隔離フォルダ削除
rm -rf wp-content/themes/main/include/top-news

# 2) functions.php の追記1ブロック（3行）を削除
#    /* トップお知らせ横スクロール帯 ... require_once ... top-news.php;

# 3) partial の追記行を各1行削除
#    index-content-ja.php / -en.php / -tw.php の
#    <?php if ( function_exists( 'jc_top_news_render' ) ) { jc_top_news_render(); } ?>

# 4) DBオプション削除（WP-CLI or 管理）
#    wp option delete jc_top_news
```
撤去後、追加した画像サイズ `top-news-card` の中間ファイルが uploads に残る場合があるが、表示・動作に影響なし（任意でクリーンアップ）。

---

## 7. 既知の課題・TODO・福元への確認事項

1. **【要対応】ローカルにPHP/WP稼働環境が無く、実機検証（受け入れ基準 1〜9, 11, 13）が未実施**。ステージングか本番テーマ反映先で確認をお願いします。特に WP_DEBUG 有効化で Notice 確認。
2. **【完了】git 初期化＆コミット済み**。福元承認のうえ `git init` → main にベースライン取り込み → `feature/top-news-bar` で論理単位コミット（§8）。巨大バイナリ/バックアップ/秘密は `.gitignore` で除外（下記）。リモート未設定。
3. **【運用】帯用サムネ `top-news-card`（600×600 crop）は新規サイズ**。既存投稿の画像には Regenerate Thumbnails 等で再生成が必要な場合あり（`_dev/ops/top-news.md` 参照）。
4. **【調整】カードのアスペクト比/可視枚数**は CSS変数 `--tn-card` / `--tn-gap` で調整可能にしてある。WFと差があれば微調整可。
5. **【仕様確認】Bogo 3.5 の `bogo_get_post_translations()` 戻り値**が想定（locale キー配列・`->ID`）と一致するか実機確認。異なればフォールバック（ja表示）が効くことは保証済み。

---

## 8. ブランチ・バージョン管理

- `~/Desktop/WordPress` は当初 git 未初期化だったため福元に方針確認 →「**git init して分割コミット（フルリポジトリ）**」を選択。
- ただしフルツリーは約 **8GB**（`ai1wm-backups` 3.5G / theme `video` 491M / `uploads` 133M / `staging` 237M 等）。**コードのみ管理**となるよう、これら巨大バイナリ・バックアップ・秘密情報を `.gitignore` で除外（CLAUDE.md「巨大物・秘密を入れない」方針に合致）。
- `.gitignore` 主な除外: `wp-config.php` / `wp-content/ai1wm-backups/` / `wp-content/uploads/` / `wp-content/themes/main/video/` / `wp-content/wp-staging/` / `*.wpress` `*.zip` `*.sql` / `.DS_Store` 等。
- 手順: `git init`（既定ブランチ `main`）→ ベースライン取り込み（16,312ファイル）を main にコミット → `feature/top-news-bar` を作成し以下を論理単位でコミット。

| commit | 内容 |
|---|---|
| `1889d20` | (main) chore: import existing japancaviar.jp WordPress site (baseline) |
| `b8506a0` | feat(top-news): loader & image size registration |
| `51adcdf` | feat(top-news): data layer (curation+fill, Bogo resolve) & front render |
| `bace493` | feat(top-news): admin curation page (add/remove/sort, nonce+sanitize) |
| `59d2735` | feat(top-news): front & admin assets (vanilla JS scroller, admin sortable) |
| `aae18f8` | chore(top-news): wire functions.php & partials (ja/en/tw) |
| `64d978e` | docs(top-news): implementation log & ops memo |

- リモートは未設定（push していない）。git identity はローカル設定（user.email=fukumoto@japancaviar.jp）。
