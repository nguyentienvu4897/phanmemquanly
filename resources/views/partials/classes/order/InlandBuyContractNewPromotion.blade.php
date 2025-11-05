<script>
    class InlandBuyContractNewPromotion {
        constructor(product, parent) {
        	this.no_set = ['amount', 'amount_after_discount', 'vat_cost', 'amount_after_vat'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;

        }

        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this.price_dot : '';
            return !isUndefined(this._price) ? this._price.toLocaleString('en') : '';
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 2);
        }

        get price_after_discount() {
            if (this.price_after_discount_dot) return !isUndefined(this._price_after_discount) ? this._price_after_discount.toLocaleString('en') + this.price_after_discount_dot : '';
            return !isUndefined(this._price_after_discount) ? this._price_after_discount.toLocaleString('en') : '';
        }

        set price_after_discount(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_after_discount_dot = match_dot ? match_dot[0] : null;
            this._price_after_discount = roundNumber(parseNumberString(value), 2);
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get amount () {
            return this._qty * this._price;
        }

        get amount_after_discount() {
            return this._qty * this._price_after_discount;
        }

        get vat_cost () {
            return (this.vat_percent || 0) * this.amount_after_discount / 100;
        }

        get amount_after_vat () {
            return (this.amount_after_discount || 0) + (this.vat_cost || 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this._price,
                price_after_discount: this._price_after_discount,
                amount: this.amount,
                amount_after_discount: this.amount_after_discount,
                qty: this._qty,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                amount_after_vat: this.amount_after_vat,
            }
        }
    }
</script>
