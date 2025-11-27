$(document).ready(function () {
    var webFormMessageMeta = document.querySelector('meta[name="WEB_FORM_MESSAGE_ID"]');
    var webFormContactMeta = document.querySelector('meta[name="WEB_FORM_CONTACT_ID"]');

    if(!!webFormMessageMeta) {
        $(webFormMessageMeta.content).keydown(function (event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    }

    if(!!webFormContactMeta) {
        $(webFormContactMeta.content).keydown(function (event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    }

    /* benefits */

    $(window)
        .on('resize', function () {
            $('.benefits-header').css({
                top: $('.header-benefits-info').offset().top + $('.header-benefits-info').innerHeight() + 27 + 'px'
            }).removeClass('active');
            $('.benefits-header-arrow').css('left', $('.header-benefits-info').offset().left + 'px');
        })
        .trigger('resize');


    $('.header-benefits-info').on('click', function () {
        $(this).toggleClass('active');
        $('.benefits-header').toggleClass('active');
    })

    $('.benefits-close').on('click', function () {
        $('.benefits-header').toggleClass('active');
        $('.header-benefits-info').toggleClass('active');
    })

    $('.benefits-wrapp').slick({
        infinite: false,
        slidesToShow: 5,
        slidesToScroll: 1,
        arrows: true,
        responsive: [
            {
                breakpoint: 1199,
                settings: {
                    slidesToShow: 4,
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 3,
                    infinite: true
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 2,
                    variableWidth: true,
                    centerMode: true
                }
            }
        ]
    });
});

// if (!$.cookie('cookie')) {
//     $(".cookie").addClass("cookie_visible");
//     $(".cookie__close").click(function () {
//         $(".cookie").addClass("cookie_hidden");
//     });
//     $.cookie('cookie', true, {
//         expires: 365,
//         path: '/'
//     });
// }

$("input[name='policies']").click(function(){
	if($(this).prop("checked") == true) {
		$(".cart-submit").prop("disabled", false);
		$(".btn-order").prop("disabled", false);
		$(".policies").css("border", "none");
	} else {
		$(".cart-submit").prop("disabled", true);
		$(".btn-order").prop("disabled", true);
		$(".policies").css("border", "1px solid red");
	}
});

function coupon() {
    if (!$.cookie('coupon')) {
        $(".coupon").addClass("coupon_visible");
        $(".coupon__close").click(function () {
            $(".coupon").addClass("coupon_hidden");
        });
        $.cookie('coupon', true, {
            expires: 365,
            path: '/'
        });
    }
}

// setTimeout(coupon, 60000);

$("input[name='REGISTER[PERSONAL_PROFESSION]']").click(function(){
    if(this.value === 'RESELLER') {
        $(".reseller").show(300);
    }
    else {
        $(".reseller").hide(300);
    }

});

/* select */

$('.slct').on('click', function () {
    var t = $(this);
    $('.slct').not(t).removeClass('active').parent().find('.slct-list').slideUp(50);
    if (t.hasClass('active')) {
        t.removeClass('active').parent().find('.slct-list').slideToggle(50);
    } else {
        t.addClass('active').parent().find('.slct-list').slideToggle(50);
    }
    return false;
})
$('.slct-list li').on('click', function () {
    var t = $(this),
        val = t.text(),
        html = t.html();
    t.closest('.select').find('.slct').html(html).removeClass('active');
    t.parent().slideToggle(50).parent().find('input').val(val).change();
})
$(document).on('click', function () {
    $('.slct').removeClass('active').parent().find('.slct-list').slideUp(50);
});

/* input focus */

$('.input').on({
    focus: function () {
        $(this).closest('.form-block').addClass('active');
    },
    blur: function () {
        if ($(this).val()) return;
        $(this).closest('.form-block').removeClass('active');
    }
})

$('.form-block .inputtext').on({
    focus: function () {
        $(this).closest('.form-block').addClass('active');
    },
    blur: function () {
        if ($(this).val()) return;
        $(this).closest('.form-block').removeClass('active');
    }
})

/* search */

$('.search-submit').on('click', function () {
    var t = $(this);
    if (!t.hasClass('active')) {
        t.closest('.search').addClass('active').find('.input').focus();
        t.addClass('active');
        return false;
    }
})

$(document).on('click', function (e) {
    e = e || event;
    if ($(e.target).closest('.search').length) return;
    $('.search, .search-submit').removeClass('active');
})


/* nav-mobile */


$('.nav-mobile').css('height', $(document).outerHeight(true) + 'px');

$('.nav-mobile-submenu-link.active>.nav-mobile-submenu').css('display', 'block');

$('.nav-mobile-open').on('click', function () {
    $('.nav-mobile').css('display', 'block');
    return false;
})

$('.nav-mobile-close').on('click', function () {
    $('.nav-mobile').css('display', 'none');
    return false;
})

/* slider */

$('.main-slide-img img').css('visibility', 'hidden');
$('.main-slide-img img').each(function () {
    var t = $(this),
        src = t.attr('src'),
        parent = t.parent();
    parent.css({
        'background': 'url(' + src + ') center center',
        'background-size': 'cover'
    })
})

$('.main-slider').slick({
    infinite: true,
    autoplay: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    dots: true,
    arrows: false,
    responsive: [
        {
            breakpoint: 767,
            settings: {
                adaptiveHeight: true
            }
        }
    ]
});

$('.clients-slider').slick({
    infinite: true,
    slidesToShow: 5,
    slidesToScroll: 1,
    arrows: true,
    responsive: [
        {
            breakpoint: 1199,
            settings: {
                slidesToShow: 4,
            }
        },
        {
            breakpoint: 991,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

$('.catalog-slider').slick({
    infinite: false,
    slidesToShow: 6,
    slidesToScroll: 1,
    arrows: false,
    responsive: [
        {
            breakpoint: 1199,
            settings: {
                slidesToShow: 4,
            }
        },
        {
            breakpoint: 991,
            settings: {
                slidesToShow: 5,
                infinite: true
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,
                dots: false
            }
        }
    ]
});
$('.item-img-slider').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    dots: true,
    arrows: false
});

/* tabs */

$('.tabs-nav li').click(function () {
    var t = $(this),
        tabsBtns = t.closest('[data-tabs]').find('li'),
        tabs = t.closest('[data-tabs]').data('tabs');
    if (t.hasClass('active')) return false;
    tabsBtns.removeClass('active');
    var tabBlocks = $(tabs).find('.tab-block');
	tabBlocks.each(function(){})
    $(tabs).children('.tab-block').removeClass('active');
    t.addClass('active');
    $(t.data('tab')).addClass('active');
    return false;
})

$('.tabs-wrapp-mobile .tab-block.active .tab-block-mobile-body').css('display', 'block');
$('.tab-block-mobile-title').on('click', function () {
    var tab = $(this).closest('.tab-block'),
        tabs = tab.closest('.tabs-wrapp').children('.tab-block'),
        tabNav = tab.attr('id'),
        tabNavs = $('[data-tab=#' + tabNav + ']').closest('[data-tabs]').find('li');
    console.log($('[data-tab=#' + tabNav + ']'));
    if (tab.hasClass('active')) {
        tabs.removeClass('active').find('.tab-block-mobile-body').slideUp(300);
        tabNavs.removeClass('active');
    } else {
        tabs.removeClass('active').find('.tab-block-mobile-body').slideUp(300);
        tabNavs.removeClass('active');
        tab.addClass('active');
        $('[data-tab=#' + tabNav + ']').addClass('active');
        tab.find('.tab-block-mobile-body').slideDown(300);
    }
})

/* modal */

$('.modal-btn').fancybox({
    padding: 0,
    margin: 0,
    wrapCSS: 'modal-wrapp'
})

/* form */

$(document).ready(function () {
    function validateEmail(email) {
        var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(email);
    }

    function validate(t) {
        var inputs = t.find('.valid'),
            test = [],
            email = t.find('.email-valid'),
            emailVal = email.val(),
            ind = true;
        inputs.each(function () {
            if (!$(this).val()) {
                $(this).closest('.form-block').find('.alert').addClass('active');
                test.push(0);
            }
        })
        for (var i = 0; i < test.length; i++) {
            if (test[i] === 0) ind = false;
        }
        if (!validateEmail(emailVal) && email.length > 0) {
            email.closest('.form-block').find('.alert').addClass('active');
            ind = false;
        }
        return ind;
    }
});
$(document).on('click', function (event) {
    $('.alert').removeClass('active');
})
$('.fancybox-ok').on('click', function () {
    $.fancybox.close(true);
})

/* height */

var setHeight = function (c) {
    c.css('height', 'auto');
    var tc = 0;
    c.each(function () {
        var ch = $(this).innerHeight();
        if (ch > tc) tc = ch;
    });
    c.css('height', tc + 'px');
};

$(window).on({
    load: function () {
        setHeight($('.catalog-table'));
    },
    resize: function () {
        setHeight($('.catalog-table'));
    }
})

/* catalog */

$('.ct-more').on('click', function () {
    var t = $(this);
    if (t.hasClass('disabled')) return;
    if (t.hasClass('active')) {
        $('.ct-more').removeClass('active');
        $('.catalog-table-info').slideUp(500);
    } else {
        $('.ct-more').removeClass('active');
        $('.catalog-table-info').slideUp(500);
        t.addClass('active');
        t.closest('.catalog-col').find('.catalog-table-info').slideDown(500);
    }
})

/* item-num */

var numValue;
function delchar(inp) {
    var value = inp.val();
    var rep = /[\D]/;
    if (rep.test(value)) {
        value = value.replace(rep, '');
        inp.val(value);
    }
    inp.val(value);
}
$('.item-num-input').on({
    focus: function () {
        numValue = $(this).val();
        $(this).val('');
    },
    blur: function () {
        if (!$(this).val()) $(this).val(numValue);
    },
    keyup: function () {
        delchar($(this));
    }
})

/* item-gallery */

$('.item-fancy').fancybox(
    {
        padding: 30,
        margin: 0,
        wrapCSS: 'modal-wrapp',
        openEffect: 'elastic',
        openSpeed: 400,
        closeSpeed: 400,
        nextSpeed: 400,
        prevSpeed: 400
    }
)

/* footer */

function footer2bottom() {
    var footer = $('.footer');
    footer.css('margin-top', 'auto');
    if ($('body').innerHeight() < $(window).innerHeight()) {
        var fmargin = $(document).innerHeight() - footer.offset().top - footer.innerHeight();
        footer.css('margin-top', fmargin + 'px');
    }
}
$(window).on('load', footer2bottom);

/* checkbox */

$('.checkbox:checked').closest('.checkbox-label').addClass('active');
$('.checkbox').on('change', function () {
    var t = $(this);
    if (t.prop('checked')) {
        t.closest('.checkbox-label').addClass('active');
    } else {
        t.closest('.checkbox-label').removeClass('active');
    }
})

/* radio */

$(document).ready(function () {
    $('.radio:checked').closest('.radio-label').addClass('active');
})
$('.radio').on('change', function () {
    var t = $(this),
        name = t.attr('name');
    $('[name=' + name + ']').closest('.radio-label').removeClass('active');
    if (t.prop('checked')) {
        t.closest('.radio-label').addClass('active');
    } else {
        t.closest('.radio-label').removeClass('active');
    }
})

/* cabinet */

$('.cab-more').on('click', function () {
    var t = $(this);
    if (t.hasClass('active')) {
        $('.cab-more, .cab-more-wrapp').removeClass('active');
        $('.cab-more-info').slideUp(300);
    } else {
        $('.cab-more, .cab-more-wrapp').removeClass('active');
        $('.cab-more-info').slideUp(300);
        t.addClass('active');
        t.closest('.cab-body').next().addClass('active');
        t.closest('.cab-body').next().find('.cab-more-info').slideDown(300);
    }
})

/* font */

// $(window).on('load', function () {
//     $('body').css('font-family', '\'Roboto\', arial, helvetica, sans-serif');
// })

/* lang */

$('.lang-info').on('click', function () {
    var t = $(this),
        wrapp = t.closest('.lang-info-wrapp'),
        list = wrapp.find('.lang-info-list'),
        lang = t.text();
    list.find('li').css('display', 'block');
    list.find('[data-lang=' + lang + ']').css('display', 'none');
    list.slideToggle(50);
})

$('.lang-info-list li').on('click', function () {
    var t = $(this),
        lang = t.data('lang');
    t.closest('.lang-info-wrapp').find('.lang-info').text(lang);
    t.closest('.lang-info-list').slideUp(50);
})

/* map */

var mapCanvas = document.getElementById('map');
function initializeMap() {
    var mapOptions = {
            center: new google.maps.LatLng(53.558992, 10.024063),
            zoom: 17,
            disableDefaultUI: true,
            scrollwheel: true,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        },
        map = new google.maps.Map(mapCanvas, mapOptions),
        marker = new google.maps.Marker({
            position: new google.maps.LatLng(53.558992, 10.024063),
            map: map,
            cursor: 'default',
            optimized: false,
            title: 'Luebecker Str.1, Hamburg, 22087, Germany'
        });
}
if (mapCanvas) {
    // google.maps.event.addDomListener(window, 'load', initializeMap);
}
