<script>
    class AccountingMultiWarehouseReportSummary {
        constructor(obj) {
        	this.no_set = [];
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get warehouse_columns() {
            return Object.keys(this).filter(val => /warehouse_\d+/.test(val)).map(val => val.replace(/warehouse_/, ''));
        }

        getQty(warehouse_column) {
            return roundNumber(Number(this[`warehouse_${warehouse_column}`]), 2);
        }

        getValue(warehouse_column) {
            return roundNumber(Number(this[`warehouse_value_${warehouse_column}`]), 2);
        }

        get sum_qty() {
            let sum = this.warehouse_columns.reduce((acc, cur) => {
                return acc + Number(this[`warehouse_${cur}`]);
            }, 0);
            return roundNumber(sum, 2);
        }

        get sum_value() {
            let sum = this.warehouse_columns.reduce((acc, cur) => {
                return acc + Number(this[`warehouse_value_${cur}`]);
            }, 0);
            return roundNumber(sum, 2);
        }
    }
</script>
