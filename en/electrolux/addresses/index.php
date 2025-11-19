<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Electrolux Professional Addresses");
?>

<section class="seo --editor">
    <div class="wrap">
        <div class="seo__about">

<h1>Electrolux Professional Addresses</h1>

<div class="row contacts-row">
	<div class="col-md-5 col-sm-5 contacts-info">
		<div class="contact-block">
			<div class="contact-block-title">
				We help you to find offices addresses:
			</div>
			<p>
				<a href="/en/electrolux/ch/">Electrolux Professional AG CH 6210 Sursee</a>
			</p>
			<p>
				<a href="/en/electrolux/fi/">Electrolux Professional Helsinki Yhteystiedot</a>
			</p>
			<p>
				<a href="/en/electrolux/in/">Electrolux Professional India Office</a>
			</p>
			<p>
				<a href="/en/electrolux/inc/">Electrolux Professional Outdoor Products Inc, Carol Stream, Il, USA</a>
			</p>
			<p>
				<a href="/en/electrolux/it/">Electrolux Professional SpA, Viale Treviso, Vallenoncello, Pordenone, Italia</a>
			</p>
			<p>
				<a href="/en/electrolux/nl/">Electrolux Professional BV Diemen</a>
			</p>
			<p>
				<a href="/en/electrolux/ru/">Electrolux Professional Russia</a>
			</p>
			<p>
				<a href="/en/electrolux/se/">Electrolux Professional AB Sverige</a>
			</p>
			<p>
				<a href="/en/electrolux/uk/">Electrolux Professional UK, Addington Way, Luton, Bedfordshire</a>
			</p>
			<p>
				<a href="/en/electrolux/us/">Electrolux Professional North America</a>
			</p>
		</div>
	</div>
</div>
<h2>More about Electrolux Professional Equipment</h2>

        </div>
    </div>
</section>

<?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array(
	"AREA_FILE_SHOW"	=>	"sect",
	"AREA_FILE_SUFFIX"	=>	"inc_interact_equip",
	"AREA_FILE_RECURSIVE"	=>	"Y",
	"EDIT_MODE"	=>	"html",
	"EDIT_TEMPLATE"	=>	""
	)
);?>

        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array(
            "AREA_FILE_SHOW"	=>	"sect",
            "AREA_FILE_SUFFIX"	=>	"form",
            "AREA_FILE_RECURSIVE"	=>	"Y",
            "EDIT_MODE"	=>	"html",
            "EDIT_TEMPLATE"	=>	""
            )
        );?>

<!--	<section class="main-more">
		<div class="container">
			<h2 class="main-more-title">Want to learn more about Electrolux Professional Equipment?</h2>
			<div class="main-more-btns-wrapp">
				<a href="#mail" class="btn btn-main modal-btn">Consultation</a>
				<a href="/en/products/" class="btn btn-main">To Catalogue</a>
			</div>
		</div>
	</section>-->

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>