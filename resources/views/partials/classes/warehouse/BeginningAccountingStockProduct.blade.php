<script>
    class BeginningAccountingStockProduct {
        constructor(object, parent) {
			this.no_set = ['warehouse_id'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (this.units) this.unit_id = this.units[0].unit_id;
                if (object.unit_id) this.unit_id = object.unit_id;
                if (!this._acc_warehouses) this._acc_warehouses = [new BeginningAccountingStockAccWarehouse({}, this)];
            }
        }

        set acc_warehouses (value) {
            this._acc_warehouses = (value || []).map(val => new BeginningAccountingStockAccWarehouse(val, this));
        }

        get acc_warehouses () {
            return this._acc_warehouses || [];
        }

        addAccWarehouse = () => {
            console.log(111);
            this._acc_warehouses.push(new BeginningAccountingStockAccWarehouse({}, this));
        }

        removeAccWarehouse = (index) => {
            this._acc_warehouses.splice(index, 1);
        }

        get rowSpan () {
            return this.acc_warehouses.length + 1;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                unit_id: this.unit_id,
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data)
            }
        }
    }
</script>
