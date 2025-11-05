<script>
    class FirmWarrantyRequestProductCost extends BaseChildClass {
        before (form) {
            this.no_set = [];
        }

        after (form) {
        }

        get amount() {
            return this._amount ? this._amount.toLocaleString('en') : '';
        }

        set amount(value) {
            this._amount = parseNumberString(value);
        }

        get submit_data() {
            return {
                cost_name: this.cost_name,
                amount: this._amount || 0,
            }
        }



    }
</script>
