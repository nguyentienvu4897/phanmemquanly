<script>
    class DivisionMarketDepartment {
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

        get provinces() {
            return this._provinces || [];
        }

        set provinces(value) {
            this._provinces = (value || []).map(val => new DivisionMarketDepartmentProvince(val, this));
        }

        get histories() {
            return this._histories || [];
        }

        set histories(value) {
            this._histories = value;
        }

        get division_department_id() {
            return this._division_department_id || [];
        }

        set division_department_id(value) {
            this._division_department_id = value;
        }

        addProvince() {
            if (!this._provinces) this._provinces = [];
            this._provinces.push(new DivisionMarketDepartmentProvince({}, this));
        }

        removePovince(index) {
            this._provinces.splice(index, 1);
        }

        get submit_data() {
            return {
                division_department_id: this.division_department_id,
                note: this.note,
                provinces: this.provinces.map(val => val.submit_data)
            }
        }



    }
</script>
