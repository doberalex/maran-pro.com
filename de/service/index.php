<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Service");
?>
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
            Sofern keine besonderen Garantiebedingungen aufgeführt sind, gilt gegenüber Kaufleuten für alle Produkte eine
            12-monatige Gewährleistung bei der wir die benötigten Ersatzteile kostenfrei bereitstellen. Darüber hinaus gelten die gesetzlichen Bestimmungen.<br />
            Für nur 4% des Listenkaufpreises haben Sie die Option, sich weitere 12 Monate Gewährleistung zu sichern.
        </p>
        <p>
            <b>Für Reparaturen vor Ort stehen unsere Servicepartner Ihnen zur Verfügung.</b>
        </p>
        <p>
            Bei Problemen oder Defekten an Geräten sind wir Ihr kompetenter Ansprechpartner.<br />
            Wir leiten Ihre Reparaturanfrage bzw. Ihren <a href="/de/kontakt/#1"><u>Auftrag</u></a> an den zuständigen Servicepartner weiter.
        </p>
        <p>
            Bei Fragen steht Ihnen unser Kundenservice gerne per Mail an
            <a onclick="ga('send','event','email','click');" href="mailto:service@maran-pro.com"><u>service@maran-pro.com</u></a><br />
            oder der Tel.  <a onclick="ga('send','event','call','click');" href="tel:040 - 22 94 19 20"><b>040 - 22 94 19 20</b></a><br />
            von 9 - 17 Uhr Mo. - Fr. zur Verfügung.
        </p>
    </div>
</section>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>