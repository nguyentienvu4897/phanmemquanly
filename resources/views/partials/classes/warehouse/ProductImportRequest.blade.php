@include('partials.classes.warehouse.OrderImportRequest')
@include('partials.classes.warehouse.InlandContractImportCost')

<script>
    class ProductImportRequest {
        constructor(form, mode = 'edit', scope = null) {
			this.no_set = ['product_arrived_notify', 'type', 'product_export_request', 'borrow_sell_request',
                'vat_cost_allocated', 'sum_amount_allocated', 'sum_amount_allocated_after_vat', 'sum_amount_after_vat',
                'sum_amount', 'vat_cost', 'sum_inland_cost_before_vat', 'sum_vat_inland_cost',
                'sum_inland_cost_after_vat', 'sum_amount_after_extra', 'sum_amount_after_extra_vat',
                'sum_amount_after_extra_after_vat', 'sum_amount_price_buy', 'sum_amount_price_buy_vat', 'sum_amount_price_buy_after_vat'
            ];
			this.set_on_parent = ['warehouse_id', 'products', 'currency', 'supplier_id', 'supplier_costs', 'customer_id', 'contract_costs', 'tabs',
                'customer', 'vat_percent', 'sale_invoice_percent', 'cost_after_commission', 'sale_invoice'];
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.employees = EMPLOYEES;
			this.customers = @json(\App\Model\Sale\Customer::getForSelect());
			this.all_foreign_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 1)->get()).map(val => ({...val, cost_id: val.id}));
			this.all_inland_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 2)->get()).map(val => ({...val, cost_id: val.id}));
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
			this.all_warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
			this.delivery_types = @json(\App\Model\Warehouse\ImportModel::getHasDeliveryTypes());
			this.default_costs = {
				1: [
					// ...this.all_foreign_costs,
					// ...this.all_inland_costs
				],
				2: [
					// ...this.all_inland_costs
				]
			}
            this.mode = mode;
            this.scope = scope;
            if (form) {
                if (form.type) this.type = form.type;
                this.product_arrived_notify = form.product_arrived_notify;
                this.product_export_request = form.product_export_request;
                this.borrow_sell_request = form.borrow_sell_request;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.syncReturn();

            }
        }

        set sale_invoice (value) {
            this._sale_invoice = value;
        }

        get sale_invoice () {
            if (this.has_rebate_price) {
                return this.products.reduce((acc, cur) => {
                    return acc + (cur.discount_price * cur.qty);
                }, 0);
            }
            return this._sale_invoice;
        }

        get rebate_price () {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.rebate_price * cur.qty);
            }, 0);
        }

        get has_rebate_price () {
            return this.product_export_request?.type == 17 || this.borrow_sell_request?.contractable_type == "App\\Model\\Customers\\WrServiceContract";
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get type() {
            return this._type;
        }

        set type(value) {
            this._type = value;
            // this.warehouse_id = '';
            this.products = null;
            this._product_arrived_notify = {};
            this._inland_product_arrived_notify = {};
            this._rule_inland_product_arrived_notify = {};
            this._inland_product_arrived_new = {};
            this._ztec_manufacture_requirement = {};
            this.costs = this.default_costs[this._type];
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            if (this.warehouses.find(val => val.id == value)) this._warehouse_id = value;
            else this._warehouse_id = '';
        }

        get product_arrived_notify() {
            return this._product_arrived_notify;
        }

        set product_arrived_notify(value) {
            this._product_arrived_notify = value;
            const self = this;
            if (value) {
                this.costs = this.default_costs[this._type];
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
            }
        }

        get inland_product_arrived_notify() {
            return this._inland_product_arrived_notify;
        }

        set inland_product_arrived_notify(value) {
            this._inland_product_arrived_notify = value;
            const self = this;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
            }
        }

        get inland_product_arrived_new() {
            return this._inland_product_arrived_new;
        }

        set inland_product_arrived_new(value) {
            this._inland_product_arrived_new = value;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
            }

        }

        get ztec_manufacture_requirement() {
            return this._ztec_manufacture_requirement;
        }

        set ztec_manufacture_requirement(value) {
            this._ztec_manufacture_requirement= value;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
            }

        }

        get rule_inland_product_arrived_notify() {
            return this._rule_inland_product_arrived_notify;
        }

        set rule_inland_product_arrived_notify(value) {
            this._rule_inland_product_arrived_notify = value;
            const self = this;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
            }
        }

        get rule_inland_product_arrived_notify() {
            return this._rule_inland_product_arrived_notify;
        }

        set rule_inland_product_arrived_notify(value) {
            this._rule_inland_product_arrived_notify = value;
            const self = this;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
            }
        }

        get product_export_request() {
            return this._product_export_request;
        }

        set product_export_request(value) {
            this._product_export_request = value;
            const self = this;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
                this.costs = [];
            }
        }

        get borrow_sell_request() {
            return this._borrow_sell_request;
        }

        set borrow_sell_request(value) {
            this._borrow_sell_request = value;
            const self = this;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (key === 'warehouse_id' && self._warehouse_id) {
                        // không đổi kho đã chọn trước khi chọn phiếu
                    } else {
                        if (value.hasOwnProperty(key)) this[key] = value[key];
                    }
                })
                this.costs = [];
            }
        }

        get is_settlement () {
            return this.borrow_sell_request?.settlement || this.product_export_request?.settlement;
        }

        set order_import_request (value) {
            this._order_import_request = new OrderImportRequest(value, {mode: 'show'});
        }

        get order_import_request () {
            return this._order_import_request;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductImportRequestDetail(val, this));
            this.calculateProducts();
        }

        get details() {
            return this.products;
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProductImportRequestTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        // get sum_qty() {
        //     return this.products.reduce((acc, cur) => {
        //         return acc + Number(cur.qty || 0);
        //     }, 0)
        // }

        // get sum_exported() {
        //     return this.products.reduce((acc, cur) => {
        //         return acc + Number(cur.exported_qty || 0);
        //     }, 0)
        // }

        // get sum_returned() {
        //     return this.products.reduce((acc, cur) => {
        //         return acc + Number(cur.returned_qty || 0);
        //     }, 0)
        // }

        get exchange_rate() {
            if (this.exchange_rate_dot) return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') + this.exchange_rate_dot : 0;
            return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') : 0;
        }

        set exchange_rate(value) {
            let match_dot = (value || '').match(/\.0*$/);
            this.exchange_rate_dot = match_dot ? match_dot[0] : null;
            this._exchange_rate = parseNumberString(value);
            this.calculateProducts();
        }

        set costs(value) {
            this.foreign_costs_not_tax = (value || []).filter(val => val.type == 1 && !val.calculate_tax);
            this.foreign_costs = (value || []).filter(val => val.type == 1 && val.calculate_tax);
            this.inland_costs = (value || []).filter(val => val.type == 2);
            this.supplier_costs = (value || []).filter(val => val.type == 3);
            this.contract_costs = (value || []).filter(val => val.type == 4);
        }

        get foreign_costs() {
            return this._foreign_costs || [];
        }

        set foreign_costs(value) {
            this._foreign_costs = (value || []).map(val => new ForeignImportCost(val, this));
            this.calculateForeignCost();
        }

        set foreign_costs_not_tax (value) {
            this._foreign_costs_not_tax = (value || []).map(val => new ForeignImportCostNotTax(val, this));
        }

        get foreign_costs_not_tax () {
            return this._foreign_costs_not_tax || [];
        }

        get inland_costs() {
            return this._inland_costs || [];
        }

        set inland_costs(value) {
            this._inland_costs = (value || []).map(val => new InlandImportCost(val, this));
        }

        get contract_costs() {
            return this._contract_costs || [];
        }

        set contract_costs(value) {
            this._contract_costs = (value || []).map(val => new InlandContractImportCost(val, this));
        }

        // get sum_inland_cost() {
        //     return this.inland_costs.reduce((acc, cur) => {
        //         return acc + cur.value;
        //     }, 0)
        // }

        get total_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_exchanged_price;
            }, 0)
        }

        get total_supplier_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0)
        }

        set vat_percent(value) {
            this._vat_percent = Number(value) ? Number(value) : 0;
        }

        get vat_percent() {
            if (this.order_import_request) return Number(this.order_import_request?.vat_percent || 0);
            return this._vat_percent || 0;
        }

        get environment_tax() {
            if (this.order_import_request) return Number(this.order_import_request.environment_tax);
            return 0;
        }

        get vat_cost() {
            if (this.type == 15 || this.type == 2 || this.type == 16) {
                return this.products.reduce((acc, cur) => {
                    return acc + (cur.vat_cost || 0);
                }, 0);
            }
            return Math.floor(this.sum_amount * this.vat_percent) / 100;
        }

        get inland_payed_cost() {
            return this.sum_amount + this.sum_inland_cost_after_vat + this.vat_cost;
        }

        get sum_amount_after_vat () {
            return this.sum_amount + this.vat_cost;
        }

        get sum_supplier_cost() {
            return this.supplier_costs.reduce((acc, cur) => {
                return acc + cur.exchanged_value;
            }, 0)
        }

        get each_foreign_allocation() {
            if (!this.sum_amount) return 0;
            return this.sum_foreign_cost / this.sum_amount;
        }

        get sum_contract_cost() {
            return this.contract_costs.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0)
        }

        get each_supplier_allocation() {
            if (!this.sum_amount) return 0;
            if (this.type == 11) return this.sum_contract_cost / this.sum_amount;
            return this.sum_supplier_cost / this.sum_amount;
        }

        get total_km_expected() {
            return this._total_km_expected || 0;
        }

        set total_km_expected(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._total_km_expected = value;
        }

        addProduct(product) {
            product.unit_id = product.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new ProductImportRequestDetail(product, this));
            this.calculateProducts();
        }

        removeProduct(index) {
            this._products.splice(index, 1);
            this.calculateProducts();
        }

        addForeignCost() {
            if (!this._foreign_costs) this._foreign_costs = [];
            this._foreign_costs.push(new ForeignImportCost({}, this));
            this.calculateForeignCost();
        }

        removeForeignCost(index) {
            this._foreign_costs.splice(index, 1);
            this.calculateForeignCost();
        }

        addInlandCost() {
            if (!this._inland_costs) this._inland_costs = [];
            this._inland_costs.push(new InlandImportCost({}, this));
        }

        removeInlandCost(index) {
            this._inland_costs.splice(index, 1);
        }

        addContractCost() {
            if (!this._contract_costs) this._contract_costs = [];
            this._contract_costs.push(new InlandContractImportCost({}, this));
        }

        removeContractCost(index) {
            this._contract_costs.splice(index, 1);
        }

        clearParent() {
            this.parent = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        syncReturn() {
            if (!this.is_return || !this.products) return;
            this.products.forEach(val => {
                if (this.type == 4) {
                    let req_product = this.product_export_request.products.find(el => compareProduct(val, el) &&
                        el.order_import_detail_id == val.order_import_detail_id &&
                        el.inland_notify_detail_id == val.inland_notify_detail_id &&
                        el.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                    );

                    if (req_product) {
                        val.exported_qty = req_product.exported_qty;
                        val.returned_qty = req_product.returned_qty;
                    }
                } else if (this.type == 3) {
                    let req_product = this.product_export_request.products.find(el => val.product_id == el.product_id);
                    if (req_product) {
                        val.base_exported_qty = req_product.base_exported_qty;
                        val.borrow_returned_qty = req_product.borrow_returned_qty;
                    }
                } else if (this.type == 9) {
                    let req_product = this.borrow_sell_request.products.find(el => val.product_id == el.product_id && val.unit_id == el.unit_id);
                    if (req_product) {
                        val.exported_qty = req_product.approved_qty;
                        val.returned_qty = req_product.returned_qty;
                        val.price = req_product.price;
                    }
                }
            })
        }



        get is_foreign_currency() {
            return this.currency && this.currency != 'VNĐ';
        }

        get is_foreign() {
            return this.type == 1;
        }

        get has_inland_cost() {
            return this.type != 3;
        }

        get is_return() {
            return this.type == 3 || this.type == 4 || this.type == 9;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get has_warehouse() {
            return this.type != 7 && !this.is_import_direct;
        }

        get has_delivery() {
            return arrayInclude(this.delivery_types, this.type);
        }

        get can_submit() {
            if (this.type == 3) return !this.products.find(val => val.borrow_invalid);
            if (this.type == 9) return !this.products.find(val => val.borrow_sell_invalid);
            return this.products.find(val => val.qty > 0);
        }

        set contract_costs(value) {
            this._contract_costs = (value || []).map((val, index) => new InlandContractImportCost(val, this));
        }

        get contract_costs() {
            return this._contract_costs || [];
        }

        get total_price_with_supplier() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_exchanged_price_with_supplier;
            }, 0)
        }

        // get sum_foreign_cost_with_tax() {
        //     return this.foreign_costs.reduce((acc, cur) => {
        //         return acc + (cur.calculate_tax ? cur.exchanged_value : 0);
        //     }, 0)
        // }

        // get sum_foreign_cost_without_tax() {
        //     return this.foreign_costs.reduce((acc, cur) => {
        //         return acc + (cur.calculate_tax ? 0 : cur.exchanged_value);
        //     }, 0)
        // }

        get each_foreign_allocation_with_tax() {
            if (!this.sum_amount_with_supplier) return 0;
            return this.sum_foreign_cost_with_tax / this.sum_amount_with_supplier;
        }

        get each_foreign_allocation_without_tax() {
            if (!this.sum_amount_with_supplier) return 0;
            return this.sum_foreign_cost_without_tax / this.sum_amount_with_supplier;
        }



        calculateForeignCost() {
            this.sum_foreign_cost = this.foreign_costs.reduce((acc, cur) => {
                return acc + cur.exchanged_value;
            }, 0)

            this.sum_foreign_cost_with_tax = this.foreign_costs.reduce((acc, cur) => {
                return acc + (cur.calculate_tax ? cur.exchanged_value : 0);
            }, 0);

            this.sum_foreign_cost_without_tax = this.foreign_costs.reduce((acc, cur) => {
                return acc + (cur.calculate_tax ? 0 : cur.exchanged_value);
            }, 0)
        }

        calculateProducts() {
            this.sum_qty = this.products.reduce((acc, cur) => {
                return acc + Number(cur.qty || 0);
            }, 0)

            this.sum_exported = this.products.reduce((acc, cur) => {
                return acc + Number(cur.exported_qty || 0);
            }, 0)

            this.sum_returned = this.products.reduce((acc, cur) => {
                return acc + Number(cur.returned_qty || 0);
            }, 0)

            this.sum_amount = this.products.reduce((acc, cur) => {
                return acc + cur.total_exchanged_price;
            }, 0)

        }


        get sum_amount_allocated() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_allocated;
            }, 0);
        }

        get vat_cost_allocated() {
            return this.vat_percent / 100 * this.sum_amount_allocated;
        }

        get sum_amount_allocated_after_vat () {
            return this.vat_cost_allocated + this.sum_amount_allocated;
        }

        get sum_inland_cost_before_vat () {
            return this.inland_costs.reduce((acc, cur) => {
                return acc + cur._value_before_vat;
            }, 0);
        }

        get sum_vat_inland_cost () {
            return this.inland_costs.reduce((acc, cur) => {
                return acc + cur.vat_cost;
            }, 0);
        }


        get sum_inland_cost_after_vat () {
            return this.sum_inland_cost_before_vat + this.sum_vat_inland_cost;
        }

        get sum_amount_after_extra() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_after_extra;
            }, 0);
        }

        get sum_amount_after_extra_vat() {
            if (!this.vat_percent) return 0;
            return Math.round(this.sum_amount_after_extra * (this.vat_percent || 0) / 100);
        }

        get sum_amount_after_extra_after_vat() {
            return this.sum_amount_after_extra + this.sum_amount_after_extra_vat;
        }

        get sum_amount_price_buy () {
            return this.products.reduce((acc, cur) => {
                return acc + cur.amount_price_buy;
            }, 0);
        }

        get sum_amount_price_buy_vat() {
            if (!this.vat_percent) return 0;
            return Math.round(this.sum_amount_price_buy * (this.vat_percent || 0) / 100);
        }

        get sum_amount_price_buy_after_vat () {
            return this.sum_amount_price_buy + this.sum_amount_price_buy_vat;
        }

        get sum_amount_price_buy_approve () {
            return this.products.reduce((acc, cur) => {
                return acc + cur.amount_price_buy_approve;
            }, 0);
        }

        get sum_amount_price_buy_approve_vat() {
            if (!this.vat_percent) return 0;
            return Math.round(this.sum_amount_price_buy_approve * (this.vat_percent || 0) / 100);
        }

        get sum_amount_price_buy_approve_after_vat () {
            return this.sum_amount_price_buy_approve + this.sum_amount_price_buy_approve_vat;
        }

        get submit_data() {
            return {
                type: this.type,
                transition_type: this.transition_type,
                total_km_expected: this.total_km_expected,
                inland_product_arrived_notify_id: this.inland_product_arrived_notify_id,
                rule_inland_product_arrived_notify_id: this.rule_inland_product_arrived_notify_id,
                product_arrived_notify_id: (this.product_arrived_notify || {}).id,
                inland_product_arrived_new_id: (this.inland_product_arrived_new || {}).id,
                ztec_manufacture_requirement_id: (this.ztec_manufacture_requirement || {}).id,
                product_export_request_id: (this.product_export_request || {}).id,
                borrow_sell_request_id: (this.borrow_sell_request || {}).id,
                contract_id: this.contract ? this.contract.id : null,
                service_contract_id: this.service_contract ? this.service_contract.id : null,
                supplier_id: this.supplier_id,
                employee_id: this.employee_id,
                customer_id: this.customer_id,
                warehouse_id: this.warehouse_id,
                is_import_direct: this.is_import_direct ? 1 : 0,
                products: this.products.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                supplier_costs: this.supplier_costs.map(val => val.submit_data),
                foreign_costs: this.foreign_costs.map(val => val.submit_data),
                inland_costs: this.inland_costs.map(val => val.submit_data),
                contract_costs: this.contract_costs.map(val => val.submit_data),
                note: this.note,
                exchange_rate: this.is_foreign_currency ? this._exchange_rate : 1,

                vat_percent: this.vat_percent,
                sale_invoice_percent: this.sale_invoice_percent,

                // vat_cost: this.vat_cost,
                // sum_amount: this.sum_amount,
                // sum_amount_after_vat: this.sum_amount_after_vat,

                control_board_manager_comment: this.control_board_manager_comment,
                board_of_manager_comment: this.board_of_manager_comment,

                sum_inland_cost_before_vat: this.sum_inland_cost_before_vat,
                sum_vat_inland_cost: this.sum_vat_inland_cost,
                sum_inland_cost_after_vat: this.sum_inland_cost_after_vat,
                sum_amount_after_extra: this.sum_amount_after_extra || 0,
                sum_amount_after_extra_vat: this.sum_amount_after_extra_vat || 0,
                sum_amount_after_extra_after_vat: this.sum_amount_after_extra_after_vat || 0,
                sum_amount_price_buy: this.sum_amount_price_buy || 0,
                sum_amount_price_buy_vat: this.sum_amount_price_buy_vat || 0,
                sum_amount_price_buy_after_vat: this.sum_amount_price_buy_after_vat || 0,
                total_cost: this.total_cost || 0,
                total_sum_vat: this.total_sum_vat || 0

            }
        }
    }
</script>
