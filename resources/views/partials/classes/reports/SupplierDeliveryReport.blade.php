<script>
    class SupplierDeliveryReport {
        constructor(object) {
			this.companies = @json(\App\Model\Common\Company::getAll());
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.all_vehicles = @json(\App\Model\Common\Vehicle::getForSelect());
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get from_date() {
            if (!this._from_date) return '';
            return moment(this._from_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set from_date(value) {
            if (!value) return this._from_date = null;
            this._from_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get supplier_type() {
            return this._supplier_type;
        }

        set supplier_type(value) {
            this._supplier_type = value;
            this.company_id = '';
            this.supplier_id = '';
            triggerSelect2();
        }

        get available_vehicles() {
            if (this.supplier_type == 1) {
                if (!this.company_id) return this.all_vehicles.filter(val => val.company_id);
                return this.all_vehicles.filter(val => val.company_id == this.company_id);
            } else if (this.supplier_type == 2) {
                if (!this.supplier_id) return this.all_vehicles.filter(val => val.supplier_id);
                return this.all_vehicles.filter(val => val.owner == this.supplier_id);
            }
            return this.all_vehicles;
        }

        get company_id() {
            return this._company_id;
        }

        set company_id(value) {
            this._company_id = value;
            this.vehicles = [];
        }

        get supplier_id() {
            return this._supplier_id;
        }

        set supplier_id(value) {
            this._supplier_id = value;
            this.vehicles = [];
        }

        getEmployees() {
            if (!this.department_id) return this.employees;
            return this.employees.filter(val => val.department_id == this.department_id)
        }

        get submit_data() {
            return {
                from_date: this._from_date,
                to_date: this._to_date,
                company_id: this.company_id,
                part_id: this.part_id,
                supplier_id: this.supplier_id,
                vehicles: this.vehicles,
                employee_id: this.employee_id,
                department_id: this.department_id,
                delivery_trip_accounting: this.delivery_trip_accounting,
                delivery_trip: this.delivery_trip,
                driver_staff: this.driver_staff,
                payload_id: this.payload_id,
                vehicle_categorie_id: this.vehicle_categorie_id,
                road_id: this.road_id,
                license_plate_id: this.license_plate_id,
                contracts: this.contracts,
                product_export_requests: this.product_export_requests,
                subject_to_charge: this.subject_to_charge
            }
        }

        get supplier_type_valid() {
            if (this.supplier_type == 1 && !this.company_id) return false;
            if (this.supplier_type == 2 && !this.supplier_id) return false;
            return true;
        }

        get can_search() {
            return this.supplier_type_valid;
        }
    }
</script>
