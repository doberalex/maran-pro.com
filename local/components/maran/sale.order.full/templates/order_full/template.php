<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/php_interface/include/basket/BasePageForOrder.php');
?>
<section class="order section">
    <div class="wrap">
    <!--steps begin-->
    <div class="order row">
        <div class="col-lg-8 col-md-7 order-col">
            <!--steps end-->
            <?
            if (!$USER->IsAuthorized()) {
                echo ShowError($arResult["ERROR_MESSAGE"]);
                include($_SERVER["DOCUMENT_ROOT"] . $templateFolder . "/auth.php");
            } else {
                if ($arResult["CurrentStep"] < 6):?>
        <form id="address_form" class="order-step order-step-1 row form" method="post" action="<?= htmlspecialcharsbx($arParams["PATH_TO_ORDER"]) ?>" name="order_form">
                    <?= bitrix_sessid_post() ?>
                <? endif; ?>
                <div class="order-form-col">
                    <?
                    if ($arResult["CurrentStep"] < 6) { ?>
                        <div class="panel" id="accordion" role="tablist" aria-multiselectable="true">
                            <div class="panel__item">
                                <div class="panel__head" role="tab">
                                    <a href="#step2"
                                        <? if ($arResult["CurrentStep"] > 2) { ?>
                                            onclick="document.order_form.CurrentStep.value='2';
                                       document.order_form.BACK.value='Y';
                                       document.order_form.submit();"
                                        <? } ?>
                                       class="panel__title <?= ($arResult["CurrentStep"] != 2) ? 'collapsed' : '' ?>">
<!--                                        --><?php //= GetMessage('STOF_DELIVERY_ADDRESS') ?>
                                        <?= GetMessage('STOF_SHIPPING_ADDRESS') ?>
                                    </a>
                                </div>
                                <div id="col-2"
                                     class="panel-collapse collapse <?= ($arResult["CurrentStep"] == 2) ? 'in' : '' ?>">
                                    <div class="panel__body">
                                        <?php echo ShowError($arResult["ERROR_MESSAGE"]); ?><br>
                                        <?php
                                        if ($arResult["CurrentStep"] == 2)
                                            include($_SERVER["DOCUMENT_ROOT"] . $templateFolder . "/step2.php");
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel__item">
                                <div class="panel__head" role="tab">
                                    <a href="#step4"
                                        <? if ($arResult["CurrentStep"] > 5) { ?>
                                            onclick="document.order_form.CurrentStep.value='5';
                                       document.order_form.BACK.value='Y';
                                       document.order_form.submit();"
                                            <?
                                        } ?>
                                       class="panel__title <?= (!in_array($arResult["CurrentStep"], [5])) ? 'collapsed' : '' ?>">
                                        <?= GetMessage('STOF_CONFIRM') ?>
                                    </a>
                                </div>
                                <div id="col-4"
                                     class="panel-collapse collapse <?= (in_array($arResult["CurrentStep"], [5])) ? 'in' : '' ?>">
                                    <div class="panel__body">
                                        <?
                                        if ($arResult["CurrentStep"] == 5)
                                            include($_SERVER["DOCUMENT_ROOT"] . $templateFolder . "/step5.php");
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel__item">
                                <div class="panel__head" role="tab">
                                    <a href="#step6" class="panel__title <?= ($arResult["CurrentStep"] != 3) ? 'collapsed' : '' ?>">
<!--                                        --><?php //= GetMessage('STOF_PAYMENT') ?>
                                        <?= GetMessage('STOF_SHIPPING_COSTS') ?>
                                    </a>
                                </div>
                                <div id="col-2" class="panel-collapse collapse">
                                    <div class="panel__body"></div>
                                </div>
                            </div>
                            <div class="panel__item">
                                <div class="panel__head" role="tab">
                                    <a href="javascript:void(0)" class="panel__title collapsed">
                                        <?= GetMessage('STOF_PAYMENT_NEW');?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <? }
                    if ($arResult["CurrentStep"] >= 6)
                        include($_SERVER["DOCUMENT_ROOT"] . $templateFolder . "/step6.php");
                    ?>
                </div>

                <? if ($arResult["CurrentStep"] > 0 && $arResult["CurrentStep"] <= 7): ?>
                    <input type="hidden" name="ORDER_PRICE" value="<?= $arResult["ORDER_PRICE"] ?>">
                    <input type="hidden" name="ORDER_WEIGHT" value="<?= $arResult["ORDER_WEIGHT"] ?>">
                    <input type="hidden" name="SKIP_FIRST_STEP" value="<?= $arResult["SKIP_FIRST_STEP"] ?>">
                    <input type="hidden" name="SKIP_SECOND_STEP" value="<?= $arResult["SKIP_SECOND_STEP"] ?>">
                    <input type="hidden" name="SKIP_THIRD_STEP" value="<?= $arResult["SKIP_THIRD_STEP"] ?>">
                    <input type="hidden" name="SKIP_FORTH_STEP" value="<?= $arResult["SKIP_FORTH_STEP"] ?>">
                <? endif ?>

                <? if ($arResult["CurrentStep"] > 1 && $arResult["CurrentStep"] <= 6): ?>
                    <input type="hidden" name="PERSON_TYPE" value="<?= $arResult["PERSON_TYPE"] ?>">
                    <input type="hidden" name="BACK" value="">
                <? endif ?>

                <? if ($arResult["CurrentStep"] > 2 && $arResult["CurrentStep"] <= 6): ?>
                    <input type="hidden" name="PROFILE_ID" value="<?= $arResult["PROFILE_ID"] ?>">
                    <input type="hidden" name="DELIVERY_LOCATION" value="<?= $arResult["DELIVERY_LOCATION"] ?>">
                    <?
                    $dbOrderProps = CSaleOrderProps::GetList(
                        array("SORT" => "ASC"),
                        array("PERSON_TYPE_ID" => $arResult["PERSON_TYPE"], "ACTIVE" => "Y", "UTIL" => "N"),
                        false,
                        false,
                        array("ID", "TYPE", "SORT")
                    );
                    while ($arOrderProps = $dbOrderProps->Fetch()) {
                        if ($arOrderProps["TYPE"] == "MULTISELECT") {
                            if (count($arResult["POST"]["ORDER_PROP_" . $arOrderProps["ID"]]) > 0) {
                                for ($i = 0; $i < count($arResult["POST"]["ORDER_PROP_" . $arOrderProps["ID"]]); $i++) {
                                    ?><input type="hidden" name="ORDER_PROP_<?= $arOrderProps["ID"] ?>[]"
                                             value="<?= $arResult["POST"]["ORDER_PROP_" . $arOrderProps["ID"]][$i] ?>"><?
                                }
                            } else {
                                ?><input type="hidden" name="ORDER_PROP_<?= $arOrderProps["ID"] ?>[]" value=""><?
                            }
                        } else {
                            ?><input type="hidden" name="ORDER_PROP_<?= $arOrderProps["ID"] ?>"
                                     value="<?= $arResult["POST"]["ORDER_PROP_" . $arOrderProps["ID"]] ?>"><?
                        }
                    }
                    ?>
                <? endif ?>

                <? if ($arResult["CurrentStep"] > 3 && $arResult["CurrentStep"] < 6): ?>
                    <input type="hidden" name="DELIVERY_ID"
                           value="<?= is_array($arResult["DELIVERY_ID"]) ? implode(":", $arResult["DELIVERY_ID"]) : IntVal($arResult["DELIVERY_ID"]) ?>">
                <? endif ?>

                <? if ($arResult["CurrentStep"] > 4 && $arResult["CurrentStep"] < 6): ?>
                    <input type="hidden" name="TAX_EXEMPT" value="<?= $arResult["TAX_EXEMPT"] ?>">
                    <input type="hidden" name="PAY_SYSTEM_ID" value="<?= $arResult["PAY_SYSTEM_ID"] ?>">
                    <input type="hidden" name="PAY_CURRENT_ACCOUNT" value="<?= $arResult["PAY_CURRENT_ACCOUNT"] ?>">
                <? endif ?>

                <? if ($arResult["CurrentStep"] < 6): ?>
                    <input type="hidden" name="CurrentStep" value="<?= ($arResult["CurrentStep"] + 1) ?>">
                <? endif ?>

                <? if ($arResult["CurrentStep"] < 6): ?>
                    </form>
                <? endif; ?>
                <?
            }
            ?>
        </div>
        <?php if ($arResult["CurrentStep"] != 7): ?>
            <div class="col-lg-4 col-md-5 order-col">
                <? $APPLICATION->IncludeComponent(
                    "bitrix:sale.basket.basket",
                    "sale.basket.order",
                    array(
                        "PATH_TO_ORDER" => "/personal/order.php",
                        "HIDE_COUPON" => "N",
                        "COLUMNS_LIST" => array(
                            0 => "PROPERTY_Marke",
                            1 => "PROPERTY_Modell",
                            2 => "PROPERTY_Brand",
                            3 => "PROPERTY_Model",
                        ),
                        "PRICE_VAT_SHOW_VALUE" => "Y",
                        "COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
                        "USE_PREPAYMENT" => "N",
                        "QUANTITY_FLOAT" => "N",
                        "SET_TITLE" => "N",
                        "ACTION_VARIABLE" => "action",
                        "COMPONENT_TEMPLATE" => "sale.basket.order",
                        "OFFERS_PROPS" => "",
                        "AUTO_CALCULATION" => "Y",
                        "USE_GIFTS" => "Y",
                        "GIFTS_PLACE" => "BOTTOM",
                        "GIFTS_BLOCK_TITLE" => "Select a gift",
                        "GIFTS_HIDE_BLOCK_TITLE" => "N",
                        "GIFTS_TEXT_LABEL_GIFT" => "Gift",
                        "GIFTS_PRODUCT_QUANTITY_VARIABLE" => "",
                        "GIFTS_PRODUCT_PROPS_VARIABLE" => "prop",
                        "GIFTS_SHOW_OLD_PRICE" => "N",
                        "GIFTS_SHOW_DISCOUNT_PERCENT" => "Y",
                        "GIFTS_SHOW_NAME" => "Y",
                        "GIFTS_SHOW_IMAGE" => "Y",
                        "GIFTS_MESS_BTN_BUY" => "Select",
                        "GIFTS_MESS_BTN_DETAIL" => "Details",
                        "GIFTS_PAGE_ELEMENT_COUNT" => "4",
                        "GIFTS_CONVERT_CURRENCY" => "N",
                        "GIFTS_HIDE_NOT_AVAILABLE" => "N"
                    ),
                    false
                ); ?>
            </div>
        <?php endif; ?>
    </div>
    </div>
</section>