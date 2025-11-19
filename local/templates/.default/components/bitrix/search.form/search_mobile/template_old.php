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
<form class="search nav-mobile-search-search" action="<?=$arResult["FORM_ACTION"]?>">
  <div class="form-block">
    <input type="text" name="q" value="" size="15" class="input" />
  </div>
  <button type="submit" class="nav-mobile-link-icon-4"></button>
</form>
