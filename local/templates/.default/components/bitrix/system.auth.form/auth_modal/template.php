<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 */
?>
<?php if ($arResult["FORM_TYPE"] === "login") : ?>
	<div id="authorization" class="modal">
		<form class="modal__block --authorization js_reload"
			  name="system_auth_form<?= $arResult["RND"] ?>"
			  method="post" target="_top"
			  action="<?= $arResult["AUTH_URL"] ?>"
        >
            <div class="modal__close">
                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.8086 10.3862L0.968561 20.7724L0.000116437 19.7619L9.78749 10.3862L0.000118076 1.01056L0.968563 4.77438e-06L11.8086 10.3862Z" fill="white" />
                    <path d="M9.58154 10.3862L20.4216 0L21.39 1.01055L11.6026 10.3862L21.39 19.7619L20.4216 20.7724L9.58154 10.3862Z" fill="white" />
                </svg>
            </div>
            <div class="modal__title"><?= GetMessage("TITLE") ?></div>

			<?php foreach ($arResult["POST"] as $key => $value): ?>
				<input type="hidden" name="<?= $key ?>" value="<?= $value ?>"/>
			<?php endforeach ?>
			<input type="hidden" name="AUTH_FORM" value="Y"/>
			<input type="hidden" name="TYPE" value="AUTH"/>
            <div class="modal__inner --authorization">
                <div class="field-wrap">
                    <input class="field" type="text"
                           name="USER_LOGIN" maxlength="30"
                           size="30" value="<?= $arResult["USER_LOGIN"] ?>"
                           placeholder="<?= GetMessage("AUTH_LOGIN_BUTTON") ?>"
                    >
                </div>
                <div class="field-wrap">
                    <input class="field" type="password"
                           name="USER_PASSWORD" maxlength="30"
                           size="30" placeholder="<?= GetMessage("AUTH_PASSWORD") ?>"
                    >
                    <a class="modal__forgot" href="/<?= SITE_CUR_LANG ?>/pass/"><?= GetMessage("FORGOT") ?></a>
                </div>
            </div>

            <div class="modal__footer">
                <button type="submit" class="btn --red"><?= GetMessage("AUTH_LOGIN_BUTTON") ?></button>
                <input type="hidden" name="do_authorize" value="Y">
                <a href="<?= GetMessage("REGISTER_URL") ?>" class="modal__register"><?= GetMessage("AUTH_REGISTER") ?></a>
            </div>
		</form>
	</div>
<?php endif; ?>
