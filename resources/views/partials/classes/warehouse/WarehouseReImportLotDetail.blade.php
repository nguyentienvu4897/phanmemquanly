<script>
    class WarehouseReImportLotDetail {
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
            this._qty = value;
        }

        get submit_data() {
            return {
            }
        }
    }
</script>
