<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$cp = $this->__component;
if (is_object($cp))
{
	CModule::IncludeModule('iblock');

	if(empty($arResult['ERRORS']['FATAL']))
	{
		$hasDiscount = false;
		$hasProps = false;
		$productSum = 0;
		$basketRefs = array();

        if (!empty($arResult['ID']) && $arResult['ALLOW_DELIVERY'] == 'Y') {
            $hlDeliveryInfo = new DeliveryInfoHL();
            $hlIsset = $hlDeliveryInfo->IssetId($arResult['ID']);

            if ($hlIsset) {
                $hlData = $hlDeliveryInfo->getData($arResult['ID']);
                $arResult['SHIPPING_DETAILS'] = [];
                $arResult['SHIPPING_INFORMATION'] = [];

                if (!empty($arResult['SHIPMENT'])) {
                    $arResult['SHIPPING_DETAILS']['SHIPPING'] = $arResult['SHIPMENT'][0]['DELIVERY_NAME'];
                    $arResult['SHIPPING_DETAILS']['WEIGHT'] = $arResult['SHIPMENT'][0]['WEIGHT'] / 1000;
                }

                switch ($hlData) {
                    case !empty($hlData['UF_SHIPPING_REFERENCE']):
                        $arResult['SHIPPING_INFORMATION']['UF_SHIPPING_REFERENCE'] = $hlData['UF_SHIPPING_REFERENCE'];
                    case !empty($hlData['UF_INVOICE_NUM']):
                        $arResult['SHIPPING_INFORMATION']['UF_INVOICE_NUM'] = $hlData['UF_INVOICE_NUM'];
                    case !empty($hlData['UF_SHIPPING_DOC']):
                        $arResult['SHIPPING_INFORMATION']['UF_SHIPPING_DOC'] = $hlData['UF_SHIPPING_DOC'];
                    case !empty($hlData['UF_DOCUMENT_DATE']):
                        $arResult['SHIPPING_INFORMATION']['UF_DOCUMENT_DATE'] = $hlDeliveryInfo->DateFormat($hlData['UF_DOCUMENT_DATE']);
                    case !empty($hlData['UF_NUMBER']):
                        $arResult['SHIPPING_DETAILS']['UF_NUMBER'] = $hlData['UF_NUMBER'];
                    case !empty($hlData['UF_STR']):
                        $arResult['SHIPPING_DETAILS']['UF_STR'] = $hlData['UF_STR'];
                }
            }
        }

		$noPict = array(
			'SRC' => "/img/sorry_big_".SITE_CUR_LANG.".gif"
		);

		if(is_readable($nPictFile = $_SERVER['DOCUMENT_ROOT'].$noPict['SRC']))
		{
			$noPictSize = getimagesize($nPictFile);
			$noPict['WIDTH'] = $noPictSize[0];
			$noPict['HEIGHT'] = $noPictSize[1];
		}
		if (isset($arResult["BASKET"]))
		{
			foreach ($arResult["BASKET"] as $k => &$prod)
			{
				if (floatval($prod['DISCOUNT_PRICE']))
					$hasDiscount = true;
				// move iblock props (if any) to basket props to have some kind of consistency
				if (isset($prod['IBLOCK_ID']))
				{
					$iblock = $prod['IBLOCK_ID'];
					if (isset($prod['PARENT']))
						$parentIblock = $prod['PARENT']['IBLOCK_ID'];
					foreach ($arParams['CUSTOM_SELECT_PROPS'] as $prop)
					{
						$key = $prop.'_VALUE';
						if (isset($prod[$key]))
						{
							// in the different iblocks we can have different properties under the same code
							if (isset($arResult['PROPERTY_DESCRIPTION'][$iblock][$prop]))
								$realProp = $arResult['PROPERTY_DESCRIPTION'][$iblock][$prop];
							elseif (isset($arResult['PROPERTY_DESCRIPTION'][$parentIblock][$prop]))
								$realProp = $arResult['PROPERTY_DESCRIPTION'][$parentIblock][$prop];
							if (!empty($realProp))
								$prod['PROPS'][] = array(
									'NAME' => $realProp['NAME'],
									'VALUE' => htmlspecialcharsEx($prod[$key])
								);
						}
					}
				}
				// if we have props, show "properties" column
				if (!empty($prod['PROPS']))
					$hasProps = true;
				$productSum += $prod['PRICE'] * $prod['QUANTITY'];
				$basketRefs[$prod['PRODUCT_ID']][] =& $arResult["BASKET"][$k];
				if (!isset($prod['PICTURE']))
					$prod['PICTURE'] = $noPict;
			}
		}

		$arResult['HAS_DISCOUNT'] = $hasDiscount;
		$arResult['HAS_PROPS'] = $hasProps;

		$arResult['PRODUCT_SUM_FORMATTED'] = SaleFormatCurrency($productSum, $arResult['CURRENCY']);

		if($img = intval($arResult["DELIVERY"]["STORE_LIST"][$arResult['STORE_ID']]['IMAGE_ID']))
		{

			$pict = CFile::ResizeImageGet($img, array(
				'width' => 150,
				'height' => 90
			), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true);

			if(strlen($pict['src']))
				$pict = array_change_key_case($pict, CASE_UPPER);

			$arResult["DELIVERY"]["STORE_LIST"][$arResult['STORE_ID']]['IMAGE'] = $pict;
		}

	}
}
?>