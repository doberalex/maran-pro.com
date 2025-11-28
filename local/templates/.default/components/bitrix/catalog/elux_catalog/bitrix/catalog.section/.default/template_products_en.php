<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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

$IBLOCK_ID = IBLOCK_ID_CATALOG_PRODUCTS;

if(SITE_ID === 's1')
{
	$ufProducts = 'UF_PRODUKTE';
}
else
{
	$ufProducts = 'UF_PRODUCTS';
}


$catalogTitle = $arResult["IPROPERTY_VALUES"]["SECTION_META_TITLE"] ?: "Electrolux Professional " . $arResult['NAME'];
$catalogTitle = str_replace('Electrolux Professional', '<strong>Electrolux Professional</strong>', $catalogTitle);
$catalogPage = $arResult['NAV_RESULT']->NavPageNomer < 2 ? '' : GetMessage('CATALOG_PAGE_TITLE', ['%PAGE_NUM%' => $arResult['NAV_RESULT']->NavPageNomer]);

if (!empty($arResult['ITEMS']))
{
	$templateLibrary = array('popup');
	$currencyList = '';
	if (!empty($arResult['CURRENCIES']))
	{
		$templateLibrary[] = 'currency';
		$currencyList = CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true);
	}
	$templateData = array(
		'TEMPLATE_THEME' => $this->GetFolder() . '/themes/' . $arParams['TEMPLATE_THEME'] . '/style.css',
		'TEMPLATE_CLASS' => 'bx_' . $arParams['TEMPLATE_THEME'],
		'TEMPLATE_LIBRARY' => $templateLibrary,
		'CURRENCIES' => $currencyList
	);
	unset($currencyList, $templateLibrary);

	$arSkuTemplate = array();
	if (!empty($arResult['SKU_PROPS']))
	{
		foreach ($arResult['SKU_PROPS'] as &$arProp)
		{
			$templateRow = '';
			if ('TEXT' == $arProp['SHOW_MODE'])
			{
				if (5 < $arProp['VALUES_COUNT'])
				{
					$strClass = 'bx_item_detail_size full';
					$strWidth = ($arProp['VALUES_COUNT'] * 20) . '%';
					$strOneWidth = (100 / $arProp['VALUES_COUNT']) . '%';
					$strSlideStyle = '';
				} else
				{
					$strClass = 'bx_item_detail_size';
					$strWidth = '100%';
					$strOneWidth = '20%';
					$strSlideStyle = 'display: none;';
				}
				$templateRow .= '<div class="' . $strClass . '" id="#ITEM#_prop_' . $arProp['ID'] . '_cont">' .
					'<span class="bx_item_section_name_gray">' . htmlspecialcharsex($arProp['NAME']) . '</span>' .
					'<div class="bx_size_scroller_container"><div class="bx_size"><ul id="#ITEM#_prop_' . $arProp['ID'] . '_list" style="width: ' . $strWidth . ';">';
				foreach ($arProp['VALUES'] as $arOneValue)
				{
					$arOneValue['NAME'] = htmlspecialcharsbx($arOneValue['NAME']);
					$templateRow .= '<li data-treevalue="' . $arProp['ID'] . '_' . $arOneValue['ID'] . '" data-onevalue="' . $arOneValue['ID'] . '" style="width: ' . $strOneWidth . ';" title="' . $arOneValue['NAME'] . '"><i></i><span class="cnt">' . $arOneValue['NAME'] . '</span></li>';
				}
				$templateRow .= '</ul></div>' .
					'<div class="bx_slide_left" id="#ITEM#_prop_' . $arProp['ID'] . '_left" data-treevalue="' . $arProp['ID'] . '" style="' . $strSlideStyle . '"></div>' .
					'<div class="bx_slide_right" id="#ITEM#_prop_' . $arProp['ID'] . '_right" data-treevalue="' . $arProp['ID'] . '" style="' . $strSlideStyle . '"></div>' .
					'</div></div>';
			} elseif ('PICT' == $arProp['SHOW_MODE'])
			{
				if (5 < $arProp['VALUES_COUNT'])
				{
					$strClass = 'bx_item_detail_scu full';
					$strWidth = ($arProp['VALUES_COUNT'] * 20) . '%';
					$strOneWidth = (100 / $arProp['VALUES_COUNT']) . '%';
					$strSlideStyle = '';
				} else
				{
					$strClass = 'bx_item_detail_scu';
					$strWidth = '100%';
					$strOneWidth = '20%';
					$strSlideStyle = 'display: none;';
				}
				$templateRow .= '<div class="' . $strClass . '" id="#ITEM#_prop_' . $arProp['ID'] . '_cont">' .
					'<span class="bx_item_section_name_gray">' . htmlspecialcharsex($arProp['NAME']) . '</span>' .
					'<div class="bx_scu_scroller_container"><div class="bx_scu"><ul id="#ITEM#_prop_' . $arProp['ID'] . '_list" style="width: ' . $strWidth . ';">';
				foreach ($arProp['VALUES'] as $arOneValue)
				{
					$arOneValue['NAME'] = htmlspecialcharsbx($arOneValue['NAME']);
					$templateRow .= '<li data-treevalue="' . $arProp['ID'] . '_' . $arOneValue['ID'] . '" data-onevalue="' . $arOneValue['ID'] . '" style="width: ' . $strOneWidth . '; padding-top: ' . $strOneWidth . ';"><i title="' . $arOneValue['NAME'] . '"></i>' .
						'<span class="cnt"><span class="cnt_item" style="background-image:url(\'' . $arOneValue['PICT']['SRC'] . '\');" title="' . $arOneValue['NAME'] . '"></span></span></li>';
				}
				$templateRow .= '</ul></div>' .
					'<div class="bx_slide_left" id="#ITEM#_prop_' . $arProp['ID'] . '_left" data-treevalue="' . $arProp['ID'] . '" style="' . $strSlideStyle . '"></div>' .
					'<div class="bx_slide_right" id="#ITEM#_prop_' . $arProp['ID'] . '_right" data-treevalue="' . $arProp['ID'] . '" style="' . $strSlideStyle . '"></div>' .
					'</div></div>';
			}
			$arSkuTemplate[$arProp['CODE']] = $templateRow;
		}
		unset($templateRow, $arProp);
	}

	if ($arParams["DISPLAY_TOP_PAGER"])
	{
		echo $arResult["NAV_STRING"];
	}

	$strElementEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT");
	$strElementDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_DELETE");
	$arElementDeleteParams = array("CONFIRM" => GetMessage('CT_BCS_TPL_ELEMENT_DELETE_CONFIRM'));

	$tmpStr = [];
	if ($arResult['DESCRIPTION'])
	{
		$tmpStr = explode('<!--aftertext-->', $arResult['DESCRIPTION']);
	}
		?>
<section class="catalog section">
    <div class="wrap">
        <h1 class="h1"><?= "$catalogTitle $catalogPage" ?></h1>
            <?php if ($tmpStr[0]):?>
            <div class="section_desc">
                <?php echo $tmpStr[0]; ?><br/><br/>
            </div>
        <?php endif; ?>
        <div class="catalog__header">
            <div class="refrigerators__item">
                <div class="catalog__sort" style="display: none">
                    <?php
                    switch ($_SESSION['sort_order']) {
                        case 'price_asc': ?>
                                <span>Sort: Price from Low to High</span>
                                <div class="refrigerators__arrow">
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.74 5.43314L11.1689 4.92505L5.87 10.06L0.571135 4.92505L-1.04171e-07 5.43314L5.87 11.1203L11.74 5.43314ZM5.87 6.39287L-4.6168e-07 0.705698L0.571135 0.197608L5.87 5.33251L11.1689 0.197608L11.74 0.705698L5.87 6.39287Z" fill="#E01A49" />
                                    </svg>
                                </div>
                                <?php
                            break;
                        case 'price_desc': ?>
                                <span>Sort: Price from High to Low</span>
                                <div class="refrigerators__arrow">
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.74 5.43314L11.1689 4.92505L5.87 10.06L0.571135 4.92505L-1.04171e-07 5.43314L5.87 11.1203L11.74 5.43314ZM5.87 6.39287L-4.6168e-07 0.705698L0.571135 0.197608L5.87 5.33251L11.1689 0.197608L11.74 0.705698L5.87 6.39287Z" fill="#E01A49" />
                                    </svg>
                                </div>
                                <?php
                            break;
                        case 'desc': ?>
                                <span>Sort: Model from New to Old</span>
                                <div class="refrigerators__arrow">
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.74 5.43314L11.1689 4.92505L5.87 10.06L0.571135 4.92505L-1.04171e-07 5.43314L5.87 11.1203L11.74 5.43314ZM5.87 6.39287L-4.6168e-07 0.705698L0.571135 0.197608L5.87 5.33251L11.1689 0.197608L11.74 0.705698L5.87 6.39287Z" fill="#E01A49" />
                                    </svg>
                                </div>
                                <?php
                            break;
                        case 'asc': ?>
                                <span>Sort: Model from Old to New</span>
                                <div class="refrigerators__arrow">
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.74 5.43314L11.1689 4.92505L5.87 10.06L0.571135 4.92505L-1.04171e-07 5.43314L5.87 11.1203L11.74 5.43314ZM5.87 6.39287L-4.6168e-07 0.705698L0.571135 0.197608L5.87 5.33251L11.1689 0.197608L11.74 0.705698L5.87 6.39287Z" fill="#E01A49" />
                                    </svg>
                                </div>
                                <?php
                            break;
                        default : ?>
                            <span>Sort:</span>
                            <div class="refrigerators__arrow">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.74 5.43314L11.1689 4.92505L5.87 10.06L0.571135 4.92505L-1.04171e-07 5.43314L5.87 11.1203L11.74 5.43314ZM5.87 6.39287L-4.6168e-07 0.705698L0.571135 0.197608L5.87 5.33251L11.1689 0.197608L11.74 0.705698L5.87 6.39287Z" fill="#E01A49" />
                                </svg>
                            </div>
                        <?php
                    }?>
                </div>
                <ul class="refrigerators__dropdown">
                    <li>
                        <a class="refrigerators__link" href="?sort=price_asc">
                            <span>Price from Low to High</span>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="?sort=price_desc">
                            <span>Price from High to Low</span>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="?sort=desc">
                            <span>Model from New to Old</span>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="?sort=asc">
                            <span>Model from Old to New</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="catalog__view">
                <div class="catalog__view-text">View:</div>
                <div class="catalog__view-btn">
                    <div class="catalog__btn catalog__row --active">
                        <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect y="7.85715" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect y="15.7143" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="7.85742" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="7.85742" y="7.85715" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="7.85742" y="15.7143" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="15.7139" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="15.7139" y="7.85715" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="15.7139" y="15.7143" width="5.2381" height="5.2381" fill="#D9D9D9" />
                        </svg>
                    </div>
                    <div class="catalog__btn catalog__col">
                        <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.0478516" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="0.0478516" y="7.85715" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="0.0478516" y="15.7143" width="5.2381" height="5.2381" fill="#D9D9D9" />
                            <rect x="7.9043" y="1.74603" width="13.0952" height="1.74603" fill="#D9D9D9" />
                            <rect x="7.9043" y="9.60318" width="13.0952" height="1.74603" fill="#D9D9D9" />
                            <rect x="7.9043" y="17.4603" width="13.0952" height="1.74603" fill="#D9D9D9" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="catalog__inner">
            <?php
            foreach ($arResult['ITEMS'] as $key => $arItem) {
                $fl = false;
                $noPrice = false;

                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], $strElementEdit);
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], $strElementDelete, $arElementDeleteParams);
                $strMainID = $this->GetEditAreaId($arItem['ID']);

                $arItemIDs = array(
                    'ID' => $strMainID,
                    'PICT' => $strMainID . '_pict',
                    'SECOND_PICT' => $strMainID . '_secondpict',
                    'STICKER_ID' => $strMainID . '_sticker',
                    'SECOND_STICKER_ID' => $strMainID . '_secondsticker',
                    'QUANTITY' => $strMainID . '_quantity',
                    'QUANTITY_DOWN' => $strMainID . '_quant_down',
                    'QUANTITY_UP' => $strMainID . '_quant_up',
                    'QUANTITY_MEASURE' => $strMainID . '_quant_measure',
                    'BUY_LINK' => $strMainID . '_buy_link',
                    'BASKET_ACTIONS' => $strMainID . '_basket_actions',
                    'NOT_AVAILABLE_MESS' => $strMainID . '_not_avail',
                    'SUBSCRIBE_LINK' => $strMainID . '_subscribe',
                    'COMPARE_LINK' => $strMainID . '_compare_link',

                    'PRICE' => $strMainID . '_price',
                    'DSC_PERC' => $strMainID . '_dsc_perc',
                    'SECOND_DSC_PERC' => $strMainID . '_second_dsc_perc',
                    'PROP_DIV' => $strMainID . '_sku_tree',
                    'PROP' => $strMainID . '_prop_',
                    'DISPLAY_PROP_DIV' => $strMainID . '_sku_prop',
                    'BASKET_PROP_DIV' => $strMainID . '_basket_prop',
                );

                $strObName = 'ob' . preg_replace("/[^a-zA-Z0-9_]/", "x", $strMainID);

                $productTitle = (
                isset($arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']) && $arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] != ''
                    ? $arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']
                    : $arItem['NAME']
                );
                $imgTitle = (
                isset($arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE']) && $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE'] != ''
                    ? $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE']
                    : $arItem['NAME']
                );

                $minPrice = false;
                if (isset($arItem['MIN_PRICE']) || isset($arItem['RATIO_PRICE']))
                    $minPrice = (isset($arItem['RATIO_PRICE']) ? $arItem['RATIO_PRICE'] : $arItem['MIN_PRICE']);

                ?>

                <div class="hidden hidden-list"
                     data-id="<?= $arItem['ID'] ?>"
                     data-name="<?= $arItem['NAME'] ?>"
                     data-category="<?= $arResult['NAME'] ?>"
                     data-price="<?= $arItem['PRICES']['BASE']['DISCOUNT_VALUE'] ?>">
                </div>
            <div class="catalog__item" id="<?php echo $strMainID; ?>">
                <?php
                $file = CFile::ResizeImageGet($arItem['DETAIL_PICTURE'], array('width' => 300, 'height' => 300), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                ?>

                <a class="item-click catalog__img"
                   id="<?= $arItemIDs['SECOND_PICT'] ?>"
                   href="<?= $arItem['DETAIL_PAGE_URL'] ?>"
                   title="<?= $imgTitle ?>"
                   data-id="<?= $arItem['ID'] ?>"
                   data-name="<?= $arItem['NAME'] ?>"
                   data-category="<?= $arResult['NAME'] ?>"
                   data-price="<?= $arItem['PRICES']['BASE']['DISCOUNT_VALUE'] ?>"
                >
                    <?php
                    if ($arItem['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT'] > 0) { ?>
                        <div class="catalog__discount">-<?=$arItem['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT']?>%</div>
                        <?php
                    } ?>
                    <?php if ($arItem['DETAIL_PICTURE']): ?>
                        <img src="<?= $file['src'] ?>" width="<?= $file['width'] ?>" height="<?= $file['height'] ?>" alt="<?= $arItem['NAME'] ?>">
                    <?php endif; ?>
                    <?php if (!$arItem['DETAIL_PICTURE']): ?>
                        <img height="118" src="/img/sorry_big_<?= SITE_CUR_LANG ?>.gif" alt="<?= $arItem['NAME'] ?>">
                    <?php endif; ?>
                </a>

                <?php
                if ($arItem['LABEL']) { ?>
                    <div id="<?php echo $arItemIDs['STICKER_ID']; ?>" class="bx_stick average left top" title="<?php echo $arItem['LABEL_VALUE']; ?>">
                        <? echo $arItem['LABEL_VALUE']; ?>
                    </div>
                    <?php
                }
                if ($arItem['SECOND_PICT']) {
                    if ($arItem['LABEL']) {?>
                        <div id="<?php echo $arItemIDs['SECOND_STICKER_ID']; ?>" class="bx_stick average left top" title="<?php echo $arItem['LABEL_VALUE']; ?>">
                            <?php echo $arItem['LABEL_VALUE']; ?></div>
                        <?php
                    }
                }
                ?>
                <div class="catalog__info">
                    <div class="catalog__code">
                        Code:<span><?=$arItem['CODE']?></span>
                    </div>

                    <a class="catalog__title" href="<?= $arItem['DETAIL_PAGE_URL'] ?>"
                       title="<?= $productTitle ?>"
                       class="item-click"
                       data-id="<?= $arItem['ID'] ?>"
                       data-name="<?= $arItem['NAME'] ?>"
                       data-category="<?= $arResult['NAME'] ?>"
                       data-price="<?= $arItem['PRICES']['BASE']['DISCOUNT_VALUE'] ?>"
                    ><?= "Electrolux Professional " . $arItem['PROPERTIES']['Model']['VALUE'] . " " . $productTitle; ?>
                    </a>

                    <div class="catalog__description">
                        <div class="catalog__description-item">
                            Country: <span><?=$arItem['PROPERTIES']['Contry_of_origin']['VALUE']?></span>
                        </div>
<!--                        <div class="catalog__description-item">-->
<!--                            Shipping Status: <span>Orderable</span>-->
<!--                        </div>-->
                    </div>
                </div>
                <div class="catalog__right">
                    <div class="catalog__option">
                        <div id="<?=$arItemIDs['PRICE']; ?>" class="<?=$arItem['PRICES']['BASE']['VALUE'] == 0 ? '' : 'catalog__price'?>">
                            <?php
                            if ($arItem["PROPERTIES"]["SUBST_MODEL"]["VALUE"]) { ?>
                                <span class="no_price"><?= GetMessage('SUBSTITUTED_BY') ?>
                                    <a href="<?= $arItem['PROPERTIES']['SUBST_URL']['VALUE'] ?>">
                                    <?= $arItem["PROPERTIES"]["SUBST_MODEL"]["VALUE"] ?>
                                    (<?= $arItem["PROPERTIES"]["Start_End_Production"]["VALUE"] ?>)
                                    </a>
                                </span>
                            <?php
                            } elseif ($arItem['PRICES']['BASE']['VALUE'] == 0) {
                                $noPrice = true;
                                ?>
                            <?php
                            } elseif ($arItem['PRICES']['BASE']['VALUE'] != 0) {
                                $fl = true;

                                if (!empty($minPrice)) {

                                    if ('N' == $arParams['PRODUCT_DISPLAY_MODE'] && isset($arItem['OFFERS']) && !empty($arItem['OFFERS'])) {
                                        echo GetMessage(
                                            'CT_BCS_TPL_MESS_PRICE_SIMPLE_MODE',
                                            array(
                                                '#PRICE#' => $minPrice['PRINT_DISCOUNT_VALUE'],
                                                '#MEASURE#' => GetMessage(
                                                    'CT_BCS_TPL_MESS_MEASURE_SIMPLE_MODE',
                                                    array(
                                                        '#VALUE#' => $minPrice['CATALOG_MEASURE_RATIO'],
                                                        '#UNIT#' => $minPrice['CATALOG_MEASURE_NAME']
                                                    )
                                                )
                                            )
                                        );
                                    } else {
                                        if ($minPrice['VALUE'] != $minPrice['DISCOUNT_VALUE']) {
                                            echo "<p class='old_price price_eur'>".number_format(round($minPrice['VALUE']))."</p>";
                                        }?>
                                        <div class="price_flex">
                                            <?php
                                            echo "<div class='catalog__current'>€".number_format(round($minPrice['DISCOUNT_VALUE']))."</div>";

                                            if (SITE_ID !== 's1') {
                                                echo '<div class="catalog__separator">/</div>';
                                                echo "<div class='catalog__old'>$".number_format(round($arItem['PRICE_USD']))."</div>";
                                            }?>
                                        </div>
                                        <?php
                                    }
                                }
                                unset($minPrice);
                            }?>
                        </div>
                        <?php
                        if ($noPrice) {?>
                            <div class="catalog__unavailable"><?= GetMessage('CATALOG_TEMPORARILY_UNAVAILABLE') ?></div>
                            <?php
                        }
                        if ($fl) {?>
                            <div class="catalog__excl">
                                <?= GetMessage('CATALOG_EXCL_VAT') ?> <a href="<?= SHIPPING_URL ?>"><?= GetMessage('CATALOG_SHIPPING') ?></a>
                            </div>
                        <?php
                        }?>
                    </div>
                    <?php
                    if ($noPrice) {?>
                        <button type="button" class="btn --w100" data-modal="message">
                            <span><?= GetMessage('CATALOG_PRICE_REPLACEMENT_REQUEST') ?></span>
                        </button>
                        <?php
                    }
                    $showSubscribeBtn = false;
                    $compareBtnMessage = ($arParams['MESS_BTN_COMPARE'] != '' ? $arParams['MESS_BTN_COMPARE'] : GetMessage('CT_BCS_TPL_MESS_BTN_COMPARE'));
                    if (!isset($arItem['OFFERS']) || empty($arItem['OFFERS'])) {
                        if ($arItem['PRICES']['BASE']['VALUE'] != 0) {
                            if ($arItem['CAN_BUY']) {
                                if ('Y' == $arParams['USE_PRODUCT_QUANTITY']) { ?>
                                    <div class="bx_catalog_item_controls_blockone">
                                        <div style="display: none">
                                            <a id="<? echo $arItemIDs['QUANTITY_DOWN']; ?>" href="javascript:void(0)" class="bx_bt_button_type_2 bx_small" rel="nofollow">-</a>
                                            <input type="text" class="bx_col_input" id="<? echo $arItemIDs['QUANTITY']; ?>" name="<? echo $arParams["PRODUCT_QUANTITY_VARIABLE"]; ?>" value="<? echo $arItem['CATALOG_MEASURE_RATIO']; ?>">
                                            <a id="<? echo $arItemIDs['QUANTITY_UP']; ?>" href="javascript:void(0)" class="bx_bt_button_type_2 bx_small" rel="nofollow">+</a>
                                            <span id="<? echo $arItemIDs['QUANTITY_MEASURE']; ?>"><? echo $arItem['CATALOG_MEASURE_NAME']; ?></span>
                                        </div>
                                    </div>
                                    <?php
                                } ?>
                                <div id="<?= $arItemIDs['BASKET_ACTIONS']; ?>" class="bx_catalog_item_controls_blocktwo">
                                    <a class="item-add bx_bt_button bx_medium"
                                       onclick="ga('send', 'pageview', '/knopka-v-korzinu')"
                                       id="<? echo $arItemIDs['BUY_LINK']; ?>"
                                       href="javascript:void(0)"
                                       data-id="<?= $arItem['ID'] ?>"
                                       data-name="<?= $arItem['NAME'] ?>"
                                       data-category="<?= $arResult['NAME'] ?>"
                                       data-price="<?= $arItem['PRICES']['BASE']['DISCOUNT_VALUE'] ?>"
                                       rel="nofollow"
                                    ><?php
                                        if ($arParams['ADD_TO_BASKET_ACTION'] == 'BUY') {
                                            echo('' != $arParams['MESS_BTN_BUY'] ? $arParams['MESS_BTN_BUY'] : GetMessage('CT_BCS_TPL_MESS_BTN_BUY'));
                                        } else {
                                            echo '<button class="btn"><span>ADD TO CART</span><svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" /></svg></button>';
                                        }
                                        ?>
                                    </a>
                                </div>
                                <?php
                                if ($arParams['DISPLAY_COMPARE']) {
                                    ?>
                                    <div class="bx_catalog_item_controls_blocktwo">
                                    <a id="<?= $arItemIDs['COMPARE_LINK']; ?>" class="bx_bt_button_type_2 bx_medium" href="javascript:void(0)"><?= $compareBtnMessage; ?></a>
                                    </div>
                                    <?php
                                }
                            } else { ?>
                                <div id="<?= $arItemIDs['NOT_AVAILABLE_MESS']; ?>" class="bx_catalog_item_controls_blockone">
                                    <span class="bx_notavailable">
                                        <?php
                                        echo('' != $arParams['MESS_NOT_AVAILABLE'] ? $arParams['MESS_NOT_AVAILABLE'] : GetMessage('CT_BCS_TPL_MESS_PRODUCT_NOT_AVAILABLE'));
                                        ?>
                                    </span>
                                </div>
                                <?php
                                if ($arParams['DISPLAY_COMPARE'] || $showSubscribeBtn) { ?>
                                    <div class="bx_catalog_item_controls_blocktwo">
                                    <?php
                                    if ($arParams['DISPLAY_COMPARE']) { ?>
                                        <a id="<?= $arItemIDs['COMPARE_LINK']; ?>" class="bx_bt_button_type_2 bx_medium" href="javascript:void(0)"><? echo $compareBtnMessage; ?></a><?
                                    }
                                    if ($showSubscribeBtn) { ?>
                                        <a id="<? echo $arItemIDs['SUBSCRIBE_LINK']; ?>" class="bx_bt_button_type_2 bx_medium" href="javascript:void(0)">
                                        <?php
                                        echo('' != $arParams['MESS_BTN_SUBSCRIBE'] ? $arParams['MESS_BTN_SUBSCRIBE'] : GetMessage('CT_BCS_TPL_MESS_BTN_SUBSCRIBE'));
                                        ?>
                                        </a>
                                        <?php
                                    }
                                    ?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                            <div style="clear: both;"></div>
                            <?php
                        }?>
                    <?php
                    if (isset($arItem['DISPLAY_PROPERTIES']) && !empty($arItem['DISPLAY_PROPERTIES'])) {
                        foreach ($arItem['DISPLAY_PROPERTIES'] as $arOneProp) { ?>
                            <br><strong><?php echo $arOneProp['NAME']; ?></strong>
                            <?php
                            echo (
                                is_array($arOneProp['DISPLAY_VALUE'])
                                ? implode('<br>', $arOneProp['DISPLAY_VALUE'])
                                : $arOneProp['DISPLAY_VALUE']
                            );
                        }
                        ?>
<!--                99999-->
                </div>
                        <?php
                    }
                    $emptyProductProperties = empty($arItem['PRODUCT_PROPERTIES']);
                    if ('Y' == $arParams['ADD_PROPERTIES_TO_BASKET'] && !$emptyProductProperties) { ?>
                        <div id="<? echo $arItemIDs['BASKET_PROP_DIV']; ?>" style="display: none;">
                        <?php
                        if (!empty($arItem['PRODUCT_PROPERTIES_FILL'])) {
                            foreach ($arItem['PRODUCT_PROPERTIES_FILL'] as $propID => $propInfo) { ?>
                                <input type="hidden" name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]" value="<? echo htmlspecialcharsbx($propInfo['ID']); ?>">
                                <?php
                                if (isset($arItem['PRODUCT_PROPERTIES'][$propID]))
                                    unset($arItem['PRODUCT_PROPERTIES'][$propID]);
                            }
                        }
                        $emptyProductProperties = empty($arItem['PRODUCT_PROPERTIES']);
                        if (!$emptyProductProperties) { ?>
                            <table>
                                <?
                                foreach ($arItem['PRODUCT_PROPERTIES'] as $propID => $propInfo)
                                {
                                    ?>
                                    <tr>
                                        <td><? echo $arItem['PROPERTIES'][$propID]['NAME']; ?></td>
                                        <td>
                                            <?
                                            if (
                                                'L' == $arItem['PROPERTIES'][$propID]['PROPERTY_TYPE']
                                                && 'C' == $arItem['PROPERTIES'][$propID]['LIST_TYPE']
                                            )
                                            {
                                                foreach ($propInfo['VALUES'] as $valueID => $value)
                                                {
                                                    ?><label><input type="radio" name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]" value="<? echo $valueID; ?>" <? echo($valueID == $propInfo['SELECTED'] ? '"checked"' : ''); ?>><? echo $value; ?></label><br><?
                                                }
                                            } else
                                            {
                                                ?><select name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]"><?
                                                foreach ($propInfo['VALUES'] as $valueID => $value)
                                                {
                                                    ?>
                                                    <option value="<? echo $valueID; ?>" <? echo($valueID == $propInfo['SELECTED'] ? 'selected' : ''); ?>><? echo $value; ?></option><?
                                                }
                                                ?></select><?
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?
                                }
                                ?>
                            </table>
                            <?php
                        }
                            ?>
                        </div>
                        <?php
                    }
                        $arJSParams = array(
                            'PRODUCT_TYPE' => $arItem['CATALOG_TYPE'],
                            'SHOW_QUANTITY' => ($arParams['USE_PRODUCT_QUANTITY'] == 'Y'),
                            'SHOW_ADD_BASKET_BTN' => false,
                            'SHOW_BUY_BTN' => true,
                            'SHOW_ABSENT' => true,
                            'SHOW_OLD_PRICE' => ('Y' == $arParams['SHOW_OLD_PRICE']),
                            'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
                            'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y'),
                            'SHOW_DISCOUNT_PERCENT' => ('Y' == $arParams['SHOW_DISCOUNT_PERCENT']),
                            'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
                            'PRODUCT' => array(
                                'ID' => $arItem['ID'],
                                'NAME' => $productTitle,
                                'PICT' => ('Y' == $arItem['SECOND_PICT'] ? $arItem['PREVIEW_PICTURE_SECOND'] : $arItem['PREVIEW_PICTURE']),
                                'CAN_BUY' => $arItem["CAN_BUY"],
                                'SUBSCRIPTION' => ('Y' == $arItem['CATALOG_SUBSCRIPTION']),
                                'CHECK_QUANTITY' => $arItem['CHECK_QUANTITY'],
                                'MAX_QUANTITY' => $arItem['CATALOG_QUANTITY'],
                                'STEP_QUANTITY' => $arItem['CATALOG_MEASURE_RATIO'],
                                'QUANTITY_FLOAT' => is_double($arItem['CATALOG_MEASURE_RATIO']),
                                'SUBSCRIBE_URL' => $arItem['~SUBSCRIBE_URL'],
                                'BASIS_PRICE' => $arItem['MIN_BASIS_PRICE']
                            ),
                            'BASKET' => array(
                                'ADD_PROPS' => ('Y' == $arParams['ADD_PROPERTIES_TO_BASKET']),
                                'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                                'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
                                'EMPTY_PROPS' => $emptyProductProperties,
                                'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
                                'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
                            ),
                            'VISUAL' => array(
                                'ID' => $arItemIDs['ID'],
                                'PICT_ID' => ('Y' == $arItem['SECOND_PICT'] ? $arItemIDs['SECOND_PICT'] : $arItemIDs['PICT']),
                                'QUANTITY_ID' => $arItemIDs['QUANTITY'],
                                'QUANTITY_UP_ID' => $arItemIDs['QUANTITY_UP'],
                                'QUANTITY_DOWN_ID' => $arItemIDs['QUANTITY_DOWN'],
                                'PRICE_ID' => $arItemIDs['PRICE'],
                                'BUY_ID' => $arItemIDs['BUY_LINK'],
                                'BASKET_PROP_DIV' => $arItemIDs['BASKET_PROP_DIV'],
                                'BASKET_ACTIONS_ID' => $arItemIDs['BASKET_ACTIONS'],
                                'NOT_AVAILABLE_MESS' => $arItemIDs['NOT_AVAILABLE_MESS'],
                                'COMPARE_LINK_ID' => $arItemIDs['COMPARE_LINK']
                            ),
                            'LAST_ELEMENT' => $arItem['LAST_ELEMENT']
                        );
                        if ($arParams['DISPLAY_COMPARE'])
                        {
                            $arJSParams['COMPARE'] = array(
                                'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
                                'COMPARE_PATH' => $arParams['COMPARE_PATH']
                            );
                        }
                        unset($emptyProductProperties);
                        ?>
                        <script type="text/javascript">
                            var <? echo $strObName; ?> =
                            new JCCatalogSection(<? echo CUtil::PhpToJSObject($arJSParams, false, true); ?>);
                        </script><?
                    } else {
                    if ('Y' == $arParams['PRODUCT_DISPLAY_MODE'])
                    {
                    $canBuy = $arItem['JS_OFFERS'][$arItem['OFFERS_SELECTED']]['CAN_BUY'];
                    ?>
                        <div class="bx_catalog_item_controls no_touch">
                            <?
                            if ('Y' == $arParams['USE_PRODUCT_QUANTITY'])
                            {
                                ?>
                                <div class="bx_catalog_item_controls_blockone">
                                    <a id="<? echo $arItemIDs['QUANTITY_DOWN']; ?>" href="javascript:void(0)" class="bx_bt_button_type_2 bx_small" rel="nofollow">-</a>
                                    <input type="text" class="bx_col_input" id="<? echo $arItemIDs['QUANTITY']; ?>" name="<? echo $arParams["PRODUCT_QUANTITY_VARIABLE"]; ?>" value="<? echo $arItem['CATALOG_MEASURE_RATIO']; ?>">
                                    <a id="<? echo $arItemIDs['QUANTITY_UP']; ?>" href="javascript:void(0)" class="bx_bt_button_type_2 bx_small" rel="nofollow">+</a>
                                    <span id="<? echo $arItemIDs['QUANTITY_MEASURE']; ?>"></span>
                                </div>
                                <?
                            }
                            ?>
                            <div id="<? echo $arItemIDs['NOT_AVAILABLE_MESS']; ?>" class="bx_catalog_item_controls_blockone" style="display: <? echo($canBuy ? 'none' : ''); ?>;"><span class="bx_notavailable"><?
                                    echo('' != $arParams['MESS_NOT_AVAILABLE'] ? $arParams['MESS_NOT_AVAILABLE'] : GetMessage('CT_BCS_TPL_MESS_PRODUCT_NOT_AVAILABLE'));
                                    ?></span></div>
                            <div id="<? echo $arItemIDs['BASKET_ACTIONS']; ?>" class="bx_catalog_item_controls_blocktwo" style="display: <? echo($canBuy ? '' : 'none'); ?>;">
                                <a id="<? echo $arItemIDs['BUY_LINK']; ?>" class="bx_bt_button bx_medium" href="javascript:void(0)" rel="nofollow"><?
                                    if ($arParams['ADD_TO_BASKET_ACTION'] == 'BUY')
                                    {
                                        echo('' != $arParams['MESS_BTN_BUY'] ? $arParams['MESS_BTN_BUY'] : GetMessage('CT_BCS_TPL_MESS_BTN_BUY'));
                                    } else
                                    {
                                        echo('' != $arParams['MESS_BTN_ADD_TO_BASKET'] ? $arParams['MESS_BTN_ADD_TO_BASKET'] : GetMessage('CT_BCS_TPL_MESS_BTN_ADD_TO_BASKET'));
                                    }
                                    ?></a>
                            </div>
                            <?
                            if ($arParams['DISPLAY_COMPARE'])
                            {
                                ?>
                                <div class="bx_catalog_item_controls_blocktwo">
                                <a id="<? echo $arItemIDs['COMPARE_LINK']; ?>" class="bx_bt_button_type_2 bx_medium" href="javascript:void(0)"><? echo $compareBtnMessage; ?></a>
                                </div><?
                            }
                            ?>
                            <div style="clear: both;"></div>
                        </div>
                        <?
                        unset($canBuy);
                    }
                    else
                    {
                        ?>
                        <div class="bx_catalog_item_controls no_touch">
                            <a class="bx_bt_button_type_2 bx_medium" href="<? echo $arItem['DETAIL_PAGE_URL']; ?>"><?
                                echo('' != $arParams['MESS_BTN_DETAIL'] ? $arParams['MESS_BTN_DETAIL'] : GetMessage('CT_BCS_TPL_MESS_BTN_DETAIL'));
                                ?></a>
                        </div>
                    <?php
                    }
                    ?>
                        <div class="bx_catalog_item_controls touch">
                            <a class="bx_bt_button_type_2 bx_medium" href="<? echo $arItem['DETAIL_PAGE_URL']; ?>"><?
                                echo('' != $arParams['MESS_BTN_DETAIL'] ? $arParams['MESS_BTN_DETAIL'] : GetMessage('CT_BCS_TPL_MESS_BTN_DETAIL'));
                                ?></a>
                        </div>
                    <?
                    $boolShowOfferProps = ('Y' == $arParams['PRODUCT_DISPLAY_MODE'] && $arItem['OFFERS_PROPS_DISPLAY']);
                    $boolShowProductProps = (isset($arItem['DISPLAY_PROPERTIES']) && !empty($arItem['DISPLAY_PROPERTIES']));
                    if ($boolShowProductProps || $boolShowOfferProps)
                    {
                    ?>
                        <div class="bx_catalog_item_articul">
                            <?
                            if ($boolShowProductProps)
                            {
                                foreach ($arItem['DISPLAY_PROPERTIES'] as $arOneProp)
                                {
                                    ?><br><strong><? echo $arOneProp['NAME']; ?></strong> <?
                                    echo(
                                    is_array($arOneProp['DISPLAY_VALUE'])
                                        ? implode(' / ', $arOneProp['DISPLAY_VALUE'])
                                        : $arOneProp['DISPLAY_VALUE']
                                    );
                                }
                            }
                            if ($boolShowOfferProps)
                            {
                                ?>
                                <span id="<? echo $arItemIDs['DISPLAY_PROP_DIV']; ?>" style="display: none;"></span>
                                <?
                            }
                            ?>
                        </div>
                        <?
                    }
                        if ('Y' == $arParams['PRODUCT_DISPLAY_MODE'])
                        {
                        if (!empty($arItem['OFFERS_PROP']))
                        {
                            $arSkuProps = array();
                            ?>
                            <div class="bx_catalog_item_scu" id="<? echo $arItemIDs['PROP_DIV']; ?>"><?
                                foreach ($arSkuTemplate as $code => $strTemplate)
                                {
                                    if (!isset($arItem['OFFERS_PROP'][$code]))
                                        continue;
                                    echo '<div>', str_replace('#ITEM#_prop_', $arItemIDs['PROP'], $strTemplate), '</div>';
                                }
                                foreach ($arResult['SKU_PROPS'] as $arOneProp)
                                {
                                    if (!isset($arItem['OFFERS_PROP'][$arOneProp['CODE']]))
                                        continue;
                                    $arSkuProps[] = array(
                                        'ID' => $arOneProp['ID'],
                                        'SHOW_MODE' => $arOneProp['SHOW_MODE'],
                                        'VALUES_COUNT' => $arOneProp['VALUES_COUNT']
                                    );
                                }
                                foreach ($arItem['JS_OFFERS'] as &$arOneJs)
                                {
                                    if (0 < $arOneJs['PRICE']['DISCOUNT_DIFF_PERCENT'])
                                    {
                                        $arOneJs['PRICE']['DISCOUNT_DIFF_PERCENT'] = '-' . $arOneJs['PRICE']['DISCOUNT_DIFF_PERCENT'] . '%';
                                        $arOneJs['BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'] = '-' . $arOneJs['BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'] . '%';
                                    }
                                }
                                unset($arOneJs);
                                ?></div><?
                        if ($arItem['OFFERS_PROPS_DISPLAY'])
                        {
                            foreach ($arItem['JS_OFFERS'] as $keyOffer => $arJSOffer)
                            {
                                $strProps = '';
                                if (!empty($arJSOffer['DISPLAY_PROPERTIES']))
                                {
                                    foreach ($arJSOffer['DISPLAY_PROPERTIES'] as $arOneProp)
                                    {
                                        $strProps .= '<br>' . $arOneProp['NAME'] . ' <strong>' . (
                                            is_array($arOneProp['VALUE'])
                                                ? implode(' / ', $arOneProp['VALUE'])
                                                : $arOneProp['VALUE']
                                            ) . '</strong>';
                                    }
                                }
                                $arItem['JS_OFFERS'][$keyOffer]['DISPLAY_PROPERTIES'] = $strProps;
                            }
                        }
                        $arJSParams = array(
                            'PRODUCT_TYPE' => $arItem['CATALOG_TYPE'],
                            'SHOW_QUANTITY' => ($arParams['USE_PRODUCT_QUANTITY'] == 'Y'),
                            'SHOW_ADD_BASKET_BTN' => false,
                            'SHOW_BUY_BTN' => true,
                            'SHOW_ABSENT' => true,
                            'SHOW_SKU_PROPS' => $arItem['OFFERS_PROPS_DISPLAY'],
                            'SECOND_PICT' => $arItem['SECOND_PICT'],
                            'SHOW_OLD_PRICE' => ('Y' == $arParams['SHOW_OLD_PRICE']),
                            'SHOW_DISCOUNT_PERCENT' => ('Y' == $arParams['SHOW_DISCOUNT_PERCENT']),
                            'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
                            'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y'),
                            'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
                            'DEFAULT_PICTURE' => array(
                                'PICTURE' => $arItem['PRODUCT_PREVIEW'],
                                'PICTURE_SECOND' => $arItem['PRODUCT_PREVIEW_SECOND']
                            ),
                            'VISUAL' => array(
                                'ID' => $arItemIDs['ID'],
                                'PICT_ID' => $arItemIDs['PICT'],
                                'SECOND_PICT_ID' => $arItemIDs['SECOND_PICT'],
                                'QUANTITY_ID' => $arItemIDs['QUANTITY'],
                                'QUANTITY_UP_ID' => $arItemIDs['QUANTITY_UP'],
                                'QUANTITY_DOWN_ID' => $arItemIDs['QUANTITY_DOWN'],
                                'QUANTITY_MEASURE' => $arItemIDs['QUANTITY_MEASURE'],
                                'PRICE_ID' => $arItemIDs['PRICE'],
                                'TREE_ID' => $arItemIDs['PROP_DIV'],
                                'TREE_ITEM_ID' => $arItemIDs['PROP'],
                                'BUY_ID' => $arItemIDs['BUY_LINK'],
                                'ADD_BASKET_ID' => $arItemIDs['ADD_BASKET_ID'],
                                'DSC_PERC' => $arItemIDs['DSC_PERC'],
                                'SECOND_DSC_PERC' => $arItemIDs['SECOND_DSC_PERC'],
                                'DISPLAY_PROP_DIV' => $arItemIDs['DISPLAY_PROP_DIV'],
                                'BASKET_ACTIONS_ID' => $arItemIDs['BASKET_ACTIONS'],
                                'NOT_AVAILABLE_MESS' => $arItemIDs['NOT_AVAILABLE_MESS'],
                                'COMPARE_LINK_ID' => $arItemIDs['COMPARE_LINK']
                            ),
                            'BASKET' => array(
                                'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                                'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
                                'SKU_PROPS' => $arItem['OFFERS_PROP_CODES'],
                                'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
                                'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
                            ),
                            'PRODUCT' => array(
                                'ID' => $arItem['ID'],
                                'NAME' => $productTitle
                            ),
                            'OFFERS' => $arItem['JS_OFFERS'],
                            'OFFER_SELECTED' => $arItem['OFFERS_SELECTED'],
                            'TREE_PROPS' => $arSkuProps,
                            'LAST_ELEMENT' => $arItem['LAST_ELEMENT']
                        );
                        if ($arParams['DISPLAY_COMPARE'])
                        {
                            $arJSParams['COMPARE'] = array(
                                'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
                                'COMPARE_PATH' => $arParams['COMPARE_PATH']
                            );
                        }
                        ?>
                            <script type="text/javascript">
                                var <? echo $strObName; ?> =
                                new JCCatalogSection(<? echo CUtil::PhpToJSObject($arJSParams, false, true); ?>);
                            </script>
                        <?
                        }
                        }
                        else
                        {
                        $arJSParams = array(
                            'PRODUCT_TYPE' => $arItem['CATALOG_TYPE'],
                            'SHOW_QUANTITY' => false,
                            'SHOW_ADD_BASKET_BTN' => false,
                            'SHOW_BUY_BTN' => false,
                            'SHOW_ABSENT' => false,
                            'SHOW_SKU_PROPS' => false,
                            'SECOND_PICT' => $arItem['SECOND_PICT'],
                            'SHOW_OLD_PRICE' => ('Y' == $arParams['SHOW_OLD_PRICE']),
                            'SHOW_DISCOUNT_PERCENT' => ('Y' == $arParams['SHOW_DISCOUNT_PERCENT']),
                            'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
                            'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y'),
                            'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
                            'DEFAULT_PICTURE' => array(
                                'PICTURE' => $arItem['PRODUCT_PREVIEW'],
                                'PICTURE_SECOND' => $arItem['PRODUCT_PREVIEW_SECOND']
                            ),
                            'VISUAL' => array(
                                'ID' => $arItemIDs['ID'],
                                'PICT_ID' => $arItemIDs['PICT'],
                                'SECOND_PICT_ID' => $arItemIDs['SECOND_PICT'],
                                'QUANTITY_ID' => $arItemIDs['QUANTITY'],
                                'QUANTITY_UP_ID' => $arItemIDs['QUANTITY_UP'],
                                'QUANTITY_DOWN_ID' => $arItemIDs['QUANTITY_DOWN'],
                                'QUANTITY_MEASURE' => $arItemIDs['QUANTITY_MEASURE'],
                                'PRICE_ID' => $arItemIDs['PRICE'],
                                'TREE_ID' => $arItemIDs['PROP_DIV'],
                                'TREE_ITEM_ID' => $arItemIDs['PROP'],
                                'BUY_ID' => $arItemIDs['BUY_LINK'],
                                'ADD_BASKET_ID' => $arItemIDs['ADD_BASKET_ID'],
                                'DSC_PERC' => $arItemIDs['DSC_PERC'],
                                'SECOND_DSC_PERC' => $arItemIDs['SECOND_DSC_PERC'],
                                'DISPLAY_PROP_DIV' => $arItemIDs['DISPLAY_PROP_DIV'],
                                'BASKET_ACTIONS_ID' => $arItemIDs['BASKET_ACTIONS'],
                                'NOT_AVAILABLE_MESS' => $arItemIDs['NOT_AVAILABLE_MESS'],
                                'COMPARE_LINK_ID' => $arItemIDs['COMPARE_LINK']
                            ),
                            'BASKET' => array(
                                'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                                'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
                                'SKU_PROPS' => $arItem['OFFERS_PROP_CODES'],
                                'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
                                'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
                            ),
                            'PRODUCT' => array(
                                'ID' => $arItem['ID'],
                                'NAME' => $productTitle
                            ),
                            'OFFERS' => array(),
                            'OFFER_SELECTED' => 0,
                            'TREE_PROPS' => array(),
                            'LAST_ELEMENT' => $arItem['LAST_ELEMENT']
                        );
                        if ($arParams['DISPLAY_COMPARE'])
                        {
                            $arJSParams['COMPARE'] = array(
                                'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
                                'COMPARE_PATH' => $arParams['COMPARE_PATH']
                            );
                        }
                        ?>
                            <script type="text/javascript">
                                var <?php echo $strObName; ?> =
                                new JCCatalogSection(<?php echo CUtil::PhpToJSObject($arJSParams, false, true); ?>);
                            </script>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div><?php
            }
            ?>
            <div style="clear: both;"></div>
<!--        888888-->
	    </div>
        <?php
        if ($arParams["DISPLAY_BOTTOM_PAGER"] && $arResult['NAV_RESULT']->NavPageCount > 1) {
            echo $arResult["NAV_STRING"];
        }
        ?>
<!--    12345-->
    </div>
</section>


	<?php include __DIR__ . '/include/see_also.php'?>
	<?php include __DIR__ . '/include/viewed_products.php'?>

	<script type="text/javascript">
		BX.message({
			BTN_MESSAGE_BASKET_REDIRECT: '<? echo GetMessageJS('CT_BCS_CATALOG_BTN_MESSAGE_BASKET_REDIRECT'); ?>',
			BASKET_URL: '<? echo $arParams["BASKET_URL"]; ?>',
			ADD_TO_BASKET_OK: '<? echo GetMessageJS('ADD_TO_BASKET_OK'); ?>',
			TITLE_ERROR: '<? echo GetMessageJS('CT_BCS_CATALOG_TITLE_ERROR') ?>',
			TITLE_BASKET_PROPS: '<? echo GetMessageJS('CT_BCS_CATALOG_TITLE_BASKET_PROPS') ?>',
			TITLE_SUCCESSFUL: '<? echo GetMessageJS('ADD_TO_BASKET_OK'); ?>',
			BASKET_UNKNOWN_ERROR: '<? echo GetMessageJS('CT_BCS_CATALOG_BASKET_UNKNOWN_ERROR') ?>',
			BTN_MESSAGE_SEND_PROPS: '<? echo GetMessageJS('CT_BCS_CATALOG_BTN_MESSAGE_SEND_PROPS'); ?>',
			BTN_MESSAGE_CLOSE: '<? echo GetMessageJS('CT_BCS_CATALOG_BTN_MESSAGE_CLOSE') ?>',
			BTN_MESSAGE_CLOSE_POPUP: '<? echo GetMessageJS('CT_BCS_CATALOG_BTN_MESSAGE_CLOSE_POPUP'); ?>',
			COMPARE_MESSAGE_OK: '<? echo GetMessageJS('CT_BCS_CATALOG_MESS_COMPARE_OK') ?>',
			COMPARE_UNKNOWN_ERROR: '<? echo GetMessageJS('CT_BCS_CATALOG_MESS_COMPARE_UNKNOWN_ERROR') ?>',
			COMPARE_TITLE: '<? echo GetMessageJS('CT_BCS_CATALOG_MESS_COMPARE_TITLE') ?>',
			BTN_MESSAGE_COMPARE_REDIRECT: '<? echo GetMessageJS('CT_BCS_CATALOG_BTN_MESSAGE_COMPARE_REDIRECT') ?>',
			SITE_ID: '<? echo SITE_ID; ?>'
		});
	</script>
	<?php
}
?>
<? if ($arResult['NAV_RESULT']->NavPageNomer == 1): ?>
	<section class="section --editor">
        <div class="wrap">
            <?php
            if ($tmpStr[1])
            {
                echo $tmpStr[1];
            }
            else
            {
                $section_id = $arResult["ID"];
                $rsResult = CIBlockSection::GetList(
                    array("SORT" => "ASC"), array(
                    "IBLOCK_ID" => $IBLOCK_ID,
                    "ID" => $arResult["ID"],
                ),
                    false,
                    array($ufProducts)
                );

                if ($secResult = $rsResult->GetNext())
                {
                    $res = CIBlockElement::GetByID($secResult[$ufProducts]);
                    if ($ar_res = $res->GetNext())
                    {
                        echo $ar_res["PREVIEW_TEXT"];
                    }
                }
            }
            ?>
            <p><?= GetMessage('CATALOG_PAGE_SEO_TEXT', ['%TITLE%' => $catalogTitle]) ?></p>
        </div>
	</section>
<? endif; ?>
