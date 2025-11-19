<?php
use Bitrix\Sale;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
CModule::IncludeModule("sale");

if ($_POST['SEND_EMAIL'] == 'Y') {

    $order = Sale\Order::load($_POST['ORDER_ID']);
    $siteId = $order->getSiteId();
    $date = new DateTimeImmutable($order->getField('DATE_INSERT'));
    $eventName = "SALE_ORDER_TRACKING_NUMBER";
    $propertyCollection = $order->getPropertyCollection();
    $clientName = $propertyCollection->getPayerName()->getField('VALUE');
    $clientEmail = $propertyCollection->getUserEmail()->getField('VALUE');

    $arrForm = [
        'ORDER_ID' => $order->getField('ACCOUNT_NUMBER'),
        'ORDER_REAL_ID' => $order->getId(),
        'ORDER_ACCOUNT_NUMBER_ENCODE' => $order->getField('ACCOUNT_NUMBER'),
        'ORDER_DATE' => $date->format('d.m.Y H:i:s'),
        'ORDER_USER' => $clientName,
        'ORDER_TRACKING_NUMBER' => '',
        'BCC' => COption::GetOptionString("sale", "order_email", "order@" . $SERVER_NAME),
        'EMAIL' => $clientEmail,
        'SALE_EMAIL' => COption::GetOptionString("sale", "order_email", "order@" . $SERVER_NAME),
        'ORDER_PUBLIC_URL' => '',
    ];

    $event = new CEvent;
    $resMail = $event->Send($eventName, $siteId, $arrForm, "N");
    if ($resMail) {
        echo 'Send Mail';
    } else {
        echo 'Error';
    }

}
