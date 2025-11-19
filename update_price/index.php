<?php
	$file = file_get_contents("https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml");
	echo $file;
	file_put_contents("/home/elux/www/update_price/update_price.xml" , "$file");
?>
