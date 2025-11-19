<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
$this->setFrameMode(true);
$mounthArr = [
        'Jan' => 'Jan',
        'Feb' => 'Feb',
        'Mar' => 'Mrz',
        'Apr' => 'Apr',
        'May' => 'Mai',
        'Jun' => 'Juni',
        'Jul' => 'Juli',
        'Aug' => 'Aug',
        'Sep' => 'Sept',
        'Oct' => 'Okt',
        'Nov' => 'Nov',
        'Dec' => 'Dez',
    ];
$mounth = '';
?>

	<?php foreach($arResult["ITEMS"] as $arItem):?>
		<?php
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        $date = new DateTime($arItem["DISPLAY_ACTIVE_FROM"]);

        if (SITE_ID == 's1') {
            $mounth = $mounthArr[$date->format('M')];
        } else {
            $mounth = $date->format('M');
        }
		?>
        <a href="<?php echo $arItem["DETAIL_PAGE_URL"]?>" class="news__item">
            <div class="news__date">
                <div class="news__day"><?=$date->format('d');?></div>
                <div class="news__mounth"><?=$mounth;?></div>
            </div>
            <div class="news__text">
                <?php echo $arItem["NAME"]?>
                <span>
                <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                          d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z"
                          fill="#E01A49" stroke="#E01A49" stroke-width="0.5"/>
                </svg>
              </span>
            </div>
        </a>
	<?php endforeach;?>


