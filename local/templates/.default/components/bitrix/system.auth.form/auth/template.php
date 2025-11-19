<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 */
?>
<?php if ($arResult["FORM_TYPE"] === "login") : ?>
	<button data-modal="authorization" class="header__login">
        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_15_82)">
                <path d="M8.50008 11.3334C8.89128 11.3334 9.20841 11.0162 9.20841 10.625C9.20841 10.2338 8.89128 9.91669 8.50008 9.91669C8.10888 9.91669 7.79175 10.2338 7.79175 10.625C7.79175 11.0162 8.10888 11.3334 8.50008 11.3334Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
                <path d="M8.49992 13.4583C8.30406 13.4583 8.14575 13.3 8.14575 13.1042V10.9792C8.14575 10.7833 8.30406 10.625 8.49992 10.625C8.69577 10.625 8.85409 10.7833 8.85409 10.9792V13.1042C8.85409 13.3 8.69577 13.4583 8.49992 13.4583Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
                <path d="M14.875 17H2.125V6.375H14.875V17ZM2.83333 16.2917H14.1667V7.08333H2.83333V16.2917Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
                <path d="M12.75 6.72917H12.0417V4.25C12.0417 2.29713 10.4529 0.708333 8.5 0.708333C6.54712 0.708333 4.95833 2.29713 4.95833 4.25V6.72917H4.25V4.25C4.25 1.90648 6.15648 0 8.5 0C10.8435 0 12.75 1.90648 12.75 4.25V6.72917Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
            </g>
            <defs>
                <clipPath id="clip0_15_82">
                    <rect width="17" height="17" fill="white" />
                </clipPath>
            </defs>
        </svg>
        <span><?= GetMessage("AUTH_LOGIN_BUTTON") ?></span>
    </button>
<?php else : ?>
	<div class="header__login">
        <img class="fa" src="/images/ico/login.svg">&nbsp;&nbsp;
        <a class="profile-link" href="<?= $arResult["PROFILE_URL"] ?>" title="<?= GetMessage("AUTH_MY_ACCOUNT") ?>">
				<?= GetMessage("AUTH_MY_ACCOUNT") ?></a>
		<div class="delimiter">&nbsp;|&nbsp;</div>
		<a class="logout" href="?logout=yes"><?= GetMessage("AUTH_LOGOUT_BUTTON") ?></a>
	</div>
<?php endif; ?>
