<script>
    class SelfInventoryRequestAll {
        constructor(object, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'warehouses'];
            this.employees = @json(\App\Employee::getForSelect());
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._created_at = object.created_at;
                this.products = object.products;
            }
            this._warehouses = (object.warehouses || []).map(val => val.id);
            this._company_rentals = (object.company_rentals || []).map(val => val.id);
            this._departments = (object.departments || []).map(val => val.id);
            this._inventory_date_from = object.inventory_date_from || null;
            this._inventory_date_to = object.inventory_date_to || null;
        }

        get created_at() {
            if (!this._created_at) return moment().format('DD/MM/YYYY');
            return moment(this._created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get inventory_date_from() {
            if (!this._inventory_date_from) return null;
            return moment(this._inventory_date_from, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set inventory_date_from(value) {
            if (!value) return this._inventory_date_from = null;
            this._inventory_date_from = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get inventory_date_to() {
            if (!this._inventory_date_to) return null;
            return moment(this._inventory_date_to, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set inventory_date_to(value) {
            if (!value) return this._inventory_date_to = null;
            this._inventory_date_to = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get warehouses() {
            return this._warehouses;
        }

        set warehouses(value) {
            this._warehouses = value;
        }

        get company_rentals() {
            return this._company_rentals;
        }

        set company_rentals(value) {
            this._company_rentals = value;
        }

        get departments() {
            return this._departments;
        }

        set departments(value) {
            this._departments = value;
        }


        get submit_data() {
            return {
                warehouses: this.warehouses,
                company_rentals: this.company_rentals,
                inventory_date_from: this._inventory_date_from,
                inventory_date_to: this._inventory_date_to,
                note: this.note,
                departments: this.departments,
            }
        }


        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get result_documents() {
            return (this.result_attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
