<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
global $tax, $cart_sum, $cart_sum_default, $markup25, $mapNameFields;
?>
<!--<div class="order-step-title">--><?php //= GetMessage('STOF_DELIVERY_ADDRESS') ?><!--</div>-->
<div class="order-step-title"><?= GetMessage('STOF_SHIPPING_ADDRESS') ?></div>
<table class="order-step-info-table">
    <? foreach ($mapNameFields as $k => $prop2) {
        foreach ($arResult["ORDER_PROPS_PRINT"] as $prop) {
            if ($prop['VALUE_FORMATED'] && trim($prop["NAME"]) == $k) {
                ?>
                <tr>
					<td><?= SITE_ID === 's1' ? trim($prop["NAME"]) : $mapNameFields[trim($prop["NAME"])] ?>:</td>
                    <td><?= $prop["VALUE_FORMATED"] ?></td>
                </tr>
                <?
                break;
            }
        }
    } ?>
    <tr>
        <td><b><?= GetMessage('STOF_INVOICE_AMOUNT') ?>:</b></td>
        <td><span class="sum">€<?= number_format($cart_sum + $tax + $markup25, 2) ?></span></td>
    </tr>
</table>
<div class="policies">
    <input checked type="checkbox" name="policies" value="">
    <label for="policies"><?= GetMessage('STOF_AGREE', ['%PRIVACY_URL%' => PRIVACY_URL, '%POLICY_URL%' => POLICY_URL]) ?></label>
</div>
<button onclick="document.order_form.CurrentStep.value='2'; document.order_form.BACK.value='Y'; document.order_form.submit();"
        class="btn btn-main"><?= GetMessage('SALE_BACK_BUTTON') ?>
</button>
<button type="submit" name="contButton" class="step3 btn btn-main btn-order" type="submit"><?= GetMessage('SALE_CONTINUE') ?></button>
