<script>
    class ReportBuyerProduct {
        constructor(product) {
			this.no_set = [];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }

        set created_at(value) {
            this._created_at = value;
        }

        get created_at() {
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set approved_time(value) {
            this._approved_time = value;
        }

        get approved_time() {
            return moment(this._approved_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get display_qty() {
            return this.total_qty ? roundDown(Number(this.total_qty) / this.coefficient, 2) : '-';
        }

        get display_qty_before() {
            return (this.qty_before > 0) ? roundDown(Number(this.qty_before) / this.coefficient, 2) : '-';
        }

        get display_qty_after() {
            let qty_after = parseFloat(this.qty_before) + parseFloat(this.import_qty) + parseFloat(this.export_qty);
            return (qty_after > 0) ? roundDown(Number(qty_after) / this.coefficient, 2) : '-';
        }

        get display_import_qty() {
            return (this.import_qty > 0) ? roundDown(Number(this.import_qty) / this.coefficient, 2) : '-';
        }

        get display_export_qty() {
            return (this.export_qty > 0) ? -roundDown(Number(this.export_qty) / this.coefficient, 2) : '-';
        }

        set value_after(value) {
            this._value_after = value;
        }

        get value_after() {
            if (this._value_after) return this._value_after;
            return parseFloat(this.value_before) + parseFloat(this.import_value) - parseFloat(this.export_value);
        }
    }
</script>
