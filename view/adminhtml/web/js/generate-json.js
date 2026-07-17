define([
    'jquery',
    'uiRegistry',
    'mage/translate',
    'Magento_Ui/js/modal/alert'
], function ($, registry, $t, alert) {
    'use strict';

    return function (config, element) {
        $(element).on('click', function (e) {
            // ✅ stop Magento from also running other click handlers / submits
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            const formComponent = registry.get('bs_productlabel_jsonstatus_listing');

            // Validate (optional)
            if (formComponent && typeof formComponent.validate === 'function') {
                formComponent.validate();
                if (formComponent.source && formComponent.source.get('params.invalid')) {
                    return false;
                }
            }

            const websiteId = $('[name="' + (config.websiteField || 'website_id') + '"]').val();
            if (!websiteId) {
                alert({ title: $t('Error'), content: $t('Please select a website.') });
                return false;
            }

            $.ajax({
                url: config.url,
                type: 'POST',
                dataType: 'json',
                data: { website_id: websiteId, form_key: window.FORM_KEY },
                showLoader: true
            }).done(function (res) {
                alert({
                    title: res.success ? $t('Success') : $t('Error'),
                    content: (res.message || '') + (res.path ? '<br><small>' + res.path + '</small>' : '')
                });
            }).fail(function () {
                alert({ title: $t('Error'), content: $t('Request failed.') });
            });

            return false; // ✅ extra safety
        });
    };
});
