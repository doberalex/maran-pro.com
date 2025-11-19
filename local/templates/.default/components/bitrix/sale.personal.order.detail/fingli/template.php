<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
global $cancel_url, $mapNameFields;
?>
<div class="order__dropdown">
    <div class="order__dropdown-title">
        <svg width="10" height="9" viewBox="0 0 10 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 4.31393L9.51351 3.89528L5 8.12629L0.486486 3.89528L-7.85978e-08 4.31393L5 9L10 4.31393ZM5 5.10472L-3.74696e-07 0.418653L0.486486 -2.12881e-08L5 4.23101L9.51351 -4.163e-07L10 0.418652L5 5.10472Z" fill="#E01A49" />
        </svg>
        <span><?= GetMessage('DELIVERY_ADDRESS') ?></span>
    </div>
    <div class="order__dropdown-hidden">
        <?php foreach ($mapNameFields as $k => $prop2) {
            foreach ($arResult["ORDER_PROPS"] as $prop) {
                if ($prop["VALUE"] && trim($prop["NAME"]) == $k) {
                    ?>
                    <div class="order__dropdown-inner">
                        <span><?= SITE_ID === 's1' ? $prop["NAME"] : $prop2 ?>:</span>
                        <span><?= $prop["VALUE"] ?></span>
                    </div>
                    <?php
                    break;
                }
            }
        } ?>
    </div>
</div>
    <?php
    if ($arResult['ALLOW_DELIVERY'] == 'Y') {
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
            } ?>
            <div class="order__dropdown">
                <div class="order__dropdown-title">
                    <svg width="10" height="9" viewBox="0 0 10 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 4.31393L9.51351 3.89528L5 8.12629L0.486486 3.89528L-7.85978e-08 4.31393L5 9L10 4.31393ZM5 5.10472L-3.74696e-07 0.418653L0.486486 -2.12881e-08L5 4.23101L9.51351 -4.163e-07L10 0.418652L5 5.10472Z" fill="#E01A49" />
                    </svg>
                    <span><?= GetMessage('SPOD_ORDER_SHIPPING_DETAILS') ?></span>
                </div>
                <div class="order__dropdown-hidden">
                    <?php if (!empty($arResult['SHIPPING_DETAILS']['SHIPPING'])) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_SHIPPING')?>
                            </span>
                            <span>
                                <?= $arResult['SHIPPING_DETAILS']['SHIPPING']?>
                            </span>
                        </div>
                    <?php }?>
                    <?php if ($arResult['SHIPPING_DETAILS']['WEIGHT'] > 0) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_WEIGHT')?>
                            </span>
                            <span>
                                <?= $arResult['SHIPPING_DETAILS']['WEIGHT'] . ' kg'?>
                            </span>
                        </div>
                    <?php }?>
                    <?php if ($arResult['SHIPPING_DETAILS']['UF_NUMBER'] > 0) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_ESTIMATED_DELIVERY_TIME')?>
                            </span>
                            <span>
                                <?= $arResult['SHIPPING_DETAILS']['UF_NUMBER'] . ' ' . $uf_strr?>
                            </span>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php
        } 

        if (!empty($arResult['SHIPPING_INFORMATION'])) { ?>
            <div class="order__dropdown">
                <div class="order__dropdown-title">
                    <svg width="10" height="9" viewBox="0 0 10 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 4.31393L9.51351 3.89528L5 8.12629L0.486486 3.89528L-7.85978e-08 4.31393L5 9L10 4.31393ZM5 5.10472L-3.74696e-07 0.418653L0.486486 -2.12881e-08L5 4.23101L9.51351 -4.163e-07L10 0.418652L5 5.10472Z" fill="#E01A49" />
                    </svg>
                    <span><?= GetMessage('SPOD_ORDER_SHIPPING_INFORMATION') ?></span>
                </div>
                <div class="order__dropdown-hidden">
                    <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_SHIPPING_REFERENCE'])) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_REFERENCE')?>
                            </span>
                            <span>
                                <?= $arResult['SHIPPING_INFORMATION']['UF_SHIPPING_REFERENCE']?>
                            </span>
                        </div>
                    <?php }?>
                    <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_INVOICE_NUM'])) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_DELIVERY_NOTE_NO')?>
                            </span>
                            <span>
                                <?= $arResult['SHIPPING_INFORMATION']['UF_INVOICE_NUM']?>
                            </span>
                        </div>
                    <?php }?>
                    <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_DOCUMENT_DATE'])) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_DATE')?>
                            </span>
                            <span>
                                <?= $arResult['SHIPPING_INFORMATION']['UF_DOCUMENT_DATE']?>
                            </span>
                        </div>
                    <?php }?>
                    <?php if (!empty($arResult['SHIPPING_INFORMATION']['UF_SHIPPING_DOC'])) {?>
                        <div  class="order__dropdown-inner">
                            <span>
                                <?= GetMessage('SPOD_ORDER_SHIPPING_DOCUMENT')?>
                            </span>
                            <span>
                               <a href=" <?= CFile::GetPath($arResult['SHIPPING_INFORMATION']['UF_SHIPPING_DOC'])?>">
                                   <?= GetMessage('SPOD_ORDER_SHIPPING_DOWNLOAD')?>
                               </a>
                            </span>
                        </div>
                    <?php }?>
                </div>
            </div>
            <?php
        }
    } ?>
