$(window).load(function () {
    // step registration
    var validator = new RegisterValidator();

    $(".js-continue").on("click", function () {
        var $currentPanel = $(this).parents(".panel__item");
        if (validator.checkValidPanel($currentPanel)) {
            validator.nextStep($currentPanel);
        }
    });
    function checkForm() {
        var result = true;
        $(".panel__item").each(function (i, panel) {
            if (!validator.checkValidPanel($(panel))) {
                result = false;
            }
        });
        return result;
    }

    $('form[name="regform"]').submit(function () {
        return checkForm();
    });

    //select2 init
    if($.fn.select2 && typeof $.fn.select2 === "function") {
	    $('select[name="ORDER_PROP_22"]').select2({
	        width: '100%'
	    });
	    $('select[name="REGISTER[PERSONAL_COUNTRY]"]').select2({
	        width: '100%'
	    });
	}

    //register
    $('input[name="REGISTER[EMAIL]"]').on('keyup', function () {
        $('input[name="REGISTER[LOGIN]"]').val($(this).val());
    });

    $('input[type="text"], textarea').on('keyup', function () {
        $(this).removeClass('error-field');
    });

    var errortext = $('.errortext')
    if (errortext.length > 0) {
        $(".error-field").each(function (i, panel) {
            validator.openStep($(panel).closest('.panel-collapse'));
        });
        if (errortext.html().toLowerCase().indexOf('e-mail') !== -1) {
            validator.openStep($('.panel__item:nth-child(3)').find('.panel-collapse'));
        }
        validator.openStep($('.panel__item:last-child .panel-collapse'));
    }


    $("input[name=form_email_4], input[name=form_email_14]").bind('copy', function () {
        $(this).siblings('.alert').css('opacity', 1);
        $(this).siblings('.alert').css('z-index', 1);
        return false;
    });

    // $('.hidden-cur-page input').val(window.location.href);

    // $('[name="order_form"]').submit(function(){
    //     if($('input[name="ORDER_PROP_33"]').val().length <= 0){
    //         $('input[name="ORDER_PROP_33"]').addClass('error-field');
    //         return false;
    //     }
    // });
});
