<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php if (!empty($arResult)) {
    $NewArResult = [];

    $flag = false;
    $key = '';
    foreach ($arResult as $k => $arItem) {
        if ($arItem['DEPTH_LEVEL'] == 1 && $arItem['IS_PARENT']) {
            $flag = true;
            $key = $k;
        }
        if ($arItem['DEPTH_LEVEL'] == 1 && !$arItem['IS_PARENT']) {
            $flag = false;
        }
        if($arItem['DEPTH_LEVEL'] == 1) {
            $NewArResult[$k] = $arItem;
        }

        if ($flag && $arItem['DEPTH_LEVEL'] == 2) {
            $NewArResult[$key]['CHILD_MENU'][] = $arItem;
        }
    }
    $i = 0;
    ?>
    <?php foreach ($NewArResult as $arItem) {
        if ($i == 15) break;
        ?>

        <?php if ($arItem['IS_PARENT']) {?>
            <div class="mobile-menu__item">
                <div class="mobile-menu__title"><?=$arItem["TEXT"]?></div>
                <div class="mobile-menu__list">
                    <div class="mobile-menu__list-inner">
                        <div class="mobile-menu__back">
                            <svg width="11" height="18" viewBox="0 0 11 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.42261 17.14L10.1751 16.3548L2.57038 9.07L10.1751 1.78519L9.42261 1L1 9.07L9.42261 17.14Z" fill="#E01A49" stroke="#E01A49" />
                            </svg>
                            <span><?=$arItem["TEXT"]?></span>
                        </div>
                        <?php foreach ($arItem['CHILD_MENU'] as $childMenu) {?>
                            <a class="mobile-menu__link" href="<?=$childMenu["LINK"]?>"><?=$childMenu["TEXT"]?></a>
                        <?php }?>
                    </div>
                </div>
            </div>
        <?php } else {?>
            <a class="mobile-menu__link" href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
        <?php }?>

    <?php
    $i ++;
    }?>
<?php }?>
<div class="mobile-menu__item">
    <div class="mobile-menu__title">Laundry</div>
    <div class="mobile-menu__list">
        <div class="mobile-menu__list-inner">
            <div class="mobile-menu__back">
                <svg width="11" height="18" viewBox="0 0 11 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.42261 17.14L10.1751 16.3548L2.57038 9.07L10.1751 1.78519L9.42261 1L1 9.07L9.42261 17.14Z" fill="#E01A49" stroke="#E01A49" />
                </svg>
                <span>Laundry</span>
            </div>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/front-load-washers/"> Front Load Washers </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/side-load-washers/"> Side Load Washers </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/side-load-barrier-washers/"> Side Load Barrier Washers </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/wash-dry/"> Wash & Dry </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/tumble-dryers/"> Tumble dryers </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/drying-cabinets/"> Drying Cabinets </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/ironers/"> Ironers </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/ironing-lane/"> Ironing Lane </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/hydro-extractors/"> Hydro extractors </a>
            <a class="mobile-menu__link" href="/en/electrolux/laundry/finishing-equipment/"> Finishing Equipment </a>
        </div>
    </div>
</div>
