<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Fehler 404");
CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");
?>

<p>Entschuldigung, diese Seite wurde leider nicht gefunden.</p>

<?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array(
"AREA_FILE_SHOW" => "sect",
"AREA_FILE_SUFFIX" => "inc_interact_food_equip",
"AREA_FILE_RECURSIVE" => "Y",
"EDIT_MODE" => "html",
"EDIT_TEMPLATE" => ""
)
);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
