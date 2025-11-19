<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Our History");
?>
<section class="product-list section --editor">
    <div class="wrap">
        <p>MARAN Projekt GmbH was founded in 2006 and became a member of an International Group of companies with more than 20 years’
            experience on the market of professional equipment representing Electrolux Professional products.
        </p>
        <div class="product-list__item --about">
            <div class="product-list__img">
                <img src="/images/andrey-urich-maran.jpg" alt="">
            </div>
            <div class="product-list__info">

                <h3>Beginning</h3>
                <p>
                    In 1996 Andrey Urich, founder and CEO at MARAN Projekt GmbH, opened the first representative office of Electrolux
                    Professional in Central Asia, one of the emerging market at that time.
                </p>
                <h3>Development</h3>
                <p>
                    In 1999 representation was transformed into independent Electrolux Professional dealer under private management
                    led by Andrey Urich. Later that year a German company ECA Professional GmbH was founded, as European purchase and
                    logistic center responsible for all supplies to Central Asia.
                </p>
                <p>
                    Within next few years a number of companies like Ecalux Ltd, GastroWorld Ltd, ER Professional Ltd. were established to
                    extend and develop regional sales network. It became an international Group of Partners.
                </p>
                <p>
                    In late 2006 MARAN Projekt GmbH was established in Hamburg, one of the biggest European logistic centers,
                    to enhance our international activities.
                </p>

            </div>
        </div>
        <h2>Experience</h2>
        <p>
            For more than 2 decades we gain a valuable experience dealing with design, supply, installation and service of various project
            equipped with Electrolux Professional kitchen and laundry products. Among the others could be pointed out:
        </p>
        <ul>
            <li>State residences;</li>
            <li>Olympic facilities;</li>
            <li>International airports;</li>
            <li>Hotels chains: Holiday Inn, Hyatt, Marriott, Radisson, InterContinental, Sheraton etc.;</li>
            <li>Government buildings (Ministry of Finance), banks (HSBC; ABN Amro), international corporations (Maersk, Agip Petroleum, Gazprom, KazakhOil, TOTAL) etc.;</li>
            <li>Schools, hospitals and other public institutions;</li>
            <li>Ski resorts, and other recreation facilities;</li>
            <li>Shopping malls;</li>
            <li>Coast guards;</li>
            <li>And a number of restaurants and hotels.</li>
        </ul>
        <p>
            Besides equipment supplies we provided our customers worldwide with spare parts, consumables and accessories to ensure reliability and long-term relations.
        </p>
    </div>
</section>
<section class="clients">
    <div class="wrap">
        <div class="clients__inner">
            <div class="clients__title">Our<br>Clients</div>
            <div class="clients__slider swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/agip_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/holiday_inn_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/hyatt_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/ihg_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/maersk_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/marriott_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/radisson_w.svg" alt="">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="clients__slide">
                            <img width="139" height="46" src="/images/client/sheraton_w.svg" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="clients__link">
                <a href="/en/our-customers/" class="link">
                    <span>All Clients</span>
                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.16797 0.996093L6.56152 1.62891L12.6904 7.5L6.56152 13.3711L7.16797 14.0039L13.9561 7.5L7.16797 0.996093ZM8.31348 7.5L1.52539 14.0039L0.918945 13.3711L7.04785 7.5L0.918946 1.62891L1.52539 0.996093L8.31348 7.5Z" fill="white" stroke="white" stroke-width="0.5" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
<section class="product-list section --editor">
    <div class="wrap">
        <h2>Our Customers</h2>
        <p>
            Today we have over 1500 customers from 100+ countries from all over the World: almost every country in Europe,
            North and Latin Americas, middle East, Asia, Africa, Australia and New Zealand (<a href="/en/our-customers/">more about our customers</a>).
        </p>
        <h2>Our Innovative Solutions</h2>
        <p>
            In order to follow the latest trends in E-Commerce in earlier 2016 we have developed and launched our first Web-shop for
            Electrolux Professional products. We want to simplify our potential customers an access to one of the best professional products
            from world leading brand at fair and affordable prices and minimum time. Thanks to low running cost and on-line services we offer
            our clients reasonable prices, quick response, inquiries’ and orders’ handling, flexible freight and logistic solutions and unlimited technical expertise.
        </p>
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
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>