<?

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Thank you!");
?>
<style>
    a.underline {
        text-decoration: underline;
    }
</style>

    <p>Your order has been received and paid. <a href="/en/shipping/" class="underline">Shipping costs will be invoiced afterwards.</a></p>
    <p>You can track the status of your order in your personal area on this <a class="underline" href="/en/my_account/">page</a>. You will need your Login and Password.</p>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>