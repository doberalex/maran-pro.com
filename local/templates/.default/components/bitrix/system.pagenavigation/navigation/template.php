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
$this->setFrameMode(true);
?>

<div class="pagination">
    <?php if ($arResult["NavPageNomer"] > 1):?>
        <?php
        $prevPage = $arResult["NavPageNomer"] - 1;
        
        if ($prevPage == 1) {
            // Целевая страница без редиректа
            $prevUrl = $arResult["sUrlPath"] . $strNavQueryStringFull;
        } else {
            $prevUrl = $arResult["sUrlPath"] . '?' . $strNavQueryString
                . 'PAGEN_' . $arResult["NavNum"] . '=' . $prevPage;
        }
        ?>
        <a class="pagination__next" href="<?=$prevUrl?>">
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.33242 0L7.97947 0.70711L1.44017 7.26816L7.97947 13.8292L7.33242 14.5364L0.0898438 7.26816L7.33242 0ZM6.11022 7.26816L13.3528 14.5364L14 13.8292L7.46058 7.26816L14 0.707107L13.3528 0L6.11022 7.26816Z" fill="#E01A49"></path>
            </svg>
        </a>
	<?php endif?>

	<?php while ($arResult["nStartPage"] <= $arResult["nEndPage"]):?>
		<?php if ($arResult["nStartPage"] == $arResult["NavPageNomer"]):?>
			<a class="pagination__link --active" href="#"><?=$arResult["nStartPage"]?></a>
		<?php elseif ($arResult["nStartPage"] == 1 && $arResult["bSavePage"] == false):?>
			<a class="pagination__link" href="<?=$arResult["sUrlPath"]?><?=$strNavQueryStringFull?>"><?=$arResult["nStartPage"]?></a>
		<?php else:?>
			<a class="pagination__link" href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=$arResult["nStartPage"]?>"><?=$arResult["nStartPage"]?></a>
		<?php endif?>
		<?php $arResult["nStartPage"]++?>
	<?php endwhile?>

	<?php if ($arResult["NavPageNomer"] < $arResult["NavPageCount"]):?>
        <?php
        $prevPage = $arResult["NavPageNomer"] - 1;
        
        if ($prevPage == 1) {
            // Целевая страница без редиректа
            $prevUrl = $arResult["sUrlPath"] . $strNavQueryStringFull;
        } else {
            $prevUrl = $arResult["sUrlPath"] . '?' . $strNavQueryString
                . 'PAGEN_' . $arResult["NavNum"] . '=' . $prevPage;
        }
        ?>
		<a class="pagination__next" href="<?=$prevUrl?>">
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.66758 3.01882e-05L6.02053 0.70721L12.5598 7.26826L6.02053 13.8293L6.66758 14.5365L13.9102 7.26826L6.66758 3.01882e-05ZM7.88978 7.26826L0.647206 14.5365L0.00015634 13.8293L6.53942 7.26826L0.000155176 0.707211L0.647205 3.07072e-05L7.88978 7.26826Z" fill="#E01A49" />
            </svg>
        </a>
	<?php endif?>
</div>
