<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?php
global $mapNameFields;
$count = 0;
?>

<ul class="tabs-nav tabs-nav-page tabs-nav-cabinet" data-tabs=".cabinet-tabs">
    <li id="tab1_de" data-tab="#cabinet-tab-1" <?=$USER->IsAuthorized() ? ' class="active"' : ''?>><span>Ihre Aufträge</span></li>
    <li data-tab="#cabinet-tab-2" <?=!$USER->IsAuthorized() ? ' class="active"' : ''?>><span>Profil-Einstellungen</span></li>
</ul>


<div class="cabinet-tabs tabs-wrapp de">
    <div id="cabinet-tab-1" class="tab-block <?=$USER->IsAuthorized() ? ' active"' : ''?>">
        <div class="cabinet-table cabinet-table__mobile">
            <div class="order-list__container">
                <?php foreach ($arResult['ORDERS'] as $orders): ?>
                    <?php
                    $tax = $orders["ORDER"]["TAX_VALUE"];
                    $GLOBALS['cancel_url'] = $orders['ORDER']['URL_TO_CANCEL'];

                    $orders['ORDER']['FORMATED_PRICE'] = preg_replace("/[^\d.,]/", "", $orders['ORDER']['FORMATED_PRICE']);

                    $props = sortArrayByAnotherArray($orders["ORDER_PROPS"], "NAME", array_keys($mapNameFields));
                    ?>
                    <div class="order-item">
                        <div class="order-item__header">
                            <div class="order-item__number">
                                <span>Bestellung # <?= $orders['ORDER']['ACCOUNT_NUMBER'] ?></span>
                            </div>
                            <div class="order-item__header-buttons">
                                <div class="order-item__collapse-details order-item__collapse-details--collapsed"></div>
                            </div>
                        </div>
                        <div class="order-item__body">
                            <div class="order-item__short-details">
                                <table class="order-item__short-details-table">
                                    <tbody>
                                    <tr>
                                        <td><?=GetMessage("ORDER_COL_DATE")?>:</td>
                                        <td><?= $orders['ORDER']['DATE_INSERT_FORMATED'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><?=GetMessage("ORDER_COL_POSITIONS")?>:</td>
                                        <td><?= count($orders['BASKET_ITEMS']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><?=GetMessage("ORDER_COL_TOTAL")?>:</td>
                                        <td><?= $orders['ORDER']['FORMATED_PRICE'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><?=GetMessage("ORDER_COL_STATUS")?></td>
                                        <td>
                                            <?php if ($orders['ORDER']['STATUS_ID'] == 'N'): ?>
                                                Erstellt
                                            <?php endif; ?>
                                            <?php if ($orders['ORDER']['STATUS_ID'] == 'P'): ?>
                                                Bezahlt
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="order-item__details order-item__details--collapsed">
                                <div class="order-item__details__group">
                                    <div class="order-item__details__group-title">Lieferadresse</div>
                                    <table class="order-item__details-table">
                                        <tbody>
                                        <? foreach ($props as $prop) {
                                            if ($prop["VALUE"] && in_array(trim($prop["NAME"]), array_keys($mapNameFields))) {
                                                ?>
                                                <tr>
                                                    <td><?= trim($prop["NAME"]) ?>:</td>
                                                    <td><?= $prop["VALUE"] ?></td>
                                                </tr>
                                                <?
                                            }
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="order-item__details__positions">
                                    <?php
                                    $orderItemsSum = 0;
                                    ?>
                                    <?php foreach ($orders['BASKET_ITEMS'] as $items): ?>
                                        <?php
                                        $orderItemsSum += $items["PRICE"] * $items["QUANTITY"];

                                        $product = CCatalogProduct::GetByIDEx($items["PRODUCT_ID"]);
                                        $id_pic = $product['DETAIL_PICTURE'];
                                        $url_pic = CFile::GetPath($id_pic);
                                        $src = "/img/sorry_big_".SITE_CUR_LANG.".gif";

                                        if ($url_pic) {
                                            $file = CFile::ResizeImageGet($id_pic, array('width' => 150, 'height' => 150), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                                            $src = $file['src'];
                                        }
                                        ?>
                                        <div class="order-item__position">
                                            <a href="<?= $items["DETAIL_PAGE_URL"] ?>" class="order-item__position-photo">
                                                <img src="<?=$src?>" alt="<?= $items["NEW_NAME"] ?>">
                                            </a>
                                            <div class="order-item__position-body">
                                                <a class="order-item__position-name" href="<?= $items["DETAIL_PAGE_URL"] ?>"><?= $items["NEW_NAME"] ?></a>
                                                <div class="order-item__position-count"><?= $items['QUANTITY'] ?>pcs.</div>
                                                <div class="order-item__position-price">€<?= number_format($items['PRICE'], 2, '.', ',') ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="order-item__buttons">
                                <div class="order-item__button-group">
                                    <a href="?COPY_ORDER=Y&ID=<?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>" class="btn btn-main">Wiederholen</a>
                                </div>
                                <?php if ($orders['ORDER']['STATUS_ID'] != 'P'): ?>
                                    <?php if ($orders['CHECK_PAY'] == 'Y') {?>
                                        <div class="order-item__button-group">
                                            <a href="/de/bestellungen/?CurrentStep=7&ORDER_ID=<?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>" class="btn btn-main">Bezahlen</a>
                                        </div>
                                    <?php }?>
                                    <?php if ($orders['CHECK_PAY'] == 'N') {?>
                                        <div class="order-item__button-group">
                                            <a href="javascript:void(0)"
                                                class="btn btn-main" style="pointer-events: none; opacity: 0.54;">Bezahlen</a>
                                        </div>
                                    <?php }?>
                                <?php endif ?>
                                <?/*
                                <div class="order-item__button-group">
                                    <a href="<?= $orders['ORDER']['URL_TO_CANCEL'] ?>" class="btn btn-danger">Stornieren</a>
                                </div>
                                */?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="cabinet-table__desktop">
            <table class="cabinet-table">
                <thead>
                <tr>
                    <td class="cab-td cab-number">№</td>
                    <td class="cab-td cab-date"><?=GetMessage("ORDER_COL_DATE")?></td>
                    <td class="cab-td cab-pos"><?=GetMessage("ORDER_COL_POSITIONS")?></td>
                    <td class="cab-td cab-sum text-right"><?=GetMessage("ORDER_COL_TOTAL")?></td>
                    <td class="cab-td cab-state"><?=GetMessage("ORDER_COL_STATUS")?></td>
                    <td class="cab-td text-center"><?=GetMessage("ORDER_COL_PAY")?></td>
                    <td class="cab-td text-center"><?=GetMessage("ORDER_COL_REQUEST_PROFORMA")?></td>
                    <td class="cab-td cab-deliv text-center"><?=GetMessage("ORDER_COL_REPEAT")?></td>
                    <?/*<td class="cab-td cab-doc text-center"><?=GetMessage("ORDER_COL_CANCEL")?></td>*/?>
                </tr>
                </thead>
                <tbody>

                <?php foreach ($arResult['ORDERS'] as $orders):
                    $tax = $orders["ORDER"]["TAX_VALUE"];
                    $GLOBALS['cancel_url'] = $orders['ORDER']['URL_TO_CANCEL'];
                    ?>
                    <?php $ID = $orders['ORDER']['ID']; ?>
                    <?php if (($count % 2) == 0): ?>
                    <tr class="cab-body odd">
                <?php endif; ?>
                    <?php if (($count % 2) != 0): ?>
                    <tr class="cab-body even">
                <?php endif; ?>
                    <td class="cab-td cab-number cab-more" data-title="№">
                        <i class="ct-more-icon"></i>
                        <?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>
                    </td>
                    <td class="cab-td cab-date" data-title="<?=GetMessage("ORDER_COL_DATE")?>">
                        <?= $orders['ORDER']['DATE_INSERT_FORMATED'] ?>
                    </td>
                    <td class="cab-td cab-pos" data-title="<?=GetMessage("ORDER_COL_POSITIONS")?>">
                        <?= count($orders['BASKET_ITEMS']); ?>
                    </td>
                    <td class="cab-td cab-sum text-right" data-title="Summe der, €">
                        <?= $orders['ORDER']['FORMATED_PRICE'] ?>
                    </td>
                    <td class="cab-td cab-sum text-right" data-title="<?=GetMessage("ORDER_COL_TOTAL")?>">
                        <?php if ($orders['ORDER']['STATUS_ID'] == 'N'): ?>
                            <span class="adopted"></span>Erstellt
                        <?php endif; ?>
                        <?php if ($orders['ORDER']['STATUS_ID'] == 'P'): ?>
                            <span class="paid"></span>Bezahlt
                        <?php endif; ?>
                    </td>
                    <td class="cab-td text-center">
                        <?php if ($orders['ORDER']['STATUS_ID'] != 'P'): ?>
                            <?php if ($orders['CHECK_PAY'] == 'Y') {?>
                                <a href="/de/bestellungen/?CurrentStep=7&ORDER_ID=<?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>"
                                    class="btn btn-main">Bezahlen</a>
                            <?php }?>
                            <?php if ($orders['CHECK_PAY'] == 'N') {?>
                                <a href="javascript:void(0)"
                                   class="btn btn-main" style="pointer-events: none; opacity: 0.54;">Bezahlen</a>
                            <?php }?>
                        <?php endif; ?>
                    </td>
                    <td id="js-request-proforma" class="cab-td text-center" data-email="<?=$USER->GetEmail()?>" data-name="<?=$USER->GetFullName()?>" data-order-id="<?=$orders['ORDER']['ID']?>"
                        data-message="<?='Bestellung No: ' . $orders['ORDER']['ID'] . ' Rechnung-anfrage'?>">
                        <a href="#"
                           class="btn btn-main"><?=GetMessage("ORDER_COL_REQUEST_PROFORMA")?></a>
                    </td>
                    <td class="cab-td cab-state" data-title="<?=GetMessage("ORDER_COL_STATUS")?>">
                        <a href="?COPY_ORDER=Y&ID=<?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>" class="btn btn-main">Wiederholen</a>
                    </td>
                    <?/*
                    <td class="cab-td cab-deliv text-center" data-title="<?=GetMessage("ORDER_COL_REPEAT2")?>">
                        <a href="<?= $orders['ORDER']['URL_TO_CANCEL'] ?>" class="btn btn-danger">Stornieren</a>
                    </td>
                    */?>
                    </tr>

                    <tr class="cab-more-wrapp">
                        <td class="cab-more-cell" colspan="8">
                            <div class="cab-more-info">
                                <div class="cab-more-info__wrap">
                                    <div class="cart-table__wrapper">
                                        <table class="cart-table">
                                            <tr>
                                                <td>
                                                    <?php
                                                    $arDetParams = array(
                                                        "PATH_TO_LIST" => $arResult["PATH_TO_LIST"],
                                                        "PATH_TO_CANCEL" => $arResult["PATH_TO_CANCEL"],
                                                        "PATH_TO_PAYMENT" => "/de/meine_buchungen/payment/index.php",
                                                        "SET_TITLE" => $arParams["SET_TITLE"],
                                                        "ID" => $ID,
                                                        "ACTIVE_DATE_FORMAT" => $arParams["ACTIVE_DATE_FORMAT"],

                                                        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                                        "CACHE_TIME" => $arParams["CACHE_TIME"],
                                                        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],

                                                        "CUSTOM_SELECT_PROPS" => $arParams["CUSTOM_SELECT_PROPS"]
                                                    );
                                                    foreach ($arParams as $key => $val) {
                                                        if (strpos($key, "PROP_") !== false)
                                                            $arDetParams[$key] = $val;
                                                    }

                                                    $APPLICATION->IncludeComponent(
                                                        "bitrix:sale.personal.order.detail",
                                                        "",
                                                        $arDetParams,
                                                        $component
                                                    );
                                                    ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="card-tovars">
                                        <?php
                                        $orderItemsSum = 0;
                                        ?>
                                        <?php foreach ($orders['BASKET_ITEMS'] as $items): ?>
                                            <?php
                                            $orderItemsSum += $items["PRICE"] * $items["QUANTITY"];
                                            ?>
                                            <div class="card-tovar__order">
                                                <a class="card-tovar__img" href="<?= $items["DETAIL_PAGE_URL"] ?>">
                                                    <?php
                                                    $product = CCatalogProduct::GetByIDEx($items["PRODUCT_ID"]);
                                                    $id_pic = $product['DETAIL_PICTURE'];
                                                    $url_pic = CFile::GetPath($id_pic);

                                                    if ($url_pic) {
                                                        $file = CFile::ResizeImageGet($id_pic, array('width' => 150, 'height' => 150), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                                                        echo '<img src="' . $file['src'] . '" width="' . $file['width'] . '"  />';
                                                    } else
                                                        echo '<img src="/img/sorry_big_'.SITE_CUR_LANG.'.gif" alt="'.$items["NEW_NAME"].'">';
                                                    ?>
                                                </a>
                                                <div class="card-tovar__body">
                                                    <a class="card-tovar__name" href="<?= $items["DETAIL_PAGE_URL"] ?>">
                                                        <?php
                                                        echo $items["NEW_NAME"];
                                                        ?>
                                                    </a>
                                                    <p class="card-tovar__numb"><?= $items['QUANTITY'] ?>pcs.</p>
                                                    <p class="card-tovar__price">
                                                        €<?= number_format($items['PRICE'], 2, '.', ',') ?>
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php
                                        $fee25 = 25;

                                        $hasFee25 = $orderItemsSum <= 500;
                                        $tax = $tax > 0 ? ($orderItemsSum + $orders['ORDER']['PRICE_DELIVERY'] + ($hasFee25 ? $fee25 : 0)) * 0.19 : 0;
                                        $hasTax = $tax > 0;
                                        ?>
                                        <?if($hasFee25 || $orders['ORDER']['PRICE_DELIVERY']):?>
                                            <div class="order-card-info">
                                                <div class="order-info__row">
                                                    <div class="order-info__item">
                                                        <span class="order-info__text">Summe:</span>
                                                        <span class="order-info__text order-info__text_right">€<?= number_format($orderItemsSum, 2) ?></span>
                                                    </div>
                                                    <?if($hasFee25):?>
                                                        <div class="order-info__item">
                                                            <span class="order-info__text">Bearbeitungsgebühr für Bestellungen unter 500 EUR:</span>
                                                            <span class="order-info__text order-info__text_right">€<?= number_format($fee25, 2) ?></span>
                                                        </div>
                                                    <?endif?>
                                                    <?php if (!empty($orders['ORDER']['PRICE_DELIVERY']) && $orders['ORDER']['PRICE_DELIVERY'] > 0) {?>
                                                        <div class="order-info__item">
                                                            <span class="order-info__text">Versand:</span>
                                                            <span class="order-info__text order-info__text_right">€<?= number_format($orders['ORDER']['PRICE_DELIVERY'], 2) ?></span>
                                                        </div>
                                                    <?php }?>
                                                </div>
                                            </div>
                                        <?endif?>
                                        <?if($hasTax):?>
                                        <div class="order-card-info">
                                            <div class="order-info__row">
                                            <div class="order-info__item">
                                                <span class="order-info__text">19% MWSt.:</span>
                                                <span class="order-info__text order-info__text_right">€<?= number_format($tax, 2) ?></span>
                                            </div>
                                        </div>
                                        <?endif?>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php $count++; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div id="cabinet-tab-2" class="tab-block <?=!$USER->IsAuthorized() ? ' active' : ''?>">
        <? $APPLICATION->IncludeComponent(
            "bitrix:main.profile",
            "profile_elux",
            array(
                "AJAX_MODE" => "Y",
                "AJAX_OPTION_ADDITIONAL" => "",
                "AJAX_OPTION_HISTORY" => "N",
                "AJAX_OPTION_JUMP" => "N",
                "AJAX_OPTION_STYLE" => "Y",
                "CHECK_RIGHTS" => "Y",
                "COMPONENT_TEMPLATE" => "profile_elux",
                "SEND_INFO" => "N",
                "SET_TITLE" => "N",
                "USER_PROPERTY" => array(),
                "USER_PROPERTY_NAME" => ""
            ),
            false
        ); ?>
    </div>
</div>
<script>
    $(document).ready(function () {
        document.querySelector('.js-send-form').onclick = function () {
            document.getElementById('js-modal-form').style.display = 'none';
            document.getElementById('js-load-gif').style.display = 'block';
        }
        $('#js-request-proforma a').click(function(){
            let $modal = $('#mail');
            if($modal.length > 0) {
                let data = this.closest('#js-request-proforma').dataset;

                $modal.find('.js_f_email input').val(data.email);
                $modal.find('.js_f_name input').val(data.name);
                $modal.find('.js_f_message textarea').val(data.message);

                $.fancybox({
                    href: '#mail',
                    padding: 0,
                    margin: 0,
                    wrapCSS: 'modal-wrapp'
                });
            }

            return false;
        });
    });
</script>