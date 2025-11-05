<script>
    class WarehouseReportProduct {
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

        set qty_total_c(value) {
            this._qty_total_c = value;
        }

        get qty_total_c() {
            return roundNumber(Number(this._qty_total_c) / this.coefficient, 2);
        }

        get warehouse_columns() {
            return Object.keys(this).filter(val => /warehouse_\d+/.test(val));
        }

        getQty(warehouse_column) {
            if (this[warehouse_column]) {
                let qty = roundNumber(Number(this[warehouse_column]) / this.coefficient, 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

    }
</script>
