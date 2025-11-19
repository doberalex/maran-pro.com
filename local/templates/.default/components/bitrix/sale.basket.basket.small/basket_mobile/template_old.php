<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

global $tax, $markup25, $cart_sum, $cart_sum_default, $mapNameFields;

$quant = '0';
$price = '0';
foreach ($arResult["ITEMS"] as $v)
{
	if ($v["DELAY"] == "N" && $v["CAN_BUY"] == "Y")
	{
		$quant = $quant + $v["QUANTITY"];
		$pr = $v["QUANTITY"] * $v["PRICE"];
		$price = $price + $pr;
	}
}
if ($quant == 0)
{
	?>
	<a href="<?= GetMessage('TSBS_CART_URL') ?>" class="header-cart">
		<i class="nav-mobile-link-icon-1"></i><?= GetMessage('TSBS_CART_URL') ?>
		<span><?= number_format($price, 2) ?> €</span>
	</a>
<?php } else {
	?>
	<a href="<?= GetMessage('TSBS_CART_URL') ?>" class="header-cart">
		<i class="nav-mobile-link-icon-1"></i><?= GetMessage('TSBS_CART_URL') ?>
		<span><?php $APPLICATION->ShowProperty("sum_cart"); ?> €</span>
	</a>
<?php }
