<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
global $cancel_url, $mapNameFields;
?>
<div class="bx_order_list">
    <table class="bx_order_list_table">
        <tr>
            <td colspan="2"><?= GetMessage('DELIVERY_ADDRESS') ?></td>
        </tr>
        <?php foreach ($mapNameFields as $k => $prop2) {
            foreach ($arResult["ORDER_PROPS"] as $prop) {
                if ($prop["VALUE"] && trim($prop["NAME"]) == $k) {
                    ?>
                    <tr>
                        <td><?= SITE_ID === 's1' ? $prop["NAME"] : $prop2 ?>:</td>
                        <td><?= $prop["VALUE"] ?></td>
                    </tr>
                    <?php
                    break;
                }
            }
        } ?>
        <?php if ($arResult['ALLOW_DELIVERY'] == 'Y') {
            if (!empty($arResult['SHIPPING_DETAILS'])) {
                $uf_strr = '';
                switch ($arResult['SHIPPING_DETAILS']['UF_STR']) {
                    case 0 :
                        $uf_strr = '';
                        break;
                    case 1 :
                        $uf_strr = GetMessage('SPOD_ORDER_SHIPPING_DAYS');
                        break;
                    case 2 :
                        $uf_strr = GetMessage('SPOD_ORDER_SHIPPING_WEEKS');
                        break;
                    case 3 :
                        $uf_strr = GetMessage('SPOD_ORDER_SHIPPING_MONTHS');
                        break;
                }?>
                <tr>
                    <td colspan="2"><?= GetMessage('SPOD_ORDER_SHIPPING_DETAILS') ?></td>
                </tr>
                <?php if (!empty($arResult['SHIPPING_DETAILS']['SHIPPING'])) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_SHIPPING')?>
                        </td>
                        <td>
                            <?= $arResult['SHIPPING_DETAILS']['SHIPPING']?>
                        </td>
                    </tr>
                <?php }?>
                <?php if ($arResult['SHIPPING_DETAILS']['WEIGHT'] > 0) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_WEIGHT')?>
                        </td>
                        <td>
                            <?= $arResult['SHIPPING_DETAILS']['WEIGHT'] . ' kg'?>
                        </td>
                    </tr>
                <?php }?>
                <?php if ($arResult['SHIPPING_DETAILS']['UF_NUMBER'] > 0) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_ESTIMATED_DELIVERY_TIME')?>
                        </td>
                        <td>
                            <?= $arResult['SHIPPING_DETAILS']['UF_NUMBER'] . ' ' . $uf_strr?>
                        </td>
                    </tr>
                <?php }
            }
            if (!empty($arResult['SHIPPING_INFORMATION'])) {
            ?>
                <tr>
                    <td colspan="2"><?= GetMessage('SPOD_ORDER_SHIPPING_INFORMATION') ?></td>
                </tr>
                <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_SHIPPING_REFERENCE'])) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_REFERENCE')?>
                        </td>
                        <td>
                            <?= $arResult['SHIPPING_INFORMATION']['UF_SHIPPING_REFERENCE']?>
                        </td>
                    </tr>
                <?php }?>
                <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_INVOICE_NUM'])) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_DELIVERY_NOTE_NO')?>
                        </td>
                        <td>
                            <?= $arResult['SHIPPING_INFORMATION']['UF_INVOICE_NUM']?>
                        </td>
                    </tr>
                <?php }?>
                <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_DOCUMENT_DATE'])) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_DATE')?>
                        </td>
                        <td>
                            <?= $arResult['SHIPPING_INFORMATION']['UF_DOCUMENT_DATE']?>
                        </td>
                    </tr>
                <?php }?>
                <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_SHIPPING_DOC'])) {?>
                    <tr>
                        <td>
                            <?= GetMessage('SPOD_ORDER_SHIPPING_DOCUMENT')?>
                        </td>
                        <td>
                           <a href=" <?= CFile::GetPath($arResult['SHIPPING_INFORMATION']['UF_SHIPPING_DOC'])?>">
                               <?= GetMessage('SPOD_ORDER_SHIPPING_DOWNLOAD')?>
                           </a>
                        </td>
                    </tr>
                <?php }?>
        <?php }
        }?>

    </table>
</div>
