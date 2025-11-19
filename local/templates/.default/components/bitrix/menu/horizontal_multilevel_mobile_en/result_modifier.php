<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

foreach ($arResult as $kk => $item) {
    switch (trim($item["TEXT"])) {
        case 'Company':
            unset($arResult[$kk]);
            break;
        case 'News':
            unset($arResult[$kk]);
            break;
        case 'Policies':
            unset($arResult[$kk]);
            break;
        case 'Impressum':
            unset($arResult[$kk]);
            break;
    }
}