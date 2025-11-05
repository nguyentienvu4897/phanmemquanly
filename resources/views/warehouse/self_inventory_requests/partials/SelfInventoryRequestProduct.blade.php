<script>
    class SelfInventoryRequestProduct {
        constructor(object, parent) {
			this.no_set = ['acc_warehouses'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.acc_warehouses = object.acc_warehouses;
        }

        get acc_warehouses() {
            return this._accounting_warehouses || [];
        }

        set acc_warehouses(value) {
            this._accounting_warehouses = (value || []).map(val => new SelfInventoryRequestProductAccountingWarehouse(val, this));
        }

        get rowspan () {
            return this.acc_warehouses.length + 1;
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data),
                qty: this.qty
            }
        }

        get data_to_get_stock() {
            return this.acc_warehouses.reduce((acc, cur) => {
                return [...acc, ...cur.data_to_get_stock];
            }, [])
        }
    }
</script>
