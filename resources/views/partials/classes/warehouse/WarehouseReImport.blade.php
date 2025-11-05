<script>
    class WarehouseReImport {
        constructor(form, mode = 'edit') {
			this.no_set = ['warehouse_export'];
			this.set_on_parent = ['products', 'warehouse_id', 'type', 'contract', 'customer_type', 'customer_name',
				'customer_address', 'customer_mobile', 'customer_contact_name', 'contact_address',
				'note', 'customer_contact_phone', 'delivery_place', 'warehouse', 'customer', 'receiver', 'tabs'];
            this.mode = mode;
            if (form) {
                this.warehouse_export = form.warehouse_export || {};
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get warehouse_export() {
            return this._warehouse_export;
        }

        set warehouse_export(value) {
            this._warehouse_export = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new WarehouseExportTab(val, this))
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
            this._products = (value || []).map(val => new WarehouseReImportLot(val, this));
        }

        get submit_data() {
            return {
                warehouse_export_id: this. warehouse_export.id,
                note: this.note,
            }
        }

        get has_customer() {
            return this.type == 1 || this.type == 2;
        }

        get has_contract() {
            return this.type == 1 || this.type == 2;
        }
    }
</script>
