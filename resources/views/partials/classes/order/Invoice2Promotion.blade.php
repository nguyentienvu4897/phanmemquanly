<script>
    class Invoice2Promotion {
        constructor(product, parent) {
        	this.no_set = ['amount', 'amount_after_discount'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;

        }

        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? numberWithCommas(this._price) : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : '';
        }

        set price(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundDown(parseNumberString(value), 0) + this.price_dot;
        }

        get price_after_discount() {
            if (this.price_after_discount_dot) return !isUndefined(this._price_after_discount) ? numberWithCommas(this._price_after_discount) : '';
            return !isUndefined(this._price_after_discount) ? numberWithCommas(roundNumber(this._price_after_discount, 4)) : '';
        }

        set price_after_discount(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this.price_after_discount_dot = match_dot ? match_dot[0] : null;
            this._price_after_discount = roundDown(parseNumberString(value), 0) + this.price_after_discount_dot;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get contract_qty () {
            return this.qty - (this.annex_addition_json || []).reduce((acc, cur) => {
                return acc + (cur.qty || 0)
            }, 0);
        }

        get amount () {
            return roundNumber((this._qty || 0) * (this._price || 0), 2);
        }

        get amount_after_discount() {
            return roundNumber((this._qty || 0) * (this._price_after_discount || 0), 2);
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
                customs_declaration: this.customs_declaration ? 1 : 0,
                annex_addition_json: JSON.stringify(this.annex_addition_json || []),

                delivery_expected_time: this.delivery_expected_time,
                expected_time: this.expected_time,
                expected_port: this.expected_port,
                method: this.method,
                guarantee: this.guarantee,
                group_end_port_id: this.group_end_port_id,

                pi_number: this.pi_number,
                pi_date: this.pi_date,
                pi_promotion_id: this.pi_promotion_id,
                buy_contract_promotion_id: this.buy_contract_promotion_id
            }
        }
    }
</script>
