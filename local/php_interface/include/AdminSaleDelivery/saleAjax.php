<?php
use Bitrix\Main\Type\DateTime;
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");


$deliveryInfoHLAjax = new \DeliveryInfoHL();
$resAjax = [];

if (!empty($_FILES)) {
    $arFile = [
        "name" => $_FILES['UF_SHIPPING_DOC']['name'],
        "type" => $_FILES['UF_SHIPPING_DOC']['type'],
        "tmp_name" => $_FILES['UF_SHIPPING_DOC']['tmp_name'],
        "error" => $_FILES['UF_SHIPPING_DOC']['error'],
        "size" => $_FILES['UF_SHIPPING_DOC']['size'],
    ];
   $fileStatus = $deliveryInfoHLAjax->updateFile($_POST['ID_HL'],$arFile);
   $resAjax[]['FILE'] = $fileStatus;
}

if (!empty($_POST)) {
    $arPost = [
        "UF_NUMBER" => $_POST['UF_NUMBER'],
        "UF_STR" => $_POST['UF_STR'],
        "UF_SHIPPING_REFERENCE" => $_POST['UF_SHIPPING_REFERENCE'],
        "UF_INVOICE_NUM" => $_POST['UF_INVOICE_NUM'],
        "UF_DOCUMENT_DATE" => new DateTime($_POST['UF_DOCUMENT_DATE'], 'Y-m-d')
    ];
    $dataStatus = $deliveryInfoHLAjax->updateDataHl($_POST['ID_HL'], $arPost);
    $resAjax[]['DATA'] = $dataStatus;
}

echo json_encode($resAjax);