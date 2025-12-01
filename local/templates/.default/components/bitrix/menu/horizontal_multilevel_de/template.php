<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php
$bool = false;
$bool2 = false;
$count = 1;
$count_columns = 1;
$menu_class = 1;
$menu_img_1 = '<img src="/images/menu/menu-top-submenu-spares.jpg" alt="spares">';
$menu_img_2 = '<img src="/images/menu/menu-top-submenu-industrial.jpg" alt="industrial">';
$menu_img_3 = '<img src="/images/menu/menu-top-submenu-cook-chill.jpg" alt="cook-chill">';
$menu_img_4 = '<img src="/images/menu/menu-top-submenu-modular.jpg" alt="modular">';
$menu_img_5 = '<img src="/images/menu/menu-top-submenu-refrigeration.jpg" alt="refrigeration">';
$menu_img_6 = '<img src="/images/menu/menu-top-submenu-libero.jpg" alt="libero">';
$menu_img_7 = '<img src="/images/menu/menu-top-submenu-servery.jpg" alt="servery">';
$menu_img_8 = '<img src="/images/menu/menu-top-submenu-food-preparation.jpg" alt="food-preparation">';
$menu_img_9 = '<img src="/images/menu/menu-top-submenu-dishwashing.jpg" alt="dishwashing">';
$no_menu = 1;
?>
    <div class="header__nav-inner">
<?php foreach ($arResult as $arItem) {

    if ($arItem['DEPTH_LEVEL'] == 1) {

        switch (trim($arItem["TEXT"])) {
            case 'Großkochgeräte':
                $arItem["TEXT"] = 'Großkoch-<br>geräte';
                break;
            case 'Selbstbedienung':
                $arItem["TEXT"] = 'Selbst-<br>bedienung';
                break;
            case 'Speisenvorbereitung':
                $arItem["TEXT"] = 'Speisen-<br>vorbereitung';
                break;
        }

    }
    ?>
    <?php if ($arItem['DEPTH_LEVEL'] == 1 and $bool) {?>
        <?php if ($count != 8) {?>
<!--            </div>-->
            </ul>
        <?php }?>
        <!--menu_img begin-->
            <div class="header__nav-img" style="width:<?=$count_columns * 320?>px">
                <?php
                if ($menu_class == 1) {
                    echo $menu_img_1;
                } elseif ($menu_class == 2) {
                    echo $menu_img_2;
                } elseif ($menu_class == 3) {
                    echo $menu_img_3;
                } elseif ($menu_class == 4) {
                    echo $menu_img_4;
                } elseif ($menu_class == 5) {
                    echo $menu_img_5;
                } elseif ($menu_class == 6) {
                    echo $menu_img_6;
                } elseif ($menu_class == 7) {
                    echo $menu_img_7;
                } elseif($menu_class == 8) {
                    echo $menu_img_8;
                } elseif($menu_class == 9) {
                    echo $menu_img_9;
                }
                ?>
            </div>
        <!--menu_img end-->
        </div>
        <?php
        if ($count_columns == 1) {
            echo "<div class='col-md-3'></div><div class='col-md-3'></div>";
        } elseif ($count_columns == 2) {
            echo "<div class='col-md-3'></div>";
        }
        ?>
        <?php
        $bool = false;
        $count = 1;
        $menu_class++;
        $no_menu++;
        $count_columns = 1;
    }?>
    <?php
    if ($arItem['DEPTH_LEVEL'] == 1 and !$bool2 and $no_menu != 1) {?>
        </div>
        <?php
        $bool2 = true;
    }?>
    <?php
    if ($arItem['DEPTH_LEVEL'] == 1 and $no_menu != 10) {?>
        <div class="header__nav-item <?='menu_class'.$no_menu?>">
        <a class="header__nav-title" href="<?=$arItem["LINK"]?>">
            <?=$arItem["TEXT"]?>
        </a>
        <?php
        $bool2 = false;
    }?>
    <?php
if ($arItem['DEPTH_LEVEL'] == 2 and $no_menu != 10) {?>
    <?php
    if (!$bool) {?>
    <div class="header__nav-dropdown <?='menu_class'.$menu_class?>">
<!--        <div class="header__nav-list">-->
        <?php
        $bool = true;
    } ?>
    <?php
    if ($count == 1 || $count > 7) {?>
        <ul class="header__nav-list list">
    <?php }

    if ($count > 7) {?>
        <?php
        $count_columns++;
        $count = 1;
    }?>
            <li>
                <a class="header__nav-link" href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
            </li>
    <?php
    $count++;
    if ($count == 8) {?>
        </ul> <!--end count > 7 header__nav-list-->
    <?php }
}?>
    <?php
    if($arItem == end($arResult) and $no_menu != 10) {?>
        </div>
        <div class="col-md-3"></div>
        <div class="col-md-3  menu-top-submenu-img">
            <?=$menu_img_8?>
        </div>
        </div>
        </div>
        </div>
    <?php }?>
<?php } ?>
<div class="header__nav-item">
    <a class="header__nav-title" href="/de/electrolux/wascherei/">
        Wascherei
    </a>
    <div class="header__nav-dropdown menu_class1">
        <ul class="header__nav-list list">
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/waschmaschinen/"> Waschmaschinen </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/seitenlader/"> Seitenlader </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/barriere-waschmaschinen/"> Barriere Waschmaschinen </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/waschtrockner/"> Waschtrockner </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/trockner/"> Trockner </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/trockenschränke/"> Trockenschränke </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/mangeln/"> Mangeln </a>
            </li>
        </ul>
        <ul class="header__nav-list list">
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/mangelstraße/"> Mangelstraße </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/wäscheschleudern/"> Wäscheschleudern </a>
            </li>
            <li>
                <a class="header__nav-link" href="/de/electrolux/wascherei/finish-geräte/"> Finish-Geräte </a>
            </li>
        </ul>
        <div class="col-md-3"></div>
        <div class="header__nav-img" style="width: 640px">
            <img src="/images/menu/menu-top-submenu-laundry.jpg" alt="laundry">
        </div>
    </div>
</div>
</div>
