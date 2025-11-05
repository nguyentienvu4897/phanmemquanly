<script>
    class WrAssignTaskProductItem extends BaseChildClass {
        before(form) {
            this.no_set = [
            ];
        }

        after(form) {
            if (this.parent.parent.mode == 'create') {
                this.note = '';
            }
            if (this.available_qty < 0) this.available_qty = 0;
        }

        set product_id(value) {
            this._product_id = value;
        }

        get product_id() {
            return this._product_id;
        }

        set unit_id(value) {
            this._unit_id = value;
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get unit_name() {
            return this._unit_name;
        }

        set product_name(value) {
            this._product_name = value;
        }

        get product_name() {
            return this._product_name;
        }

        set product_code(value) {
            this._product_code = value;
        }

        get product_code() {
            return this._product_code || this.product?.code;
        }

        set qty(value) {
            if (Number(value) > this.available_qty) value = this.available_qty;
            this._qty = value.toLocaleString('en');

            this.parent.parent.calculateAllItems();
        }

        get qty() {
            return this._qty || 0;
        }

        set note(value) {
            this._note = value;
        }

        get note() {
            return this._note;
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                model_id: this.model_id,
                model_name: this.model_name || this.product.model.name,
                qty: this.qty,
                note: this.note,
            }
        }
    }
</script>
