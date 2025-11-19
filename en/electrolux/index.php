<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
?><?$APPLICATION->IncludeComponent(
	"bitrix:catalog",
	"elux_catalog",
	array(
		"CATALOG_TYPE" => "products_en",
		"IBLOCK_ID" => "5",
		"BASKET_URL" => "/en/cart/",
		"LIST_PROPERTY_CODE" => array(0=>"",1=>"UF_DESC",2=>"",),
		"MESS_BTN_ADD_TO_BASKET" => "Add to cart",
		"SEF_FOLDER" => "/en/electrolux/",
		"COMPONENT_TEMPLATE" => "catalog_en",
		"SEF_URL_TEMPLATES" => array(
			"sections" => "",
			"section" => "#SECTION_CODE_PATH#/",
			"element" => "#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
			"compare" => "compare.php?action=#ACTION_CODE#",
			"smart_filter" => "#SECTION_ID#/filter/#SMART_FILTER_PATH#/apply/",
		),
		"VARIABLE_ALIASES" => array(
			"compare" => array(
				"ACTION_CODE" => "action",
			),
		),
		"COMPATIBLE_MODE" => "Y",
		"ACTION_VARIABLE" => "action",
		"ADD_ELEMENT_CHAIN" => "Y",
		"ADD_PICT_PROP" => "-",
		"ADD_PROPERTIES_TO_BASKET" => "Y",
		"ADD_SECTIONS_CHAIN" => "Y",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"BIG_DATA_RCM_TYPE" => "bestsell",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "N",
		"COMMON_ADD_TO_BASKET_ACTION" => "",
		"COMMON_SHOW_CLOSE_POPUP" => "Y",
		"CONVERT_CURRENCY" => "N",
		"DETAIL_ADD_DETAIL_TO_SLIDER" => "N",
		"DETAIL_ADD_TO_BASKET_ACTION" => array(0=>"ADD",),
		"DETAIL_BACKGROUND_IMAGE" => "-",
		"DETAIL_BRAND_USE" => "N",
		"DETAIL_BROWSER_TITLE" => "-",
		"DETAIL_CHECK_SECTION_ID_VARIABLE" => "N",
		"DETAIL_DETAIL_PICTURE_MODE" => "IMG",
		"DETAIL_DISPLAY_NAME" => "Y",
		"DETAIL_DISPLAY_PREVIEW_TEXT_MODE" => "E",
		"DETAIL_META_DESCRIPTION" => "-",
		"DETAIL_META_KEYWORDS" => "-",
		"DETAIL_PROPERTY_CODE" => array(0=>"",1=>"",),
		"DETAIL_SET_CANONICAL_URL" => "N",
		"DETAIL_SHOW_BASIS_PRICE" => "Y",
		"DETAIL_SHOW_MAX_QUANTITY" => "N",
		"DETAIL_USE_COMMENTS" => "N",
		"DETAIL_USE_VOTE_RATING" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"ELEMENT_SORT_FIELD" => "SORT",
		"ELEMENT_SORT_FIELD2" => "catalog_PRICE_1",
		"ELEMENT_SORT_ORDER" => "asc",
		"ELEMENT_SORT_ORDER2" => "asc",
		"FILTER_VIEW_MODE" => "VERTICAL",
		"HIDE_NOT_AVAILABLE" => "N",
		"IBLOCK_TYPE" => "catalog",
		"INCLUDE_SUBSECTIONS" => "N",
		"LABEL_PROP" => "-",
		"LINE_ELEMENT_COUNT" => "3",
		"LINK_ELEMENTS_URL" => "link.php?PARENT_ELEMENT_ID=#ELEMENT_ID#",
		"LINK_IBLOCK_ID" => "",
		"LINK_IBLOCK_TYPE" => "",
		"LINK_PROPERTY_SID" => "",
		"LIST_BROWSER_TITLE" => "-",
		"LIST_META_DESCRIPTION" => "-",
		"LIST_META_KEYWORDS" => "-",
		"MESSAGE_404" => "",
		"MESS_BTN_BUY" => "Купить",
		"MESS_BTN_COMPARE" => "Сравнение",
		"MESS_BTN_DETAIL" => "Подробнее",
		"MESS_NOT_AVAILABLE" => "Нет в наличии",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => "navigation",
		"PAGER_TITLE" => "Товары",
		"PAGE_ELEMENT_COUNT" => "10",
		"PARTIAL_PRODUCT_PROPERTIES" => "N",
		"PRICE_CODE" => array(0=>"BASE",),
		"PRICE_VAT_INCLUDE" => "Y",
		"PRICE_VAT_SHOW_VALUE" => "N",
		"PRODUCT_ID_VARIABLE" => "id",
		"PRODUCT_PROPERTIES" => array(),
		"PRODUCT_PROPS_VARIABLE" => "prop",
		"PRODUCT_QUANTITY_VARIABLE" => "",
		"SECTIONS_HIDE_SECTION_NAME" => "N",
		"SECTIONS_SHOW_PARENT_NAME" => "Y",
		"SECTIONS_VIEW_MODE" => "LIST",
		"SECTION_ADD_TO_BASKET_ACTION" => "ADD",
		"SECTION_BACKGROUND_IMAGE" => "-",
		"SECTION_COUNT_ELEMENTS" => "Y",
		"SECTION_ID_VARIABLE" => "SECTION_ID",
		"SECTION_TOP_DEPTH" => "2",
		"SEF_MODE" => "Y",
		"SET_LAST_MODIFIED" => "N",
		"SET_STATUS_404" => "Y",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SHOW_DEACTIVATED" => "N",
		"SHOW_DISCOUNT_PERCENT" => "Y",
		"SHOW_OLD_PRICE" => "Y",
		"SHOW_PRICE_COUNT" => "1",
		"SHOW_TOP_ELEMENTS" => "N",
		"SIDEBAR_DETAIL_SHOW" => "Y",
		"SIDEBAR_PATH" => "",
		"SIDEBAR_SECTION_SHOW" => "Y",
		"TEMPLATE_THEME" => "",
		"TOP_ADD_TO_BASKET_ACTION" => "ADD",
		"TOP_ELEMENT_COUNT" => "9",
		"TOP_ELEMENT_SORT_FIELD" => "sort",
		"TOP_ELEMENT_SORT_FIELD2" => "id",
		"TOP_ELEMENT_SORT_ORDER" => "asc",
		"TOP_ELEMENT_SORT_ORDER2" => "desc",
		"TOP_LINE_ELEMENT_COUNT" => "3",
		"TOP_PROPERTY_CODE" => "",
		"TOP_VIEW_MODE" => "SECTION",
		"USE_ALSO_BUY" => "N",
		"USE_BIG_DATA" => "N",
		"USE_COMMON_SETTINGS_BASKET_POPUP" => "N",
		"USE_COMPARE" => "N",
		"USE_ELEMENT_COUNTER" => "Y",
		"USE_FILTER" => "N",
		"USE_MAIN_ELEMENT_SECTION" => "N",
		"USE_PRICE_COUNT" => "N",
		"USE_PRODUCT_QUANTITY" => "Y",
		"USE_REVIEW" => "N",
		"USE_SALE_BESTSELLERS" => "N",
		"USE_STORE" => "N",
		"USE_GIFTS_DETAIL" => "Y",
		"USE_GIFTS_SECTION" => "Y",
		"USE_GIFTS_MAIN_PR_SECTION_LIST" => "Y",
		"GIFTS_DETAIL_PAGE_ELEMENT_COUNT" => "3",
		"GIFTS_DETAIL_HIDE_BLOCK_TITLE" => "N",
		"GIFTS_DETAIL_BLOCK_TITLE" => "Select a gift",
		"GIFTS_DETAIL_TEXT_LABEL_GIFT" => "Gift",
		"GIFTS_MAIN_PRODUCT_DETAIL_PAGE_ELEMENT_COUNT" => "3",
		"GIFTS_MAIN_PRODUCT_DETAIL_HIDE_BLOCK_TITLE" => "N",
		"GIFTS_MAIN_PRODUCT_DETAIL_BLOCK_TITLE" => "Select a product and receive a gift",
		"GIFTS_SECTION_LIST_PAGE_ELEMENT_COUNT" => "3",
		"GIFTS_SECTION_LIST_HIDE_BLOCK_TITLE" => "N",
		"GIFTS_SECTION_LIST_BLOCK_TITLE" => "Gifts for products in this catalog",
		"GIFTS_SECTION_LIST_TEXT_LABEL_GIFT" => "Gift",
		"GIFTS_SHOW_DISCOUNT_PERCENT" => "Y",
		"GIFTS_SHOW_OLD_PRICE" => "Y",
		"GIFTS_SHOW_NAME" => "Y",
		"GIFTS_SHOW_IMAGE" => "Y",
		"GIFTS_MESS_BTN_BUY" => "Select",
		"DISABLE_INIT_JS_IN_COMPONENT" => "N",
		"DETAIL_SET_VIEWED_IN_COMPONENT" => "N",
	),
	false
);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "page",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => ""
	)
);?>
<section class="message">
    <div class="message__top" style="background-image: url('/images/pic/map_big.jpg')">
        <div class="wrap">
            <div class="message__wrap">
                <h2 class="h2 --white">Send Us a Message</h2>
                <div class="message__form">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:form",
                        "elux_web_form",
                        array(
                            "AJAX_MODE" => "Y",
                            "AJAX_OPTION_ADDITIONAL" => "",
                            "AJAX_OPTION_HISTORY" => "N",
                            "AJAX_OPTION_JUMP" => "N",
                            "AJAX_OPTION_STYLE" => "Y",
                            "CACHE_TIME" => "3600",
                            "CACHE_TYPE" => "N",
                            "CHAIN_ITEM_LINK" => "",
                            "CHAIN_ITEM_TEXT" => "",
                            "COMPONENT_TEMPLATE" => "elux_web_form",
                            "EDIT_ADDITIONAL" => "N",
                            "EDIT_STATUS" => "Y",
                            "IGNORE_CUSTOM_TEMPLATE" => "N",
                            "NOT_SHOW_FILTER" => array(
                                0 => "",
                                1 => "",
                            ),
                            "NOT_SHOW_TABLE" => array(
                                0 => "",
                                1 => "",
                            ),
                            "RESULT_ID" => $_REQUEST['RESULT_ID'],
                            "SEF_MODE" => "N",
                            "SHOW_ADDITIONAL" => "N",
                            "SHOW_ANSWER_VALUE" => "N",
                            "SHOW_EDIT_PAGE" => "Y",
                            "SHOW_LIST_PAGE" => "Y",
                            "SHOW_STATUS" => "Y",
                            "SHOW_VIEW_PAGE" => "Y",
                            "START_PAGE" => "new",
                            "SUCCESS_URL" => "",
                            "USE_EXTENDED_ERRORS" => "N",
                            "WEB_FORM_ID" => WEB_FORM_MESSAGE_INDEX_ID,
                            "VARIABLE_ALIASES" => array(
                                "action" => "action",
                            )
                        ),
                        false
                    ); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="message__panel">
        <div class="message__panel-logo">
            <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="240px" height="52px" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 3420 736" xmlns:xlink="http://www.w3.org/1999/xlink">
              <defs>
                  <style type="text/css">
                      < ! [CDATA[ .fil0 {
                          fill: #232546
                      }

                      .fil1 {
                          fill: #E41D37
                      }

                      ]]>
                  </style>
              </defs>
                <g id="Слой_x0020_1">
                    <metadata id="CorelCorpID_0Corel-Layer" />
                    <g id="_1893983388080">
                        <path class="fil0" d="M1784 421l106 0 -73 -147c-51,102 -101,204 -151,305l-78 0 209 -388 40 0 210 388 -78 0 -53 -104 -158 0 26 -54z" />
                        <path class="fil0" d="M3023 579l0 -388 50 0 275 282c3,2 5,6 7,9 0,-4 0,-9 0,-13l0 -278 65 0 0 388 -60 0 -271 -288 0 288 -66 0z" />
                        <path class="fil0" d="M2716 421l106 0 -73 -147c-50,102 -101,204 -151,305l-78 0 209 -388 40 0 210 388 -78 0 -53 -104 -158 0 26 -54z" />
                        <path class="fil0" d="M366 343l-336 -337c-13,-12 -30,-5 -30,12l0 650 0 41 366 -366z" />
                        <path class="fil1" d="M780 736l0 -716c0,-14 -18,-20 -27,-11l-727 727 754 0z" />
                        <polygon class="fil0" points="1544,579 1544,191 1494,191 1300,390 1105,191 1055,191 1055,579 1120,579 1120,291 1256,435 1300,481 1479,291 1479,579 " />
                        <path class="fil0" d="M2366 191c78,0 142,63 142,142 0,63 -42,117 -100,135l5 10 55 101 -78 0 -53 -104 -147 0 26 -54 122 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0c1,0 2,0 3,0l0 0 11 0c49,0 88,-39 88,-88 0,-49 -39,-89 -88,-89l-8 0 -13 0 -171 0c0,112 0,224 0,335l-65 0 0 -388 236 0 13 0 8 0 14 0z" />
                    </g>
                </g>
            </svg>
        </div>
        <div class="message__panel-street">MARAN Projekt GmbH<br>Luebecker Str.1, Hamburg, 22087, Germany</div>
        <div class="message__panel-alert">We ship worldwide!</div>
        <div class="message__panel-separator"></div>
        <a href="tel:+4904022941920" class="message__panel-phone">+49 (0) 40 22 94 19 20</a>
        <div class="message__panel-alert">hotline</div>
        <div class="message__panel-separator"></div>
        <a href="mailto:info@maran-pro.com" class="message__panel-mail">info@maran-pro.com</a>
    </div>
    <div class="message__footer">
        <div class="wrap">
            <div class="message__footer-inner">
                <a href="/en/payment/" class="message__footer-item">
                    <img src="/images/ico/visa.png" alt="">
                </a>
                <a href="/en/payment/" class="message__footer-item">
                    <img src="/images/ico/mastercard.png" alt="">
                </a>
                <a href="/en/payment/" class="message__footer-item">
                    <img src="/images/ico/maestro.png" alt="">
                </a>
                <a href="/en/payment/" class="message__footer-item">
                    <img src="/images/ico/paypal.png" alt="">
                </a>
                <a href="/en/payment/" class="message__footer-item">
                    <img src="/images/ico/sofort.png" alt="">
                </a>
            </div>
        </div>
    </div>
</section>
<br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
