<script>
    class WarehouseReportProductLocationDetail {
        constructor(product, parent) {
			this.no_set = [];
            this.parent = parent;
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

        set qty_after(value) {
            this._qty_after = value;
        }

        get qty_after () {
            return (parseInt(this._qty_after) != 0) ? roundNumber(this._qty_after / this.coefficient, 2).toLocaleString('en') : '-';
        }

        set qty_after_c(value) {
            this._qty_after_c = value;
        }

        get qty_after_c () {
            return (parseInt(this._qty_after_c) != 0) ? roundNumber(this._qty_after_c / this.coefficient, 2).toLocaleString('en') : '-';
        }
    }
</script>
