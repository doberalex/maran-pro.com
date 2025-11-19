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
?>
<div class="header__top-menu">
	<?php foreach ($NewArResult as $arItem) {?>
        <div class="header__top-menu__item">
        <?php if ($arItem['IS_PARENT']) {?>
            <div class="header__top-menu__title --dropdown"><?=$arItem["TEXT"]?></div>
            <div class="header__top-menu__dropdown">
                <?php foreach ($arItem['CHILD_MENU'] as $childMenu) {?>
                    <a class="header__top-menu__link" href="<?=$childMenu["LINK"]?>"><?=$childMenu["TEXT"]?></a>
                <?php }?>
            </div>
        <?php } else {?>
            <a class="header__top-menu__title" href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
        <?php }?>
        </div>
	<?php }?>
</div>
<?php }?>
