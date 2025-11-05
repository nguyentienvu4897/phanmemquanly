<script>
    class WarehouseImportLot {
        constructor(object, step) {
			this.no_set = ['qty'];
            this.step = step;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.details = object.details || [{qty: this.request_qty}];
                // object['barcode_number'] = 1;
            }
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new WarehouseImportLotDetail(val, this));
        }

        get qty() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }

        get in_stock() {
            return this.details.reduce((acc, cur) => {
                return acc + (cur.position ? Number(cur.position.unit_qty) : 0);
            }, 0);
        }

        set barcode_number(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._barcode_number = value;
        }

        get barcode_number() {
            return this._barcode_number || 1;
        }

        addDetail() {
            if (!this._details) this._details = [];
            this._details.push(new WarehouseImportLotDetail({}, this));
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        checkExistPosition(position_id, except) {
            return !!this.details.find(val => val != except && val.position && val.position.id == position_id);
        }

        get rowspan() {
            return this.details.length + 2;
        }

        get submit_data() {
            return {
                detail_type: this.detail_type,
                product_id: this.product_id,
                unit_id: this.unit_id,
                product_import_request_detail_id: this.product_import_request_detail_id,
                order_import_product_id: this.order_import_product_id,
                order_import_detail_id: this.order_import_detail_id,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                details: this.details.map(val => val.submit_data)
            }
        }

        get barcode_data() {
            return {
                barcode_number: this.barcode_number || 1,
                warehouse_import_lot_id: this.id,
                unit_id: this.unit_id
            }
        }

        get remain_quantity () {
            let putted = this.details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
            return this.request_qty - putted;
        }

        checkQty() {
            if (this.remain_quantity  > 0) {
                this.details.push(new WarehouseImportLotDetail({qty: this.remain_quantity }, this));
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
            let putted = 0;
            if (!this.details) return this.request_qty;
            for (let i = 0; i < this.details.length; i++) {
                if (this.details[i] == current_detail) break;
                putted += Number(this.details[i].qty);
            }
            return this.request_qty - putted;
        }
    }
</script>
