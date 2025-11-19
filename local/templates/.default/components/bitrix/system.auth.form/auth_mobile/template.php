<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 */
?>
<?php if ($arResult["FORM_TYPE"] === "login") : ?>
    <button data-modal="authorization" class="mobile-menu__footer-link">
        <svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_49_1741)">
                <path d="M15.4999 20.6667C16.2133 20.6667 16.7916 20.0884 16.7916 19.375C16.7916 18.6616 16.2133 18.0833 15.4999 18.0833C14.7866 18.0833 14.2083 18.6616 14.2083 19.375C14.2083 20.0884 14.7866 20.6667 15.4999 20.6667Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
                <path d="M15.5001 24.5417C15.1429 24.5417 14.8542 24.253 14.8542 23.8958V20.0208C14.8542 19.6637 15.1429 19.375 15.5001 19.375C15.8572 19.375 16.1459 19.6637 16.1459 20.0208V23.8958C16.1459 24.253 15.8572 24.5417 15.5001 24.5417Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
                <path d="M27.125 31H3.875V11.625H27.125V31ZM5.16667 29.7083H25.8333V12.9167H5.16667V29.7083Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
                <path d="M23.25 12.2708H21.9583V7.75C21.9583 4.18888 19.0611 1.29167 15.5 1.29167C11.9389 1.29167 9.04167 4.18888 9.04167 7.75V12.2708H7.75V7.75C7.75 3.47652 11.2265 0 15.5 0C19.7735 0 23.25 3.47652 23.25 7.75V12.2708Z" fill="#121640" stroke="#121640" stroke-width="0.4" />
            </g>
            <defs>
                <clipPath id="clip0_49_1741">
                    <rect width="31" height="31" fill="white" />
                </clipPath>
            </defs>
        </svg>
        <span><?= GetMessage("AUTH_LOGIN_BUTTON") ?></span>
    </button>
<?php else : ?>
	<div class="mobile-menu__footer-link">
        <img class="fa" src="/images/ico/login.svg">
        <a class="profile-link" href="<?= $arResult["PROFILE_URL"] ?>" title="<?= GetMessage("AUTH_MY_ACCOUNT") ?>">
            <?= GetMessage("AUTH_MY_ACCOUNT") ?></a>
		<div class="delimiter">&nbsp;|&nbsp;</div>
		<a class="logout" href="?logout=yes"><?= GetMessage("AUTH_LOGOUT_BUTTON") ?></a>
	</div>
<?php endif; ?>
