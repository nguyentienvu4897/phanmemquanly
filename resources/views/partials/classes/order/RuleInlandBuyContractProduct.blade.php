<script>
    class RuleInlandBuyContractProduct {
        constructor(item, parent = null) {
        	this.no_set = ['price_after_discount'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
        }

        get supplier_price() {
            return this._supplier_price ? this._supplier_price.toLocaleString('en') : 0;
        }

        set supplier_price(value) {
            this._supplier_price = parseNumberString(value);
        }

        get discount_percent() {
            if (this.discount_percent_dot) return !isUndefined(this._discount_percent) ? this._discount_percent.toLocaleString('en') + this.discount_percent_dot : '';
            return !isUndefined(this._discount_percent) ? numberWithCommas(roundNumber(this._discount_percent, 2)) : '';
        }

        set discount_percent(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.discount_percent_dot = match_dot ? match_dot[0] : null;
            this._discount_percent = roundNumber(parseNumberString(value), 2);
            if (this._discount_percent < 0) this._discount_percent = -this._discount_percent;
        }

        get price_after_discount () {
            return this._supplier_price - (this._supplier_price * this.discount_percent / 100)
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                supplier_price: this._supplier_price || 0,
                note: this.note,
                discount_percent: this._discount_percent || 0,
                price_after_discount: this.price_after_discount
            }
        }
    }
</script>
