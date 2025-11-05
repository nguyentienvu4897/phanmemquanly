<script>
    class ProductExportLot {
        constructor(object, parent) {
        	this.no_set = ['total_inland_cost', 'total_amount', 'qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                    this.qty = object.qty;
                }
            }
            if (!this._acc_warehouses) this._acc_warehouses = [new ProductExportLotAccounting({qty: 0, account_has: 1561}, this)];
        }

        get invalid () {
            if (this.parent.mode != 'show') {
                if (this.acc_warehouses.find(val => val.invalid)) {
                    return true;
                }
            }

            let acc_qty = this.acc_warehouses.reduce((acc, cur) => {
                return acc + Number(cur._qty || 0)
            }, 0);
            if (acc_qty != this.qty) return true;
            // if (this.request_qty != this.qty) return true;
            return false;
        }

        get rowSpan () {
            return this.acc_warehouses.length + 1;
        }

        set acc_warehouses (value) {
            this._acc_warehouses = (value || []).map(val => new ProductExportLotAccounting(val, this));

        }

        get acc_warehouses () {
            return this._acc_warehouses || [];
        }


        addAccWarehouse = () => {
            this._acc_warehouses.push(new ProductExportLotAccounting({}, this));
        }

        removeAccWarehouse = (index) => {
            this._acc_warehouses.splice(index, 1);
        }

        set lot(value) {
            for (let key in value) {
                if (!this.no_set.includes(key)) this[key] = value[key];
            }
        }

        set product_export_request_detail(value) {
            if (this.parent.is_export_direct) {
                for (let key in value) {
                    if (!this.no_set.includes(key)) this[key] = value[key];
                }
            }

        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = value ? Number(value) : 0;
            if (this.parent.is_export_direct) {
                this.request_qty = value;
            }
        }

        get request_qty() {
            return this._request_qty || 0;
        }

        set request_qty(value) {
            this._request_qty = value ? Number(value) : 0;
        }

        get total_amount() {
            return Number(this.price || 0) * this.qty;
        }

        get total_amount_allocated() {
            return Number(this.allocated_price || 0) * this.qty;
        }

        get discount_price() {
            if (this.parent.contract?.type == 3 || this.parent.type == 4) {
                return roundNumber(Number(this.price || 0) - Number(this.allocated_price || 0), 0);
            } else {
                return roundNumber(this.price_after_extra - Number(this.allocated_price || 0) - Number(this.rebate_price || 0), 0);
            }
        }

        get price_after_extra() {
            if (this.parent.contract?.type == 3 || this.parent.type == 4) {
                return Number(this.allocated_price || 0)
            } else {
                return (Number(this.price || 0) + Number(this.extra_price || 0));
            }
        }

        get total_amount_after_extra() {
            return this.price_after_extra * this.qty;
        }

        get total_export_price() {
            return (this.export_price * this.unit_coefficient * this.qty) || 0;
        }

        // get supplier_price() {
        //     return this._supplier_price ? this._supplier_price.toLocaleString('en') : '';
        // }

        // set supplier_price(value) {
        //     value = parseNumberString(value);
        //     this._supplier_price = value;
        // }

        get export_from_prepick_display() {
            return roundNumber(this.export_from_prepick / this.unit_coefficient);
        }

        get export_from_hold_display() {
            return roundNumber(this.export_from_hold / this.unit_coefficient);
        }

        get export_from_stock_display() {
            return roundNumber(this.export_from_stock / this.unit_coefficient);
        }



        get base_unit_name() {
            if (this._base_unit_name) return this._base_unit_name;
            return this.product.units[0].name;
        }

        set base_unit_name(value) {
            this._base_unit_name = value;
        }

        get base_unit_id() {
            if (this._base_unit_id) return this._base_unit_id;
            return this.product.units[0].unit_id;
        }

        set base_unit_id(value) {
            this._base_unit_id = value;
        }

        get is_export_base_unit() {
            return this.unit_id == this.base_unit_id;
        }

        get total_inland_cost() {
            return (this.inland_cost || 0) * this.qty;
        }

        // add vat lloaij xuất trả nhà cc
        set vat_cost (value) {
            this._vat_cost = value;
        }

        get vat_cost () {
            if (this.parent.type == 4) {
                return this.export_price * this.qty * this.unit_coefficient * (this.vat_percent || 0) / 100;
            }

            return this._vat_cost;
        }
        //

        get submit_data() {
            return {
                product_export_request_detail_id: this.product_export_request_detail_id,
                detail_type: this.detail_type,
                product_id: this.product_id,
                customer_id: this.parent?.customer?.id,
                unit_id: this.unit_id,
                export_from_hold: this.export_from_hold || 0,
                export_from_prepick: this.export_from_prepick || 0,
                export_from_stock: this.export_from_stock || 0,
                service_contract_item_product_id: this.service_contract_item_product_id,
                wr_service_contract_item_id: this.wr_service_contract_item_id,
                project_contract_tab_product_id: this.project_contract_tab_product_id,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                order_import_detail_id: this.order_import_detail_id,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                rebate_price: this.rebate_price,
                allocated_price: this.allocated_price,
                price: this.price,
                extra_price: this.extra_price,
                qty: this.qty,
                request_qty: this.request_qty,
                inland_cost: this.inland_cost,
                total_inland_cost: this.total_inland_cost,
                vat_percent: this.vat_percent,
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data)
            }
        }
    }
</script>
