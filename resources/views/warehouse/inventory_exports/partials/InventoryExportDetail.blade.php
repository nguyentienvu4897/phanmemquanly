<script>
    class InventoryExportDetail extends BaseChildClass {
        before (form) {
            this.no_set = [];
            if (this.parent.mode == 'create') {
                this.company_id = form.import_lot.company_id
            }
        }

        after (form) {
            if (!this._acc_warehouses) this._acc_warehouses = [new InventoryExportDetailAccountingWarehouse({}, this)];
            console.log(form);
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        set acc_warehouses (value) {
            this._acc_warehouses = (value || []).map(val => new InventoryExportDetailAccountingWarehouse(val, this));
        }

        get acc_warehouses () {
            return this._acc_warehouses || [];
        }

        addAccWarehouse = () => {
            this._acc_warehouses.push(new InventoryExportDetailAccountingWarehouse({}, this));
        }

        removeAccWarehouse = (index) => {
            this._acc_warehouses.splice(index, 1);
        }

        get rowspan () {
            return this.acc_warehouses.length + 1;
        }


        set price(value) {
            this._price = value ? parseNumberString(value) : 0;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        get amount_price () {
            return this.qty * (this._price || 0);
        }

        get amount_export_price () {
            return this.qty * (this.export_price || 0);
        }

        get submit_data() {
            return {
                self_inventory_result_id: this.self_inventory_result_id,
                company_id: this.company_id,
                qty: this.qty,
                price: this._price || 0,
                position_id: this.position_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data)
            }
        }
    }
</script>
