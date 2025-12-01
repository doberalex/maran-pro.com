<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

$isMobile = CLightHTMLEditor::IsMobileDevice();
$this->setFrameMode(true);

$arViewModeList = $arResult['VIEW_MODE_LIST'];

$arViewStyles = array(
	'LIST' => array(
		'CONT' => 'bx_sitemap',
		'TITLE' => 'bx_sitemap_title',
		'LIST' => 'bx_sitemap_ul',
	),
	'LINE' => array(
		'CONT' => 'bx_catalog_line',
		'TITLE' => 'bx_catalog_line_category_title',
		'LIST' => 'bx_catalog_line_ul',
		'EMPTY_IMG' => $this->GetFolder().'/images/line-empty.png'
	),
	'TEXT' => array(
		'CONT' => 'bx_catalog_text',
		'TITLE' => 'bx_catalog_text_category_title',
		'LIST' => 'bx_catalog_text_ul'
	),
	'TILE' => array(
		'CONT' => 'bx_catalog_tile',
		'TITLE' => 'bx_catalog_tile_category_title',
		'LIST' => 'bx_catalog_tile_ul',
		'EMPTY_IMG' => $this->GetFolder().'/images/tile-empty.png'
	)
);
$arCurView = $arViewStyles[$arParams['VIEW_MODE']];

$strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
$strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
$arSectionDeleteParams = array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM'));

$arCatalogIBlock =  GetIBlock($arParams['IBLOCK_ID']);
$catalogName = $arCatalogIBlock['NAME'];
$catalogDesc = $arCatalogIBlock['DESCRIPTION'];
$catalogPicture = $arCatalogIBlock['PICTURE'];
$bool = true;
$bool2 = true;
$count = 1;

$tmpStr = "";
if($catalogDesc)
{
    $tmpStr = explode('<!--aftertext-->', $catalogDesc);
}

if ('Y' == $arParams['SHOW_PARENT_NAME'] && 0 < $arResult['SECTION']['ID'])
{
	$this->AddEditAction($arResult['SECTION']['ID'], $arResult['SECTION']['EDIT_LINK'], $strSectionEdit);
	$this->AddDeleteAction($arResult['SECTION']['ID'], $arResult['SECTION']['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);
}
if (0 < $arResult["SECTIONS_COUNT"])
{
	switch ($arParams['VIEW_MODE'])
	{
		case 'LINE':
			foreach ($arResult['SECTIONS'] as &$arSection)
			{
				$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
				$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

				if (false === $arSection['PICTURE'])
					$arSection['PICTURE'] = array(
						'SRC' => $arCurView['EMPTY_IMG'],
						'ALT' => (
							'' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
							? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
							: $arSection["NAME"]
						),
						'TITLE' => (
							'' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
							? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
							: $arSection["NAME"]
						)
					);
				?><li id="<? echo $this->GetEditAreaId($arSection['ID']); ?>">
				<a
					href="<? echo $arSection['SECTION_PAGE_URL']; ?>"
					class="bx_catalog_line_img"
					style="background-image: url('<? echo $arSection['PICTURE']['SRC']; ?>');"
					title="<? echo $arSection['PICTURE']['TITLE']; ?>"
				></a>
				<h2 class="bx_catalog_line_title"><a href="<? echo $arSection['SECTION_PAGE_URL']; ?>"><? echo $arSection['NAME']; ?></a><?
				if ($arParams["COUNT_ELEMENTS"])
				{
					?> <span>(<? echo $arSection['ELEMENT_CNT']; ?>)</span><?
				}
				?></h2><?
				if ('' != $arSection['DESCRIPTION'])
				{
					?><p class="bx_catalog_line_description"><? echo $arSection['DESCRIPTION']; ?></p><?
				}
				?><div style="clear: both;"></div>
				</li><?
			}
			unset($arSection);
			break;
		case 'TEXT':
			foreach ($arResult['SECTIONS'] as &$arSection)
			{
				$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
				$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

				?><li id="<? echo $this->GetEditAreaId($arSection['ID']); ?>"><h2 class="bx_catalog_text_title"><a href="<? echo $arSection['SECTION_PAGE_URL']; ?>"><? echo $arSection['NAME']; ?></a><?
				if ($arParams["COUNT_ELEMENTS"])
				{
					?> <span>(<? echo $arSection['ELEMENT_CNT']; ?>)</span><?
				}
				?></h2></li><?
			}
			unset($arSection);
			break;
		case 'TILE':
			foreach ($arResult['SECTIONS'] as &$arSection)
			{
				$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
				$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

				if (false === $arSection['PICTURE'])
					$arSection['PICTURE'] = array(
						'SRC' => $arCurView['EMPTY_IMG'],
						'ALT' => (
							'' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
							? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
							: $arSection["NAME"]
						),
						'TITLE' => (
							'' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
							? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
							: $arSection["NAME"]
						)
					);
				?><li id="<? echo $this->GetEditAreaId($arSection['ID']); ?>">
				<a
					href="<? echo $arSection['SECTION_PAGE_URL']; ?>"
					class="bx_catalog_tile_img"
					style="background-image:url('<? echo $arSection['PICTURE']['SRC']; ?>');"
					title="<? echo $arSection['PICTURE']['TITLE']; ?>"
					> </a><?
				if ('Y' != $arParams['HIDE_SECTION_NAME'])
				{
					?><h2 class="bx_catalog_tile_title"><a href="<? echo $arSection['SECTION_PAGE_URL']; ?>"><? echo $arSection['NAME']; ?></a><?
					if ($arParams["COUNT_ELEMENTS"])
					{
						?> <span>(<? echo $arSection['ELEMENT_CNT']; ?>)</span><?
					}
				?></h2><?
				}
				?></li><?
			}
			unset($arSection);
			break;
		case 'LIST':
			?>
				<!--Корень begin-->
<?php
if ($arResult["SECTION"]["DEPTH_LEVEL"] == 0) { ?>
<section class="article section --editor">
    <div class="wrap">
        <div class="article__inner">
            <?php
            if (!$isMobile) { ?>
                <div class="article__img">
                    <? //=CFile::ShowImage($catalogPicture);?>
                    <?php
                    $file = CFile::ResizeImageGet($catalogPicture, array('width'=>960, 'height'=>480), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                    $style = '';
                    if ($file['width'] > 650) {
                        $style = 'style="right:0"';
                    }
                    if ($file['width'] == 960) {
                        $style = 'style="right:0; width: 50vw"';
                    }
                    $img = '<img src="' . $file['src'] . '" ' . $style . '/>';
                    echo $img;?>
                </div>
                <?php
            } ?>
            <div class="article__info">
                <h1><strong>Electrolux Professional</strong> <?=$catalogName?></h1>
                <?php
                if ($isMobile) { ?>
                    <div class="article__img">
                        <? //=CFile::ShowImage($catalogPicture);?>
                        <?php
                        $file = CFile::ResizeImageGet($catalogPicture, array('width'=>960, 'height'=>480), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                        $style = '';
                        if ($file['width'] > 650) {
                            $style = 'style="right:0"';
                        }
                        $img = '<img src="' . $file['src'] . '" ' . $style . '/>';
                        echo $img;?>
                    </div>
                    <?php
                } ?>
                <?/*=$catalogDesc */echo $tmpStr[0];?>
            </div>
        </div>
    </div>
</section>
<section class="refrigerators section">
    <div class="wrap">
        <div class="refrigerators__inner">
<!--            <div class="catalog-row row">-->
            <!-- 1 row-->
            <?php
            $bool3 = false;
            foreach ($arResult['SECTIONS'] as &$arSection) { ?>

                <?php
                if ($arSection['RELATIVE_DEPTH_LEVEL'] == 1) { ?>

                    <?php if (!$bool2) { ?>
            <!--end refrigerators__dropdown-->
                        </ul>
                    <?php
                        $bool2=true;
                    };
                    ?>
                    <?php if(!$bool) { ?>
                        </div>
                    <?php
                    };
                    ?>
                    <?php if (($catalog%2) == 0) { ?>
<!--                        </div>-->
                        <!-- end 1 row-->
<!--                        <div class="catalog-row row">-->
                        <!-- 2 row-->
                    <?php }; ?>
                    <div class="refrigerators__item">
                        <div class="refrigerators__header">
                            <div class="refrigerators__left">
                                <div class="refrigerators__img">
                                    <a href="<?= $arSection["SECTION_PAGE_URL"] ?>">
                                    <?php
                                    $file = CFile::ResizeImageGet($arSection['PICTURE'], array('width'=>95, 'height'=>48), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                                    $img = '<img src="'.$file['src'].'"/>';
                                    echo $img;
                                    ?>
                                    </a>
                                </div>
                                <a class="refrigerators__title" href="<?= $arSection["SECTION_PAGE_URL"] ?>">
                                    <?=$arSection["NAME"]?>
                                </a>
                            </div>
                            <div class="refrigerators__right">
                                <div class="refrigerators__total"><?=$arSection["ELEMENT_CNT"]?></div>
                                <div class="refrigerators__arrow">
                                    <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14.7422 6.75742L14.025 6.11037L7.37109 12.6496L0.717187 6.11037L-1.3081e-07 6.75742L7.37109 14L14.7422 6.75742ZM7.37109 7.97963L-5.79742e-07 0.73705L0.717187 0.0900001L7.37109 6.62926L14.025 0.0899995L14.7422 0.737049L7.37109 7.97963Z" fill="#E01A49" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                <?php
                    $catalog++;
                    $bool = false;
                };
                ?>
                <?php
                if ($arSection['RELATIVE_DEPTH_LEVEL'] == 2) {
                    $bool3 = true;?>
                    <?php
                    if ($bool2) { ?>
                        <ul class="refrigerators__dropdown">
                    <?php
                        $bool2 = false;
                    };
                    ?>
                            <li>
                        <a class="refrigerators__link" href="<?php echo $arSection["SECTION_PAGE_URL"]; ?>">
                            <span><?=$arSection["NAME"]?></span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                            </li>
                <?php
                };
                ?>
            <?php
            };
            ?>
            <?php
            if ($bool3) { ?>
<!--end refrigerators__dropdown-->
                </ul>
            <?php
            };
            ?>
                </div>
<!--            </div>-->
            <!-- end 2 row-->
            <div class="refrigerators__item">
                <div class="refrigerators__header">
                    <div class="refrigerators__left">
                        <div class="refrigerators__img">
                            <a href="/en/electrolux/laundry/">
                                <img src="/images/laundry.jpg" alt="Laundry">
                            </a>
                        </div>
                        <a class="refrigerators__title" href="/en/electrolux/laundry/">Laundry</a>
                    </div>
                    <div class="refrigerators__right">
                        <div class="refrigerators__total">671</div>
                        <div class="refrigerators__arrow">
                            <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14.7422 6.75742L14.025 6.11037L7.37109 12.6496L0.717187 6.11037L-1.3081e-07 6.75742L7.37109 14L14.7422 6.75742ZM7.37109 7.97963L-5.79742e-07 0.73705L0.717187 0.0900001L7.37109 6.62926L14.025 0.0899995L14.7422 0.737049L7.37109 7.97963Z" fill="#E01A49" />
                            </svg>
                        </div>
                    </div>
                </div>
                <ul class="refrigerators__dropdown">
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/front-load-washers/">
                            <span>Front Load Washers</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/side-load-barrier-washers/">
                            <span>Side Load Barrier Washers</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/side-load-washers/">
                            <span>Side Load Washers</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/tumble-dryers/">
                            <span>Tumble dryers</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/drying-cabinets/">
                            <span>Drying Cabinets</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/ironers/">
                            <span>Ironers</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/ironing-lane/">
                            <span>Ironing Lane</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/hydro-extractors/">
                            <span>Hydro extractors</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/finishing-equipment/">
                            <span>Finishing Equipment</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="refrigerators__link" href="/en/electrolux/laundry/wash-dry/">
                            <span>Wash & Dry</span>
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php };?>
<!--Корень end-->
<!--Промежуточная категория begin-->
<?php
if ($arResult["SECTION"]["DEPTH_LEVEL"] != 0 and $arResult['SECTIONS_COUNT'] != 0) { ?>
    <section class="article section --editor">
        <div class="wrap">
            <div class="article__inner">
                <?php
                if (!$isMobile) { ?>
                    <div class="article__img">
                        <?php
                        $file = CFile::ResizeImageGet($arResult['SECTION']["PICTURE"], array('width'=>960, 'height'=>480), BX_RESIZE_IMAGE_PROPORTIONAL, true);
    //                    $img = '<img src="'.$file['src'].'" width="'.$file['width'].'" height="'.$file['height'].'" />';
                        $style = '';
                        if ($file['width'] > 650) {
                            $style = 'style="right:0"';
                        }
                        if ($file['width'] == 960) {
                            $style = 'style="right:0; width: 50vw"';
                        }
                        $img = '<img src="' . $file['src'] . '" ' . $style . '/>';
                        echo $img;
                        ?>
                    </div>
                    <?php
                } ?>

                <div class="article__info">
                    <h1>
                        <?php
                            if($arResult['SECTION']["IPROPERTY_VALUES"]["SECTION_META_TITLE"]) {
                                echo $arResult['SECTION']["IPROPERTY_VALUES"]["SECTION_META_TITLE"];
                            } else {
                                echo "Electrolux Professional ".$arResult['SECTION']['NAME'];
                            }
                        ?>
                    </h1>
                    <?php
                    if ($isMobile) { ?>
                        <div class="article__img ">
                            <?php
                            $file = CFile::ResizeImageGet($arResult['SECTION']["PICTURE"], array('width'=>960, 'height'=>480), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                            //                    $img = '<img src="'.$file['src'].'" width="'.$file['width'].'" height="'.$file['height'].'" />';
                            $style = '';
                            if ($file['width'] > 650) {
                                $style = 'style="right:0"';
                            }
                            $img = '<img src="' . $file['src'] . '" ' . $style . '/>';
                            echo $img;
                            ?>
                        </div>
                        <?php
                    } ?>
                    <?php
                        $tmpStr = "";
                        if ($arResult['SECTION']['DESCRIPTION']) {
                            $tmpStr = explode('<!--aftertext-->', $arResult['SECTION']['DESCRIPTION']);
                            echo $tmpStr[0];
                        };
                    ?>
                </div>
            </div>
        </div>
    </section>
    <section class="refrigerators section">
        <div class="wrap">
            <div class="refrigerators__inner">
<!--                <div class="catalog-row row">-->
                <?php foreach ($arResult['SECTIONS'] as &$arSection) { ?>
                    <?php
                    if ($arSection['RELATIVE_DEPTH_LEVEL'] == 1) {
                        if ($arSection['PICTURE'])	{
                            $file = CFile::ResizeImageGet($arSection['PICTURE'], array('width'=>95, 'height'=>48), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                            $img = '<img src="'.$file['src'].'"/>';
                        } else	{
                            $img = "<img src='/img/sorry_big_".SITE_CUR_LANG.".gif'>";
                        }
                        ?>
                        <?php
                        if (!$bool2) { ?>
                <!--end refrigerators__dropdown-->
                            </ul>
                        <?php
                        $bool2 = true;
                        };
                        if (!$bool) { ?>
                            </div>
                        <?php
                        };
                        if (($catalog%2) == 0) { ?>
<!--                            </div>-->
<!--                            <div class="catalog-row row">-->
                        <?php };?>
                        <div class="refrigerators__item">
                            <div class="refrigerators__header">
                                <div class="refrigerators__left">
                                    <div class="refrigerators__img">
                                        <a href="<?= $arSection["SECTION_PAGE_URL"] ?>"><?= $img ?></a>
                                    </div>
                                    <div class="refrigerators__title">
                                        <a href="<?= $arSection["SECTION_PAGE_URL"] ?>">
                                            <?=$arSection["NAME"]?>
                                        </a>
                                    </div>
                                </div>
                                <div class="refrigerators__right">
                                    <div class="refrigerators__total"><?=$arSection["ELEMENT_CNT"]?></div>
                                    <div class="refrigerators__arrow">
                                        <?php if($arSection['COUNT_SUBSECTIONS'] > 0) { ?>
                                            <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M14.7422 6.75742L14.025 6.11037L7.37109 12.6496L0.717187 6.11037L-1.3081e-07 6.75742L7.37109 14L14.7422 6.75742ZM7.37109 7.97963L-5.79742e-07 0.73705L0.717187 0.0900001L7.37109 6.62926L14.025 0.0899995L14.7422 0.737049L7.37109 7.97963Z" fill="#E01A49" />
                                            </svg>
                                        <?php }; ?>
                                    </div>
                                </div>
                            </div>
                        <?php
                        $catalog++;
                        $bool = false;
                    };?>

                    <?php
                    if ($arSection['RELATIVE_DEPTH_LEVEL']==2) { ?>
                        <?php
                        if ($bool2) { ?>
                            <ul class="refrigerators__dropdown">
                        <?php
                            $bool2 = false;
                        };?>
                                <li>
                            <a class="refrigerators__link" href="<?php echo $arSection["SECTION_PAGE_URL"]; ?>">
                                <span><?=$arSection["NAME"]?></span>
                                <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.16797 -0.00390684L6.56152 0.628906L12.6904 6.5L6.56152 12.3711L7.16797 13.0039L13.9561 6.5L7.16797 -0.00390684ZM8.31348 6.5L1.52539 13.0039L0.918945 12.3711L7.04785 6.5L0.918946 0.628905L1.52539 -0.00390734L8.31348 6.5Z" fill="#E01A49" />
                                </svg>
                            </a>
                                </li>
                        <?php
                    };?>
                <?php }; ?>
            <!--end refrigerators__dropdown-->
                </ul>
            </div>
        </div>
        <!--end section-->
    </section>
    <?php
};?>
<!--Промежуточная категория end-->
<!--Конечная категория begin-->
<?php if ($arResult['SECTIONS_COUNT']==0): ?>
	<h1 class="catalog-title">Electrolux Professional
		<?
			if($arResult['SECTION']["IPROPERTY_VALUES"]["SECTION_META_TITLE"]) {
				echo $arResult['SECTION']["IPROPERTY_VALUES"]["SECTION_META_TITLE"];
			} else {
				echo $arResult['SECTION']['NAME'];
			}
		?>
	</h1>
<?php endif; ?>
<!--Конечная категория end-->
<?php
	}
	echo ('LINE' != $arParams['VIEW_MODE'] ? '<div style="clear: both;"></div>' : '');
}
if ($tmpStr[1])
{
	echo "<section class='section --editor'><div class='wrap'>$tmpStr[1]</div></section>";
}
?>
