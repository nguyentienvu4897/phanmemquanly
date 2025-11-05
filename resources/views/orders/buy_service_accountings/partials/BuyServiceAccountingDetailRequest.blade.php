
<script>
    class BuyServiceAccountingDetailRequest extends BaseChildClass {
        before(form) {
            this.no_set = ['']
        }

        after(form) {

        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.request_qty) value = this.request_qty;
            this._qty = value;
        }



        get submit_data() {
            return {
                qty: this._qty || 0,
                buy_service_request_id: this.buy_service_request_id,
                buy_service_request_detail_id: this.buy_service_request_detail_id,
                buy_service_accounting_request_detail_request_id: this.buy_service_accounting_request_detail_request_id
            }
        }

    }
</script>
