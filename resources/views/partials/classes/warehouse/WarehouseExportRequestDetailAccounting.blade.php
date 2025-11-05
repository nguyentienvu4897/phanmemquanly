<script>
    class WarehouseExportRequestDetailAccounting {
        constructor(object, parent) {
			this.no_set = [''];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.in_warehouse) this.in_warehouse = 0;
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
            if (value > this.in_warehouse) value = this.in_warehouse;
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

            this.updateStock();
        }

        updateStock = () => {
            let self = this;
            if (!this.accounting_warehouse_id) {
                this.in_warehouse = 0;
                this.prepick_qty = 0;
            } else {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('warehouseInfo.accountingStockOfProduct') }}",
                    data: {
                        employee_id: DEFAULT_USER.id,
                        accounting_warehouse_id: self.accounting_warehouse_id,
                        customer_id: self.parent.parent.customer_id,
                        product_id: self.parent.product_id,
                        unit_id: self.parent.unit_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            self.in_warehouse = response.data?.in_warehouse || 0;
                            self.prepick_qty = response.data?.prepick_qty || 0;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, self.parent.parent.scope);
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
