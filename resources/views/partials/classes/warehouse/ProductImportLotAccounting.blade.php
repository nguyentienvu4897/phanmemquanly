<script>
    class ProductImportLotAccounting {
        constructor(object, parent) {
			this.no_set = [''];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (this.parent.parent.mode == 'create') {
                this.qty = this.parent.qty;
                if (this.parent.parent.type == 8 || this.parent.parent.type == 10) {
                    this.account_debt = 1561;
                }
            }
        }

        get available_qty () {
            let self = this;
            let acc_qty = this.parent.acc_warehouses.reduce((acc, cur) => {
                return acc + (cur != self ? Number(cur.qty || 0) : 0);
            }, 0);
            return this.parent.qty - acc_qty;
        }

        get qty() {
            return Number(this._qty || 0);
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.available_qty) value = this.available_qty;
            this._qty = value;
        }

        accountingWarehouseChange = () => {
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

        autoFillAccWarehouse = (indexP, indexA) => {
            let self = this;
            if (indexP == 0 && indexA == 0) {
                self.parent.parent.products.forEach(function (product) {
                    product.acc_warehouses.forEach(function (acc, index) {
                        if (index == 0) {
                            acc.accounting_warehouse_id = self.accounting_warehouse_id;
                            setTimeout(() => {
                                $(`.acc-warehouse-${index}`).val(acc.accounting_warehouse_id).trigger('change');
                            }, 1);
                        }
                    })
                })
            }
        }

        get submit_data() {
            return {
                accounting_warehouse_id: this.accounting_warehouse_id,
                qty: this.qty,
                account_debt: this.account_debt
            }
        }
    }
</script>
