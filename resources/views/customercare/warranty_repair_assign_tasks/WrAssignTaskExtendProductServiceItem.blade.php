<script>
    class WrAssignTaskExtendProductServiceItem extends BaseChildClass {
        before(form) {
            console.log(form);
            this.no_set = [];
            this.qty = 0;
        }

        after(form) {
            if (this.parent.parent.parent.mode == 'create') {
                this.note = '';
            }
            if (this.available_qty < 0) this.available_qty = 0;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            if (Number(value) > this.available_qty) value = this.available_qty;
            this._qty = Number(value);
            this.parent.parent.parent.calculateAllItems();
        }

        get unit_name() {
            return this.unit ? this.unit.name : this._unit_name;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        set product_code (value) {
            this._product_code = value;
        }

        get product_code () {
            return this._product_code || this.product?.code;
        }

        set product_name (value) {
            this._product_name = value;
        }

        get product_name () {
            return this._product_name || this.product?.name;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                qty: this.qty,
                note: this.note,
            }
        }
    }
</script>
