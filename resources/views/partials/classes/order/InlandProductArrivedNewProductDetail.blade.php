<script>
    class InlandProductArrivedNewProductDetail {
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
            if (value > this.contract_qty) value = this.contract_qty;
            this._qty = value;
        }

        get price() {
            if (this._price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this._price_dot : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : '';
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 4);
        }

        get amount() {
            return (this._qty || 0) * (this._price || 0);
        }

        get submit_data() {
            return {
                inland_buy_contract_new_detail_id: this.inland_buy_contract_new_detail_id,
                inland_order_request_new_id: this.inland_order_request_new_id,
                qty: this._qty,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                price: this._price,
                amount: this.amount,
                type: this.type,
                request_note: this.request_note,
                date_needed: this._date_needed,
            }
        }
    }
</script>
