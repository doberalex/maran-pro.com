<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Service");
?><!--<div class="page-text">-->
<section class="product-list section --editor">
    <div class="wrap">
        <div class="widget-title">
            <h1 class="title">
                <?php
                $APPLICATION->ShowTitle(false);?>
            </h1>
            <div class="line">&nbsp;</div>
        </div>
	    <p>
            Unless special warranty conditions are agreed, a 12-months warranty applies to all purchased products in
            which we provide free spare parts. In addition, the statutory provisions apply.<br />
            For only 4% of the list sales price (net), you have an option to secure an additional 12 months warranty.
        </p>
					
        <p><b>For all repairs on-site, our service partners are at your service.</b></p>
        <p>
            Should you have some problems or defects on equipment, we are your competent partner.<br />
            We will forward your <a href="/en/contacts/#1"><u>service request</u></a> towards next available service partner nearby.
        </p>
        <p>
            For further questions, please, contact our customer service via email:
            <a onclick="ga('send','event','email','click');" href="mailto:service@maran-pro.com"><u>service@maran-pro.com</u></a><br />
            or under the phone <a onclick="ga('send','event','call','click');" href="tel:+49 (0) 40 22 94 19 20">
            <b>+49 (0) 40 22 94 19 20</b></a> available 9-17 pm Mon - Fri.
        </p>

<!--<h3>Worldwide Electrolux Professional Service locator:</h3>
<iframe src="http://www.epr-apps.com/widgets/contacts-and-locators/locator/" frameborder="0" width="930" height="640"></iframe>-->

<!--</div>-->
    </div>
</section>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>