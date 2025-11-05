<script>
    class SplitExportRequestProductRecipe {
        constructor(object, parent) {
			this.no_set = ['qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get base_qty() {
            return this._base_qty || 0;
        }

        set base_qty(value) {
            this._base_qty = Number(value);
        }

        get qty() {
            return this.base_qty * this.parent.qty * this.parent.unit_coefficient;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                base_qty: this.base_qty
            }
        }

        get data_to_group() {
            return {
                ...this,
                qty: this.qty
            }
        }
    }
</script>
