<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

?>
<?
$APPLICATION->SetTitle("Passwort vergessen");
$APPLICATION->IncludeComponent(
	"bitrix:system.auth.forgotpasswd", 
"flat",
Array()

);
?>
 
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
