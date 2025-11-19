<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

?>
<?
$APPLICATION->SetTitle("Forgot Password");
$APPLICATION->IncludeComponent(
	"bitrix:system.auth.forgotpasswd",
"flat",
Array()

);
?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
