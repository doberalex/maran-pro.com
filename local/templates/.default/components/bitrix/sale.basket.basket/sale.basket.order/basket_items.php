<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$registerUrl = SITE_ID === 's1' ? '/de/registrieren/' : '/en/register/' ;
$cartUrl = SITE_ID === 's1' ? '/de/warenkorb/' : '/en/cart/' ;
?>
<?
if ($APPLICATION->GetCurDir() != $registerUrl) { ?>
    <div class="order-info">
        <div class="order-info-body">
            <div class="box">
                <div class="order-info-title"><?= GetMessage('SALE_YOUR_ORDER') ?>
                    <a href="<?= $cartUrl ?>"><?= GetMessage('SALE_CART_CHANGE') ?></a>
                </div>
                <div class="order-info__list">
                    <div class="order-info__row">
                        <div class="order-info__item">
                        </div>
                    </div>
                    <?php
                    $all_price = 0;
                    foreach ($arResult['ITEMS']['AnDelCanBuy'] as $items): ?>
                        <div class="order-info__row tovar">
                            <div class="order-info__item">
                                <?
                                $res = CIBlockElement::GetByID($items['PRODUCT_ID']);
                                if ($ar_res = $res->GetNext()) {
                                    $arIBlockSection = GetIBlockSection($ar_res['IBLOCK_SECTION_ID']);
                                }

                                $picture = $items['PREVIEW_PICTURE_SRC'] ?: $items['DETAIL_PICTURE_SRC'] ?: "/img/sorry_big_".SITE_CUR_LANG.".gif";
                                ?>
                                <div class="hidden hidden-cart"
                                     data-id="<?= $items['PRODUCT_ID'] ?>"
                                     data-name="<?= $items['NAME'] ?>"
                                     data-price="<?= $items['PRICE'] ?>"
                                     data-quantity="<?= $items['QUANTITY'] ?>"
                                     data-category="<?= $arIBlockSection['NAME'] ?>"></div>
                                <div class="img">
                                    <img src="<?= $picture ?>" alt="">
                                </div>
                                <a class="order-info__name" href="<?= $items["DETAIL_PAGE_URL"] ?>">
                                        <?php $name = $items['NEW_NAME'];
                                        if (strlen($name) > 35) {
                                            $name = substr($name, 0, 35) . '...';
                                        }
                                        echo $name ?>
                                </a>
                                <span class="order-info__quanity"><?= $items['QUANTITY'] ?>pcs.</span>
                                <span class="order-info__sum">€<?= number_format($items['PRICE'], 2) ?></span>
                                <?php
                                $SUM = ($items['PRICE'] * $items['QUANTITY']) + $SUM; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="box">
                <?php global $tax, $cart_sum, $cart_sum_default, $markup25; ?>
                <div class="order-info__row">
                    <div class="order-info__item">
                        <span class="order-info__text"><?= GetMessage('SALE_SUM2') ?>:</span>
                        <span class="order-info__text order-info__text_right">€<?= number_format($cart_sum, 2) ?></span>
                    </div>
                    <?if($arResult["allSum"] <= 500):?>
                    <div class="order-info__item">
                        <span class="order-info__text"><?= GetMessage('SALE_HANDLING_FEE') ?>:</span>
                        <span class="order-info__text order-info__text_right">€<?= number_format($markup25, 2) ?></span>
                    </div>
                    <?endif?>
                    <?if($tax > 0):?>
                    <div class="order-info__item">
                        <span class="order-info__text"><?=VAT_GERMANY?>% <?= GetMessage('SALE_VAT') ?>:</span>
                        <span class="order-info__text order-info__text_right">€<?= number_format($tax, 2) ?></span>
                    </div>
                    <?endif?>
                </div>
            </div>
            <div class="box">
                <div class="order-info__item">
                    <span class="order-info__text"><?= GetMessage('SALE_INVOICE_AMOUNT') ?>:</span>
                    <span class="order-info__text order-info__text_right sum"><b>€<?= number_format($cart_sum + $tax + $markup25, 2) ?>
                            </b></span>
                </div>
            </div>
        </div>
    </div>
<? } ?>
<div align="center"><br>
    <a href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html" target="_blank"
       onclick="window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;">
        <img src="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png">
    </a>
</div>
