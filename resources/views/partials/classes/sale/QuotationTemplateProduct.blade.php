<script>
    class QuotationTemplateProduct extends BaseChildClass {


        before(form) {
            this.no_set = ['account_name']
        }

        after(form) {
            if (!this.unit_id && this.units && this.units.length) this.unit_id = this.units[0].unit_id;
            if (!this.unit_id && this.product.units && this.product.units.length) this.unit_id = this.product.units[0].unit_id;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_id(value) {
            this._unit_id = value;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                qty: this.qty,
                unit_id: this.unit_id,
            }
        }
    }
</script>
