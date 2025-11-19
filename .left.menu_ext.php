<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

global $APPLICATION;
$aMenuLinksExt = array();
$aMenuLinksExt_2 = [];

if (CModule::IncludeModule('iblock')) {
    $arFilter = array(
        'TYPE' => 'catalog',
        'ID' => 5
    );

    $dbIBlock = CIBlock::GetList(array('SORT' => 'ASC', 'ID' => 'ASC'), $arFilter);
    $dbIBlock = new CIBlockResult($dbIBlock);

    if ($arIBlock = $dbIBlock->GetNext()) {
        if (defined("BX_COMP_MANAGED_CACHE"))
            $GLOBALS["CACHE_MANAGER"]->RegisterTag("iblock_id_" . $arIBlock["ID"]);

        if ($arIBlock["ACTIVE"] == "Y") {
            $aMenuLinksExt = $APPLICATION->IncludeComponent("bitrix:menu.sections", "", array(
                "IS_SEF" => "Y",
                "SEF_BASE_URL" => "",
                "SECTION_PAGE_URL" => $arIBlock['SECTION_PAGE_URL'],
                "DETAIL_PAGE_URL" => $arIBlock['DETAIL_PAGE_URL'],
                "IBLOCK_TYPE" => $arIBlock['IBLOCK_TYPE_ID'],
                "IBLOCK_ID" => "5",
                "DEPTH_LEVEL" => "3",
                "CACHE_TYPE" => "N",
            ), false, array('HIDE_ICONS' => 'Y'));
        }
    }

    $arFilterr = array(
        'TYPE' => 'catalog',
        'ID' => 7
    );

    $dbIBlockk = CIBlock::GetList(array('SORT' => 'ASC', 'ID' => 'ASC'), $arFilterr);
    $dbIBlockk = new CIBlockResult($dbIBlockk);

    if ($arIBlockk = $dbIBlockk->GetNext()) {
        if (defined("BX_COMP_MANAGED_CACHE"))
            $GLOBALS["CACHE_MANAGER"]->RegisterTag("iblock_id_" . $arIBlockk["ID"]);

        if ($arIBlock["ACTIVE"] == "Y") {
            $aMenuLinksExt_2 = $APPLICATION->IncludeComponent("bitrix:menu.sections", "", array(
                "IS_SEF" => "Y",
                "SEF_BASE_URL" => "",
                "SECTION_PAGE_URL" => $arIBlockk['SECTION_PAGE_URL'],
                "DETAIL_PAGE_URL" => $arIBlockk['DETAIL_PAGE_URL'],
                "IBLOCK_TYPE" => $arIBlockk['IBLOCK_TYPE_ID'],
                "IBLOCK_ID" => "7",
                "DEPTH_LEVEL" => "1",
                "CACHE_TYPE" => "N",
            ), false, array('HIDE_ICONS' => 'Y'));
        }
    }

    if (!empty($aMenuLinksExt) && !empty($aMenuLinksExt_2)) {
        $ar =  [
                    0 => 'Spares',
                    1 => '/en/spare_parts/',
                    2 =>
                        [0 => '/en/spare_parts/'],
                    3 =>
                        [
                            'FROM_IBLOCK' => true,
                            'IS_PARENT' => true,
                            'DEPTH_LEVEL' => '1',
                        ],
                ];


        array_unshift($aMenuLinksExt_2, $ar);

        $lastKey = array_key_last($aMenuLinksExt);

        $i = 0;
        foreach ($aMenuLinksExt_2 as $item) {
            $aMenuLinksExt_2New[$lastKey + 1] = $item;
            $lastKey++;
            if ($i > 0) {
                $aMenuLinksExt_2New[$lastKey][3]['DEPTH_LEVEL'] = 2;
            }
            $i++;
        }

        $aMenuLinksExt = array_slice($aMenuLinksExt, 0, 7) + $aMenuLinksExt_2New + $aMenuLinksExt;
    }

    if (defined("BX_COMP_MANAGED_CACHE"))
        $GLOBALS["CACHE_MANAGER"]->RegisterTag("iblock_id_new");
}

$aMenuLinks = array_merge($aMenuLinks, $aMenuLinksExt);
?>
