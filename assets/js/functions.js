class RegisterValidator {
    checkValidPanel($currentPanel) {
        var $this = this;
        var $result = true;
        $currentPanel.find('input').not('[type=hidden]').each(function (i, field) {
            if ($this.isRequired(field)) {
                if ($(field).attr('type') === 'checkbox') {
                    if ($(field).prop('checked') !== true) {
                        $this.setClassError($(field).closest('.fields').closest('label'));
                        $result = false;
                    } else {
                        $this.removeClassError($(field).closest('.fields').closest('label'));
                    }
                } else {
                    if ($(field).val() === '') {
                        $this.setClassError(field);
                        $result = false;
                    } else {
                        $this.removeClassError(field);
                    }
                }
            }
        });
        $currentPanel.find('select').not('[type=hidden]').each(function (i, field) {
            if ($this.isRequired(field)) {
                var $errorField;
                var select2;
                if ($(field).find(':selected').val() === '') {
                    if ($(field).hasClass('select2-hidden-accessible')) {
                        select2 = $(field).next('.select2');
                        $errorField = select2.find('.select2-selection');
                    } else {
                        $errorField = field;
                    }
                    $this.setClassError($errorField);
                    $result = false;
                } else {
                    if ($(field).hasClass('select2-hidden-accessible')) {
                        select2 = $(field).next('.select2');
                        $errorField = select2.find('.select2-selection');
                    } else {
                        $errorField = field;
                    }
                    $this.removeClassError($errorField);
                }
            }
        });
        return $result;
    }

    setClassError(field) {
        $(field).addClass('error-field');
        this.openStep($(field).closest(".panel-collapse"));
    }

    removeClassError(field) {
        $(field).removeClass('error-field');
    }

    isRequired(field) {
        var $name = $(field).attr('name');
        var requireFields = this.getRequireFieldsRegister();
        return requireFields.indexOf($name) !== -1;
    }

    nextStep($currentPanel) {
        var $nextPanel = $currentPanel.next().find(".panel-collapse");
        $(".panel-collapse").not($nextPanel).collapse('hide');
        this.openStep($($nextPanel));
    }

    openStep($panel) {
        $panel.collapse('show');
    }

    getRequireFieldsRegister() {
        return [
            'REGISTER[PERSONAL_COUNTRY]',
            'REGISTER[WORK_COMPANY]',
            'REGISTER[WORK_NOTES]',
            'REGISTER[PERSONAL_ZIP]',
            'REGISTER[PERSONAL_STREET]',
            'REGISTER[PERSONAL_CITY]',
            'REGISTER[PERSONAL_GENDER]',
            'REGISTER[NAME]',
            'REGISTER[LAST_NAME]',
            'REGISTER[EMAIL]',
            'REGISTER[PERSONAL_PHONE]',
            'REGISTER[PASSWORD]',
            'REGISTER[CONFIRM_PASSWORD]',
            'UF_GDPR_EN'
        ]
    }
}
