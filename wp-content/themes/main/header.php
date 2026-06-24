<!DOCTYPE html>
<html lang="<?php bloginfo('language'); ?>" class="<?php bloginfo('language'); ?>">
<head>
<?php if(get_field('product-test-tag')): ?>
<?php the_field('product-test-tag'); ?>
<?php endif; ?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MCWD36L');</script>
<!-- End Google Tag Manager -->

<title>タイトルタイトル | サイト名</title>
<script type="text/javascript" src="//webfonts.xserver.jp/js/xserver.js"></script>
<link href="https://fonts.googleapis.com/css?family=Maven+Pro:400,500,700" rel="stylesheet">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/ress.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/fox.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/slick.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">
<?php if ( is_home() ): ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/top.css?v=1.0.3">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/about.css?v=1.1.1">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/custom.css">
<?php else: ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/page.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/validationEngine.jquery.css">
<?php endif; ?>
<?php if( get_field('page-css')): /* 固定ページ個別css */ ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/<?php the_field('page-css'); ?>.css">
<?php endif; ?>
<?php if( get_post_type()=='product' ): /* ラインナップ */ ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/product.css?202112170943">
<meta name="description"  content="ジャパンキャビア株式会社が提供する「宮崎キャビア1983」は、生産量日本一を誇る宮崎県産チョウザメの本格熟成国産キャビアです。岩塩のみで薄く味付けし、キャビア本来の味をそのままお愉しみいただけます。キャビアの味を深める商品も多数ご用意しております。" />
<meta name="keywords"  content="キャビア,CAVIAR,宮崎キャビア,国産,熟成,宮崎県,チョウザメ,JAPAN CAVIAR,ジャパンキャビア株式会社" />

<?php elseif( is_archive() || is_single() ): /* お知らせ */ ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/news.css">
<meta name="description"  content="ジャパンキャビア株式会社は「日本のキャビアを世界へ」というコンセプトをもとに1983年から研究を重ね、今では多くのイベント、メディアに出演させていただいています。世界に向けて国産「宮崎キャビア1983」の情報を発信しています。" />
<meta name="keywords"  content="キャビア,CAVIAR,宮崎キャビア,国産,熟成,宮崎県,チョウザメ,JAPAN CAVIAR,ジャパンキャビア株式会社" />
<?php endif; ?>


<?php wp_head(); ?>
	
<!--20230911-->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XGZD4QF1ZY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-XGZD4QF1ZY');
</script>
	
	
	
</head>

<?php
$page = get_post( get_the_ID() );
// 現在表示しているページの投稿IDから投稿情報を取得

$slug = $page->post_name;
// 投稿のスラッグを取得

$locale = get_locale();
// Bogo（翻訳）で言語によって条件分岐させるためのコード
?>

<?php if(is_home()): ?><body class="home"><?php elseif(is_page()): ?><body class="page <?php echo $slug; ?>"><?php elseif(is_404()): ?><body class="page notfound"><?php elseif(get_post_type()=='product'): ?><body class="page product"><?php elseif( is_archive() || is_single() ): ?><body class="page news"><?php else: ?><body class="page"><?php endif; ?>




	
	
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MCWD36L"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header id="hd_fixed" class="header">

	<?php if($locale == 'zh_TW'): ?>
		<?php get_template_part('include/header-content-tw'); ?>
	<?php elseif($locale == 'en_US'): ?>
		<?php get_template_part('include/header-content-en'); ?>
	<?php else: ?>
		<?php get_template_part('include/header-content-ja'); ?>
	<?php endif; ?>

</header>
