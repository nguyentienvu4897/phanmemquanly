
<script>
    class BuyServiceAccountingRequestDetailRequest extends BaseChildClass {
        before(form) {
            this.no_set = ['amount', 'qty']
        }

        after(form) {
            this.qty = form.qty;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.available_qty) value = this.available_qty;
            this._qty = value;
        }


        get amount () {
            return (this._qty || 0) * (this._price || 0)
        }

        get submit_data() {
            return {
                qty: this._qty || 0,
                buy_service_request_id: this.buy_service_request_id,
                buy_service_request_detail_id: this.buy_service_request_detail_id,
                buy_service_contract_detail_request_id: this.buy_service_contract_detail_request_id
            }
        }

    }
</script>
