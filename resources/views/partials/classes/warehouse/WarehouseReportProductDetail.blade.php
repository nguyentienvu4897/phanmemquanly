@include('partials.classes.warehouse.WarehouseReportProductDetailPrice')
<script>
    class WarehouseReportProductDetail {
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

        get rowspan() {
            return this.companies.length + 1 || 1;
        }

        get warehouse_columns() {
            return Object.keys(this).filter(val => /warehouse_\d+/.test(val));
        }

        set companies(value) {
            this._companies = (value || []).map(val => new WarehouseReportProductDetailPrice(val, this));
        }

        get companies() {
            return this._companies || [];
        }

        getQty(warehouse_column) {
            return roundNumber(Number(this[warehouse_column]) / this.coefficient, 2);
        }

        get total_sum_qty () {
            return this.companies.reduce((acc, cur) => {
                return acc + Number(cur.qty_companies);
            }, 0);
        }

        get sum_qty() {
            let sum = this.warehouse_columns.reduce((acc, cur) => {
                return acc + Number(this[cur]);
            }, 0);
            return roundNumber(sum / this.coefficient, 2);
        }

        set total_stock_qty(value) {
            this._total_stock_qty = value;
        }

        get total_stock_qty () {
            return roundNumber(this._total_stock_qty / this.coefficient, 2);
        }
    }
</script>
