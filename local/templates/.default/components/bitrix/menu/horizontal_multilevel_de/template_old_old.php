<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php
	$bool = false;
	$bool2 = false;
	$count = 1;
	$count_columns = 1;
	$menu_class = 1;
	$menu_img_1 = '<img src="/menu_img/menu-top-submenu-img-1.jpg" alt="submenu-img-1">';
	$menu_img_2 = '<img src="/menu_img/Heißluftdämpfer.png" alt="Heißluftdämpfer">';
	$menu_img_3 = '<img src="/menu_img/Kochblöcke.jpg" alt="Kochblöcke">';
	$menu_img_4 = '<img src="/menu_img/menu-top-submenu-img-2.jpg" alt="submenu-img-2">';
	$menu_img_5 = '<img src="/menu_img/Libero_Line_Tischgeräte.jpg" alt="Libero_Line_Tischgeräte">';
	$menu_img_6 = '<img src="/menu_img/menu-top-submenu-img-4.jpg" alt="submenu-img-4">';
	$menu_img_7 = '<img src="/menu_img/menu-top-submenu-img-5.jpg" alt="submenu-img-5">';
	$menu_img_8 = '<img src="/menu_img/menu-top-submenu-img-3.jpg" alt="submenu-img-3">';
	$no_menu = 1;
?>
<ul class="menu-top">
<?php foreach($arResult as $arItem): ?>
<?php if($arItem['DEPTH_LEVEL']==1 and $bool): ?>
</ul></div>
<?php
if ($count_columns==1) {
echo "<div class='col-md-3'></div><div class='col-md-3'></div>";
}elseif ($count_columns==2) {
echo "<div class='col-md-3'></div>";
}
?>
<!--menu_img begin-->
<div class="col-md-3  menu-top-submenu-img">
<?php
if($menu_class==1) {
echo $menu_img_1;
}elseif ($menu_class==2) {
echo $menu_img_2;
}elseif ($menu_class==3) {
echo $menu_img_3;
}elseif ($menu_class==4) {
echo $menu_img_4;
}elseif ($menu_class==5) {
echo $menu_img_5;
}elseif ($menu_class==6) {
echo $menu_img_6;
}elseif ($menu_class==7) {
echo $menu_img_7;
}elseif($menu_class==8) {
echo $menu_img_8;
}
?>
</div>
<!--menu_img end-->
</div></div>
<?php $bool = false; $count = 1; $menu_class++; $no_menu++; $count_columns = 1; endif; ?>
<?php if($arItem['DEPTH_LEVEL']==1 and !$bool2 and $no_menu!=1):?>
</li>
<?php $bool2 = true; endif; ?>
<?php if($arItem['DEPTH_LEVEL']==1 and $no_menu!=9): ?>
<li class="<?='menu_class'.$no_menu?>"><a class="menu_top_link" href="<?=$arItem["LINK"]?>"><span><?=$arItem["TEXT"]?></span></a>
<?php $bool2 = false; endif; ?>
<?php if($arItem['DEPTH_LEVEL']==2 and $no_menu!=9): ?>
<?php if(!$bool): ?>
<div class="menu-top-submenu <?='menu_class'.$menu_class?>">
<div class="row">
<div class="col-md-3">
<ul class="menu-top-submenu-list list">
<?php $bool = true; endif; ?>
<?php if($count>6): ?>
</ul></div><div class="col-md-3"><ul class="menu-top-submenu-list list">
<?php $count_columns++; $count = 1; endif; ?>
<li><a href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a></li>
<?php $count++; endif; ?>
<?php if($arItem==end($arResult) and $no_menu!=9): ?>
</ul></div>
<div class="col-md-3"></div>
<div class="col-md-3  menu-top-submenu-img">
<?=$menu_img_8?>
</div>
</div></div></li>
<?php endif; ?>
<?php endforeach; ?>
<li><a href="/de/electrolux/wascherei/"><span>Wascherei</span></a>
<div class="menu-top-submenu menu_class1">
<div class="row">
<div class="col-md-3">
<ul class="menu-top-submenu-list list">
<li>
<a href="/de/electrolux/wascherei/waschmaschinen/"> Waschmaschinen </a>
</li>
<li>
<a href="/de/electrolux/wascherei/seitenlader/"> Seitenlader </a>
</li>
<li>
<a href="/de/electrolux/wascherei/barriere-waschmaschinen/"> Barriere Waschmaschinen </a>
</li>
<li>
<a href="/de/electrolux/wascherei/waschtrockner/"> Waschtrockner </a>
</li>
<li>
<a href="/de/electrolux/wascherei/trockner/"> Trockner </a>
</li>
</ul>
</div>
<div class="col-md-3">
<ul class="menu-top-submenu-list list">
<li>
<a href="/de/electrolux/wascherei/trockenschränke/"> Trockenschränke </a>
</li>
<li>
<a href="/de/electrolux/wascherei/mangeln/"> Mangeln </a>
</li>
<li>
<a href="/de/electrolux/wascherei/mangelstraße/"> Mangelstraße </a>
</li>
<li>
<a href="/de/electrolux/wascherei/wäscheschleudern/"> Wäscheschleudern </a>
</li>
<li>
<a href="/de/electrolux/wascherei/finish-geräte/"> Finish-Geräte </a>
</li>
</ul>
</div>
<div class="col-md-3"></div>
<div class="col-md-3 menu-top-submenu-img">
<img src="/menu_img/menu-top-submenu-laundry.jpg" alt="" />
</div>
</div>
</li>
</ul>
