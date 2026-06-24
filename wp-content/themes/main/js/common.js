/* 高さ揃える
------------------------------------------------*/
$(function() {
	$('.match-height > li').matchHeight();
});

$(function() {
	$('.match-height-item').matchHeight();
});


/* ヘッダメニュー
-------------------------------------------------------- */
$(function(){
	$(".header__menu_btn").click(function(){
		$('body').toggleClass('open');
		return false;
	});
});

/* ウィンドウ幅768px未満のみ */
jQuery(function($) {
	var w = getW();
	var x = 768;

	function getW (){
		return $(window).width();
	}
	$(function(){
		$(".gnav a").on("click", function() {
			w = getW();
			if (w < x) {
				$(".header").removeClass('open');
			}
		});
	});
});

/* 階層があるとき */
$(function(){
	var gnavChild = $('.gnav__child');

	$(gnavChild).before('<button class="gnav__child_btn"></button>');

	$('.gnav__child_btn').on('click', function() {
		$(this).next().slideToggle();
		$(this).parent('li').toggleClass('gnav_active');
	});
});


/*  ヘッダーを固定
-------------------------------------------------------- */
jQuery(function($) {
    var nav    = $('#hd_fixed'),
    offset = nav.offset();

  $(window).scroll(function () {
    if($(window).scrollTop() > offset.top) {
      nav.addClass('fixed');
    } else {
      nav.removeClass('fixed');
    }
  });
});


/* 翻訳メニュー
-------------------------------------------------------- */
$(function(){
	var w = getW();
	var x = 992;

	function getW (){
		return $(window).width();
	}

	// 768px未満のみアコーディオン
	$(function(){
		$(".translate_menu__btn").on("click", function() {
			w = getW();
			if (w < x) {
				$("body").toggleClass("open-translate");
				$(".translate_menu__box").toggleClass("active");//追加部分
			}
		});
	});
});


/* 翻訳機能表示時にヘッダーをずらす
-------------------------------------------------------- */
$(function(){
    $(document).on("change",".goog-te-combo",function(){
           $(".translate_menu__box").removeClass("active");
           $("body").removeClass("open-translate");
    })
});


/* フッター、サイド固定メニュー
-------------------------------------------------------- */
$(function($) {
	var nav    = $('#side_menu');

	$(window).scroll(function () {
			if($(window).scrollTop() > 150) {
				nav.addClass('fixed').fadeIn();
			} else {
				nav.fadeOut();
			}
	});
});


/* アコーディオン
-------------------------------------------------- */
$(function(){
	$(".accordion>dt").on("click", function() {
		$(this).next().slideToggle();
		$(this).toggleClass("active");//追加部分
	});
});

/* ウィンドウ幅768px未満のみ */
$(function(){
	var w = getW();
	var x = 768;

	function getW (){
		return $(window).width();
	}

	// 768px未満のみアコーディオン
	$(function(){
		$(".accordion--sp>dt").on("click", function() {
			w = getW();
			if (w < x) {
				$(this).next().slideToggle();
				$(this).toggleClass("active");//追加部分
			}
		});
	});
});


/* タブ切り替え
-------------------------------------------------- */
$(function() {
	$('.tab li').click(function() {
		var index = $('.tab li').index(this);
		$('.tabcontent .tabbox').css('display','none');
		$('.tabcontent .tabbox').eq(index).css('display','block');
		$('.tab li').removeClass('select');
		$(this).addClass('select')
	});
});

/* 開閉パネル
-------------------------------------------------------- */
$(function() {
	$('.toggle_box__more').on('click', function() {
		if( $(this).children().is('.open') ) {
			$(this).html('<p class="close">閉じる</p>').addClass('toggle_box__close');
			$(this).parent().removeClass('slide-up').addClass('slide-down');
		} else {
			$(this).html('<p class="open">もっと見る</p>').removeClass('toggle_box__close');
			$(this).parent().removeClass('slide-down').addClass('slide-up');
		}
	});
});

/* 開閉パネル
-------------------------------------------------------- */

$(function(){
	var w = getW();
	var x = 768;

	function getW (){
		return $(window).width();
	}

	$(function(){
	    $('.slide__more').each(function(){ /* 隠したい要素に、指定したclassをあてる。 */
	    	w = getW();
	        var $ele = $(this);

	        if (w < x) {
		        $ele.prepend('<div class="en slide__more_btn open">OPEN</div>');
		        $ele.append('<div class="en slide__more_btn close">CLOSE</div>');
		        $ele.find('.open').nextAll().hide();
		        $ele.find('.open').click(function(){
		            $ele.find('.open').hide();
		            $ele.find('.open').nextAll().slideDown();
		            return false;
		        });
		         $ele.find('.close').click(function(){
		            $ele.find('.open').nextAll().slideUp(function() {
		                $ele.find('.open').show();
		            });
		            return false;
		        });
	        }
	    });
	});
});


/*  ページトップ
-------------------------------------------------------- */
$(function() {
	var topBtn = $('.page_top');
	// topBtn.hide();
	//スクロールが100に達したらボタン表示
	// $(window).scroll(function () {
	//     if ($(this).scrollTop() > 100) {
	//         topBtn.fadeIn();
	//     } else {
	//         topBtn.fadeOut();
	//     }
	// });
	//スクロールしてトップ
	topBtn.click(function () {
	    $('body,html').animate({
	        scrollTop: 0
	    }, 500);
	    return false;
	});
});


/* ウィンドウ幅で画像を切り替え
-------------------------------------------------------- */
$(function () {
	var $setElem = $('.img-switch'),
		pcName = '_pc',
		spName = '_sp',
		replaceWidth = 768;

		$setElem.each(function () {
			var $this = $(this);

			function imgSize() {
				var windowWidth = parseInt(window.innerWidth);
				if (windowWidth >= replaceWidth) {
					$this.attr('src', $this.attr('src').replace(spName, pcName)).css({
						visibility: 'visible', display: 'inline-block'
					});
				} else if (windowWidth < replaceWidth) {
					$this.attr('src', $this.attr('src').replace(pcName, spName)).css({
						visibility: 'visible', display: 'inline-block'
					});
				}
			}
			$(window).resize(function () {
				imgSize();
			});
			imgSize();
		});
	$('.img-switch').hide();
});
$(window).load(function(){
	$('.img-switch').show();
});



/*  スムーズスクロール（ヘッダー固定時）
-------------------------------------------------------- */
$(window).load(function(){
    function pagelink(heightnum){

        var headerHight = heightnum; //ヘッダーの高さ

        $('a[href^="#"]').click(function(){
            var href= $(this).attr("href");
            var target = $(href == "#" || href == "" ? 'html' : href);
            var position = target.offset().top-headerHight;
            $("html, body").animate({scrollTop:position}, 400, "linear");
            return false;
        })

        /* 別ページ遷移時 */
        var url = $(location).attr("href");
        if (url.indexOf("?id=") == -1) {

        }else{
            var url_sp = url.split("?id=");
            var hash     = "#" + url_sp[url_sp.length - 1];
            var target2        = $(hash);
            var position2        = target2.offset().top-headerHight;
            $("html, body").animate({scrollTop:position2}, 400, "linear");
            }
    }
    pagelink(140);//ヘッダーの高さを入れる

});


/* telタグをPCでは無効に
-------------------------------------------------------- */
jQuery(function($) {
    if (!isPhone())
        return;

    $('[data-action=call]').each(function() {
        var $ele = $(this);
        $ele.wrap('<a href="tel:' + $ele.data('tel') + '" class="tel_link"></a>');
    });
});
function isPhone() {
    return (navigator.userAgent.indexOf('iPhone') > 0 || navigator.userAgent.indexOf('Android') > 0);
}
/*
<span data-action="call" data-tel="01234567890">01234567890</span>
*/


/* スライダー
-------------------------------------------------------- */
$(function() {
	$('.product_item').slick({
		dots: false,
		arrows: false,
		fade: true
	});
	$('.product_item__thum').slick({
		asNavFor: '.product_item',
		slidesToShow: 10,
		slidesToScroll: 1,
		focusOnSelect: true,

		responsive: [{
			breakpoint: 768,

			settings: {
					slidesToShow: 3,
					arrows: true,
					slidesToScroll: 3,
			}
		}]
	});
});

$(function() {
	$('.mv_slide').slick({
		arrows: false,
		dots:true,
		speed: 1000,
		fade: true
	});
});


/* アクティブページにクラス付与
-------------------------------------------------------- */
$(function() {
	var url = window.location;

    $('.strength a[href="'+url+'"]').addClass('active');
});


/* IE, Edgeでスクロール時のガタつき無効
-------------------------------------------------------- */
if(navigator.userAgent.match(/MSIE 10/i) || navigator.userAgent.match(/Trident\/7\./) || navigator.userAgent.match(/Edge\/12\./)) {
	$('body').on("mousewheel", function () {
		event.preventDefault();
		var wd = event.wheelDelta;
		var csp = window.pageYOffset;
		window.scrollTo(0, csp - wd);
	});
}


/* 画像効果
-------------------------------------------------------- */
$(function(){
    var setElm = $('.in-scroll img'),
    delayHeight = 100;

    setElm.css({display:'block',opacity:'0',position:'relative'});
    $('html,body').animate({scrollTop:0},1);

	$(window).on('scroll', function (i){
        setElm.each(function(){
            var setThis = $(this),
            elmTop = setThis.offset().top,
            elmHeight = setThis.height(),
            scrTop = $(window).scrollTop(),
            winHeight = $(window).height();

            if (scrTop > elmTop - winHeight + delayHeight && scrTop < elmTop + elmHeight){
                setThis.stop().animate({top: '0',opacity:'1'},500);
            } else if (scrTop < elmTop - winHeight + delayHeight && scrTop < elmTop + delayHeight){
                setThis.stop().animate({top:'30px',opacity:'0'},500);
            }
        });
    });
});

/* 	10周年特別記事 スライダー
-------------------------------------------------------- */
$(function(){
	const $anniversary    = $(".js-anniversary");

	$anniversary.slick({
		arrows: true,
        slidesToShow: 4,
        slidesToScroll: 1,

		responsive: [{
			breakpoint: 768,

			settings: {
				slidesToShow: 1,
			}
		}]
	});
});
