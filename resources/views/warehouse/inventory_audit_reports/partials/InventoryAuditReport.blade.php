<script>
    class InventoryAuditReport {
        constructor(object) {
        	this.no_set = ['created_at'];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.accounting_warehouses = @json( App\Model\Warehouse\AccountingWarehouse::getForSelect());
            this._date_from = object.date_from ? moment(object.date_from, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
            this._date_to = object.date_to ? moment(object.date_to, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
            console.log(this._details);
        }

        set date_from (value) {
            if (!value) return this._date_from = null;
            this._date_from = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get date_from () {
            if (!this._date_from) return null;
            return moment(this._date_from, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_to (value) {
            if (!value) return this._date_to = null;
            this._date_to = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get date_to () {
            if (!this._date_to) return null;
            return moment(this._date_to, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get details() {
            let inventory_checked = (this.inventory || []).filter(val => val.selected).map(val => val.self_inventory_id);
            return (this._details || []).filter(val => arrayInclude(inventory_checked, val.self_inventory_id));
        }

        set details(value) {
            this._details = (value || []).map(val => new InventoryAuditReportDetail(val, this));
        }

        get surplus () {
            return (this.details || []).filter(val => val.raw_qty > 0);
        }

        get deficients () {
            return (this.details || []).filter(val => val.raw_qty < 0);
        }

        setInventory () {
            let inventory = [];
            (this._details || []).forEach(val => {
                let exist = inventory.find(i => val.self_inventory_id == i.self_inventory_id);
                if (!exist) {
                    inventory.push({
                        self_inventory_id: val.self_inventory_id,
                        self_inventory_code: val.self_inventory_code,
                        selected: true
                    })
                }
            });
            this.inventory = inventory;
        }

        get submit_data() {
            return {
                date_from: this._date_from,
                date_to: this._date_to,
                inventory: this.inventory,
                warehouse_id: this.warehouse_id,
                note: this.note,
                details: this.details.map(val => val.submit_data),
                surplus: this.surplus.map(val => val.submit_data),
                deficients: this.deficients.map(val => val.submit_data)
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
