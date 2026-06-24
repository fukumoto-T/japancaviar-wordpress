<div class="header__content">
    <div class="header__inner">
        <?php if(is_home()): ?><h1 class="header__logo"><?php else: ?><p class="header__logo"><?php endif; ?><a href="<?php echo home_url(); ?>/"><img src="<?php echo get_template_directory_uri(); ?>/images/common/logo_01.svg" alt="1983 JAPAN CAVIAR - 宮崎キャビア"></a><?php if(is_home()): ?></h1><?php else: ?></p><?php endif; ?>

        <div class="translate_menu"><dl class="gothic translate_menu__box"><dt><i class="ico-global"></i></dt><dd><?php echo do_shortcode( '[bogo]' ); ?></dd></dl></div>

        <button class="header__menu_btn">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
    <nav class="gnav gnav--pc">
        <?php get_template_part('include/gnav-item-en'); ?>
    </nav>
    <div class="visibility--m other_menu">
        <ul class="other_menu__box">
            <li class="gothic li--contact"><a href="<?php echo home_url(); ?>/inquiry/"><i class="ico-mail"></i>Contact Us</a></li>
        </ul>
    </div>
</div>
<nav class="gnav gnav--sp">
    <div class="gnav__inner">

        <?php get_template_part('include/gnav-item-en'); ?>

        <div class="hidden--m">
            <p class="gnav__contact"><a href="<?php echo home_url(); ?>/inquiry/"><i class="ico-mail"></i>Contact Us</a></p>
            <ul class="gothic gnav__etc">
                <li><a href="<?php echo home_url(); ?>/privacy/">Privacy Policy</a></li>
                <li><a href="<?php echo home_url(); ?>/law/">Specified Commercial Transaction Act</a></li>
            </ul>
        </div>
    </div>
</nav>