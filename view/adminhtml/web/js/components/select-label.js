define([
    'Magento_Ui/js/form/element/ui-select',
    'uiRegistry'
], function (Select, registry) {
    'use strict';

    return Select.extend({

        /**
         * Parse data and set it to options.
         *
         * @param {Object} data - Response data object.
         * @returns {Object}
         */
        setParsed: function (data) {
            var option = this.parseData(data);

            if (data.error) {
                return this;
            }

            // existing behavior
            this.options([]);
            this.setOption(option);
            this.set('newOption', option);

            // NEW: save label text
            this._setLabelText(option.label);

            return this;
        },

        /**
         * Normalize option object.
         *
         * @param {Object} data - Option object.
         * @returns {Object}
         */
        parseData: function (data) {
            return {
                value: data.option_id.value,
                label: data.option_id.label
            };
        },

        /**
         * Handle normal select change (when options already exist)
         */
        onUpdate: function (value) {
            this._super();

            var labelText = '';
            var opts = this.options() || [];

            opts.some(function (opt) {
                if (String(opt.value) === String(value)) {
                    labelText = opt.label;
                    return true;
                }
                return false;
            });

            this._setLabelText(labelText);
            return this;
        },

        /**
         * Write selected label text into hidden field `label_text`
         */
        _setLabelText: function (labelText) {
            labelText = labelText || '';

            /**
             * Preferred way: same data source, sibling field
             * dataScope example: option_id
             * sibling scope: label_text
             */
            if (this.source && this.dataScope) {
                var scopeRoot = this.dataScope.replace(/option_id$/, '');
                this.source.set(scopeRoot + 'label_text', labelText);
            }

            /**
             * Fallback: try uiRegistry (safe)
             */
            var fieldName = this.name.replace('option_id', 'label_text');
            registry.get(fieldName, function (field) {
                field.value(labelText);
            });
        }
    });
});
