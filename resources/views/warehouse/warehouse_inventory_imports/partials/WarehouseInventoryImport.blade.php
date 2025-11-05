<script>
    class WarehouseInventoryImport {
        constructor(object, options = {mode: 'edit', scope: scope}) {
        	this.no_set = ['created_at'];
            this.mode = options.mode;
            this.scope = options.scope;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            console.log(this.details);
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
            this._details = (value || []).map(val => new WarehouseInventoryImportDetail(val, this));
        }

        get submit_data() {
            return {
                warehouse_id: this.warehouse_id,
                self_inventory_id: this.self_inventory_id,
                note: this.note,
                details: this.details.map(val => val.submit_data),
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
