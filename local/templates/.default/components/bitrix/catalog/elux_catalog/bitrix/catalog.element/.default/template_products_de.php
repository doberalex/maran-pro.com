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

$IBLOCK_ID = IBLOCK_ID_CATALOG_PRODUCTS;

if(SITE_ID === 's1')
{
	$propertyModel = 'Modell';
	$propertyBrand = 'Marke';

	$shippingStatus = trim($arResult['PROPERTIES']['Lieferstatus']['VALUE']);
}
else
{
	$propertyModel = 'Model';
	$propertyBrand = 'Brand';

	$shippingStatus = trim($arResult['PROPERTIES']['Shipping_Status']['VALUE']);
}

$model = $arResult['PROPERTIES'][$propertyModel]['VALUE'];

$title_seo = 'Kaufen Sie ' . $arResult['PROPERTIES']['Marke']['VALUE'] . ' ' . $arResult['PROPERTIES']['title']['VALUE'] . ' ' . $model . ' (Code ' . $arResult["NAME"] . ') online zu einem günstigen Preis (pris, prijs, cena, hinta).';

$this->setFrameMode(true);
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

$strMainID = $this->GetEditAreaId($arResult['ID']);
$arItemIDs = array(
	'ID' => $strMainID,
	'PICT' => $strMainID . '_pict',
	'DISCOUNT_PICT_ID' => $strMainID . '_dsc_pict',
	'STICKER_ID' => $strMainID . '_sticker',
	'BIG_SLIDER_ID' => $strMainID . '_big_slider',
	'BIG_IMG_CONT_ID' => $strMainID . '_bigimg_cont',
	'SLIDER_CONT_ID' => $strMainID . '_slider_cont',
	'SLIDER_LIST' => $strMainID . '_slider_list',
	'SLIDER_LEFT' => $strMainID . '_slider_left',
	'SLIDER_RIGHT' => $strMainID . '_slider_right',
	'OLD_PRICE' => $strMainID . '_old_price',
	'PRICE' => $strMainID . '_price',
	'DISCOUNT_PRICE' => $strMainID . '_price_discount',
	'SLIDER_CONT_OF_ID' => $strMainID . '_slider_cont_',
	'SLIDER_LIST_OF_ID' => $strMainID . '_slider_list_',
	'SLIDER_LEFT_OF_ID' => $strMainID . '_slider_left_',
	'SLIDER_RIGHT_OF_ID' => $strMainID . '_slider_right_',
	'QUANTITY' => $strMainID . '_quantity',
	'QUANTITY_DOWN' => $strMainID . '_quant_down',
	'QUANTITY_UP' => $strMainID . '_quant_up',
	'QUANTITY_MEASURE' => $strMainID . '_quant_measure',
	'QUANTITY_LIMIT' => $strMainID . '_quant_limit',
	'BASIS_PRICE' => $strMainID . '_basis_price',
	'BUY_LINK' => $strMainID . '_buy_link',
	'ADD_BASKET_LINK' => $strMainID . '_add_basket_link',
	'BASKET_ACTIONS' => $strMainID . '_basket_actions',
	'NOT_AVAILABLE_MESS' => $strMainID . '_not_avail',
	'COMPARE_LINK' => $strMainID . '_compare_link',
	'PROP' => $strMainID . '_prop_',
	'PROP_DIV' => $strMainID . '_skudiv',
	'DISPLAY_PROP_DIV' => $strMainID . '_sku_prop',
	'OFFER_GROUP' => $strMainID . '_set_group_',
	'BASKET_PROP_DIV' => $strMainID . '_basket_prop',
);
$strObName = 'ob' . preg_replace("/[^a-zA-Z0-9_]/", "x", $strMainID);
$templateData['JS_OBJ'] = $strObName;

$strTitle = (
isset($arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"]) && $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"] != ''
	? $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"]
	: $arResult['NAME']
);
$strAlt = (
isset($arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"]) && $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"] != ''
	? $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"]
	: $arResult['NAME']
);
?>
<section class="product">
    <div class="wrap">
        <div class="product__inner" id="<?php echo $arItemIDs['ID']; ?>" itemscope itemtype="https://schema.org/Product">
            <?php
            if ('Y' == $arParams['DISPLAY_NAME']) {	?>
                <div class="hidden hidden-item"
                     data-id="<?= $arResult['ID'] ?>"
                     data-name="<?= $arResult['NAME'] ?>"
                     data-category="<?= $arResult['SECTION']['NAME'] ?>"
                     data-price="<?= round($arResult['PRICES']['BASE']['DISCOUNT_VALUE']) ?>">
                </div>

                <div class="product__info">
                    <div class="product__code">Code: <?=$arResult['CODE']?></div>
                    <h1 itemprop="name" class="product__title">
                        <?= $arResult['NEW_NAME'] ?>
                    </h1>

                    <form action="?">
                        <?php
                        $minPrice = (isset($arResult['RATIO_PRICE']) ? $arResult['RATIO_PRICE'] : $arResult['MIN_PRICE']);
                        $boolDiscountShow = (0 < $minPrice['DISCOUNT_DIFF']);

                        if ($arResult["PROPERTIES"]["SUBST_MODEL"]["VALUE"]) { ?>
                            <span class="no_price"><?= GetMessage('SUBSTITUTED_BY') ?>
                                <a href="<?= $arResult['PROPERTIES']['SUBST_URL']['VALUE'] ?>">
                                    <?= $arResult["PROPERTIES"]["SUBST_MODEL"]["VALUE"] ?>
                                    (<?= $arResult["PROPERTIES"]["Start_End_Production"]["VALUE"] ?>)
                                </a>
                            </span>
                            <?php
                        }
                        if ($arResult['PRICES']['BASE']['VALUE'] == 0) { ?>
                            <span class="no_price"><?= GetMessage('CATALOG_TEMPORARILY_UNAVAILABLE') ?></span>
                            <span class="no_price">
                                <a href="<?= $arResult['SECTION']['SECTION_PAGE_URL'] ?>"><?= GetMessage('CATALOG_SIMILAR_MODELS') ?></a>
                            </span>
                            <div class="product__footer">
                                <span class="btn" data-modal="message">
                                    <?= GetMessage('CATALOG_PRICE_REPLACEMENT_REQUEST') ?>
                                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" />
                                    </svg>
                                </span>
                            </div>
                            <?php
                        }
                        if ($arResult['PRICES']['BASE']['VALUE'] != 0) { ?>
                            <div itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                                <meta itemprop="priceCurrency" content="EUR"/>
                                <meta itemprop="price" content="<?= round($arResult['PRICES']['BASE']['UNROUND_DISCOUNT_VALUE']) ?>"/>

                                <div class="product__price" id="<?= $arItemIDs['PRICE'] ?>">
                                    €<?= number_format(round($arResult['PRICES']['BASE']['DISCOUNT_VALUE'])) ?>
                                    <?php if (SITE_ID !== 's1') { ?>
                                        <span class="price_usd price_usd_big">/$<?= number_format(round($arResult['PRICE_USD'])) ?></span>
                                        <?php
                                    } ?>
                                </div>
                                <?php
                                if ($arResult['PRICES']['BASE']['VALUE'] > 0 && $arParams['SHOW_OLD_PRICE'] == 'Y') { ?>
                                    <div class="product__offer">
                                        <div class="product__vat"><?= GetMessage('CATALOG_EXCL_VAT') ?> <a href="<?= SHIPPING_URL ?>"><?= GetMessage('CATALOG_SHIPPING') ?></a></div>
                                        <div class="product__special">
                                            <div class="item_discount_val" <?= $boolDiscountShow ? '' : ' style="display: none"' ?>><?= '&nbsp;| &nbsp;' . GetMessage('CATALOG_LIST_PRICE') ?>:&nbsp;</div>
                                            <div class="item_old_price  price_eur" id="<?= $arItemIDs['OLD_PRICE'] ?>"<?= $boolDiscountShow ? '' : ' style="display: none"' ?>><?= $boolDiscountShow ? number_format($minPrice['VALUE']) : ''?></div>
                                            <?php if ($arResult['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT']) { ?>
                                                <div class="item_discount_val"><span><?= GetMessage('CATALOG_SPECIAL_OFFER') ?>: -<?= $arResult['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT'] ?>%</span></div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>

                                <?php
                                unset($minPrice);
                                if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS']) { ?>
                                    <div class="item_info_section">
                                        <?php
                                        if (!empty($arResult['DISPLAY_PROPERTIES'])) { ?>
                                            <dl>
                                                <?php
                                                foreach ($arResult['DISPLAY_PROPERTIES'] as &$arOneProp) { ?>
                                                    <dt><?php echo $arOneProp['NAME']; ?></dt>
                                                    <dd><?php
                                                        echo (
                                                            is_array($arOneProp['DISPLAY_VALUE'])
                                                            ? implode(' / ', $arOneProp['DISPLAY_VALUE'])
                                                            : $arOneProp['DISPLAY_VALUE']
                                                        ); ?>
                                                    </dd>
                                                    <?php
                                                }
                                                unset($arOneProp);
                                                ?>
                                            </dl>
                                            <?php
                                        }
                                        if ($arResult['SHOW_OFFERS_PROPS'])	{ ?>
                                            <dl id="<?php echo $arItemIDs['DISPLAY_PROP_DIV'] ?>" style="display: none;"></dl>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <?php
                                }
                                if ('' != $arResult['PREVIEW_TEXT']) {
                                    if ('S' == $arParams['DISPLAY_PREVIEW_TEXT_MODE']
                                        || ('E' == $arParams['DISPLAY_PREVIEW_TEXT_MODE'] && '' == $arResult['DETAIL_TEXT'])) {	?>
                                        <div class="item_info_section">
                                            <?php
                                            echo('html' == $arResult['PREVIEW_TEXT_TYPE'] ? $arResult['PREVIEW_TEXT'] : '<p>' . $arResult['PREVIEW_TEXT'] . '</p>');?>
                                        </div>
                                        <?php
                                    }
                                }
                                if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS']) && !empty($arResult['OFFERS_PROP'])) {
                                    $arSkuProps = array();?>
                                    <div class="item_info_section" style="padding-right:150px;" id="<?php echo $arItemIDs['PROP_DIV']; ?>">
                                        <?php
                                        foreach ($arResult['SKU_PROPS'] as &$arProp) {
                                            if (!isset($arResult['OFFERS_PROP'][$arProp['CODE']]))
                                                continue;
                                            $arSkuProps[] = array(
                                                'ID' => $arProp['ID'],
                                                'SHOW_MODE' => $arProp['SHOW_MODE'],
                                                'VALUES_COUNT' => $arProp['VALUES_COUNT']
                                            );
                                            if ('TEXT' == $arProp['SHOW_MODE'])
                                            {
                                                if (5 < $arProp['VALUES_COUNT']) {
                                                    $strClass = 'bx_item_detail_size full';
                                                    $strOneWidth = (100 / $arProp['VALUES_COUNT']) . '%';
                                                    $strWidth = (20 * $arProp['VALUES_COUNT']) . '%';
                                                    $strSlideStyle = '';
                                                } else {
                                                    $strClass = 'bx_item_detail_size';
                                                    $strOneWidth = '20%';
                                                    $strWidth = '100%';
                                                    $strSlideStyle = 'display: none;';
                                                } ?>
                                                <div class="<? echo $strClass; ?>" id="<? echo $arItemIDs['PROP'] . $arProp['ID']; ?>_cont">
                                                    <span class="bx_item_section_name_gray"><? echo htmlspecialcharsex($arProp['NAME']); ?></span>
                                                    <div class="bx_size_scroller_container">
                                                        <div class="bx_size">
                                                            <ul id="<? echo $arItemIDs['PROP'] . $arProp['ID']; ?>_list" style="width: <? echo $strWidth; ?>;margin-left:0%;">
                                                                <?
                                                                foreach ($arProp['VALUES'] as $arOneValue)
                                                                {
                                                                    $arOneValue['NAME'] = htmlspecialcharsbx($arOneValue['NAME']);
                                                                    ?>
                                                                    <li data-treevalue="<? echo $arProp['ID'] . '_' . $arOneValue['ID']; ?>" data-onevalue="<? echo $arOneValue['ID']; ?>" style="width: <? echo $strOneWidth; ?>; display: none;">
                                                                        <i title="<? echo $arOneValue['NAME']; ?>"></i><span class="cnt" title="<? echo $arOneValue['NAME']; ?>"><? echo $arOneValue['NAME']; ?></span>
                                                                    </li>
                                                                    <?
                                                                }
                                                                ?>
                                                            </ul>
                                                        </div>
                                                        <div class="bx_slide_left" style="<? echo $strSlideStyle; ?>" id="<? echo $arItemIDs['PROP'] . $arProp['ID']; ?>_left" data-treevalue="<? echo $arProp['ID']; ?>"></div>
                                                        <div class="bx_slide_right" style="<? echo $strSlideStyle; ?>" id="<? echo $arItemIDs['PROP'] . $arProp['ID']; ?>_right" data-treevalue="<? echo $arProp['ID']; ?>"></div>
                                                    </div>
                                                </div>
                                                <?php
                                            } elseif ('PICT' == $arProp['SHOW_MODE']) {
                                                if (5 < $arProp['VALUES_COUNT']) {
                                                    $strClass = 'bx_item_detail_scu full';
                                                    $strOneWidth = (100 / $arProp['VALUES_COUNT']) . '%';
                                                    $strWidth = (20 * $arProp['VALUES_COUNT']) . '%';
                                                    $strSlideStyle = '';
                                                } else {
                                                    $strClass = 'bx_item_detail_scu';
                                                    $strOneWidth = '20%';
                                                    $strWidth = '100%';
                                                    $strSlideStyle = 'display: none;';
                                                } ?>
                                                <div class="<? echo $strClass; ?>" id="<? echo $arItemIDs['PROP'] . $arProp['ID']; ?>_cont">
                                                    <span class="bx_item_section_name_gray"><? echo htmlspecialcharsex($arProp['NAME']); ?></span>
                                                    <div class="bx_scu_scroller_container">
                                                        <div class="bx_scu">
                                                            <ul id="<?php echo $arItemIDs['PROP'] . $arProp['ID']; ?>_list" style="width: <? echo $strWidth; ?>;margin-left:0%;">
                                                                <?php
                                                                foreach ($arProp['VALUES'] as $arOneValue) {
                                                                    $arOneValue['NAME'] = htmlspecialcharsbx($arOneValue['NAME']);?>
                                                                    <li data-treevalue="<? echo $arProp['ID'] . '_' . $arOneValue['ID'] ?>" data-onevalue="<? echo $arOneValue['ID']; ?>" style="width: <? echo $strOneWidth; ?>; padding-top: <? echo $strOneWidth; ?>; display: none;">
                                                                        <i title="<? echo $arOneValue['NAME']; ?>"></i>
                                                                        <span class="cnt"><span class="cnt_item" style="background-image:url('<? echo $arOneValue['PICT']['SRC']; ?>');" title="<? echo $arOneValue['NAME']; ?>"></span></span>
                                                                    </li>
                                                                    <?php
                                                                } ?>
                                                            </ul>
                                                        </div>
                                                        <div class="bx_slide_left" style="<? echo $strSlideStyle; ?>" id="<?php echo $arItemIDs['PROP'] . $arProp['ID']; ?>_left" data-treevalue="<?php echo $arProp['ID']; ?>"></div>
                                                        <div class="bx_slide_right" style="<? echo $strSlideStyle; ?>" id="<?php echo $arItemIDs['PROP'] . $arProp['ID']; ?>_right" data-treevalue="<?php echo $arProp['ID']; ?>"></div>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                        unset($arProp);
                                        ?>
                                    </div>
                                    <?php
                                }

                                if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])) {
                                    $canBuy = $arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['CAN_BUY'];
                                } else {
                                    $canBuy = $arResult['CAN_BUY'];
                                }
                                $buyBtnMessage = ($arParams['MESS_BTN_BUY'] != '' ? $arParams['MESS_BTN_BUY'] : GetMessage('CT_BCE_CATALOG_BUY'));
                                $addToBasketBtnMessage = ($arParams['MESS_BTN_ADD_TO_BASKET'] != '' ? $arParams['MESS_BTN_ADD_TO_BASKET'] : GetMessage('CT_BCE_CATALOG_ADD'));
                                $notAvailableMessage = ($arParams['MESS_NOT_AVAILABLE'] != '' ? $arParams['MESS_NOT_AVAILABLE'] : GetMessageJS('CT_BCE_CATALOG_NOT_AVAILABLE'));
                                $showBuyBtn = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION']);
                                $showAddBtn = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION']);

                                $showSubscribeBtn = false;
                                $compareBtnMessage = ($arParams['MESS_BTN_COMPARE'] != '' ? $arParams['MESS_BTN_COMPARE'] : GetMessage('CT_BCE_CATALOG_COMPARE'));?>
                                <div class="product__footer">
                                    <?php
                                    if ($arParams['USE_PRODUCT_QUANTITY'] == 'Y') {
                                        if ($arParams['SHOW_BASIS_PRICE'] == 'Y') {
                                            $basisPriceInfo = array(
                                                '#PRICE#' => $arResult['MIN_BASIS_PRICE']['PRINT_DISCOUNT_VALUE'],
                                                '#MEASURE#' => (isset($arResult['CATALOG_MEASURE_NAME']) ? $arResult['CATALOG_MEASURE_NAME'] : '')
                                            );
                                        } ?>
                                        <div class="counter">
                                            <button type="button" class="counter__decrement" id="<?php echo $arItemIDs['QUANTITY_DOWN']; ?>">-</button>
                                            <input id="<?php echo $arItemIDs['QUANTITY']; ?>" type="text" class="item-num-input" value="<?php echo(isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])
                                                       ? 1
                                                       : $arResult['CATALOG_MEASURE_RATIO']
                                                   ); ?>">

                                            <button type="button" class="counter__increment" id="<?php echo $arItemIDs['QUANTITY_UP']; ?>">+</button>
                                        </div>
                                        <?php
                                        if ($arParams['DISPLAY_COMPARE'] || $showSubscribeBtn) { ?>
                                            <span class="item_buttons_counter_block">
                                                <?php
                                                if ($arParams['DISPLAY_COMPARE']) { ?>
                                                    <a href="javascript:void(0);" class="bx_big bx_bt_button_type_2 bx_cart" id="<? echo $arItemIDs['COMPARE_LINK']; ?>"><? echo $compareBtnMessage; ?></a>
                                                    <?php
                                                }
                                                if ($showSubscribeBtn) {

                                                } ?>
                                            </span>
                                            <?php
                                        } ?>
                                        <span id="<?php echo $arItemIDs['BASKET_ACTIONS']; ?>">
                                        <?php
                                            if ($showBuyBtn) { ?>
                                                <a href="javascript:void(0);" class="bx_big bx_bt_button bx_cart" id="<? echo $arItemIDs['BUY_LINK']; ?>">
                                                        <? echo $buyBtnMessage; ?></a>
                                                <?php
                                            }
                                            if ($showAddBtn) { ?>
                                                <a class="item-add btn-item btn btn-main --red"
                                                    onclick="ga('send', 'pageview', '/knopka-v-korzinu')"
                                                    href="javascript:void(0);"
                                                    data-id="<?= $arResult['ID'] ?>"
                                                    data-name="<?= $arResult['NAME'] ?>"
                                                    data-category="<?= $arResult['SECTION']['NAME'] ?>"
                                                    data-price="<?= round($arResult['PRICES']['BASE']['DISCOUNT_VALUE']) ?>"
                                                    id="<?php echo $arItemIDs['ADD_BASKET_LINK']; ?>">
                                                    <?php echo $addToBasketBtnMessage; ?>
                                                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" />
                                                    </svg>
                                                </a>
                                                <?php
                                            } ?>
                                        </span>
                                        <?php
                                        if ('Y' == $arParams['SHOW_MAX_QUANTITY']) {
                                            if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])) { ?>
                                                <p id="<?php echo $arItemIDs['QUANTITY_LIMIT']; ?>" style="display: none;">
                                                    <?php echo GetMessage('OSTATOK'); ?>: <span></span>
                                                </p>
                                                <?php
                                            } else {
                                                if ('Y' == $arResult['CATALOG_QUANTITY_TRACE'] && 'N' == $arResult['CATALOG_CAN_BUY_ZERO']) { ?>
                                                    <p id="<? echo $arItemIDs['QUANTITY_LIMIT']; ?>">
                                                        <? echo GetMessage('OSTATOK'); ?>: <span><? echo $arResult['CATALOG_QUANTITY']; ?></span>
                                                    </p>
                                                    <?php
                                                }
                                            }
                                        }
                                    } else { ?>
                                        <div class="item_buttons vam">
                                            <span class="item_buttons_counter_block" id="<? echo $arItemIDs['BASKET_ACTIONS']; ?>" style="display: <?php echo($canBuy ? '' : 'none'); ?>;">
                                                <?php
                                                if ($showBuyBtn) { ?>
                                                    <a href="javascript:void(0);" class="bx_big bx_bt_button bx_cart" id="<?php echo $arItemIDs['BUY_LINK']; ?>">
                                                        <span></span><?php echo $buyBtnMessage; ?>
                                                    </a>
                                                    <?php
                                                }
                                                if ($showAddBtn) { ?>
                                                    <a href="javascript:void(0);" class="bx_big bx_bt_button bx_cart" id="<? echo $arItemIDs['ADD_BASKET_LINK']; ?>">
                                                        <span></span><? echo $addToBasketBtnMessage; ?>
                                                    </a>
                                                    <?php
                                                } ?>
                                            </span>
                                            <span id="<?php echo $arItemIDs['NOT_AVAILABLE_MESS']; ?>" class="bx_notavailable" style="display: <? echo(!$canBuy ? '' : 'none'); ?>;"><?php echo $notAvailableMessage; ?></span>
                                            <?php
                                            if ($arParams['DISPLAY_COMPARE'] || $showSubscribeBtn) { ?>
                                                <span class="item_buttons_counter_block">
                                                    <?php
                                                    if ($arParams['DISPLAY_COMPARE']) { ?>
                                                        <a href="javascript:void(0);" class="bx_big bx_bt_button_type_2 bx_cart" id="<? echo $arItemIDs['COMPARE_LINK']; ?>"><? echo $compareBtnMessage; ?></a>
                                                        <?php
                                                    }
                                                    ?>
                                                </span>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <?php
                                    }
                                    unset($showAddBtn, $showBuyBtn);
                                    ?>
                                </div>
                            </div>
                            <?php
                        } ?>
                    </form>
                    <?php include __DIR__ . '/include/info.php'?>
                </div>

                <div class="product__img">
                    <?php
                    if ($arResult['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT'] > 0) { ?>
                        <div class="catalog__discount">-<?=$arResult['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT']?>%</div>
                        <?php
                    } ?>
                    <?php $file = $arResult['smallyIMG']; ?>
                    <img style="display:none" id="<?= $arItemIDs['PICT']; ?>">
                    <?php
                    if ($arResult['DETAIL_PICTURE']) { ?>
                        <a href="<?= $arResult['DETAIL_PICTURE']['SRC'] ?>" class="item-img-wrapp item-fancy" rel="item-imgs">
                            <img itemprop="image" src="<?= $arResult['smallyIMG']['src'] ?>" width="<?= $file['width'] ?>"
                                 height="<?= $file['height'] ?>"
                                 alt="<?= $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"] ?>"
                                 title="<?= $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"] ?>">
                        </a>
                        <?php
                    } ?>
                    <?php
                    if (!$arResult['DETAIL_PICTURE']) { ?>
                        <a href="#" class="item-img-wrapp " rel="item-imgs">
                            <img itemprop="image" src="/img/sorry_big_<?= SITE_CUR_LANG ?>.gif" alt=""> </a>
                        <?php
                    } ?>
                    <?php
                    if ('Y' == $arParams['SHOW_DISCOUNT_PERCENT']) {
                        if (!isset($arResult['OFFERS']) || empty($arResult['OFFERS'])) {
                        } else { ?>
                            <div class="bx_stick_disc right bottom" id="<? echo $arItemIDs['DISCOUNT_PICT_ID'] ?>" style="display: none;"></div>
                            <?php
                        }
                    }
                    if ($arResult['LABEL']) { ?>
                        <div class="bx_stick average left top" id="<? echo $arItemIDs['STICKER_ID'] ?>" title="<? echo $arResult['LABEL_VALUE']; ?>"><? echo $arResult['LABEL_VALUE']; ?></div>
                        <?php
                    } ?>
                    <a class="product__award" href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html"
                       target="_blank"
                       onclick="window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;">
                        <img src="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png">
                    </a>
                    <?php
                    if ($arResult['SHOW_SLIDER']) {
                        if (!isset($arResult['OFFERS']) || empty($arResult['OFFERS'])) {
                            if (5 < $arResult['MORE_PHOTO_COUNT']) {
                                $strClass = 'bx_slider_conteiner full';
                                $strOneWidth = (100 / $arResult['MORE_PHOTO_COUNT']) . '%';
                                $strWidth = (20 * $arResult['MORE_PHOTO_COUNT']) . '%';
                                $strSlideStyle = '';
                            } else {
                                $strClass = 'bx_slider_conteiner';
                                $strOneWidth = '20%';
                                $strWidth = '100%';
                                $strSlideStyle = 'display: none;';
                            }
                        } else {
                            foreach ($arResult['OFFERS'] as $key => $arOneOffer) {
                                if (!isset($arOneOffer['MORE_PHOTO_COUNT']) || 0 >= $arOneOffer['MORE_PHOTO_COUNT'])
                                    continue;
                                $strVisible = ($key == $arResult['OFFERS_SELECTED'] ? '' : 'none');
                                if (5 < $arOneOffer['MORE_PHOTO_COUNT']) {
                                    $strClass = 'bx_slider_conteiner full';
                                    $strOneWidth = (100 / $arOneOffer['MORE_PHOTO_COUNT']) . '%';
                                    $strWidth = (20 * $arOneOffer['MORE_PHOTO_COUNT']) . '%';
                                    $strSlideStyle = '';
                                } else {
                                    $strClass = 'bx_slider_conteiner';
                                    $strOneWidth = '20%';
                                    $strWidth = '100%';
                                    $strSlideStyle = 'display: none;';
                                } ?>
                                <div class="<?php echo $strClass; ?>" id="<?php echo $arItemIDs['SLIDER_CONT_OF_ID'] . $arOneOffer['ID']; ?>" style="display: <? echo $strVisible; ?>;">
                                    <div class="bx_slider_scroller_container">
                                        <div class="bx_slide">
                                            <ul style="width: <? echo $strWidth; ?>;" id="<? echo $arItemIDs['SLIDER_LIST_OF_ID'] . $arOneOffer['ID']; ?>">
                                                <?php
                                                foreach ($arOneOffer['MORE_PHOTO'] as &$arOnePhoto)	{ ?>
                                                    <li data-value="<? echo $arOneOffer['ID'] . '_' . $arOnePhoto['ID']; ?>" style="width: <? echo $strOneWidth; ?>; padding-top: <? echo $strOneWidth; ?>">
                                                        <span class="cnt"><span class="cnt_item" style="background-image:url('<? echo $arOnePhoto['SRC']; ?>');"></span></span>
                                                    </li>
                                                    <?php
                                                }
                                                unset($arOnePhoto);
                                                ?>
                                            </ul>
                                        </div>
                                        <div class="bx_slide_left" id="<? echo $arItemIDs['SLIDER_LEFT_OF_ID'] . $arOneOffer['ID'] ?>" style="<? echo $strSlideStyle; ?>" data-value="<? echo $arOneOffer['ID']; ?>"></div>
                                        <div class="bx_slide_right" id="<? echo $arItemIDs['SLIDER_RIGHT_OF_ID'] . $arOneOffer['ID'] ?>" style="<? echo $strSlideStyle; ?>" data-value="<? echo $arOneOffer['ID']; ?>"></div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                    } ?>
                    <div class="bx_md">
                        <div class="item_info_section">
                            <?php
                            if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])) {
                                if ($arResult['OFFER_GROUP']) {
                                    foreach ($arResult['OFFER_GROUP_VALUES'] as $offerID) {	?>
                                        <span id="<? echo $arItemIDs['OFFER_GROUP'] . $offerID; ?>" style="display: none;">
                                            <?php
                                            $APPLICATION->IncludeComponent("bitrix:catalog.set.constructor",
                                                ".default",
                                                array(
                                                    "IBLOCK_ID" => $arResult["OFFERS_IBLOCK"],
                                                    "ELEMENT_ID" => $offerID,
                                                    "PRICE_CODE" => $arParams["PRICE_CODE"],
                                                    "BASKET_URL" => $arParams["BASKET_URL"],
                                                    "OFFERS_CART_PROPERTIES" => $arParams["OFFERS_CART_PROPERTIES"],
                                                    "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                                    "CACHE_TIME" => $arParams["CACHE_TIME"],
                                                    "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                                                    "TEMPLATE_THEME" => $arParams['~TEMPLATE_THEME'],
                                                    "CONVERT_CURRENCY" => $arParams['CONVERT_CURRENCY'],
                                                    "CURRENCY_ID" => $arParams["CURRENCY_ID"]
                                                ),
                                                $component,
                                                array("HIDE_ICONS" => "Y")
                                            ); ?>
                                        </span>
                                        <?php
                                    }
                                }
                            } else {
                                if ($arResult['MODULES']['catalog'] && $arResult['OFFER_GROUP']) {

                                    $APPLICATION->IncludeComponent("bitrix:catalog.set.constructor",
                                        ".default",
                                        array(
                                            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                                            "ELEMENT_ID" => $arResult["ID"],
                                            "PRICE_CODE" => $arParams["PRICE_CODE"],
                                            "BASKET_URL" => $arParams["BASKET_URL"],
                                            "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                            "CACHE_TIME" => $arParams["CACHE_TIME"],
                                            "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                                            "TEMPLATE_THEME" => $arParams['~TEMPLATE_THEME'],
                                            "CONVERT_CURRENCY" => $arParams['CONVERT_CURRENCY'],
                                            "CURRENCY_ID" => $arParams["CURRENCY_ID"]
                                        ),
                                        $component,
                                        array("HIDE_ICONS" => "Y")
                                    );
                                }
                            } ?>
                        </div>
                    </div>

                    <div class="bx_lb">
                        <div class="tac ovh">
                        </div>
                        <div class="tab-section-container">
                            <?php
                            if ('Y' == $arParams['USE_COMMENTS']) {
                                $APPLICATION->IncludeComponent(
                                    "bitrix:catalog.comments",
                                    "",
                                    array(
                                        "ELEMENT_ID" => $arResult['ID'],
                                        "ELEMENT_CODE" => "",
                                        "IBLOCK_ID" => $arParams['IBLOCK_ID'],
                                        "SHOW_DEACTIVATED" => $arParams['SHOW_DEACTIVATED'],
                                        "URL_TO_COMMENT" => "",
                                        "WIDTH" => "",
                                        "COMMENTS_COUNT" => "5",
                                        "BLOG_USE" => $arParams['BLOG_USE'],
                                        "FB_USE" => $arParams['FB_USE'],
                                        "FB_APP_ID" => $arParams['FB_APP_ID'],
                                        "VK_USE" => $arParams['VK_USE'],
                                        "VK_API_ID" => $arParams['VK_API_ID'],
                                        "CACHE_TYPE" => $arParams['CACHE_TYPE'],
                                        "CACHE_TIME" => $arParams['CACHE_TIME'],
                                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                        "BLOG_TITLE" => "",
                                        "BLOG_URL" => $arParams['BLOG_URL'],
                                        "PATH_TO_SMILE" => "",
                                        "EMAIL_NOTIFY" => $arParams['BLOG_EMAIL_NOTIFY'],
                                        "AJAX_POST" => "Y",
                                        "SHOW_SPAM" => "Y",
                                        "SHOW_RATING" => "N",
                                        "FB_TITLE" => "",
                                        "FB_USER_ADMIN_ID" => "",
                                        "FB_COLORSCHEME" => "light",
                                        "FB_ORDER_BY" => "reverse_time",
                                        "VK_TITLE" => "",
                                        "TEMPLATE_THEME" => $arParams['~TEMPLATE_THEME']
                                    ),
                                    $component,
                                    array("HIDE_ICONS" => "Y")
                                );
                            } ?>
                        </div>
                    </div>
                    <div style="clear: both;"></div>
                </div>
                <?php
            }
            reset($arResult['MORE_PHOTO']);
            $arFirstPhoto = current($arResult['MORE_PHOTO']);
            ?>
	        <div class="clb"></div>
        </div>
    </div>
</section>

<?php
if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS']))
{
	foreach ($arResult['JS_OFFERS'] as &$arOneJS)
	{
		if ($arOneJS['PRICE']['DISCOUNT_VALUE'] != $arOneJS['PRICE']['VALUE'])
		{
			$arOneJS['PRICE']['DISCOUNT_DIFF_PERCENT'] = -$arOneJS['PRICE']['DISCOUNT_DIFF_PERCENT'];
			$arOneJS['BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'] = -$arOneJS['BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'];
		}
		$strProps = '';
		if ($arResult['SHOW_OFFERS_PROPS'])
		{
			if (!empty($arOneJS['DISPLAY_PROPERTIES']))
			{
				foreach ($arOneJS['DISPLAY_PROPERTIES'] as $arOneProp)
				{
					$strProps .= '<dt>' . $arOneProp['NAME'] . '</dt><dd>' . (
						is_array($arOneProp['VALUE'])
							? implode(' / ', $arOneProp['VALUE'])
							: $arOneProp['VALUE']
						) . '</dd>';
				}
			}
		}
		$arOneJS['DISPLAY_PROPERTIES'] = $strProps;
	}
	if (isset($arOneJS))
		unset($arOneJS);
	$arJSParams = array(
		'CONFIG' => array(
			'USE_CATALOG' => $arResult['CATALOG'],
			'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
			'SHOW_PRICE' => true,
			'SHOW_DISCOUNT_PERCENT' => ($arParams['SHOW_DISCOUNT_PERCENT'] == 'Y'),
			'SHOW_OLD_PRICE' => ($arParams['SHOW_OLD_PRICE'] == 'Y'),
			'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
			'SHOW_SKU_PROPS' => $arResult['SHOW_OFFERS_PROPS'],
			'OFFER_GROUP' => $arResult['OFFER_GROUP'],
			'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
			'SHOW_BASIS_PRICE' => ($arParams['SHOW_BASIS_PRICE'] == 'Y'),
			'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
			'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y')
		),
		'PRODUCT_TYPE' => $arResult['CATALOG_TYPE'],
		'VISUAL' => array(
			'ID' => $arItemIDs['ID'],
		),
		'DEFAULT_PICTURE' => array(
			'PREVIEW_PICTURE' => $arResult['DEFAULT_PICTURE'],
			'DETAIL_PICTURE' => $arResult['DEFAULT_PICTURE']
		),
		'PRODUCT' => array(
			'ID' => $arResult['ID'],
			'NAME' => $arResult['PROPERTIES'][$propertyBrand]['VALUE'] . ' ' . $model . ' (Code ' . $arResult['NAME'] . ')'
		),
		'BASKET' => array(
			'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
			'BASKET_URL' => $arParams['BASKET_URL'],
			'SKU_PROPS' => $arResult['OFFERS_PROP_CODES'],
			'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
			'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
		),
		'OFFERS' => $arResult['JS_OFFERS'],
		'OFFER_SELECTED' => $arResult['OFFERS_SELECTED'],
		'TREE_PROPS' => $arSkuProps
	);
	if ($arParams['DISPLAY_COMPARE'])
	{
		$arJSParams['COMPARE'] = array(
			'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
			'COMPARE_PATH' => $arParams['COMPARE_PATH']
		);
	}
}
else
{
	$emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
	if ('Y' == $arParams['ADD_PROPERTIES_TO_BASKET'] && !$emptyProductProperties)
	{
		?>
		<div id="<? echo $arItemIDs['BASKET_PROP_DIV']; ?>" style="display: none;">
			<?
			if (!empty($arResult['PRODUCT_PROPERTIES_FILL']))
			{
				foreach ($arResult['PRODUCT_PROPERTIES_FILL'] as $propID => $propInfo)
				{
					?>
					<input type="hidden" name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]" value="<? echo htmlspecialcharsbx($propInfo['ID']); ?>">
					<?
					if (isset($arResult['PRODUCT_PROPERTIES'][$propID]))
						unset($arResult['PRODUCT_PROPERTIES'][$propID]);
				}
			}
			$emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
			if (!$emptyProductProperties)
			{
				?>
				<table>
					<?
					foreach ($arResult['PRODUCT_PROPERTIES'] as $propID => $propInfo)
					{
						?>
						<tr>
							<td><? echo $arResult['PROPERTIES'][$propID]['NAME']; ?></td>
							<td>
								<?
								if (
									'L' == $arResult['PROPERTIES'][$propID]['PROPERTY_TYPE']
									&& 'C' == $arResult['PROPERTIES'][$propID]['LIST_TYPE']
								)
								{
									foreach ($propInfo['VALUES'] as $valueID => $value)
									{
										?><label><input type="radio" name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]" value="<? echo $valueID; ?>" <? echo($valueID == $propInfo['SELECTED'] ? '"checked"' : ''); ?>><? echo $value; ?></label><br><?
									}
								}
								else
								{
									?><select name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]"><?
									foreach ($propInfo['VALUES'] as $valueID => $value)
									{
										?><option value="<? echo $valueID; ?>" <? echo($valueID == $propInfo['SELECTED'] ? '"selected"' : ''); ?>><? echo $value; ?></option><?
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
				<?
			}
			?>
		</div>
		<?
	}
	if ($arResult['MIN_PRICE']['DISCOUNT_VALUE'] != $arResult['MIN_PRICE']['VALUE'])
	{
		$arResult['MIN_PRICE']['DISCOUNT_DIFF_PERCENT'] = -$arResult['MIN_PRICE']['DISCOUNT_DIFF_PERCENT'];
		$arResult['MIN_BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'] = -$arResult['MIN_BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'];
	}
	$arJSParams = array(
		'CONFIG' => array(
			'USE_CATALOG' => $arResult['CATALOG'],
			'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
			'SHOW_PRICE' => (isset($arResult['MIN_PRICE']) && !empty($arResult['MIN_PRICE']) && is_array($arResult['MIN_PRICE'])),
			'SHOW_DISCOUNT_PERCENT' => ($arParams['SHOW_DISCOUNT_PERCENT'] == 'Y'),
			'SHOW_OLD_PRICE' => ($arParams['SHOW_OLD_PRICE'] == 'Y'),
			'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
			'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
			'SHOW_BASIS_PRICE' => ($arParams['SHOW_BASIS_PRICE'] == 'Y'),
			'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
			'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y')
		),
		'VISUAL' => array(
			'ID' => $arItemIDs['ID'],
		),
		'PRODUCT_TYPE' => $arResult['CATALOG_TYPE'],
		'PRODUCT' => array(
			'ID' => $arResult['ID'],
			'PICT' => $arFirstPhoto,
			'NAME' => $arResult['PROPERTIES'][$propertyBrand]['VALUE'] . ' ' . $model . ' (Code ' . $arResult['NAME'] . ')',
			'SUBSCRIPTION' => true,
			'PRICE' => $arResult['MIN_PRICE'],
			'BASIS_PRICE' => $arResult['MIN_BASIS_PRICE'],
			'SLIDER_COUNT' => $arResult['MORE_PHOTO_COUNT'],
			'SLIDER' => $arResult['MORE_PHOTO'],
			'CAN_BUY' => $arResult['CAN_BUY'],
			'CHECK_QUANTITY' => $arResult['CHECK_QUANTITY'],
			'QUANTITY_FLOAT' => is_double($arResult['CATALOG_MEASURE_RATIO']),
			'MAX_QUANTITY' => $arResult['CATALOG_QUANTITY'],
			'STEP_QUANTITY' => $arResult['CATALOG_MEASURE_RATIO'],
		),
		'BASKET' => array(
			'ADD_PROPS' => ($arParams['ADD_PROPERTIES_TO_BASKET'] == 'Y'),
			'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
			'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
			'EMPTY_PROPS' => $emptyProductProperties,
			'BASKET_URL' => $arParams['BASKET_URL'],
			'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
			'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
		)
	);
	if ($arParams['DISPLAY_COMPARE'])
	{
		$arJSParams['COMPARE'] = array(
			'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
			'COMPARE_PATH' => $arParams['COMPARE_PATH']
		);
	}
	unset($emptyProductProperties);
}
?>
<?php
$text = is_array($arResult['PROPERTIES']['text']['~VALUE'])
	? trim($arResult['PROPERTIES']['text']['~VALUE']['TEXT'])
	: trim($arResult['PROPERTIES']['text']['~VALUE']);

if ($text)
{
	echo "<div class='about-text page-text'>$text</div>";
}
?>
<?php include __DIR__ . '/include/see_also.php'?>
<?php include __DIR__ . '/include/viewed_products.php'?>
<?php include __DIR__ . '/include/js_params.php'?>
