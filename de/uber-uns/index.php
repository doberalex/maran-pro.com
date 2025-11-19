<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Über uns");
?>
<section class="product-list section --editor">
    <div class="wrap">
        <h2>Servicebetreuung</h2>
        <div>
            <p>MARAN Projekt GmbH bietet die Servicebetreuung für die sämtlichen Geräte, einschließlich solcher, die von anderen Lieferanten installiert wurden.</p>
            <p>Erweiterte Garantie für die gelieferte Ausrüstung.</p>
        </div>
        <div>
            <p>Unsere kompetenten Fachleute werden im Umgang mit der Ausrüstung von Electrolux Professional und Zanussi geschult.</p>
            <p>Die Fachleute kommen zu Ihnen ins Haus innerhalb der nächsten 24 Stunden nach Ihrem Antrag.</p>
            <p>Die Servicearbeiten werden zu einer für Sie bequemen Zeit durchgeführt (einschließlich der Nachtzeit).</p>
        </div>
        <p>MARAN Projekt GmbH verfügt über ein umfassendes Ersatzteillager. Maximale Lieferzeit für Ersatzteile beträgt 5 Tage. Auf Ersatzteile wird eine Garantie gewährt.</p>
        <h2>Unser Rabattprogramm</h2>
        <p>MARAN Projekt GmbH bietet die Ausrüstung zu den Herstellerpreisen an.</p>
        <p>Ohne zusätzlichen Preisaufschlag!</p>
        <p>Flexible Preisermäßigungen für die Ersatzteile.</p>
    </div>
</section>
<section class="news section">
    <div class="wrap">
        <h2 class="h2">Unsere <strong>News</strong></h2>
        <div class="news__inner">
            <?$APPLICATION->IncludeComponent(
                "bitrix:news.line",
                "news.line",
                array(
                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
                    "CACHE_GROUPS" => "Y",
                    "CACHE_TIME" => "300",
                    "CACHE_TYPE" => "A",
                    "COMPONENT_TEMPLATE" => "news.line",
                    "DETAIL_URL" => "",
                    "FIELD_CODE" => array(
                        0 => "",
                        1 => "",
                    ),
                    "IBLOCKS" => array(
                        0 => "1",
                    ),
                    "IBLOCK_TYPE" => "news",
                    "NEWS_COUNT" => "3",
                    "SORT_BY1" => "ACTIVE_FROM",
                    "SORT_BY2" => "SORT",
                    "SORT_ORDER1" => "DESC",
                    "SORT_ORDER2" => "ASC",
                    "COMPOSITE_FRAME_MODE" => "A",
                    "COMPOSITE_FRAME_TYPE" => "AUTO"
                ),
                false
            );?>
        </div>
        <a href="/de/news/" class="link --grey">
            <span>ALLE NEWS</span>
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="#121640" stroke="#121640" stroke-width="0.5" />
            </svg>
        </a>
    </div>
</section>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>