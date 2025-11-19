<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Shipping");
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
        <p><b>We speak German and English. We ship worldwide from Hamburg, Germany.</b></p>
        <h3>Shipping within Germany:</h3>
        <p>
            Online orders are FREE shipping within Germany already from 500,00 EUR NET
            (valid only for parcel shipping up to 10 kg, with maximum dimensions LxWxH: 120x60x60 cm).
            For orders below 500.00 EUR NET we charge 25 EUR (NET) handling fee.
        </p>
        <p>
            For bulky deliveries over 10 kg GW and deliveries to other countries the actual freight
            charges will be sent with additional Proforma(Invoice) for payment.
        </p>
        <p>
            Please note that we reserve a correction of the freight costs for deliveries to islands and mountain regions.
        </p>
        <h3>Shipping to other countries:</h3>
        <p>
            One of our strengths is the global shipping and forwarding. Whether you need some small units or a full
            kitchen set at some remote place, we are ready to offer you a solution and answer your questions related to Export issues.
        </p>
        <p>
            <b>Please note that we are able to calculate the final freight costs only when quoting or request handling.
                After processing your inquiry our staff will inform you about arising forwarding and freight costs!</b>
        </p>
    </div>
</section>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>