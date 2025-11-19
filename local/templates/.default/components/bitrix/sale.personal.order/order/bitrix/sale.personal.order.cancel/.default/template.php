<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$APPLICATION->SetTitle(GetMessage('SALE_CANCEL_ORDER_BTN'));
?>
<div class="bx_my_order_cancel">
	<? if (strlen($arResult["ERROR_MESSAGE"]) <= 0): ?>
		<form method="post" action="<?= POST_FORM_ACTION_URI ?>">
			<input type="hidden" name="CANCEL" value="Y">
			<?= bitrix_sessid_post() ?>
			<input type="hidden" name="ID" value="<?= $arResult["ID"] ?>">
			<?= GetMessage('SALE_CANCEL_ORDER_BTN', ['%ORDER_NUMBER%' => $arResult["ACCOUNT_NUMBER"]]) ?>
			<br>
			<br>
			<input class="btn btn-main" type="submit" name="action" value="<?= GetMessage("SALE_CANCEL_ORDER_BTN") ?>">
		</form>
	<? else: ?>
		<?php ShowError($arResult["ERROR_MESSAGE"]) ?>
	<? endif; ?>
</div>
