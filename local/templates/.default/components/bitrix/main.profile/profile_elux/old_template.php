<?
/**
 * @param array $arParams
 * @global CMain $APPLICATION
 * @var array $arResult
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arUser = $arResult["arUser"];
?>
<div class="bx-auth-profile">
	<?php ShowError($arResult["strProfileError"]); ?>
	<?php
	if ($arResult['DATA_SAVED'] == 'Y')
		ShowNote(GetMessage('PROFILE_DATA_SAVED'));
	?>
	<script type="text/javascript">
		var opened_sections = [<?php
			$arResult["opened"] = $_COOKIE[$arResult["COOKIE_PREFIX"] . "_user_profile_open"];
			$arResult["opened"] = preg_replace("/[^a-z0-9_,]/i", "", $arResult["opened"]);
			if (strlen($arResult["opened"]) > 0)
			{
				echo "'" . implode("', '", explode(",", $arResult["opened"])) . "'";
			}
			else
			{
				$arResult["opened"] = "reg";
				echo "'reg'";
			}
			?>];
		var cookie_prefix = '<?=$arResult["COOKIE_PREFIX"]?>';
	</script>
	<form method="post" name="form1" action="<?= $arResult["FORM_TARGET"] ?>" enctype="multipart/form-data">
		<?= $arResult["BX_SESSION_CHECK"] ?>
		<input type="hidden" name="lang" value="<?= LANG ?>"/>
		<input type="hidden" name="ID" value=<?= $arResult["ID"] ?>/>

		<div class="items_row_form">
			<b><?= GetMessage('USER_STREET') ?></b>
		</div>

		<div class="items_row_form">
			<div class="item_form">
				<label><?= GetMessage('APPEAL') ?></label>
				<select name="REGISTER[PERSONAL_GENDER]">
					<option value=""<?= $arUser["PERSONAL_GENDER"] === '' ? ' selected' : '' ?>><?= GetMessage("FIELD_SELECT") ?></option>
					<option value="M"<?= $arUser["PERSONAL_GENDER"] === 'M' ? ' selected' : '' ?>><?= GetMessage("APPEAL_MR") ?></option>
					<option value="F"<?= $arUser["PERSONAL_GENDER"] === 'F' ? ' selected' : '' ?>><?= GetMessage("APPEAL_MRS") ?></option>
				</select>
			</div>
			<div class="item_form">
				<label><?= GetMessage('NAME') ?><span class="starrequired">*</span></label>
				<input type="text" name="NAME" maxlength="50" value="<?= $arUser["NAME"] ?>"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('LAST_NAME') ?><span class="starrequired">*</span></label>
				<input type="text" name="LAST_NAME" maxlength="50" value="<?= $arUser["LAST_NAME"] ?>"/>
			</div>
		</div>

		<div class="items_row_form">
			<div class="item_form">
				<label><?= GetMessage('USER_COMPANY') ?><span class="starrequired">*</span></label>
				<input type="text" name="WORK_COMPANY" maxlength="255"
					   value="<?= $arUser["WORK_COMPANY"] ?>"/>
			</div>

			<div class="item_form">
				<label><?= GetMessage('VAT') ?><span class="starrequired">*</span></label>
				<input type="text" name="WORK_NOTES" value="<?= $arUser["WORK_NOTES"] ?>"/>
			</div>
			<div class="item_form" style="display:none">
				<input type="text" name="LOGIN" maxlength="50" value="<?php echo $arUser["LOGIN"] ?>"/>
			</div>
		</div>

		<div class="items_row_form">
			<div class="item_form">
				<label><?= GetMessage('STREET_HOUSE_NUMBER') ?><span class="starrequired">*</span></label>
				<input type="text" name="PERSONAL_STREET" value="<?= $arUser["PERSONAL_STREET"] ?>"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('ADDITIONAL_ADDRESS') ?></label>
				<input type="text" name="PERSONAL_NOTES" value="<?= $arUser["PERSONAL_NOTES"] ?>"/>
			</div>
		</div>

		<div class="items_row_form">
			<div class="item_form">
				<label><?= GetMessage('ZIP_CODE') ?><span class="starrequired">*</span></label>
				<input type="text" name="PERSONAL_ZIP" maxlength="255"
					   value="<?= $arUser["PERSONAL_ZIP"] ?>"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('CITY') ?><span class="starrequired">*</span></label>
				<input type="text" name="PERSONAL_CITY" maxlength="255"
					   value="<?= $arUser["PERSONAL_CITY"] ?>"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('USER_COUNTRY') ?><span class="starrequired">*</span></label>
				<select name="PERSONAL_COUNTRY">
					<option value=""><?= GetMessage('FIELD_SELECT') ?></option>
					<?php foreach ($arResult['countries'] as $key => $value) { ?>
						<option value="<?= $key ?>"<?= $arUser["PERSONAL_COUNTRY"] == $key ? ' selected' : '' ?>><?= $value ?></option>
					<?php } ?>
				</select>
			</div>
		</div>

		<div class="items_row_form">
			<b><?= GetMessage('CONTACT') ?></b>
		</div>

		<div class="items_row_form">
			<div class="item_form">
				<label>E-mail<span class="starrequired">*</span></label>
				<input type="text" name="EMAIL" maxlength="50" value="<?php echo $arUser["EMAIL"] ?>"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('PHONE') ?><span class="starrequired">*</span></label>
				<input type="text" name="PERSONAL_PHONE" maxlength="255"
					   value="<?= $arUser["PERSONAL_PHONE"] ?>"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('CELLPHONE') ?></label>
				<input type="text" name="PERSONAL_MOBILE" maxlength="255"
					   value="<?= $arUser["PERSONAL_MOBILE"] ?>"/>
			</div>
		</div>

		<div class="items_row_form">
			<b><?= GetMessage('PASSWORD') ?></b>
		</div>

		<div class="items_row_form">
			<div class="item_form">
				<label><?= GetMessage('NEW_PASSWORD') ?></label>
				<input type="password" name="NEW_PASSWORD" maxlength="50" value="" autocomplete="off"
					   class="bx-auth-input"/>
			</div>
			<div class="item_form">
				<label><?= GetMessage('NEW_PASSWORD_CONFIRM') ?></label>
				<input type="password" name="NEW_PASSWORD_CONFIRM" maxlength="50" value="" autocomplete="off"/>
			</div>
		</div>

        <div class="items_row_form">
            <p><?= GetMessage('USER_PASSWORD_INFO') ?></p>
        </div>

		<div class="items_row_form">
			<input class="btn enter-submit btn-main" type="submit" name="save" value="<?= GetMessage('BTN_SAVE') ?>">
			<input class="btn enter-submit btn-main" type="reset" value="<?= GetMessage('BTN_RESET') ?>">
		</div>

	</form>
</div>
