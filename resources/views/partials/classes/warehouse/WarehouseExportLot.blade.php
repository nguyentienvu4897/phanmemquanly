<script>
    class WarehouseExportLot {
        constructor(object, parent) {
			this.no_set = ['qty', 'export_unit_qty', 'export_unit_id', 'units', 'details', 'can_export'];
            this.parent = parent;
            if (object) {
                this.units = object.units;
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._export_unit_id = object.export_unit_id;
                this.details = object.details || [{qty: this.export_unit_request_qty}];
                if (this.packages) this.packages = this.packages.map(val => val.id);
            }
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new WarehouseExportLotDetail(val, this));
        }

        get export_unit_id() {
            return this._export_unit_id;
        }

        set export_unit_id(value) {
            this._export_unit_id = value;
            this.details = [];
            this.details = [{qty: this.export_unit_request_qty}];
        }

        changeUnit() {
            this.parent._tabs = (this.parent.tabs || []).map(val => new WarehouseExportTab(val, this.parent))
            let tabs = this.parent.tabs
            tabs.forEach(tab => {
                let product = tab.products.find(val => val.product_id == this.product_id && val.unit_id == this.unit_id);
                if (product) {
                    product.changeUnit();
                }
            });
        }

        get export_unit_qty() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }

        get qty() {
            return this.export_unit_qty * this.export_unit_coefficient / this.unit_coefficient;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

        get request_qty()
        {
            if (this.parent.tab_products.length) {
                const products = this.parent.tab_products.filter(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
                const total_request_qty = products.reduce((acc, cur) => {
                    return acc + Number(cur.request_qty || 0);
                }, 0);
                return total_request_qty
            } else {
                return this._request_qty;
            }
        }

        set request_qty(value) {
            this._request_qty = value || 0
        }

        get export_unit_request_qty() {
            return this.request_qty * this.unit_coefficient / this.export_unit_coefficient;
        }

        get unit_coefficient() {
            if (this.parent.mode == 'show') return this._unit_coefficient;
            return this.units.find(val => val.unit_id == this.unit_id).unit_coefficient;
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
        }

        get export_unit_coefficient() {
            if (this.parent.mode == 'show') return this._export_unit_coefficient;
            return this.units.find(val => val.unit_id == this.export_unit_id).unit_coefficient;
        }

        set export_unit_coefficient(value) {
            this._export_unit_coefficient = Number(value);
        }

        get in_stock() {
            return this.details.reduce((acc, cur) => {
                return acc + (cur.import_lot ? Number(cur.import_lot.unit_qty) : 0);
            }, 0);
        }

        get reduce_qty() {
            return this.qty < this.request_qty;
        }

        addDetail() {
            if (!this._details) this._details = [];
            this._details.push(new WarehouseExportLotDetail({}, this));
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        checkExistLot(position_id, lot_id, except) {
            return !!this.details.find(val => val != except &&
                val.position && val.position.id == position_id &&
                val.import_lot && val.import_lot.id == lot_id);
        }

        get rowspan() {
            return this.details.length + 2;
        }

        get rowspan_show() {
            return this.details.length + 1;
        }

        get data_to_get_stock() {
            return this.details.map(val => val.data_to_get_stock)
        }

        checkQty() {
            if (this.remain_quantity  > 0) {
                this.details.push(new WarehouseExportLotDetail({qty: this.remain_quantity }, this));
            } else {
                let temp = [];
                for (let i = 0; i < this.details.length; i++) {
                    let detail = this.details[i];
                    let remain = this.getRemainQty(detail);
                    if (remain < Number(detail.qty)) {
                        if (remain > 0) {
                            detail.qty = remain;
                            temp.push(detail);
                        }
                        break;
                    } else temp.push(detail);
                }
                this._details = temp;
            }
        }

        getRemainQty(current_detail) {
            let picked = 0;
            if (!this.details) return this.export_unit_request_qty;
            for (let i = 0; i < this.details.length; i++) {
                if (this.details[i] == current_detail) break;
                picked += Number(this.details[i].qty);
            }
            return this.export_unit_request_qty - picked;
        }

        get remain_quantity () {
            let picked = this.details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
            return this.export_unit_request_qty - picked;
        }

        get can_export() {
            if (this.parent.tab_products.length > 0) {
                const products = this.parent.tab_products.filter(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
                const total_export_qty = products.reduce((acc, cur) => {
                    return acc + Number(cur.export_qty || 0);
                }, 0);
                const exported_qty = this.details.reduce((acc, cur) => {
                    return acc + Number(cur.qty || 0);
                }, 0);
                return exported_qty == total_export_qty;
            } else {
                return true;
            }
        }

        get submit_data() {
            return {
                detail_type: this.detail_type,
                product_id: this.product_id,
                unit_id: this.unit_id,
                export_unit_id: this.export_unit_id,
                packages: this.packages,
                service_contract_item_product_id: this.service_contract_item_product_id,
                wr_service_contract_item_id: this.wr_service_contract_item_id,
                project_contract_tab_product_id: this.project_contract_tab_product_id,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                order_import_detail_id: this.order_import_detail_id,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                details: this.details.map(val => val.submit_data)
            }
        }

    }
</script>
