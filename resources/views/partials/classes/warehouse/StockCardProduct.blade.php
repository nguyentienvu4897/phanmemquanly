<script>
    class StockCardProduct {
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

        get display_qty_before() {
            return roundNumber(Number(this.qty_before) / this.coefficient, 2);
        }

        get display_qty_after() {
            return roundNumber(Number(this.qty_after) / this.coefficient, 2);
        }

        get display_import_qty() {
            return roundNumber(Number(this.import_qty) / this.coefficient, 2);
        }

        get display_export_qty() {
            return -roundNumber(Number(this.export_qty) / this.coefficient, 2);
        }

        get display_transfer_import_qty() {
            return roundNumber(Number(this.transfer_import_qty) / this.coefficient, 2);
        }

        get display_transfer_export_qty() {
            return -roundNumber(Number(this.transfer_export_qty) / this.coefficient, 2);
        }

        get details() {
            return this._details;
        }

        set details(value) {
            this._details = (value || []).map(val => new StockCardProductDetail(val, this));
        }
    }
</script>
