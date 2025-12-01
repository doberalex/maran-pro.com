<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var array $templateData
 * @var array $arResult
 * @var @global CMain $APPLICATION
 */

use Bitrix\Main\Loader;

global $APPLICATION;

/* ---------------------
 * СТАТИЧЕСКИЕ CSS/JS
 * --------------------- */
if (isset($templateData['TEMPLATE_THEME'])) {
    $APPLICATION->SetAdditionalCSS($templateData['TEMPLATE_THEME']);
}

if (!empty($templateData['TEMPLATE_LIBRARY'])) {
    $loadCurrency = !empty($templateData['CURRENCIES']) && Loader::includeModule('currency');
    CJSCore::Init($templateData['TEMPLATE_LIBRARY']);

    if ($loadCurrency) {
        echo "<script>BX.Currency.setCurrencies({$templateData['CURRENCIES']})</script>";
    }
}

/* ---------------------
 * META-БЛОК
 * --------------------- */
$meta = $arResult['META'];

$page     = intval($meta['PAGE_NUMBER']);
$pageCnt  = intval($meta['PAGE_COUNT']);
$titleRaw = trim($meta['TITLE']);

$host = $_SERVER['HTTP_HOST'];
$curPage  = $APPLICATION->GetCurPage(false);   // без параметров
$curUri   = $APPLICATION->GetCurUri();         // с параметрами

/* ---------------------
 * CANONICAL
 * --------------------- */
if ($page > 1) {
    // canonical = текущий URL со страницей
    $canonical = $curPage . '?PAGEN_1=' . $page;
} else {
    // первая страница → canonical без PAGEN_1
    $canonical = $curPage;
}

$APPLICATION->AddHeadString(
    '<link rel="canonical" href="' . htmlspecialcharsbx($canonical) . '">',
    true
);

/* ---------------------
 * Формирование Title/Desc
 * --------------------- */
$pageSuffix = ($page > 1) ? " - Page {$page}" : "";

$title = $titleRaw . $pageSuffix;
$desc  = $titleRaw . $pageSuffix . " - Maran Projekt GmbH";

/* удаляем мусор вроде “ - Page 1” */
$title = preg_replace('/\s*-?\s*Page\s*1$/i', '', $title);
$desc  = preg_replace('/\s*-?\s*Page\s*1$/i', '', $desc);

/* ---------------------
 * Установка Title/Description
 * --------------------- */
$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty("title", $title); // важно для <meta name="title">
$APPLICATION->SetPageProperty("description", $desc);
$APPLICATION->SetPageProperty("keywords", $titleRaw);

/* ---------------------
 * OG / TWITTER
 * --------------------- */
$APPLICATION->AddHeadString('<meta property="og:title" content="' . htmlspecialcharsbx($title) . '">');
$APPLICATION->AddHeadString('<meta property="og:description" content="' . htmlspecialcharsbx($desc) . '">');
$APPLICATION->AddHeadString('<meta property="og:url" content="https://' . $host . $curUri . '">');

$APPLICATION->AddHeadString('<meta name="twitter:card" content="summary">');
$APPLICATION->AddHeadString('<meta name="twitter:title" content="' . htmlspecialcharsbx($title) . '">');
$APPLICATION->AddHeadString('<meta name="twitter:description" content="' . htmlspecialcharsbx($desc) . '">');

if ($meta['IMAGE']) {
    $img = $meta['IMAGE'];

    $APPLICATION->AddHeadString('<meta property="og:image" content="https://' . $host . $img['SRC'] . '">');

    if ($img['WIDTH'] && $img['HEIGHT']) {
        $APPLICATION->AddHeadString('<meta property="og:image:width" content="' . intval($img['WIDTH']) . '">');
        $APPLICATION->AddHeadString('<meta property="og:image:height" content="' . intval($img['HEIGHT']) . '">');
    }

    $APPLICATION->AddHeadString('<meta name="twitter:image" content="https://' . $host . $img['SRC'] . '">');
}

/* ---------------------
 * prev / next
 * --------------------- */
if ($page < $pageCnt) {
    $APPLICATION->AddHeadString(
        '<link rel="next" href="' . $curPage . '?PAGEN_1=' . ($page + 1) . '">', true
    );
}

if ($page > 1) {
    $APPLICATION->AddHeadString(
        '<link rel="prev" href="' . $curPage . '?PAGEN_1=' . ($page - 1) . '">', true
    );
}
