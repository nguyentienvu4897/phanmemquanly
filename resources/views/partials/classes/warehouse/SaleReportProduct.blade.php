<script>
    class SaleReportProduct {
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

        get display_qty() {
            return roundNumber(Number(this.export_qty) / this.coefficient, 2);
        }

        get display_export_price() {
            return roundNumber(Number(this.export_price) * this.coefficient, 2);
        }

        get display_price() {
            return roundNumber(Number(this.price) * this.coefficient, 2);
        }
    }
</script>
