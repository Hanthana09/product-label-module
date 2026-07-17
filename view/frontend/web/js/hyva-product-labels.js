function hyvaProductLabels(config) {
    return {
        labels: {},
        selectedProductId: null,
        priceData: null,

        grouped: {
            image: [],
            title: [],
            price: []
        },

        async init() {
            if (config.jsonUrl) {
                if (!window.hyvaLabelsCache) {
                    try {
                        window.hyvaLabelsCache = await fetch(config.jsonUrl).then(res => res.json());
                    } catch (e) {
                        window.hyvaLabelsCache = {};
                    }
                }

                this.labels = window.hyvaLabelsCache;
            }

            this.handleConfigurableChange = (event) => {
                this.selectedProductId = event.detail?.productIndex || null;
                this.update();
            };

            window.addEventListener(
                'configurable-selection-changed',
                this.handleConfigurableChange
            );

            this.handlePriceUpdate = (event) => {
                this.priceData = event.detail || null;
                this.update();
            };

            window.addEventListener(
                'update-prices-' + config.productId,
                this.handlePriceUpdate
            );

            this.selectedProductId = this.getInitialProductId();

            this.update();
        },

        getInitialProductId() {
            const input = document.querySelector('[name="selected_configurable_option"]');
            return input && input.value ? input.value : null;
        },

        update() {
            let labelSource = config.labelValue;
            const productId = this.selectedProductId;

            if (productId && config.labelMap?.[productId]) {
                labelSource = config.labelMap[productId];
            }

            const ids = (labelSource || '')
                .toString()
                .split(',')
                .map(v => v.trim())
                .filter(Boolean);

            const resolved = ids
                .map(id => this.labels[id])
                .filter(Boolean)
                .sort((a, b) => (parseInt(a.sort_order || 0, 10) - parseInt(b.sort_order || 0, 10)));

            this.grouped = {
                image: [],
                title: [],
                price: []
            };

            const positionKey = config.isPlp ? 'position_plp' : 'position';

            resolved.forEach(label => {
                const pos = parseInt(label[positionKey], 10);

                if (pos === 0) this.grouped.image.push(label);
                if (pos === 1) this.grouped.title.push(label);
                if (pos === 2) this.grouped.price.push(label);
            });

            const discount = this.getDiscountPercent();

            if (config.showDiscount && discount) {
                const discountText = {
                    label_text: discount,
                    bg_color: config.discountBgColor || '#dc2626',
                    text_color: '#ffffff'
                };

                const pos = parseInt(config.discountLabelPosition, 10);

                if (pos === 0) this.grouped.image.push(discountText);
                if (pos === 1) this.grouped.title.push(discountText);
                if (pos === 2) this.grouped.price.push(discountText);
            }
        },

        getDiscountPercent() {
            const oldPrice = this.priceData?.oldPrice?.amount || 0;
            const finalPrice = this.priceData?.finalPrice?.amount || 0;

            if (oldPrice > 0 && finalPrice > 0 && finalPrice < oldPrice) {
                const pct = Math.round(((oldPrice - finalPrice) / oldPrice) * 100);
                return pct > 0 ? `-${pct}%` : '';
            }

            // fallback for initial load from PHP
            return config.initialDiscountPercent || '';
        },

        destroy() {
            window.removeEventListener(
                'configurable-selection-changed',
                this.handleConfigurableChange
            );

            window.removeEventListener(
                'update-prices-' + config.productId,
                this.handlePriceUpdate
            );
        }
    }
}
