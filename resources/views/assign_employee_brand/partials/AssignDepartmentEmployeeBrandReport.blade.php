
<script>
    class AssignDepartmentEmployeeBrandReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get manufactures() {
            return this._manufactures || [];
        }

        set manufactures(value) {
            this._manufactures = (value || []).map(val => new AssignDepartmentEmployeeManufacturesReport(val, this));
        }

        get rowspan() {
            return this.manufactures.length + 2;
        }
    }
</script>
