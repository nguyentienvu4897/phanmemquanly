<script>
    class StockCardProductDetail {
        constructor(obj, parent) {
			this.no_set = ['qty'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get coefficient() {
            return this.parent.coefficient;
        }

        get license_date() {
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get license_link() {
            let prefix = "";
            if (this.objectable_type == 'App\\Model\\Warehouse\\WarehouseImportLotDetail') prefix = 'warehouse_imports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\WarehouseExportLotDetail') prefix = 'warehouse_exports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\PositionTransferDetail') prefix = 'position_transfers';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\Inventory\\WarehouseInventoryExportDetail') prefix = 'warehouse_inventory_exports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\Inventory\\WarehouseInventoryImportDetail') prefix = 'warehouse_inventory_imports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\WarehouseReImportLotDetail') prefix = 'warehouse_reimports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\WarehouseReExportLotDetail') prefix = 'warehouse_reexports';
            else if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningStock') return '';
            return `/admin/warehouse/${prefix}/${this.license_id}/show`;
        }

        // get license() {
            // if (this.warehouse_import_lot_detail_id) return this.import_lot_detail.lot.parent;
            // if (this.warehouse_export_lot_detail_id) return this.export_lot_detail.lot.parent;
            // if (this.position_transfer_detail_id) return this.position_transfer_detail.parent;
            // if (this.warehouse_reimport_lot_detail_id) return this.warehouse_reimport_lot_detail.lot.parent;
            // if (this.warehouse_reexport_lot_detail_id) return this.warehouse_reexport_lot_detail.lot.parent;
            // if (this.inventory_export_detail_id) return this.inventory_export_detail.parent;
            // if (this.inventory_import_detail_id) return this.inventory_import_detail.parent;
            // if (this.beginning_stock_id) return {code: "NHAP_TON_DAU_" + this.beginning_stock_id, note: "Nhập tồn đầu"}
        // }

        set license_code (value) {
            this._license_code = value;
        }

        get license_code () {
            if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningStock') return "NHAP_TON_DAU_" + this.objectable_id;
            return this._license_code;
        }

        set license_note (value) {
            this._license_note = value;
        }

        get license_note () {
            if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningStock') return 'Nhập tồn đầu';
            return this._license_note;
        }

        get detailLots() {
            return this._detailLots;
        }

        set detailLots(value) {
            this._detailLots = (value || []).map(val => new StockCardProductDetailLot(val, this));
        }

        // get target_name() {
        //     if (this.warehouse_import_lot_detail_id && this.import_lot_detail.lot.parent && this.import_lot_detail.lot.parent.supplier) {
        //         let supplier =  this.import_lot_detail.lot.parent.supplier;
        //         return supplier.code + " -" + supplier.fullname;
        //     }
        //     if (this.warehouse_export_lot_detail_id) return this.export_lot_detail.lot.parent.customer_name;
        //     if (this.position_transfer_detail_id) return '';
        // }

        get target_name () {
            if (!this.target_code && !this.target_fullname) return '';
            return this.target_code + " - " + this.target_fullname;
        }
        // get requester() {
        //     try {
        //         let requester;
        //         if (this.warehouse_import_lot_detail_id) requester = this.import_lot_detail.lot.parent.warehouse_import_request.product_import_request.employee_create;
        //         else if (this.warehouse_export_lot_detail_id) requester = this.export_lot_detail.lot.parent.warehouse_export_request.product_export_request.employee_create;
        //         if (!requester) return '';
        //         return requester.info.fullname + " - " + requester.info.department.code;
        //         return '';
        //     } catch(err) {
        //         return '';
        //     }
        // }

        get requester () {
            if (this.objectable_type == 'App\\Model\\Warehouse\\BeginningStock') return '';
            return this.requester_name + " - " + this.department_code;
        }

        get total_export() {
            return roundNumber(Number(this._total_export) / this.coefficient, 2);
        }

        set total_export(value) {
            this._total_export = Number(value);
        }

        get total_import() {
            return roundNumber(Number(this._total_import) / this.coefficient, 2);
        }

        set total_import(value) {
            this._total_import = Number(value);
        }

        get change() {
            return this._change;
        }

        set change(value) {
            this._change = Number(value);
        }

        get qty() {
            let result = Number(this.parent.qty_before);
            for(let i = 0; i < this.parent.details.length; i++) {
                for(let j = 0; j < this.parent.details[i].detailLots.length; j++) {
                    // result += this.parent.details[i].change;
                    result += this.parent.details[i].detailLots[j].change;
                }

                if (this.parent.details[i] == this) break;

            }
            return result;
        }

        get display_qty() {
            return roundNumber(Number(this.qty), 2);
        }

        get display_import_qty() {
            if (!this.is_import) return '';
            return roundNumber(Number(this.change) / this.coefficient, 2);
        }

        get display_export_qty() {
            if (!this.is_export) return '';
            return -roundNumber(Number(this.change) / this.coefficient, 2);
        }

        get display_transfer_import_qty() {
            if (this.objectable_type != 'App\\Model\\Warehouse\\PositionTransferDetail' || this.change < 0) return '';
            return roundDown(Number(this.change) / this.coefficient, 2);
        }

        get display_transfer_export_qty() {
            if (this.objectable_type != 'App\\Model\\Warehouse\\PositionTransferDetail' || this.change > 0) return '';
            return -roundDown(Number(this.change) / this.coefficient, 2);
        }

        get import_position() {
            if (this.change < 0) return '';
            return this.position_code;
        }

        get export_position() {
            if (this.change > 0) return '';
            return this.position_code;
        }

        get is_import() {
            // return this.warehouse_import_lot_detail_id || this.beginning_stock_id || this.warehouse_reimport_lot_detail_id || this.inventory_import_detail_id;
            return this.objectable_type == 'App\\Model\\Warehouse\\BeginningStock' || this.objectable_type == 'App\\Model\\Warehouse\\WarehouseImportLotDetail';
        }

        get is_export() {
            // return this.warehouse_export_lot_detail_id || this.inventory_export_detail_id || this.warehouse_reexport_lot_detail_id;
            return this.objectable_type == 'App\\Model\\Warehouse\\WarehouseExportLotDetail';
        }
    }
</script>
