<script>
    class BuyContractOrderSummaryProductCustomerDetail2 {
        constructor(obj, parent) {
        	this.no_set = ['qty'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
            }
            if (this._new_qty == null && this.status == 1) this._new_qty = this.detail.adjusted_qty - this.detail.contract_qty;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get currency() {
            return this.parent.parent.parent.currency;
        }

        get current_qty() {
            return this._current_qty || 0;
        }

        set current_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._current_qty = value;
        }

        get new_qty() {
            return this._new_qty || 0;
        }

        set new_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._new_qty = value;
            this.parent.parent.parent.parent.calculateProducts();
        }

        get is_valid() {
            return this.new_qty - this.current_qty <= this.detail.adjusted_qty - this.detail.contract_qty;
        }
    }
</script>
