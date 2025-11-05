<script>
    class WarehouseTransferLotExport {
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
            return this._qty || '';
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.max_qty) value = this.max_qty;
            this._qty = value;
        }

        get max_qty() {
            if (this.lot.parent.mode == 'init') return this.lot.getRemainExportQty(this);
            let picked = this.lot.export_details.reduce((acc, cur) => {
                if (cur.id != this.id) acc += Number(cur.qty);
                return acc;
            }, 0)
            return this.lot.request_qty - picked;
        }

        get submit_data() {
            return {
                position_id: this.position ? this.position.id : null,
                import_lot_id: this.import_lot ? this.import_lot.id : null,
                qty: this.qty
            }
        }
    }
</script>
