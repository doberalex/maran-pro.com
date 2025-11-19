<?php

if (isset($_GET['UID']))
{
	$str_to_write = $_SERVER["HTTP_USER_AGENT"]."
	".$_SERVER["REMOTE_ADDR"]."
	".date("c" ,$_SERVER["REQUEST_TIME"])."
	"."UID = ".$_GET['UID']."
	*******************************************
	";
	file_put_contents("tmp.txt", $str_to_write, FILE_APPEND);
}
else if (isset($_GET['DEL']))
{
	unlink("tmp.txt");
}
header("Content-Type: image/jpeg");
$pic = file_get_contents("../img/empty.jpg", FILE_BINARY);
print($pic);

?>


http://www.maran-pro.com/de/index_main_about2.php?UID=


www
	img
		empty.jpg
	de
		index_main_about2.php
		tmp.txt
