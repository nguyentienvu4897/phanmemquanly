<script>
    class WarehouseReportCompaniesProductSummary {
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

        getSumStockQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`sum_warehouse_${id}`]) {
                let qty = roundNumber(Number(this[`sum_warehouse_${id}`]), 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getSumStockKmQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`sum_warehouse_km_${id}`]) {
                let qty = roundNumber(Number(this[`sum_warehouse_km_${id}`]), 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getSumStockHoldQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`sum_hold_detail_${id}`]) {
                let qty = roundNumber(Number(this[`sum_hold_detail_${id}`]), 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getSumStockSaleQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`sum_wer_sale_${id}`]) {
                let qty = roundNumber(Number(this[`sum_wer_sale_${id}`]), 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getSumStockWerKmQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`sum_wer_km_${id}`]) {
                let qty = roundNumber(Number(this[`sum_wer_km_${id}`]), 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getTotalSumStock(warehouse_column) {
            let getSumStockQty = parseFloat(this.getSumStockQty(warehouse_column));
            if (isNaN(getSumStockQty)) {
                getSumStockQty = 0;
            }
            let getSumStockKmQty = parseFloat(this.getSumStockKmQty(warehouse_column));
            if (isNaN(getSumStockKmQty)) {
                getSumStockKmQty = 0;
            }
            let getSumStockHoldQty = parseFloat(this.getSumStockKmQty(warehouse_column));
            if (isNaN(getSumStockHoldQty)) {
                getSumStockHoldQty = 0;
            }
            let getSumStockSaleQty = parseFloat(this.getSumStockKmQty(warehouse_column));
            if (isNaN(getSumStockSaleQty)) {
                getSumStockSaleQty = 0;
            }
            let getSumStockWerKmQty = parseFloat(this.getSumStockKmQty(warehouse_column));
            if (isNaN(getSumStockWerKmQty)) {
                getSumStockWerKmQty = 0;
            }
            let number = getSumStockQty + getSumStockKmQty + getSumStockHoldQty + getSumStockSaleQty + getSumStockWerKmQty;
            if (number > 0) {
                return number;
            }
            return 0;
        }
    }
</script>
