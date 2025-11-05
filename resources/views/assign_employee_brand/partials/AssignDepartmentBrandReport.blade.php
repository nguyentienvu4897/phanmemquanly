
<script>
    class AssignDepartmentBrandReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get employee() {
            return this._employee || [];
        }

        set employee(value) {
            this._employee = (value || []).map(val => new AssignDepartmentEmployeeReport(val, this));
        }
    }
</script>
