<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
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
?>
<section class="spares section --editor">
    <div class="wrap">
        <div class="widget-title">
            <h1 class="title">
                <?php
                $APPLICATION->ShowTitle(false);?>
            </h1>
            <div class="line">&nbsp;</div>
        </div>
        <div class="search-page">
            <form class="spares__form">
                <div class="_input">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:search.suggest.input",
                        "",
                        array(
                            "NAME" => "q",
                            "VALUE" => "",
                            "INPUT_SIZE" => 15,
                            "DROPDOWN_SIZE" => 10,
                        ),
                        $component, array("HIDE_ICONS" => "Y")
                    ); ?>
                </div>
                <div class="_submit">
                    <button class="spares__form-btn" type="submit" value="Search">
                        <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.2832 20.2859C4.76602 20.2859 0.228516 15.8 0.228516 10.2312C0.228516 4.71406 4.71445 0.176559 10.2832 0.176559C15.852 0.176559 20.3379 4.6625 20.3379 10.2312C20.2863 15.8 15.8004 20.2859 10.2832 20.2859ZM10.2832 1.67187C5.53945 1.67187 1.67227 5.53905 1.67227 10.2828C1.67227 15.0266 5.53945 18.8937 10.2832 18.8937C15.027 18.8937 18.8941 15.0266 18.8941 10.2828C18.8426 5.53905 14.9754 1.67187 10.2832 1.67187Z" fill="#E01A49"></path>
                            <path d="M23.6893 24.7719L16.6768 17.8109L17.8111 16.6766L24.7721 23.6891L23.6893 24.7719Z" fill="#E01A49"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <?if(is_object($arResult["NAV_RESULT"])):?>
                <div class="search-result-count"><?echo $arResult["NAV_RESULT"]->SelectedRowsCount()?> <?echo GetMessage("CT_BSP_FOUND")?></div>
            <?endif;?>


        <?if(isset($arResult["REQUEST"]["ORIGINAL_QUERY"])) : ?>
            <div class="search-language-guess">
                <?echo GetMessage("CT_BSP_KEYBOARD_WARNING", array("#query#"=>'<a href="'.$arResult["ORIGINAL_QUERY_URL"].'">'.$arResult["REQUEST"]["ORIGINAL_QUERY"].'</a>'))?>
            </div>
            <br>
        <? endif; ?>

            <div class="search-result">
            <?if($arResult["REQUEST"]["QUERY"] === false && $arResult["REQUEST"]["TAGS"] === false):?>
            <?elseif($arResult["ERROR_CODE"]!=0):?>
                <p><?=GetMessage("CT_BSP_ERROR")?></p>
                <?ShowError($arResult["ERROR_TEXT"]);?>
                <p><?=GetMessage("CT_BSP_CORRECT_AND_CONTINUE")?></p>
                <br /><br />
                <p><?=GetMessage("CT_BSP_SINTAX")?><br /><b><?=GetMessage("CT_BSP_LOGIC")?></b></p>

            <?elseif(count($arResult["SEARCH"])>0):?>
                <?if($arParams["DISPLAY_TOP_PAGER"] != "N") echo $arResult["NAV_STRING"]?>
                <?foreach($arResult["SEARCH"] as $arItem):?>
                    <div class="search-item">
                        <?php
        //				$ID = $arItem["ITEM_ID"];
        //				$IBLOCK_ID = SITE_ID === 's1' ? 4 : 5;
        //				$arFilter = array(
        //						"IBLOCK_ID" => $IBLOCK_ID ,
        //						"ID" => $ID
        //						);
        //				$res = CIBlockElement::GetList(array(), $arFilter);
        //				if ($ob = $res->GetNextElement())
        //				{
        //					$arFields = $ob->GetFields();
        //					$arProps = $ob->GetProperties();
        //				}

                        if (SITE_ID == 's1') {
                            $product = \CCatalogProduct::GetByIDEx($arItem["ITEM_ID"]);
                            if ($product) {
                                switch ($product['IBLOCK_ID']) {
                                    case 5:
                                        $title = $arItem["TITLE_FORMATED"];
                                        break;
                                    case 4:
        //                                if($product['PROPERTIES']['Alias']['VALUE'])
        //                                {
        //                                    $title = $product['PROPERTIES']['Marke']['VALUE'] . ' ' . $product['PROPERTIES']['Model']['VALUE'] . ' ' . $product['PROPERTIES']['title']['VALUE'] . ' (Code ' . $product["NAME"] . ', Alias ' . $product['PROPERTIES']['Alias']['VALUE'] . ')';
        //                                } else {
        //                                    $title = $product['PROPERTIES']['Marke']['VALUE'] . ' ' . $product['PROPERTIES']['Model']['VALUE'] . ' ' . $product['PROPERTIES']['title']['VALUE'] . ' (Code ' . $product["NAME"] . ')';
        //                                }
                                        $name = $product['PROPERTIES']['Marke']['VALUE'] . ' ' . $product['PROPERTIES']['Modell']['VALUE'] . ' ' . $product['PROPERTIES']['title']['VALUE'];
                                        $code = 'Code ' . $arItem["TITLE_FORMATED"];
                                        $title = "$name ($code)";
                                        break;
                                    case 9:
                                        $title = 'Electrolux Professional ' . $arItem["TITLE_FORMATED"];
                                        break;
                                    case 7:
                                        $title = 'Electrolux Professional Spare parts ' . $arItem["TITLE_FORMATED"];
                                        break;
                                    default:
                                        $title = 'Electrolux Professional ' . $arItem["TITLE_FORMATED"];
                                }
                                $arItem["TITLE_FORMATED"] = $title;
                            }
                        }
                        ?>
                        <h4>
                        <a href="<?echo $arItem["URL"]?>"><?=$arItem["TITLE_FORMATED"]?></a>
                        </h4>
                        <div class="search-preview"><?echo $arItem["BODY_FORMATED"]?></div>
                        <?if(
                            ($arParams["SHOW_ITEM_DATE_CHANGE"] != "N")
                            || ($arParams["SHOW_ITEM_PATH"] == "Y" && $arItem["CHAIN_PATH"])
                            || ($arParams["SHOW_ITEM_TAGS"] != "N" && !empty($arItem["TAGS"]))
                        ):?>
                        <div class="search-item-meta">
                            <?if (
                                $arParams["SHOW_RATING"] == "Y"
                                && strlen($arItem["RATING_TYPE_ID"]) > 0
                                && $arItem["RATING_ENTITY_ID"] > 0
                            ):?>
                            <div class="search-item-rate">
                            <?
                            $APPLICATION->IncludeComponent(
                                "bitrix:rating.vote", $arParams["RATING_TYPE"],
                                Array(
                                    "ENTITY_TYPE_ID" => $arItem["RATING_TYPE_ID"],
                                    "ENTITY_ID" => $arItem["RATING_ENTITY_ID"],
                                    "OWNER_ID" => $arItem["USER_ID"],
                                    "USER_VOTE" => $arItem["RATING_USER_VOTE_VALUE"],
                                    "USER_HAS_VOTED" => $arItem["RATING_USER_VOTE_VALUE"] == 0? 'N': 'Y',
                                    "TOTAL_VOTES" => $arItem["RATING_TOTAL_VOTES"],
                                    "TOTAL_POSITIVE_VOTES" => $arItem["RATING_TOTAL_POSITIVE_VOTES"],
                                    "TOTAL_NEGATIVE_VOTES" => $arItem["RATING_TOTAL_NEGATIVE_VOTES"],
                                    "TOTAL_VALUE" => $arItem["RATING_TOTAL_VALUE"],
                                    "PATH_TO_USER_PROFILE" => $arParams["~PATH_TO_USER_PROFILE"],
                                ),
                                $component,
                                array("HIDE_ICONS" => "Y")
                            );?>
                            </div>
                            <?endif;?>
                            <?if($arParams["SHOW_ITEM_TAGS"] != "N" && !empty($arItem["TAGS"])):?>
                                <div class="search-item-tags"><label><?echo GetMessage("CT_BSP_ITEM_TAGS")?>: </label><?
                                foreach ($arItem["TAGS"] as $tags):
                                    ?><a href="<?=$tags["URL"]?>"><?=$tags["TAG_NAME"]?></a> <?
                                endforeach;
                                ?></div>
                            <?endif;?>

                            <?if($arParams["SHOW_ITEM_DATE_CHANGE"] != "N"):?>
                                <div class="search-item-date"><label><?echo GetMessage("CT_BSP_DATE_CHANGE")?>: </label><span><?echo $arItem["DATE_CHANGE"]?></span></div>
                            <?endif;?>
                        </div>
                        <?endif?>
                    </div>
                <?endforeach;?>
                <?if($arParams["DISPLAY_BOTTOM_PAGER"] != "N") echo $arResult["NAV_STRING"]?>
                <?if($arParams["SHOW_ORDER_BY"] != "N"):?>
                    <div class="search-sorting"><label><?echo GetMessage("CT_BSP_ORDER")?>:</label>&nbsp;
                    <?if($arResult["REQUEST"]["HOW"]=="d"):?>
                        <a href="<?=$arResult["URL"]?>&amp;how=r"><?=GetMessage("CT_BSP_ORDER_BY_RANK")?></a>&nbsp;<b><?=GetMessage("CT_BSP_ORDER_BY_DATE")?></b>
                    <?else:?>
                        <b><?=GetMessage("CT_BSP_ORDER_BY_RANK")?></b>&nbsp;<a href="<?=$arResult["URL"]?>&amp;how=d"><?=GetMessage("CT_BSP_ORDER_BY_DATE")?></a>
                    <?endif;?>
                    </div>
                <?endif;?>
            <?else:?>
                <?ShowNote(GetMessage("CT_BSP_NOTHING_TO_FOUND"));?>
            <?endif;?>
            </div>
        </div>
    </div>
</section>