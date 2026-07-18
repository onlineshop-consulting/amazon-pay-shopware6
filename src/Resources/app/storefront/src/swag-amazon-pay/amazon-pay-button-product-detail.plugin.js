const Plugin = window.PluginBaseClass;
import FormSerializeUtil from 'src/utility/form/form-serialize.util';

import AmazonPayFormUtil from '../utils/amazon-pay-form-util';

export default class AmazonPayButtonProductDetailPlugin extends Plugin {
    static options = {
        addLineItemUrl: '',
        addLineItemToken: '',
    };

    static buttonPlugin;

    static httpClient;

    init() {
        this.buttonPlugin =
            window.PluginManager.getPluginInstances('AmazonPayButton')[0];
        this.buttonPlugin.beforeInitCheckout =
            this._getAddProductPromise.bind(this);
    }

    /**
     * @return {Promise}
     * @private
     */
    _getAddProductPromise() {
        this.$emitter.publish(
            'swagAmazonPayProductDetail_beforeAddProductToCart'
        );

        const formattedLineItems = this._formatLineItems();
        formattedLineItems._csrf_token = this.options.addLineItemToken;

        return new Promise((resolve) => {
            fetch(this.options.addLineItemUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formattedLineItems),
            })
                .then((response) => response.text())
                .then((_response) => {
                    {
                        resolve();
                        this.$emitter.publish(
                            'swagAmazonPayProductDetail_afterAddProductToCart'
                        );
                    }
                });
        });
    }

    /**
     * Takes the current product detail form and prepares the payload for an "add-line-item"-request.
     *
     * @return {Object}
     * @private
     */
    _formatLineItems() {
        const formData = AmazonPayFormUtil.formToJson(this.el.closest('form'));

        const formattedLineItems = {};
        Object.keys(formData).forEach((key) => {
            if (!key.startsWith('lineItems[')) {
                return;
            }
            const path = key.match(/[^[\]]+/g);
            if (!path) {
                return;
            }
            let target = formattedLineItems;
            for (let i = 1; i < path.length - 1; i++) {
                const segment = path[i];
                if (
                    typeof target[segment] !== 'object' ||
                    target[segment] === null
                ) {
                    target[segment] = {};
                }
                target = target[segment];
            }
            target[path[path.length - 1]] = formData[key];
        });
        return {
            lineItems: formattedLineItems,
        };
    }
}
