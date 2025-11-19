<?php

/**
 * @var CMain $APPLICATION
 * @var string $SERVER_NAME
 */

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Sale\Internals\OrderTable;
use Bitrix\Sale\Order;

require_once __DIR__ . '/define.php';

Loc::loadMessages(__FILE__);


if(Loader::includeModule("askaron.settings")){
    $vat_value = Option::get( "askaron.settings", "UF_VAT_VALUE");
}
$vat_value = $vat_value>0 ? $vat_value : 16;
define('VAT_GERMANY', $vat_value);

define('CLASS_ERROR_FIELD', 'error-field');
Loader::includeModule('catalog');
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/php_interface/include/basket/ordertable.php");
require $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/PayPalPlus/PayPalPlus.php';
require $_SERVER["DOCUMENT_ROOT"] . '/bitrix/php_interface/include/sale_payment/paypal_plus/PayPalPlusClient.php';

require_once($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/AdminSaleOrder/OrderView.php');
require_once($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/AdminSaleOrder/OrderEdit.php');
require_once($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/AdminSaleOrder/OrderBasket.php');
require_once($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/AdminSaleDelivery/OrderDelivery.php');
require_once($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/DeliveryInfo/DeliveryInfoHL.php');
require_once($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/OrderEmail/OrderDeliverSendEmail.php');

// Блок с дополнительной информацией о клиенте на странице детальной информации о заказе в административной панели
if(file_exists($_SERVER["DOCUMENT_ROOT"] . '/bitrix/php_interface/include/sale/adm_order_detail/OSCOrderPageCustomize.php')) {
    require_once $_SERVER["DOCUMENT_ROOT"] . '/bitrix/php_interface/include/sale/adm_order_detail/OSCOrderPageCustomize.php';
}

if ($_GET['PAGEN_1'] === '1') {

    LocalRedirect($APPLICATION->GetCurPageParam("", array("PAGEN_1")));
    exit();

}

include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/php_interface/include/basket/BasketHandling.php");

AddEventHandler("main", "OnEpilog", "Redirect404");
function Redirect404()
{
    if (
        !defined('ADMIN_SECTION') &&
        defined("ERROR_404") &&
        file_exists($_SERVER["DOCUMENT_ROOT"] . "/404.php")
    ) {
        global $APPLICATION;
        $APPLICATION->RestartBuffer();
        CHTTP::SetStatus("404 Not Found");
        include($_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/header.php");
        include($_SERVER["DOCUMENT_ROOT"] . "/404.php");
        include($_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/footer.php");
    }
}

//AddEventHandler("sale", "OnOrderAdd", "OnBeforeOrderAddHandler");
// AddEventHandler("sale", "OnSaleComponentOrderCalculateSave", "OnBeforeOrderAddHandler");
function OnBeforeOrderAddHandler($orderID, &$arOrder)
{
    if (!empty($arOrder) && $arOrder["USER_ID"]) {
        $arGroups = CUser::GetUserGroup($arOrder["USER_ID"]);
        $delGroups = [12];

        if (count(array_diff($delGroups, $arGroups)) != count($delGroups)) {
            CUser::SetUserGroup($arOrder["USER_ID"], array_diff($arGroups, $delGroups));
        }
    }
}

function debug($el, $all = false)
{
    global $USER;
    if ($USER->IsAdmin() || $all) {
        echo "<pre>";
        print_r($el);
        echo "</pre>";
    }
}

AddEventHandler('sale', 'OnBuildAccountNumberTemplateList', 'OnBuildAccountNumberTemplateListHandler');

function OnBuildAccountNumberTemplateListHandler()
{
    return array('CODE' => 'nemec', 'NAME' => 'Немецкий формат');
}

AddEventHandler('sale', 'OnBeforeOrderAccountNumberSet', 'OnBeforeOrderAccountNumberSetHandler');

function OnBeforeOrderAccountNumberSetHandler($ID, $type)
{

    if ($type == 'nemec') {
        if (CModule::IncludeModule('sale') && $ID > 0) {
            $newOrder = 'O-' . date("Y") . '-' . str_pad($ID, 5, '0', STR_PAD_LEFT);
            return $newOrder;

        }
        return false;
    }
}

AddEventHandler("sale", "OnOrderListFilter", "OnOrderListFilterHandler");
function OnOrderListFilterHandler($arFilterTmp)
{
    if (isset($arFilterTmp['%NAME_SEARCH']) && intval($arFilterTmp['%NAME_SEARCH']) > 0) {
        $arFilterTmp['USER_ID'] = intval($arFilterTmp['%NAME_SEARCH']);
        unset($arFilterTmp['%NAME_SEARCH']);
    }
    if (isset($arFilterTmp['ACCOUNT_NUMBER'])) {
        $arFilterTmp['%ACCOUNT_NUMBER'] = $arFilterTmp['ACCOUNT_NUMBER'];
        unset($arFilterTmp['ACCOUNT_NUMBER']);
    }
    return $arFilterTmp;
}

function addUsersToFirstOrderDiscountGroup()
{
    CModule::IncludeModule('sale');

    $userIDS = [];
    $orderUsers = [];
    $result = [];

    $res = CUser::GetList($by = "ID", $order = "ASC");
    while ($arUser = $res->Fetch()) {
        $userIDS[] = $arUser["ID"];
    }

    $res = CSaleOrder::GetList(
        [],
        [],
        false,
        false,
        ["ID", "USER_ID"]
    );
    while ($arOrder = $res->Fetch()) {
        $orderUsers[] = $arOrder["USER_ID"];
    }
    $orderUsers = array_unique($orderUsers);
    $usersWithoutOrders = array_diff($userIDS, $orderUsers);

    foreach ($usersWithoutOrders as $userID) {
        $result[$userID] = CUser::SetUserGroup($userID, array_merge(CUser::GetUserGroup($userID), [12]));
    }

    return $result;
}

function updateOrder($order, $quantity_unit = false)
{
    $propertyCollection = $order->getPropertyCollection();

    $taxLocPropValue = $propertyCollection->getTaxLocation()->getValue();
    //проверка что из германии
    $basket = $order->getBasket();
    $price = $basket->getPrice();
    $deliveryPrice = $order->getDeliveryPrice();

    $nacenka = 0;
    if ($price <= 500) {
        $nacenka = 25;
    }
    $nds = 0;
    if ($taxLocPropValue == '0000027958') {
        $nds = ($price + $nacenka + $deliveryPrice) / 100 * VAT_GERMANY;
        $order->setField('TAX_VALUE', $nds);
    }

    $paymentCollection = $order->getPaymentCollection();
    $sumPay = 0;
    $itogoSum = $price + $nds + $nacenka + $deliveryPrice;

    foreach ($paymentCollection as $payment) {
        $payment->setField('SUM', $itogoSum);
        if ($payment->isPaid()) {
            $sumPay += $payment->getSum();
        }
    }

    \myorm\OrderTable::update($order->getId(), [
        'PRICE' => round($itogoSum, 4),
        'SUM_PAID' => round($sumPay, 4)
    ]);
    global $DB, $USER;
    $strOrderList = '';
    foreach ($basket as $basketItem) {
        $strOrderList .= $basketItem->getField('NAME') . ' - ' . $basketItem->getQuantity() . ' ' . $quantity_unit . '<br />';
    }
    $arrFieldsSendNewOrder = [
        "ORDER_ID" => $order->getId(),
        "ORDER_DATE" => Date($DB->DateFormatToPHP(CLang::GetDateFormat("SHORT", SITE_ID))),
        "ORDER_USER" => $USER->GetFormattedName(false),
        "EMAIL" => $USER->GetEmail(),
        "ORDER_LIST" => $strOrderList,
        "SALE_EMAIL" => COption::GetOptionString("sale", "order_email", "order@" . $SERVER_NAME)
    ];
    $arrFieldsSendNewOrder['taxLocPropValue'] = $taxLocPropValue;
    $arrFieldsSendNewOrder['VAT_GERMANY_PROC'] =  VAT_GERMANY;
    $arrFieldsSendNewOrder['NDS'] = '€' . number_format($nds, 2);
    $arrFieldsSendNewOrder['NACENKA'] = '€' . number_format($nacenka, 2);
    $arrFieldsSendNewOrder['PRICE'] = '€' . number_format($price, 2);
    $arrFieldsSendNewOrder['ITOGO'] = '€' . number_format($itogoSum, 2);
    return $arrFieldsSendNewOrder;
}


/*AddEventHandler("main", "OnEndBufferContent", "deleteKernelCss");

function deleteKernelCss(&$content) {
   global $USER, $APPLICATION;
   if((is_object($USER) && $USER->IsAuthorized()) || strpos($APPLICATION->GetCurDir(), "/bitrix/")!==false) return;
   if($APPLICATION->GetProperty("save_kernel") == "Y") return;

   $arPatternsToRemove = Array(
      '/<link.+?href=".+?kernel_main\/kernel_main\.css\?\d+"[^>]+>/'
   );

   $content = preg_replace($arPatternsToRemove, "", $content);
   $content = preg_replace("/\n{2,}/", "\n\n", $content);
}*/

function getLocById($id)
{
    if (CModule::IncludeModule('sale')) {
        $res = \Bitrix\Sale\Location\LocationTable::getList(array(
            'filter' => array('ID' => $id),
            'select' => array('*', 'NAME_RU' => 'NAME.NAME', 'TYPE_CODE' => 'TYPE.CODE'),
            'limit' => 1
        ));

        return $res->fetch();
    }
}

AddEventHandler("main", "OnAfterUserRegister", Array("Reseller", "OnAfterUserRegisterHandler"));
AddEventHandler("main", "OnBeforeUserRegister", Array("Reseller", "OnBeforeUserSaveHandler"));
AddEventHandler("main", "OnBeforeUserUpdate", Array("Reseller", "OnBeforeUserSaveHandler"));

class Reseller
{
    static function OnBeforeUserSaveHandler(&$arFields)
    {
		$requiredFields = Array(
			"NAME",
			"LAST_NAME",
			"WORK_COMPANY",
			"PERSONAL_STREET",
			"PERSONAL_ZIP",
			"PERSONAL_CITY",
			"EMAIL",
			"PERSONAL_PHONE",
			'WORK_NOTES'
		);
        if (empty($_REQUEST['USER_CHECKWORD'])) {
            foreach ($requiredFields as $field) {
                if (!isset($arFields[$field]) || $arFields[$field] == '') {
                    global $APPLICATION;
                    $APPLICATION->throwException("Not all required fields are filled");
                    return false;
                }
            }
        }

		$arFields["LOGIN"] = $arFields["EMAIL"];
		return $arFields;
    }

	static function OnAfterUserRegisterHandler(&$arFields)
    {
        $rsUser = CUser::GetByID($arFields["USER_ID"]);
        $arUser = $rsUser->Fetch();

        if ($arUser['PERSONAL_PROFESSION'] === "RESELLER") {

            $arEventFields = array(
                "ID" => $arFields["USER_ID"],
                "LOGIN" => $arFields["LOGIN"],
                "NAME" => $arFields["NAME"],
                "LAST_NAME" => $arFields["LAST_NAME"],
                "EMAIL" => $arFields["EMAIL"],
            );
        if(SITE_ID === 's1') //en
            CEvent::Send("reseller", SITE_ID, $arEventFields, "N", 87);
        elseif (SITE_ID === 's2') //de
            CEvent::Send("reseller", SITE_ID, $arEventFields, "N", 112);
        }
    }
}

global $mapNameFields;

$mapNameFields = [
    'Firma' => 'Company',
    'Adress' => 'Address',
    'Adresszusatz' => 'Additional address',
    'PLZ' => 'Zip code',
    'Ort' => 'City',
    'Land' => 'Country',
    'Vorname' => 'First name',
    'Nachname' => 'Last name',
    'Telefon' => 'Phone',
    'Mobiltelefon' => 'Mobile phone',
    'E-Mail' => 'E-Mail',
    'USt-IdNr' => 'VAT No.',
];

function SetProductSort()
{
	global $DB;

	$DB->Query('UPDATE b_iblock_element SET b_iblock_element.SORT = 100 WHERE IBLOCK_ID IN (5,8,7,4,9);', true);
	$DB->Query('UPDATE b_iblock_element SET b_iblock_element.SORT = 900 WHERE IBLOCK_ID IN (5,8,7,4,9) AND b_iblock_element.ID IN (SELECT b_catalog_price.PRODUCT_ID AS ID FROM b_catalog_price WHERE b_catalog_price.PRICE = 0.00);', true);

	return 'SetProductSort();';
}

function GetOldOrders()
{
	Loader::includeModule('sale');

	$currRun = new \Bitrix\Main\Type\DateTime();
	$currRun->add('-1 day');

	$filter = [
		'<DATE_INSERT' => $currRun,
		'PAYED' => 'N'
	];

	$prevRun = COption::GetOptionString('sale', 'unpayed_orders_notify_timestamp');
	if ($prevRun)
	{
		$filter['>=DATE_INSERT'] = \Bitrix\Main\Type\DateTime::createFromTimestamp($prevRun);
	}

	$resOrder = OrderTable::getList([
		'filter' => $filter,
		'select' => ['ID']
	]);

	while ($item = $resOrder->fetch())
	{
		/** @var Order $order */
		$order = Order::load($item['ID']);
		/** @var \Bitrix\Main\Type\DateTime $date */
		$date = $order->getField('DATE_INSERT');

		$fields = [
			'ORDER_ID' => $order->getId(),
			'ORDER_NUMBER' => $order->getField('ACCOUNT_NUMBER'),
			'ORDER_DATE' => $date->format('d.m.Y H:i'),
			'BODY' => include __DIR__ . '/mail/unpayed_orders_notify.php',
		];

		// file_put_contents(__DIR__ . "/mail/{$fields['ORDER_ID']}.html", $fields['BODY']);

		CEvent::Send('UNPAYED_ORDERS_NOTIFY', 's2', $fields, 'N', '', [], 'en');
	}

	COption::SetOptionString('sale', 'unpayed_orders_notify_timestamp', $currRun->getTimestamp());

	return 'GetOldOrders();';
}

function sortArrayByAnotherArray($sourceArray, $key, $sortArray)
{
    $propsMap = [];
    $result = [];

    foreach ($sourceArray as &$prop) {
        $propsMap[trim($prop[$key])] = &$prop;
    }
    unset($prop);

    foreach ($sortArray as $k => $v) {
        if($propsMap[$v]) {
            $result[$k] = $propsMap[$v];
        }
    }

    unset($propsMap);

    return $result;
}


define('SITE_ROOT', dirname(__DIR__, 2));

function getAltUrl($langId)
{
    global $APPLICATION;

    switch ($langId)
    {
        case 'en':
            $currIndex = 1;
            $altIndex  = 0;
            break;
        case 'de':
            $currIndex = 0;
            $altIndex  = 1;
            break;
        default:
            return null;
    }

    $handle = fopen(SITE_ROOT . '/url.csv', 'rb');
    if ($handle === false)
    {
        return null;
    }

    $curUrl = $APPLICATION->GetCurPage();
    $altUrl  = null;

    while (($data = fgetcsv($handle, 1000, ';')) !== false)
    {
        if (count($data) < 2)
        {
            continue;
        }

        if ($curUrl === $data[$currIndex])
        {
            $altUrl = $data[$altIndex];

            $query =  $APPLICATION->GetCurParam();
            if($query)
            {
                $altUrl .= "?$query";
            }

            break;
        }
    }

    fclose($handle);

    return $altUrl;
}

AddEventHandler("main", "OnAdminSaleOrderViewDraggable", ["OrderView", "AdminOrderView"]);
AddEventHandler("main", "OnAdminSaleOrderEditDraggable", ["OrderEdit", "AdminOrderEdit"]);
AddEventHandler("main", "OnBeforeEventAdd", ["OrderDeliverSendEmail", "OnDeliverSendEmail"]);