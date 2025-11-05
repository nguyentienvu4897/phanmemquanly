<script>
    class AccountingMultiWarehouseReportProduct {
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

        get warehouse_columns() {
            return Object.keys(this).filter(val => /warehouse_\d+/.test(val)).map(val => val.replace(/warehouse_/, ''));
        }

        getQty(warehouse_column) {
            let qty = Number(this[`warehouse_${warehouse_column}`]);
            return (qty != 0) ? roundNumber(qty / this.coefficient, 2).toLocaleString('en') : '-';
        }

        getValue(warehouse_column) {
            let value = Number(this[`warehouse_value_${warehouse_column}`]);
            return (value != 0) ? roundNumber(value, 2).toLocaleString('en') : '-';
        }

        get sum_qty() {
            let sum = this.warehouse_columns.reduce((acc, cur) => {
                return acc + Number(this[`warehouse_${cur}`]);
            }, 0);
            return (sum != 0) ? roundNumber(sum / this.coefficient, 2).toLocaleString('en') : '-';
        }

        get sum_value() {
            let sum = this.warehouse_columns.reduce((acc, cur) => {
                return acc + Number(this[`warehouse_value_${cur}`]);
            }, 0);
            return (sum != 0) ? roundNumber(sum, 2).toLocaleString('en') : '-';
        }
    }
</script>
