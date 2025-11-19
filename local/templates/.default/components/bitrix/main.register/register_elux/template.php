<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * Bitrix vars
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

if ($_GET["shop"] === "yes" && $USER->IsAuthorized())
{
	$itemsBasket = (new BasketHandling())->getItems();
	if($itemsBasket)
	{
		LocalRedirect(SITE_ID === 's1' ? "/de/bestellungen/" : '/en/order/');
	}
	else
	{
		LocalRedirect(SITE_ID === 's1' ? "/de/" : '/en/');
	}
}

$values = $arResult['VALUES'];
?>
<div class="row">
	<div class="col-md-8">
		<div class="bx-auth-reg" style="overflow:hidden;">
			<?php if ($USER->IsAuthorized()): ?>
				<script>ga('send', 'event', 'register', 'click');</script>
				<p><?= GetMessage("MAIN_REGISTER_AUTH") ?></p><br>
			<?php else: ?>
			<?php if (count($arResult["ERRORS"]) > 0) :
				foreach ($arResult["ERRORS"] as $key => $error)
					if (intval($key) == 0 && $key !== 0)
						$arResult["ERRORS"][$key] = str_replace("#FIELD_NAME#", "&quot;" . GetMessage("REGISTER_FIELD_" . $key) . "&quot;", $error);

				ShowError(implode("<br />", $arResult["ERRORS"]));

			elseif ($arResult["USE_EMAIL_CONFIRMATION"] === "Y"):
			?>
				<p><?= GetMessage("REGISTER_EMAIL_WILL_BE_SENT") ?></p>
			<?php endif ?>
				<form method="post" action="<?= POST_FORM_ACTION_URI ?>" name="regform" enctype="multipart/form-data">
					<?php if ($arResult["BACKURL"] <> '') : ?>
						<input type="hidden" name="backurl" value="<?= $arResult["BACKURL"] ?>"/>
					<?php endif; ?>
					<div class="panel" id="accordion" role="tablist" aria-multiselectable="true">
						<div class="panel__item">
							<div class="panel__head" role="tab">
								<a class="panel__title panel__title--no-arrow" role="button" data-toggle="collapse" data-parent="#accordion" href="#col-1"><?= GetMessage("CUSTOMER_TYPE") ?></a>
							</div>
							<div id="col-1" class="panel-collapse collapse <?= (empty($arResult["ERRORS"])) ? 'in' : '' ?>" role="tabpanel">
								<div class="panel__body">
									<div class="items_row_form">
										<p class="b2b"><?= GetMessage("TEXT_1") ?><span class="starrequired">*</span></p>
									</div>
									<div class="radio-flex">
										<label for="work_profile0">
											<input type="radio"
												   id="work_profile0"
												   name="REGISTER[PERSONAL_PROFESSION]"
												   value=""
												   required
												   tabindex="0"
												<?= ($values['PERSONAL_PROFESSION'] == '') ? ' checked' : '' ?>
											>
											<?= GetMessage("RADIO_SELECT") ?>
										</label>
										<label for="work_profile1">
											<input type="radio"
												   id="work_profile1"
												   name="REGISTER[PERSONAL_PROFESSION]"
												   value="COMMERCIAL_PURCHASE"
												   required
												   tabindex="0"
												<?= ($values['PERSONAL_PROFESSION'] == 'COMMERCIAL_PURCHASE') ? ' checked' : '' ?>
											>
											<?= GetMessage("TYPE_COMMERCIAL_PURCHASE") ?>
										</label>
										<label for="work_profile2">
											<input type="radio"
												   id="work_profile2"
												   name="REGISTER[PERSONAL_PROFESSION]"
												   value="RESELLER"
												   required
												   tabindex="0"
												<?= ($values['PERSONAL_PROFESSION'] == 'RESELLER') ? ' checked' : '' ?>
											>
											<?= GetMessage("TYPE_RESELLER") ?>
										</label>
									</div>
									<div class="items_row_form">
										<p class="reseller" style="display: none;"><?= GetMessage("COMPLETE_REGISTRATION_NOTE") ?></p>
									</div>
									<div class="items_row_form">
										<button type="button" class="enter-submit btn-main js-continue"><?= GetMessage("CONTINUE") ?></button>
									</div>
								</div>
							</div>
						</div>
						<div class="panel__item">
							<div class="panel__head" role="tab">
								<a class="panel__title panel__title--no-arrow" role="button" data-toggle="collapse" data-parent="#accordion"
								   href="#col-2"><?= GetMessage("BILLING_ADDRESS") ?></a>
							</div>
							<div id="col-2" class="panel-collapse collapse" role="tabpanel">
								<div class="panel__body">
									<div class="items_row_form">
										<div class="item_form">
											<label><?= GetMessage("COUNTRY") ?><span class="starrequired">*</span></label>
											<select name="REGISTER[PERSONAL_COUNTRY]">
												<option value="" selected><?= GetMessage("FIELD_SELECT") ?></option>
												<?php
												foreach ($arResult['countries'] as $key => $value)
												{
													?>
													<option value="<?= $key ?>"
														<?= ($values['PERSONAL_COUNTRY'] == $key) ? 'selected' : '' ?>
													><?= $value ?></option>
													<?php
												}
												?></select>
										</div>
										<div class="item_form">
											<label><?= GetMessage("COMPANY") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[WORK_COMPANY]"
												   value="<?= $values['WORK_COMPANY'] ?>"
												   class="<?= ($arResult["ERRORS"]['WORK_COMPANY']) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<div class="item_form">
											<label><?= GetMessage("VAT_REG_NO") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[WORK_NOTES]"
												   value="<?= $values['WORK_NOTES'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['WORK_NOTES'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
									</div>
									<div class="items_row_form">
										<div class="item_form">
											<label><?= GetMessage("STREET_HOUSE_NUMBER") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[PERSONAL_STREET]"
												   value="<?= $values['PERSONAL_STREET'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['PERSONAL_STREET'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<div class="item_form">
											<label><?= GetMessage("ADDITIONAL_ADDRESS") ?></label>
											<input type="text" name="REGISTER[PERSONAL_NOTES]"
												   value="<?= $values['PERSONAL_NOTES'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['PERSONAL_NOTES'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<div class="item_form">
											<label><?= GetMessage("CITY") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[PERSONAL_CITY]"
												   value="<?= $values['PERSONAL_CITY'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['PERSONAL_CITY'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
									</div>
									<div class="items_row_form">
										<label><?= GetMessage("ZIP_CODE") ?><span class="starrequired">*</span><br><?= GetMessage('REGISTER_FIELD_ZIP_REQ') ?></label>
										<div class="item_form">
											<input type="text" name="REGISTER[PERSONAL_ZIP]"
												   value="<?= $values['PERSONAL_ZIP'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['PERSONAL_ZIP'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<b class="input-attention"><?= GetMessage("PAYPAL_ZIP_REQURED") ?></b>
									</div>
									<div class="items_row_form">
										<button type="button" class="enter-submit btn-main js-continue"><?= GetMessage("CONTINUE") ?>
										</button>
									</div>
								</div>
							</div>
						</div>
						<div class="panel__item">
							<div class="panel__head" role="tab">
								<a class="panel__title panel__title--no-arrow" role="button" data-toggle="collapse" data-parent="#accordion"
								   href="#col-3"><?= GetMessage("CONTACT") ?></a>
							</div>
							<div id="col-3" class="panel-collapse collapse" role="tabpanel">
								<div class="panel__body">
									<div class="items_row_form">
										<div class="item_form">
											<label>
												<?= GetMessage("APPEAL") ?>
												<span class="starrequired">*</span>
											</label>
											<select name="REGISTER[PERSONAL_GENDER]">
												<option value=""><?= GetMessage("FIELD_SELECT") ?></option>
												<option value="M"><?= GetMessage("APPEAL_MR") ?></option>
												<option value="F"><?= GetMessage("APPEAL_MRS") ?></option>
											</select>
										</div>
										<div class="item_form">
											<label><?= GetMessage("FIRST_NAME") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[NAME]"
												   value="<?= $values['NAME'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['NAME'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<div class="item_form">
											<label><?= GetMessage("LAST_NAME") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[LAST_NAME]"
												   value="<?= $values['LAST_NAME'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['LAST_NAME'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
									</div>
									<div class="items_row_form">
										<div class="item_form">
											<input type="hidden" name="REGISTER[LOGIN]" value="<?= $values['EMAIL'] ?>">
											<label><?= GetMessage("E_MAIL") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[EMAIL]"
												   value="<?= $values['EMAIL'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['EMAIL'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<div class="item_form">
											<label><?= GetMessage("PHONE") ?><span class="starrequired">*</span></label>
											<input type="text" name="REGISTER[PERSONAL_PHONE]"
												   value="<?= $values['PERSONAL_PHONE'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['PERSONAL_PHONE'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
										<div class="item_form">
											<label><?= GetMessage("CELLPHONE") ?></label>
											<input type="text" name="REGISTER[PERSONAL_MOBILE]"
												   value="<?= $values['PERSONAL_MOBILE'] ?>"
												   class="<?= (isset($arResult["ERRORS"]['PERSONAL_MOBILE'])) ? CLASS_ERROR_FIELD : '' ?>">
										</div>
									</div>
									<div class="items_row_form">
										<button type="button" class="enter-submit btn-main js-continue"><?= GetMessage("CONTINUE") ?></button>
									</div>
								</div>
							</div>
						</div>
						<div class="panel__item">
							<div class="panel__head" role="tab">
								<a class="panel__title panel__title--no-arrow" role="button" data-toggle="collapse" data-parent="#accordion"
								   href="#col-4"><?= GetMessage("PASSWORD") ?></a>
							</div>
							<div id="col-4" class="panel-collapse collapse" role="tabpanel">
								<div class="panel__body">
									<div class="items_row_form">
										<div class="item_form">
											<label><?= GetMessage("PASSWORD") ?><span class="starrequired">*</span></label>
											<input size="30" type="password" name="REGISTER[PASSWORD]"
												   class="<?= ($arResult["ERRORS"]['PASSWORD']) ? CLASS_ERROR_FIELD : '' ?>"
												   autocomplete="off"/>
										</div>
										<div class="item_form">
											<label><?= GetMessage("CONFIRM_PASSWORD") ?><span class="starrequired">*</span></label>
											<input size="30" type="password" name="REGISTER[CONFIRM_PASSWORD]"
												   class="<?= ($arResult["ERRORS"]['CONFIRM_PASSWORD']) ? CLASS_ERROR_FIELD : '' ?>"
												   autocomplete="off"/>
										</div>
									</div>
									<div class="items_row_form">
										<div class="item_form">
											<input type="hidden" name="captcha_sid" value="<?= $arResult["CAPTCHA_CODE"] ?>"/>
											<img src="/bitrix/tools/captcha.php?captcha_sid=<?= $arResult["CAPTCHA_CODE"] ?>"
												 width="200" height="40" alt="CAPTCHA"/>
											<input type="text" name="captcha_word" maxlength="50" value=""/>
										</div>
									</div>
									<div class="items_row_form items_row_form__radio">
										<label>
											<span class="starrequired">*</span>
											<input type="checkbox" value="1" name="REGISTER[UF_GDPR_EN]" checked required>
											<span><?= GetMessage("POLICIY_PRIVACY_NOTE", ['%PRIVACY_URL%' => PRIVACY_URL, '%POLICY_URL%' => POLICY_URL]) ?></span>
										</label>
									</div>
									<div class="items_row_form">
										<input type="submit" class="enter-submit btn-main" name="register_submit_button" value="<?= GetMessage("AUTH_REGISTER") ?>"/>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			<?php endif; ?>
		</div>
	</div>
	<div class="col-md-4">
		<?php $APPLICATION->IncludeComponent(
			"bitrix:sale.basket.basket",
			"sale.basket.order",
			array(
				"PATH_TO_ORDER" => "/personal/order.php",
				"HIDE_COUPON" => "N",
				"COLUMNS_LIST" => array(
					0 => "PROPERTY_Marke",
					1 => "PROPERTY_Modell",
					2 => "PROPERTY_Brand",
					3 => "PROPERTY_Model",
				),
				"PRICE_VAT_SHOW_VALUE" => "Y",
				"COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
				"USE_PREPAYMENT" => "N",
				"QUANTITY_FLOAT" => "N",
				"SET_TITLE" => "N",
				"ACTION_VARIABLE" => "action",
				"COMPONENT_TEMPLATE" => "sale.basket.order",
				"OFFERS_PROPS" => "",
				"AUTO_CALCULATION" => "Y",
				"USE_GIFTS" => "Y",
				"GIFTS_PLACE" => "BOTTOM",
				"GIFTS_BLOCK_TITLE" => "Select a gift",
				"GIFTS_HIDE_BLOCK_TITLE" => "N",
				"GIFTS_TEXT_LABEL_GIFT" => "Gift",
				"GIFTS_PRODUCT_QUANTITY_VARIABLE" => "",
				"GIFTS_PRODUCT_PROPS_VARIABLE" => "prop",
				"GIFTS_SHOW_OLD_PRICE" => "N",
				"GIFTS_SHOW_DISCOUNT_PERCENT" => "Y",
				"GIFTS_SHOW_NAME" => "Y",
				"GIFTS_SHOW_IMAGE" => "Y",
				"GIFTS_MESS_BTN_BUY" => "Select",
				"GIFTS_MESS_BTN_DETAIL" => "Details",
				"GIFTS_PAGE_ELEMENT_COUNT" => "4",
				"GIFTS_CONVERT_CURRENCY" => "N",
				"GIFTS_HIDE_NOT_AVAILABLE" => "N"
			),
			false
		); ?>
	</div>
</div>
