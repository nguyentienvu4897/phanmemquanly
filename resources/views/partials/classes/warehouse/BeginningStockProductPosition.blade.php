<script>
    class BeginningStockProductPosition {
        constructor(object, parent) {
			this.no_set = [''];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get qty() {
            return this._qty || this.available_qty;
        }

        set qty(value) {
            if (value < 0) value = 0;
            if (value > this.available_qty) value = this.available_qty;
            this._qty = Number(value);
        }

        get available_qty() {
            let acc_qty = 0;
            let self = this;
            this.parent.positions.forEach (function (pos) {
                if (pos != self) {
                    acc_qty += Number(pos._qty || 0);
                }
            });
            return this.parent.qty - acc_qty;
        }

        get submit_data() {
            return {
                qty: this.qty,
                unit_id: this.unit_id || this.parent.unit_id,
                position_id: this.position ? this.position.id : null,
                position_code: this.position ? this.position.code : null,
            }
        }
    }
</script>
