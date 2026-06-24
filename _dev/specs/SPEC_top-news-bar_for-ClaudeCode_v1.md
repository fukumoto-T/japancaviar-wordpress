# 実装SPEC：トップページ「お知らせ横スクロール帯」＋管理画面キュレーション v1

> 対象: `www.japancaviar.jp`（WordPress テーマ `main`）
> 宛先: Claude Code（実装担当）
> 作成: 2026-06-24 / 起案: BRUGA・福元
> ローカル作業フォルダ: `~/Desktop/WordPress`（このリポジトリのルート）
> 種別: フロント追加機能（**URL変更なし・SEO移行に影響なし・完全に追加/撤去可能**）

---

## 0. このSPECの読み方（Claude Code へ）

- 本書の §4〜§8 が実装要件。§9 が受け入れ基準（必ず全項目を満たす）。§10 が**作業ログをローカルに記録する手順**（必須）。
- §6〜§8 のコードは **リファレンス実装**。挙動が等価なら整理・改善して構わないが、**ファイル構成（§5）・オプションキー・class名・受け入れ基準は変更しないこと**。
- **実行環境は旧スタック**（WordPress 5.5.3 / PHP 7.0.33 / MariaDB 5.5.68 / 既定 jQuery 2.2.4）。**PHP 7.0 互換**で書くこと（アロー関数 `fn()`・`str_contains`・`str_starts_with`・typed properties・`??=` は使用禁止。`??` は可）。
- 不明点や前提が崩れた場合は**実装を止めて §10 のログに記録し、福元に確認**。勝手な仕様変更をしない。

---

## 1. 目的・背景

- トップの hero スライド直下に、**横スクロール可能な「お知らせ」帯**を新設する（完成イメージ＝福元作成のWF）。現状はhero直下がいきなり「ラインナップ」。
- この帯に出すお知らせを、**管理画面から「表示／非表示」と「並び順（固定）」で運用できる**ようにする。運用メンバー（非エンジニア）が迷わず操作できることを最優先。
- 近い将来 Shopify への一本化が予定されているため、本機能は**自己完結・撤去容易**に作る（§5）。

---

## 2. スコープ

### やること（IN）
1. トップ partial（ja/en/tw）の hero 直下に、お知らせ横スクロール帯を描画。
2. 帯の表示対象・並び順を管理する**専用管理画面**「トップお知らせ」。
3. 帯用の新画像サイズ登録（カードのサムネ）。
4. 帯のCSS・JS（横スクロール＋左下の矢印＋下部の進捗バー）。
5. 多言語（Bogo）対応：ja で1回キュレーション → en/tw は翻訳へ自動マッピング（§7-3）。

### やらないこと（OUT・v1）
- 既存の下部「お知らせ（縦リスト・最新3件）」セクション（partial 115行目〜の `.news`）の**変更・削除はしない**（残置）。
- お知らせ投稿そのものの新規CPT化・カテゴリ再設計・URL変更。
- 外部リンク型カード（一部のお知らせを外部URLへ飛ばす等）。v1はすべて当該投稿のパーマリンクへ。
- 言語ごとに別々のキュレーション（v1は ja 1回キュレーション運用）。

---

## 3. 確定した設計判断（福元承認済み）

| # | 論点 | 採用 |
|---|---|---|
| 1 | 管理UI方式 | **専用1画面で集中管理（B案）**。投稿編集画面にメタは足さない。表示対象＝1オプション（並び順つきID配列）に保存。ドラッグ並べ替え。 |
| 2 | 横スクロール機構 | **ネイティブ（CSS scroll-snap）＋自作の矢印＋進捗バー**（slick 流用はしない）。フロントJSは**バニラJS**（jQuery非依存）。 |
| 3 | 多言語 | **ja で1回キュレーション → en/tw は Bogo 翻訳へ自動マッピング**。翻訳が無ければ ja 記事をフォールバック表示。 |

その他の既定（指示なき場合の挙動）:
- 対象カテゴリ = `news`。
- カードのリンク先 = 当該投稿のパーマリンク（同タブ）。
- キュレーションが**空なら最新お知らせで自動表示**。**件数が目標未満なら最新で自動補完**（§7-2）。

---

## 4. 現状の事実（グラウンディング）

- トップの実体は `wp-content/themes/main/include/index-content-ja.php`（en/tw は `-en` / `-tw`）。`index.php` は `$locale` で振り分けるだけ。
- 並び順: `.mv`（hero, 4〜55行目）→ 条件付き `.infomartion`（10周年, 57〜95行目）→ `.lineup`（98行目）→ `.news` 縦リスト（115行目）→ `.history` → strength。
- **挿入位置 = `.mv` 閉じ `</div>`（55行目）の直後、`<?php if (in_category('10th_anniversary'))`（57行目）の直前。**
- 既存お知らせループ（参考）: `WP_Query(['category_name'=>'news', ...])`、サムネ `the_post_thumbnail('news-thumbnails')`（120×120）、無画像時 `images/common/img_noimage.svg`、日付 `get_post_time('Y/m/d')`。
- CSS規約: `html{font-size:62.5%}`（1rem=10px）、BEM風（`__`/`--`）、見出し明朝スタック、アクセント `#7a88a9`、境界 `#e4e4e4`、ブレークポイント 768/992/1200/1440。コンテンツ内側ラッパー `.content__inner`（`--m` / `--s` 変種あり）。
- JS規約: `common.js` に slick 初期化（`.mv_slide` 等）。新フロントJSは**別ファイル・バニラ**で追加。
- Bogo: 投稿は多言語化済み（`bogo_localizable_post_types` に product も追加済み）。

---

## 5. ファイル構成（自己完結・撤去容易）

新規コードは1フォルダに隔離する。撤去時は**フォルダ削除＋ functions.php の1行削除＋オプション削除**で完了。

```
wp-content/themes/main/
├─ functions.php                      # ★1行だけ追記（ローダ読み込み）
├─ include/
│   ├─ index-content-ja.php           # ★1行追記（描画呼び出し）
│   ├─ index-content-en.php           # ★1行追記（同上）
│   ├─ index-content-tw.php           # ★1行追記（同上）
│   └─ top-news/                      # ★新規フォルダ（本機能一式）
│       ├─ top-news.php               # ローダ：require + 画像サイズ + enqueue
│       ├─ admin.php                  # 管理画面「トップお知らせ」＋保存処理
│       ├─ helpers.php                # ID取得・Bogo解決・描画関数
│       └─ assets/
│           ├─ top-news.css           # フロント帯のスタイル
│           ├─ top-news.js            # フロント帯の挙動（バニラ）
│           ├─ top-news-admin.css     # 管理画面スタイル
│           └─ top-news-admin.js      # 管理画面の追加/削除/並べ替え
```

- オプションキー（DB）: **`jc_top_news`** … 値は表示順の投稿ID配列（例 `[1234, 1180, 1099]`）。
- 定数（helpers.php 冒頭）: `JC_TOP_NEWS_CATEGORY = 'news'`、`JC_TOP_NEWS_TARGET = 10`（帯に出す目標件数。補完の上限）、`JC_TOP_NEWS_IMAGE = 'top-news-card'`。

functions.php への追記（末尾でよい）:
```php
/* トップお知らせ横スクロール帯
------------------------------------------ */
require_once get_template_directory() . '/include/top-news/top-news.php';
```

---

## 6. ローダ・画像・enqueue（`include/top-news/top-news.php`）

```php
<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once __DIR__ . '/helpers.php';
if ( is_admin() ) {
    require_once __DIR__ . '/admin.php';
}

/* 帯カード用の画像サイズ（既存の正方形120pxとは別に大きめを用意） */
add_action( 'after_setup_theme', 'jc_top_news_image_size' );
function jc_top_news_image_size() {
    // 既定は 1:1。WFに合わせて福元が調整可。crop=true。
    add_image_size( 'top-news-card', 600, 600, true );
}

/* フロント資産（トップのみ） */
add_action( 'wp_enqueue_scripts', 'jc_top_news_front_assets' );
function jc_top_news_front_assets() {
    if ( ! ( is_front_page() || is_home() ) ) { return; }
    $base = get_template_directory_uri() . '/include/top-news/assets';
    wp_enqueue_style( 'jc-top-news', $base . '/top-news.css', array(), '1.0.0' );
    wp_enqueue_script( 'jc-top-news', $base . '/top-news.js', array(), '1.0.0', true );
}

/* 管理画面資産（当該ページのみ） */
add_action( 'admin_enqueue_scripts', 'jc_top_news_admin_assets' );
function jc_top_news_admin_assets( $hook ) {
    // 管理ページの hook 名は admin.php の add_menu_page の戻り値に依存。
    // 「toplevel_page_jc-top-news」を想定。実装時に正しい hook で判定すること。
    if ( strpos( $hook, 'jc-top-news' ) === false ) { return; }
    $base = get_template_directory_uri() . '/include/top-news/assets';
    wp_enqueue_style( 'jc-top-news-admin', $base . '/top-news-admin.css', array(), '1.0.0' );
    wp_enqueue_script( 'jquery-ui-sortable' ); // WP同梱
    wp_enqueue_script( 'jc-top-news-admin', $base . '/top-news-admin.js', array( 'jquery', 'jquery-ui-sortable' ), '1.0.0', true );
}
```

> 注: トップが「最新の投稿」表示か「固定ページ」かで `is_front_page()` の判定が変わる。両対応のため `is_front_page() || is_home()` とする。実装時に実機で発火を確認（§9）。

---

## 7. データ層・描画（`include/top-news/helpers.php`）

### 7-1. 定数
```php
<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! defined( 'JC_TOP_NEWS_CATEGORY' ) ) define( 'JC_TOP_NEWS_CATEGORY', 'news' );
if ( ! defined( 'JC_TOP_NEWS_TARGET' ) )   define( 'JC_TOP_NEWS_TARGET', 10 );
if ( ! defined( 'JC_TOP_NEWS_IMAGE' ) )    define( 'JC_TOP_NEWS_IMAGE', 'top-news-card' );
```

### 7-2. 表示するID配列を決める（キュレーション＋自動補完）
- オプション `jc_top_news` の順序を**最優先**（＝固定順）。
- 件数が `JC_TOP_NEWS_TARGET` 未満なら、**まだ含まれていない最新のお知らせ**を新しい順に補完。
- オプションが空なら、結果的に「最新 TARGET 件」になる。

```php
function jc_top_news_get_ids() {
    $curated = get_option( 'jc_top_news', array() );
    if ( ! is_array( $curated ) ) { $curated = array(); }
    $curated = array_values( array_filter( array_map( 'absint', $curated ) ) );

    $ids = array();
    foreach ( $curated as $id ) {
        $p = get_post( $id );
        if ( $p && $p->post_status === 'publish' && has_category( JC_TOP_NEWS_CATEGORY, $p ) ) {
            $ids[] = (int) $id;
        }
    }
    $ids = array_values( array_unique( $ids ) );

    $need = JC_TOP_NEWS_TARGET - count( $ids );
    if ( $need > 0 ) {
        $fill = get_posts( array(
            'category_name'    => JC_TOP_NEWS_CATEGORY,
            'posts_per_page'   => $need,
            'post__not_in'     => $ids ? $ids : array( 0 ),
            'orderby'          => 'date',
            'order'            => 'DESC',
            'no_found_rows'    => true,
            'fields'           => 'ids',
            'suppress_filters' => false,
        ) );
        $ids = array_merge( $ids, array_map( 'intval', $fill ) );
    }
    return $ids;
}
```

### 7-3. 現在ロケールへの解決（Bogo）
- ja（既定ロケール）はそのまま。
- en/tw は各IDの翻訳に差し替え。翻訳が無ければ**元（ja）記事をフォールバック表示**（帯を空にしない）。
- `bogo_get_post_translations()` が無い環境では素通り（ja のまま）。

```php
function jc_top_news_resolve_for_locale( $ids ) {
    $locale = get_locale();
    if ( $locale === 'ja' || ! function_exists( 'bogo_get_post_translations' ) ) {
        return $ids;
    }
    $resolved = array();
    foreach ( $ids as $id ) {
        $translations = bogo_get_post_translations( $id ); // array keyed by locale
        if ( is_array( $translations ) && isset( $translations[ $locale ] ) && ! empty( $translations[ $locale ]->ID ) ) {
            $resolved[] = (int) $translations[ $locale ]->ID;
        } else {
            $resolved[] = (int) $id; // フォールバック：元記事
        }
    }
    return $resolved;
}
```

### 7-4. 描画関数（partial から呼ぶ唯一の入口）
- マークアップは **新名前空間 `.top_news`**（既存 `.news_list` と衝突させない）。
- 1枚 = `a > figure(img) + time + h3`。サムネは `top-news-card`、無ければ既存 noimage。
- アイテムが0件なら**何も出力しない**。

```php
function jc_top_news_render() {
    $ids = jc_top_news_resolve_for_locale( jc_top_news_get_ids() );
    if ( empty( $ids ) ) { return; }

    $q = new WP_Query( array(
        'post_type'      => 'post',
        'post__in'       => $ids,
        'orderby'        => 'post__in', // 並び順を厳守
        'posts_per_page' => count( $ids ),
        'no_found_rows'  => true,
        'ignore_sticky_posts' => true,
    ) );
    if ( ! $q->have_posts() ) { wp_reset_postdata(); return; }

    $noimg = get_template_directory_uri() . '/images/common/img_noimage.svg';
    ?>
    <section class="content top_news" aria-label="お知らせ">
        <div class="content__inner content__inner--m">
            <div class="top_news__head">
                <h2 class="ttl ttl_primary"><span>お知らせ</span></h2>
            </div>

            <div class="top_news__viewport">
                <ul class="top_news__track">
                    <?php while ( $q->have_posts() ) : $q->the_post(); ?>
                    <li class="top_news__card">
                        <a href="<?php the_permalink(); ?>">
                            <figure class="top_news__thumb">
                                <?php if ( has_post_thumbnail() ) {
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
                <div class="top_news__bar" aria-hidden="true">
                    <span class="top_news__bar_thumb"></span>
                </div>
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

### 7-5. partial への差し込み（ja/en/tw 共通・同じ1行）
各 partial の **hero `.mv` 閉じ `</div>` の直後**に、次の1行を挿入する：
```php
        <?php if ( function_exists( 'jc_top_news_render' ) ) { jc_top_news_render(); } ?>
```

**挿入位置（行レベル確定・取得時点のソース基準）**:

| ファイル | `.mv` 閉じ `</div>` | 挿入直後にある要素 | 挿入位置 |
|---|---|---|---|
| `index-content-ja.php` | 55行目 | 57行目 `<?php if (in_category('10th_anniversary'))` | **55行目の直後・57行目の手前** |
| `index-content-en.php` | 39行目 | 40行目 `<section class="content lineup">` | **39行目の直後・40行目の手前** |
| `index-content-tw.php` | 41行目 | 42行目 `<section class="content lineup">` | **41行目の直後・42行目の手前** |

> 行番号は取得時点のソース基準。ズレた場合は **「`.mv` セクションの閉じ `</div>` の直後・最初のコンテンツセクション（ja は `.infomartion` 条件分岐 / en・tw は `.lineup`）の直前」** という位置基準を優先すること。

> **重要（多言語）**: **en / tw の partial には既存のお知らせセクションが無い**（下部の縦リスト `.news` は ja のみ）。したがって en/tw では本帯が**唯一のお知らせ表示**になる。§7-3 の Bogo フォールバック（翻訳が無ければ ja 記事を表示）を必ず効かせ、**en/tw で帯が空になることを防ぐ**こと。

---

## 8. 管理画面（`include/top-news/admin.php`）

### 8-1. 仕様
- メニュー: トップレベル「**トップお知らせ**」（dashicon `dashicons-megaphone` 推奨）。権限 `edit_posts`（運用メンバー＝編集者が使える）。
- 画面構成（2カラム）:
  - 左「**候補**」: 最新のお知らせ（`news` カテゴリ）を最大50件、サムネ＋日付＋タイトルで一覧。各行に「追加」ボタン。上部にテキスト絞り込みボックス（クライアント側フィルタ）。
  - 右「**表示中（ドラッグで並び替え）**」: 現在の `jc_top_news` を順序どおり表示。各行に「削除」＋ドラッグハンドル。`jQuery UI Sortable` で並び替え。
- 保存: 自ページへ POST。**nonce 検証＋権限チェック＋サニタイズ**後に `update_option`。
- サニタイズ: カンマ区切りの hidden を受け、`absint` → 公開済み＆`news` カテゴリの投稿のみ採用 → `array_unique` → 再index。
- 保存後は `admin_notice` で完了表示。

### 8-2. リファレンス実装
```php
<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', 'jc_top_news_admin_menu' );
function jc_top_news_admin_menu() {
    add_menu_page(
        'トップお知らせ', 'トップお知らせ', 'edit_posts',
        'jc-top-news', 'jc_top_news_admin_page', 'dashicons-megaphone', 26
    );
}

function jc_top_news_admin_page() {
    if ( ! current_user_can( 'edit_posts' ) ) { wp_die( '権限がありません。' ); }

    // 保存
    if ( isset( $_POST['jc_top_news_submit'] ) ) {
        check_admin_referer( 'jc_top_news_save', 'jc_top_news_nonce' );
        $raw = isset( $_POST['jc_top_news_ids'] ) ? wp_unslash( $_POST['jc_top_news_ids'] ) : '';
        $ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
        $clean = array();
        foreach ( $ids as $id ) {
            $p = get_post( $id );
            if ( $p && $p->post_status === 'publish' && has_category( JC_TOP_NEWS_CATEGORY, $p ) ) {
                $clean[] = (int) $id;
            }
        }
        $clean = array_values( array_unique( $clean ) );
        update_option( 'jc_top_news', $clean );
        echo '<div class="notice notice-success is-dismissible"><p>保存しました。</p></div>';
    }

    $selected_ids = get_option( 'jc_top_news', array() );
    if ( ! is_array( $selected_ids ) ) { $selected_ids = array(); }
    $selected_ids = array_values( array_filter( array_map( 'absint', $selected_ids ) ) );

    // 候補（最新50・newsカテゴリ）
    $candidates = get_posts( array(
        'category_name'  => JC_TOP_NEWS_CATEGORY,
        'posts_per_page' => 50,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ) );

    // 表示中（順序どおり）。get_posts は順序保持しないため post__in + orderby
    $selected_posts = array();
    if ( $selected_ids ) {
        $selected_posts = get_posts( array(
            'post__in'       => $selected_ids,
            'orderby'        => 'post__in',
            'posts_per_page' => count( $selected_ids ),
            'no_found_rows'  => true,
        ) );
    }

    $render_row = function( $post, $context ) {
        $thumb = get_the_post_thumbnail( $post->ID, array( 48, 48 ) );
        if ( ! $thumb ) { $thumb = '<span class="jc-tn-noimg"></span>'; }
        $btn = ( $context === 'cand' )
            ? '<button type="button" class="button jc-tn-add">追加</button>'
            : '<button type="button" class="button jc-tn-remove">削除</button>';
        printf(
            '<li class="jc-tn-item" data-id="%d"><span class="jc-tn-thumb">%s</span><span class="jc-tn-meta"><span class="jc-tn-date">%s</span><span class="jc-tn-title">%s</span></span>%s</li>',
            (int) $post->ID,
            $thumb,
            esc_html( get_post_time( 'Y/m/d', false, $post ) ),
            esc_html( get_the_title( $post ) ),
            $btn
        );
    };
    ?>
    <div class="wrap jc-tn-wrap">
        <h1>トップお知らせ（横スクロール帯）</h1>
        <p>トップの「お知らせ」帯に出す記事を選び、ドラッグで順番を固定できます。空のままだと最新のお知らせが自動表示されます（目標 <?php echo (int) JC_TOP_NEWS_TARGET; ?> 件まで自動補完）。</p>

        <form method="post">
            <?php wp_nonce_field( 'jc_top_news_save', 'jc_top_news_nonce' ); ?>
            <input type="hidden" name="jc_top_news_ids" id="jc_top_news_ids"
                   value="<?php echo esc_attr( implode( ',', $selected_ids ) ); ?>">

            <div class="jc-tn-cols">
                <div class="jc-tn-col">
                    <h2>候補（最新のお知らせ）</h2>
                    <input type="text" class="jc-tn-filter regular-text" placeholder="タイトルで絞り込み">
                    <ul class="jc-tn-list jc-tn-candidates">
                        <?php foreach ( $candidates as $post ) { $render_row( $post, 'cand' ); } ?>
                    </ul>
                </div>
                <div class="jc-tn-col">
                    <h2>表示中（ドラッグで並び替え）</h2>
                    <ul class="jc-tn-list jc-tn-selected">
                        <?php foreach ( $selected_posts as $post ) { $render_row( $post, 'sel' ); } ?>
                    </ul>
                </div>
            </div>

            <p><button type="submit" name="jc_top_news_submit" class="button button-primary">保存する</button></p>
        </form>
    </div>
    <?php
}
```
> PHP 7.0 注意: 上記の無名関数 `$render_row` は7.0で動作（クロージャは可）。アロー関数は不可なので使っていない。

### 8-3. 管理JS（`assets/top-news-admin.js`）の要件
- 「追加」: その行を候補から消し、表示中リスト末尾へ移動（ボタンは「削除」に変える）。
- 「削除」: 表示中から消し、候補リストへ戻す（任意。最低限、表示中から消えればよい）。
- 表示中リストは `sortable()` で並び替え可能。
- 候補フィルタ: 入力文字でタイトル部分一致の行のみ表示。
- **保存直前（submit時）に、表示中リストの `data-id` を上から順に集めて `#jc_top_news_ids` にカンマ区切りで反映**。
- 既存テーマJSへ影響を与えない（このページ限定読み込み）。

参考スケルトン:
```js
jQuery(function ($) {
  var $sel = $('.jc-tn-selected');
  $sel.sortable({ items: '> li', cursor: 'move' });

  $(document).on('click', '.jc-tn-add', function () {
    var $li = $(this).closest('.jc-tn-item');
    $(this).removeClass('jc-tn-add').addClass('jc-tn-remove').text('削除');
    $sel.append($li);
  });
  $(document).on('click', '.jc-tn-remove', function () {
    var $li = $(this).closest('.jc-tn-item');
    $(this).removeClass('jc-tn-remove').addClass('jc-tn-add').text('追加');
    $('.jc-tn-candidates').prepend($li);
  });
  $('.jc-tn-filter').on('input', function () {
    var q = $(this).val().toLowerCase();
    $('.jc-tn-candidates .jc-tn-item').each(function () {
      var t = $(this).find('.jc-tn-title').text().toLowerCase();
      $(this).toggle(t.indexOf(q) !== -1);
    });
  });
  $('form').on('submit', function () {
    var ids = $sel.find('.jc-tn-item').map(function () {
      return $(this).data('id');
    }).get();
    $('#jc_top_news_ids').val(ids.join(','));
  });
});
```

---

## 9. フロントCSS / JS の要件

### 9-1. CSS（`assets/top-news.css`）
- 名前空間は `.top_news`。テーマのトークンを使用（1rem=10px、アクセント `#7a88a9`、境界 `#e4e4e4`、見出しは既存 `.ttl_primary` を流用、明朝はカードタイトルに既存スタックを適用）。
- `.top_news__track` … `display:flex; overflow-x:auto; scroll-snap-type:x mandatory; -webkit-overflow-scrolling:touch;` ネイティブのスクロールバーは隠す（`scrollbar-width:none;` ＋ `::-webkit-scrollbar{display:none}`）。
- `.top_news__card` … `scroll-snap-align:start; flex:0 0 auto;` 幅は**レスポンシブで可視枚数を制御**：
  - スマホ（〜767）: 約 78%（次カードが少し覗く）
  - タブレット（768〜991）: 約 1/3
  - デスクトップ（992〜）: 約 1/5（WFと同等。1200+ も 1/5 目安）
  - カード間 gap は 16〜24px 目安。
- `.top_news__thumb img` … `width:100%; aspect-ratio:1/1; object-fit:cover;`（`aspect-ratio` 非対応の旧ブラウザ向けにパディングハック等のフォールバックを入れてよい）。
- `.top_news__date` … 小さめ（1.1〜1.2rem）、`.top_news__ttl` … 明朝・1.4〜1.6rem・**最大3行で省略**（`-webkit-line-clamp:3`）。
- `.top_news__controls` … WF同様に**左下**へ矢印、その右に進捗バー。
  - `.top_news__arrow` … 円/線のシンプルな ◀ ▶（既存トーンに合わせ細線・モノトーン）。`:disabled` で薄く。
  - `.top_news__bar` … 細いトラック（`#e4e4e4`）、`.top_news__bar_thumb` は `#7a88a9`、幅と位置をJSで更新。
- **JS無効でも横スクロール自体は機能する**こと（矢印・バーが動かないだけ）。

### 9-2. JS（`assets/top-news.js`・バニラ）
要件:
- `.top_news__viewport` 内の `.top_news__track` を取得（無ければ何もしない）。
- 矢印 prev/next: `track.scrollBy({left: ±step, behavior:'smooth'})`。step はカード1枚分（先頭カードの `offsetWidth + gap`）。
- 進捗バー: スクロール/リサイズで
  - thumb 幅 = `clientWidth / scrollWidth * トラック幅`
  - thumb 位置 = `scrollLeft / (scrollWidth - clientWidth) * (トラック幅 - thumb幅)`
- 端で矢印を `disabled`（任意）。
- `passive` リスナ・`requestAnimationFrame` で軽量に。
- 複数帯が将来増えても動くよう、要素ごとに初期化（`querySelectorAll('.top_news')` をループ）。

参考スケルトン:
```js
(function () {
  function init(root) {
    var track = root.querySelector('.top_news__track');
    var prev  = root.querySelector('.top_news__arrow--prev');
    var next  = root.querySelector('.top_news__arrow--next');
    var bar   = root.querySelector('.top_news__bar');
    var thumb = root.querySelector('.top_news__bar_thumb');
    if (!track) return;

    function step() {
      var card = track.querySelector('.top_news__card');
      if (!card) return track.clientWidth * 0.8;
      var gap = parseInt(getComputedStyle(track).columnGap || getComputedStyle(track).gap || 16, 10) || 16;
      return card.offsetWidth + gap;
    }
    function update() {
      if (bar && thumb) {
        var max = track.scrollWidth - track.clientWidth;
        var barW = bar.clientWidth;
        var w = max <= 0 ? barW : Math.max(24, barW * (track.clientWidth / track.scrollWidth));
        var x = max <= 0 ? 0 : (track.scrollLeft / max) * (barW - w);
        thumb.style.width = w + 'px';
        thumb.style.transform = 'translateX(' + x + 'px)';
      }
      if (prev) prev.disabled = track.scrollLeft <= 1;
      if (next) next.disabled = track.scrollLeft >= (track.scrollWidth - track.clientWidth - 1);
    }
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left:  step(), behavior: 'smooth' }); });

    var ticking = false;
    track.addEventListener('scroll', function () {
      if (!ticking) { window.requestAnimationFrame(function () { update(); ticking = false; }); ticking = true; }
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
  }
  document.addEventListener('DOMContentLoaded', function () {
    var roots = document.querySelectorAll('.top_news');
    for (var i = 0; i < roots.length; i++) { init(roots[i]); }
  });
})();
```

---

## 10. 受け入れ基準（このチェックを全て満たすこと）

機能:
1. [ ] トップの **hero 直下・ラインナップの手前** にお知らせ帯が表示される（ja/en/tw すべて）。
2. [ ] 管理画面「トップお知らせ」で記事を**追加/削除**でき、保存が反映される。
3. [ ] 表示中リストを**ドラッグで並べ替え**でき、保存後に**その順序どおり**帯に出る。
4. [ ] 表示中が空のとき、最新のお知らせが自動表示される。件数が `JC_TOP_NEWS_TARGET` 未満のとき最新で補完される。
5. [ ] カードのクリックで当該投稿（`/news/<slug>.html`）へ遷移する。
6. [ ] サムネは `top-news-card`、無い場合は既存 noimage が出る。
7. [ ] en/tw で、翻訳がある記事は翻訳版に切り替わる。無い記事は ja でフォールバック表示され、**帯が空にならない**。

挙動・品質:
8. [ ] スマホで指スワイプ横スクロールができる（モバイル77%前提）。
9. [ ] 矢印で1枚分スムーズスクロールし、進捗バーが連動する。端で矢印が無効化される。
10. [ ] **JSを無効化しても**横スクロール自体は機能する（矢印・バーのみ不動）。
11. [ ] 既存セクション（hero / lineup / 下部news縦リスト / history / strength）の表示・挙動に**回帰がない**。
12. [ ] 新CSS/JSは**トップのみ**読み込まれ、他ページに影響しない。管理資産は当該管理ページのみ。
13. [ ] PHPエラー/Notice が出ない（`WP_DEBUG` を一時有効化して確認）。PHP 7.0.33 で動作。
14. [ ] 保存処理に nonce・権限チェック・サニタイズが入っている。出力は `esc_*` 済み。

撤去性:
15. [ ] `include/top-news/` 削除＋functions.php の1行削除＋オプション `jc_top_news` 削除で、副作用なく元に戻る（partial の1行は別途削除）。

---

## 11. 実装ログ・記録手順（ローカルPCへ記録。必須）

Claude Code は実装の過程と結果を `~/Desktop/WordPress` 配下に記録すること。

### 11-1. ブランチ・コミット
- 作業ブランチ: `feature/top-news-bar`
- コミットは論理単位で分割（例: `feat(top-news): loader & image size` / `feat(top-news): admin curation page` / `feat(top-news): front render & assets` / `chore(top-news): wire partials`）。

### 11-2. ログファイル
- 置き場所: `~/Desktop/WordPress/_dev/implementation-logs/2026-06-24_top-news-bar.md`
- 記載項目（最低限）:
  - 実施日時・担当（Claude Code バージョン）・対象ブランチ/コミットハッシュ
  - **変更ファイル一覧**（新規/編集の別、各ファイルの役割）
  - **partial 挿入位置**（ja/en/tw それぞれ実際に挿入した行）
  - 実行したコマンド（例: サムネ再生成手順、lint、ローカル確認URL）
  - **受け入れ基準（§10）の結果**（各項目 ✅/⚠️/❌ と備考）
  - 確認に使った環境（ブラウザ、画面幅、デバイス）／スクリーンショットの保存パス
  - 既知の課題・TODO・福元への確認事項
  - ロールバック手順（§10-15 の具体コマンド）
- スクショ保存先: `~/Desktop/WordPress/_dev/implementation-logs/assets/2026-06-24/`

### 11-3. 運用メモ（別ファイル `_dev/ops/top-news.md`）
- 運用メンバー向けに、管理画面「トップお知らせ」の使い方（追加/削除/並べ替え/保存、空時の自動表示、目標件数）を3〜5行で記載。
- **重要な運用注意**: 新しいお知らせ投稿に帯用サムネを効かせるには、画像サイズ追加後に既存画像へ **サムネ再生成（Regenerate Thumbnails 等）** が必要な場合がある旨を明記。

---

## 12. 注意・既知の論点（実装前に頭出し）

- **トップが `is_front_page()` か `is_home()` か**は設定依存。enqueue は両対応済みだが実機で発火確認（§9-12）。
- **カードのアスペクト比/可視枚数**は §9-1 を既定とし、WFと差があれば福元が微調整（CSS変数化しておくと楽）。
- **Bogo の翻訳取得API**（`bogo_get_post_translations`）の戻り値仕様は環境のBogo 3.5 で要確認。想定と異なる場合はログに記録のうえ、`function_exists` ガードで ja フォールバックを死守。
- **下部の既存お知らせ（縦リスト）との重複感**：縦リスト `.news` は **ja のみ**に存在（en/tw には無い）。v1は ja の縦リストを残置。将来「帯に一本化」する場合は別タスク。
- 本機能は**追加のみ・URL不変**のため、進行中の Shopify 一本化／URL移行設計とは独立して進められる。
