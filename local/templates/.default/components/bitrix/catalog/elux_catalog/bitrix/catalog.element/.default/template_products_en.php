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

$title_seo  = "Buy Electrolux Professional $model {$arResult['NAME']} online at a favorable price (prezzo, prix, precio, preço).";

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
        <div class="product__inner" id="<? echo $arItemIDs['ID']; ?>" itemscope itemtype="https://schema.org/Product">
            <?php
            if ('Y' == $arParams['DISPLAY_NAME']) { ?>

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

                        if ($arResult['PRICES']['BASE']['VALUE'] > 0 && $arParams['SHOW_OLD_PRICE'] == 'Y') {

                            if ($arResult['PRICES']['BASE']['VALUE'] != 0) { ?>
                                <div itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                                    <meta itemprop="priceCurrency" content="EUR"/>
                                    <meta itemprop="price" content="<?= round($arResult['PRICES']['BASE']['UNROUND_DISCOUNT_VALUE']) ?>"/>

                                    <div class="product__price" id="<?= $arItemIDs['PRICE'] ?>">
                                        €<?= number_format(round($arResult['PRICES']['BASE']['DISCOUNT_VALUE'])) ?>
                                        <?php if (SITE_ID !== 's1') : ?>
                                            <span>/$<?= number_format(round($arResult['PRICE_USD'])) ?></span>
                                        <?php endif ?>
                                    </div>
                                    <div class="product__offer">
                                        <div class="product__vat"><?= GetMessage('CATALOG_EXCL_VAT') ?>
                                            <a href="<?= SHIPPING_URL ?>"><?= GetMessage('CATALOG_SHIPPING') ?></a>
                                        </div>
                                        <div class="product__special">
                                            <div class="item_discount_val" <?= $boolDiscountShow ? '' : ' style="display: none"' ?>><?= '&nbsp;| &nbsp;' . GetMessage('CATALOG_LIST_PRICE') ?>:&nbsp;</div>
                                            <div class="item_old_price price_eur" id="<?= $arItemIDs['OLD_PRICE'] ?>"<?= $boolDiscountShow ? '' : ' style="display: none"' ?>><?= $boolDiscountShow ? number_format($minPrice['VALUE']) : '' ?></div>
                                            <?php if ($arResult['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT']): ?>
                                                <div class="item_discount_val"><span><?= GetMessage('CATALOG_SPECIAL_OFFER') ?>: -<?=$arResult['PRICES']['BASE']['DISCOUNT_DIFF_PERCENT']?>%</span></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <?php
                                    $buyBtnMessage = ($arParams['MESS_BTN_BUY'] != '' ? $arParams['MESS_BTN_BUY'] : GetMessage('CT_BCE_CATALOG_BUY'));
                                    $addToBasketBtnMessage = ($arParams['MESS_BTN_ADD_TO_BASKET'] != '' ? $arParams['MESS_BTN_ADD_TO_BASKET'] : GetMessage('CT_BCE_CATALOG_ADD'));
                                    $notAvailableMessage = ($arParams['MESS_NOT_AVAILABLE'] != '' ? $arParams['MESS_NOT_AVAILABLE'] : GetMessageJS('CT_BCE_CATALOG_NOT_AVAILABLE'));
                                    $showBuyBtn = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION']);
                                    $showAddBtn = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION']);

                                    $showSubscribeBtn = false;
                                    $compareBtnMessage = ($arParams['MESS_BTN_COMPARE'] != '' ? $arParams['MESS_BTN_COMPARE'] : GetMessage('CT_BCE_CATALOG_COMPARE'));

                                    if ($arParams['USE_PRODUCT_QUANTITY'] == 'Y') { ?>
                                        <div class="product__footer">
                                            <div class="counter">
                                                <button type="button" class="counter__decrement" id="<? echo $arItemIDs['QUANTITY_DOWN']; ?>">-</button>
                                                <input id="<? echo $arItemIDs['QUANTITY']; ?>" type="text" class="item-num-input" value="<? echo(isset($arResult['OFFERS']) && !empty($arResult['OFFERS'])
                                                    ? 1
                                                    : $arResult['CATALOG_MEASURE_RATIO']
                                                ); ?>">
                                                <button type="button" class="counter__increment" id="<? echo $arItemIDs['QUANTITY_UP']; ?>">+</button>
                                            </div>

                                            <span id="<? echo $arItemIDs['BASKET_ACTIONS']; ?>">
                                                <a class="item-add btn-item btn btn-main --red"
                                                   onclick="ga('send', 'pageview', '/knopka-v-korzinu')"
                                                   href="javascript:void(0);"
                                                   data-id="<?= $arResult['ID'] ?>"
                                                   data-name="<?= $arResult['NAME'] ?>"
                                                   data-category="<?= $arResult['SECTION']['NAME'] ?>"
                                                   data-price="<?= round($arResult['PRICES']['BASE']['DISCOUNT_VALUE']) ?>"
                                                   id="<? echo $arItemIDs['ADD_BASKET_LINK']; ?>">
                                                   <? echo $addToBasketBtnMessage; ?>
                                                   <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                       <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" />
                                                   </svg>
                                                </a>
                                            </span>
                                        </div>
                                        <?php
                                    }
                                    unset($showAddBtn, $showBuyBtn);
                                    ?>
                                </div>
                                <?php
                            } ?>
                            <?php
                        }
                        ?>

                        <?php if ($arResult["PROPERTIES"]["SUBST_MODEL"]["VALUE"]): ?>
                            <span class="no_price"><?= GetMessage('SUBSTITUTED_BY') ?>
                                <a href="<?= $arResult['PROPERTIES']['SUBST_URL']['VALUE'] ?>">
                                    <?= $arResult["PROPERTIES"]["SUBST_MODEL"]["VALUE"] ?>
                                    (<?= $arResult["PROPERTIES"]["Start_End_Production"]["VALUE"] ?>)
                                </a>
                            </span>
                        <?php endif; ?>
                        <?php if ($arResult['PRICES']['BASE']['VALUE'] == 0): ?>
                            <span class="no_price"><?= GetMessage('CATALOG_TEMPORARILY_UNAVAILABLE') ?></span>
                            <span class="no_price"><a href="<?= $arResult['SECTION']['SECTION_PAGE_URL'] ?>"><?= GetMessage('CATALOG_SIMILAR_MODELS') ?></a></span>
                            <div class="product__footer">
                                <span data-modal="message" class="btn">
                                    <?= GetMessage('CATALOG_PRICE_REPLACEMENT_REQUEST') ?>
                                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" />
                                    </svg>
                                </span>
                            </div>
                        <?php endif; ?>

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
                    <img style="display:none" id="<?= $arItemIDs['PICT'] ?>">
                    <?php if ($arResult['DETAIL_PICTURE']): ?>
                        <a class="item-fancy" href="<?= $arResult['DETAIL_PICTURE']['SRC'] ?>" rel="item-imgs">
                            <img itemprop="image"  src="<?= $arResult['smallyIMG']['src'] ?>" width="<?= $file['width'] ?>" height="<?= $file['height'] ?>" alt="">
                        </a>
                    <? else: ?>
                        <img itemprop="image" src="/img/sorry_big_<?= SITE_CUR_LANG ?>.gif" alt="">
                    <?php endif; ?>

                    <a class="product__award" href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html"
                       target="_blank"
                       onclick="window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;">
                        <img src="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png">
                    </a>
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
	echo "<section class='section --editor'><div class='wrap'>$text</div></section>";
}
?>
<?php include __DIR__ . '/include/see_also.php'?>
<?php include __DIR__ . '/include/viewed_products.php'?>
<?php include __DIR__ . '/include/js_params.php'?>
