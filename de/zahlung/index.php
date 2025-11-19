<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Zahlung");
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
             Wir bieten Ihnen folgende Zahlungsweisen an:
        </p>
        <p><img src="/img/payment.png" alt="" /></p>
        <h3>Rechnung</h3>
        <p>
            Gerne beliefern wir Ihr Unternehmen gegen offene Rechnung.<br>
             Nach erfolgter Bonitätsprüfung durch unsere Kreditversicherung haben Sie bis zu 30 Tagen Zeit Ihre Zahlung anzuweisen.<br>
            <br>
             Die Zahlungsweise Rechnung steht Ihnen bereits ab einem Bestellwert von 100,00 EUR zur Verfügung.
        </p>
        <h3>Vorkasse</h3>
        <p>
            Sie überweisen den Rechnungsbetrag auf unser Konto und wir versenden Ihre Bestellung schnellstmöglich nach Eingang Ihrer Zahlung. Für Zahlungen aus dem Ausland stellen wir Ihnen IBAN und BIC zur Verfügung.
        </p>
        <h3>Kreditkarte</h3>
        <p>
            Zahlungen per Kreditkarte werden über unseren Paymentpartner abgewickelt. Somit ist die sichere Behandlung Ihrer sensiblen Daten gewährleistet.
        </p>
        <p>Das Unternehmen erfüllt damit den Sicherheitsstandard der Kreditkartenindustrie (PCI DSS): <a target="_blank" href="https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html">überprüfen</a>.</p>
        <p><a href = "https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/details_de.html" target = "_blank" onclick = "window.open(this.href, '', 'width = 600, height = 615, left = 100, top = 200'); return false;"><img src = "https://pci.usd.de/compliance/5552-3322-31A5-65BC-F21C-F4F6/seal_ctv_100.png" /></a></p>
        <p>
            <b>Kreditkartenabrechnungen werden durchgeführt von PAYONE GmbH</b><br>
            Fraunhoferstraße 2-4, 24118 Kiel, Germany <br>
            Sitz der Gesellschaft: Kiel - Amtsgericht Kiel HRB 6107<br>
            Geschäftsführer: Carl Frederic Zitscher, Jan Kanieß - Ein Unternehmen der Sparkassen-Finanzgruppe
        </p>
    </div>
</section>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
