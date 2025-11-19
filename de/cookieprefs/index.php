<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Cookie-Einstellungen anpassen");
?>
<div>
    <div class="av-accept-block">
        <p class="av-row">Wir verwenden Cookies und ähnliche Tools (zusammenfassend „Cookies“) für die hier unten beschriebenen
            Zwecke. Zugelassene Drittanbieter verwenden Cookies auch eingeschränkt für Werbezwecke. Wir werden Ihre Cookie-Einstellungen auf diesen Maran-Dienst mit diesem Browser und auf jeden weiteren Browser anwenden, bei dem Sie angemeldet sind. Wenn Sie nicht angemeldet sind, müssen wir Ihre Einstellungen unter Umständen erneut abfragen.  </p>
        <div class="av-row-links">
            <a id="btn-accept-all-two" class="btn btn-main" href="#">Alle Cookies annehmen</a>
            <a id="btn-accept-some" class="btn btn-main" href="#" >Benutzerdefinierte Einstellungen speichern</a>
            <a id="btn-reject-all" class="btn btn-main" href="#" >Alles ablehnen</a>
        </div>
        <div class="av-advertising-checkbox">
            <label>
                <input id="consent-necessary" type="checkbox" value="Necessary" checked disabled/>
                <span class="a-label a-radio-label">Notwendig</span>
            </label>
            <label>
                <input id="consent-analytics" type="checkbox" value="Analytics" checked/>
                <span class="a-label a-radio-label">Analytik</span>
            </label>
<!--            <label>-->
<!--                <input id="consent-preferences" type="checkbox" value="Preferences" checked/>-->
<!--                <span class="a-label a-radio-label">Präferenzen</span>-->
<!--            </label>-->
            <label>
                <input id="consent-marketing" type="checkbox" value="Targeting/Werbung"/>
                <span class="a-label a-radio-label">Targeting/Werbung</span>
            </label>
        </div>
    </div>

    <div class="av-operational-block">
        <h3 class="av-title">Technisch notwendige Cookies  </h3>

        	<p>Betriebstechnische Cookies werden zur Bereitstellung unserer Dienste verwendet und können für diese Zwecke nicht deaktiviert werden. </p>
            <p>Mehr Informationen zu betriebstechnischen Cookies.  </p>
            <p>Wir verwenden Cookies für die Bereitstellung unserer Dienste, zum Beispiel, um: </p>
            <ul>
                <li>zu erkennen, wenn Sie sich zur Nutzung unserer Dienste anmelden;</li>
                <li>zu erkennen, ob Sie ein Prime-Mitglied sind, und um weitere kundenspezifische Funktionen und Dienste anzubieten;</li>
                <li>Funktionen, Produkte und Dienste anzubieten, die für Sie von Interesse sein könnten, insbesondere Anzeigen für unsere Dienste, sofern es sich um auf Maran verfügbare Produkte und Dienste handelt;</li>
                <li>die Artikel zu speichern, die Sie in Ihren Warenkorb gelegt haben;</li>
                <li>betrügerische Aktivitäten zu verhindern;</li>
                <li>die Sicherheit zu verbessern;</li>
                <li>Ihre Präferenzen, z.B. für Währung und Sprache zu berücksichtigen.</li>
            </ul>

			<p><br />
            Wir verwenden Cookies auch, um zu verstehen, wie die Kunden unsere Dienste nutzen, damit wir Verbesserungen vornehmen können. Wir verwenden Cookies beispielsweise zur Durchführung von Recherchen und Diagnosen, um die Inhalte, Produkte und Dienste von Maran zu verbessern und um die Leistung unserer Dienste zu messen und zu verstehen.
        </p>
    </div>
    <div class="av-advertising-block">
        <div class="av-advertising-row">
            <h3>Werbe-Cookies</h3>

        </div>
        <p>Wir verwenden Cookies auch, um bestimmte Arten von Anzeigen zu schalten, insbesondere für Produkte und Dienste, die bei Maran nicht erhältlich sind, und für bestimmte Anzeigen, die aufgrund Ihrer Interessen relevant sind. Auch zugelassene Drittparteien können Cookies setzen, wenn Sie mit Maran Services interagieren. Dritte verwenden Cookies im Prozess der Bereitstellung von Werbeinhalten, insbesondere Anzeigen, die aufgrund Ihrer Interessen relevant sind, um die Effektivität ihrer Anzeigen zu messen und um Dienstleistungen im Namen von Maran zu erbringen. <br />&nbsp;</p>
        <p>Um mehr darüber zu erfahren, wie Maran interessenbezogene Werbung anbietet, besuchen Sie bitte den Hinweis zu interessenbezogener Werbung.<br />&nbsp;</p>
        <p> Sie können Ihre Cookie-Einstellungen jederzeit auf dieser Seite mit den Cookie-Einstellungen ändern. Diese Seite erreichen Sie über Ihr Konto und den Cookie-Hinweis. Für weitere Informationen über Cookies und wie wir sie verwenden, lesen Sie bitte unseren Cookie-Hinweis.<br />&nbsp;
        </p>
    </div>

</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>