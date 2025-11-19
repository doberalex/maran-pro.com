<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

foreach ($arResult as $kk => $item) {

    $arResult[$kk]['LINK'] = str_replace('/de/en/','/en/', $item['LINK']);

    switch (trim($item["TEXT"])) {
        case 'Unternehmen':
            unset($arResult[$kk]);
            break;
        case 'News':
            unset($arResult[$kk]);
            break;
        case 'AGB':
            unset($arResult[$kk]);
            break;
        case 'Impressum':
            unset($arResult[$kk]);
            break;
    }
}