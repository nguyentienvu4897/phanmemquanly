<script>
    class WrImportResultItem extends BaseChildClass {
        before(form) {
            this.no_set = [
            ];
        }

        after(form) {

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
            this._qty = Number(value);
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

        set delivery_qty (value) {
            this._delivery_qty = Number(value);
        }

        get delivery_qty () {
            return this._delivery_qty || 0;
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                model_id: this.model_id,
                model_name: this.model_name || this.product?.model?.name,
                qty: this.qty || 0,
                delivery_qty: this._delivery_qty || 0,
                note: this.note,
                type: this.type,
            }
        }
    }
</script>
