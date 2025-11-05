<script>
    class WrAssignTaskProductService extends BaseChildClass {
        before(form) {
            this.no_set = [
            ];
        }

        after(form) {
            if (this.parent.parent.mode == 'create') {
                this.note = '';
            }
            if (this.available_qty < 0) this.available_qty = 0;
            if (!this.qty) this.qty = this.available_qty;
        }

        set cost_id(value) {
            this._cost_id = value;
        }

        get cost_id() {
            return this._cost_id;
        }

        set cost_name(value) {
            this._cost_name = value;
        }

        get cost_name() {
            return this._cost_name;
        }

        set qty(value) {
            if (Number(value) > this.available_qty) value = this.available_qty;
            this._qty = Number(value);
            this.parent.parent.calculateAllServices();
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
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                qty: this.qty,
                note: this.note,
            }
        }
    }
</script>
