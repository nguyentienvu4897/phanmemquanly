<script>
    class InlandProductArrivedPromotion {
        constructor(product, parent) {
        	this.no_set = ['amount', 'amount_after_discount'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this.old_qty = product.qty;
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
            if (this._quantity_dot) return !isUndefined(this._qty) ? this._qty.toLocaleString('en') + this._quantity_dot : '';
           return !isUndefined(this._qty) ? numberWithCommas(roundNumber(this._qty, 2)) : '';
        }

        set qty(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._quantity_dot = match_dot ? match_dot[0] : null;
            let qty = roundNumber(parseNumberString(value), 2);
            if (qty > this.old_qty) this._qty = roundNumber(this.old_qty, 2);
            this._qty = qty;

        }

        get contract_qty () {
            return this.qty - (this.annex_addition_json || []).reduce((acc, cur) => {
                return acc + (cur.qty || 0)
            }, 0);
        }

        get amount () {
            return this._qty * this._price;
        }

        get amount_after_discount() {
            return this._qty * this._price_after_discount;
        }

        get diffrent_qty() {
            return roundNumber(this.qty - this.qty_arrvied, 2);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                inland_buy_contract_promotion_id: this.id,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                qty_arrvied: this._qty,
                qty: this.old_qty,
                model_id: this.model_id,
                model_name: this.model_name,
                product_code: this.code,
                product_name: this.product_name,
            }
        }
    }
</script>
