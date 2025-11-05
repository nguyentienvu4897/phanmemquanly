<script>
    class FirmWarrantyRequestProductItem extends BaseChildClass {
        before (form) {
            this.no_set = [];
        }

        after (form) {
        }

        get qty() {
            return this._qty ? this._qty.toLocaleString('en') : '';
        }

        set qty(value) {
            this._qty = parseNumberString(value);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this._qty || 0,
                note: this.note,
            }
        }



    }
</script>
