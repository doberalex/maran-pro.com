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

/* META */

$meta = $arResult['META'];

$host = $_SERVER['HTTP_HOST'];
$url  = $APPLICATION->GetCurUri();
$curPage = $APPLICATION->GetCurPage();

// CANONICAL
if ($meta['PAGE_NUMBER'] > 1) {
    // Для пагинации canonical = сама страница
    $canonical = $curPage . '?PAGEN_1=' . $meta['PAGE_NUMBER'];
} else {
    // Для первой страницы canonical = без пагинации
    $canonical = $curPage;
}

$APPLICATION->AddHeadString('<link rel="canonical" href="' . $canonical . '">', true);


// Добавляем "- Page N" только начиная со 2-й страницы
if ($meta['PAGE_NUMBER'] > 1) {
    $number = GetMessage('CATALOG_PAGE_TITLE', ['%PAGE_NUM%' => $meta['PAGE_NUMBER']]);
} else {
    $number = '';
}


$title = GetMessage('CATALOG_SEO_TITLE', ['%TITLE%' => $meta['TITLE'], '%PAGE_NUM%' => $number]);
$desc  = GetMessage('CATALOG_SEO_DESC',  ['%TITLE%' => $meta['TITLE'], '%PAGE_NUM%' => $number]);

// Убираем случаи " - Page 1"
$title = preg_replace('/\s*-?\s*Page\s*1$/i', '', $title);
$desc  = preg_replace('/\s*-?\s*Page\s*1/i', '', $desc);

$APPLICATION->SetTitle(trim($title));
$APPLICATION->SetPageProperty("description", trim($desc));

$APPLICATION->SetPageProperty("keywords", $meta['TITLE']);

$APPLICATION->AddHeadString('<meta property="og:title" content="' . $meta['TITLE'] . '">');
$APPLICATION->AddHeadString('<meta property="og:description" content="' . $meta['TITLE'] . ' - Maran Projekt GmbH">');
$APPLICATION->AddHeadString('<meta property="og:url" content="https://' . $host . $url . '">');

$APPLICATION->AddHeadString('<meta name="twitter:card" content="summary" />');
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

if ($meta['PAGE_NUMBER'] < $meta['PAGE_COUNT'])
{
	$APPLICATION->AddHeadString('<link rel="next" href="' . $curPage . '?PAGEN_1=' . ($meta['PAGE_NUMBER'] + 1) . '">', true);
}
if ($meta['PAGE_NUMBER'] > 1)
{
	$APPLICATION->AddHeadString('<link rel="prev" href="' . $curPage . '?PAGEN_1=' . ($meta['PAGE_NUMBER'] - 1) . '">', true);
}
