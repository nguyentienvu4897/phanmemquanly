<script>
    class WarehouseExportRequestDetail {
        constructor(object, parent) {
			this.no_set = ['need_export', 'total_amount'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this._need_export = object.need_export != null ? !!object.need_export : true;
            // if (this.acc_warehouses.length == 0) {
            //     this.acc_warehouses = [{}];
            // }
        }

        // get rowSpan () {
        //     return this.acc_warehouses.length + 1;
        // }

        // set acc_warehouses (value) {
        //     this._acc_warehouses = (value || []).map(val => new WarehouseExportRequestDetailAccounting(val, this));
        // }

        // get acc_warehouses () {
        //     return this._acc_warehouses || [];
        // }

        // addAccWarehouse = () => {
        //     this._acc_warehouses.push(new WarehouseExportRequestDetailAccounting({}, this));
        // }

        // removeAccWarehouse = (index) => {
        //     this._acc_warehouses.splice(index, 1);
        // }

        get qty() {
            if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
            return !isUndefined(this._qty) ? numberWithCommas(roundNumber(this._qty, 2)) : 0;
        }


        set qty(value) {
            if (value < 0) value = 0;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? roundNumber(parseNumberString(value), 2) : 0;
            this.parent.groupAccessories();
        }


        get need_export() {
            if (this.parent.tab_products.length > 0) {
                const products = this.parent.tab_products.filter(p => this.product_id == p.product_id && this.unit_id == p.unit_id && p.need_export)
                return products.some(p => p.need_export)
            } else {
                return this._need_export;
            }
        }

        set need_export(value) {
            this._need_export = !!value;
            if (this.parent.tab_products.length > 0) {
                this.parent.tab_products.forEach(p => {
                    if (this.product_id == p.product_id && this.unit_id == p.unit_id) {
                        p.need_export = !!value;
                    }
                })
            } else {
                this.parent.groupAccessories();
            }
        }

        get is_export() {
            return roundNumber(this.qty, 2) && this.need_export;
        }

        get in_stock() {
            return this._in_stock || 0;
        }

        set in_stock(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._in_stock = value;
        }

        get prepick_qty() {
            return this._prepick_qty || 0;
        }

        set prepick_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._prepick_qty = value;
        }

        get can_export_qty() {
            let unit_coefficient = this.unit_coefficient || 1;
            if (this.parent.type == 15) return (this.in_promotion_stock / unit_coefficient);
            if (this.parent.export_from_prepick) return (this.prepick_qty / unit_coefficient);
            if (this.parent.can_export_prepick) return ((Math.min(this.in_stock + this.prepick_qty, this.in_warehouse) - this.in_promotion_stock) / unit_coefficient);
            if (this.parent.type == 12) return (this.hold_qty / unit_coefficient);
            return ((this.in_stock - this.in_promotion_stock) / unit_coefficient);
        }

        get can_export() {
            let unit_coefficient = this.unit_coefficient || 1;
            if (!this.need_export) return true;
            if (this.parent.type == 15) return roundNumber(this.qty, 2) <= (this.in_promotion_stock / unit_coefficient);
            if (this.parent.can_export_prepick) return roundNumber(this.qty, 2) <= ((Math.min(this.in_stock + this.prepick_qty, this.in_warehouse) - this.in_promotion_stock) / unit_coefficient);
            if (this.parent.export_from_prepick)  return roundNumber(this.qty, 2) <= (this.prepick_qty / unit_coefficient);
            if (this.parent.type == 12) return roundNumber(this.qty, 2) <= (this.hold_qty / unit_coefficient);
            return roundNumber(this.qty, 2) <= ((this.in_stock - this.in_promotion_stock) / unit_coefficient);
        }

        get invalidQty() {
            if (this.parent.tab_products.length > 0) {
                const products = this.parent.tab_products.filter(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
                const total_request_qty = products.reduce((acc, cur) => {
                    return acc + Number(cur._qty);
                }, 0);
                return this._qty != total_request_qty
            } else {
                return false;
            }
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

        get accessories() {
            return this._accessories || [];
        }

        set accessories(value) {
            this._accessories = (value || []).map(val => new WarehouseExportRequestAccessory(val, this));
        }

        get rowspan() {
            return this.accessories.length + 1;
        }

        get total_amount() {
            return Number(this.price || 0) * roundNumber(this.qty, 2);
        }

        get total_amount_allocated() {
            return Number(this.allocated_price || 0) * roundNumber(this.qty, 2)
        }

        get submit_data() {
            return {
                id: this.id || null,
                need_export: this.need_export,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: roundNumber(this.qty, 2),
                service_contract_item_product_id: this.service_contract_item_product_id,
                wr_service_contract_item_id: this.wr_service_contract_item_id,
                project_contract_tab_product_id: this.project_contract_tab_product_id,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                order_import_detail_id: this.order_import_detail_id,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                // acc_warehouses: this.acc_warehouses.map(val => val.submit_data)
            }
        }
    }
</script>
