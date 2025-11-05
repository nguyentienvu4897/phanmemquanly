<script>
    class InlandOrderSummaryProductCustomerDetail2 {
        constructor(obj, parent = null) {
        	this.no_set = ['reduction'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
                this.reduction = obj.reduction;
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

        get reduction() {
            return this._reduction || 0;
        }

        set reduction(value) {
            value = Number(value || 0);
            if (value < 0) value = 0
            if (value > this.qty) value = this.qty;
            this._reduction = value;
        }

        get is_valid() {
            return this.qty - this.reduction >= 0;
        }

        get submit_data() {
            return {
                detail_id: this.detail_id,
                reduction: this.reduction,
                reduction_note: this.reduction_note
            }
        }

        get can_move() {
            return this.detail.adjusted_qty > 0 && this.detail.contract_qty == 0;
        }
    }
</script>
