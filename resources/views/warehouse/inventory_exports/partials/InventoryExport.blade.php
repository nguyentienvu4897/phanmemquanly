<script>
    class InventoryExport extends BaseClass {
        before (form) {
            this.no_set = ['created_at'];
        }

        after (form) {

        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new InventoryExportDetail(val, this));
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                warehouse_inventory_export_id: this.warehouse_inventory_export_id,
                self_inventory_id: this.self_inventory_id,
                warehouse_id: this.warehouse_id,
                note: this.note,
                details: this.details.map(val => val.submit_data),
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
