<script>
    class WarehouseInventoryImportDetail {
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
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get submit_data() {
            return {
                self_inventory_result_id: this.self_inventory_result_id,
                product_id: this.product_id,
                position_id: this.position_id,
                qty: this.qty,
                unit_coefficient: this.unit_coefficient,
                unit_id: this.unit_id
            }
        }
    }
</script>
