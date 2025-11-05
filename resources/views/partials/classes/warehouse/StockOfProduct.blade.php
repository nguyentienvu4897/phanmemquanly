<script>
    class StockOfProduct {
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
            return roundNumber(Number(this.total_qty) / this.coefficient, 2);
        }

        get details() {
            return this._details;
        }

        set details(value) {
            this._details = (value || []).map(val => new StockOfProductDetail(val, this));
        }
    }
</script>
