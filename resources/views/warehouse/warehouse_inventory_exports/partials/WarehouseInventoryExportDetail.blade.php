<script>
    class WarehouseInventoryExportDetail {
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

        set price(value) {
            this._price = value ? parseNumberString(value) : 0;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        get amount_price () {
            return this.qty * (this._price || 0);
        }

        get submit_data() {
            return {
                self_inventory_result_id: this.self_inventory_result_id,
                product_id: this.product_id,
                position_id: this.position_id,
                import_lot_id: this.import_lot_id,
                qty: this.qty,
                price: this._price || 0,
                unit_coefficient: this.unit_coefficient,
                unit_id: this.unit_id
            }
        }
    }
</script>
