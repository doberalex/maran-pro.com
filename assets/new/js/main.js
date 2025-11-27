$(document).ready(function () {
  // modal
  $('.modal').click(function (event) {
    if ($(event.target).closest(".modal__block").length) return;
    $(".modal__block, .modal").fadeOut(150);
    event.stopPropagation();
  });
  $('.modal__close').click(function () {
    $('.modal, .modal__block').hide();
  });
  $('[data-modal]').on('click', function () {
    var dataModal = $(this).attr('data-modal'), dataId = $('#' + dataModal);
    dataId.fadeIn(150);
    $(dataId).find('.modal__block').fadeIn(150);
  });

  // header advantages
  $('.header__advantages').on('click', function () {
    $(this).toggleClass('--active');
  });

  // refrigerators
  $('.refrigerators__arrow').on('click', function () {
    let classActive = $('.refrigerators__inner').find('.refrigerators__item.--active').not($(this).closest('.refrigerators__item'));
    classActive.removeClass('--active');
    $(this).closest('.refrigerators__item').toggleClass('--active');
  });

  // counter
  $('.counter__increment').on('click', function (e) {
    var $input = $(this).parents('.counter').find('.counter__field'),
      val = parseInt($input.val()),
      max = parseInt($input.attr('max')),
      step = parseInt($input.attr('step'));
    var temp = val + step;
    $input.val(temp <= max ? temp : max);
  });
  $('.counter__decrement').on('click', function (e) {
    var $input = $(this).parents('.counter').find('.counter__field'),
      val = parseInt($input.val()),
      min = parseInt($input.attr('min')),
      step = parseInt($input.attr('step'));
    var temp = val - step;
    $input.val(temp >= min ? temp : min);
  });

  // account order
  $('.order__inner-item:first-child').on('click', function () {
    $(this).toggleClass('--active');
    $(this).parents('.order__item').find('.order__hidden').slideToggle(150);
  });

  $('.order__dropdown-title').on('click', function () {
    $(this).toggleClass('--active');
    $(this).parents('.order__dropdown').find('.order__dropdown-hidden').slideToggle(150);
  });

  // catalog views
  $('.catalog__btn').on('click', function () {
    $('.catalog__btn').removeClass('--active');
    $(this).addClass('--active');

    if ($('.catalog__row').hasClass('--active')) {
      $('.catalog__inner').removeClass('--active');
    } else {
      $('.catalog__inner').addClass('--active');
    }
  });

  // mobile search
  $('.header__search-loupe').on('click', function () {
    $('.header__search-loupe__open, .header__search-loupe__close, .mobile-search').slideToggle(0);
    $('.mobile-search__field').val('').focus();
  });

  // mobile menu
  $('.header__hamburger').on('click', function () {
    $(this).toggleClass('--active');
    $('.header__hamburger-open, .header__hamburger-close, .mobile-menu').slideToggle(0);
  });
  $('.mobile-menu__item').on('click', function () {
    $(this).find('.mobile-menu__list').show();
  });
  $('.mobile-menu__back').on('click', function (e) {
    e.stopPropagation();
    $(this).closest('.mobile-menu__list').hide();
  });

  // tabs
  $('.tab__link').on('click', function (e) {
    let a = $(this), parent = a.parents('.tab'), box = parent.children('.tab__container').children('.tab__block');

    if (!a.hasClass('--active')) {
      a.addClass('--active')
        .siblings().removeClass('--active');

      box.eq(a.index()).addClass('--active')
        .siblings().removeClass('--active');
    }

    e.preventDefault();
  });
  $('.tab__block-title').on('click', function () {
    var $wrap = $(this).next();

    if ($(this).hasClass('--active')) {
      $(this).removeClass('--active');
    } else {
      $('.tab__block-title').removeClass('--active');
      $(this).addClass('--active');
    }

    $('.tab__block-inner').not($wrap).slideUp(150);
    $wrap.slideToggle(150);
  });

  // attach
  $('.form__attach-text').on('click', function () {
    var fileInput = $('<input type="file">');
    fileInput.on('change', function () {
      var file = this.files[0];
      var fileName = file.name;
      var fileExt = fileName.slice((fileName.lastIndexOf('.') - 1 >>> 0) + 2);

      if (file.size > 25000000) {
        alert('Big file. Maximum - 25 MB.');
        return;
      }
      if (fileName.length > 10) {
        fileName = fileName.substr(0, 20) + '...';
      }

      $('.form__attach-file')
        .text(fileName)
        .append('<span class="form__attach-clear">×</span>')
        .addClass('--active');
    });
    fileInput.click();
  });

  $(document).on('click', '.form__attach-clear', function () {
    $('.form__attach-file').text('').removeClass('--active');
  });

  // banner slider
  const banner = new Swiper('.banner__slider', {
    loop: true,
    pagination: {
      el: '.banner__pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.banner__next',
      prevEl: '.banner__prev',
    },
  });

  // clients slider
  const clients = new Swiper('.clients__slider', {
    slidesPerView: 3,
    centeredSlides: true,
    spaceBetween: 10,
    loop: true,
    pagination: {
      el: '.clients__pagination',
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 4,
        spaceBetween: 10,
        centeredSlides: false,
        pagination: false
      },
      1024: {
        slidesPerView: 6,
        spaceBetween: 30,
        centeredSlides: false
      },
    },
  });

  // see also
  const also = new Swiper('.also__slider', {
    slidesPerView: 2,
    centeredSlides: true,
    spaceBetween: 10,
    loop: true,
    navigation: {
      nextEl: ".also__arrow.--next",
      prevEl: ".also__arrow.--prev",
    },
    pagination: {
      el: '.also__pagination',
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 4,
        centeredSlides: false,
      },
      1024: {
        slidesPerView: 5,
      },
    },
  });

  // see already
  const already = new Swiper('.already__slider', {
    slidesPerView: 2,
    centeredSlides: true,
    spaceBetween: 10,
    loop: true,
    navigation: {
      nextEl: ".already__arrow.--next",
      prevEl: ".already__arrow.--prev",
    },
    pagination: {
      el: '.also__pagination',
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 4,
        centeredSlides: false,
      },
      1024: {
        slidesPerView: 5,
      },
    },
  });

});

// reseller
const btMess = document.getElementById('js-bt-mess');
btMess?.addEventListener('click', () => {
  const target = document.getElementById('js-mess');
  target.scrollIntoView({ behavior: 'smooth', block: 'start' });
});

