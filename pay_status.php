<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?>

<?php

$query = $_POST;

if($query){

   if($query["transaction_status"]=="completed"){

       $arFields = array(
          "PAYED" => "Y",
           "STATUS_ID" => "P"
       );

       CSaleOrder::Update($query["reference"], $arFields);

   }

}

?>