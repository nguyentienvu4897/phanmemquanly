<script>
    class WarehouseReExport {
        constructor(form, mode = 'edit') {
			this.no_set = ['warehouse_export'];
			this.set_on_parent = ['products', 'warehouse_id', 'type', 'warehouse', 'tabs'];
            this.mode = mode;
            if (form) {
                this.warehouse_import = form.warehouse_import || {};
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get warehouse_import() {
            return this._warehouse_import;
        }

        set warehouse_import(value) {
            this._warehouse_import = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new WarehouseImportTab(val, this))
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WarehouseReExportLot(val, this));
        }

        get submit_data() {
            return {
                warehouse_import_id: this. warehouse_import.id,
                note: this.note,
            }
        }
    }
</script>
