<script>
    class DivisionMarketDepartment {
        constructor(object, options = {mode: 'edit'}) {
            this.no_set = ['created_at'];
            this.scope = options.scope;
            this.mode = options.mode;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (object.created_at) this._created_at = object.created_at;
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }


        get histories() {
            return this._histories || [];
        }

        set histories(value) {
            this._histories = value;
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []).map(val => new DivisionMarketEmployee(val, this));
        }

        get division_department_id() {
            return this._division_department_id || [];
        }

        set division_department_id(value) {
            this._division_department_id = value;
        }

        removeEmployee(index) {
            this._employees.splice(index, 1);
        }

        get submit_data() {
            return {
                division_department_id: this.division_department_id,
                note: this.note,
                employees: this.employees.map(val => val.submit_data)
            }
        }
    }
</script>
