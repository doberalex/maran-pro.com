<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (SITE_ID == 's2') {
    $arResult["AUTH_REGISTER_URL"] = '/en/register/';
    $arResult["AUTH_FORGOT_PASSWORD_URL"] = '/en/pass/';
}
if (SITE_ID == 's1') {
    $arResult["AUTH_FORGOT_PASSWORD_URL"] = '/de/pass/';
}