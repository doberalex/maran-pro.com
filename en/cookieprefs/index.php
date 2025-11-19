<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Cookie Preferences ");
?>
<div>
    <div class="av-accept-block">
        <p class="av-row">We use cookies and similar tools (collectively, “cookies”) for the purposes described below.
            Approved
            third parties also use cookies for limited ads related purposes described below. We will apply your cookie preferences on this Maran service on this browser and on any other browser where you are signed in. If you are not signed in, we may need to ask you for your preferences again. </p>
        <div class="av-row-links">
            <a id="btn-accept-all-two" class="btn btn-main" href="#">Accept all cookies</a>
            <a id="btn-accept-some" class="btn btn-main" href="#" >Save custom preferences</a>
            <a id="btn-reject-all" class="btn btn-main" href="#" >Reject all</a>
        </div>
        <div class="av-advertising-checkbox">
            <label>
                <input id="consent-necessary" type="checkbox" value="Necessary" checked disabled/>
                <span class="a-label a-radio-label">Necessary</span>
            </label>
            <label>
                <input id="consent-analytics" type="checkbox" value="Analytics" checked/>
                <span class="a-label a-radio-label">Analytics</span>
            </label>
<!--            <label>-->
<!--                <input id="consent-preferences" type="checkbox" value="Preferences" checked/>-->
<!--                <span class="a-label a-radio-label">Prefernces</span>-->
<!--            </label>-->
            <label>
                <input id="consent-marketing" type="checkbox" value="Targeting/Advertising"/>
                <span class="a-label a-radio-label">Targeting/Advertising</span>
            </label>
        </div>

    </div>

    <div class="av-operational-block">
        <h3 class="av-title">Operational cookies </h3>

        <div>Operational cookies are used to provide our services and cannot be disabled for those purposes. </div>
        <div>
            <p>Learn more about operational cookies </p>
            <p>We use cookies to provide our services, for example:</p>
            <ul>
                <li>Recognising you when you sign-in to use our services.</li>
                <li>Recognising if you are a Prime member and providing other customised features and services.</li>
                <li>Displaying features, products, and services which might be of interest to you, including ads on our services if they are for products and services available on Maran.</li>
                <li>Keeping track of items stored in your shopping basket.</li>
                <li>Preventing fraudulent activity.</li>
                <li>Improving security.</li>
                <li>Keeping track of your preferences such as currency and language.</li>
            </ul>
        </div>
		<p><br />
            We also use cookies to understand how customers use our services so we can make improvements. For example, we use cookies to conduct research and diagnostics to improve Maran’s content, products, and services, and to measure and understand the performance of our services.
        </p>
    </div>
    <div class="av-advertising-block">
        <div class="av-advertising-row">
            <h3>Advertising Cookies </h3>
<!--            <div class="av-advertising-checkbox">-->
<!--                <label>-->
<!--                    <input type="radio" name="ADVERTISING" value="on"/>-->
<!--                    <span class="a-label a-radio-label">On</span>-->
<!--                </label>-->
<!--                <label>-->
<!--                    <input type="radio" name="ADVERTISING" value="off" checked />-->
<!--                    <span class="a-label a-radio-label">Off</span>-->
<!--                </label>-->
<!--            </div>-->
        </div>
        <p>We also use cookies to serve certain types of ads, including for products and services not available on Maran and for certain ads relevant to your interests. Approved third parties may also set cookies when you interact with Maran services. Third parties use cookies in the process of delivering ad content, including ads relevant to your interests, to measure the effectiveness of their ads, and to perform services on behalf of Maran. <br />&nbsp;</p>
		<p>To learn more about how Maran provides interest-based ads, please visit the Interest-Based Ads notice.<br />&nbsp;</p>
        <p>You can change your cookie preferences at any time by returning to this Cookie Preference page which is accessible through Your Account and the Cookies notice. For more information about cookies and how we use them, please read our Cookies notice.</p>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>