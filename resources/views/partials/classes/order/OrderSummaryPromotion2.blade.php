<script>
    class OrderSummaryPromotion2 {
        constructor(product, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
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

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                supplier_price: this._supplier_price,
                qty: this._qty
            }
        }
    }
</script>
