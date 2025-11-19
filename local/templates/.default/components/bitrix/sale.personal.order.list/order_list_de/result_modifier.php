<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
use Bitrix\Main\Localization\Loc;
use Bitrix\Sale\Order;
use Bitrix\Sale\Location;

Loc::loadMessages(__FILE__);

// we dont trust input params, so validation is required
$legalColors = array(
    'green' => true,
    'yellow' => true,
    'red' => true,
    'gray' => true
);
// default colors in case parameters unset
$defaultColors = array(
    'N' => 'green',
    'P' => 'yellow',
    'F' => 'gray',
    'PSEUDO_CANCELLED' => 'red'
);

foreach ($arParams as $key => $val)
    if (strpos($key, "STATUS_COLOR_") !== false && !$legalColors[$val])
        unset($arParams[$key]);

// to make orders follow in right status order
if (is_array($arResult['INFO']) && !empty($arResult['INFO'])) {
    foreach ($arResult['INFO']['STATUS'] as $id => $stat) {
        $arResult['INFO']['STATUS'][$id]["COLOR"] = $arParams['STATUS_COLOR_' . $id] ? $arParams['STATUS_COLOR_' . $id] : (isset($defaultColors[$id]) ? $defaultColors[$id] : 'gray');
        $arResult["ORDER_BY_STATUS"][$id] = array();
    }
}
$arResult["ORDER_BY_STATUS"]["PSEUDO_CANCELLED"] = array();

$arResult["INFO"]["STATUS"]["PSEUDO_CANCELLED"] = array(
    "NAME" => Loc::getMessage('SPOL_PSEUDO_CANCELLED'),
    "COLOR" => $arParams['STATUS_COLOR_PSEUDO_CANCELLED'] ? $arParams['STATUS_COLOR_PSEUDO_CANCELLED'] : (isset($defaultColors['PSEUDO_CANCELLED']) ? $defaultColors['PSEUDO_CANCELLED'] : 'gray')
);

if (is_array($arResult["ORDERS"]) && !empty($arResult["ORDERS"])) {
    foreach ($arResult["ORDERS"] as $key => $order) {
        $order['HAS_DELIVERY'] = intval($order["ORDER"]["DELIVERY_ID"]) || strpos($order["ORDER"]["DELIVERY_ID"], ":") !== false;

        $stat = $order['ORDER']['CANCELED'] == 'Y' ? 'PSEUDO_CANCELLED' : $order["ORDER"]["STATUS_ID"];
        $color = $arParams['STATUS_COLOR_' . $stat];
        $order['STATUS_COLOR_CLASS'] = empty($color) ? 'gray' : $color;

        $arResult["ORDER_BY_STATUS"][$stat][] = $order;

        $orderObj = Order::load($order["ORDER"]["ID"]);
        $propertyList = [];
        $props = [];

        /**@var Bitrix\Sale\PropertyValue*/
        foreach ($orderObj->getPropertyCollection() as $property)
        {
            if (empty($this->arParams["PROP_" . $this->dbResult["PERSON_TYPE_ID"]])
                || !in_array($property->getField("ORDER_PROPS_ID"), $this->arParams["PROP_" . $this->dbResult["PERSON_TYPE_ID"]])
            )
            {
                /**@var Bitrix\Sale\PropertyValue $property */
                $propertyList = array_merge($property->getFieldValues(), $property->getProperty());

                $propertyList['GROUP_NAME'] = $groupList[$propertyList['PROPS_GROUP_ID']]['NAME'];
                $propertyList['GROUP_SORT'] = $groupList[$propertyList['PROPS_GROUP_ID']]['SORT'];

                /** For compatibility*/
                $propertyList['PROP_ID'] = $propertyList['ORDER_PROPS_ID'];
                $propertyList['PROP_SORT'] = $propertyList['SORT'];

                if ($propertyList["ACTIVE"] == "Y" && $propertyList["UTIL"] == "N")
                {
                    if (empty($propertyList['VALUE']))
                    {
                        continue;
                    }

                    if ($propertyList['NAME'] == 'CHECK_PAY') {
                        $arResult['ORDERS'][$key]["CHECK_PAY"] = $propertyList['VALUE'];
                    }

                    if ($propertyList['CODE'] === 'FIO')
                    {
                        $cached['FIO'] = $propertyList['VALUE'];
                    }

                    if ($propertyList['MULTIPLE'] === 'Y')
                    {
                        if ($propertyList['TYPE'] === 'FILE')
                        {
                            $fileList = "";
                            foreach ($propertyList["VALUE"] as $fileElement)
                            {
                                if (is_array($fileElement))
                                    $fileId = $fileElement['ID'];
                                else
                                    $fileId = $fileElement;

                                if ((int)($fileId) > 0)
                                    $fileList .= CFile::ShowFile((int)$fileId, 0, 90, 90, true)."<br/>";
                            }
                            $propertyList["VALUE"] = $fileList;
                        }
                        elseif ($propertyList["TYPE"] === "LOCATION")
                        {
                            $location = '';
                            foreach ($propertyList["VALUE"] as $locationElement)
                            {
                                $location = $location.Location\Admin\LocationHelper::getLocationStringByCode($locationElement)."<br/>";
                            }
                            $propertyList["VALUE"] = $location;
                        }
                        elseif ($propertyList["TYPE"] === 'ENUM')
                        {
                            $enumList = array();
                            if (is_array($propertyList["VALUE"]))
                            {
                                foreach ($propertyList["VALUE"] as $value)
                                {
                                    $enumList[] = $propertyList["OPTIONS"][$value];
                                }
                            }
                            else
                            {
                                $enumList[] = $propertyList["OPTIONS"][$propertyList["VALUE"]];
                            }
                            $propertyList["VALUE"] = serialize($enumList);
                        }
                        else
                        {
                            $propertyList["VALUE"] = serialize($propertyList["VALUE"]);
                        }
                    }
                    else
                    {
                        if ($propertyList['TYPE'] === 'FILE')
                        {
                            $propertyList["VALUE"] = CFile::ShowFile($propertyList["VALUE"]['ID'], 0, 90, 90, true);
                        }
                        elseif ($propertyList["TYPE"] === "LOCATION")
                        {
                            $locationName = Location\Admin\LocationHelper::getLocationStringByCode($propertyList["VALUE"]);
                            $propertyList["VALUE"] = $locationName;
                        }
                        elseif ($propertyList["TYPE"] === 'ENUM')
                        {
                            $propertyList["VALUE"] = $propertyList["OPTIONS"][$propertyList["VALUE"]];
                        }
                    }

                    $props[] = $propertyList;
                }
            }
        }

        foreach ($order['BASKET_ITEMS'] as $orderKey => $orderItem) {

            $product = CCatalogProduct::GetByIDEx($orderItem["PRODUCT_ID"]);

            if ($product) {
                switch ($product['IBLOCK_ID'])
                {
                    case 5:
                        $title = $orderItem["NAME"];
                        break;
                    case 4:
                        $name = $product['PROPERTIES']['Marke']['VALUE'] . ' ' . $product['PROPERTIES']['Modell']['VALUE'];
                        $code = 'Code ' . $orderItem["NAME"];
                        $title = "$name ($code)";
                        break;
                    case 9:
                        $title = 'Electrolux Professional ' . $orderItem["NAME"];
                        break;
                    case 7:
                        $title = 'Electrolux Professional Spare parts ' . $orderItem["NAME"];
                        break;
                    default:
                        $title = 'Electrolux Professional ' . $orderItem["NAME"];
                }

                if ($orderItem["NAME"] == $product['NAME']) {
                    $arResult["ORDERS"][$key]['BASKET_ITEMS'][$orderKey]['NEW_NAME'] = $title;
                }else {
                    $arResult["ORDERS"][$key]['BASKET_ITEMS'][$orderKey]['NEW_NAME'] = $orderItem["NAME"];
                }
            }
        }
        $arResult['ORDERS'][$key]["ORDER_PROPS"] = $props;
    }
}
?>