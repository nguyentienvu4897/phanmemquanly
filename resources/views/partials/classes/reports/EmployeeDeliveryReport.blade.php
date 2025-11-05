<script>
    class EmployeeDeliveryReport {
        constructor(object) {
			this.departments = @json(\App\Model\Common\Department::getForSelect());
			this.employees = EMPLOYEES;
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

        get department_id() {
            return this._department_id;
        }

        set department_id(value) {
            this._department_id = value;
            this.employee_id = '';
        }

        getEmployees() {
            if (!this.department_id) return this.employees;
            return this.employees.filter(val => val.department_id == this.department_id)
        }

        get submit_data() {
            return {
                from_date: this._from_date,
                to_date: this._to_date,
                department_id: this.department_id,
                employee_id: this.employee_id,
                contract_code: this.contract_code,
                product_export_code: this.product_export_code,
            }
        }
    }
</script>
