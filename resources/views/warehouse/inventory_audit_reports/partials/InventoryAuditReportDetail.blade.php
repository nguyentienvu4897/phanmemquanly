<script>
    class InventoryAuditReportDetail {
        constructor(object, parent) {
			this.no_set = ['employee_cost', 'company_cost'];
            this.parent = parent;
            this.type_handle_price = 1;
            this.employee_cost_percent = 100;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get employee_cost () {
            if (this.type_handle_price == 1) {
                return this.cost_amount * this._employee_cost_percent / 100;
            }
            return this.sell_amount * this._employee_cost_percent / 100;
        }

        get company_cost () {
            if (this.type_handle_price == 1) {
                return this.cost_amount * this._company_cost_percent / 100;
            }
            return this.sell_amount * this._company_cost_percent / 100;
        }

        get sell_amount () {
            return (this.sell_price || 0) * (this.qty || 0);
        }

        get cost_amount () {
            return (this.cost_price || 0) * (this.qty || 0);
        }

        setAccWarehouses () {
            let self = this;
            let accounting_warehouse_ids = (this.accounting_warehouse_ids || '').split(', ').map(id => id.trim()).filter(id => !!id);
            let result = [];
            accounting_warehouse_ids.forEach(id => {
                let acc = self.parent.accounting_warehouses.find(acc => acc.id == id);
                result.push({
                    id: id,
                    acc_warehouse_code: acc.code
                });
            });
            this.acc_warehouses = result;
        }

        set employee_cost_percent (value) {
            if (value) value = Number(value);
            if (value > 100) value = 100;
            this._employee_cost_percent = value;
            this._company_cost_percent = 100 - value;
        }

        get employee_cost_percent () {
            return this._employee_cost_percent || 0;
        }

        set company_cost_percent (value) {
            if (value) value = Number(value);
            if (value > 100) value = 100;
            this._company_cost_percent = value;
            this._employee_cost_percent = 100 - value;
        }

        get company_cost_percent () {
            return this._company_cost_percent || 0;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }


        get submit_data() {
            return {
                self_inventory_id: this.self_inventory_id,
                product_id: this.product_id,
                acc_warehouses: this.acc_warehouses,
                qty: this._qty || 0,
                raw_qty: this.raw_qty,
                sell_price: this.sell_price || 0,
                cost_price: this.cost_price || 0,
                handleable_id: this.handleable_id,
                handleable_type: this.handleable_type,
                handleable_code: this.handleable_code,
                reason: this.reason,
                type_handle_price: this.type_handle_price,
                employee_cost: this.employee_cost || 0,
                employee_cost_percent: this.employee_cost_percent || 0,
                fee_bearer_id: this.fee_bearer_id,
                company_cost: this.company_cost || 0,
                company_cost_percent: this.company_cost_percent || 0,
            }
        }
    }
</script>
