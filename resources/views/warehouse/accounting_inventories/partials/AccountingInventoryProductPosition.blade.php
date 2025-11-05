<script>
    class AccountingInventoryProductPosition {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this._real_inventory_qty) this._real_inventory_qty = this.qty;
        }

        set real_inventory_qty (value) {
            this._real_inventory_qty = Number(value);
        }

        get real_inventory_qty () {
            return this._real_inventory_qty || 0;
        }

        get invalid () {
            return this.real_inventory_qty != this.qty;
        }

        get submit_data() {
            return {
                position_id: this.position_id,
                qty: this.qty,
                real_inventory_qty: this.real_inventory_qty
            }
        }

    }
</script>
