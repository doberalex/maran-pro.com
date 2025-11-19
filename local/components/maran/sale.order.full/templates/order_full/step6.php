<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$dbBasketItems = CSaleBasket::GetList(array(),array("ORDER_ID" => $arResult['ORDER']['ID']),false,false,array("PRODUCT_ID","NAME","PRICE","QUANTITY", 'DETAIL_PAGE_URL', 'PREVIEW_PICTURE'));
$preSum = 0;
$delivPrice = 0;
while ($arItems = $dbBasketItems->Fetch()) {
	$res = CIBlockElement::GetByID($arItems['PRODUCT_ID']);
	if($ar_res = $res->GetNext()) {
		$arIBlockSection = GetIBlockSection($ar_res['IBLOCK_SECTION_ID']);
	}
	$r2 = CIBlockElement::GetByID($arItems['PRODUCT_ID'])->Fetch();
    if ($r2) {
        switch ($r2['IBLOCK_ID'])
        {
            case 5:
                $title = $arItems["NAME"];
                break;
            case 4:
                $product = CCatalogProduct::GetByIDEx($arItems["PRODUCT_ID"]);
                $name = $product['PROPERTIES']['Marke']['VALUE'] . ' ' . $product['PROPERTIES']['Modell']['VALUE'];
                $code = 'Code ' . $arItems["NAME"];
                $title = "$name ($code)";
                break;
            case 9:
                $title = 'Electrolux Professional ' . $arItems["NAME"];
                break;
            case 7:
                $title = 'Electrolux Professional Spare parts ' . $arItems["NAME"];
                break;
            default:
                $title = 'Electrolux Professional ' . $arItems["NAME"];
        }
        $arItems['NEW_NAME'] = $title;
    }

    $arItems['PICTURE'] = CFile::GetPath($r2['PREVIEW_PICTURE']) ?: CFile::GetPath($r2['DETAIL_PICTURE']) ?: "/img/sorry_big_".SITE_CUR_LANG.".gif";
	$arResult['ITEMS_BASKET'][] = $arItems;
	?>
	<div class="hidden hidden-cart"
	data-id="<?=$arItems['PRODUCT_ID']?>"
	data-name="<?=$arItems['NAME']?>"
	data-price="<?=$arItems['PRICE']?>"
	data-quantity="<?=$arItems['QUANTITY']?>"
	data-category="<?=$arIBlockSection['NAME']?>"></div>
	<?php
    $preSum += $arItems['PRICE'] * $arItems['QUANTITY'];
}
if(!$_REQUEST['redirect'])
{
    LocalRedirect($APPLICATION->GetCurPageParam('redirect=Y'));
} else {
    if ($arResult["ORDER"]["USER_ID"]) {
        $arGroups = CUser::GetUserGroup($arResult["ORDER"]["USER_ID"]);
        $delGroups = [12];

        if (count(array_diff($delGroups, $arGroups)) != count($delGroups)) {
            CUser::SetUserGroup($arResult["ORDER"]["USER_ID"], array_diff($arGroups, $delGroups));
        }
    }
}
?>
<div class="hidden order"
data-id="<?=$arResult['ORDER']['ACCOUNT_NUMBER']?>"
data-revenue="<?=$arResult['ORDER']['PRICE']?>"
data-tax="<?=$arResult['ORDER']['TAX_VALUE']?>"></div>
<?php
if (!empty($arResult["ORDER"]))
{
    if (!empty($arResult['ORDER']['PRICE_DELIVERY']) && $arResult['ORDER']['PRICE_DELIVERY'] > 0) {
        $delivPrice = $arResult['ORDER']['PRICE_DELIVERY'];
//        $preSum = $preSum + $delivPrice;
    }

    if (!empty($arResult["PAY_SYSTEM"]))
    {
        if (strlen($arResult["PAY_SYSTEM"]["PATH_TO_ACTION"])>0)
        {
            try
            {
                if ($arResult['CHECK_PAY'] == 'N') {?>
                    <div class="row panel">
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_SHIPPING_ADDRESS') ?></div>
                            </div>
                        </div>
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_CONFIRM') ?></div>
                            </div>
                        </div>
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_SHIPPING_COSTS') ?></div>
                            </div>
                        </div>
                        <div class="panel__body">
                            <?= GetMessage("STOF_SHIPPING_TEXT"); ?>
                            <div class="cat-main-block">
                                <a href="<?= GetMessage("STOF_ACCOUNT_HREF"); ?>"
                                   class="btn btn-main"><?= GetMessage("STOF_ACCOUNT"); ?></a>
                            </div>
                        </div>
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_PAYMENT_NEW') ?></div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                if ($arResult['CHECK_PAY'] == 'Y' && $arResult['ORDER']['PAYED'] == 'N') {?>
                    <div class="row panel">
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_SHIPPING_ADDRESS') ?></div>
                            </div>
                        </div>
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_CONFIRM') ?></div>
                            </div>
                        </div>
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_SHIPPING_COSTS') ?></div>
                            </div>
                        </div>
                        <div class="panel__item">
                            <div class="panel__head">
                                <div class="panel__title collapsed"><?= GetMessage('STOF_PAYMENT_NEW') ?></div>
                            </div>
                            <div class="panel__body">
                                <?php include($arResult["PAY_SYSTEM"]["PATH_TO_ACTION"]); ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            catch(\Bitrix\Main\SystemException $e)
            {
                if($e->getCode() == CSalePaySystemAction::GET_PARAM_VALUE)
                    $message = GetMessage("SOA_TEMPL_ORDER_PS_ERROR");
                else
                    $message = $e->getMessage();

                echo '<span style="color:red;">'.$message.'</span>';
            }
        }
    }
}
else
{
    ?>
    <b><?echo GetMessage("STOF_ERROR_ORDER_CREATE")?></b><br /><br />

    <table class="sale_order_full_table">
        <tr>
            <td>
                <?=str_replace("#ORDER_ID#", $arResult["ORDER_ID"], GetMessage("STOF_NO_ORDER"))?>
                <?=GetMessage("STOF_CONTACT_ADMIN")?>
            </td>
        </tr>
    </table>
    <?
}
?>
</div></div>
<div class="col-lg-4 col-md-5 order-col">
    <form method="post" action="/en/order/?CurrentStep=7&amp;ORDER_ID=O-2019-00455" class="cart-form" name="basket_form" id="basket_form">
        <div class="order-info">
            <div class="order-info-body">
                <div class="box">
                    <div class="order-info-title"><?= GetMessage('STOF_YOUR_ORDER') ?></div>
                    <div class="order-info__list">
                        <div class="order-info__row">
                            <div class="order-info__item">
                            </div>
                        </div>
                        <?foreach ($arResult['ITEMS_BASKET'] as $arItem):?>
                            <div class="order-info__row tovar">
                                <div class="order-info__item">
                                    <div class="hidden hidden-cart" data-id="31050" data-name="2 COVERING SHELL KIT FOR UNIT W/O GANTRY (Code 856425)" data-price="109.5" data-quantity="1" data-category="End elements"></div>
                                    <div class="img">
                                        <img src="<?=$arItem["PICTURE"]?>" alt="">
                                    </div>
                                    <a class="order-info__name" href="<?=$arItem['DETAIL_PAGE_URL']?>">
                                        <?= $arItem['NEW_NAME']?>
                                    </a>
                                    <span class="order-info__quanity"><?=intval($arItem['QUANTITY'])?>pcs.</span>
                                    <span class="order-info__sum">€<?=number_format($arItem['PRICE'], 2)?></span>
                                </div>
                            </div>
                        <?endforeach;?>
                    </div>
                </div>
                <div class="box">
                    <div class="order-info__row">
                        <div class="order-info__item">
                            <span class="order-info__text"><?= GetMessage('STOF_SUM') ?>:</span>
                            <span class="order-info__text order-info__text_right">€<?=number_format($preSum, 2)?></span>
                        </div>
                        <?if((int)$preSum < 500):?>
                            <div class="order-info__item">
                                <span class="order-info__text"><?= GetMessage('STOF_HANDLING_FEE') ?>:</span>
                                <span class="order-info__text order-info__text_right">€25.00</span>
                            </div>
                        <?endif;?>
                        <?php if ($delivPrice > 0) {?>
                            <div class="order-info__row">
                                <div class="order-info__item">
                                    <span class="order-info__text"><?= GetMessage('STOF_SUM_DELIVERY') ?>:</span>
                                    <span class="order-info__text order-info__text_right">€<?=number_format($delivPrice, 2)?></span>
                                </div>
                            </div>
                        <?php }?>
                        <?if((float)$arResult['ORDER']['TAX_VALUE'] > 0):
                            $tax = ($preSum) < 500 ? ($preSum + 25 + $delivPrice) / 100 * VAT_GERMANY : ($preSum + $delivPrice) / 100 * VAT_GERMANY
                            ?>
                            <div class="order-info__item">
                                <span class="order-info__text"><?=VAT_GERMANY?><?= GetMessage('STOF_VAT') ?>:</span>
                                <span class="order-info__text order-info__text_right">€<?=number_format($tax, 2)?></span>
                            </div>
                        <?endif;?>
                    </div>
                </div>
                <div class="box">
                    <div class="order-info__item">
                        <span class="order-info__text"><?= GetMessage('STOF_INVOICE_AMOUNT') ?>:</span>
                        <span class="order-info__text order-info__text_right sum"><b>€<?=((int)$arResult['ORDER']['PRICE'] < 500) ? $arResult['ORDER']['PRICE'] : $arResult['ORDER']['PRICE']?></b></span>
                    </div>
                </div>
            </div>
        </div>
        <div align="center"><br>
            <a href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html" target="_blank" onclick="window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;">
                <img src="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png">
            </a>
        </div>
        <input type="hidden" name="BasketOrder" value="BasketOrder">
    </form>
</div>
