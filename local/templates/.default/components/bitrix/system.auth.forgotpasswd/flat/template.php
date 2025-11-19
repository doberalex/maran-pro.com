<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
{
	die();
}

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 */

//one css for all system.auth.* forms
$APPLICATION->SetAdditionalCSS("/bitrix/css/main/system.auth/flat/style.css");
$APPLICATION->SetTitle(GetMessage("AUTH_FORGOT"));
?>
<div class="bx-authform">
<?php
    if (isset($APPLICATION->arAuthResult) && $APPLICATION->arAuthResult['MESSAGE'] &&  $APPLICATION->arAuthResult['TYPE'] == "OK") { ?>
        <div class="bx-authform-content-container" data-closable="">
            <?=GetMessage('AUTH_RESULT_MESSAGE')?>
            <div class="bx-authform-link-container">
                <hr class="bxe-light">
                <?=GetMessage("AUTH_HREF")?>
            </div>
        </div>
    <?php
    } else {
        if(isset($APPLICATION->arAuthResult) && $APPLICATION->arAuthResult['MESSAGE'] &&  $APPLICATION->arAuthResult['TYPE'] == "ERROR") { ?>
        <div class="bx-authform-content-container" data-closable="">
            <h4><?=GetMessage('AUTH_FORGOT_ERROR')?></h4>
            <ul>
                <li><?=$APPLICATION->arAuthResult['MESSAGE'] ?></li>
            </ul>
        </div>
        <?php }?>
        <h3 class="bx-title"><?=GetMessage("AUTH_GET_CHECK_STRING")?></h3>
        <p class="bx-authform-content-container"><?=GetMessage("AUTH_FORGOT_PASSWORD_1")?></p><br />
        <form name="bform" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
            <?php if($arResult["BACKURL"] <> '') : ?>
            <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
            <?php endif ?>
            <input type="hidden" name="AUTH_FORM" value="Y">
            <input type="hidden" name="TYPE" value="SEND_PWD">
            <div class="bx-authform-formgroup-container">
                <div class="bx-authform-label-container"><?= GetMessage("AUTH_LOGIN_EMAIL")?></div>
                <div class="bx-authform-input-container">
                    <input type="text" name="USER_LOGIN" maxlength="255" value="<?=$arResult["LAST_LOGIN"]?>" />
                    <input type="hidden" name="USER_EMAIL" />
                </div>
            </div>
            <div class="bx-authform-formgroup-container">
                <input type="submit" class="btn btn-primary enter-submit btn-main" name="send_account_info" value="<?=GetMessage("AUTH_SEND")?>" />
            </div>
        </form>
    <?php }?>
</div>
<script type="text/javascript">
document.bform.onsubmit = function(){document.bform.USER_EMAIL.value = document.bform.USER_LOGIN.value;};
document.bform.USER_LOGIN.focus();
</script>
