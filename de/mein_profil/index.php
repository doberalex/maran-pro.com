<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Mein Profil");
?>
<? $APPLICATION->IncludeComponent(
    "bitrix:sale.personal.order",
    "order",
    array(
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "CACHE_GROUPS" => "Y",
        "CACHE_TIME" => "3600",
        "CACHE_TYPE" => "A",
        "COMPONENT_TEMPLATE" => "order",
        "CUSTOM_SELECT_PROPS" => array(),
        "HISTORIC_STATUSES" => array(
            0 => "F",
        ),
        "NAV_TEMPLATE" => "",
        "ORDERS_PER_PAGE" => "100",
        "PATH_TO_BASKET" => "/de/warenkorb/",
        "PATH_TO_PAYMENT" => "/de/meine_buchungen/payment/index.php",
        "PROP_1" => array(),
        "SAVE_IN_SESSION" => "Y",
        "SEF_FOLDER" => "/de/mein_profil/",
        "SEF_MODE" => "Y",
        "SET_TITLE" => "N",
        "STATUS_COLOR_F" => "gray",
        "STATUS_COLOR_N" => "green",
        "STATUS_COLOR_P" => "yellow",
        "STATUS_COLOR_PSEUDO_CANCELLED" => "red",
        "SEF_URL_TEMPLATES" => array(
            "list" => "index.php",
            "detail" => "order_detail.php?ID=#ID#",
            "cancel" => "order_cancel.php?ID=#ID#",
        ),
        "VARIABLE_ALIASES" => array(
            "detail" => array(
                "ID" => "ID",
            ),
            "cancel" => array(
                "ID" => "ID",
            ),
        )
    ),
    false
); ?>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
