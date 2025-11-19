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
<form action="<?=$arResult["FORM_ACTION"]?>" class="mobile-search">
    <div class="mobile-search__inner">
        <div class="mobile-search__text"><?=GetMessage('BSF_T_SEARCH_TEXT')?></div>
        <input type="text" name="q" value="" class="mobile-search__field" placeholder="<?=GetMessage('BSF_T_SEARCH_BUTTON')?>">
        <button type="submit" class="mobile-search__btn">
            <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.2827 20.2859C4.76553 20.2859 0.228027 15.8 0.228027 10.2313C0.228027 4.71407 4.71396 0.176575 10.2827 0.176575C15.8515 0.176575 20.3374 4.66251 20.3374 10.2313C20.2858 15.8 15.7999 20.2859 10.2827 20.2859ZM10.2827 1.67188C5.53896 1.67188 1.67178 5.53907 1.67178 10.2828C1.67178 15.0266 5.53896 18.8938 10.2827 18.8938C15.0265 18.8938 18.8937 15.0266 18.8937 10.2828C18.8421 5.53907 14.9749 1.67188 10.2827 1.67188Z" fill="white" />
                <path d="M23.689 24.7719L16.6765 17.8109L17.8109 16.6766L24.7718 23.6891L23.689 24.7719Z" fill="white" />
            </svg>
        </button>
    </div>
</form>