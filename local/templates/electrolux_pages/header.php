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
	<meta property="og:title" content="<?= GetMessage('PAGES_META_OG_TITLE') ?>"/>
	<meta property="og:description" content="<?= GetMessage('PAGES_META_OG_DESCRIPTION') ?>"/>
	<meta property="og:url" content="https://www.maran-pro.com/"/>
	<meta property="og:image" content="https://www.maran-pro.com/img/screen.png"/>
	<meta name="twitter:card" content="summary"/>
	<meta name="twitter:title" content="<?= GetMessage('PAGES_META_TWITTER_TITLE') ?>"/>
	<meta name="twitter:description" content="<?= GetMessage('PAGES_META_TWITTER_DESCRIPTION') ?>"/>
	<meta name="twitter:image" content="https://www.maran-pro.com/img/screen.png"/>
	<meta itemprop="name" content="<?= GetMessage('PAGES_META_NAME') ?>"/>
	<meta itemprop="description" content="<?= GetMessage('PAGES_META_DESCRIPTION') ?>"/>
	<meta itemprop="image" content="https://www.maran-pro.com/img/screen.png"/>
	<?php if ($altUrl) : ?>
		<link rel="alternate" href="https://<?= $_SERVER['HTTP_HOST'].$curUrl ?>" hreflang="<?= SITE_CUR_LANG ?>">
		<link rel="alternate" href="https://<?= $_SERVER['HTTP_HOST'].$altUrl ?>" hreflang="<?= SITE_ALT_LANG ?>">
	<?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

	<meta name="WEB_FORM_MESSAGE_ID" content="<?= WEB_FORM_MESSAGE_ID ?>"/>
	<meta name="WEB_FORM_CONTACT_ID" content="<?= WEB_FORM_CONTACT_ID ?>"/>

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
</head>
<body class="body">
<div class="wrapper">
<?php $APPLICATION->IncludeFile('/include/counters2.php');?>
<?php $APPLICATION->ShowPanel() ?>
<?php $APPLICATION->IncludeFile('/include/header.php', ['curUrl' => $curUrl, 'altUrl' => $altUrl]); ?>
<main class="container">
<?php $APPLICATION->IncludeFile('/include/breadcrumbs.php'); ?>

		<?php $APPLICATION->IncludeComponent(
			"bitrix:main.include",
			"seo_img",
			array(
				"AREA_FILE_SHOW" => "page",
				"AREA_FILE_SUFFIX" => "top_image",
				"COMPONENT_TEMPLATE" => ".default",
				"EDIT_TEMPLATE" => "",
			),
			false
		); ?>
<!--		<div class="widget-title">-->
<!--				--><?php
//				$dat = $APPLICATION->GetCurDir();
//				$pattern = "/news\/.+/";
//
//				if (preg_match($pattern, $dat) == 0) { ?>
<!--                    <h1 class="title">-->
<!--                        --><?php
//					    $APPLICATION->ShowTitle(false);?>
<!--                    </h1>-->
<!--                    --><?php
//				} else { ?>
<!--                    <h2 class="title">-->
<!--                        --><?php
//                        echo '<a class="title" style="text-decoration: none" href="/' . SITE_CUR_LANG . '/news/">‹' . GetMessage('SITE_ALL_NEWS') . '</a>'; ?>
<!--                    </h2>-->
<!--                    --><?php
//				} ?>
<!--			<div class="line">&nbsp;</div>-->
<!--		</div>-->
		<?php $APPLICATION->IncludeComponent(
			"bitrix:main.include",
			"",
			array(
				"AREA_FILE_SHOW" => "page",
				"AREA_FILE_SUFFIX" => "page-nav",
				"COMPONENT_TEMPLATE" => ".default",
				"EDIT_TEMPLATE" => "",
			),
			false
		); ?>
		<?php $APPLICATION->IncludeComponent(
			"bitrix:main.include",
			"",
			array(
				"AREA_FILE_SHOW" => "page",
				"AREA_FILE_SUFFIX" => "intro",
				"COMPONENT_TEMPLATE" => ".default",
				"EDIT_TEMPLATE" => "",
			),
			false
		); ?>
		<?php $APPLICATION->IncludeComponent(
			"bitrix:main.include",
			"",
			array(
				"AREA_FILE_SHOW" => "page",
				"AREA_FILE_SUFFIX" => "personal",
				"COMPONENT_TEMPLATE" => ".default",
				"EDIT_TEMPLATE" => "",
			),
			false
		); ?>
		<?php
		$dat = $APPLICATION->GetCurDir();

		$patterns = [
			"/my_account/",
			"/order/",
			"/mein_profil/",
			"/bestellungen/",
			"/news/",
			"/cart/",
			"/reseller/",
            "/restaurant_equipment/",
		];

		$class = "page-text";

		foreach ($patterns as $pattern)
		{
			if (preg_match($pattern, $dat) == 1)
			{
				$class = "";
				break;
			}
		}
		?>
		<div class="<?= $class ?>">
