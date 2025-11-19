<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Registrieren");
?><?
$APPLICATION->IncludeComponent(
    "bitrix:main.register",
    "register_elux",
    Array(
        "USER_PROPERTY_NAME" => "",
        "SEF_MODE" => "N",
        "SHOW_FIELDS" => Array(
            "PERSONAL_PROFESSION",
            "PERSONAL_COUNTRY",
            "WORK_COMPANY",
            "WORK_NOTES",
            "PERSONAL_STREET",
            "PERSONAL_NOTES",
            "PERSONAL_ZIP",
            "PERSONAL_CITY",
            "PERSONAL_GENDER",
            "NAME",
            "LAST_NAME",
            "EMAIL",
            "PERSONAL_PHONE",
            "PERSONAL_MOBILE",
        ),
        "REQUIRED_FIELDS" => Array(
            "PERSONAL_PROFESSION",
            "PERSONAL_COUNTRY",
            "WORK_COMPANY",
            "WORK_NOTES",
            "PERSONAL_STREET",
            // "PERSONAL_NOTES",
            "PERSONAL_ZIP",
            "PERSONAL_CITY",
            "PERSONAL_GENDER",
            "NAME",
            "LAST_NAME",
            "EMAIL",
            "PERSONAL_PHONE",
            // "PERSONAL_MOBILE",
            "PASSWORD",
            "CONFIRM_PASSWORD",
        ),
        "AUTH" => "Y",
        "USE_BACKURL" => "Y",
        "SUCCESS_PAGE" => $APPLICATION->GetCurPageParam('', array('backurl')),
        "SET_TITLE" => "N",
        "USER_PROPERTY" => Array(
            "UF_GDPR_EN",
        )
    )
);

?><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
