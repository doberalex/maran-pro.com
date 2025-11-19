<?require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");
include($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/sale_payment/CARD/result.php');
?>