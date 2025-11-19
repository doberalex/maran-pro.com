<div id="message" class="modal">
    <div id="js-load-gif" style="display: none"><img src="/assets/i/load.gif"/></div>
    <div class="modal__block">
        <div class="modal__close">
            <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.8086 10.3862L0.968561 20.7724L0.000116437 19.7619L9.78749 10.3862L0.000118076 1.01056L0.968563 4.77438e-06L11.8086 10.3862Z" fill="white" />
                <path d="M9.58154 10.3862L20.4216 0L21.39 1.01055L11.6026 10.3862L21.39 19.7619L20.4216 20.7724L9.58154 10.3862Z" fill="white" />
            </svg>
        </div>

        <?php $APPLICATION->IncludeComponent(
            "bitrix:form",
            "elux_web_form",
            array(
                "AJAX_MODE" => "Y",
                "AJAX_OPTION_ADDITIONAL" => "",
                "AJAX_OPTION_HISTORY" => "N",
                "AJAX_OPTION_JUMP" => "N",
                "AJAX_OPTION_STYLE" => "Y",
                "CACHE_TIME" => "3600",
                "CACHE_TYPE" => "N",
                "CHAIN_ITEM_LINK" => "",
                "CHAIN_ITEM_TEXT" => "",
                "COMPONENT_TEMPLATE" => "elux_web_form",
                "EDIT_ADDITIONAL" => "N",
                "EDIT_STATUS" => "Y",
                "IGNORE_CUSTOM_TEMPLATE" => "N",
                "NOT_SHOW_FILTER" => array(
                    0 => "",
                    1 => "",
                ),
                "NOT_SHOW_TABLE" => array(
                    0 => "",
                    1 => "",
                ),
                "RESULT_ID" => $_REQUEST['RESULT_ID'],
                "SEF_MODE" => "N",
                "SHOW_ADDITIONAL" => "N",
                "SHOW_ANSWER_VALUE" => "N",
                "SHOW_EDIT_PAGE" => "Y",
                "SHOW_LIST_PAGE" => "Y",
                "SHOW_STATUS" => "Y",
                "SHOW_VIEW_PAGE" => "Y",
                "START_PAGE" => "new",
                "SUCCESS_URL" => "",
                "USE_EXTENDED_ERRORS" => "N",
                "WEB_FORM_ID" => WEB_FORM_MESSAGE_ID,
                "VARIABLE_ALIASES" => array(
                    "action" => "action",
                )
            ),
            false
        ); ?>
    </div>
</div>