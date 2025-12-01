<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?php
global $mapNameFields;
$count = 0;
?>

<section class="order section">
    <div class="wrap">
        <h1 class="h1">Му account</h1>
        <div class="tab">

            <div class="tab__header">
                <div <?= $USER->IsAuthorized() ? 'class="tab__link --active"' : 'class="tab__link"'?>>
                    My Orders
                </div>
                <div <?= !$USER->IsAuthorized() ? 'class="tab__link --active"' : 'class="tab__link"'?>>
                    Profile
                </div>
            </div>

            <div class="tab__container">
                <div class="tab__block <?=$USER->IsAuthorized() ? ' --active' : ''?>">
                    <div class="order__table">
                        <div class="order__header">
                            <div class="order__header-item">№</div>
                            <div class="order__header-item"><?=GetMessage("ORDER_COL_DATE")?></div>
                            <div class="order__header-item"><?=GetMessage("ORDER_COL_POSITIONS")?></div>
                            <div class="order__header-item"><?=GetMessage("ORDER_COL_TOTAL")?></div>
                            <div class="order__header-item"><?=GetMessage("ORDER_COL_STATUS")?></div>
<!--                            <div class="order__header-item">--><?php //=GetMessage("ORDER_COL_PAY")?><!--</div>-->
<!--                            <div class="order__header-item">--><?php //=GetMessage("ORDER_COL_REQUEST_PROFORMA")?><!--</div>-->
<!--                            <div class="order__header-item">--><?php //=GetMessage("ORDER_COL_REPEAT")?><!--</div>-->
                            <?/*<td class="cab-td cab-doc text-center"><?=GetMessage("ORDER_COL_CANCEL")?></td>*/?>
                        </div>

                        <?php foreach ($arResult['ORDERS'] as $orders): ?>
                            <?php
                            $tax = $orders["ORDER"]["TAX_VALUE"];
                            $GLOBALS['cancel_url'] = $orders['ORDER']['URL_TO_CANCEL'];
                            ?>
                            <?php $ID = $orders['ORDER']['ID']; ?>
                            <?php if (($count % 2) == 0): ?>
                                <div class="order__item">
                            <?php endif; ?>
                            <?php if (($count % 2) != 0): ?>
                                <div class="order__item">
                            <?php endif; ?>
                                    <div class="order__info">
                                        <div class="order__inner">
                                            <div class="order__inner-item" data-info="Order No.">
                                                <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14.7422 6.75742L14.025 6.11037L7.37109 12.6496L0.717187 6.11037L-1.3081e-07 6.75742L7.37109 14L14.7422 6.75742ZM7.37109 7.97963L-5.79742e-07 0.73705L0.717187 0.0900001L7.37109 6.62926L14.025 0.0899995L14.7422 0.737049L7.37109 7.97963Z" fill="#E01A49" />
                                                </svg>
                                                <span><?= $orders['ORDER']['ACCOUNT_NUMBER'] ?></span>
                                            </div>
                                            <div class="order__inner-item" data-info="<?=GetMessage("ORDER_COL_DATE")?>">
                                                <?= $orders['ORDER']['DATE_INSERT_FORMATED'] ?>
                                            </div>
                                            <div class="order__inner-item" data-info="<?=GetMessage("ORDER_COL_POSITIONS")?>">
                                                <?= count($orders['BASKET_ITEMS']); ?>
                                            </div>
                                            <div class="order__inner-item" data-info="Summe der, €">
                                                <?= $orders['ORDER']['FORMATED_PRICE'] ?>
                                            </div>
                                            <div class="order__inner-item" data-info="<?=GetMessage("ORDER_COL_TOTAL")?>">
                                                <?php if ($orders['ORDER']['STATUS_ID'] == 'N'): ?>
                                                    <span class="adopted"></span>Created
                                                <?php endif; ?>
                                                <?php if ($orders['ORDER']['STATUS_ID'] == 'P'): ?>
                                                    <span class="paid"></span>Paid
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div id="dynamicBlock" class="order__hidden">
                                            <div class="order__list">
                                                <?php
                                                $orderItemsSum = 0;
                                                ?>
                                                <?php foreach ($orders['BASKET_ITEMS'] as $items): ?>
                                                    <?php
                                                    $orderItemsSum += $items["PRICE"] * $items["QUANTITY"];
                                                    ?>
                                                    <div class="order__list-item">
                                                        <a class="order__list-img" href="<?= $items["DETAIL_PAGE_URL"] ?>">
                                                            <?php
                                                            $product = CCatalogProduct::GetByIDEx($items["PRODUCT_ID"]);
                                                            $id_pic = $product['DETAIL_PICTURE'];
                                                            $url_pic = CFile::GetPath($id_pic);

                                                            if ($url_pic) {
                                                                $file = CFile::ResizeImageGet($id_pic, array('width' => 150, 'height' => 150), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                                                                echo '<img src="' . $file['src'] . '" width="' . $file['width'] . '"  />';
                                                            } else
                                                                echo '<img src="/img/sorry_big_'.SITE_CUR_LANG.'.gif" alt="'.$items['NAME'].'">';
                                                            ?>
                                                        </a>
                                                        <div class="order__list-info">
                                                            <a class="order__list-title" href="<?= $items["DETAIL_PAGE_URL"] ?>">
                                                                <?php
                                                                echo $items['NAME'];
                                                                ?>
                                                            </a>
                                                            <div class="order__list-footer">
                                                                <div class="order__list-total">
                                                                    <?= $items['QUANTITY'] ?>pcs.
                                                                </div>
                                                                <div class="order__list-price">
                                                                    €<?= number_format($items['PRICE'], 2, '.', ',') ?>
                                                                </div>
                                                            </div>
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
                                                                <span class="order-info__text">Sum:</span>
                                                                <span class="order-info__text order-info__text_right">€<?= number_format($orderItemsSum, 2) ?></span>
                                                            </div>
                                                            <?if($hasFee25):?>
                                                                <div class="order-info__item">
                                                                    <span class="order-info__text">Handling fee for orders under 500 EUR:</span>
                                                                    <span class="order-info__text order-info__text_right">€<?= number_format($fee25, 2) ?></span>
                                                                </div>
                                                            <?endif?>
                                                            <?php if (!empty($orders['ORDER']['PRICE_DELIVERY']) && $orders['ORDER']['PRICE_DELIVERY'] > 0) {?>
                                                                <div class="order-info__item">
                                                                    <span class="order-info__text">Shipping:</span>
                                                                    <span class="order-info__text order-info__text_right">€<?= number_format($orders['ORDER']['PRICE_DELIVERY'], 2) ?></span>
                                                                </div>
                                                            <?php }?>
                                                        </div>
                                                    </div>
                                                    <?if($hasTax):?>
                                                        <div class="order-card-info">
                                                            <div class="order-info__row">
                                                                <div class="order-info__item">
                                                                    <span class="order-info__text">19% VAT.:</span>
                                                                    <span class="order-info__text order-info__text_right">€<?= number_format($tax, 2) ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?endif?>
                                                <?endif?>
                                            </div>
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
                                                "fingli",
                                                $arDetParams,
                                                $component
                                            );
                                            ?>
                                        </div>
                                    </div>
                                    <div class="order__actions">
                                        <span class="btn">
                                            <?php if ($orders['ORDER']['STATUS_ID'] != 'P'): ?>
                                                <?php if ($orders['CHECK_PAY'] == 'Y') {?>
                                                    <a href="/en/order/?CurrentStep=7&ORDER_ID=<?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>">Pay</a>
                                                <?php }?>
                                                <?php if ($orders['CHECK_PAY'] == 'N') {?>
                                                    <a href="javascript:void(0);" style="pointer-events: none; opacity: 0.54;">Pay</a>
                                                <?php }?>
                                            <?php endif; ?>
                                        </span>
                                        <span id="js-request-proforma" class="btn"
                                             data-email="<?=$USER->GetEmail()?>"
                                             data-name="<?=$USER->GetFullName()?>"
                                             data-order-id="<?=$orders['ORDER']['ID']?>"
                                             data-message="<?='Order No: ' . $orders['ORDER']['ID'] . ' Proforma Request'?>">
                                            <a href="#"><?=GetMessage("ORDER_COL_REQUEST_PROFORMA")?></a>
                                        </span>
                                        <span class="btn" data-title="<?=GetMessage("ORDER_COL_STATUS")?>">
                                            <a href="?COPY_ORDER=Y&ID=<?= $orders['ORDER']['ACCOUNT_NUMBER'] ?>" >Repeat</a>
                                        </span>
                                        <?/*
                                        <td class="cab-td cab-deliv text-center" data-title="<?=GetMessage("ORDER_COL_REPEAT2")?>">
                                            <a href="<?= $orders['ORDER']['URL_TO_CANCEL'] ?>" class="btn btn-danger">Cancel</a>
                                        </td>
                                        */?>
                                    </div>
                                </div>
                            <?php
                            $count++;
                        endforeach;
                        ?>
                    </div>
                </div>

                <div class="tab__block <?=!$USER->IsAuthorized() ? ' --active' : ''?>">
                    <?php $APPLICATION->IncludeComponent(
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
        </div>
    </div>
</section>
<script>
    $(document).ready(function () {
        document.querySelector('.js-send-form').onclick = function () {
            document.getElementById('js-modal-form').style.display = 'none';
            document.getElementById('js-load-gif').style.display = 'block';
        }

        $('#js-request-proforma a').click(function(){
            let $modal = $('#message');
            if($modal.length > 0) {
                let data = this.closest('#js-request-proforma').dataset;

                $modal.find('.js_f_email input').val(data.email);
                $modal.find('.js_f_name textarea').val(data.name);
                $modal.find('.js_f_message textarea').val(data.message);

                $modal.css('display', 'block');
                $modal.find('.modal__block').css('display', 'block');

                // $.fancybox({
                //     href: '#message',
                //     padding: 0,
                //     margin: 0,
                //     wrapCSS: 'modal-wrapp'
                // });
            }

            return false;
        });
    });
</script>