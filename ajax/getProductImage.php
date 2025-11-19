<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header("Content-Type: image/jpeg");
global $DB;
$req = "select  t1.id id_tovar, t1.preview_text,
        t2.id id_picture, t2.subdir, t2.file_name,
        t2.timestamp_x
from b_iblock_element t1, b_file t2
where t1.detail_picture = t2.id AND t1.id=\"".mysql_escape_string($_GET['ID'])."\"";
$res = $DB->Query($req,false,false);
$row =$res->Fetch();
if (isset($row['id_picture']))
  echo file_get_contents($_SERVER['DOCUMENT_ROOT'].CFile::GetPath($row['id_picture']));
else {
  echo file_get_contents($_SERVER['DOCUMENT_ROOT']."/img/no_photo.png");
}
?>
