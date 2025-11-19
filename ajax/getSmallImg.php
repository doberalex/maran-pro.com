<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header("Content-Type: image/jpeg");
if ($_GET['img'])
{
$destinationFile = $_SERVER["DOCUMENT_ROOT"]."/cache_img/".md5($_GET['img']).".jpg";
if (!file_exists($_SERVER["DOCUMENT_ROOT"]."/cache_img/".md5($_GET['img']).".jpg"))
{
//file_put_contents($_SERVER["DOCUMENT_ROOT"]."/cache_img/f_".md5($_GET['img']).".jpg",file_get_contents($_GET['img']));
$sourceFile = $_SERVER['DOCUMENT_ROOT'].$_GET['img'];
$rif = CFile::ResizeImageFile( // уменьшение картинки для превью
 $sourceFile,
 $destinationFile,
 $arSize = array('width'=>130, 'height'=>130),
 $resizeType = BX_RESIZE_IMAGE_PROPORTIONAL
);
//unlink ($_SERVER["DOCUMENT_ROOT"]."/cache_img/f_".md5($_GET['img'])."jpg",file_get_contents($_GET['img']));
}

}

echo file_get_contents($destinationFile);
?>
