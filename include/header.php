<!--mobile search-->
<?php $APPLICATION->IncludeComponent(
    "bitrix:search.form",
    "search_mobile",
    array(
        "COMPONENT_TEMPLATE" => "search_mobile",
        "PAGE" => SEARCH_URL,
        "USE_SUGGEST" => "N"
    ),
    false
); ?>
<!--mobile menu-->
<div class="mobile-menu">
    <div class="mobile-menu__panel">
        <div class="mobile-menu__inner">
            <?php $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "horizontal_multilevel_mobile_" . SITE_CUR_LANG,
                array(
                    "ROOT_MENU_TYPE" => "left",
                    "MAX_LEVEL" => "1",
                    "CHILD_MENU_TYPE" => "",
                    "USE_EXT" => "Y",
                    "COMPONENT_TEMPLATE" => "horizontal_multilevel_mobile_" . SITE_CUR_LANG,
                    "MENU_THEME" => "site",
                    "MENU_CACHE_TYPE" => "N",
                    "MENU_CACHE_TIME" => "3600",
                    "MENU_CACHE_USE_GROUPS" => "Y",
                    "MENU_CACHE_GET_VARS" => array(),
                    "DELAY" => "Y",
                    "ALLOW_MULTI_SELECT" => "N"
                ),
                false
            ); ?>
            <div class="mobile-menu__separator"></div>
            <?php $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "side_menu",
                array(
                    "ROOT_MENU_TYPE" => "top",
                    "MAX_LEVEL" => "2",
                    "CHILD_MENU_TYPE" => "left",
                    "USE_EXT" => "Y"
                )
            ); ?>
            <div class="mobile-menu__separator"></div>

            <a href="mailto:info@maran-pro.com" class="mobile-menu__mail">info@maran-pro.com</a>
            <a href="tel:+4904022941920" class="mobile-menu__phone">+49 (0) 40 22 94 19 20</a>
            <button type="button" class="mobile-menu__btn" data-modal="message"><?= GetMessage('SITE_MESSAGE') ?></button>

            <div class="mobile-menu__lang">
                <a href="/en/" <?=SITE_ALT_LANG == 'en' ? 'class="mobile-menu__lang-link --active"' : 'class="mobile-menu__lang-link bold" style="pointer-events:none"'?>>En</a>
                <span class="mobile-menu__lang-separator">|</span>
                <a href="/de/" <?=SITE_ALT_LANG == 'de' ? 'class="mobile-menu__lang-link --active"' : 'class="mobile-menu__lang-link bold" style="pointer-events:none"'?>>De</a>
            </div>

            <div class="mobile-menu__footer">
                <?php $APPLICATION->IncludeComponent(
                    "bitrix:sale.basket.basket.small",
                    "basket_mobile",
                    array(
                        "COMPONENT_TEMPLATE" => "basket_mobile",
                        "PATH_TO_BASKET" => BASKET_URL,
                        "PATH_TO_ORDER" => ORDER_URL,
                        "SHOW_DELAY" => "Y",
                        "SHOW_NOTAVAIL" => "Y",
                        "SHOW_SUBSCRIBE" => "Y"
                    ),
                    false
                ); ?>
                <?php $APPLICATION->IncludeComponent(
                    "bitrix:system.auth.form",
                    "auth_mobile",
                    array(
                        "COMPONENT_TEMPLATE" => "auth_mobile",
                        "FORGOT_PASSWORD_URL" => FORGOT_PASSWORD_URL,
                        "PROFILE_URL" => PROFILE_URL,
                        "REGISTER_URL" => REGISTER_URL,
                        "SHOW_ERRORS" => "N"
                    ),
                    false
                ); ?>
            </div>

        </div>
    </div>
</div>
<!--mobile menu-->
<!--header-->
<header class="header">
    <div class="header__top">
        <div class="wrap">
            <div class="header__top-inner">
                <div class="header__top-left">
                    <div class="header__lang">
                        <a href="/en/" <?=SITE_ALT_LANG == 'en' ? 'class="header__lang-link --active"' : 'class="header__lang-link bold" style="pointer-events:none"'?>>en</a>
                        <div class="header__lang-separator">|</div>
                        <a href="/de/" <?=SITE_ALT_LANG == 'de' ? 'class="header__lang-link --active"' : 'class="header__lang-link bold" style="pointer-events:none"'?>>de</a>
                    </div>
                    <!--top auth-->
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:system.auth.form",
                        "auth",
                        array(
                            "COMPONENT_TEMPLATE" => "auth",
                            "FORGOT_PASSWORD_URL" => FORGOT_PASSWORD_URL,
                            "PROFILE_URL" => PROFILE_URL,
                            "REGISTER_URL" => REGISTER_URL,
                            "SHOW_ERRORS" => "N"
                        ),
                        false
                    ); ?>
                    <div class="header__separator"></div>
                    <!--top menu-->
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "top_menu",
                        array(
                            "ROOT_MENU_TYPE" => "top",
                            "MAX_LEVEL" => "2",
                            "CHILD_MENU_TYPE" => "left",
                            "USE_EXT" => "Y"
                        )
                    );
                    ?>
                </div>
                <div class="header__top-right">
                    <a href="mailto:info@maran-pro.com" class="header__top-link">info@maran-pro.com</a>
                    <div class="header__separator"></div>
                    <?php $APPLICATION->IncludeFile('/include/'.SITE_CUR_LANG.'/top_mobile.php') ?>
                    <button type="button" class="header__top-btn" data-modal="message"><?= GetMessage('SITE_MESSAGE') ?></button>
                </div>
            </div>
        </div>
    </div>

	<div class="header__middle">
		<div class="wrap">
			<div class="header__middle-inner">
				<div class="header__middle-left">
                    <div class="header__hamburger m-only">
                        <svg class="header__hamburger-open" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M26.8333 15.1425H1.16667C0.522664 15.1425 0 14.6198 0 13.9758C0 13.3318 0.522664 12.8091 1.16667 12.8091H26.8333C27.4773 12.8091 28 13.3318 28 13.9758C28 14.6198 27.4773 15.1425 26.8333 15.1425Z" fill="white" />
                            <path d="M26.8333 6.19796H1.16667C0.522664 6.19796 0 5.67529 0 5.03129C0 4.38729 0.522664 3.86462 1.16667 3.86462H26.8333C27.4773 3.86462 28 4.38729 28 5.03129C28 5.67529 27.4773 6.19796 26.8333 6.19796Z" fill="white" />
                            <path d="M26.8333 24.0867H1.16667C0.522664 24.0867 0 23.564 0 22.92C0 22.276 0.522664 21.7534 1.16667 21.7534H26.8333C27.4773 21.7534 28 22.276 28 22.92C28 23.564 27.4773 24.0867 26.8333 24.0867Z" fill="white" />
                        </svg>
                        <svg class="header__hamburger-close" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.00811 24.9919C1.08937 25.0732 1.18587 25.1378 1.2921 25.1818C1.39832 25.2258 1.51218 25.2485 1.62717 25.2485C1.74216 25.2485 1.85602 25.2258 1.96224 25.1818C2.06846 25.1378 2.16497 25.0732 2.24623 24.9919L13 14.2381L23.7581 24.9919C23.9223 25.156 24.145 25.2483 24.3772 25.2483C24.6094 25.2483 24.832 25.156 24.9962 24.9919C25.1604 24.8277 25.2526 24.605 25.2526 24.3728C25.2526 24.1406 25.1604 23.9179 24.9962 23.7537L14.2381 13L24.9918 2.24186C25.156 2.07768 25.2483 1.85499 25.2483 1.6228C25.2483 1.39061 25.156 1.16792 24.9918 1.00374C24.8277 0.839553 24.605 0.747314 24.3728 0.747314C24.1406 0.747314 23.9179 0.839553 23.7537 1.00374L13 11.7619L2.24186 1.00811C2.07447 0.864765 1.85915 0.78986 1.63893 0.798366C1.41872 0.806872 1.20982 0.898163 1.05399 1.054C0.898155 1.20983 0.806864 1.41873 0.798358 1.63894C0.789852 1.85916 0.864758 2.07447 1.00811 2.24186L11.7619 13L1.00811 23.7581C0.845136 23.9221 0.753662 24.1438 0.753662 24.375C0.753662 24.6061 0.845136 24.8279 1.00811 24.9919Z" fill="#121640" />
                        </svg>
                    </div>
                    <a href="/<?= SITE_CUR_LANG ?>/" class="header__logo">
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
                    </a>
					<?php $APPLICATION->IncludeFile('/include/'.SITE_CUR_LANG.'/header-benefits.php') ?>
				</div>
				<div class="header__middle-right">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:search.form",
                        "search",
                        array(
                            "COMPONENT_TEMPLATE" => "search",
                            "PAGE" => SEARCH_URL,
                            "USE_SUGGEST" => "N"
                        ),
                        false
                    ); ?>
                    <div class="header__separator"></div>
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:sale.basket.basket.small",
                        "basket",
                        array(
                            "COMPONENT_TEMPLATE" => "basket",
                            "PATH_TO_BASKET" => BASKET_URL,
                            "PATH_TO_ORDER" => ORDER_URL,
                            "SHOW_DELAY" => "Y",
                            "SHOW_NOTAVAIL" => "Y",
                            "SHOW_SUBSCRIBE" => "Y"
                        ),
                        false
                    ); ?>
				</div>
			</div>
		</div>
	</div>
	<div class="header-nav">
		<div class="wrap">
            <?php $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "horizontal_multilevel_" . SITE_CUR_LANG,
                array(
                    "ROOT_MENU_TYPE" => "left",
                    "MAX_LEVEL" => "1",
                    "CHILD_MENU_TYPE" => "",
                    "USE_EXT" => "Y",
                    "COMPONENT_TEMPLATE" => "horizontal_multilevel_" . SITE_CUR_LANG,
                    "MENU_THEME" => "site",
                    "MENU_CACHE_TYPE" => "N",
                    "MENU_CACHE_TIME" => "3600",
                    "MENU_CACHE_USE_GROUPS" => "Y",
                    "MENU_CACHE_GET_VARS" => array(),
                    "DELAY" => "Y",
                    "ALLOW_MULTI_SELECT" => "N"
                ),
                false
            ); ?>
        </div>
	</div>
<!--	--><?php //$APPLICATION->IncludeFile('/include/'.SITE_CUR_LANG.'/benefits.php') ?>
</header>
