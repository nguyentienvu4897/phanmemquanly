<script>
    class SelfInventoryRequestProductAccountingWarehouse {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get submit_data() {
            return {
                accounting_warehouse_id: this.accounting_warehouse_id,
                qty: this.qty,
            }
        }

    }
</script>
