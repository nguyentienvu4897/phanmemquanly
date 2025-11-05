<script>
    class BuyRequestProduct {
        constructor(item, parent = null) {
        	this.no_set = ['expected_time'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                if (item.expected_time) this._expected_time = item.expected_time;
            }
        }

        get hs_code() {
            if (this.parent.mode == 'show') return this._hs_code;
            return (this.product || {}).hs_code;
        }

        set hs_code(value) {
            this._hs_code = value;
        }

        get supplier_price() {
            if (this.supplier_price_dot) return !isUndefined(this._supplier_price) ? this._supplier_price.toLocaleString('en') + this.supplier_price_dot : '';
            return !isUndefined(this._supplier_price) ? this._supplier_price.toLocaleString('en') : '';
        }

        set supplier_price(value) {
            let match_dot = (value || '').match(/\.0*$/);
            this.supplier_price_dot = match_dot ? match_dot[0] : null;
            this._supplier_price = roundNumber(parseNumberString(value), 2);
        }

        get total_amount() {
            return roundNumber(Number(this._supplier_price || 0) * Number(this.qty), 2);
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            if (this.index == 0 && this.parent) {
                for (let i = 1; i < this.parent.products.length; i++) {
                    let product = this.parent.products[i];
                    if (!product.expected_time) product.expected_time = value;
                }
            }
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                supplier_price: this._supplier_price,
                expected_time: this._expected_time,
                note: this.note,
            }
        }
    }
</script>
