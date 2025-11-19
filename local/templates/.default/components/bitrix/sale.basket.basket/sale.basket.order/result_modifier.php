<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

foreach ($arResult['ITEMS']['AnDelCanBuy'] as $kk => $arRes) {

    $res = CIBlockElement::GetByID($arRes["PRODUCT_ID"]);

    if ($ar_res = $res->GetNext()) {
        switch ($ar_res['IBLOCK_ID'])
        {
            case 5:
                $title = $arRes["NAME"];
                break;
            case 4:
                $name = $arRes['PROPERTY_Marke_VALUE'] . ' ' . $arRes['PROPERTY_Modell_VALUE'];
                $code = 'Code ' . $arRes["NAME"];
                $title = "$name ($code)";
                break;
            case 9:
                $title = 'Electrolux Professional ' . $arRes["NAME"];
                break;
            case 7:
                $title = 'Electrolux Professional Spare parts ' . $arRes["NAME"];
                break;
            default:
                $title = 'Electrolux Professional ' . $arRes["NAME"];
        }
        $arResult["ITEMS"]["AnDelCanBuy"][$kk]['NEW_NAME'] = $title;
    }
}