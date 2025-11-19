<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?php if (!empty($arResult)): ?>
    <?php foreach($arResult as $arItem):?>
        <a class="footer__link" href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
    <?php endforeach?>
<?php endif?>