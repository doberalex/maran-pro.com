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

$IBLOCK_ID = IBLOCK_ID_CATALOG_PRODUCTS;

$this->setFrameMode(true);
$templateLibrary = array('popup');
$currencyList = '';
if (!empty($arResult['CURRENCIES']))
{
	$templateLibrary[] = 'currency';
	$currencyList = CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true);
}
$templateData = array(
	'TEMPLATE_THEME' => $this->GetFolder().'/themes/'.$arParams['TEMPLATE_THEME'].'/style.css',
	'TEMPLATE_CLASS' => 'bx_'.$arParams['TEMPLATE_THEME'],
	'TEMPLATE_LIBRARY' => $templateLibrary,
	'CURRENCIES' => $currencyList
);
unset($currencyList, $templateLibrary);

$strMainID = $this->GetEditAreaId($arResult['ID']);
$arItemIDs = array(
	'ID' => $strMainID,
	'PICT' => $strMainID.'_pict',
	'DISCOUNT_PICT_ID' => $strMainID.'_dsc_pict',
	'STICKER_ID' => $strMainID.'_sticker',
	'BIG_SLIDER_ID' => $strMainID.'_big_slider',
	'BIG_IMG_CONT_ID' => $strMainID.'_bigimg_cont',
	'SLIDER_CONT_ID' => $strMainID.'_slider_cont',
	'SLIDER_LIST' => $strMainID.'_slider_list',
	'SLIDER_LEFT' => $strMainID.'_slider_left',
	'SLIDER_RIGHT' => $strMainID.'_slider_right',
	'OLD_PRICE' => $strMainID.'_old_price',
	'PRICE' => $strMainID.'_price',
	'DISCOUNT_PRICE' => $strMainID.'_price_discount',
	'SLIDER_CONT_OF_ID' => $strMainID.'_slider_cont_',
	'SLIDER_LIST_OF_ID' => $strMainID.'_slider_list_',
	'SLIDER_LEFT_OF_ID' => $strMainID.'_slider_left_',
	'SLIDER_RIGHT_OF_ID' => $strMainID.'_slider_right_',
	'QUANTITY' => $strMainID.'_quantity',
	'QUANTITY_DOWN' => $strMainID.'_quant_down',
	'QUANTITY_UP' => $strMainID.'_quant_up',
	'QUANTITY_MEASURE' => $strMainID.'_quant_measure',
	'QUANTITY_LIMIT' => $strMainID.'_quant_limit',
	'BASIS_PRICE' => $strMainID.'_basis_price',
	'BUY_LINK' => $strMainID.'_buy_link',
	'ADD_BASKET_LINK' => $strMainID.'_add_basket_link',
	'BASKET_ACTIONS' => $strMainID.'_basket_actions',
	'NOT_AVAILABLE_MESS' => $strMainID.'_not_avail',
	'COMPARE_LINK' => $strMainID.'_compare_link',
	'PROP' => $strMainID.'_prop_',
	'PROP_DIV' => $strMainID.'_skudiv',
	'DISPLAY_PROP_DIV' => $strMainID.'_sku_prop',
	'OFFER_GROUP' => $strMainID.'_set_group_',
	'BASKET_PROP_DIV' => $strMainID.'_basket_prop',
);
$strObName = 'ob'.preg_replace("/[^a-zA-Z0-9_]/", "x", $strMainID);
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
        <div class="product__inner" id="<? echo $arItemIDs['ID']; ?>" itemscope itemtype="https://schema.org/Product">
            <?php
            if ('Y' == $arParams['DISPLAY_NAME']) { ?>
                <div class="item-img" style="display:none;">
                    <div class="item-img-slider">
                        <div class="item-img-slide">
                            <?php
                            $file = $arResult['smallyIMG']; ?>

                            <img itemprop="image" style="display:none" id="<?=$arItemIDs['PICT'] ?>">

                            <?php if($arResult['DETAIL_PICTURE']): ?>
                                <a href="<?=$arResult['DETAIL_PICTURE']['SRC']?>" class="item-img-wrapp item-fancy" rel="item-imgs">
                                <img itemprop="image" src="<?=$arResult['smallyIMG']['src']?>" width="<?=$file['width']?>" height="<?=$file['height']?>" alt="<? echo $strAlt; ?>" title="<? echo $strTitle; ?>>"> </a>
                            <?php endif; ?>
                            <?php if(!$arResult['DETAIL_PICTURE']): ?>
                                <a  href="#" class="item-img-wrapp " rel="item-imgs">
                                <img itemprop="image" src="/img/sorry_big_<?= SITE_CUR_LANG ?>.gif" alt="<?= $arResult['NAME'] ?>"> </a>
                            <?php endif; ?>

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
                        </div>
                    </div>
                    <div class="bx_md">
                        <div class="item_info_section">
                            <?php
                            if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])) {
                                if ($arResult['OFFER_GROUP']) {
                                    foreach ($arResult['OFFER_GROUP_VALUES'] as $offerID) { ?>
                                        <span id="<?php echo $arItemIDs['OFFER_GROUP'].$offerID; ?>" style="display: none;">
                                            <?php $APPLICATION->IncludeComponent("bitrix:catalog.set.constructor",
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
                                            );?>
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
                        <div class="tac ovh"></div>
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
                <div class="hidden hidden-item"
                    data-id="<?=$arResult['ID']?>"
                    data-name="<?=$arResult['NAME']?>"
                    data-category="<?=$arResult['SECTION']['NAME']?>"
                    data-price="<?= round($arResult['PRICES']['BASE']['DISCOUNT_VALUE'], 2) ?>">
                </div>
                <div class="product__info">
                    <div class="product__code">Code: <?=$arResult['CODE']?></div>

                    <h1 itemprop="name" class="product__title">
                        <?= $arResult["NAME"] ?>
                    </h1>

                    <form action="?">
                        <?php
                        $minPrice = (isset($arResult['RATIO_PRICE']) ? $arResult['RATIO_PRICE'] : $arResult['MIN_PRICE']);
                        $boolDiscountShow = (0 < $minPrice['DISCOUNT_DIFF']);

                        if ($arResult['PROPERTIES']['replase']['VALUE']) {
                            $arSelect = Array("DETAIL_PAGE_URL");
                            $arFilter = Array("IBLOCK_ID"=>7,"PROPERTY_CODE"=>$arResult['PROPERTIES']['replase']['VALUE']);
                            $res = CIBlockElement::GetList(Array(), $arFilter, false, Array("nPageSize"=>50), $arSelect);
                            $ob = $res->GetNextElement();

                            if (false !==$ob && is_object($ob)) {
                                $arFields = $ob->GetFields();?>
                                <a  class="btn btn-main modal-btn modal-btn2" href="<?=$arFields['DETAIL_PAGE_URL']?>">See substitute</a>
                                <?php
                            } else { ?>
                                <p class="substituted">Substituted by <b><?=$arResult['PROPERTIES']['replase']['VALUE']?></b></p>
                            <?php
                            }
                        }
                        if ($arResult['PROPERTIES']['statis']['VALUE']=="CANCELLED" or $arResult['PROPERTIES']['statis']['VALUE']=="OUT OF PRODUCTION") {
                        }
                        if (!$arResult['PROPERTIES']['replase']['VALUE'] and $arResult['PROPERTIES']['statis']['VALUE']!="CANCELLED" and $arResult['PROPERTIES']['statis']['VALUE']!="OUT OF PRODUCTION") { ?>
                            <div itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                                <meta itemprop="priceCurrency" content="EUR" />
                                <meta itemprop="price" content="<?= $arResult['PRICES']['BASE']['DISCOUNT_VALUE'] ?>"/>

                                <div class="product__price" id="<?= $arItemIDs['PRICE'] ?>">
                                    €<?= number_format($arResult['PRICES']['BASE']['DISCOUNT_VALUE'], 2) ?>
                                    <?php if (SITE_ID !== 's1') : ?>
                                        /$<?= number_format($arResult['PRICE_USD'], 2) ?>
                                    <?php endif ?>
                                </div>

                                <div class="product__offer">
                                    <div class="product__vat"><?= GetMessage('CATALOG_EXCL_VAT') ?>
                                        <a href="<?= SHIPPING_URL ?>"><?= GetMessage('CATALOG_SHIPPING') ?></a>
                                    </div>
                                </div>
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
                                                    <dd>
                                                        <?php
                                                        echo (
                                                            is_array($arOneProp['DISPLAY_VALUE'])
                                                            ? implode(' / ', $arOneProp['DISPLAY_VALUE'])
                                                            : $arOneProp['DISPLAY_VALUE']
                                                        ); ?>
                                                    </dd>
                                                    <?php
                                                }
                                            unset($arOneProp);?>
                                            </dl>
                                            <?php
                                        }
                                        if ($arResult['SHOW_OFFERS_PROPS']) { ?>
                                            <dl id="<? echo $arItemIDs['DISPLAY_PROP_DIV'] ?>" style="display: none;"></dl>
                                            <?php
                                        } ?>
                                    </div>
                                    <?php
                                }
                                if ('' != $arResult['PREVIEW_TEXT']) {
                                    if ('S' == $arParams['DISPLAY_PREVIEW_TEXT_MODE'] || ('E' == $arParams['DISPLAY_PREVIEW_TEXT_MODE'] && '' == $arResult['DETAIL_TEXT'])) { ?>
                                        <div class="item_info_section">
                                            <?php
                                            echo ('html' == $arResult['PREVIEW_TEXT_TYPE'] ? $arResult['PREVIEW_TEXT'] : '<p>'.$arResult['PREVIEW_TEXT'].'</p>');?>
                                        </div>
                                        <?php
                                    }
                                }
                                if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS']) && !empty($arResult['OFFERS_PROP'])) {
                                    $arSkuProps = array();?>
                                    <div class="item_info_section" style="padding-right:150px;" id="<? echo $arItemIDs['PROP_DIV']; ?>">
                                        <?php
                                        foreach ($arResult['SKU_PROPS'] as &$arProp) {
                                            if (!isset($arResult['OFFERS_PROP'][$arProp['CODE']])) {
                                                continue;
                                            }
                                            $arSkuProps[] = array(
                                                'ID' => $arProp['ID'],
                                                'SHOW_MODE' => $arProp['SHOW_MODE'],
                                                'VALUES_COUNT' => $arProp['VALUES_COUNT']
                                            );
                                            if ('TEXT' == $arProp['SHOW_MODE']) {
                                                if (5 < $arProp['VALUES_COUNT']) {
                                                    $strClass = 'bx_item_detail_size full';
                                                    $strOneWidth = (100/$arProp['VALUES_COUNT']).'%';
                                                    $strWidth = (20*$arProp['VALUES_COUNT']).'%';
                                                    $strSlideStyle = '';
                                                } else {
                                                    $strClass = 'bx_item_detail_size';
                                                    $strOneWidth = '20%';
                                                    $strWidth = '100%';
                                                    $strSlideStyle = 'display: none;';
                                                } ?>
                                                <div class="<? echo $strClass; ?>" id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_cont">
                                                    <span class="bx_item_section_name_gray"><? echo htmlspecialcharsex($arProp['NAME']); ?></span>
                                                    <div class="bx_size_scroller_container">
                                                        <div class="bx_size">
                                                            <ul id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_list" style="width: <? echo $strWidth; ?>;margin-left:0%;">
                                                                <?php
                                                                foreach ($arProp['VALUES'] as $arOneValue) {
                                                                    $arOneValue['NAME'] = htmlspecialcharsbx($arOneValue['NAME']);?>
                                                                    <li data-treevalue="<? echo $arProp['ID'].'_'.$arOneValue['ID']; ?>" data-onevalue="<? echo $arOneValue['ID']; ?>" style="width: <? echo $strOneWidth; ?>; display: none;">
                                                                        <i title="<? echo $arOneValue['NAME']; ?>"></i>
                                                                        <span class="cnt" title="<? echo $arOneValue['NAME']; ?>"><? echo $arOneValue['NAME']; ?></span>
                                                                    </li>
                                                                    <?php
                                                                } ?>
                                                            </ul>
                                                        </div>
                                                        <div class="bx_slide_left" style="<? echo $strSlideStyle; ?>" id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_left" data-treevalue="<? echo $arProp['ID']; ?>"></div>
                                                        <div class="bx_slide_right" style="<? echo $strSlideStyle; ?>" id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_right" data-treevalue="<? echo $arProp['ID']; ?>"></div>
                                                    </div>
                                                </div>
                                                <?php
                                            } elseif ('PICT' == $arProp['SHOW_MODE']) {
                                                if (5 < $arProp['VALUES_COUNT']) {
                                                    $strClass = 'bx_item_detail_scu full';
                                                    $strOneWidth = (100/$arProp['VALUES_COUNT']).'%';
                                                    $strWidth = (20*$arProp['VALUES_COUNT']).'%';
                                                    $strSlideStyle = '';
                                                } else {
                                                    $strClass = 'bx_item_detail_scu';
                                                    $strOneWidth = '20%';
                                                    $strWidth = '100%';
                                                    $strSlideStyle = 'display: none;';
                                                } ?>
                                                <div class="<? echo $strClass; ?>" id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_cont">
                                                    <span class="bx_item_section_name_gray"><? echo htmlspecialcharsex($arProp['NAME']); ?></span>
                                                    <div class="bx_scu_scroller_container">
                                                        <div class="bx_scu">
                                                            <ul id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_list" style="width: <? echo $strWidth; ?>;margin-left:0%;">
                                                                <?php
                                                                foreach ($arProp['VALUES'] as $arOneValue) {
                                                                    $arOneValue['NAME'] = htmlspecialcharsbx($arOneValue['NAME']);?>
                                                                    <li data-treevalue="<? echo $arProp['ID'].'_'.$arOneValue['ID'] ?>" data-onevalue="<? echo $arOneValue['ID']; ?>" style="width: <? echo $strOneWidth; ?>; padding-top: <? echo $strOneWidth; ?>; display: none;" >
                                                                        <i title="<? echo $arOneValue['NAME']; ?>"></i>
                                                                        <span class="cnt">
                                                                            <span class="cnt_item" style="background-image:url('<? echo $arOneValue['PICT']['SRC']; ?>');" title="<? echo $arOneValue['NAME']; ?>"></span>
                                                                        </span>
                                                                    </li>
                                                                    <?php
                                                                } ?>
                                                            </ul>
                                                        </div>
                                                        <div class="bx_slide_left" style="<? echo $strSlideStyle; ?>" id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_left" data-treevalue="<? echo $arProp['ID']; ?>"></div>
                                                        <div class="bx_slide_right" style="<? echo $strSlideStyle; ?>" id="<? echo $arItemIDs['PROP'].$arProp['ID']; ?>_right" data-treevalue="<? echo $arProp['ID']; ?>"></div>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                        unset($arProp);?>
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
                                $compareBtnMessage = ($arParams['MESS_BTN_COMPARE'] != '' ? $arParams['MESS_BTN_COMPARE'] : GetMessage('CT_BCE_CATALOG_COMPARE'));

                                if ($arParams['USE_PRODUCT_QUANTITY'] == 'Y') {
                                    if ($arParams['SHOW_BASIS_PRICE'] == 'Y') {
                                        $basisPriceInfo = array(
                                            '#PRICE#' => $arResult['MIN_BASIS_PRICE']['PRINT_DISCOUNT_VALUE'],
                                            '#MEASURE#' => (isset($arResult['CATALOG_MEASURE_NAME']) ? $arResult['CATALOG_MEASURE_NAME'] : '')
                                        );
                                    } ?>
                                    <div class="product__footer">
                                        <div class="counter">
                                            <button type="button" class="counter__decrement" id="<?php echo $arItemIDs['QUANTITY_DOWN']; ?>">-</button>
                                            <input id="<?php echo $arItemIDs['QUANTITY']; ?>" type="text" class="item-num-input" value="<?php echo (isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])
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

                                        <span id="<? echo $arItemIDs['BASKET_ACTIONS']; ?>">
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
                                                   data-price="<?= round($arResult['PRICES']['BASE']['DISCOUNT_VALUE'], 2) ?>"
                                                   id="<? echo $arItemIDs['ADD_BASKET_LINK']; ?>">
                                                    <?php echo $addToBasketBtnMessage; ?>
                                                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                       <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" />
                                                   </svg>
                                                </a>
                                                <?php
                                            } ?>
                                        </span>
                                    </div>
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
                                        <span class="item_buttons_counter_block" id="<? echo $arItemIDs['BASKET_ACTIONS']; ?>" style="display: <? echo ($canBuy ? '' : 'none'); ?>;">
                                            <?php
                                            if ($showBuyBtn) { ?>
                                                <a href="javascript:void(0);" class="bx_big bx_bt_button bx_cart" id="<? echo $arItemIDs['BUY_LINK']; ?>"><span></span><? echo $buyBtnMessage; ?></a>
                                                <?php
                                            }
                                            if ($showAddBtn) { ?>
                                                <a href="javascript:void(0);" class="bx_big bx_bt_button bx_cart" id="<? echo $arItemIDs['ADD_BASKET_LINK']; ?>"><span></span><? echo $addToBasketBtnMessage; ?></a>
                                                <?php
                                            } ?>
                                        </span>
                                        <span id="<? echo $arItemIDs['NOT_AVAILABLE_MESS']; ?>" class="bx_notavailable" style="display: <? echo (!$canBuy ? '' : 'none'); ?>;"><? echo $notAvailableMessage; ?></span>
                                        <?php
                                        if ($arParams['DISPLAY_COMPARE'] || $showSubscribeBtn) { ?>
                                            <span class="item_buttons_counter_block">
                                                <?php
                                                if ($arParams['DISPLAY_COMPARE']) { ?>
                                                    <a href="javascript:void(0);" class="bx_big bx_bt_button_type_2 bx_cart" id="<? echo $arItemIDs['COMPARE_LINK']; ?>"><? echo $compareBtnMessage; ?></a>
                                                    <?php
                                                } ?>
                                            </span>
                                            <?php
                                        } ?>
                                    </div>
                                    <?php
                                }
                                unset($showAddBtn, $showBuyBtn);?>
                            </div>
                            <?php
                        } ?>
                    </form>
                    <section class="section --editor">
                        <p>Prices and availability are shown only as reference and have to be confirmed when ordering.</p>
                        <p>We charge 25 EUR handling fee for each spare parts order.</p>
                        <ul>
                            <li>
                                Status:
                                <?php
                                if ($arResult['PROPERTIES']['replase']['VALUE']) {

                                    $arSelect = Array("DETAIL_PAGE_URL");
                                    $arFilter = Array("IBLOCK_ID" => 7,"CODE" => $arResult['PROPERTIES']['replase']['VALUE']);
                                    $res = CIBlockElement::GetList(Array(), $arFilter, false, Array("nPageSize"=>50), $arSelect);
                                    $ob = $res->GetNextElement();

                                    if (is_object($ob)) {
                                        $arFields = $ob->GetFields();?>
                                        <a href="<?=$arFields['DETAIL_PAGE_URL']?>">
                                            <?=$arResult['PROPERTIES']['statis']['VALUE']?>
                                        </a>
                                        <?php
                                    } else {
                                        echo $arResult['PROPERTIES']['statis']['VALUE'];
                                    }
                                } else {
                                    echo $arResult['PROPERTIES']['statis']['VALUE'];
                                } ?>
                            </li>
                            <li>Description: <?=$arResult['DETAIL_TEXT']?></li>
                            <li>Code: <?=$arResult['PROPERTIES']['code']['VALUE']?></li>
                            <li>PNC: <?=$arResult['PROPERTIES']['pnc']['VALUE']?></li>
                            <?php if($arResult['PROPERTIES']['weight']['VALUE']): ?>
                                <li>Weight, kg: <?=$arResult['PROPERTIES']['weight']['VALUE']?></li>
                            <?php endif; ?>
                        </ul>
                    </section>
                </div>
                <?php
            }
            reset($arResult['MORE_PHOTO']);
            $arFirstPhoto = current($arResult['MORE_PHOTO']);?>
            <div class="clb"></div>
        </div>
    </div>
</section>
<?php
if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])) {
	foreach ($arResult['JS_OFFERS'] as &$arOneJS) {
		if ($arOneJS['PRICE']['DISCOUNT_VALUE'] != $arOneJS['PRICE']['VALUE']) {
			$arOneJS['PRICE']['DISCOUNT_DIFF_PERCENT'] = -$arOneJS['PRICE']['DISCOUNT_DIFF_PERCENT'];
			$arOneJS['BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'] = -$arOneJS['BASIS_PRICE']['DISCOUNT_DIFF_PERCENT'];
		}
		$strProps = '';
		if ($arResult['SHOW_OFFERS_PROPS'])	{
			if (!empty($arOneJS['DISPLAY_PROPERTIES']))	{
				foreach ($arOneJS['DISPLAY_PROPERTIES'] as $arOneProp) {
					$strProps .= '<dt>'.$arOneProp['NAME'].'</dt><dd>'.(
						is_array($arOneProp['VALUE'])
						? implode(' / ', $arOneProp['VALUE'])
						: $arOneProp['VALUE']
					).'</dd>';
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
			'NAME' => $arResult['~NAME']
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
	if ($arParams['DISPLAY_COMPARE']) {
		$arJSParams['COMPARE'] = array(
			'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
			'COMPARE_PATH' => $arParams['COMPARE_PATH']
		);
	}
} else {
	$emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
	if ('Y' == $arParams['ADD_PROPERTIES_TO_BASKET'] && !$emptyProductProperties) { ?>
        <div id="<? echo $arItemIDs['BASKET_PROP_DIV']; ?>" style="display: none;">
            <?php
            if (!empty($arResult['PRODUCT_PROPERTIES_FILL'])) {
                foreach ($arResult['PRODUCT_PROPERTIES_FILL'] as $propID => $propInfo) { ?>
                    <input type="hidden" name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]" value="<? echo htmlspecialcharsbx($propInfo['ID']); ?>">
                    <?php
                    if (isset($arResult['PRODUCT_PROPERTIES'][$propID]))
                        unset($arResult['PRODUCT_PROPERTIES'][$propID]);
                }
            }
            $emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
            if (!$emptyProductProperties) { ?>
                <table>
                    <?php
                    foreach ($arResult['PRODUCT_PROPERTIES'] as $propID => $propInfo) { ?>
                        <tr>
                            <td><?php echo $arResult['PROPERTIES'][$propID]['NAME']; ?></td>
                            <td>
                                <?php
                                if  ('L' == $arResult['PROPERTIES'][$propID]['PROPERTY_TYPE'] && 'C' == $arResult['PROPERTIES'][$propID]['LIST_TYPE']) {
                                    foreach($propInfo['VALUES'] as $valueID => $value) { ?>
                                        <label>
                                            <input type="radio" name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]" value="<? echo $valueID; ?>" <? echo ($valueID == $propInfo['SELECTED'] ? '"checked"' : ''); ?>><? echo $value; ?>
                                        </label>
                                        <br>
                                        <?php
                                    }
                                } else	{ ?>
                                    <select name="<? echo $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<? echo $propID; ?>]">
                                        <?php
                                        foreach($propInfo['VALUES'] as $valueID => $value) { ?>
                                            <option value="<? echo $valueID; ?>" <? echo ($valueID == $propInfo['SELECTED'] ? '"selected"' : ''); ?>><? echo $value; ?></option><?
                                        } ?>
                                    </select>
                                    <?php
                                } ?>
                            </td>
                        </tr>
                        <?php
                    } ?>
                </table>
                <?php
            } ?>
        </div>
        <?php
	}
	if ($arResult['MIN_PRICE']['DISCOUNT_VALUE'] != $arResult['MIN_PRICE']['VALUE']) {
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
			'NAME' => $arResult['~NAME'],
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
	if ($arParams['DISPLAY_COMPARE']) {
		$arJSParams['COMPARE'] = array(
			'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
			'COMPARE_PATH' => $arParams['COMPARE_PATH']
		);
	}
	unset($emptyProductProperties);
} ?>
<?php include __DIR__ . '/include/viewed_products.php'?>
<?php include __DIR__ . '/include/js_params.php'?>
