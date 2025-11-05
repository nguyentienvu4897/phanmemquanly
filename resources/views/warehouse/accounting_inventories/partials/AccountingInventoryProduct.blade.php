<script>
    class AccountingInventoryProduct {
        constructor(object, parent) {
			this.no_set = ['diff_inventory_position_qty', 'diff_stock_qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this._real_inventory_qty) this._real_inventory_qty = this.qty;
        }

        get acc_warehouses() {
            return this._acc_warehouses || [];
        }

        set acc_warehouses(value) {
            this._acc_warehouses = (value || []).map(val => new AccountingInventoryProductWarehouse(val, this));
        }

        get positions() {
            return this._positions || [];
        }

        set positions(value) {
            this._positions = (value || []).map(val => new AccountingInventoryProductPosition(val, this));
        }

        get rowspan() {
            return this.acc_warehouses.length + 1;
        }

        get rowspanPos() {
            return this.positions.length + 1;
        }

        set qty (value) {
            this._qty = Number(value);
        }

        get qty () {
            if (this._qty) return this._qty;
            return this.acc_warehouses.reduce((acc, cur) => {
                return acc + Number(cur.qty || 0);
            }, 0);
        }

        set real_inventory_qty (value) {
            this._real_inventory_qty = Number(value);
        }

        get real_inventory_qty () {
            return this._real_inventory_qty || 0;
        }

        get diff_inventory_position_qty () {
            return this.positions.reduce((acc, cur) => {
                return acc + Number(cur.real_inventory_qty || 0)
            }, 0) - this.qty;
        }

        get diff_stock_qty () {
            return this.qty - this.real_inventory_qty;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                model_id: this.model_id,
                qty: this.qty,
                real_inventory_qty: this.real_inventory_qty,
                diff_inventory_position_qty: this.diff_inventory_position_qty,
                diff_stock_qty: this.diff_stock_qty,
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data),
                positions: this.positions.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return {
                product_id: this.product_id
            }
        }
    }
</script>
