<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Impressum");
?>
<section class="product-list section --editor">
    <div class="wrap">
        <div class="row contacts-row">
            <div class="col-md-5 col-sm-5 contacts-info">
                <div class="contact-block">
                    <div class="contact-block-title">
                        <img src="/img/logo.png" alt="">
                    </div>
                    <div class="contact-block-title">
                        MARAN Projekt GmbH
                    </div>
                </div>
                <div class="contact-block">
                    <div class="contact-block-title">
                        Adresse:
                    </div>
                    <p>
                        Luebecker Strasse 1
                    </p>
                    <p>
                        22087 Hamburg
                    </p>
                    <p>
                        Deutschland/Germany
                    </p>
                </div>
                <div class="contact-block">
                    <p>
                        Geschaftsfuhrung: Andrey Urikh
                    </p>
                    <p>
                        HRB 99341 Amtsgericht Hamburg
                    </p>
                    <p>
                        USt.-IdNr. (VAT): DE 251309177
                    </p>
                    <p>
                        <a href="/images/462181_BvFA_2019_Bescheinigung_uber_die_Erfassung_als_Steuerpflichtiger_Untrenehmer.pdf">Bescheinigung über die Erfassung als Steuerpflichtiger (Untrenehmer) im Sinne von &sect;22f Abs. 1 Satz 2 UStG</a>
                    </p>
                </div>
                <div class="contact-block">
                    <div class="contact-block-title">
                        Kontakte:
                    </div>
                    <p>
                        Hotline: <a onclick="ga('send','event','call','click');" href="tel:+49 (0) 40 22 94 19 20">+49 (0) 40 22 94 19 20</a>
                    </p>
                    <p>
                        Tel: <a onclick="ga('send','event','call','click');" href="tel:+49 40 253 064 981">+49 40 253 064 981</a>
                    </p>
                    <p>
                        Fax: <a onclick="ga('send','event','call','click');" href="tel:+49 40 253 064 980">+49 40 253 064 980</a>
                    </p>
                    <p>
                        E-mail: <a onclick="ga('send','event','email','click');" href="mailto:info@maran-projekt.com">info@maran-pro.com</a>
                    </p>
                </div>
            </div>
            <div class="col-md-7 col-sm-7 contacts-map">
                <div id="map" class="map">
                </div>
                <script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false&language=en"></script>
            </div>
        </div>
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
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
