<script>
    class BeginningStockUpdate {
        constructor(object) {
			this.no_set = [''];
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
            if (value < 0) value = 0;
            this._qty = Number(value);
        }

        get submit_data() {
            return {
                qty: this._qty,
                unit_id: this.unit_id || this.parent.unit_id,
            }
        }
    }
</script>
