<script>
    class ProductExportLotAccounting {
        constructor(object, parent) {
			this.no_set = [''];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }

            if (this.parent.parent.mode == 'create' && !this._qty) {
                this.qty = this.parent.qty;
            }
            if (!this.in_warehouse) this.in_warehouse = 0;
            if (this.parent.parent.mode == 'edit') {
                this.updateStock();
            }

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

            this.updateStock();
        }

        autoFillAccWarehouse = (indexP, indexA) => {
            let self = this;
            console.log(self.parent.parent);
            if (indexP == 0 && indexA == 0) {
                self.parent.parent.products.forEach(function (product) {
                    product.acc_warehouses.forEach(function (acc, index) {
                        if (index == 0) {
                            acc.accounting_warehouse_id = self.accounting_warehouse_id;
                            acc.updateStock();
                            setTimeout(() => {
                                $(`.acc-warehouse-${index}`).val(acc.accounting_warehouse_id).trigger('change');
                            }, 1);
                        }
                    })
                })
            }
        }

        updateStock = () => {
            let self = this;
            if (!this.accounting_warehouse_id) {
                this.in_stock = 0;
                this.in_warehouse = 0;
                this.prepick_qty = 0;
                this.hold_qty = 0;
            } else {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('warehouseInfo.accountingStockOfProduct') }}",
                    data: {
                        employee_id: self.parent.parent?.export_requester_id,
                        accounting_warehouse_id: self.accounting_warehouse_id,
                        customer_id: self.parent.parent?.customer?.id,
                        product_id: self.parent.product_id,
                        unit_id: self.parent.unit_id,
                        firm_contract_id: self.parent.parent?.firm_contract?.id
                    },
                    success: function(response) {
                        if (response.success) {
                            let unit_coefficient = response.data?.unit_coefficient || 1;
                            let in_stock = response.data?.in_stock || 0;
                            let in_warehouse = response.data?.in_warehouse || 0;
                            let prepick_qty = response.data?.prepick_qty || 0;
                            let hold_qty = response.data?.hold_qty || 0;

                            self.in_warehouse = in_warehouse / unit_coefficient;
                            self.prepick_qty = prepick_qty / unit_coefficient;
                            self.hold_qty = hold_qty / unit_coefficient;
                            self.in_stock = (Math.min(in_stock + prepick_qty + hold_qty), in_warehouse) / unit_coefficient;

                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, self.parent.parent.scope);
            }
        }

        get available_qty () {
            let self = this;
            let acc_qty = this.parent.acc_warehouses.reduce((acc, cur) => {
                return acc + (cur != self ? (cur.qty || 0) : 0);
            }, 0);
            return this.parent.qty - acc_qty;
        }

        // get qty() {
        //     return this._qty || 0;
        // }

        // set qty(value) {
        //     value = Number(value);
        //     if (value < 0) value = 0;
        //     if (value > this.available_qty) value = this.available_qty;
        //     this._qty = value;
        // }

        get qty() {
            if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
            return !isUndefined(this._qty) ? this._qty : 0;
        }


        set qty(value) {
            if (value < 0) value = 0;
            if (value > this.available_qty) value = this.available_qty;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? parseFloat(value) : 0;;
        }

        get invalid () {
            // if (this.parent.parent.type == 12) {
            //     return this.qty > this.hold_qty;
            // }
            if (this.parent.parent.is_export_direct) {
                return this.qty > this.in_warehouse;
            }
            return this.qty > this.in_stock;
        }

        get submit_data() {
            return {
                account_has: this.account_has,
                accounting_warehouse_id: this.accounting_warehouse_id,
                qty: this.qty,
                in_stock: this.in_stock || 0,
                export_from_prepick: this.export_from_prepick || 0,
                export_from_stock: this.export_from_stock || 0,
                export_from_hold: this.export_from_hold || 0
            }
        }
    }
</script>
