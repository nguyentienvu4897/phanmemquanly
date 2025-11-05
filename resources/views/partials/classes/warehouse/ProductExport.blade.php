@include('partials.classes.warehouse.WarehouseExportArrangeDelivery')
@include('partials.classes.warehouse.WarehouseExportExecutor')
<script>
    class ProductExport {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['warehouse_export', 'total_cost_transition', 'vat_cost', 'sum_amount_after_vat',
                'vat_cost_allocated', 'sum_amount', 'sum_amount_allocated', 'sum_amount_allocated_after_vat',
                'sum_inland_cost_before_vat', 'sum_inland_cost_after_vat', 'vat_inland_cost',
                'sum_amount_after_extra', 'sum_amount_after_extra_vat', 'sum_amount_after_extra_after_vat'
            ];
			this.set_on_parent = [
                'is_export_direct', 'products', 'warehouse_id', 'type', 'customer', 'request_products', 'contract',
                'trips', 'employee_create_contract', 'vat_percent', 'vat_percent_inland_cost', 'sale_invoice_percent',
                'cost_after_commission', 'sale_invoice', 'firm_contract', 'service_contract', 'tabs', 'wr_service_contract', 'executors', 'arrange_delivery',
                'note'
            ];
            this.mode = options.mode;
            this.scope = options.scope;
            if (form) {
                this.warehouses = form.warehouses;
                this.warehouse_export = form.warehouse_export || {};
                this.product_export_request = form.product_export_request || {};
                this.join_export_request = form.join_export_request || {};
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.setContractInfoOnParent();
                this.syncRequestQty();
                this.calculateDiscount();
            }
        }

        calculateDiscount () {
            if (this.type == 17) {
                this.sale_invoice = this.products.reduce((acc, cur) => {
                    return acc + (cur.discount_price * cur.qty);
                }, 0);
                this.rebate_price = this.products.reduce((acc, cur) => {
                    return acc + (cur.rebate_price * cur.qty);
                }, 0);
            }
        }


        get warehouse_export() {
            return this._warehouse_export;
        }

        set warehouse_export(value) {
            this._warehouse_export = value;
            this.set_on_parent.forEach((key) => {
                if (value.hasOwnProperty(key)) this[key] = value[key];
            })
            this.setContractInfoOnParent();
            this.syncRequestQty();
            this.syncRequestPrice();
            this.calculateDiscount();
        }

        get product_export_request() {
            return this._product_export_request;
        }

        set product_export_request(value) {
            if (value) {
                this._product_export_request = value;
                this.set_on_parent.forEach((key) => {
                    if (value.hasOwnProperty(key)) this[key] = value[key];
                })
                this.is_export_direct = !!this.is_export_direct;
                this.setContractInfoOnParent();
            }
        }

        get join_export_request() {
            return this._join_export_request;
        }

        set join_export_request(value) {
            if (value) {
                this._join_export_request = value;
                if (value.hasOwnProperty('products')) {
                    let all = (value.products || []).reduce((acc, cur) => {
                        return [...acc, ...cur.recipe_products];
                    }, []);
                    let result = [];
                    all.forEach(val => {
                        let exist = (result || []).find(p => p.product_id == val.product_id && p.unit_id == val.unit_id);
                        if (exist) exist.qty += val.qty;
                        else result.push(val);
                    })
                    this.products = result;
                }

                this.is_export_direct = !!value.is_export_direct;
            }


        }

        setContractInfoOnParent () {
            if (this.contract) {
                this.vat_percent = this.contract.vat_percent;
                this.sale_invoice_percent = this.contract.sale_invoice_percent;
                this.cost_after_commission = this.contract.cost_after_commission || 0;
                this.sale_invoice = this.contract.sale_invoice || 0;
            } else if (this.service_contract) {
                this.vat_percent = this.service_contract.vat_percent;
                this.sale_invoice_percent = this.service_contract.sale_invoice_percent;
                this.cost_after_commission = this.service_contract.cost_after_commission || 0;
                this.sale_invoice = this.service_contract.sale_invoice || 0;
            } else if (this.firm_contract) {
                this.vat_percent = this.firm_contract.vat_percent;
                this.sale_invoice_percent = this.firm_contract.sale_invoice_percent;
                this.cost_after_commission = this.firm_contract.cost_after_commission || 0;
                this.sale_invoice = this.firm_contract.sale_invoice || 0;
            } else if (this.wr_service_contract) {
                this.vat_percent = this.wr_service_contract.vat_percent;
                this.cost_after_commission = this.wr_service_contract.cost_after_commission || 0;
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

        get note() {
            if (this._note == null && this.warehouse_export) return this.warehouse_export.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set department(value) {
            this._department = value;
        }

        get department() {
            return this._department ? this._department : DEFAULT_USER.department_name;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductExportLot(val, this));
        }


        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProductExportTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get trips() {
            return this._trips || [];
        }

        set trips(value) {
            this._trips = (value || []);
            if (this.mode != 'show') {
                let remain = this.delivery_cost - this.payed_delivery_cost;
                if (remain < 0) remain = 0;
                for (let i = 0; i < this._trips.length; i++) {
                    let t = this._trips[i];
                    if (remain >= t.total_cost_transition) {
                        t.payer_company_amount = t.total_cost_transition;
                        t.payer_employee_amount = 0;
                    } else {
                        t.payer_company_amount = remain;
                        t.payer_employee_amount = t.total_cost_transition - remain;
                    }
                    remain -= t.payer_company_amount;
                }
            }
        }

        get branch_transfer_coefficient() {
            return this._branch_transfer_coefficient;
        }

        set branch_transfer_coefficient(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._branch_transfer_coefficient = value;
        }



        clearParent() {
            this.warehouse_export = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        syncRequestQty() {
            if (!this.products || !this.warehouse_export || !this.warehouse_export.warehouse_export_request || !this.warehouse_export.warehouse_export_request.products) return;
            this.products.forEach(p => {
                let product = this.warehouse_export.warehouse_export_request.products.find(val => compareProduct(val, p) &&
                    val.service_contract_item_product_id == p.service_contract_item_product_id &&
                    val.wr_service_contract_item_id == p.wr_service_contract_item_id &&
                    val.project_contract_tab_product_id == p.project_contract_tab_product_id &&
                    p.order_import_detail_id == val.order_import_detail_id &&
                    p.inland_notify_detail_id == val.inland_notify_detail_id &&
                    p.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                );

                if (product) {
                    p.export_prepick_qty = product.export_prepick_qty;
                    p.export_hold_qty = product.export_hold_qty;
                    p.export_total_qty = product.export_total_qty;
                    p.export_stock_qty = p.export_total_qty - p.export_prepick_qty - p.export_hold_qty;
                }
                if (this.type == 12) {
                    if (p.request_qty > p.qty) {
                        let total = p.qty * p.unit_coefficient;
                        if (total > p.export_hold_qty) {
                            p.export_from_hold = p.export_hold_qty;
                            p.export_from_stock = total - p.export_hold_qty;
                        } else {
                            p.export_from_hold = total;
                            p.export_from_stock = 0;
                        }
                    } else {
                        p.export_from_hold = p.export_hold_qty;
                        p.export_from_stock = p.export_stock_qty;
                    }
                } else {
                    if (p.request_qty > p.qty) {
                        let total = p.qty * p.unit_coefficient;
                        if (total > p.export_prepick_qty) {
                            p.export_from_prepick = p.export_prepick_qty;
                            p.export_from_stock = total - p.export_prepick_qty;
                        } else {
                            p.export_from_prepick = total;
                            p.export_from_stock = 0;
                        }
                    } else {
                        p.export_from_prepick = p.export_prepick_qty;
                        p.export_from_stock = p.export_stock_qty;
                    }
                }

            })
        }

        calculatePrepickQty() {
            if (this.is_export_direct) return;
            this.products.forEach(p => {
                if (this.type == 12) {
                    let total = p.export_from_hold;
                    p.acc_warehouses.forEach (w => {
                        let qty = w.qty * p.unit_coefficient;
                        if (qty >= total) {
                            w.export_from_hold = total;
                            w.export_from_stock = qty - total;
                        } else {
                            w.export_from_hold = qty;
                            total = total - qty;
                        }
                    });
                } else {
                    let total_prepick = p.export_from_prepick;
                    p.acc_warehouses.forEach (w => {
                        let qty = w.qty * p.unit_coefficient;
                        if (qty >= total_prepick) {
                            w.export_from_prepick = total_prepick;
                            w.export_from_stock = qty - total_prepick;
                        } else {
                            w.export_from_prepick = qty;
                            total_prepick = total_prepick - qty;
                        }
                    });
                }

            });
        }

        syncRequestPrice() {
            if (!this.products || !this.request_products) return;
            this.products.forEach(p => {
                let product = this.request_products.find(val => compareProduct(val, p) &&
                    val.service_contract_item_product_id == p.service_contract_item_product_id &&
                    val.wr_service_contract_item_id == p.wr_service_contract_item_id &&
                    val.project_contract_tab_product_id == p.project_contract_tab_product_id &&
                    p.order_import_detail_id == val.order_import_detail_id &&
                    p.inland_notify_detail_id == val.inland_notify_detail_id &&
                    p.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                );

                if (product) {
                    p.product_export_request_detail_id = product.id,
                    p.rebate_price = product.rebate_price;
                    p.price = product.price;
                    p.allocated_price = product.allocated_price;
                    p.extra_price = product.extra_price;
                    p.inland_cost = product.inland_cost;
                }
            })
        }


        get has_customer() {
            return [1, 2, 8, 12, 14, 16, 17].includes(this.type);
        }

        get is_sale() {
            return [1, 11, 13, 14, 16, 17].includes(this.type);
        }

        get showAllocatedPrice() {
            return [1, 4, 11, 13, 14, 16, 17].includes(this.type);
        }

        get has_contract() {
            return [1, 2, 8, 11, 13, 14, 16, 17].includes(this.type);
        }

        get has_delivery() {
            return this.warehouse_export.transition_type == 2;
        }

        get is_export_base_unit() {
            return !this.products.find(val => !val.is_export_base_unit);
        }

        get type_name() {
            let type = findType(ALL_EXPORT_TYPES, this.type);
            return type ? type.name : 'Thông tin chung';
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0)
        }

        get sum_amount_allocated() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_allocated;
            }, 0);
        }

        get sum_amount_after_extra() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_after_extra;
            }, 0);
        }

        get sum_amount_vat_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.vat_cost;
            }, 0);
        }

        get sum_amount_after_extra_vat() {
            if (!this.vat_percent) return 0;

            return Math.round(this.sum_amount_after_extra * (this.vat_percent || 0) / 100);
        }

        get sum_amount_after_extra_after_vat() {
            return this.sum_amount_after_extra + this.sum_amount_after_extra_vat;
        }

        get sum_export_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_export_price;
            }, 0)
        }

        get payed_delivery_cost() {
            if (this.contract) return this.contract.payed_delivery_cost || 0;
            if (this.service_contract) return this.service_contract.payed_delivery_cost || 0;
            return 0;
        }

        get delivery_cost() {
            if (this.contract) return this.contract.delivery_cost || 0;
            if (this.service_contract) return this.service_contract.delivery_cost || 0;
            return 0;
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

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

		get vat_percent() {
			return this._vat_percent ? Number(this._vat_percent) : 0;
		}

		set vat_percent(value) {
			this._vat_percent = Number(value);
		}

        set vat_percent_inland_cost(value) {
            this._vat_percent_inland_cost = Number(value);
        }

        get vat_percent_inland_cost() {
            return this._vat_percent_inland_cost;
        }

        get sum_inland_cost_before_vat () {
            return this.products.reduce((acc, cur) => {
                return acc + (Number(cur.total_inland_cost) || 0);
            }, 0);
        }

        get vat_inland_cost() {
            return this.sum_inland_cost_before_vat * (this.vat_percent_inland_cost || 0) / 100;
        }

        get sum_inland_cost_after_vat () {
            return this.sum_inland_cost_before_vat + this.vat_inland_cost;
        }

        get vat_cost () {
            if (!this.vat_percent) return 0;
            return this.sum_amount * (this.vat_percent || 0) / 100;
        }

        set vat_cost_allocated(value) {
            return this._vat_cost_allocated = value;
        }

        get vat_cost_allocated () {
            return this.sum_amount_allocated * (this.vat_percent || 0) / 100;
        }

        get sum_amount_after_vat () {
            return this.sum_amount + this.vat_cost;
        }

        get sum_amount_allocated_after_vat () {
            return this.sum_amount_allocated + this.vat_cost_allocated;
        }

        set arrange_delivery (value) {
            this._arrange_delivery =  new WarehouseExportArrangeDelivery(value, this);
        }

        get arrange_delivery () {
            return this._arrange_delivery || {};
        }

        set executors (value) {
            this._executors = (value || []).map(val => new WarehouseExportExecutor(val, this));
        }

        get executors () {
            return this._executors || [];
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
            this._executors.push(new WarehouseExportExecutor(value, this));
        }

        removeExecutor (index) {
            this._executors.splice(index, 1);
        }

        can_submit () {
            return !this.products.find(val => val.invalid);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                type: this.type,
                account_debt: this.account_debt,
                account_has: this.account_has,
                cost_debt_id: this.cost_debt_id,
                work: this.work,
                sum_inland_cost_before_vat: this.sum_inland_cost_before_vat || 0,
                sum_inland_cost_after_vat: this.sum_inland_cost_after_vat || 0,
                vat_inland_cost: this.vat_inland_cost || 0,
                vat_cost_allocated: this.vat_cost_allocated || 0,
                vat_percent: this.vat_percent,
                vat_percent_inland_cost:this.vat_percent_inland_cost,
                sum_amount: this.sum_amount,
                sum_amount_allocated: this.sum_amount_allocated,
                sum_amount_allocated_after_vat: this.sum_amount_allocated_after_vat,
                sum_amount_after_extra: this.sum_amount_after_extra || 0,
                sum_amount_after_extra_vat: this.sum_amount_after_extra_vat || 0,
                sum_amount_after_extra_after_vat: this.sum_amount_after_extra_after_vat || 0,
                warehouse_export_id: this.warehouse_export.id,
                note: this.note,
                lots: this.products.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                payer_type: this.payer_type,
                branch_transfer_coefficient: this._branch_transfer_coefficient,
                product_export_request_id: this.product_export_request?.id,
                join_export_request_id: this.join_export_request?.id,
                is_export_direct: this.is_export_direct ? 1 : 0,
                arrange_delivery: this.arrange_delivery.submit_data,
                executors: this.executors.map(val => val.submit_data)
            }
        }
    }
</script>
