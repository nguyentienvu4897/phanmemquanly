<script>
    class InlandOrderRequestBuyerProduct {
        constructor(obj, parent) {
			this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            this._qty = value;
        }

        get total_supplier_price() {
            return this.qty * this.product.supplier_price;
        }

        get total_suggest_price() {
            return this.qty * this.product.suggest_price;
        }

        get total_diff_price() {
            return this.total_supplier_price - this.total_suggest_price;
        }

        get diff_price() {
            return this.product.supplier_price - this.product.suggest_price;
        }
    }
</script>
