<section class="bread-crumbs">
	<div class="wrap">
		<?php $APPLICATION->IncludeComponent(
			"bitrix:breadcrumb",
			"breadcrumb",
			array(
				"COMPONENT_TEMPLATE" => "breadcrumb",
				"PATH" => "",
				"SITE_ID" => SITE_ID,
				"START_FROM" => "0"
			),
			false
		); ?>
	</div>
</section>