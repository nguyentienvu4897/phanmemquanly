<script>
    class ProductInPrepick {
        constructor(product) {
			this.no_set = [];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            this.unit = this.units[0].unit_id;
        }

        get coefficient() {
            let unit = this.units.find(val => val.unit_id == this.unit);
            if (!unit) return 0;
            return unit.unit_coefficient;
        }

        get display_total_qty() {
            return roundDown(Number(this.total_qty) / this.coefficient, 2);
        }

        get display_qty() {
            return roundDown(Number(this.qty) / this.coefficient, 2);
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            if (!value) return this._details = [];
            let group = value.reduce((acc, cur) => {
                if (!acc[cur.employee_id]) {
                    acc[cur.employee_id] = {
                        employee: cur.employee,
                        company_id: cur.company_id,
                        items: []
                    }
                }
                acc[cur.employee_id].items.push(cur);
                return acc;
            }, {});
            let data = Object.keys(group).map(key => group[key]);
            this._details = data.map(val => new ProductInPrepickDetail(val, this));
        }
    }
</script>
