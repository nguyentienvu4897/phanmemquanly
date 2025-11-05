<script>
    class WarehouseExportLotDetail {
        constructor(object, lot) {
			this.no_set = [];
            this.lot = lot;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get qty() {
            if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
            return !isUndefined(this._qty) ? this._qty : 0;
        }


        set qty(value) {
            if (value < 0) value = 0;
            if (value > this.max_qty) value = this.max_qty;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? parseFloat(value) : 0;;
        }

        // get qty() {
        //     return this._qty || 0;
        // }

        // set qty(value) {
        //     value = Number(value);
        //     if (value < 0) value = 0;
        //     if (value > this.max_qty) value = this.max_qty;
        //     this._qty = value;
        // }

        get max_qty() {
            if (this.lot.parent.mode == 'init') return this.lot.getRemainQty(this);
            let picked = this.lot.details.reduce((acc, cur) => {
                if (cur.id != this.id) acc += Number(cur.qty);
                return acc;
            }, 0)
            return this.lot.export_unit_request_qty - picked;
        }

        get submit_data() {
            return {
                position_id: this.position ? this.position.id : null,
                import_lot_id: this.import_lot ? this.import_lot.id : null,
                qty: this.qty
            }
        }

        get data_to_get_stock() {
            return {
                unit_id: this.lot.export_unit_id,
                position_id: this.position ? this.position.id : null,
                import_lot_id: this.import_lot ? this.import_lot.id : null,
            }
        }
    }
</script>
