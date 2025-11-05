<script>
    class WarehouseImportLotDetail {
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
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.lot.getRemainQty(this) && this.lot.step == 'tmp') value = this.lot.getRemainQty(this);
            this._qty = value;
        }

        get submit_data() {
            return {
                position_id: this.position ? this.position.id : null,
                qty: this.qty
            }
        }
    }
</script>
