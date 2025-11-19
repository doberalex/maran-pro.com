<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arResult['countries'] = [];
$res = \Bitrix\Sale\Location\LocationTable::getList(array(
    'filter' => array('=NAME.LANGUAGE_ID' => 'en'),
    'select' => array('*', 'TITLE' => 'NAME.NAME', 'TYPE_CODE' => 'TYPE.CODE'),
    'order' => array('SORT' => 'ASC', 'NAME.NAME' => 'ASC')
));
while ($item = $res->fetch()) {
	$arResult['countries'][$item['ID']] = $item['TITLE'];
}
