<script>
    class AccountingStockCardProductDetail {
        constructor(obj, parent) {
			this.no_set = ['qty','license_date'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
            this.license_date = moment(obj.license_date, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get coefficient() {
            return this.parent.coefficient;
        }

        get license_link() {
            let prefix = "";
            if (this.objectable_type == 'App\\Model\\Warehouse\\ProductImportDetailAccounting') prefix = 'product_imports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\ProductExportDetailAccounting') prefix = 'product_exports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\InventoryImportDetailAccWarehouse') prefix = 'inventory_imports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\InventoryExportDetailAccWarehouse') prefix = 'inventory_exports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\ProductTransferDetail') prefix = 'product_transfers';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningAccountingStock') return '';
            return `/admin/warehouse/${prefix}/${this.license_id}/show`;
        }

        set license_code (value) {
            this._license_code = value;
        }

        get license_code () {
            if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningAccountingStock') return "NHAP_TON_DAU_" + this.objectable_id;
            return this._license_code;
        }

        set license_note (value) {
            this._license_note = value;
        }

        get license_note () {
            if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningAccountingStock') return 'Nhập tồn đầu';
            return this._license_note;
        }



        get target_name () {
            if (!this.target_code && !this.target_fullname) return '';
            return this.target_code + " - " + this.target_fullname;
        }



        get requester () {
            if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningAccountingStock') return '';
            return this.requester_name + " - " + this.department_code;
        }



        get change() {
            return this._change;
        }

        set change(value) {
            this._change = Number(value);
        }

        get display_stock_qty() {
            return roundNumber((this.qty_after / this.coefficient), 2);
        }

        get display_import_qty() {
            if (!this.is_import) return '';
            return roundNumber(this.change / this.coefficient, 2);
        }

        get display_export_qty() {
            if (!this.is_export) return '';
            return -roundNumber(Number(this.change) / this.coefficient, 2);
        }

        // get price() {
            // if (this.product_import_detail_id) return this.product_import_detail.import_price;
            // if (this.product_export_detail_id) return this.product_export_detail.export_price;
            // if (this.beginning_stock_id) return this.beginning_stock.import_price;
            // if (this.inventory_export_detail_id) return this.inventory_export_detail.export_price;
            // if (this.inventory_import_detail_id) return this.inventory_import_detail.import_price;
        // }

        set value_before (value) {
            this._value_before = value;
        }

        get value_before () {
            return this.value_before ? roundNumber(this.value_before, 2) : '';
        }

        get display_price() {
            return roundNumber(this.price * this.coefficient, 0);
        }

        get import_value() {
            if (!this.is_import) return '';
            return roundNumber(Number(this.change) * this.price, 2);
        }

        get export_value() {
            if (!this.is_export) return '';
            return -roundNumber(Number(this.change) * this.price, 2);
        }

        get display_import_value() {
            return this.import_value ? roundNumber(this.import_value, 2) : '';
        }

        get display_export_value() {
            return this.export_value ? roundNumber(this.export_value, 2) : '';
        }

        get is_import() {
            // return this.product_import_detail_id || this.beginning_stock_id || this.inventory_import_detail_id;
            return this.objectable_type == 'App\\Model\\Warehouse\\ProductImportDetailAccounting' || this.objectable_type == 'App\\Model\\Warehouse\\BeginningAccountingStock'
                || this.objectable_type == 'App\\Model\\Warehouse\\InventoryImportDetailAccWarehouse'
                || (this.objectable_type == 'App\\Model\\Warehouse\\ProductTransferDetail' && this.change > 0);
        }

        get is_export() {
            // return this.product_export_detail_id || this.inventory_export_detail_id;
            return this.objectable_type == 'App\\Model\\Warehouse\\ProductExportDetailAccounting' || this.objectable_type == 'App\\Model\\Warehouse\\InventoryExportDetailAccWarehouse'
            || (this.objectable_type == 'App\\Model\\Warehouse\\ProductTransferDetail' && this.change < 0);
        }

        set value_after (value) {
            this._value_after = value;
        }

        get value_after() {
            return this._value_after ? roundNumber(this._value_after, 2) : '';
        }
    }
</script>
