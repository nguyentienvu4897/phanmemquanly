
<script>
    class DivisionMarketDeparmentsReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []).map(val => new DivisionMarketEmployeeReport(val, this));
        }

        get rowspan() {
            return this.employees.length + 2;
        }
    }
</script>
