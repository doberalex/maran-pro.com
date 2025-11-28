<?php

use Bitrix\Main\Page\Asset;

/**
 * @var CMain $APPLICATION
 */

$asset = Asset::getInstance();

$curUrl = $APPLICATION->GetCurUri();
$altUrl = getAltUrl(SITE_CUR_LANG);
?>
<!DOCTYPE html>
<html lang="<?= SITE_CUR_LANG ?>">
<head>
	<title><?php $APPLICATION->ShowTitle(false); ?></title>
	<meta charset="utf-8"/>
	<meta name="viewport" content="width=device-width">
	<meta https-equiv="X-UA-Compatible" content="IE=edge">
	<link rel="shortcut icon" type="image/x-icon" href="/favicon.ico"/>
	<?php if($altUrl) : ?>
	<link rel="alternate" href="https://<?= $_SERVER['HTTP_HOST'].$altUrl ?>" hreflang="<?= SITE_CUR_LANG ?>">
	<link rel="alternate" href="https://<?= $_SERVER['HTTP_HOST'].$altUrl ?>" hreflang="<?= SITE_ALT_LANG ?>">
	<?php endif; ?>

	<meta name="WEB_FORM_MESSAGE_ID" content="<?= WEB_FORM_MESSAGE_ID ?>"/>
	<meta name="WEB_FORM_CONTACT_ID" content="<?= WEB_FORM_CONTACT_ID ?>"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

	<?php
	$asset->addCss('/assets/css/plugins.css');
	$asset->addCss('/assets/css/bootstrap.css');
	$asset->addCss('/assets/font-awesome/css/font-awesome.css');
	$asset->addCss('/assets/select2/css/select2.min.css');
	$asset->addCss('/assets/css/main.css');
	$asset->addCss('/assets/css/site.css');
	$asset->addCss('/assets/css/electrolux.css');
    $asset->addCss('/assets/new/css/main.css');
    $asset->addCss('/assets/new/css/libs.css');

	$asset->addJs('/assets/js/jquery.min.js');
	$asset->addJs('/assets/select2/js/select2.min.js');
	$asset->addJs('/assets/js/jquery.cookie.min.js');
	$asset->addJs('/assets/js/plugins.js');
	$asset->addJs('/assets/js/functions.js');
	$asset->addJs('/assets/js/electrolux.js');
	$asset->addJs('/assets/js/ecommerce.js');
	$asset->addJs('/assets/js/main.js');
	$asset->addJs('/assets/js/site.js');

    $asset->addJs('/assets/new/js/jquery-3.2.1.min.js');
    $asset->addJs('/assets/new/js/main.js');
    $asset->addJs('/assets/new/js/libs.js');

	$APPLICATION->ShowHead();

	$APPLICATION->IncludeFile('/include/counters.php');
	?>
    <?php if ($APPLICATION->GetPageProperty('canonical')): ?>
        <link rel="canonical" href="<?=$APPLICATION->GetPageProperty('canonical')?>">
    <?php endif; ?>

</head>
<body class="body">
<div class="wrapper">
<?php $APPLICATION->IncludeFile('/include/counters2.php');?>
<?php $APPLICATION->ShowPanel() ?>
<?php $APPLICATION->IncludeFile('/include/header.php', ['curUrl' => $curUrl, 'altUrl' => $altUrl]); ?>
<main class="container">
<?php $APPLICATION->IncludeFile('/include/breadcrumbs.php'); ?>
