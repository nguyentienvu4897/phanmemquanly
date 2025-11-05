<script>
    class InventoryProductPositionDetail {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get real_qty() {
            return this._real_qty;
        }

        set real_qty(value) {
            this._real_qty = Number(value);
        }

        get submit_data() {
            return {
                id: this.id,
                import_lot_id: this.import_lot_id,
                qty: this._qty,
                real_qty: this._real_qty
            }
        }

        get data_to_get_stock() {
            return {
                import_lot_id: this.import_lot_id,
                unit_id: this.parent.parent.unit_id,
                position_id: this.parent.position_id,
            };
        }

        get handles() {
            return this._handles || [];
        }

        set handles(value) {
            this._handles = (value || []).map(val => new InventoryDetailHandle(val, this));
        }

        get can_handle() {
            return this.handled_qty < Math.abs(this.real_qty - this.qty);
        }
    }
</script>
