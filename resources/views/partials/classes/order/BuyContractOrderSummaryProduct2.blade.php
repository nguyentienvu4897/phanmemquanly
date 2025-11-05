<script>
    class BuyContractOrderSummaryProduct2 {
        constructor(product, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (this._new_qty == null) this._new_qty = this.addition - this.contract_qty;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get currency() {
            return this.parent.currency;
        }

        get current_qty() {
            return this._current_qty || 0;
        }

        set current_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._current_qty = value;
        }

        get addition() {
            return this._addition || 0;
        }

        set addition(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._addition = value;
        }

        get new_qty() {
            return this._new_qty || 0;
        }

        set new_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._new_qty = value;
            this.parent.parent.calculateProducts();
        }

        set details(value) {
            this._details = (value || []).map(val => new BuyContractOrderSummaryProductDetail2(val, this));
        }

        get details() {
            return this._details || [];
        }

        get supplier_rowspan() {
            return this.details.reduce((acc, cur) => {
                return acc + (cur.supplier_rowspan + 1);
            }, 0) + 1 + (this.addition > 0 ? 1 : 0);
        }

        get product_details() {
            return this.details.reduce((acc, cur) => {
                return [...acc, ...cur.customers]
            }, []);
        }

        get is_valid() {
            return this.new_qty - this.current_qty <= this.addition - this.contract_qty;
        }
    }
</script>
