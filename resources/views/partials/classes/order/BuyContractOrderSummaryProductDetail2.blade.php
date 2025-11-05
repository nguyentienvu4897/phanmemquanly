<script>
    class BuyContractOrderSummaryProductDetail2 {
        constructor(obj, parent) {
			this.no_set = ['reduction'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        set customers(value) {
            this._customers = (value || []).map(val => new BuyContractOrderSummaryProductCustomerDetail2(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get supplier_rowspan() {
            return this.customers.length + 1;
        }
    }
</script>
