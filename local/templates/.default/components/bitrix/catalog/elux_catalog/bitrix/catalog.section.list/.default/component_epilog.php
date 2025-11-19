<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var array $templateData
 * @var array $arResult
 * @var @global CMain $APPLICATION
 */

global $APPLICATION;

$host = $_SERVER['HTTP_HOST'];
$url  = $APPLICATION->GetCurPage();

$APPLICATION->SetTitle($arResult['SECTION']['META_TITLE']);
$APPLICATION->SetPageProperty("description", $arResult['SECTION']['META_DESCRIPTION']);
$APPLICATION->SetPageProperty("keywords", $arResult['SECTION']['META_KEYWORDS']);

$APPLICATION->AddHeadString('<meta property="og:title" content="' . $arResult['SECTION']['META_SOCIAL_TITLE'] . '">');
$APPLICATION->AddHeadString('<meta property="og:description" content="' . $arResult['SECTION']['META_SOCIAL_TITLE'] . ' - Maran Projekt GmbH">');
$APPLICATION->AddHeadString('<meta property="og:url" content="https://' . $host . $url . '">');

$APPLICATION->AddHeadString('<meta name="twitter:card" content="summary" />');
$APPLICATION->AddHeadString('<meta name="twitter:title" content="' . $arResult['SECTION']['META_SOCIAL_TITLE'] . '">');
$APPLICATION->AddHeadString('<meta name="twitter:description" content="' . $arResult['SECTION']['META_SOCIAL_TITLE'] . ' - Maran Projekt GmbH">');

if($arResult['SECTION']['META_IMAGE'])
{
	$APPLICATION->AddHeadString('<meta property="og:image" content="https://' . $host . $arResult['SECTION']['META_IMAGE']['SRC'] . '">');
	$APPLICATION->AddHeadString('<meta property="og:image:width" content="' . $arResult['SECTION']['META_IMAGE']['WIDTH'] . '">');
	$APPLICATION->AddHeadString('<meta property="og:image:height" content="' . $arResult['SECTION']['META_IMAGE']['HEIGHT'] . '">');

	$APPLICATION->AddHeadString('<meta name="twitter:image" content="https://' . $host . $arResult['SECTION']['META_IMAGE']['SRC'] . '">');
}
