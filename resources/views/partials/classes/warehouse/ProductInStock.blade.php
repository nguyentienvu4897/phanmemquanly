<script>
    class ProductInStock {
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
            if (parseFloat(this.total_qty) !== 0) {
                return roundDown(Number(this.total_qty) / this.coefficient, 2).toLocaleString('en');
            } else {
                return '-';
            }
        }

        get display_qty_before() {
            if (parseFloat(this.qty_before) !== 0) {
                return roundDown(Number(this.qty_before) / this.coefficient, 2).toLocaleString('en');
            } else {
                return '-';
            }
        }

        get display_qty_after() {
            let qty_after = parseFloat(this.qty_before) + parseFloat(this.import_qty) + parseFloat(this.export_qty);
            return (qty_after !== 0) ? roundDown(Number(qty_after) / this.coefficient, 2).toLocaleString('en') : '-';
        }

        get display_import_qty() {
            if (parseFloat(this.import_qty) !== 0) {
                return roundDown(Number(this.import_qty) / this.coefficient, 2).toLocaleString('en');
            } else {
                return '-';
            }
        }

        get display_export_qty() {
            if (parseFloat(this.export_qty) !== 0) {
                let cal = -roundDown(Number(this.export_qty) / this.coefficient, 2);
                return cal.toLocaleString('en');
            } else {
                return '-';
            }
        }

        set value_after(value) {
            this._value_after = value;
        }

        get value_after() {
            if (this._value_after) return (this._value_after != 0) ? roundDown(Number(this._value_after)).toLocaleString('en') : '-';
            let value_after_total = parseFloat(this._value_before) + parseFloat(this._import_value) - parseFloat(this._export_value);
            if (value_after_total > 0) {
                return roundNumber(value_after_total).toLocaleString('en');
            }
            return '-';
        }

        set export_value(value) {
            this._export_value = value;
        }

        get export_value() {
            if (this._export_value > 0) {
                return roundNumber(Number(this._export_value), 2).toLocaleString('en');
            }
            return '-'
        }

        set value_before(value) {
            this._value_before = value;
        }

        get value_before() {
            if (this._value_before > 0) {
                return roundNumber(Number(this._value_before), 2).toLocaleString('en');
            }
            return '-'
        }

        set import_value(value) {
            this._import_value = value;
        }

        get import_value() {
            if (this._import_value > 0) {
                return roundNumber(Number(this._import_value), 2).toLocaleString('en');
            }
            return '-'
        }
    }
</script>
