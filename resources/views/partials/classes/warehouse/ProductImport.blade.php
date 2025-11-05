@include('partials.classes.warehouse.OrderImportRequest')
@include('partials.classes.warehouse.WarehouseImportArrangeDelivery')
@include('partials.classes.warehouse.WarehouseImportExecutor')
<script>
    class ProductImport {
        constructor(form, option = {}) {
            if (option) {
                this.mode = option.mode || 'edit';
                this.scope = option.scope;
            }
			this.no_set = [
                'warehouse_import', 'total_cost_transition', 'vat_cost_allocated', 'payed_cost',
                'sum_inland_cost_before_vat', 'sum_inland_cost_after_vat', 'sum_vat_inland_cost',
                'sum_amount_allocated', 'sum_amount_allocated_after_vat', 'sum_amount_after_extra', 'sum_amount_after_extra_vat',
                'sum_amount_after_extra_after_vat', 'costs', 'sum_amount_price_buy', 'sum_amount_price_buy_vat', 'sum_amount_price_buy_after_vat',
                'sum_pick_up_cost'
            ];
			this.set_on_parent = [
                'type', 'products', 'currency', 'product_import_request', 'warehouse_id', 'trips',
                'contract', 'borrow_sell', 'firm_contract', 'service_contract', 'tabs', 'executors', 'arrange_delivery'
            ];
			this.allocate_type = 1;
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
			this.all_foreign_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 1)->get()).map(val => ({...val, cost_id: val.id}));
			this.all_inland_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 2)->get()).map(val => ({...val, cost_id: val.id}));
			this.all_pick_up_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 2)->get()).map(val => ({...val, cost_id: val.id}));
            this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->get());

            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (this.type == 15) {
                    this._warehouse_import = form.warehouse_import || {};
                } else {
                    this.warehouse_import = form.warehouse_import || {};
                }
                this.costs = form.costs;
                if (!this.product_import_request) this._product_import_request = {};
            }
        }

        get accounting_date() {
            if (!this._accounting_date) return moment().format('DD/MM/YYYY');
            return moment(this._accounting_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set accounting_date(value) {
            if (!value) return this._accounting_date = null;
            this._accounting_date = value;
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
            return this.product_import_request?.product_export_request?.type == 17 || this.product_import_request?.borrow_sell_request?.contractable_type == "App\\Model\\Customers\\WrServiceContract";
        }

        get is_settlement () {
            return this.product_import_request?.product_export_request?.settlement || this.product_import_request?.borrow_sell_request?.settlement;
        }

        get warehouse_import() {
            return this._warehouse_import;
        }

        set warehouse_import(value) {
            this._warehouse_import = value;
            this.set_on_parent.forEach((key) => {
                if (value.hasOwnProperty(key)) this[key] = value[key];
            })
            // this.syncExportRequest();
            // this.syncBorrowSell();
            // if (this.mode == 'create') {
            //     console.log(1);
            //     this.calculateProducts();
            // }
        }

        get note() {
            if (this._note == null && this.warehouse_import) return this.warehouse_import.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get product_import_request() {
            return this._product_import_request;
        }

        set product_import_request(value) {
            this._product_import_request = value;
            if (value) {
                this.is_import_direct = !!value.is_import_direct;
                this.exchange_rate = value.exchange_rate || 1;
                this.costs = value.costs;
                this.product_arrived_notify = value.product_arrived_notify;
                this.inland_product_arrived_notify = value.inland_product_arrived_notify;
                this.rule_inland_product_arrived_notify = value.rule_inland_product_arrived_notify;
                this.inland_product_arrived_new = value.inland_product_arrived_new;
                this.order_import_request = value.order_import_request;
                this.vat_percent = value.vat_percent;
                this.sale_invoice_percent = value.sale_invoice_percent;
                this.contract = value.contract;
                this.service_contract = value.service_contract;
                this.firm_contract = value.firm_contract;
                if (this.mode == 'create') {
                    this.tabs = value.tabs;
                }
            }
            this.syncExportRequest();
            this.syncBorrowSell();
            if (this.mode == 'create') {
                this.calculateProducts();
                this.calculateFastDelivery();
            }
        }

        set vat_percent(value) {
            this._vat_percent = value ? Number(value) : 0;
        }

        get vat_percent() {
            if (this.product_arrived_notify) return Number(this.product_arrived_notify.vat_percent);
            if (this.inland_product_arrived_notify) return Number(this.inland_product_arrived_notify.vat_percent);
            if (this.rule_inland_product_arrived_notify) return Number(this.rule_inland_product_arrived_notify.vat_percent);
            return this._vat_percent;
        }

        set order_import_request(value) {
            this._order_import_request = value ? new OrderImportRequest(value, {mode: 'show'}) : null;
        }

        get order_import_request() {
            return this._order_import_request || null;
        }

        get exchange_rate() {
            return this._exchange_rate || 1;
        }

        set exchange_rate(value) {
            this._exchange_rate = parseNumberString(value);
        }

        set costs(value) {
            this.foreign_costs_not_tax = (value || []).filter(val => val.type == 1 && !val.calculate_tax);
            this.foreign_costs = (value || []).filter(val => val.type == 1 && val.calculate_tax);
            this.inland_costs = (value || []).filter(val => val.type == 2);
            this.contract_costs = (value || []).filter(val => val.type == 4);
            this.pick_up_costs = (value || []).filter(val => val.type == 5);
        }

        get foreign_costs() {
            return this._foreign_costs || [];
        }

        set foreign_costs(value) {
            this._foreign_costs = (value || []).map(val => new ForeignImportCost(val, this));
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

        get sum_amount_allocated() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_allocated_price;
            }, 0)
        }

        get vat_cost() {
            if (this.type == 15 || this.type == 2 || this.type == 16) {
                return this.products.reduce((acc, cur) => {
                    return acc + (cur.vat_cost || 0)
                }, 0);
            }
            return this.sum_price * this.vat_percent / 100;
        }

        get vat_cost_allocated() {
            return this.sum_amount_allocated * this.vat_percent / 100;
        }

        get sum_price_after_vat() {
            return this.sum_price + (this.vat_cost || 0);
        }

        get sum_amount_allocated_after_vat() {
            return this.sum_amount_allocated + this.vat_cost_allocated;
        }

        get sum_inland_allocation() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur._inland_allocation || 0);
            }, 0)
        }

        get sum_contract_cost_allocation() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.contract_cost_allocation || 0);
            }, 0)
        }

        get inland_payed_cost() {
            return this.sum_price + this.sum_inland_cost_after_vat + this.vat_cost;
        }

        get payed_cost() {
            return this.sum_price_after_vat + this.sum_inland_cost_after_vat;
        }

        get allocated_complete() {
            if (this.is_foreign) return true;
            return (Math.floor(Math.abs(this.sum_inland_allocation - (this.sum_inland_cost_before_vat || 0))) == 0)
            && Math.floor(Math.abs(this.sum_contract_cost_allocation - (this.sum_contract_cost_before_vat || 0))) == 0;
        }

        get currency() {
            if (this._currency) return this._currency;
            if (this.type == 1 || this.type == 2 || this.type == 11 || this.type == 12 || this.type == 13 || this.type == 14 || this.type == 15 || this.type == 16)  return (this.product_import_request || {}).currency;
            else return 'VNĐ';
        }

        set currency(value) {
            this._currency = value;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductImportLot(val, this));
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProductImportTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get details() {
            return this.products;
        }

        clearParent() {
            this.warehouse_import = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }


        syncExportRequest() {
            if (!this.price_setted) return;
            if (!this.product_import_request || !this.product_import_request.products) return;
            this.products.forEach(val => {
                let product = this.product_import_request.products.find(p =>
                    compareProduct(val, p) &&
                    (val.product_import_request_detail_id ? p.id == val.product_import_request_detail_id : true) &&
                    p.order_import_product_id == val.order_import_product_id &&
                    p.order_import_detail_id == val.order_import_detail_id &&
                    p.inland_notify_detail_id == val.inland_notify_detail_id &&
                    p.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                );
                if (product) {
                    val.price_buy = product.price_buy_approve;
                    val.price = product.price;
                    val.allocated_price = product.allocated_price;
                    val.extra_price = product.extra_price;
                    val.rebate_price = product.rebate_price;
                    val.supplier_price = product.supplier_price;
                    val.unit_coefficient = product.unit_coefficient;
                    val.import_tax_percent = product.import_tax_percent;
                    val.import_tax = product.import_tax;
                    val.environment_tax_coefficient = product.environment_tax_coefficient;
                    val.need_environment_tax = product.need_environment_tax;
                    val.vat_percent = product.vat_percent;
                    val.vat_cost = product.vat_cost;
                    val.order_detail = product.order_detail;
                    val.order_import_product = product.order_import_product;
                    val.inland_notify_detail = product.inland_notify_detail;
                    val.rule_inland_notify_detail = product.rule_inland_notify_detail;
                    if (this.type == 15 && this.mode == 'create') {
                        val.customers = product.details;
                    }
                }
            });
        }

        syncBorrowSell() {
            if (this.type != 9) return;
            if (!this.borrow_sell || !this.borrow_sell.products) return;
            this.products.forEach(val => {
                let product = this.borrow_sell.products.find(p => compareProduct(val, p));
                if (product) {
                    val.supplier_price = product.export_price;
                }
            })
        }

        get is_foreign_currency() {
            return this.currency !== 'VNĐ';
        }

        get is_foreign() {
            return this.type == 1 || this.type == 11;
        }

        get price_setted() {
            return [1,2,3,4,6,7,9,11,12,13,14,15,16,8].includes(this.type);
        }

        get showListedPrice() {
            return (this.type == 4 || this.type == 9 || this.type == 13)
            && this.product_import_request.product_export_request?.type != 2 && this.product_import_request.product_export_request?.type != 8;
        }

        allocateCost() {
            let self = this;
            if (this.allocate_type == "1") {
                let number = this.products.reduce((acc, cur) => {return acc + Number(cur.qty)}, 0);
                this.products.forEach((product) => {
                    product.inland_allocation = product.qty * (self.sum_inland_cost_before_vat / number);
                    product.foreign_allocation_without_tax = product.qty * (self.sum_foreign_cost_without_tax / number);
                    product.contract_cost_allocation = product.qty * (self.sum_contract_cost_before_vat / number);
                });
            } else {
                this.products.forEach((product) => {
                    product.inland_allocation = product.total_exchanged_price * (self.sum_inland_cost_before_vat / self.sum_price);
                    product.foreign_allocation_without_tax = product.total_exchanged_price * (self.sum_foreign_cost_without_tax / self.sum_price);
                    product.contract_cost_allocation = product.total_exchanged_price * (self.sum_contract_cost_before_vat / self.sum_price);
                });
            }
        }

        get sum_contract_cost_before_vat() {
            return this.contract_costs.reduce((acc, cur) => {
                return acc + (cur._value_before_vat || 0);
            }, 0);
        }

        get sum_inland_cost_before_vat() {
            return (this._inland_costs || []).reduce((acc, cur) => {
                return acc + Number(cur._value_before_vat || 0);
            }, 0);
        }

        get sum_inland_cost_after_vat() {
            return (this._inland_costs || []).reduce((acc, cur) => {
                return acc + Number(cur.value || 0);
            }, 0);
        }

        get sum_vat_inland_cost() {
            return (this._inland_costs || []).reduce((acc, cur) => {
                return acc + Number(cur.vat_cost || 0);
            }, 0);
        }

        addInlandCost() {
            if (!this._inland_costs) this._inland_costs = [];
            this._inland_costs.push(new InlandImportCost({}, this));
        }

        removeInlandCost(index) {
            this._inland_costs.splice(index, 1);
        }

        get has_inland_cost() {
            return this.type != 3;
        }

        get type_name() {
            let type = findType(ALL_IMPORT_TYPES, this.type);
            return type ? type.name : 'Thông tin chung';
        }


        get total_price_with_supplier() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.total_exchanged_price + cur.supplier_allocation);
            }, 0)
        }

        get each_foreign_allocation_without_tax() {
            if (!this.total_price_with_supplier) return 0;
            return this.sum_foreign_cost_without_tax / this.total_price_with_supplier;
        }

        get need_allocation_products() {
            return this.products.filter(val => val.need_allocation);
        }

        get allocation_all() {
            if (this.type == 11 || this.type == 15 || this.type == 2 || this.type == 16) {
                let status = true;
                this.need_allocation_products.forEach(function (product) {
                    product.customer_allocations.forEach(function (customer) {
                        if (!customer.allocation) {
                            status = false;
                        }
                    })
                })
                return status;
            } else {
                let allocations = this.need_allocation_products.filter(val => val.allocation);
                return allocations.length === this.need_allocation_products.length;
            }
        }

        set allocation_all(value) {
            if (this.type == 11) {
                this.need_allocation_products.forEach(product => {
                    product.customer_allocations.forEach(customer => {
                        customer.allocation = !!value;
                    })
                })
            } else {
                this.need_allocation_products.forEach(val => {
                    val.allocation = !!value;
                });
            }

        }

        validatePrepickQty () {
            let status = true;
            this.need_allocation_products.forEach(function (product) {
                if (!product.validatePrepickQty()) {
                    status = false;
                }
            })
            return status;
        }

        // validateAllocationPickUp () {
        //     let sum_pick_up_cost = this.products.reduce((acc, cur) => {
        //         return acc + Number(cur.pick_up_cost || 0)
        //     }, 0);
        //     console.log(sum_pick_up_cost);
        //     return this.sum_pick_up_cost == sum_pick_up_cost;
        // }

        get has_delivery() {
            return this.warehouse_import.transition_type == 2 || this.product_import_request.transition_type == 2;
        }

        get trips() {
            return this._trips || [];
        }

        set trips(value) {
            this._trips = (value || []);
            if (this.mode != 'show') {
                for (let i = 0; i < this._trips.length; i++) {
                    let t = this._trips[i];
                    t.payer_company_amount = 0;
                    t.payer_employee_amount = t.total_cost_transition;
                }
            }
        }

        get total_cost_transition() {
            return this.trips.reduce((acc, cur) => {
                return acc + Number(cur.total_cost_transition);
            }, 0);
        }

        get payer_employee_amount() {
            if (this.mode == 'show') return this._payer_employee_amount;
            return this.trips.reduce((acc, cur) => {
                return acc + cur.payer_employee_amount;
            }, 0);
        }

        set payer_employee_amount(value) {
            this._payer_employee_amount = Number(value);
        }

        get payer_company_amount() {
            if (this.mode == 'show') return this._payer_company_amount;
            return this.trips.reduce((acc, cur) => {
                return acc + cur.payer_company_amount;
            }, 0);
        }

        set payer_company_amount(value) {
            this._payer_company_amount = Number(value);
        }

        get delivery_tax() {
            if (this.mode == 'show') return this._delivery_tax;
            return this.trips.reduce((acc, cur) => {
                return acc + Number(cur.delivery_tax);
            }, 0);
        }

        set delivery_tax(value) {
            this._delivery_tax = Number(value);
        }


        get sum_foreign_cost_without_tax () {
            return this.foreign_costs.reduce((acc, cur) => {
                return acc + (cur.calculate_tax ? 0 : cur.exchanged_value);
            }, 0)
        }

        get sum_qty () {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.qty || 0);
            }, 0)
        }

        get sum_price () {
            return this.products.reduce((acc, p) => {
                return acc + ((p._qty || 0) * p.exchanged_price);
            }, 0)
        }

        get sum_total () {
            return this.products.reduce((acc, p) => {
                return acc + Number(p.total || 0);
            }, 0);
        }

        get sum_import_price () {
            return this.products.reduce((acc, p) => {
                return acc + Number(p.import_price || 0);
            }, 0);
        }

        calculatePickUpCost () {
            let self = this;
            if (self.order_import_request) {
                self.products.forEach(p => {
                    p.pick_up_cost = (self.sum_pick_up_cost / self.order_import_request.total.amount_after_vat) * p.amount_after_vat;
                })
            }
        }

        calculateInlandCost () {
            let self = this;
            if (self.order_import_request) {
                self.products.forEach(p => {
                    p.inland_allocation = (self.sum_inland_cost_before_vat / self.order_import_request.total.amount_after_vat) * p.amount_after_vat;
                })
            }
        }

        calculateProducts() {
            let self = this;
            this.products.forEach(p => {
                if (self.type == 11) { // nhập hàng nước ngoài
                    let order_import_product = (self?.order_import_request?.products || []).find(val => val.id == p.order_import_product_id);
                    if (order_import_product) {
                        p.foreign_cost_not_tax = order_import_product?.foreign_cost_not_tax || 0;
                        p.inland_allocation = order_import_product?.inland_cost || 0;
                        p.amount_after_vat = order_import_product?.amount_after_vat || 0;
                        p.vat_percent = order_import_product?.vat_percent || 0;
                        p.vat_cost = order_import_product?.vat_cost || 0;
                        p.pick_up_cost = (self.sum_pick_up_cost / self.order_import_request?.total?.amount_after_vat) * order_import_product?.amount_after_vat;
                        let customers = [];
                        let details = order_import_product?.invoice_product?.details;

                        if (details) {
                            details.forEach(function (detail) {
                                customers.push({
                                    customer_id: detail.customer_id,
                                    customer_name: detail.customer_name,
                                    customer_code: detail.customer?.code,
                                    customer: detail.customer,
                                    contract_detail2_id: detail.contract_detail2_id,
                                    invoice_detail: detail,
                                    invoice_detail2_id: detail.id,
                                    order_request2_id: detail.order_request2_id,
                                    order_request: detail.order_request,
                                    // order_import_detail_id: detail.id,
                                    order_qty: detail.qty,
                                    qty: detail.qty,
                                    type: detail.type,
                                });
                            })
                        }

                        let firm_warranty_confirm_product = order_import_product?.invoice_product_guarantee?.firm_warranty_confirm_item?.firm_warranty_confirm_product;

                        if (firm_warranty_confirm_product) {
                            if (firm_warranty_confirm_product.customer_id) {
                                customers.push({
                                    customer_id: firm_warranty_confirm_product.customer_id,
                                    customer_name: firm_warranty_confirm_product.customer_name,
                                    customer_code: firm_warranty_confirm_product.customer_code,
                                    customer: firm_warranty_confirm_product.customer,
                                    firm_warranty_confirm_product_id: firm_warranty_confirm_product.id,
                                    firm_warranty_confirm_item_id: order_import_product?.invoice_product_guarantee?.firm_warranty_confirm_item?.id,
                                    firm_warranty_request_id: firm_warranty_confirm_product?.firm_warranty_confirm?.firm_warranty_request?.id,
                                    firm_warranty_request: firm_warranty_confirm_product?.firm_warranty_confirm?.firm_warranty_request,
                                    order_qty: order_import_product.qty,
                                    qty: order_import_product.qty,
                                    type: 3
                                });
                            }
                        }
                        p.customers = customers;
                    }
                } else if (self.type == 2) {
                    let product_arrived_notify = (self?.product_arrived_notify?.products || []).find(val => val.product_id == p.product_id);
                    if (product_arrived_notify) {
                        let customers = [];
                        product_arrived_notify.details.forEach(function (detail) {
                            let inland_contract_detail = detail.inland_contract_detail;
                            if (inland_contract_detail) {
                                customers.push({
                                    customer_id: inland_contract_detail.customer_id,
                                    customer_name: inland_contract_detail.customer_name,
                                    customer_code: inland_contract_detail.customer_code,
                                    inland_contract_detail_id: inland_contract_detail.id,
                                    inland_contract_detail: inland_contract_detail,
                                    inland_order_request_id: detail.inland_order_request_id,
                                    inland_order_request: detail.inland_order_request,
                                    order_qty: detail.qty_arrvied,
                                    qty: detail.qty_arrvied,
                                    type: detail.type || 1
                                });
                            }
                        })
                        p.customers = customers;
                    }
                }

            })
            console.log(this.products);
        }

        calculateFastDelivery() {
            if (this.type == 11 && this.order_import_request) {
                this.fast_deliveries = this.order_import_request.buy_contract2.fast_deliveries;
            }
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

        set arrange_delivery (value) {
            this._arrange_delivery =  new WarehouseImportArrangeDelivery(value, this);
        }

        get arrange_delivery () {
            return this._arrange_delivery || {};
        }

        set executors (value) {
            this._executors = (value || []).map(val => new WarehouseImportExecutor(val, this));
        }

        get executors () {
            return this._executors || [];
        }

        set pick_up_costs (value) {
            this._pick_up_costs = (value || []).map(val => new PickUpCost(val, this));
        }

        get pick_up_costs () {
            return this._pick_up_costs || [];
        }

        get sum_pick_up_cost() {
            return (this._pick_up_costs || []).reduce((acc, cur) => {
                return acc + Number(cur._value_before_vat || 0);
            }, 0);
        }

        addPickUpCost() {
            if (!this._pick_up_costs) this._pick_up_costs = [];
            this._pick_up_costs.push(new PickUpCost({}, this));
        }

        removePickUpCost(index) {
            this._pick_up_costs.splice(index, 1);
        }

        syncPickUp = () => {
            if (this.arrange_delivery.price) {
                let data = this.arrange_delivery.submit_data;
                let cost = this.all_inland_costs.find(val => val.en_name == 'arrange_cost');
                let item = {
                    cost_id: cost.id,
                    value_before_vat: data.total_money,
                    vat_percent: data.vat,
                    supplier_id: data.supplier_id,
                    disabled: true
                }
                let exist = this._pick_up_costs.find(val => val.cost_id == cost.id);
                if (exist) {
                    exist.value_before_vat = item.value_before_vat;
                    exist.vat_percent = item.vat_percent;
                    exist.supplier_id = item.supplier_id;
                } else {
                    this._pick_up_costs.push(new PickUpCost(item, this));
                }
            }
        }

        chooseEmployee = () => {
            let self = this;
            new BaseSearchModal({
                title: "Nhân viên",
                ajax: {
                    url: "{!! route('searchEmployee') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.role_by_company_current = false;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã nhân viên"},
                    {data: 'name', title: "Tên nhân viên"},
                    {data: 'department_name', title: "Phòng ban"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                    {data: 'keyword', search_type: "text", placeholder: "Tên nhân viên"},
                ]
            },
            function(obj) {
                self.choosesExecutor(obj);
                self.scope.$applyAsync();
            }).open();
        };

        choosesExecutor = (obj) => {
            let self = this;
            let status = true;
            self.executors.forEach(function (item) {
                if (item.employee_id == obj.id) {
                    status = false;
                }
            });

            if (!status) {
                toastr.warning('Nhân viên đã tồn tại!');
                return false;
            } else {
                self.addExecutor({
                    employee_id: obj.id,
                    employee_code: obj.code,
                    employee_name: obj.name,
                });
                toastr.success('Thêm nhân viên thành công!');
            }
        }

        addExecutor (value) {
            if (!this._executors) this._executors = [];
            this._executors.push(new WarehouseImportExecutor(value, this));
        }

        removeExecutor (index) {
            this._executors.splice(index, 1);
        }

        get submit_data() {
            return {
                work_id: this.work_id,
                account_has: this.account_has,
                sum_qty: this.sum_qty,
                allocate_type: this.allocate_type,
                warehouse_import_id: this.warehouse_import.id,
                product_import_request_id: this.product_import_request.id,
                is_import_direct: this.is_import_direct ? 1 : 0,
                note: this.note,
                lots: JSON.stringify(this.products.map(val => val.submit_data)),
                foreign_costs: this.foreign_costs.map(val => val.submit_data),
                foreign_costs_not_tax: this.foreign_costs_not_tax.map(val => val.submit_data),
                inland_costs: this.inland_costs.map(val => val.submit_data),
                pick_up_costs: this.pick_up_costs.map(val => val.submit_data),
                contract_costs: this.contract_costs.map(val => val.submit_data),
                fast_deliveries: this.fast_deliveries,
                sum_inland_cost_before_vat: this.sum_inland_cost_before_vat,
                sum_inland_cost_after_vat: this.sum_inland_cost_after_vat,
                sum_vat_inland_cost: this.sum_vat_inland_cost,
                exchange_rate: this.exchange_rate,

                payed_cost: this.payed_cost,
                sum_price_after_vat: this.sum_price_after_vat,
                sum_price: this.sum_price,
                sum_amount_allocated: this.sum_amount_allocated,
                sum_amount_allocated_after_vat: this.sum_amount_allocated_after_vat,
                sum_amount_after_extra: this.sum_amount_after_extra || 0,
                sum_amount_after_extra_vat: this.sum_amount_after_extra_vat || 0,
                sum_amount_after_extra_after_vat: this.sum_amount_after_extra_after_vat || 0,
                sum_pick_up_cost: this.sum_pick_up_cost || 0,
                vat_cost_allocated: this.vat_cost_allocated,
                vat_cost: this.vat_cost,
                vat_percent: this.vat_percent,

                sum_amount_price_buy: this.sum_amount_price_buy || 0,
                sum_amount_price_buy_vat: this.sum_amount_price_buy_vat || 0,
                sum_amount_price_buy_after_vat: this.sum_amount_price_buy_after_vat || 0,
                not_paying_bill: this.not_paying_bill || 0,
                arrange_delivery: this.arrange_delivery.submit_data,
                executors: this.executors.map(val => val.submit_data)
            }
        }
    }
</script>
