<script>
    class AccountingInventoryProductWarehouse {
        constructor(object, parent) {
			this.no_set = ['diff_qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this._real_inventory_qty) this.real_inventory_qty = this.qty;
        }

        set real_inventory_qty (value) {
            if (value > this.qty) value = this.qty;
            if (value > this.available_inventory_qty) value = this.available_inventory_qty;
            this._real_inventory_qty = Number(value);
        }

        get real_inventory_qty () {
            return this._real_inventory_qty || 0;
        }

        get available_inventory_qty () {
            let self = this;
            let acc_qty = this.parent.acc_warehouses.reduce((acc, cur) => {
                return acc + (cur != self ? Number(cur.real_inventory_qty || 0) : 0);
            }, 0);
            return this.parent.qty - acc_qty;
        }

        get invalid () {
            return this.real_inventory_qty != this.qty;
        }

        get diff_qty () {
            return this.real_inventory_qty - this.qty;
        }

        get submit_data() {
            return {
                accounting_warehouse_id: this.accounting_warehouse_id,
                qty: this.qty,
                real_inventory_qty: this.real_inventory_qty,
                diff_qty: this.diff_qty
            }
        }

    }
</script>
