<script>
    class AssignDepartment {
        constructor(object) {
            this.no_set = ['created_at'];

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

        get brands() {
            return this._brands || [];
        }

        set brands(value) {
            this._brands = (value || []).map(val => new AssignDepartmentBrand(val, this));
        }

        addBrand() {
            if (!this._brands) this._brands = [];
            this._brands.push(new AssignDepartmentBrand({}, this));
        }

        removeBrand(index) {
            this._brands.splice(index, 1);
        }

        get submit_data() {
            return {
                department_in_charge_id: this.department_id,
                note: this.note,
                brands: this.brands.map(val => val.submit_data)
            }
        }



    }
</script>
