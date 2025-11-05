<script>
    class InventoryImportDetail {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this._acc_warehouses) this._acc_warehouses = [new InventoryImportDetailAccountingWarehouse({qty: this.qty}, this)];
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        set acc_warehouses (value) {
            this._acc_warehouses = (value || []).map(val => new InventoryImportDetailAccountingWarehouse(val, this));
        }

        get acc_warehouses () {
            return this._acc_warehouses || [];
        }

        addAccWarehouse = () => {
            this._acc_warehouses.push(new InventoryImportDetailAccountingWarehouse({}, this));
        }

        removeAccWarehouse = (index) => {
            this._acc_warehouses.splice(index, 1);
        }

        get rowspan () {
            return this.acc_warehouses.length + 1;
        }


        set import_price(value) {
            this._import_price = value ? parseNumberString(value) : 0;
        }

        get import_price() {
            return this._import_price ? this._import_price.toLocaleString('en') : 0;
        }

        get amount_price () {
            return this.qty * (this._import_price || 0);
        }

        get submit_data() {
            return {
                self_inventory_result_id: this.self_inventory_result_id,
                qty: this.qty,
                import_price: this._import_price || 0,
                position_id: this.position_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                unit_coefficient: this.unit_coefficient,
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data)
            }
        }
    }
</script>
