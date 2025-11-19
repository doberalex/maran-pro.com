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

<div class="search__banner" style="background-image: url('/images/pic/search.jpg')">
    <div class="wrap">
        <div class="search__title">
            <?=GetMessage('SEARCH_TITLE')?>
        </div>
    </div>
</div>
<div class="search__inner">
    <div class="wrap">
        <div class="search__panel">
            <div class="search__text"><?=GetMessage('SEARCH_TEXT')?></div>
            <form action="<?=$arResult["FORM_ACTION"]?>" class="search__form">
                <input type="text" name="q" value="" class="search__field" placeholder="<?=GetMessage('SEARCH_PLACEHOLDER')?>">
                <button type="submit" class="search__btn">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.2828 20.2859C4.76565 20.2859 0.228149 15.8 0.228149 10.2312C0.228149 4.71401 4.71409 0.176514 10.2828 0.176514C15.8516 0.176514 20.3375 4.66245 20.3375 10.2312C20.286 15.8 15.8 20.2859 10.2828 20.2859ZM10.2828 1.67182C5.53909 1.67182 1.6719 5.53901 1.6719 10.2828C1.6719 15.0265 5.53909 18.8937 10.2828 18.8937C15.0266 18.8937 18.8938 15.0265 18.8938 10.2828C18.8422 5.53901 14.975 1.67182 10.2828 1.67182Z" fill="#E01A49" />
                        <path d="M23.6891 24.7718L16.6766 17.8109L17.811 16.6765L24.7719 23.689L23.6891 24.7718Z" fill="#E01A49" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>