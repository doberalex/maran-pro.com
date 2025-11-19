<?

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Danke!");
?>
    <style>
        a.underline {
            text-decoration: underline;
        }
    </style>

    <p>Ihre Bestellung wurde erhalten und bezahlt. <a class="underline" href="/de/versand/">Versandkosten werden nachträglich in Rechnung gestellt.</a></p>

    <p>Sie können den Status Ihrer Bestellung in Ihrem persönlichen Bereich auf die <a class="underline" href="/de/mein_profil/">Seite</a> verfolgen. Dafür benötigen Sie Ihre Zugangsdaten.</p>


<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>