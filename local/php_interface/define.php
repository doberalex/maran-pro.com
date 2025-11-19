<?php

use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;

$request = Context::getCurrent()->getRequest();

if(!$request->isAdminSection())
{
	Loc::loadMessages(__FILE__);

	switch (SITE_ID)
	{
		case 's1':
			$CUR_LANG = 'de';
			$ALT_LANG = 'en';
			$CUR_LANG_3 = 'deu';
			$ALT_LANG_3 = 'eng';
			$WEB_FORM_MESSAGE_ID = 1;
            $WEB_FORM_MESSAGE_INDEX_ID = 6;
			$WEB_FORM_CONTACT_ID = 2;

			$FORGOT_PASSWORD_URL = "/de/pass/";
			$PROFILE_URL = "/de/mein_profil/";
			$REGISTER_URL = "/de/registrieren/";
			$SEARCH_URL = "/de/suche/";
			$BASKET_URL = "/de/warenkorb/";
			$ORDER_URL = "/de/mein_profil/";
			$PAYMENT_URL = "/de/zahlung/";
			$SHIPPING_URL = "/de/versand/";
			$PRIVACY_URL = "/de/datenschutz/";
			$POLICY_URL = "/de/agb/";

			$IBLOCK_ID_CATALOG_PRODUCTS = 4;
			$IBLOCK_ID_CATALOG_LAUNDRY = 9;
			$IBLOCK_ID_CATALOG_SPARE_PARTS = null;
			break;
		case 's2':
			$CUR_LANG = 'en';
			$ALT_LANG = 'de';
			$CUR_LANG_3 = 'eng';
			$ALT_LANG_3 = 'deu';
			$WEB_FORM_MESSAGE_ID = 3;
            $WEB_FORM_MESSAGE_INDEX_ID = 5;
			$WEB_FORM_CONTACT_ID = 4;

			$FORGOT_PASSWORD_URL = "/en/pass/";
			$PROFILE_URL = "/en/my_account/";
			$REGISTER_URL = "/en/register/";
			$SEARCH_URL = "/en/search/";
			$BASKET_URL = "/en/cart/";
			$ORDER_URL = "/en/my_account/";
			$PAYMENT_URL = "/en/payment/";
			$SHIPPING_URL = "/en/shipping/";
			$PRIVACY_URL = "/en/privacy/";
			$POLICY_URL = "/en/policies/";

			$IBLOCK_ID_CATALOG_PRODUCTS = 5;
			$IBLOCK_ID_CATALOG_LAUNDRY = 8;
			$IBLOCK_ID_CATALOG_SPARE_PARTS = 7;
			break;
	}

	define('SITE_CUR_LANG', $CUR_LANG);
	define('SITE_ALT_LANG', $ALT_LANG);
	define('SITE_CUR_LANG3', $CUR_LANG_3);
	define('SITE_ALT_LANG3', $ALT_LANG_3);
	define('WEB_FORM_MESSAGE_ID', $WEB_FORM_MESSAGE_ID);
	define('WEB_FORM_MESSAGE_INDEX_ID', $WEB_FORM_MESSAGE_INDEX_ID);
	define('WEB_FORM_CONTACT_ID', $WEB_FORM_CONTACT_ID);

	define('FORGOT_PASSWORD_URL', $FORGOT_PASSWORD_URL);
	define('PROFILE_URL', $PROFILE_URL);
	define('REGISTER_URL', $REGISTER_URL);
	define('SEARCH_URL', $SEARCH_URL);
	define('BASKET_URL', $BASKET_URL);
	define('ORDER_URL', $ORDER_URL);
	define('PAYMENT_URL', $PAYMENT_URL);
	define('SHIPPING_URL', $SHIPPING_URL);
	define('PRIVACY_URL', $PRIVACY_URL);
	define('POLICY_URL', $POLICY_URL);

	define('IBLOCK_ID_CATALOG_PRODUCTS', $IBLOCK_ID_CATALOG_PRODUCTS);
	define('IBLOCK_ID_CATALOG_LAUNDRY', $IBLOCK_ID_CATALOG_LAUNDRY);
	define('IBLOCK_ID_CATALOG_SPARE_PARTS', $IBLOCK_ID_CATALOG_SPARE_PARTS);
}
