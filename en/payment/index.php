<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Payment");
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
             We offer our customer the following means of payment:
        </p>
        <p><img src="/img/payment.png" alt="" /></p>
        <h3>Payment</h3>
        <p>
            We offer payment on account for our registered repeating customer.<br>
            After positive proving of your creditability by our credit insurance you have up to 30 days time to settle the Invoice.<br>
            <br>
            The payment on account is available for orders from EUR 500.00.
        </p>
        <h3>Downpayment</h3>
        <p>
            You proceed with bank transfer to our account and we send you the ordered equipment as far as we received your payment. For payments outside
            Germany and within EU (EEA) we provide the necessary IBAN and BIC numbers.
        </p>
        <h3>Credit cards</h3>
        <p>
            Credit card payments are processed by our payment partner (PayOne). Thus, the safe treatment of your sensitive confidential data is ensured.
        </p>
        <p>
            <b>Our payment partner - PAYONE GmbH</b><br>
            Fraunhoferstraße 2-4, 24118 Kiel, Germany<br>
            Registered place: Kiel - Amtsgericht Kiel HRB 6107 -<br>
            Directors/Management: Carl Frederic Zitscher, Jan Kanieß - A Member of Sparkassen-FinancialGroup
        </p>
    </div>
</section>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
