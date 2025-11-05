<script>
    class AccountingStockCardProduct {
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
            return roundNumber(this.qty_after / this.coefficient, 2);
        }

        get display_import_qty() {
            return roundNumber(this.import_qty / this.coefficient, 2);
        }

        get display_export_qty() {
            return -roundNumber(Number(this.export_qty) / this.coefficient, 2);
        }

        get details() {
            return this._details;
        }

        set details(value) {
            this._details = (value || []).map(val => new AccountingStockCardProductDetail(val, this));
        }

        get import_value() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.import_value);
            }, 0);
        }

        get export_value() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.export_value);
            }, 0);
        }
    }
</script>
