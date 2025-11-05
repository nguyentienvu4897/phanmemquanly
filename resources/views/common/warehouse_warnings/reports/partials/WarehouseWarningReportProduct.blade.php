
<script>
    class WarehouseWarningReportProduct {
        constructor(product) {
			this.no_set = [];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }

        set stock_can_sale(value) {
            this._stock_can_sale = value;
        }

        get stock_can_sale() {
            let qty = roundNumber(Number(this._stock_can_sale), 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set stock_can_export(value) {
            this._stock_can_export = value;
        }

        get stock_can_export() {
            let qty = roundNumber(Number(this._stock_can_export), 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        get stock_can_sale_export() {
            let qty = roundNumber((Number(this._stock_can_export) + Number(this._stock_can_sale)), 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        get warehouse_stock_plan() {
            let stock = Number(this.stock_can_sale_export);
            let displayStock = Number(this.display_stock_order);
            
            let qty = roundNumber((isNaN(stock) ? 0 : stock) + (isNaN(displayStock) ? 0 : displayStock), 2);
            
            return qty !== 0 ? qty.toLocaleString('en') : '-';
        }

        get warehouse_stock_plan_enter() {
            let warehouse_stock_plan = 0;
            if (this.warehouse_stock_plan != '-') {
                warehouse_stock_plan = this.warehouse_stock_plan;
            }
            let qty = roundNumber((Number(this.min_stock_qty) - Number(warehouse_stock_plan)), 2);
            if (qty != 0 && qty !== null && qty > 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set warehouse_stock_total(value) {
            this._warehouse_stock_total = value;
        }

        get warehouse_stock_total() {
            let qty = roundNumber(Number(this._warehouse_stock_total) / this.coefficient, 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set warehouse_km_stock_total(value) {
            this._warehouse_km_stock_total = value;
        }

        get warehouse_km_stock_total() {
            let qty = roundNumber(Number(this._warehouse_km_stock_total) / this.coefficient, 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set warehouse_hold_total(value) {
            this._warehouse_hold_total = value;
        }

        get warehouse_hold_total() {
            let qty = roundNumber(Number(this._warehouse_hold_total) / this.coefficient, 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set total_prepick(value) {
            this._total_prepick = value;
        }

        get total_prepick() {
            let qty = roundNumber(Number(this._total_prepick) / this.coefficient, 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set wer_km_total(value) {
            this._wer_km_total = value;
        }

        get wer_km_total() {
            let qty = roundNumber(Number(this._wer_km_total) / this.coefficient, 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        set wer_total(value) {
            this._wer_total = value;
        }

        get wer_total() {
            let qty = roundNumber(Number(this._wer_total) / this.coefficient, 2);
            if (qty != 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        get wer_sale_total() {
            let qty = roundNumber((Number(this._wer_total) - Number(this._wer_km_total)) / this.coefficient, 2);
            if (qty > 0) {
                return qty.toLocaleString('en');
            }
            return '-';
        }

        get warehouse_columns() {
            return Object.keys(this).filter(val => /warehouse_\d+/.test(val));
        }

        getQty(warehouse_column) {
            if (this[warehouse_column]) {
                let qty = roundNumber(Number(this[warehouse_column]) / this.coefficient, 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getStockKmQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`warehouse_km_${id}`]) {
                let qty = roundNumber(Number(this[`warehouse_km_${id}`]) / this.coefficient, 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getStockHoldQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`hold_detail_${id}`]) {
                let qty = roundNumber(Number(this[`hold_detail_${id}`]) / this.coefficient, 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getStockSaleQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`wer_sale_${id}`]) {
                let qty = roundNumber(Number(this[`wer_sale_${id}`]) / this.coefficient, 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

        getStockWerKmQty(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            if (this[`wer_km_${id}`]) {
                let qty = roundNumber(Number(this[`wer_km_${id}`]) / this.coefficient, 2);
                return qty > 0 ? qty.toLocaleString('en') : '-';
            }
            return '-';
        }

    }
</script>
