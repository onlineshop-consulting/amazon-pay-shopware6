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

        const form = this.el.closest('form');

        const requestPayload = this._formatFormData(form);
        requestPayload._csrf_token = this.options.addLineItemToken;

        const requestUrl =
            (form ? form.getAttribute('action') : null) ||
            this.options.addLineItemUrl;

        return new Promise((resolve) => {
            fetch(requestUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(requestPayload),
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
     * Takes the current product detail form and prepares the payload for an "add-line-item"-request,
     * containing the complete form data. Bracketed keys (e.g. "lineItems[<id>][quantity]") are
     * expanded into nested objects, all other fields are kept as-is.
     *
     * @param {HTMLFormElement} form
     * @return {Object}
     * @private
     */
    _formatFormData(form) {
        const formData = AmazonPayFormUtil.formToJson(form);

        const payload = {};
        Object.keys(formData).forEach((key) => {
            const path = key.match(/[^[\]]+/g);
            if (!path) {
                return;
            }
            let target = payload;
            for (let i = 0; i < path.length - 1; i++) {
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
        return payload;
    }
}
