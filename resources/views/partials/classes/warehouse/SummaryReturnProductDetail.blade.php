<script>
    class SummaryReturnProductDetail {
        constructor(product) {
			this.no_set = [];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (this.units) {
                this.unit = this.units[0].unit_id;
            }
        }

        get coefficient() {
            let unit = this.units.find(val => val.unit_id == this.unit);
            if (!unit) return 0;
            return unit.unit_coefficient;
        }


        set shrtg_qty(value) {
            this._shrtg_qty = value ? parseNumberString(value) : '';
        }

        get shrtg_qty() {
            return this._shrtg_qty ?  roundNumber(this._shrtg_qty).toLocaleString('en') : 0;
        }
    }
</script>
