<script>
    class ProductImportLot {
        constructor(object, parent) {
			this.no_set = ['total', 'import_price', 'expire_prepick_date', 'inland_cost', 'total_inland_cost', 'amount_price_buy'];
            this.no_set_request_detail = ['supplier_price', 'amount_price_buy'];
            this.parent = parent;
            this.consignment_holding_time = @json(\App\Model\Common\Config::getConfig()->consignment_holding_time);
            this._supplier_price = '';
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this._allocation = object.allocation != null ? !!object.allocation : ((this.parent.type == 12 || this.parent.type == 13) ? true : true);
            this._expire_prepick_date = object.expire_prepick_date;
            if (!this.expire_prepick_date) this._expire_prepick_date = moment().add(this.consignment_holding_time, 'days').format("YYYY-MM-DD");
            if (!this.foreign_allocation_without_tax) this.foreign_allocation_without_tax = 0;
            if (!this.contract_cost_allocation) this.contract_cost_allocation = 0;
            if (!this.environment_tax) this.environment_tax = 0;
            if (!this._acc_warehouses) this.acc_warehouses = [{qty: 0}];
        }

        get invalid () {
            let acc_qty = this.acc_warehouses.reduce((acc, cur) => {
                return acc + Number(cur._qty || 0)
            }, 0);
            if (acc_qty != this.qty) return true;
            return false;
        }

        get rowSpan () {
            return this.acc_warehouses.length + 1;
        }

        set acc_warehouses (value) {
            this._acc_warehouses = (value || []).map(val => new ProductImportLotAccounting(val, this));
        }

        get acc_warehouses () {
            return this._acc_warehouses || [];
        }

        addAccWarehouse = () => {
            this._acc_warehouses.push(new ProductImportLotAccounting({}, this));
        }

        removeAccWarehouse = (index) => {
            this._acc_warehouses.splice(index, 1);
        }

        set lot(value) {
            for (let key in value) {
                if (!this.no_set.includes(key)) this[key] = value[key];
            }
        }

        set product_import_request_detail (value) {
            if (!this.parent.is_import_direct) return;
            for (let key in value) {
                if (!this.no_set_request_detail.includes(key)) this[key] = value[key];
            }
        }

        set customers(value) {
            this._customers = (value || []).map(val => new ProductImportLotCustomer(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            this._qty = value;
        }

        get buy_contract2_id() {
            return this.order_detail ? this.order_detail.buy_contract2_id : null;
        }

        get supplier_price() {
            let default_number = 0;
            if (!this.parent.price_setted) {
                default_number = ''
            }
            return this._supplier_price !== '' && this._supplier_price !== null ? (this._supplier_price.toLocaleString('en')) : default_number;
        }

        set supplier_price(value) {
            let default_number = 0;
            if (!this.parent.price_setted) {
                default_number = ''
            }
            value = value !== '' && value !== null ? roundNumber(parseNumberString(value), 2) : default_number;
            this._supplier_price = value;
            if(!this.parent.price_setted)
                this.parent.calculateProducts();
        }

        get import_tax_percent() {
            return Number(this._import_tax_percent || 0);
        }

        set import_tax_percent(value) {
            this._import_tax_percent = Number(value);
        }

        get total_allocated_price() {
            return roundNumber((this._qty || 0) * this.allocated_price, 2);
        }

        get contract_cost() {
            return this.parent.contract_costs.find(val => val.buy_contract2_id == this.order_detail.buy_contract2_id);
        }

        get recipe_import_tax() {
            return roundNumber(this.total_price_for_tax * this.import_tax_percent / 100, 2);
        }

        get inland_allocation() {
            return this._inland_allocation ? roundNumber(this._inland_allocation, 0).toLocaleString('en') : '';
        }

        set inland_allocation(value) {
            value = parseNumberString(value);
            this._inland_allocation = value;
        }


        get exchanged_price() {
            if (!this.parent.is_foreign_currency) {
                return Number(this._supplier_price || 0);
            }
            return roundNumber(Number(this._supplier_price || 0) * (this.parent._exchange_rate || 1), 2)
        }

        get total_exchanged_price() {
            return roundNumber((this._qty || 0) * this.exchanged_price, 2)
        }

        get amount () {
            return roundNumber((this._qty || 0) * Number(this._supplier_price || 0), 2)
        }

        get total() {
            if (this.parent.type == 11) {
                return Number(this.amount_after_vat || 0) + Number(this.vat_cost || 0) + Number(this.foreign_cost_not_tax || 0) + Number(this._inland_allocation || 0) + Number(this.pick_up_cost || 0);
            } else {
                return Number(this.total_exchanged_price || 0) + Number(this._inland_allocation || 0) + Number(this.contract_cost_allocation || 0);
            }
        }

        get import_price() {
            return Number(this.total || 0) / this._qty;
        }

        get need_allocation() {
            if ((this.parent.type == 11 || this.parent.type == 15 || this.parent.type == 2)) {
                let customers = this.customers;
                if (!this.parent.is_import_direct) {
                    customers = this.customers.filter(val => val.type == 1 || val.type == 3);
                }
                if (customers.length > 0) return true;
            }
            return (this.parent.type == 12 && this.inland_notify_detail && this.inland_notify_detail.contract_detail && this.inland_notify_detail.contract_detail.type == 1)
                || (this.parent.type == 13 && this.rule_inland_notify_detail && this.rule_inland_notify_detail.type == 1)
				|| (this.parent.type == 14);
        }

        get customer_allocations () {
            if ((this.parent.type == 11 || this.parent.type == 15 || this.parent.type == 2)) {
                let customers = this.customers;
                if (!this.parent.is_import_direct) {
                    customers = this.customers.filter(val => val.type == 1 || val.type == 3);
                }
                return customers;
            }
            return [];
        }

        get allocation() {
            if (this.parent.type == 11 || this.parent.type == 15 || this.parent.type == 2) {
                let status = false;
                this.customer_allocations.forEach(function (customer) {
                    if (customer.allocation) status = true;
                })
                return status;
            }
			if (this.parent.type == 14) return true;
            if (!this.need_allocation) return false;
            return this._allocation;
        }

        set allocation(value) {
            this._allocation = !!value;
            this.parent.calculateProducts();
        }

        validatePrepickQty() {
            let prepick_qty = this.customer_allocations.reduce((acc, cur) => {
                return acc + (cur.allocation ? Number(cur._qty || 0) : 0);
            }, 0);
            return Number(prepick_qty) <= Number(this.qty);
        }

        get expire_prepick_date() {
            if (!this._expire_prepick_date) return '';
            return moment(this._expire_prepick_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expire_prepick_date(value) {
            if (!value) return this._expire_prepick_date = null;
            this._expire_prepick_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }


        get inland_cost () {
            return (this.inland_allocation / this.qty) || 0;
        }

        get discount_price() {
            let product_import_request = null;
            if (this.parent.is_import_direct) {
                product_import_request = this.parent?.product_import_request;
            } else {
                product_import_request = this.parent.warehouse_import?.product_import_request;
            }
            if (product_import_request?.contract?.type == 3
                || this.parent?.contract?.type == 3
                || (this.parent.contract && product_import_request?.product_export_request?.settlement)) {
                return Number(this.price) - Number(this.allocated_price);
            } else {
                return this.price_after_extra - Number(this.allocated_price) - Number(this.rebate_price || 0);
            }
        }

        get price_after_extra() {
            let product_import_request = null;
            if (this.parent.is_import_direct) {
                product_import_request = this.parent?.product_import_request;
            } else {
                product_import_request = this.parent.warehouse_import?.product_import_request;
            }
            if (product_import_request?.contract?.type == 3
                || this.parent?.contract?.type == 3
                || (this.parent.contract && product_import_request?.product_export_request?.settlement)) {
                return this.allocated_price
            } else {
                return Number(this.price) + Number(this.extra_price);
            }
        }

        get total_amount_after_extra () {
            return this.price_after_extra * this.qty;
        }


        get amount_price_buy () {
            return this.price_buy * this.qty;
        }

        get rowspan() {
            return this.customer_allocations.length
        }

        set vat_cost (value) {
            this._vat_cost = value;
        }

        get vat_cost () {
            if (this._vat_cost) return this._vat_cost;
            return this.vat_percent * this.total_exchanged_price / 100;
        }

        get submit_data() {
            let default_number = 0;
            if (!this.parent.price_setted) {
                default_number = ''
            }
            return {
                qty: this.qty,
                detail_type: this.detail_type,
                product_id: this.product_id,
                unit_id: this.unit_id,
                product_import_detail_id: this.product_import_detail_id,
                contract_detail2_id: this.contract_detail2_id,
                order_import_detail_id: this.order_import_detail_id,
                order_import_product_id: this.order_import_product_id,
                product_import_request_detail_id: this.product_import_request_detail_id,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                supplier_price: this._supplier_price !== '' && this._supplier_price !== null ? this._supplier_price : default_number,
                import_tax: this.import_tax || 0,
                inland_allocation: this._inland_allocation || 0,
                contract_cost_allocation: this.contract_cost_allocation || 0,
                supplier_allocation: this.supplier_allocation || 0,
                foreign_allocation_with_tax: this.foreign_allocation_with_tax || 0,
                foreign_allocation_without_tax: this.foreign_allocation_without_tax || 0,
                pick_up_cost: this.pick_up_cost || 0,
                foreign_cost_not_tax: this.foreign_cost_not_tax || 0,
                total: this.total,
                import_price: this.import_price,
                allocation: this.allocation,
                need_allocation: this.need_allocation,
                expire_prepick_date: this.need_allocation ? this._expire_prepick_date : null,
                price: this.price,
                allocated_price: this.allocated_price,
                extra_price: this.extra_price,
                rebate_price: this.rebate_price,
                inland_cost: this.inland_cost || 0,
                price_buy: this._price_buy || 0,
                amount_price_buy: this.amount_price_buy || 0,
                vat_percent: this.vat_percent,
                amount_after_vat: this.amount_after_vat || 0,
                customers: this.customers.map(val => val.submit_data),
                acc_warehouses: this.acc_warehouses.map(val => val.submit_data),
                vat_cost: this.vat_cost

            }
        }
    }
</script>
