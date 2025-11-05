<script>
    class InventoryExportDetailAccountingWarehouse extends BaseChildClass {
        before (form) {
            this.no_set = [];
        }

        after (form) {
            this.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect()).filter(val => val.warehouse_id == this.parent.parent.warehouse_id && val.company_id == this.parent.parent.company_id);
            if (this.parent.parent.mode == 'show') {
                this.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());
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
            if (indexP == 0 && indexA == 0) {
                self.parent.parent.details.forEach(function (product) {
                    product.acc_warehouses.forEach(function (acc, index) {
                        if (index == 0) {
                            let exits = acc.accounting_warehouses.find(val => val.id == self.accounting_warehouse_id)
                            if (exits) {
                                acc.accounting_warehouse_id = self.accounting_warehouse_id;
                                acc.updateStock();
                                setTimeout(() => {
                                    $(`.acc-warehouse-${index}`).val(acc.accounting_warehouse_id).trigger('change');
                                }, 1);
                                acc._qty = product.qty;
                            }
                        }
                    })
                })
            }
        }

        updateStock = () => {
            let self = this;
            if (!this.accounting_warehouse_id) {
                this.in_stock = 0;
                this.prepick_qty = 0;
                this.hold_qty = 0;
            } else {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('warehouseInfo.accountingStockOfProduct') }}",
                    data: {
                        employee_id: DEFAULT_USER.id,
                        accounting_warehouse_id: self.accounting_warehouse_id,
                        // customer_id: self.parent.parent?.customer?.id,
                        product_id: self.parent.product_id,
                        unit_id: self.parent.unit_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            self.in_stock = response.data?.in_stock || 0;
                            console.log( self.in_stock);
                            self.prepick_qty = response.data?.prepick_qty || 0;
                            self.hold_qty = response.data?.hold_qty || 0;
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

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.available_qty) value = this.available_qty;
            this._qty = value;
        }


        get submit_data() {
            return {
                qty: this.qty,
                accounting_warehouse_id: this.accounting_warehouse_id
            }
        }
    }
</script>
