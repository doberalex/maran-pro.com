<section class="message">
        <div class="message__top" style="background-image: url('/images/pic/map_big.jpg')">
            <div class="wrap">
                <div class="message__wrap">
                    <h2 class="h2 --white">Schreiben Sie uns</h2>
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
            <div class="message__panel-street">MARAN Projekt GmbH<br>Luebecker Str.1, Hamburg, 22087, Deutschland</div>
            <div class="message__panel-alert">Wir liefern weltweit!</div>
            <div class="message__panel-separator"></div>
            <a href="tel:+4904022941920" class="message__panel-phone">+49 (0) 40 22 94 19 20</a>
            <div class="message__panel-alert">Hotline</div>
            <div class="message__panel-separator"></div>
            <a href="mailto:info@maran-pro.com" class="message__panel-mail">info@maran-pro.com</a>
        </div>
        <div class="message__footer">
            <div class="wrap">
                <div class="message__footer-inner">
                    <a href="/de/zahlung/" class="message__footer-item">
                        <img src="/images/ico/visa.png" alt="">
                    </a>
                    <a href="/de/zahlung/" class="message__footer-item">
                        <img src="/images/ico/mastercard.png" alt="">
                    </a>
                    <a href="/de/zahlung/" class="message__footer-item">
                        <img src="/images/ico/maestro.png" alt="">
                    </a>
                    <a href="/de/zahlung/" class="message__footer-item">
                        <img src="/images/ico/paypal.png" alt="">
                    </a>
                    <a href="/de/zahlung/" class="message__footer-item">
                        <img src="/images/ico/sofort.png" alt="">
                    </a>
                </div>
            </div>
        </div>
    </section>