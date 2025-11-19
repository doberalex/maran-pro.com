<?php
use Bitrix\Sale;
use Bitrix\Main\Localization\Loc;

class OrderDeliverSendEmail
{
    public static function OnDeliverSendEmail($eventName, $lid, &$arFields)
    {
        if ($eventName == 'SALE_NEW_ORDER') {
            if ($lid == 's1') {
                $orderID = intval($arFields['ORDER_ID']);
                $order = Sale\Order::load($orderID);
                $newOrderList = '';
                foreach ($order->getBasket() as $basketValue) {
                    $product = \CCatalogProduct::GetByIDEx($basketValue->getField('PRODUCT_ID'));
                    if ($product) {
                        switch ($product['IBLOCK_ID']) {
                            case 5:
                                $title = $basketValue->getField('NAME');
                                break;
                            case 4:
                                $name = $product['PROPERTIES']['Marke']['VALUE'] . ' ' . $product['PROPERTIES']['Modell']['VALUE'];
                                $code = 'Code ' . $basketValue->getField('NAME');
                                $title = "$name ($code)";
                                break;
                            case 9:
                                $title = 'Electrolux Professional ' . $basketValue->getField('NAME');
                                break;
                            case 7:
                                $title = 'Electrolux Professional Spare parts ' . $basketValue->getField('NAME');
                                break;
                            default:
                                $title = 'Electrolux Professional ' . $basketValue->getField('NAME');
                        }
                    }
                    $newOrderList .= $title . ' - ' . $basketValue->getQuantity() . '<br>';
                }
                $arFields['ORDER_LIST'] = $newOrderList;
            }
        }

        if ($eventName == 'SALE_ORDER_TRACKING_NUMBER' || $eventName == 'SALE_ORDER_DELIVERY') {
            $orderID = intval($arFields['ORDER_REAL_ID']);
            $arFields['SHIPPING'] = '';
            $arFields['SIPPING_WEIGHT'] = '';
            $arFields['ESTIMATED_DELIVERY_STR'] = '';
            $arFields['ESTIMATED_DELIVERY_NUMBER'] = '';
            $arFields['FILE'] = '';
            $arFields['SIPPING_COST'] = '';
            $arFields['TOTAL'] = '';
            $arFields['SHIPPING_REFERENCE'] = '';
            $arFields['DELIVERY_NOTE_NO'] = '';
            $arFields['DELIVERY_DOC_DATE'] = '';

            $deliveryInfo = new DeliveryInfoHL();
            $infoIsset = $deliveryInfo->IssetId($orderID);

            if ($infoIsset) {
                $order = Sale\Order::load($orderID);
                $shipmentCollection = $order->getShipmentCollection()->toArray();
//                if ($shipmentCollection[0]['ALLOW_DELIVERY'] == 'Y') {
                    $infoData = $deliveryInfo->getData($orderID);

                    $arFields['SHIPPING'] = $shipmentCollection[0]['DELIVERY_NAME'] != 'No delivery' ? $shipmentCollection[0]['DELIVERY_NAME'] : '';
                    $arFields['SIPPING_WEIGHT'] = $shipmentCollection[0]['WEIGHT'] > 0 ? $shipmentCollection[0]['WEIGHT'] / 1000 . ' kg' : '';
                    $arFields['ESTIMATED_DELIVERY_NUMBER'] = $infoData['UF_NUMBER'] > 0 ? $infoData['UF_NUMBER'] : '';
                    $arFields['FILE'] = !empty($infoData['UF_SHIPPING_DOC']) ? $_SERVER["REQUEST_SCHEME"] . '://' . $_SERVER["SERVER_NAME"] . CFile::GetPath($infoData['UF_SHIPPING_DOC']) : '';
                    $arFields['SIPPING_COST'] = $shipmentCollection[0]['PRICE_DELIVERY'] > 0 ? $shipmentCollection[0]['PRICE_DELIVERY'] . ' €' : '';
                    $arFields['TOTAL'] = $order->getPrice() . ' €';
                    $arFields['SHIPPING_REFERENCE'] = $infoData['UF_SHIPPING_REFERENCE'];
                    $arFields['DELIVERY_NOTE_NO'] = $infoData['UF_INVOICE_NUM'];
                    $arFields['DELIVERY_DOC_DATE'] = $deliveryInfo->DateFormat($infoData['UF_DOCUMENT_DATE']);

                    switch ($lid) {
                        case 's1':
                            Loc::setCurrentLang('de');
                            break;
                        case 's2':
                            Loc::setCurrentLang('en');
                            break;
                    }

                    switch ($infoData['UF_STR']) {
                        case 1 :
                            $arFields['ESTIMATED_DELIVERY_STR'] = GetMessage('DELIVERY_EMAIL_DAYS');
                            break;
                        case 2 :
                            $arFields['ESTIMATED_DELIVERY_STR'] = GetMessage('DELIVERY_EMAIL_WEEKS');
                            break;
                        case 3 :
                            $arFields['ESTIMATED_DELIVERY_STR'] = GetMessage('DELIVERY_EMAIL_MONTHS');
                            break;
                    }
//                }
            }
        }
    }
}