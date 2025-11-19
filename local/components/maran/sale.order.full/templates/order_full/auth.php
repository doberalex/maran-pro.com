<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="order-step-title"><?= GetMessage('STOF_AUTHORIZATION') ?></div>
<form class="order-step order-step-1 row form" method="post" action="<?= $arParams["PATH_TO_ORDER"] ?>"
      name="order_auth_form">
    <div class="col-md-6 order-form-col">
        <?= bitrix_sessid_post() ?>

        <div class="form-block form-block-modal">
            <span class="label"><? echo GetMessage("STOF_LOGIN") ?></span>
            <input class="input" type="text" name="USER_LOGIN" maxlength="30" size="30"
                   value="<?= $arResult["USER_LOGIN"] ?>">
        </div>
        <div class="form-block form-block-modal">
            <span class="label"><? echo GetMessage("STOF_PASSWORD") ?></span>
            <a class="forgot" href="/en/pass/"><?= GetMessage("STOF_FORGET_PASSWORD") ?></a>
            <input class="input" type="password" name="USER_PASSWORD" maxlength="30" size="30">
        </div>
        <div class="enter-submit-wrapp" style="display: flex">
            <button type="submit" class="btn enter-submit btn-main-2" formnovalidate="" type="submit"><?= GetMessage("STOF_LOGIN") ?></button>
            <input type="hidden" name="do_authorize" value="Y">
            <a class="btn enter-submit btn-main-2" href="<?= REGISTER_URL ?>?shop=yes"><?= GetMessage("AUTH_REGISTER") ?></a>
        </div>
    </div>
</form>
<div class="info">
    <? echo GetMessage("STOF_REQUIED_FIELDS_NOTE") ?><br/><br/>
    <? if ($arResult["AUTH"]["new_user_registration"] == "Y"): ?>
        <? echo GetMessage("STOF_EMAIL_NOTE") ?><br/><br/>
    <? endif; ?>
    <? echo GetMessage("STOF_PRIVATE_NOTES") ?>
</div>
