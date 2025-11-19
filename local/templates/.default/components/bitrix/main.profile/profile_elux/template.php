<?
/**
 * @param array $arParams
 * @global CMain $APPLICATION
 * @var array $arResult
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arUser = $arResult["arUser"];
?>

    <?php ShowError($arResult["strProfileError"]); ?>
    <?php
    if ($arResult['DATA_SAVED'] == 'Y')
        ShowNote(GetMessage('PROFILE_DATA_SAVED'));
    ?>
    <script type="text/javascript">
        var opened_sections = [<?php
            $arResult["opened"] = $_COOKIE[$arResult["COOKIE_PREFIX"] . "_user_profile_open"];
            $arResult["opened"] = preg_replace("/[^a-z0-9_,]/i", "", $arResult["opened"]);
            if (strlen($arResult["opened"]) > 0) {
                echo "'" . implode("', '", explode(",", $arResult["opened"])) . "'";
            } else {
                $arResult["opened"] = "reg";
                echo "'reg'";
            }
            ?>];
        var cookie_prefix = '<?=$arResult["COOKIE_PREFIX"]?>';
    </script>
    <form class="order__form" method="post" name="form1" action="<?= $arResult["FORM_TARGET"] ?>" enctype="multipart/form-data">
        <?= $arResult["BX_SESSION_CHECK"] ?>
        <input type="hidden" name="lang" value="<?= LANG ?>"/>
        <input type="hidden" name="ID" value=<?= $arResult["ID"] ?>/>

        <div class="order__title">
            <?= GetMessage('USER_STREET') ?>
        </div>

        <div class="order__form-inner">

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('APPEAL') ?></div>
                <select class="order__form-select" name="REGISTER[PERSONAL_GENDER]">
                    <option value=""<?= $arUser["PERSONAL_GENDER"] === '' ? ' selected' : '' ?>><?= GetMessage("FIELD_SELECT") ?></option>
                    <option value="M"<?= $arUser["PERSONAL_GENDER"] === 'M' ? ' selected' : '' ?>><?= GetMessage("APPEAL_MR") ?></option>
                    <option value="F"<?= $arUser["PERSONAL_GENDER"] === 'F' ? ' selected' : '' ?>><?= GetMessage("APPEAL_MRS") ?></option>
                </select>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('NAME') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="NAME" maxlength="50" value="<?= $arUser["NAME"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('LAST_NAME') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="LAST_NAME" maxlength="50" value="<?= $arUser["LAST_NAME"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('USER_COMPANY') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="WORK_COMPANY" maxlength="255" value="<?= $arUser["WORK_COMPANY"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('VAT') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="WORK_NOTES" value="<?= $arUser["WORK_NOTES"] ?>"/>
            </div>

            <div class="item_form" style="display:none">
                <input type="text" name="LOGIN" maxlength="50" value="<?php echo $arUser["LOGIN"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('STREET_HOUSE_NUMBER') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="PERSONAL_STREET" value="<?= $arUser["PERSONAL_STREET"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('ADDITIONAL_ADDRESS') ?></div>
                <input class="order__form-field" type="text" name="PERSONAL_NOTES" value="<?= $arUser["PERSONAL_NOTES"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('ZIP_CODE') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="PERSONAL_ZIP" maxlength="255"
                       value="<?= $arUser["PERSONAL_ZIP"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('CITY') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="PERSONAL_CITY" maxlength="255" value="<?= $arUser["PERSONAL_CITY"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('USER_COUNTRY') ?><span class="starrequired">*</span></div>
                <select class="order__form-select" name="PERSONAL_COUNTRY">
                    <option value=""><?= GetMessage('FIELD_SELECT') ?></option>
                    <?php foreach ($arResult['countries'] as $key => $value) { ?>
                        <option value="<?= $key ?>"<?= $arUser["PERSONAL_COUNTRY"] == $key ? ' selected' : '' ?>><?= $value ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="order__title">
            <?= GetMessage('CONTACT') ?>
        </div>

        <div class="order__form-inner">
            <div class="order__form-item">
                <div class="order__form-title">E-mail<span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="EMAIL" maxlength="50" value="<?php echo $arUser["EMAIL"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('PHONE') ?><span class="starrequired">*</span></div>
                <input class="order__form-field" type="text" name="PERSONAL_PHONE" maxlength="255" value="<?= $arUser["PERSONAL_PHONE"] ?>"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('CELLPHONE') ?></div>
                <input class="order__form-field" type="text" name="PERSONAL_MOBILE" maxlength="255" value="<?= $arUser["PERSONAL_MOBILE"] ?>"/>
            </div>
        </div>

        <div class="order__title">
            <b><?= GetMessage('PASSWORD') ?></b>
        </div>

        <div class="order__form-inner">
            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('NEW_PASSWORD') ?></div>
                <input class="order__form-field" type="password" name="NEW_PASSWORD" maxlength="50" value="" autocomplete="off" class="bx-auth-input"/>
            </div>

            <div class="order__form-item">
                <div class="order__form-title"><?= GetMessage('NEW_PASSWORD_CONFIRM') ?></div>
                <input class="order__form-field" type="password" name="NEW_PASSWORD_CONFIRM" maxlength="50" value="" autocomplete="off"/>
            </div>
        </div>

        <div class="items_row_form">
            <p><?= GetMessage('USER_PASSWORD_INFO') ?></p>
        </div>

        <div class="order__form-footer">
            <input class="btn enter-submit btn-main" type="submit" name="save" value="<?= GetMessage('BTN_SAVE') ?>">
<!--            <input class="order__form-reset" type="reset" value="--><?php //= GetMessage('BTN_RESET') ?><!--">-->
        </div>

    </form>

