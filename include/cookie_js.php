<script>
function hideBanner() {
    document.getElementById('cookie-consent-banner').style.display = 'none';
}

if (localStorage.getItem('consentMode') == null) {

    document.getElementById('btn-accept-all').addEventListener('click', function() {
        setConsent({
            necessary: true,
            analytics: true,
            // preferences: true,
            marketing: true
        });
        hideBanner();
    });

    if (location.pathname == "/en/cookieprefs/" || location.pathname == "/de/cookieprefs/") {

        document.getElementById('btn-accept-all-two').addEventListener('click', function () {
            setConsent({
                necessary: true,
                analytics: true,
                // preferences: true,
                marketing: true
            });
            hideBanner();
        });

        document.getElementById('btn-accept-some').addEventListener('click', function () {
            setConsent({
                necessary: true,
                analytics: document.getElementById('consent-analytics').checked,
                // preferences: document.getElementById('consent-preferences').checked,
                marketing: document.getElementById('consent-marketing').checked
            });
            hideBanner();
        });

        document.getElementById('btn-reject-all').addEventListener('click', function () {
            setConsent({
                necessary: true,
                analytics: false,
                // preferences: false,
                marketing: false
            });
            hideBanner();
        });
    }
    document.getElementById('cookie-consent-banner').style.display = 'block';
}

function setConsent(consent) {
    const consentMode = {
        'functionality_storage': consent.necessary ? 'granted' : 'denied',
        'security_storage': consent.necessary ? 'granted' : 'denied',
        'ad_storage': consent.marketing ? 'granted' : 'denied',
        'analytics_storage': consent.analytics ? 'granted' : 'denied',
        'personalization_storage': consent.marketing ? 'granted' : 'denied',
        'ad_user_data': consent.marketing ? 'granted' : 'denied',
        'ad_personalization': consent.marketing ? 'granted' : 'denied',
    };
    gtag('consent', 'update', consent);
    localStorage.setItem('consentMode', JSON.stringify(consentMode));
}
</script>