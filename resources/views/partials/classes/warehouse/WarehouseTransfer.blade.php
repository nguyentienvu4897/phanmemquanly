<script>
    class WarehouseTransfer {
        constructor(form, mode = 'edit') {
			this.no_set = ['warehouse_export_request'];
			this.set_on_parent = ['products', 'warehouse_id', 'import_warehouse_id'];
            this.mode = mode;
            if (form) {
                this.warehouse_export_request = form.warehouse_export_request || {};
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get warehouse_export_request() {
            return this._warehouse_export_request;
        }

        set warehouse_export_request(value) {
            this._warehouse_export_request = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WarehouseTransferLot(val, this));
        }

        get submit_data() {
            return {
                note: this.note,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
