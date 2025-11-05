<script>
    class WarehouseTransferLot {
        constructor(object, parent) {
			this.no_set = ['qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.export_details = object.export_details || [{qty: this.request_qty}];
                this.import_details = object.import_details || [{qty: this.request_qty}];
            }
        }

        get export_details() {
            return this._export_details || [];
        }

        set export_details(value) {
            this._export_details = (value || []).map(val => new WarehouseTransferLotExport(val, this));
        }

        get import_details() {
            return this._import_details || [];
        }

        set import_details(value) {
            this._import_details = (value || []).map(val => new WarehouseTransferLotImport(val, this));
        }

        get export_qty() {
            return this.export_details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }

        get import_qty() {
            return this.import_details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }

        checkExistLot(position_id, lot_id, except) {
            return !!this.export_details.find(val => val != except &&
                val.position && val.position.id == position_id &&
                val.import_lot && val.import_lot.id == lot_id);
        }

        checkExistPosition(position_id, except) {
            return !!this.import_details.find(val => val != except && val.position && val.position.id == position_id);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                export_details: this.export_details.map(val => val.submit_data),
                import_details: this.import_details.map(val => val.submit_data),
            }
        }

        checkExportQty() {
            if (this.remain_export_quantity > 0) {
                this.export_details.push(new WarehouseTransferLotExport({qty: this.remain_export_quantity }, this));
            } else {
                let temp = [];
                for (let i = 0; i < this.export_details.length; i++) {
                    let detail = this.export_details[i];
                    let remain = this.getRemainExportQty(detail);
                    if (remain < Number(detail.qty)) {
                        if (remain > 0) {
                            detail.qty = remain;
                            temp.push(detail);
                        }
                        break;
                    } else temp.push(detail);
                }
                this._export_details = temp;
            }
        }

        getRemainExportQty(current_detail) {
            let picked = 0;
            if (!this.export_details) return this.request_qty;
            for (let i = 0; i < this.export_details.length; i++) {
                if (this.export_details[i] == current_detail) break;
                picked += Number(this.export_details[i].qty);
            }
            return this.request_qty - picked;
        }

        get remain_export_quantity () {
            let picked = this.export_details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
            return this.request_qty - picked;
        }

        checkImportQty() {
            if (this.remain_import_quantity > 0) {
                this.import_details.push(new WarehouseTransferLotImport({qty: this.remain_import_quantity }, this));
            } else {
                let temp = [];
                for (let i = 0; i < this.import_details.length; i++) {
                    let detail = this.import_details[i];
                    let remain = this.getRemainImportQty(detail);
                    if (remain < Number(detail.qty)) {
                        if (remain > 0) {
                            detail.qty = remain;
                            temp.push(detail);
                        }
                        break;
                    } else temp.push(detail);
                }
                this._import_details = temp;
            }
        }

        getRemainImportQty(current_detail) {
            let picked = 0;
            if (!this.import_details) return this.request_qty;
            for (let i = 0; i < this.import_details.length; i++) {
                if (this.import_details[i] == current_detail) break;
                picked += Number(this.import_details[i].qty);
            }
            return this.request_qty - picked;
        }

        get remain_import_quantity () {
            let picked = this.import_details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
            return this.request_qty - picked;
        }
    }
</script>
