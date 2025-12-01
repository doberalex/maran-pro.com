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
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;

$this->setFrameMode(true);

// --- Noindex: скрываем пагинацию у запчастей ---
// Проверяем, есть ли параметр постраничной навигации типа PAGEN_1, PAGEN_2...
$isPagination = false;

foreach ($_GET as $key => $value) {
	if (strpos($key, 'PAGEN_') !== false && intval($value) > 1) {
		$isPagination = true;
		break;
	}
}

// Проверяем, что этот шаблон используется для раздела "Запчасти"
$isSparePartsSection = (
	isset($arParams["IBLOCK_ID"]) &&
	intval($arParams["IBLOCK_ID"]) === IBLOCK_ID_CATALOG_SPARE_PARTS
);

// Если это запчасти + пагинация = добавляем noindex
if ($isSparePartsSection && $isPagination) {
	global $APPLICATION;
	$APPLICATION->AddHeadString('<meta name="robots" content="noindex, nofollow">');
}

// Только для разделов запчастей
if ($isSparePartsSection) {
	
	// Получаем название раздела
	$sectionName = $arResult["SECTION"]["NAME"];
	
	// Формируем стандартный H1
	$h1 = "Electrolux Professional " . $sectionName;
	
	// Проверяем пагинацию
	$pageNumber = 1;
	foreach ($_GET as $key => $value) {
		if (strpos($key, 'PAGEN_') !== false) {
			$pageNumber = intval($value);
			break;
		}
	}
	
	// Если не первая страница — добавляем "– Page N"
	if ($pageNumber > 1) {
		$h1 .= " – Page " . $pageNumber;
	}
	
	// Устанавливаем H1
	$APPLICATION->SetTitle($h1);
}

if (!isset($arParams['FILTER_VIEW_MODE']) || (string)$arParams['FILTER_VIEW_MODE'] == '')
	$arParams['FILTER_VIEW_MODE'] = 'VERTICAL';
$arParams['USE_FILTER'] = (isset($arParams['USE_FILTER']) && $arParams['USE_FILTER'] == 'Y' ? 'Y' : 'N');

$isVerticalFilter = ('Y' == $arParams['USE_FILTER'] && $arParams["FILTER_VIEW_MODE"] == "VERTICAL");
$isSidebar = ($arParams["SIDEBAR_SECTION_SHOW"] == "Y" && isset($arParams["SIDEBAR_PATH"]) && !empty($arParams["SIDEBAR_PATH"]));
$isFilter = ($arParams['USE_FILTER'] == 'Y');

if ($isFilter)
{
	$arFilter = array(
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"ACTIVE" => "Y",
		"GLOBAL_ACTIVE" => "Y",
	);
	if (0 < intval($arResult["VARIABLES"]["SECTION_ID"]))
	{
		$arFilter["ID"] = $arResult["VARIABLES"]["SECTION_ID"];
	}
	elseif ('' != $arResult["VARIABLES"]["SECTION_CODE"])
	{
		$arFilter["=CODE"] = $arResult["VARIABLES"]["SECTION_CODE"];
	}

	$obCache = new CPHPCache();
	if ($obCache->InitCache(36000, serialize($arFilter), "/iblock/catalog"))
	{
		$arCurSection = $obCache->GetVars();
	}
	elseif ($obCache->StartDataCache())
	{
		$arCurSection = array();
		if (Loader::includeModule("iblock"))
		{
			$dbRes = CIBlockSection::GetList(array(), $arFilter, false, array("ID"));

			if(defined("BX_COMP_MANAGED_CACHE"))
			{
				global $CACHE_MANAGER;
				$CACHE_MANAGER->StartTagCache("/iblock/catalog");

				if ($arCurSection = $dbRes->Fetch())
				{
					$CACHE_MANAGER->RegisterTag("iblock_id_".$arParams["IBLOCK_ID"]);
				}
				$CACHE_MANAGER->EndTagCache();
			}
			else
			{
				if(!$arCurSection = $dbRes->Fetch())
					$arCurSection = array();
			}
		}
		$obCache->EndDataCache($arCurSection);
	}
	if (!isset($arCurSection))
	{
		$arCurSection = array();
	}
}

session_start();

if (isset($_GET['sort'])) {
	$_SESSION['sort_order'] = $_GET['sort'];
}

switch ($_SESSION['sort_order']) {
	case 'price_asc':
		$arParams["ELEMENT_SORT_ORDER2"] = 'asc';
		break;
	case 'price_desc':
		$arParams["ELEMENT_SORT_ORDER2"] = 'desc';
		break;
	case 'desc':
		$arParams["ELEMENT_SORT_ORDER"] = 'desc';
		break;
	case 'asc':
		$arParams["ELEMENT_SORT_ORDER"] = 'asc';
	break;
}

if ($isVerticalFilter) {
	include($_SERVER["DOCUMENT_ROOT"] . "/" . $this->GetFolder() . "/section_vertical.php");
} else {
	include($_SERVER["DOCUMENT_ROOT"] . "/" . $this->GetFolder() . "/section_horizontal.php");
}
?>
