<?php
$APPLICATION->IncludeComponent(
    "bitrix:system.auth.form",
    "auth_modal",
    array(
        "COMPONENT_TEMPLATE" => "auth_mobile",
        "FORGOT_PASSWORD_URL" => FORGOT_PASSWORD_URL,
        "PROFILE_URL" => PROFILE_URL,
        "REGISTER_URL" => REGISTER_URL,
        "SHOW_ERRORS" => "N"
    ),
    false
);
?>