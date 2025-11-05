
<script>
    class AssignDepartmentEmployeeReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get brands() {
            return this._brands || [];
        }

        set brands(value) {
            this._brands = (value || []).map(val => new AssignDepartmentEmployeeBrandReport(val, this));
        }
    }
</script>
