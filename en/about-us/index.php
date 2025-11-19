<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("About Us");?>
<section class="product-list section --editor">
    <div class="wrap">
        <div class="product-list__item --about --reverse">
            <div class="product-list__img">
                <img src="/images/pic/pic5.jpg" alt="">
                <div class="product-list__total --right">
                    <span>< 65</span>years<br>on market
                </div>
                <div class="product-list__img-title">
                    <span>< 65</span> <br>years<br>on market
                </div>
            </div>
            <div class="product-list__info">
                <h2>Electrolux Professional History</h2>
                <p>Electrolux Professional has a rich history spanning over a century, with companies like Wascator,
                    Zanussi, and Cecilware forming the foundation of the brand. The Professional business in the Electrolux
                    Professional Group began in 1962 with the acquisition of Elektro Helios, a company operating in the
                    professional foodservice industry. The business expanded to include professional laundry in the early
                    1970s. In 1989, Electrolux Professional integrated all of its professional activities, including market
                    leaders in food service, laundry systems, commercial refrigeration, and cleaning. From 1996 to 2002, the
                    company streamlined its operations and closed approximately 20 smaller plants while divesting from leisure
                    appliances, motors, and compressors.</p>
                <p>In 1999, Electrolux Professional established an operational headquarters for the professional business
                    area in Pordenone, Italy, focusing on two main product lines: food service and laundry systems.</p>
            </div>
        </div>
        <p> The company began to focus on international expansion in 2004, establishing operational offices in North
            America, and incorporating an industrial facility in Thailand in 2005. Electrolux Professional continued to
            expand through acquisitions in subsequent years, including Shanghai Veetsan Commercial Machinery in China in
            2015, Grindmaster-Cecilware in the United States in 2017, SPM in Italy in 2018, and Unic in France in 2019. In
            2021, the company acquired Unified Brands, a leading US-based manufacturer of foodservice equipment.</p>
        <h3>Electrolux Professional Group – A Brief Overview</h3>
        <p>
            Electrolux Professional Group is a globally recognized provider of food service, beverage, and laundry
            solutions. Clientele ranges from restaurants and hotels to healthcare, educational, and other service
            facilities. Innovative and energy-efficient solutions are sold in 110 countries, and group sales have reached
            11 billion SEK.
            Company is committed to specific sustainability goals, including reducing CO2 emissions by 50% and achieving
            climate neutrality in industrial operations by 2030. Dedicated team of 4,000 employees is driven by four
            guiding principles: customer obsession, trust building, boldness, and sustainability.
            Some quick facts in 2022 include net sales of SEK 11 billion, sales in approximately 110 countries, 12
            manufacturing units in seven countries, ~4.000 employees, and headquarters in Stockholm, Sweden.</p>
        <a href="/en/about-electrolux-professional/" class="link --grey">
            <span>DISCOVER MORE</span>
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="#121640" stroke="#121640" stroke-width="0.5" />
            </svg>
        </a>
    </div>
</section>
<section class="news section">
    <div class="wrap">
        <h2 class="h2">Our <strong>news</strong></h2>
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
                        0 => "6",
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
        <a href="/en/news/" class="link --grey">
            <span>all news</span>
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="#121640" stroke="#121640" stroke-width="0.5" />
            </svg>
        </a>
    </div>
</section>
<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>