<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/*PERSONAL DATA*/
global $USER;
global $PERSONAL_CITY;
global $PERSONAL_PHONE;
global $PERSONAL_MOBILE;
global $PERSONAL_ZIP;
global $WORK_COMPANY;
global $WORK_NOTES;
global $NAME;
global $LAST_NAME;
global $PERSONAL_NOTES;
global $LOGIN;
global $PERSONAL_STREET;
global $person;
global $PERSONAL_COUNTRY;
global $CHECK_BOX_FORM_ORDER;

$user_id = $USER->GetID();
$rsUser = CUser::GetByID($user_id);


$PERSONAL_CITY = $rsUser->arResult[0]['PERSONAL_CITY'];
$PERSONAL_PHONE = $rsUser->arResult[0]['PERSONAL_PHONE'];
$PERSONAL_MOBILE = $rsUser->arResult[0]['PERSONAL_MOBILE'];
$PERSONAL_STREET = $rsUser->arResult[0]['PERSONAL_STREET'];
$PERSONAL_ZIP = $rsUser->arResult[0]['PERSONAL_ZIP'];
$WORK_COMPANY = $rsUser->arResult[0]['WORK_COMPANY'];
$NAME = $rsUser->arResult[0]['NAME'];
$LAST_NAME = $rsUser->arResult[0]['LAST_NAME'];
$WORK_NOTES = $rsUser->arResult[0]['WORK_NOTES'];
$PERSONAL_NOTES = $rsUser->arResult[0]['PERSONAL_NOTES'];
$LOGIN = $rsUser->arResult[0]['LOGIN'];
$PERSONAL_COUNTRY = $rsUser->arResult[0]['PERSONAL_COUNTRY'];
$person = $arResult['POST']['PERSON_TYPE'];
$CHECK_BOX_FORM_ORDER = !(isset($arResult['POST']['OTHER_CHECKBOX']) && $arResult['POST']['OTHER_CHECKBOX'] == 'Y');
function getValueField($field, $name, $arResult)
{
    return (isset($arResult['POST'][$field]) && trim($arResult['POST'][$field]) != '') ?
        $arResult['POST'][$field] :
        $name;
}

if (!function_exists('PrintPropsForm')) {

    function PrintPropsForm($arSource = Array(), $PRINT_TITLE = "", $arParams, $arResult)
    {
        if (!empty($arSource)) {
            global $APPLICATION;
            ?>
			<div><?= GetMessage('STOF_DELIVERY_NOTE', ['%SHIPPING_URL%' => SHIPPING_URL]) ?></div>
			<br><br>
            <div class="items_row_form">
                <div class="checkbox_row">
                    <div class="checkbox_line">
                        <input type="checkbox" name="SAME_CHECKBOX" id="same_invoice_address" value="Y" <?= $GLOBALS['CHECK_BOX_FORM_ORDER'] ? 'checked' : '' ?>>
                        <label for="same_invoice_address">
                            <?= GetMessage('STOF_SAME_AS_INVOICING_ADDRESS') ?>
                        </label>
                    </div>
                    <div class="checkbox_line line2">
                        <input type="checkbox" name="OTHER_CHECKBOX" id="same_invoice_other_address" value="Y">
                        <label for="same_invoice_other_address">
                            <?= GetMessage('STOF_SAME_AS_OTHER_ADDRESS') ?>
                        </label>
                    </div>
                </div>
            </div>

            <div class="delivery__collapse" id="same_Address">

                <div class="items_row_form">
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_COMPANY') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][27])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['WORK_COMPANY']?>"
                               name="<?= $arSource[27]['FIELD_NAME'] ?>" readonly>
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_STREET_HOUSE_NUMBER') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][31]) && empty($GLOBALS['PERSONAL_STREET'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['PERSONAL_STREET'] ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[64]['FIELD_NAME']; else echo $arSource[31]['FIELD_NAME'] ?>" readonly>
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_ADDITIONAL_ADDRESS') ?></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][32]) && empty($GLOBALS['PERSONAL_NOTES'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['PERSONAL_NOTES'] ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[65]['FIELD_NAME']; else echo $arSource[32]['FIELD_NAME'] ?>" readonly>
                    </div>
                </div>
                <div class="items_row_form">
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_ZIP_CODE') ?><span class="starrequired">*</span></label>
                        <?
                        $zipValue = getValueField($arSource[33]['FIELD_NAME'], $GLOBALS['PERSONAL_ZIP'], $arResult);
                        if (!$zipValue) {
                            $zipValue = '';
                        }
                        ?>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][33]) && empty($GLOBALS['PERSONAL_ZIP'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['PERSONAL_ZIP'] ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[66]['FIELD_NAME']; else echo $arSource[33]['FIELD_NAME'] ?>" readonly>
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_CITY') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][34]) && empty($GLOBALS['PERSONAL_CITY'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['PERSONAL_CITY']?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[67]['FIELD_NAME']; else echo $arSource[34]['FIELD_NAME'] ?>">
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_COUNTRY') ?><span class="starrequired">*</span></label>
                        <?
                        foreach ($arSource as $arProperties) {
                            if ($arProperties["TYPE"] == "LOCATION") {
                                ?>
                                <select name="<?= $arProperties["FIELD_NAME"] ?>" size="<?= $arProperties["SIZE1"] ?>">
                                    <?
                                    foreach ($arProperties["VARIANTS"] as $arVariants) {
                                        if ($arVariants["ID"] == $GLOBALS['PERSONAL_COUNTRY']) {
                                        ?>
                                        <option value="<?= $arVariants["ID"] ?>"<?= $arVariants["ID"] == $GLOBALS['PERSONAL_COUNTRY'] ? 'selected' : '' ?>><?= $arVariants["NAME"] ?></option>
                                        <?
                                        }
                                    }
                                    ?>
                                </select>
                                <?
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="items_row_form">
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_FIRST_NAME') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][1]) && empty($GLOBALS['NAME'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['NAME'] ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[52]['FIELD_NAME']; else echo $arSource[1]['FIELD_NAME'] ?>" readonly>
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_LAST_NAME') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][28]) && empty($GLOBALS['LAST_NAME'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['LAST_NAME'] ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[61]['FIELD_NAME']; else echo $arSource[28]['FIELD_NAME'] ?>" readonly>
                    </div>

                    <input type="hidden"
                           class="<?= (isset($arResult["ERRORS"][2])) ? 'error-field' : '' ?>"
                           value="<?= $GLOBALS['LOGIN'] ?>"
                           name="<? if ($GLOBALS['person'] == 3) echo $arSource[53]['FIELD_NAME']; else echo $arSource[2]['FIELD_NAME'] ?>">

                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_PHONE') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][3]) && empty($GLOBALS['PERSONAL_PHONE'])) ? 'error-field' : '' ?>"
                               value="<?= $GLOBALS['PERSONAL_PHONE'] ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[54]['FIELD_NAME']; else echo $arSource[3]['FIELD_NAME'] ?>" readonly>
                    </div>
                </div>
            </div>

            <div class="delivery__collapse__other" id="other_Address">

                <div class="items_row_form">
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_COMPANY') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][27])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[27]['FIELD_NAME'], $GLOBALS['WORK_COMPANY'], $arResult) ?>"
                               name="<?= $arSource[27]['FIELD_NAME'] ?>">
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_STREET_HOUSE_NUMBER') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][31])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[31]['FIELD_NAME'], $GLOBALS['PERSONAL_STREET'], $arResult) ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[64]['FIELD_NAME']; else echo $arSource[31]['FIELD_NAME'] ?>">
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_ADDITIONAL_ADDRESS') ?></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][32])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[32]['FIELD_NAME'], $GLOBALS['PERSONAL_NOTES'], $arResult) ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[65]['FIELD_NAME']; else echo $arSource[32]['FIELD_NAME'] ?>">
                    </div>
                </div>
                <div class="items_row_form">
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_ZIP_CODE') ?><span class="starrequired">*</span></label>
                        <?
                        $zipValue = getValueField($arSource[33]['FIELD_NAME'], $GLOBALS['PERSONAL_ZIP'], $arResult);
                        if (!$zipValue) {
                            $zipValue = '';
                        }
                        ?>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][33])) ? 'error-field' : '' ?>"
                               value="<?= $zipValue ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[66]['FIELD_NAME']; else echo $arSource[33]['FIELD_NAME'] ?>">
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_CITY') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][34])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[34]['FIELD_NAME'], $GLOBALS['PERSONAL_CITY'], $arResult) ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[67]['FIELD_NAME']; else echo $arSource[34]['FIELD_NAME'] ?>">
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_COUNTRY') ?><span class="starrequired">*</span></label>
                        <?
                        foreach ($arSource as $arProperties) {
                            if ($arProperties["TYPE"] == "LOCATION") {
                                ?>
                                <select name="<?= $arProperties["FIELD_NAME"] ?>" size="<?= $arProperties["SIZE1"] ?>">
                                    <?
                                    foreach ($arProperties["VARIANTS"] as $arVariants) {
                                        ?>
                                        <option value="<?= $arVariants["ID"] ?>"
                                            <?= $arVariants["ID"] == $GLOBALS['PERSONAL_COUNTRY'] ? 'selected' : '' ?>><?= $arVariants["NAME"] ?></option>
                                        <?
                                    }
                                    ?>
                                </select>
                                <?
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="items_row_form">
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_FIRST_NAME') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][1])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[1]['FIELD_NAME'], $GLOBALS['NAME'], $arResult) ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[52]['FIELD_NAME']; else echo $arSource[1]['FIELD_NAME'] ?>">
                    </div>
                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_LAST_NAME') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][28])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[28]['FIELD_NAME'], $GLOBALS['LAST_NAME'], $arResult) ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[61]['FIELD_NAME']; else echo $arSource[28]['FIELD_NAME'] ?>">
                    </div>

                    <input type="hidden"
                           class="<?= (isset($arResult["ERRORS"][2])) ? 'error-field' : '' ?>"
                           value="<?= $GLOBALS['LOGIN'] ?>"
                           name="<? if ($GLOBALS['person'] == 3) echo $arSource[53]['FIELD_NAME']; else echo $arSource[2]['FIELD_NAME'] ?>">

                    <div class="item_form">
                        <label for=""><?= GetMessage('STOF_PHONE') ?><span class="starrequired">*</span></label>
                        <input type="text"
                               class="<?= (isset($arResult["ERRORS"][3])) ? 'error-field' : '' ?>"
                               value="<?= getValueField($arSource[3]['FIELD_NAME'], $GLOBALS['PERSONAL_PHONE'], $arResult) ?>"
                               name="<? if ($GLOBALS['person'] == 3) echo $arSource[54]['FIELD_NAME']; else echo $arSource[3]['FIELD_NAME'] ?>">
                    </div>
                </div>
            </div>

            <button id="btn_Address_Submit" type="submit" class="step1 btn btn-main" type="submit"><?= GetMessage('SALE_CONTINUE') ?></button>

            <?
            return true;
        }
        return false;
    }
}
?>

<div class="order-step-info-table">
    <div class="panel__body" id="block_error"></div>
    <?php
    $bPropsPrinted = PrintPropsForm($arResult["PRINT_PROPS_FORM"]["USER_PROPS_N"], GetMessage("SALE_INFO2ORDER"), $arParams, $arResult);

    if (!empty($arResult["USER_PROFILES"])) {
        if ($bPropsPrinted)
            //echo "<br /><br />";
            ?>
            <!--<b><?
        echo GetMessage("STOF_PROFILES") ?></b><br /><br />-->
        <table class="sale_order_full_table">
            <tr>
                <td>
                    <script language="JavaScript">
                        function SetContact(enabled) {
                            if (enabled)
                                document.getElementById('sof-prof-div').style.display = "block";
                            else
                                document.getElementById('sof-prof-div').style.display = "none";
                        }
                    </script>
                </td>
            </tr>
            <?
            foreach ($arResult["USER_PROFILES"] as $arUserProfiles) {
                ?>
                <tr>
                    <td>
                        <label class="radio-label"><input class="radio" type="radio" name="PROFILE_ID"
                                                          id="ID_PROFILE_ID_<?= $arUserProfiles["ID"] ?>"
                                                          value="<?= $arUserProfiles["ID"]; ?>"<? if ($arUserProfiles["CHECKED"] == "Y") echo " checked"; ?>
                                                          onClick="SetContact(false)"></label>
                    </td>
                    <td>
                        <label for="ID_PROFILE_ID_<?= $arUserProfiles["ID"] ?>">
                            <b><?= $arUserProfiles["NAME"] ?></b><br/>
                            <table>
                                <?
                                foreach ($arUserProfiles["USER_PROPS_VALUES"] as $arUserPropsValues) {

                                    if (strlen($arUserPropsValues["VALUE_FORMATED"]) > 0) {
                                        ?>
                                        <tr>
                                            <td><?= $arResult["PRINT_PROPS_FORM"]["USER_PROPS_Y"][$arUserPropsValues["ORDER_PROPS_ID"]]["NAME"] ?>
                                                :
                                            </td>
                                            <td><?= $arUserPropsValues["VALUE_FORMATED"] ?></td>
                                        </tr>
                                        <?
                                    }
                                }
                                ?>
                            </table>
                        </label>
                    </td>
                </tr>
                <tr>
                    <td><br/></td>
                </tr>
                <?
            }
            ?>
            <tr>
                <td>
                    <label class="radio-label"><input class="radio" type="radio" name="PROFILE_ID"
                                                      id="ID_PROFILE_ID_0"
                                                      value="0"<? if ($arResult["PROFILE_ID"] == "0") echo " checked"; ?>
                                                      onClick="SetContact(true)"></label>
                </td>
                <td><b><label for="ID_PROFILE_ID_0"><? echo GetMessage("SALE_NEW_PROFILE") ?></label></b><br/>
                </td>
            </tr>
        </table>
        <?
    } else {
        ?><input type="hidden" name="PROFILE_ID" value="0"><?
    }
    ?>

    <div id="sof-prof-div">
        <?
        PrintPropsForm($arResult["PRINT_PROPS_FORM"]["USER_PROPS_Y"], GetMessage("SALE_NEW_PROFILE_TITLE"), $arParams, $arResult);
        ?>
    </div>
    <?
    if ($arResult["USER_PROFILES_TO_FILL"] == "Y") {
        ?>
        <script>
            SetContact(<?= ($arResult["USER_PROFILES_TO_FILL_VALUE"] == "Y" || $arResult["PROFILE_ID"] == "0") ? "true" : "false"?>);
        </script>
        <?
    }
    ?>
</div>
