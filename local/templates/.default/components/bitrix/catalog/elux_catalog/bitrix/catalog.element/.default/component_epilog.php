<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var array $templateData
 * @var array $arResult
 * @var @global CMain $APPLICATION
 */

use Bitrix\Main\Loader;

global $APPLICATION;

if (isset($templateData['TEMPLATE_THEME']))
{
	$APPLICATION->SetAdditionalCSS($templateData['TEMPLATE_THEME']);
}

if (isset($templateData['TEMPLATE_LIBRARY']) && !empty($templateData['TEMPLATE_LIBRARY']))
{
	$loadCurrency = false;
	if (!empty($templateData['CURRENCIES']))
		$loadCurrency = Loader::includeModule('currency');
	CJSCore::Init($templateData['TEMPLATE_LIBRARY']);
	if ($loadCurrency)
	{
		echo "<script>BX.Currency.setCurrencies({$templateData['CURRENCIES']})</script>";
	}
}
if (isset($templateData['JS_OBJ']))
{
	echo "<script>BX.ready(BX.defer(function () {if (!!window.{$templateData['JS_OBJ']}) {window.{$templateData['JS_OBJ']}.allowViewedCount(true);}}));</script>";
}

/* META */

$meta = $arResult['META'];

$host = $_SERVER['HTTP_HOST'];
$url  = $APPLICATION->GetCurUri();
$curPage = $APPLICATION->GetCurPage();

$APPLICATION->SetTitle(GetMessage('PRODUCT_META_TITLE', ['%TITLE%' => $meta['TITLE']]));
$APPLICATION->SetPageProperty("description", GetMessage('PRODUCT_META_DESCRIPTION', ['%TITLE%' => $meta['TITLE'], '%PRICE%' => $meta['PRICE']]));
$APPLICATION->SetPageProperty("keywords", GetMessage('PRODUCT_META_KEYWORDS', ['%TITLE%' => $meta['TITLE']]));

$APPLICATION->AddHeadString('<meta property="og:title" content="' . $meta['TITLE'] . '">');
$APPLICATION->AddHeadString('<meta property="og:description" content="' . $meta['TITLE'] . ' - Maran Projekt GmbH">');
$APPLICATION->AddHeadString('<meta property="og:url" content="https://' . $host . $url . '">');

$APPLICATION->AddHeadString('<meta name="twitter:card" content="summary">');
$APPLICATION->AddHeadString('<meta name="twitter:title" content="' .$meta['TITLE'] . '">');
$APPLICATION->AddHeadString('<meta name="twitter:description" content="' . $meta['TITLE'] . ' - Maran Projekt GmbH">');

if($meta['IMAGE'])
{
	$APPLICATION->AddHeadString('<meta property="og:image" content="https://' . $host . $meta['IMAGE']['SRC'] . '">');

	if($meta['IMAGE']['WIDTH'] && $meta['IMAGE']['HEIGHT'])
	{
		$APPLICATION->AddHeadString('<meta property="og:image:width" content="' . $meta['IMAGE']['WIDTH'] . '">');
		$APPLICATION->AddHeadString('<meta property="og:image:height" content="' . $meta['IMAGE']['HEIGHT'] . '">');
	}

	$APPLICATION->AddHeadString('<meta name="twitter:image" content="https://' . $host . $meta['IMAGE']['SRC'] . '">');
}

if($meta['NOINDEX'])
{
	$APPLICATION->AddHeadString('<meta name="robots" content="noindex, nofollow">');
	$APPLICATION->AddHeadString('<meta name="googlebot" content="noindex">');
}

if ($meta['CANONICAL'])
{
	$APPLICATION->AddHeadString('<link rel="canonical" href="' . $meta['CANONICAL'] . '">');
}
