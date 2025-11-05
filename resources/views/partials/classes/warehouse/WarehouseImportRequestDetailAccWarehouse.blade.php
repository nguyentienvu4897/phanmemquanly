<script>
    class WarehouseImportRequestDetailAccWarehouse {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get available_qty () {
            let self = this;
            let acc_qty = this.parent.acc_warehouses.reduce((acc, cur) => {
                return acc + (cur != self ? (cur.qty || 0) : 0);
            }, 0);
            return this.parent.qty - acc_qty;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.available_qty) value = this.available_qty;
            this._qty = value;
        }

        accountingWarehouseChangse () {
            let status = true;
            this.parent.acc_warehouses.forEach (val => {
                if (val != this && val.accounting_warehouse_id == this.accounting_warehouse_id) {
                    status = false;
                    return;
                }
            })
            if (!status) {
                toastr.warning('Kho kế toán đã được chọn!');
                this.accounting_warehouse_id = '';
                return false;
            }
        }

        get submit_data() {
            return {
                accounting_warehouse_id: this.accounting_warehouse_id,
                qty: this.qty
            }
        }
    }
</script>
