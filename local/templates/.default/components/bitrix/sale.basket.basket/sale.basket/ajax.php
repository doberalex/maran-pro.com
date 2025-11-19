<?
define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);
define('NOT_CHECK_PERMISSIONS', true);

use Bitrix\Main\Loader;

if (isset($_REQUEST['site_id']) && is_string($_REQUEST['site_id'])) {
    $siteID = trim($_REQUEST['site_id']);
    if ($siteID !== '' && preg_match('/^[a-z0-9_]{2}$/i', $siteID) === 1) {
        define('SITE_ID', $siteID);
    }
}

if (isset($_REQUEST['site_template_id']) && is_string($_REQUEST['site_template_id'])) {
    $siteTemplateId = trim($_REQUEST['site_template_id']);

    if ($siteTemplateId !== '') {
        define('SITE_TEMPLATE_ID', $siteTemplateId);
    }
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

$request = Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$request->addFilter(new \Bitrix\Main\Web\PostDecodeFilter);

if (!check_bitrix_sessid() || !$request->isPost())
    return;

if (!Loader::includeModule('sale') || !Loader::includeModule('catalog'))
    return;

$params = array();

if ($request->get('via_ajax') === 'Y') {
    $signer = new \Bitrix\Main\Security\Sign\Signer;
    try {
        $params = $signer->unsign($request->get('signedParamsString'), 'sale.basket.basket');
        $params = unserialize(base64_decode($params));
    } catch (\Bitrix\Main\Security\Sign\BadSignatureException $e) {
        die('Bad signature.');
    }

    try {
        $template = $signer->unsign($request->get('template'), 'sale.basket.basket');
    } catch (Exception $e) {
        $template = '.default';
    }
}

global $APPLICATION;

AddEventHandler("main", "OnEndBufferContent", "ChangeMyContent");
function ChangeMyContent(&$content)
{
    $data = json_decode($content, true);
    if (in_array($data['BASKET_DATA']['COUPON'], (new BasketHandling())->getListCoupon())) {
        $data['BASKET_DATA']['COUPON'] = '';
    }
    foreach ($data['BASKET_DATA']['COUPON_LIST'] as $k => $v) {
        if (in_array($data['BASKET_DATA']['COUPON_LIST'][$k]['COUPON'], (new BasketHandling())->getListCoupon())) {
            unset($data['BASKET_DATA']['COUPON_LIST'][$k]);
        }
    }
    $content = json_encode($data);
//    AddMessage2Log(json_decode($content,true)['BASKET_DATA']);
}

$APPLICATION->IncludeComponent(
    'bitrix:sale.basket.basket',
    'sale.basket',
    $params
);