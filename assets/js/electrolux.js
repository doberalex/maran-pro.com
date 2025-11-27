$(document).ready(function ($) {
    /* Вебформы Bitrix. Валидация полей перед отправкой */
    $(".modal-form--required").each(function(){
        $(this).find(".modal-form__input--required").each(function(){
            $(this).find("input, textarea, select").prop("required", true).attr("required", true);
        });

        $(this).find(".modal-form__input--current_url").each(function(){
            $(this).hide().find("input").val(window.location);
        });
    });

    $('#btn_Address_Submit').on("click", function(e) {
        e.preventDefault();

        if ($("#same_invoice_address").is(":checked")) {
            $("#other_Address").remove();
            $("#address_form").submit();
        }
        if ($("#same_invoice_other_address").is(":checked")) {
            $("#same_Address").remove();
            $("#address_form").submit();
        }
    });

    $("#same_invoice_address").on("change", function() {
        if ($(this).is(":checked")) {
            $(this).parents(".order-step-info-table").find("#same_invoice_other_address").prop("checked", false);
            $(this).parents(".order-step-info-table").find("#same_Address").removeClass("delivery__collapse--collapsed");
            $(this).parents(".order-step-info-table").find("#other_Address").toggleClass("delivery__collapse--collapsed");
        } else {
            $(this).parents(".order-step-info-table").find("#same_invoice_other_address").prop("checked", true);
            $(this).parents(".order-step-info-table").find("#other_Address").removeClass("delivery__collapse--collapsed");
            $(this).parents(".order-step-info-table").find("#same_Address").toggleClass("delivery__collapse--collapsed");
        }
    }).trigger("change");

    $("#same_invoice_other_address").on("change", function() {
        if ($(this).is(":checked")) {
            $(this).parents(".order-step-info-table").find("#same_invoice_address").prop("checked", false);
            $(this).parents(".order-step-info-table").find("#other_Address").removeClass("delivery__collapse--collapsed");
            $(this).parents(".order-step-info-table").find("#same_Address").toggleClass("delivery__collapse--collapsed");
        } else {
            $(this).parents(".order-step-info-table").find("#same_invoice_address").prop("checked", true);
            $(this).parents(".order-step-info-table").find("#other_Address").toggleClass("delivery__collapse--collapsed");
            $(this).parents(".order-step-info-table").find("#same_Address").removeClass("delivery__collapse--collapsed");
        }
    });

    $(".order-item__header").on("click", function(){
        var $container = $(this).parents(".order-item"),
            $icon = $(this).find(".order-item__collapse-details"),
            $details = $container.find(".order-item__details"),
            $state = $details.hasClass("order-item__details--collapsed");

        $icon.toggleClass("order-item__collapse-details--collapsed", !$state);
        $details.toggleClass("order-item__details--collapsed", !$state);
    });
});

BX.ready(function () {
    // Отслеживаем добавление товаров в корзину и обновляем малую корзину
    BX.addCustomEvent('OnBasketChange', function () {
        $.ajax({
            type: "GET",
            url: "",
            dataType: 'html',
            data: {
                AJAX_BASKET_SMALL: "Y"
            }
        }).done(function (res) {
            var $result = $(res),
                sum = $result.find(".header-cart-desc-sum").text(),
                count = $result.find(".header-cart-num").text();

            $(".nav-mobile-body .header-cart span, .header-cart-desc-sum").text(sum);
            $(".header-cart-num").text(count);
        });
    });

    // Обновляем корзину при загрузке страницы для случая когда удаление товара из корзины происходит позже, чем вывод общей суммы в мини-корзине
    if(!/(\/en\/order\/|\/de\/bestellungen\/)/i.test(location.href)) {
        BX.onCustomEvent('OnBasketChange');
    }
});