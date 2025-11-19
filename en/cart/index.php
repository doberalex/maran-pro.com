<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Cart");

\Bitrix\Sale\DiscountCouponsManager::clear();
?>

<? $APPLICATION->IncludeComponent(
    "bitrix:sale.basket.basket",
    "sale.basket",
    array(
        "ACTION_VARIABLE" => "action",
        "AJAX_MODE" => "N",
        "AJAX_OPTION_ADDITIONAL" => "",
        "AJAX_OPTION_HISTORY" => "N",
        "AJAX_OPTION_JUMP" => "N",
        "AJAX_OPTION_STYLE" => "Y",
        "COLUMNS_LIST" => array(
            0 => "NAME",
            1 => "PROPS",
            2 => "DELETE",
            3 => "PRICE",
            4 => "QUANTITY",
            5 => "SUM",
            6 => "PROPERTY_Marke",
            7 => "PROPERTY_Modell",
        ),
        "COMPONENT_TEMPLATE" => "sale.basket",
        "COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
        "HIDE_COUPON" => "N",
        "OFFERS_PROPS" => array(
            0 => "ARTNUMBER",
        ),
        "PATH_TO_ORDER" => "/en/order/",
        "PRICE_VAT_SHOW_VALUE" => "N",
        "CURRENCY" => "EUR",
        "QUANTITY_FLOAT" => "N",
        "SET_TITLE" => "Y",
        "USE_PREPAYMENT" => "N",
        "AUTO_CALCULATION" => "Y",
        "USE_GIFTS" => "Y",
        "GIFTS_PLACE" => "BOTTOM",
        "GIFTS_BLOCK_TITLE" => "Select a gift",
        "GIFTS_HIDE_BLOCK_TITLE" => "N",
        "GIFTS_TEXT_LABEL_GIFT" => "Gift",
        "GIFTS_PRODUCT_QUANTITY_VARIABLE" => "",
        "GIFTS_PRODUCT_PROPS_VARIABLE" => "prop",
        "GIFTS_SHOW_OLD_PRICE" => "N",
        "GIFTS_SHOW_DISCOUNT_PERCENT" => "Y",
        "GIFTS_SHOW_NAME" => "Y",
        "GIFTS_SHOW_IMAGE" => "Y",
        "GIFTS_MESS_BTN_BUY" => "Select",
        "GIFTS_MESS_BTN_DETAIL" => "Details",
        "GIFTS_PAGE_ELEMENT_COUNT" => "4",
        "GIFTS_CONVERT_CURRENCY" => "N",
        "GIFTS_HIDE_NOT_AVAILABLE" => "N",
        "TEMPLATE_THEME" => "blue"
    ),
    false
); ?>


<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
