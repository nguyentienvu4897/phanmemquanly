<script>
    class WarehouseImportRequestDetail {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            // if (this.acc_warehouses.length == 0) this.acc_warehouses = [{}];
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }


        // set acc_warehouses (value) {
        //     this._acc_warehouses = (value || []).map(val => new WarehouseImportRequestDetailAccWarehouse(val, this));
        // }

        // get acc_warehouses () {
        //     return this._acc_warehouses || [];
        // }

        // addAccWarehouse = () => {
        //     this._acc_warehouses.push(new WarehouseImportRequestDetailAccWarehouse({}, this));
        // }

        // removeAccWarehouse = (index) => {
        //     this._acc_warehouses.splice(index, 1);
        // }

        // get rowSpan () {
        //     return this.acc_warehouses.length + 1;
        // }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_import_request_detail_id: this.product_import_request_detail_id,
                // acc_warehouses: this.acc_warehouses.map(val => val.submit_data)
            }
        }
    }
</script>
