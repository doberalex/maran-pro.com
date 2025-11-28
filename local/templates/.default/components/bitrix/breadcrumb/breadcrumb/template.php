<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;

//delayed function must return a string
if(empty($arResult))
	return "";

$strReturn = '';

//we can't use $APPLICATION->SetAdditionalCSS() here because we are inside the buffered function GetNavChain()
$css = $APPLICATION->GetCSSArray();
if(!is_array($css) || !in_array("/bitrix/css/main/font-awesome.css", $css))
{
//	$strReturn .= '<link href="'.CUtil::GetAdditionalFileURL("/bitrix/css/main/font-awesome.css").'" type="text/css" rel="stylesheet" />'."\n";
}

// Определяем, что мы на разделе "Запчасти"
$currentPage = $APPLICATION->GetCurPage(false);
$isSpareParts = (
    strpos($currentPage, '/spare_parts') !== false ||
    strpos($currentPage, 'spare_parts') !== false
);

$strReturn .= '<ul class="breadcrumb clearfix" itemscope itemtype="https://schema.org/BreadcrumbList">';

$itemSize = count($arResult);

for($index = 0; $index < $itemSize; $index++)
{
	$title = $index > 0 ? htmlspecialcharsex($arResult[$index]["TITLE"]) : GetMessage('BREADCRUMBS_HOME_PAGE_TITLE') ;

	$nextRef = ($index < $itemSize-2 && $arResult[$index+1]["LINK"] <> ""? ' itemref="bx_breadcrumb_'.($index+1).'"' : '');
	$child = ($index > 0? ' itemprop="child"' : '');
	$arrow = ($index > 0? '<i class="fa fa-angle-right"></i>' : '');
    
    $isLast = ($index === $itemSize - 1);

//
// 1. ЕСЛИ ЭТО ПОСЛЕДНИЙ ЭЛЕМЕНТ
//
    if ($isLast) {
        
        // Для запчастей → последний элемент остаётся ссылкой
        if ($isSpareParts && !empty($arResult[$index]["LINK"])) {
            
            $strReturn .= '
        <li class="itemListElement" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <meta itemprop="position" content="'.($index+1).'" />
            <a href="'.$arResult[$index]["LINK"].'" title="'.$title.'" itemprop="item">
                <span class="bread-crumbs__link" itemprop="name">'.$title.'</span>
            </a>
        </li>';
        
        } else {
            
            // Для всего остального → НЕ ссылка
            $strReturn .= '
        <li class="itemListElement" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <meta itemprop="position" content="'.($index+1).'" />
            <span class="bread-crumbs__link" itemprop="name">'.$title.'</span>
        </li>';
        }
        
    }
//
// 2. НЕ последний элемент → обычное поведение
//
    else {
        
        if (!empty($arResult[$index]["LINK"])) {
            
            $strReturn .= '
        <li class="itemListElement" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <meta itemprop="position" content="'.($index+1).'" />
            <a href="'.$arResult[$index]["LINK"].'" title="'.$title.'" itemprop="item">
                <span itemprop="name">'.$title.'</span>
            </a>
        </li>';
        
        } else {
            // fallback (редко используется)
            $strReturn .= '<div><span>'.$title.'</span></div>';
        }
    }
}

$strReturn .= '</ul>';

return $strReturn;
