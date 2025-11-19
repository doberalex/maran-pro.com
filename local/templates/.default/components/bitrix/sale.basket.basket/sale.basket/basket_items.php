<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Sale\DiscountCouponsManager;

if (!empty($arResult["ERROR_MESSAGE"]))
    ShowError($arResult["ERROR_MESSAGE"]);

global $tax, $markup25;

$bDelayColumn = false;
$bDeleteColumn = false;
$bWeightColumn = false;
$bPropsColumn = false;
$bPriceType = false;

if ($normalCount > 0) { ?>
    <section id="basket_items_list" class="cart section">
        <div class="wrap">
            <h1 class="h1"><?= GetMessage('BASKET_TITLE')?></h1>
            <div class="bx_ordercart_order_table_container">
                <table style="width: 100%" id="basket_items" class="cart__inner">
                    <thead style="display: none;">
                    <tr>
                        <td class="margin"></td>
                        <?php
                        foreach ($arResult["GRID"]["HEADERS"] as $id => $arHeader):
                            $arHeader["name"] = (isset($arHeader["name"]) ? (string)$arHeader["name"] : '');
                            if ($arHeader["name"] == '')
                                $arHeader["name"] = GetMessage("SALE_" . $arHeader["id"]);
                            $arHeaders[] = $arHeader["id"];

                            // remember which values should be shown not in the separate columns, but inside other columns
                            if (in_array($arHeader["id"], array("TYPE"))) {
                                $bPriceType = true;
                                continue;
                            } elseif ($arHeader["id"] == "PROPS") {
                                $bPropsColumn = true;
                                continue;
                            } elseif ($arHeader["id"] == "DELAY") {
                                $bDelayColumn = true;
                                continue;
                            } elseif ($arHeader["id"] == "DELETE") {
                                $bDeleteColumn = true;
                                continue;
                            } elseif ($arHeader["id"] == "WEIGHT") {
                                $bWeightColumn = true;
                            }

                            if ($arHeader["id"] == "NAME"):
                                ?>
                                <td class="item" colspan="2" id="col_<?= $arHeader["id"]; ?>">
                                <?
                            elseif ($arHeader["id"] == "PRICE"):
                                ?>
                                <td class="price" id="col_<?= $arHeader["id"]; ?>">
                                <?
                            else:
                                ?>
                                <td class="custom" id="col_<?= $arHeader["id"]; ?>">
                                <?
                            endif;
                            ?>
                            <?= $arHeader["name"]; ?>
                            </td>
                            <?
                        endforeach;

                        if ($bDeleteColumn || $bDelayColumn):
                            ?>
                            <td class="custom"></td>
                            <?
                        endif;
                        ?>
                        <td class="margin"></td>
                    </tr>
                    </thead>


                    <?php
                    foreach ($arResult["GRID"]["ROWS"] as $k => $arItem) {

                        if ($arItem["DELAY"] == "N" && $arItem["CAN_BUY"] == "Y") { ?>
                            <tr  class="cart__item" id="<?= $arItem["ID"] ?>">
                                <?php
                                foreach ($arResult["GRID"]["HEADERS"] as $id => $arHeader):

                                    if (in_array($arHeader["id"], array("PROPS", "DELAY", "DELETE", "TYPE"))) // some values are not shown in the columns in this template
                                        continue;

                                    if ($arHeader["id"] == "NAME"):
                                        ?>
                                        <td class="cart__left">

                                            <?
                                            if (strlen($arItem["PREVIEW_PICTURE_SRC"]) > 0):
                                                $url = $arItem["PREVIEW_PICTURE_SRC"];
                                            elseif (strlen($arItem["DETAIL_PICTURE_SRC"]) > 0):
                                                $url = $arItem["DETAIL_PICTURE_SRC"];
                                            else:
                                                $url = "/img/sorry_big_".SITE_CUR_LANG.".gif";
                                            endif;
                                            ?>
                                            <a class="cart__img" href="<?= $arItem["DETAIL_PAGE_URL"] ?>"><img src="<?= $url ?>" alt=""></a>

                                            <?
                                            if (!empty($arItem["BRAND"])):
                                                ?>
                                                <div class="bx_ordercart_brand">
                                                    <img alt="" src="<?= $arItem["BRAND"] ?>"/>
                                                </div>
                                                <?
                                            endif;
                                            ?>
<!--                                        </td>-->
<!--                                        <td class="item cart-table-desc">-->
                                            <div class="cart__info">
                                                <?php if (strlen($arItem["DETAIL_PAGE_URL"]) > 0): ?>
                                                    <a class="cart__title" href="<?= $arItem["DETAIL_PAGE_URL"] ?>">
                                                <?php endif;?>
                                                    <?= $arItem['NEW_NAME']?>
                                                <?php if (strlen($arItem["DETAIL_PAGE_URL"]) > 0): ?></a>
                                                <?php endif;?>
                                                <div class="cart__code">CODE <?= $arItem['NEW_CODE']?></div>
                                            </div>

                                            <div class="bx_ordercart_itemart">
                                                <?php
                                                if ($bPropsColumn):
                                                    foreach ($arItem["PROPS"] as $val):

                                                        if (is_array($arItem["SKU_DATA"])) {
                                                            $bSkip = false;
                                                            foreach ($arItem["SKU_DATA"] as $propId => $arProp) {
                                                                if ($arProp["CODE"] == $val["CODE"]) {
                                                                    $bSkip = true;
                                                                    break;
                                                                }
                                                            }
                                                            if ($bSkip)
                                                                continue;
                                                        }

                                                        echo $val["NAME"] . ":&nbsp;<span>" . $val["VALUE"] . "<span><br/>";
                                                    endforeach;
                                                endif;
                                                ?>
                                            </div>
                                            <?php
                                            if (is_array($arItem["SKU_DATA"]) && !empty($arItem["SKU_DATA"])):
                                                foreach ($arItem["SKU_DATA"] as $propId => $arProp):

                                                    // if property contains images or values
                                                    $isImgProperty = false;
                                                    if (!empty($arProp["VALUES"]) && is_array($arProp["VALUES"])) {
                                                        foreach ($arProp["VALUES"] as $id => $arVal) {
                                                            if (!empty($arVal["PICT"]) && is_array($arVal["PICT"])
                                                                && !empty($arVal["PICT"]['SRC'])
                                                            ) {
                                                                $isImgProperty = true;
                                                                break;
                                                            }
                                                        }
                                                    }
                                                    $countValues = count($arProp["VALUES"]);
                                                    $full = ($countValues > 5) ? "full" : "";

                                                    if ($isImgProperty): // iblock element relation property
                                                        ?>
                                                        <div class="bx_item_detail_scu_small_noadaptive <?= $full ?>">

                                                        <span class="bx_item_section_name_gray">
                                                            <?= $arProp["NAME"] ?>:
                                                        </span>

                                                            <div class="bx_scu_scroller_container">

                                                                <div class="bx_scu">
                                                                    <ul id="prop_<?= $arProp["CODE"] ?>_<?= $arItem["ID"] ?>"
                                                                        style="width: 200%; margin-left:0%;"
                                                                        class="sku_prop_list"
                                                                    >
                                                                        <?
                                                                        foreach ($arProp["VALUES"] as $valueId => $arSkuValue):

                                                                            $selected = "";
                                                                            foreach ($arItem["PROPS"] as $arItemProp):
                                                                                if ($arItemProp["CODE"] == $arItem["SKU_DATA"][$propId]["CODE"]) {
                                                                                    if ($arItemProp["VALUE"] == $arSkuValue["NAME"] || $arItemProp["VALUE"] == $arSkuValue["XML_ID"])
                                                                                        $selected = "bx_active";
                                                                                }
                                                                            endforeach;
                                                                            ?>
                                                                            <li style="width:10%;"
                                                                                class="sku_prop <?= $selected ?>"
                                                                                data-value-id="<?= $arSkuValue["XML_ID"] ?>"
                                                                                data-element="<?= $arItem["ID"] ?>"
                                                                                data-property="<?= $arProp["CODE"] ?>"
                                                                            >
                                                                                <a href="javascript:void(0);">
                                                                                    <span style="background-image:url(<?= $arSkuValue["PICT"]["SRC"] ?>)"></span>
                                                                                </a>
                                                                            </li>
                                                                            <?
                                                                        endforeach;
                                                                        ?>
                                                                    </ul>
                                                                </div>

                                                                <div class="bx_slide_left"
                                                                     onclick="leftScroll('<?= $arProp["CODE"] ?>', <?= $arItem["ID"] ?>, <?= $countValues ?>);"></div>
                                                                <div class="bx_slide_right"
                                                                     onclick="rightScroll('<?= $arProp["CODE"] ?>', <?= $arItem["ID"] ?>, <?= $countValues ?>);"></div>
                                                            </div>

                                                        </div>
                                                        <?
                                                    else:
                                                        ?>
                                                        <div class="bx_item_detail_size_small_noadaptive <?= $full ?>">

                                                        <span class="bx_item_section_name_gray">
                                                            <?= $arProp["NAME"] ?>:
                                                        </span>

                                                            <div class="bx_size_scroller_container">
                                                                <div class="bx_size">
                                                                    <ul id="prop_<?= $arProp["CODE"] ?>_<?= $arItem["ID"] ?>"
                                                                        style="width: 200%; margin-left:0%;"
                                                                        class="sku_prop_list"
                                                                    >
                                                                        <?
                                                                        foreach ($arProp["VALUES"] as $valueId => $arSkuValue):

                                                                            $selected = "";
                                                                            foreach ($arItem["PROPS"] as $arItemProp):
                                                                                if ($arItemProp["CODE"] == $arItem["SKU_DATA"][$propId]["CODE"]) {
                                                                                    if ($arItemProp["VALUE"] == $arSkuValue["NAME"])
                                                                                        $selected = "bx_active";
                                                                                }
                                                                            endforeach;
                                                                            ?>
                                                                            <li style="width:10%;"
                                                                                class="sku_prop <?= $selected ?>"
                                                                                data-value-id="<?= ($arProp['TYPE'] == 'S' && $arProp['USER_TYPE'] == 'directory' ? $arSkuValue['XML_ID'] : $arSkuValue['NAME']); ?>"
                                                                                data-element="<?= $arItem["ID"] ?>"
                                                                                data-property="<?= $arProp["CODE"] ?>"
                                                                            >
                                                                                <a href="javascript:void(0);"><?= $arSkuValue["NAME"] ?></a>
                                                                            </li>
                                                                            <?
                                                                        endforeach;
                                                                        ?>
                                                                    </ul>
                                                                </div>
                                                                <div class="bx_slide_left"
                                                                     onclick="leftScroll('<?= $arProp["CODE"] ?>', <?= $arItem["ID"] ?>, <?= $countValues ?>);"></div>
                                                                <div class="bx_slide_right"
                                                                     onclick="rightScroll('<?= $arProp["CODE"] ?>', <?= $arItem["ID"] ?>, <?= $countValues ?>);"></div>
                                                            </div>

                                                        </div>
                                                        <?php
                                                    endif;
                                                endforeach;
                                            endif;
                                            ?>
                                        </td>
                                    <td class="cart__right">
                                        <div class="cart__actions">
                                        <?php
                                        if ($bDelayColumn || $bDeleteColumn):
                                            ?>

                                                <?
                                                $res = CIBlockElement::GetByID($arItem['PRODUCT_ID']);
                                                if ($ar_res = $res->GetNext()) {
                                                    $arIBlockSection = GetIBlockSection($ar_res['IBLOCK_SECTION_ID']);
                                                }

                                                ?>
                                                <?
                                                if ($bDeleteColumn):
                                                    ?>
                                                    <a
                                                        data-id="<?= $arItem['PRODUCT_ID'] ?>"
                                                        data-name="<?= $arItem['NAME'] ?>"
                                                        data-price="<?= $arItem['PRICE'] ?>"
                                                        data-quantity="<?= $arItem['QUANTITY'] ?>"
                                                        data-category="<?= $arIBlockSection['NAME'] ?>"
                                                        class="cart__remove"
                                                        href="<?= str_replace("#ID#", $arItem["ID"], $arUrls["delete"]) ?>">
                                                        <svg width="34" height="35" viewBox="0 0 34 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M28.2096 9.14235V28.6225C28.2055 30.313 27.5379 31.9329 26.3529 33.1281C25.1679 34.3233 23.5619 34.9963 21.8863 35H11.2805C9.60481 34.9964 7.99872 34.3234 6.81362 33.1283C5.62851 31.9331 4.96087 30.313 4.95674 28.6225V9.14235H1.05023C0.913771 9.14637 0.777903 9.12272 0.650667 9.07282C0.523432 9.02291 0.407415 8.94775 0.309488 8.8518C0.21156 8.75585 0.133711 8.64105 0.0805511 8.5142C0.027391 8.38735 0 8.25102 0 8.1133C0 7.97558 0.027391 7.83926 0.0805511 7.71241C0.133711 7.58556 0.21156 7.47076 0.309488 7.37481C0.407415 7.27885 0.523432 7.2037 0.650667 7.15379C0.777903 7.10388 0.913771 7.08024 1.05023 7.08425H9.59246V5.00294C9.59544 3.67715 10.1188 2.40651 11.0479 1.46896C11.9771 0.5314 13.2365 0.00323842 14.5507 0H18.6161C19.9304 0.0030072 21.19 0.531067 22.1194 1.46865C23.0488 2.40623 23.5722 3.677 23.5752 5.00294V7.08337H32.1174C32.3828 7.09119 32.6347 7.20303 32.8197 7.39516C33.0046 7.58729 33.1081 7.84459 33.1081 8.11243C33.1081 8.38027 33.0046 8.63756 32.8197 8.82969C32.6347 9.02182 32.3828 9.13367 32.1174 9.14148L28.2096 9.14235ZM13.4213 17.0459V25.0379C13.429 25.3056 13.5399 25.5598 13.7303 25.7464C13.9208 25.933 14.1758 26.0374 14.4413 26.0374C14.7068 26.0374 14.9618 25.933 15.1523 25.7464C15.3427 25.5598 15.4536 25.3056 15.4613 25.0379V17.0459C15.4653 16.9082 15.4419 16.7712 15.3924 16.6428C15.3429 16.5145 15.2684 16.3974 15.1733 16.2986C15.0782 16.1998 14.9644 16.1213 14.8387 16.0677C14.713 16.014 14.5778 15.9864 14.4413 15.9864C14.3048 15.9864 14.1697 16.014 14.0439 16.0677C13.9182 16.1213 13.8044 16.1998 13.7093 16.2986C13.6142 16.3974 13.5397 16.5145 13.4902 16.6428C13.4407 16.7712 13.4173 16.9082 13.4213 17.0459ZM17.705 17.0459V25.0379C17.7127 25.3056 17.8236 25.5598 18.014 25.7464C18.2045 25.933 18.4595 26.0374 18.725 26.0374C18.9905 26.0374 19.2455 25.933 19.436 25.7464C19.6264 25.5598 19.7373 25.3056 19.7451 25.0379V17.0459C19.749 16.9082 19.7256 16.7712 19.6761 16.6428C19.6267 16.5145 19.5522 16.3974 19.457 16.2986C19.3619 16.1998 19.2481 16.1213 19.1224 16.0677C18.9967 16.014 18.8615 15.9864 18.725 15.9864C18.5885 15.9864 18.4534 16.014 18.3276 16.0677C18.2019 16.1213 18.0881 16.1998 17.993 16.2986C17.8979 16.3974 17.8234 16.5145 17.7739 16.6428C17.7244 16.7712 17.701 16.9082 17.705 17.0459ZM11.6321 7.08337H21.5347V5.00294C21.5317 4.22296 21.2232 3.47578 20.6765 2.92425C20.1298 2.37271 19.3892 2.06154 18.6161 2.05854H14.5507C13.7775 2.06154 13.0369 2.37271 12.4902 2.92425C11.9435 3.47578 11.6351 4.22296 11.6321 5.00294V7.08337ZM6.99767 9.14148V28.6225C7.00145 29.7673 7.45389 30.864 8.25626 31.6735C9.05863 32.483 10.1458 32.9394 11.2805 32.9432H21.8863C23.021 32.9394 24.1081 32.483 24.9105 31.6735C25.7129 30.864 26.1653 29.7673 26.1691 28.6225V9.14235H6.99767V9.14148Z" fill="#B2C6D4" />
                                                        </svg>
                                                    </a>
                                                <?
                                                endif;
                                                if ($bDelayColumn):
                                                    ?>
                                                    <a href="<?= str_replace("#ID#", $arItem["ID"], $arUrls["delay"]) ?>"><?= GetMessage("SALE_DELAY") ?></a>
                                                <?
                                                endif;
                                                ?>
                                        <?
                                        endif;
                                        ?>
                                        <?php
                                    elseif ($arHeader["id"] == "QUANTITY"): ?>

                                            <?php
                                            $ratio = isset($arItem["MEASURE_RATIO"]) ? $arItem["MEASURE_RATIO"] : 0;
                                            $max = isset($arItem["AVAILABLE_QUANTITY"]) ? "max=\"" . $arItem["AVAILABLE_QUANTITY"] . "\"" : "";
                                            $useFloatQuantity = ($arParams["QUANTITY_FLOAT"] == "Y") ? true : false;
                                            $useFloatQuantityJS = ($useFloatQuantity ? "true" : "false");
                                            ?>
                                            <div class="counter">
                                                <?php
                                                if (!isset($arItem["MEASURE_RATIO"])) {
                                                    $arItem["MEASURE_RATIO"] = 1;
                                                }

                                                if (floatval($arItem["MEASURE_RATIO"]) != 0): ?>

                                                <div>
                                                    <a style="display: block;" href="javascript:void(0);"
                                                       class="counter__decrement"
                                                       onclick="setQuantity(<?= $arItem["ID"] ?>, <?= $arItem["MEASURE_RATIO"] ?>, 'down', <?= $useFloatQuantityJS ?>);">
                                                        -
                                                    </a>
                                                </div>
                                                <input type="text"
                                                       class="counter__field"
                                                       id="QUANTITY_INPUT_<?= $arItem["ID"] ?>"
                                                       name="QUANTITY_INPUT_<?= $arItem["ID"] ?>"
                                                       step="<?= $ratio ?>"
                                                       min="1"
                                                       max="99"
                                                       value="<?= $arItem["QUANTITY"] ?>"
                                                       onchange="updateQuantity('QUANTITY_INPUT_<?= $arItem["ID"] ?>', '<?= $arItem["ID"] ?>', <?= $ratio ?>, <?= $useFloatQuantityJS ?>)"
                                                >
                                                <div>
                                                    <a style="display: block;" href="javascript:void(0);"
                                                        class="counter__increment"
                                                        onclick="setQuantity(<?= $arItem["ID"] ?>, <?= $arItem["MEASURE_RATIO"] ?>, 'up', <?= $useFloatQuantityJS ?>);">
                                                        +
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    endif;
                                    if (isset($arItem["MEASURE_TEXT"])) {
                                    } ?>
                                    <input type="hidden" id="QUANTITY_<?= $arItem['ID'] ?>" name="QUANTITY_<?= $arItem['ID'] ?>" value="<?= $arItem["QUANTITY"] ?>"/>

                                    <?php
                                    elseif ($arHeader["id"] == "PRICE"): ?>

                                        <!--<td class="price">
                                            <div class="current_price" id="current_price_<?= $arItem["ID"] ?>">
                                                <?= $arItem["PRICE_FORMATED"] ?>
                                            </div>
                                            <div class="old_price" id="old_price_<?= $arItem["ID"] ?>">
                                                <?php if (floatval($arItem["DISCOUNT_PRICE_PERCENT"]) > 0): ?>
                                                    <?= $arItem["FULL_PRICE_FORMATED"] ?>
                                                <?php endif; ?>
                                            </div>

                                        <?php  if ($bPriceType && strlen($arItem["NOTES"]) > 0): ?>
                                            <div class="type_price"><?= GetMessage("SALE_TYPE") ?></div>
                                            <div class="type_price_value"><?= $arItem["NOTES"] ?></div>
                                        <?php endif; ?>
                                        </td>-->
                                        <?php
                                    elseif ($arHeader["id"] == "DISCOUNT"): ?>
                                        <div class="custom">
                                            <span><?= $arHeader["name"]; ?>:</span>
                                            <div id="discount_value_<?= $arItem["ID"] ?>"><?= $arItem["DISCOUNT_PRICE_PERCENT_FORMATED"] ?></div>
                                        </div>
                                        <?php
                                    elseif ($arHeader["id"] == "WEIGHT"): ?>
                                        <div class="custom">
                                            <span><?= $arHeader["name"]; ?>:</span>
                                            <?= $arItem["WEIGHT_FORMATED"] ?>
                                        </div>
                                        <?php
                                    else: ?>
                                        <?php
                                        if ($arHeader["id"] == "SUM"): ?>
                                        <div class="cart__price">
                                            <div class="cart__current">
                                                <?php
                                                if ($arHeader["id"] == "SUM"): ?>
                                                    <div id="sum_<?= $arItem["ID"] ?>">
                                                    <?php
                                                endif;
                                                echo '€' . number_format($arItem['PRICE'] * $arItem['QUANTITY'], 2, '.', ',');
                                                if ($arHeader["id"] == "SUM"): ?>
                                                    </div>
                                                    <?php
                                                endif; ?>
                                            </div>
                                            <div class="cart__vat">
                                                <?php
                                                if (SITE_ID !== 's1'): ?>
                                                    <p>excl. VAT, excl. <a href="/en/shipping/">Shipping</a></p>
                                                    <?php
                                                endif; ?>
                                            </div>
                                        </div>
                                            <?php
                                        endif;?>
                                        <?php
                                    endif;
                                endforeach;?>

                                </td>
                            </tr>
                            <?php
                        }
                    } ?>
                </table>
            </div>
            <input type="hidden" id="column_headers" value="<?= CUtil::JSEscape(implode(',', $arHeaders)) ?>"/>
            <input type="hidden" id="offers_props" value="<?= CUtil::JSEscape(implode(',', $arParams["OFFERS_PROPS"])) ?>"/>
            <input type="hidden" id="action_var" value="<?= CUtil::JSEscape($arParams["ACTION_VARIABLE"]) ?>"/>
            <input type="hidden" id="quantity_float" value="<?= $arParams["QUANTITY_FLOAT"] ?>"/>
            <input type="hidden" id="count_discount_4_all_quantity"
                   value="<?= ($arParams["COUNT_DISCOUNT_4_ALL_QUANTITY"] == "Y") ? "Y" : "N" ?>"/>
            <input type="hidden" id="price_vat_show_value"
                   value="<?= ($arParams["PRICE_VAT_SHOW_VALUE"] == "Y") ? "Y" : "N" ?>"/>
            <input type="hidden" id="hide_coupon" value="<?= ($arParams["HIDE_COUPON"] == "Y") ? "Y" : "N" ?>"/>
            <input type="hidden" id="use_prepayment" value="<?= ($arParams["USE_PREPAYMENT"] == "Y") ? "Y" : "N" ?>"/>

            <div class="cart__footer">
                <div class="cart-coupon" id="coupons_block">
                    <div class="cart__coupon-text">
                        <span><?= GetMessage("STB_COUPON_PROMT") ?></span>
                    </div>
                    <div class="cart__coupon-inner">
                        <input class="cart__coupon-field" type="text" id="coupon" name="COUPON" value="" onchange="enterCoupon();">
                        <a class="cart__coupon-btn" href="javascript:void(0)" onclick="enterCoupon();"
                           title="<?= GetMessage('SALE_COUPON_APPLY_TITLE'); ?>">OK</a>
                    </div>

                    <?php
                    if (!empty($arResult['COUPON_LIST'])) {
                        foreach ($arResult['COUPON_LIST'] as $oneCoupon) {
                            if (in_array($oneCoupon['COUPON'], (new BasketHandling())->getListCoupon())) {
                                continue;
                            }
                            $couponClass = 'disabled';
                            switch ($oneCoupon['STATUS']) {
                                case DiscountCouponsManager::STATUS_NOT_FOUND:
                                case DiscountCouponsManager::STATUS_FREEZE:
                                    $couponClass = 'bad';
                                    break;
                                case DiscountCouponsManager::STATUS_APPLYED:
                                    $couponClass = 'good';
                                    break;
                            } ?>
                            <div class="cart__coupon-inner">
                                <input disabled readonly type="text" name="OLD_COUPON[]"
                                       value="<?= htmlspecialcharsbx($oneCoupon['COUPON']); ?>"
                                       class="<?php echo $couponClass; ?>">
                                <span class="<?php echo $couponClass; ?>"
                                      data-coupon="<?php echo htmlspecialcharsbx($oneCoupon['COUPON']); ?>"></span>
                            </div>
                            <?php
                        }
                        unset($couponClass, $oneCoupon);
                    }
                    ?>

                    <?php
                    if (SITE_ID === 's1') {
                        $privacyUrl = '/de/agb/';
                        $policyUrl = '/de/datenschutz/';
                    } else {
                        $privacyUrl = '/en/privacy/';
                        $policyUrl = '/en/policies/';
                    }
                    ?>
                    <div class="cart-policies policies checkbox__wrap">
                        <input type="checkbox" checked name="policies" value="" id="policies">
                        <label for="policies" class="checkbox">
                            <?= GetMessage("POLICIY_PRIVACY_NOTE", ['%PRIVACY_URL%' => $privacyUrl, '%POLICY_URL%' => $policyUrl]) ?>
                        </label>
                    </div>

                </div>
                <div class="cart__footer-inner">
                    <table class="bx_ordercart_order_sum">
                        <? if ($bWeightColumn && floatval($arResult['allWeight']) > 0): ?>
                            <tr>
                                <td class="custom_t1"><?= GetMessage("SALE_TOTAL_WEIGHT") ?></td>
                                <td class="custom_t2" id="allWeight_FORMATED"><?= $arResult["allWeight_FORMATED"] ?>
                                </td>
                            </tr>
                        <? endif; ?>
                        <? if ($arParams["PRICE_VAT_SHOW_VALUE"] == "Y"): ?>
                            <tr>
                                <td><? echo GetMessage('SALE_VAT_EXCLUDED') ?></td>
                                <td id="allSum_wVAT_FORMATED">
                                    <div class="cart__total">
                                        <?= $arResult["allSum_wVAT_FORMATED"] ?>
                                    </div>
                                </td>
                            </tr>
                            <? if (floatval($arResult["DISCOUNT_PRICE_ALL"]) > 0): ?>
                                <tr>
                                    <td class="custom_t1"></td>
                                    <td class="custom_t2" style="text-decoration:line-through; color:#828282;"
                                        id="PRICE_WITHOUT_DISCOUNT">
                                        <?= $arResult["PRICE_WITHOUT_DISCOUNT"] ?>
                                    </td>
                                </tr>
                            <? endif; ?>
                            <?
                            if (floatval($arResult['allVATSum']) > 0):
                                ?>
                                <tr>
                                    <td><? echo GetMessage('SALE_VAT') ?></td>
                                    <td id="allVATSum_FORMATED">
                                        <div class="cart__total">
                                            <?= $arResult["allVATSum_FORMATED"] ?>
                                        </div>
                                    </td>
                                </tr>
                            <?
                            endif;
                            ?>
                        <? endif; ?>
                        <tr>
                            <td>
                                <?php $sum = 0;
                                foreach ($arResult["GRID"]["ROWS"] as $price) {
                                    $sum += $price['PRICE'] * $price['QUANTITY'];
                                } ?>
                                <div id="allSum_FORMATED" class="cart__total">
                                    €<?= number_format($sum, 2) ?>
                                </div>
                                <? if (SITE_ID !== 's1'): ?>
                                    <p>excl. VAT, excl.<a href="/en/shipping/">Shipping</a></p>
                                <? endif; ?>
                            </td>

                            <td>
                                <a href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html"
                                   target="_blank"
                                   onclick="window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;">
                                    <img src="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png"
                                         class="sign-icon">
                                </a>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="cart-policies">
                    <?= GetMessage('DOCUMENTS_REVIEW')?>
                </div>

                <div class="cart-checkout-wrapp">
                    <? if ($arParams["USE_PREPAYMENT"] == "Y" && strlen($arResult["PREPAY_BUTTON"]) > 0): ?>
                        <?= $arResult["PREPAY_BUTTON"] ?>
                        <span><?= GetMessage("SALE_OR") ?></span>
                    <? endif; ?>
                    <button onclick="checkOut();" class="link --grey">
                         <span><?= GetMessage('ORDER') ?></span>
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="#121640" stroke="#121640" stroke-width="0.5" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="cart__payment">
                <img src="/images/ico/visa.png" alt="">
                <img src="/images/ico/mastercard.png" alt="">
                <img src="/images/ico/maestro.png" alt="">
                <img src="/images/ico/paypal.png" alt="">
                <img src="/images/ico/sofort.png" alt="">
            </div>
        </div>
    </section>
    <?php
} else { ?>
    <div id="basket_items_list">
        <table>
            <tbody>
            <tr>
                <td colspan="<?= $numCells ?>" style="text-align:center">
                    <div class=""><?= GetMessage("SALE_NO_ITEMS") ?></div>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    <?php
} ?>
