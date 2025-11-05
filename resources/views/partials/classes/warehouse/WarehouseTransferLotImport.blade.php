<script>
    class WarehouseTransferLotImport {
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
            if (this.lot.parent.mode == 'init') return this.lot.getRemainImportQty(this);
            let picked = this.lot.import_details.reduce((acc, cur) => {
                if (cur.id != this.id) acc += Number(cur.qty);
                return acc;
            }, 0)
            return this.lot.request_qty - picked;
        }

        get submit_data() {
            return {
                position_id: this.position ? this.position.id : null,
                qty: this.qty
            }
        }
    }
</script>
