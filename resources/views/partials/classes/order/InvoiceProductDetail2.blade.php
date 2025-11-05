<script>
    class InvoiceProductDetail2 {
        constructor(item, parent = null) {
        	this.no_set = ['amount', 'date_needed'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
            if (item.date_needed) {
                this._date_needed = item.date_needed;
            }
            this.qty_old = this.qty;
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get price() {
            if (this._price_dot) return !isUndefined(this._price) ? numberWithCommas(this._price) : '';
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
            this._price_dot = match_dot ? match_dot[0] : null;
            this._price = roundDown(parseNumberString(value), 0) + this._price_dot;
        }

        get amount() {
            return roundNumber((this._qty || 0) * (this._price || 0), 2);
        }

        get submit_data() {
            return {
                buy_contract_detail2_id: this.buy_contract_detail2_id,
                order_request2_id: this.order_request2_id,
                qty: this._qty,
                qty_old: this.qty_old,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                price: this._price,
                amount: this.amount,
                type: this.type,
                request_note: this.request_note,
                date_needed: this._date_needed,
                annex_addition_code: this.annex_addition_code,
            }
        }
    }
</script>
