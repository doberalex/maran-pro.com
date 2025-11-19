<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Error 404");
CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");
?>
<section class="product-list section">
    <div class="wrap">
        <div class="widget-title">
            <h1 class="title">
                <?php
                $APPLICATION->ShowTitle(false);?>
            </h1>
            <div class="line">&nbsp;</div>
        </div>
        <?if(stripos($_SERVER['REQUEST_URI'],"en")):?>
        <p>Sorry, this page was not found.</p>
        <?else:?>
        <p>Entschuldigung, diese Seite wurde leider nicht gefunden.</p>
        <?endif;?>
    </div>
</section>

<?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array(
"AREA_FILE_SHOW" => "sect",
"AREA_FILE_SUFFIX" => "inc_interact_food_equip",
"AREA_FILE_RECURSIVE" => "Y",
"EDIT_MODE" => "html",
"EDIT_TEMPLATE" => ""
)
);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
