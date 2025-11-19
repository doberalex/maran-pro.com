<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Kontakt");
?>
<section class="product-list section --editor">
    <div class="wrap">
        <p>Wir sprechen Deutsch und Englisch. Wir liefern EU- und weltweit.</p>
        <div class="row contacts-row">
            <div class="col-md-3 col-sm-5 contacts-info">
                <div class="contact-block">
                    <div class="contact-block-title">
                        MARAN Projekt GmbH
                    </div>
                    <p>
                        Gründungsdatum: 28.11.2006
                    </p>
                    <p>
                        Geschäftsführung: Andrey Urikh
                    </p>
                    <p>
                        Amtsgericht Hamburg HRB 99341
                    </p>
                    <p>
                        USt.-IdNr. DE 251309177
                    </p>
                    <p>
                        Steuer-Nr. 71/840/05373
                    </p>
                    <p>
                        EORI (Zoll) Nr.: DE7674872
                    </p>
                </div>
                <div class="contact-block">
                    <div class="contact-block-title">
                        Adresse:
                    </div>
                    <p>
                        Lübecker Str.1, Hamburg, 22087, Deutschland
                    </p>
                </div>
                <div class="contact-block">
                    <div class="contact-block-title">
                        Hotline:
                    </div>
                    <p>
                        <a href="tel:+49 (0) 40 22 94 19 20" onclick="ga('send','event','call','click');">+49 (0) 40 22 94 19 20</a>  <br />Mo-Fr 8.00-17.00
                    </p>
                </div>
                <div class="contact-block">
                    <div class="contact-block-title">
                        E-mail:
                    </div>
                    <a onclick="ga('send','event','email','click');" href="mailto:info@maran-pro.com">info@maran-pro.com</a>
                </div>
            </div>
            <div class="col-md-9 col-sm-7 contacts-map">
                <div id="map" class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2369.930664951722!2d10.021884915915777!3d53.55900516646189!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47b18ec3c8cec0fb%3A0xb26271bb7271a640!2sMaran+Projekt+%E2%80%93+Electrolux+Professional+Gastro-+und+Hotelbedarf!5e0!3m2!1sru!2sru!4v1510052910871" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
                </div>
                 <script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false&language=en"></script>
            </div>
        </div>
        <a name="1"></a>
        <?$APPLICATION->IncludeComponent(
            "bitrix:form",
            "elux_web_form",
            array(
                "AJAX_MODE" => "Y",
                "AJAX_OPTION_ADDITIONAL" => "",
                "AJAX_OPTION_HISTORY" => "N",
                "AJAX_OPTION_JUMP" => "N",
                "AJAX_OPTION_STYLE" => "Y",
                "CACHE_TIME" => "3600",
                "CACHE_TYPE" => "A",
                "CHAIN_ITEM_LINK" => "",
                "CHAIN_ITEM_TEXT" => "",
                "COMPONENT_TEMPLATE" => "web_form",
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
                "WEB_FORM_ID" => "2",
                "VARIABLE_ALIASES" => array(
                    "action" => "action",
                )
            ),
            false
        );?>
    </div>
</section>
<!--<section class="news section">-->
<!--    <div class="wrap">-->
<!--        <h2 class="h2">Unsere <strong>News</strong></h2>-->
<!--        <div class="news__inner">-->
<!--            --><?//$APPLICATION->IncludeComponent(
//                "bitrix:news.line",
//                "news.line",
//                array(
//                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
//                    "CACHE_GROUPS" => "Y",
//                    "CACHE_TIME" => "300",
//                    "CACHE_TYPE" => "A",
//                    "COMPONENT_TEMPLATE" => "news.line",
//                    "DETAIL_URL" => "",
//                    "FIELD_CODE" => array(
//                        0 => "",
//                        1 => "",
//                    ),
//                    "IBLOCKS" => array(
//                        0 => "1",
//                    ),
//                    "IBLOCK_TYPE" => "news",
//                    "NEWS_COUNT" => "3",
//                    "SORT_BY1" => "ACTIVE_FROM",
//                    "SORT_BY2" => "SORT",
//                    "SORT_ORDER1" => "DESC",
//                    "SORT_ORDER2" => "ASC",
//                    "COMPOSITE_FRAME_MODE" => "A",
//                    "COMPOSITE_FRAME_TYPE" => "AUTO"
//                ),
//                false
//            );?>
<!--        </div>-->
<!--        <a href="/de/news/" class="link --grey">-->
<!--            <span>ALLE NEWS</span>-->
<!--            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="#121640" stroke="#121640" stroke-width="0.5" />-->
<!--            </svg>-->
<!--        </a>-->
<!--    </div>-->
<!--</section>-->

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
