<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);?>
<form class="spares__form" action="/en/search_pnc/index.php">
    <div class="spares__form-text">Search Electrolux Professional Spare parts by PNC:</div>
        <?php $APPLICATION->IncludeComponent(
            "bitrix:search.suggest.input",
            "",
            array(
                "NAME" => "q",
                "VALUE" => "",
                "INPUT_SIZE" => 15,
                "DROPDOWN_SIZE" => 10,
            ),
            $component, array("HIDE_ICONS" => "Y")
        ); ?>
    <button type="submit" class="spares__form-btn">
        <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10.2832 20.2859C4.76602 20.2859 0.228516 15.8 0.228516 10.2312C0.228516 4.71406 4.71445 0.176559 10.2832 0.176559C15.852 0.176559 20.3379 4.6625 20.3379 10.2312C20.2863 15.8 15.8004 20.2859 10.2832 20.2859ZM10.2832 1.67187C5.53945 1.67187 1.67227 5.53905 1.67227 10.2828C1.67227 15.0266 5.53945 18.8937 10.2832 18.8937C15.027 18.8937 18.8941 15.0266 18.8941 10.2828C18.8426 5.53905 14.9754 1.67187 10.2832 1.67187Z" fill="#E01A49" />
            <path d="M23.6893 24.7719L16.6768 17.8109L17.8111 16.6766L24.7721 23.6891L23.6893 24.7719Z" fill="#E01A49" />
        </svg>
    </button>
<!--    <div class="spares__form-btn">-->
<!--        <input class="search_btn" type="submit" value="Search"/>-->
<!--    </div>-->
</form>

