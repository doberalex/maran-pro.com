<!--<div class="payment_logo">-->
<!--	<div class="container">-->
<!--		<div class="row">-->
<!--			<div class="col-md-12">-->
<!--				<a href="--><?php //= PAYMENT_URL ?><!--"><img src="/img/payment.png" alt=""/></a>-->
<!--			</div>-->
<!--		</div>-->
<!--	</div>-->
<!--</div>-->
<footer class="footer">
	<div class="wrap">
		<div class="footer__top">
			<div class="footer__item">
				<div class="footer__title"><?= GetMessage('SITE_EQUIPMENT_TITLE') ?></div>
				<?php $APPLICATION->IncludeComponent(
					"bitrix:menu",
					"bottom_menu",
					array(
						"ROOT_MENU_TYPE" => "bottom_1",
						"MAX_LEVEL" => "1",
						"CHILD_MENU_TYPE" => "",
						"USE_EXT" => "Y",
						"COMPONENT_TEMPLATE" => ".default",
						"MENU_CACHE_TYPE" => "N",
						"MENU_CACHE_TIME" => "3600",
						"MENU_CACHE_USE_GROUPS" => "Y",
						"MENU_CACHE_GET_VARS" => "",
						"DELAY" => "N",
						"ALLOW_MULTI_SELECT" => "N",
					),
					false
				);
				?>
			</div>
			<div class="footer__item">
				<div class="footer__title"><?= GetMessage('SITE_SOLUTIONS_TITLE') ?></div>
				<?php $APPLICATION->IncludeComponent(
					"bitrix:menu",
					"bottom_menu",
					array(
						"ROOT_MENU_TYPE" => "bottom_2",
						"MAX_LEVEL" => "1",
						"CHILD_MENU_TYPE" => "",
						"USE_EXT" => "Y",
						"COMPONENT_TEMPLATE" => ".default",
						"MENU_CACHE_TYPE" => "N",
						"MENU_CACHE_TIME" => "3600",
						"MENU_CACHE_USE_GROUPS" => "Y",
						"MENU_CACHE_GET_VARS" => "",
						"DELAY" => "N",
						"ALLOW_MULTI_SELECT" => "N",
					),
					false
				); ?>
			</div>
			<div class="footer__item">
				<div class="footer__title"><?= GetMessage('SITE_INFO_TITLE') ?></div>
				<?php $APPLICATION->IncludeComponent(
					"bitrix:menu",
					"bottom_menu",
					array(
						"ROOT_MENU_TYPE" => "bottom_4",
						"MAX_LEVEL" => "1",
						"CHILD_MENU_TYPE" => "",
						"USE_EXT" => "Y",
						"COMPONENT_TEMPLATE" => ".default",
						"MENU_CACHE_TYPE" => "N",
						"MENU_CACHE_TIME" => "3600",
						"MENU_CACHE_USE_GROUPS" => "Y",
						"MENU_CACHE_GET_VARS" => "",
						"DELAY" => "N",
						"ALLOW_MULTI_SELECT" => "N",
					),
					false
				); ?>
                <div class="footer__separator"></div>
                <div class="footer__title"><?= GetMessage('SITE_ABOUT_TITLE') ?></div>
                <?php $APPLICATION->IncludeComponent(
                    "bitrix:menu",
                    "bottom_menu",
                    array(
                        "ROOT_MENU_TYPE" => "bottom_5",
                        "MAX_LEVEL" => "1",
                        "CHILD_MENU_TYPE" => "",
                        "USE_EXT" => "Y",
                        "COMPONENT_TEMPLATE" => ".default",
                        "MENU_CACHE_TYPE" => "N",
                        "MENU_CACHE_TIME" => "3600",
                        "MENU_CACHE_USE_GROUPS" => "Y",
                        "MENU_CACHE_GET_VARS" => "",
                        "DELAY" => "N",
                        "ALLOW_MULTI_SELECT" => "N",
                    ),
                    false
                ); ?>

			</div>
			<div class="footer__item">
				<?php $APPLICATION->IncludeFile('/include/' . SITE_CUR_LANG . '/address_bottom.php') ?>
			</div>
		</div>
        <!--mobile copy footer links start-->
        <div class="footer__mobile">
            <?php $APPLICATION->IncludeFile('/include/' . SITE_CUR_LANG . '/address_bottom_mobile.php') ?>
        </div>
        <!--mobile copy footer links end-->
		<div class="footer__bottom">
<!--			<div class="col-md-9 footer-copyright">-->
				<?php $APPLICATION->IncludeFile('/include/' . SITE_CUR_LANG . '/copyright.php') ?>
<!--			</div>-->
<!--			<div class="col-md-2"></div>-->
<!--			<div class="col-md-1 pci">-->
<!--				<a href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html" target="_blank"-->
<!--				   onclick="window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;">-->
<!--					<img src="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png"/>-->
<!--				</a>-->
<!--			</div>-->
		</div>
	</div>
</footer>
<!--modals-->
<?php $APPLICATION->IncludeFile('/include/modal_auth.php') ?>
<!--modals end-->