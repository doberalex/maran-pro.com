<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Complete Order");
?><? $APPLICATION->IncludeComponent(
	"maran:sale.order.full",
	"order_full",
	array(
		"ALLOW_PAY_FROM_ACCOUNT" => "N",
		"CITY_OUT_LOCATION" => "N",
		"COMPONENT_TEMPLATE" => "order",
		"COUNT_DELIVERY_TAX" => "N",
		"COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
		"DELIVERY_NO_SESSION" => "Y",
		"ONLY_FULL_PAY_FROM_ACCOUNT" => "N",
		"PATH_TO_AUTH" => "/auth/",
		"PATH_TO_BASKET" => "/en/cart/",
		"PATH_TO_PAYMENT" => "/en/order/payment/index.php",
		"PATH_TO_PERSONAL" => "/en/my_account/",
		"PRICE_VAT_INCLUDE" => "Y",
		"PRICE_VAT_SHOW_VALUE" => "Y",
		"PROP_1" => array(
		),
		"PROP_2" => "",
		"SEND_NEW_USER_NOTIFY" => "Y",
		"SET_TITLE" => "N",
		"SHOW_AJAX_DELIVERY_LINK" => "N",
		"SHOW_MENU" => "Y",
		"USE_AJAX_LOCATIONS" => "Y",
		"PROP_3" => array(
		),
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO"
	),
	false
);
?><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
