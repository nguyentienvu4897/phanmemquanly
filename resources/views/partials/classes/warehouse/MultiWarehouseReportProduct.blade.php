<script>
    class MultiWarehouseReportProduct {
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

        get warehouse_columns() {
            return Object.keys(this).filter(val => /warehouse_\d+/.test(val));
        }

        getQty(warehouse_column) {
            return roundNumber(Number(this[warehouse_column]) / this.coefficient, 2);
        }

        get sum_qty() {
            let sum = this.warehouse_columns.reduce((acc, cur) => {
                return acc + Number(this[cur]);
            }, 0);
            return roundNumber(sum / this.coefficient, 2);
        }
    }
</script>
