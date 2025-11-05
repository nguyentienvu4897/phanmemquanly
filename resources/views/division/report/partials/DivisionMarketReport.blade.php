<script>
    class DivisionMarketReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get departments() {
            return this._departments || [];
        }

        set departments(value) {
            this._departments = (value || []).map(val => new DivisionMarketDeparmentsReport(val, this));
        }

        get rowspan() {
            return (this.departments.length + 1) + this.departments.reduce((acc, cur) => {
                    return acc + (cur.employees.length + 1);
                }, 0) + 1;
        }
    }
</script>
