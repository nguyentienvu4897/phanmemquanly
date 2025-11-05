<script>
    class ProductExportRequest {
        constructor(form, mode = 'create') {
            this.set_on_contract = [
                'products', 'customer_type', 'customer_name', 'customer_address',
                'customer_mobile', 'customer_contact_name', 'contact_address', 'note',
                'customer_contact_phone', 'delivery_place', 'customer_short_name', 'identity_card_number',
                'customer_id', 'vat_percent', 'warehouse_id', 'sale_invoice', 'cost_after_commission', 'sale_invoice_percent',
                'tabs'
            ];
            this.no_set = [
                'contract', 'service_contract', 'wr_service_contract', 'type', 'expected_borrow_date', 'return_date', 'project_contract',
                'product_import_request', 'product_transfer_requests', 'vat_cost', 'sum_amount_after_vat',
                'vat_cost_allocated', 'sum_amount', 'sum_amount_allocated', 'sum_amount_allocated_after_vat',
                'sum_amount_after_extra', 'sum_amount_after_extra_vat', 'sum_amount_after_extra_after_vat',
                'firm_contract'
            ];
            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
            this.warehouse_group_id = "{{\App\Model\Warehouse\WarehouseGroup::getGroupDefaultId()}}";
            this.all_warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
            this.delivery_types = @json(\App\Model\Warehouse\ExportModel::getHasDeliveryTypes());
            this.transition_type = '';
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }

                this.type = form.type || 1;
                this._contract = form.contract;
                this._service_contract = form.service_contract;
                this._wr_service_contract = form.wr_service_contract;
                this._project_contract = form.project_contract;
                this._firm_contract = form.firm_contract;
                this._product_import_request = form.product_import_request;
                this._product_transfer_requests = form.product_transfer_requests;
                this._expected_borrow_date = form.expected_borrow_date;
                this._return_date = form.return_date;
                this.products = form.products;
                this.need_install = !!Number(form.need_install);
            }
            if (form.need_install == null) this.need_install = true;
            if (this._contract) this._vat_percent = this._contract.vat_percent;
            if (this._service_contract) this._vat_percent = this._service_contract.vat_percent;
            if (this._wr_service_contract) this._vat_percent = this._wr_service_contract.vat_percent;
            this.firm_contract_tabs_original = [];
            this.firm_contract_tabs_combo = [];
            this.syncQty();
            this.groupAccessories();
            this.calculateCombo();
        }

        set sale_invoice (value) {
            this._sale_invoice = value;
        }

        get sale_invoice () {
            if (this.type == 17) {
                return this.products.reduce((acc, cur) => {
                    return acc + (cur.need_export ? (cur.discount_price * roundNumber(cur.qty, 2)) : 0);
                }, 0);
            }
            return this._sale_invoice;
        }

        get rebate_price () {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? (cur.rebate_price * roundNumber(cur.qty, 2)) : 0);
            }, 0);
        }

        get rate_over_limit_employee() {
            if (!this.limit_export_debt_employee) return 0;
            let result = (this.total_debt_export_employee_current - this.limit_export_debt_employee) / this.limit_export_debt_employee * 100;
            return result > 0 ? roundNumber(result, 0) : 0;
        }

        get rate_over_limit_customer() {
            if (!this.limit_export_debt_customer) return 0;
            let result = (this.total_debt_export_customer_current - this.limit_export_debt_customer) / this.limit_export_debt_customer * 100;
            return result > 0 ? roundNumber(result, 0) : 0;
        }

        get total_debt_export_customer_current () {
            return (this.total_debt_export_customer || 0) + this.sum_amount_after_extra_after_vat;
        }

        get total_debt_export_employee_current () {
            return (this.total_debt_export_employee || 0) + this.sum_amount_after_extra_after_vat;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get product_import_request() {
            return this._product_import_request;
        }

        set product_import_request(value) {
            this._product_import_request = value;
            if (value) {
                this.products = value.products;
                this.vat_percent_inland_cost = value.vat_percent_inland_cost;
                this.vat_percent = value.vat_percent;
            }
        }

        get contract_costable() {
            return this._contract_costable;
        }

        set contract_costable(value) {
            this._contract_costable = value;
        }

        get contract() {
            return this._contract;
        }

        set contract(value) {
            this._contract = value || {};
            if (value) {
                this.set_on_contract.forEach((key) => {
                    if (value.hasOwnProperty(key)) this[key] = value[key];
                })
            }
        }

        get service_contract() {
            return this._service_contract;
        }

        set service_contract(value) {
            this._service_contract = value || {};
            this.set_on_contract.forEach((key) => {
                if (value.hasOwnProperty(key)) {
                    this[key] = value[key];
                }
            })
        }

        get wr_service_contract() {
            return this._wr_service_contract;
        }

        set wr_service_contract(value) {
            this._wr_service_contract = value || {};
            this.set_on_contract.forEach((key) => {
                if (value.hasOwnProperty(key)) {
                    this[key] = value[key];
                }
            })
        }

        get project_contract() {
            return this._project_contract;
        }

        set project_contract(value) {
            this._project_contract = value || {};
            this.set_on_contract.forEach((key) => {
                if (value.hasOwnProperty(key)) this[key] = value[key];
            })
        }

        get firm_contract() {
            return this._firm_contract;
        }

        set firm_contract(value) {
            this._firm_contract = value || {};
            this.set_on_contract.forEach((key) => {
                if (value.hasOwnProperty(key)) this[key] = value[key];
            })
            if (!this.firm_contract_tabs_original.length && value.tabs) {
                this.firm_contract_tabs_original = value.tabs;
            }
            if (this.type == 15 && value.tabs && !this.firm_contract_tab_selected.length) {
                this.firm_contract_tab_selected = value.tabs;
            }
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProductExportRequestTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        changeTypeRequest = () => {
            if (this.type == 3) this.is_export_direct = false;
            this.firm_tab_ids = [];
            this.firm_contract_tabs_original = [];
        }

        get expected_borrow_date() {
            if (!this._expected_borrow_date) return '';
            return moment(this._expected_borrow_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_borrow_date(value) {
            if (!value) return this._expected_borrow_date = null;
            this._expected_borrow_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get return_date() {
            if (!this._return_date) return '';
            return moment(this._return_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set return_date(value) {
            if (!value) return this._return_date = null;
            this._return_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get customer_unit() {
            return this.customer_type == 1 ? this.gara_name : (this.customer_short_name ? this.customer_short_name : this.customer_name);
        }

        get parent() {
            if (this.type == 1 || this.type == 2) return this.contract;
            if (this.is_return) return this.product_import_request;
            if (this.type == 11) return this.service_contract;
            if (this.type == 13) return this.project_contract;
            if (this.type == 14 || this.type == 15) return this.firm_contract;
            if (this.type == 16 || this.type == 17) return this.wr_service_contract;
            return {};
        }

        set parent(value) {
            if (this.type == 1 || this.type == 2) {
                this.contract = value;
            } else if (this.is_return) {
                this.product_import_request = value;
            } else if (this.type == 11) {
                this.service_contract = value;
            } else if (this.type == 13) {
                this.project_contract = value;
            } else if (this.type == 14 || this.type == 15) {
                this.firm_contract = value;
            } else if (this.type == 16 || this.type == 17) {
                this.wr_service_contract = value;
            }
        }



        get total_km_expected() {
            return this._total_km_expected || 0;
        }

        set total_km_expected(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._total_km_expected = value;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductExportRequestDetail(val, this));
            this.groupAccessories();
        }

        get need_export_products() {
            return this.products.filter(val => val.is_export);
        }

        get check_all() {
            var productExports = this.products.filter(val => val.need_export);
            return productExports.length == this.products.length;
        }

        set check_all(value) {
            this.products.forEach(val => {
                val.need_export = !!value;
            });
        }

        addProduct(product) {
            product.unit_id = product.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new ProductExportRequestDetail(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? roundNumber(cur.qty, 2) : 0);
            }, 0)
        }

        get sum_stock() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.can_export_qty || 0) : 0);
            }, 0)
        }

        get sum_prepick() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.prepick_qty || 0) : 0);
            }, 0)
        }

        get sum_hold() {
            return this.products.reduce((acc, cur) => {
                return acc + ((cur.need_export && this.customer_id) ? Number(cur.hold_qty || 0) : 0);
            }, 0)
        }

        get sum_contract() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.contract_qty || 0) : 0);
            }, 0)
        }

        get sum_exported() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.exported_qty || 0) : 0);
            }, 0)
        }

        get sum_exporting() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.exporting_qty || 0) : 0);
            }, 0)
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.total_amount : 0);
            }, 0)
        }

        get sum_amount_allocated() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.total_amount_allocated : 0);
            }, 0);
        }

        get sum_amount_after_extra() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.total_amount_after_extra : 0);
            }, 0);
        }

        get sum_amount_after_extra_vat() {
            if (!this.vat_percent) return 0;
            return Math.round(this.sum_amount_after_extra * (this.vat_percent || 0) / 100);
        }

        get sum_amount_after_extra_after_vat() {
            return this.sum_amount_after_extra + this.sum_amount_after_extra_vat;
        }

        get vat_percent() {
            if (this.type === 14) {
                return this._vat_percent;
            } else {
                if (this.contract) return this.contract?.vat_percent || 0;
                if (this.service_contract) return this.service_contract?.vat_percent || 0;
                if (this.wr_service_contract) return this.wr_service_contract?.vat_percent || 0;
            }

            return this._vat_percent;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value);
        }

        set vat_percent_inland_cost(value) {
            this._vat_percent_inland_cost = value;
        }

        get vat_percent_inland_cost() {
            return this._vat_percent_inland_cost;
        }

        get vat_cost() {
            if (!this.vat_percent) return 0;
            return this.sum_amount * (this.vat_percent || 0) / 100;
        }

        // get vat_cost xuat tra lai ncc
        get sum_amount_vat_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.vat_cost : 0);
            }, 0);
        }

        get vat_cost_allocated() {
            if(this.is_return) {
                return this.sum_amount_vat_cost;
            }

            if (!this.vat_percent) return 0;

            return this.sum_amount_allocated * (this.vat_percent || 0) / 100;
        }

        get sum_amount_after_vat() {
            return this.sum_amount + this.vat_cost;
        }

        get sum_amount_allocated_after_vat() {
            return this.sum_amount_allocated + this.vat_cost_allocated;
        }

        get sum_imported() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.imported_qty || 0) : 0);
            }, 0)
        }

        get sum_returned() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.returned_qty || 0) : 0);
            }, 0)
        }


        clearParent() {
            this.parent = {};
            this.set_on_contract.forEach((key) => {
                this[key] = null;
            })
        }

        get has_customer() {
            return [1, 2, 8, 11, 13, 14, 15, 16, 17].includes(parseInt(this.type));
        }

        get has_contract() {
            return [1, 2, 8].includes(parseInt(this.type));
        }

        get has_delivery() {
            return arrayInclude(this.delivery_types, this.type);
        }

        get is_sale() {
            return this.type == 1 || this.type == 2 || this.type == 14 || this.type == 15 || this.type == 16 || this.type == 17;
        }

        get need_contract_info() {
            return (this.contract || this.service_contract) && [1, 2, 11, 13, 14, 15].includes(parseInt(this.type));
        }

        get is_rule_contract_export() {
            return this.type == 1 && this.contract && this.contract.type == 3;
        }

        get is_borrow() {
            return this.type == 3;
        }

        get is_return() {
            return this.type == 4;
        }

        get is_warehouse_transfer() {
            return arrayInclude([5, 6], this.type);
        }

        get check_exported() {
            return this.contract || this.type == 14 || this.type == 15 || this.type == 16 || this.type == 17;
        }

        // get can_export_prepick() {
        //     return !this.is_export_direct && (this.type == 11 || this.type == 13 || this.type == 14 || this.type == 15 || (this.has_contract && this.contract && (this.contract.type == 1 || this.contract.type == 3)));
        // }

        get can_submit() {
            return this.products.find(val => roundNumber(val.qty, 2) > 0 && val.need_export) && this.is_valid;
        }

        get has_parent() {
            return [1, 2, 4, 7, 11, 13, 14, 15, 16, 17].includes(parseInt(this.type))
        }

        get need_warehouse() {
            return this.type != 7 && !this.is_export_direct;
        }

        get need_warehouse_promo() {
            return this.parent?.type == 3 && this.type == 1 && !this.is_export_direct;
        }

        get root_buy_contract() {
            if (!this.product_import_request) return {};
            if (this.product_import_request.product_arrived_notify) {
                return this.product_import_request.product_arrived_notify.contract || this.product_import_request.product_arrived_notify.inland_contract;
            } else if (this.product_import_request.inland_product_arrived_notify) {
                return this.product_import_request.inland_product_arrived_notify.contract;
            } else if (this.product_import_request.rule_inland_product_arrived_notify) {
                return this.product_import_request.rule_inland_product_arrived_notify.summary;
            } else if (this.product_import_request.inland_product_arrived_new) {
                return this.product_import_request.inland_product_arrived_new.inland_buy_contract_new;
            } else return {};
        }

        syncQty() {
            // hàm này dùng cho màn sửa
            if (this.is_return) {
                if (!this._products || !this._product_import_request || !this._product_import_request.products) return;
                this._products.forEach(val => {
                    let product = this._product_import_request.products.find(e => compareProduct(e, val) &&
                        e.order_import_detail_id == val.order_import_detail_id &&
                        e.inland_notify_detail_id == val.inland_notify_detail_id &&
                        e.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                    );
                    if (product) {
                        val.imported_qty = product.imported_qty;
                        val.returned_qty = product.returned_qty;
                    }
                })

            } else if (this.type == 14 || this.type == 15) {
                let modeStatus = this.mode;
                if (!this._products || !this._firm_contract || !this._firm_contract.products) return;
                this._products.forEach(val => {
                    let product = this._firm_contract.products.find(e => e.product_id == val.product_id);
                    if (product && modeStatus != 'show') {
                        val.contract_qty = product.contract_qty;
                        val.exporting_qty = product.exporting_qty;
                        val._qty = val.contract_qty - val.exported_qty - val.exporting_qty;
                    }
                })

                this.tabs.forEach(tab => {
                    tab.products.forEach(val => {
                        let product = this.products.find(e => e.product_id == val.product_id && e.unit_id == val.unit_id);
                        if (product && modeStatus != 'show') {
                            val._qty = val.contract_qty - val.exported_qty - product.exporting_qty;
                        }
                    })
                })

            } else if (this.type == 16 || this.type == 17) {
                if (!this._products || !this._wr_service_contract || !this._wr_service_contract.products) return;
                this._products.forEach(val => {
                    let product = this._wr_service_contract.products.find(e => e.product_id == val.product_id);
                    if (product) {
                        val.contract_qty = product.contract_qty;
                        val.exporting_qty = product.exporting_qty;
                        val._qty = product.contract_qty - val.exported_qty - val.exporting_qty;
                    }
                })
            }
        }

        syncApproveInfo(products) {
            if (!this.products || !products) return;
            this.all_products.forEach(product => {
                let obj = products.find(val => compareProduct(val, product) &&
                    product.order_import_detail_id == val.order_import_detail_id &&
                    product.inland_notify_detail_id == val.inland_notify_detail_id &&
                    product.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                );
                if (obj) product.approved_qty = obj.qty;
                else product.approved_qty = 0;
            })
        }

        get can_export_prepick() {
            return !this.is_export_direct && (this.type == 11 || this.type == 14 || this.type == 17 || ((this.type == 1 || this.type == 2) && this.contract && (this.contract.type == 1 || this.contract.type == 2 || this.contract.type == 3 || this.contract.type == 6)));
        }

        get export_from_prepick() {
            return (this.type == 1 && (this.contract.type == 4 || this.contract.type == 5 || this.contract.type == 6));
        }

        updateInStock(products) {
            let self = this;
            [...this.products, ...this.accessories].forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) {
                    val.in_stock = Number(product.in_stock);
                    val.in_promotion_stock = Number(product.in_promotion_stock);
                    val.in_warehouse = Number(product.in_warehouse);
                    val.prepick_qty = Number(product.prepick_qty);
                    val.hold_qty = Number(product.hold_qty);
                    val.unit_coefficient = Number(product.unit_coefficient);
                } else {
                    val.in_stock = 0;
                    val.in_promotion_stock = 0;
                    val.in_warehouse = 0;
                    val.prepick_qty = 0;
                    val.hold_qty = 0;
                    val.unit_coefficient = 1;
                }
            })
            if (this.firm_contract?.tabs) {
                this.tabs.forEach(tab => {
                    tab.products.forEach(val => {
                        let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                        if (product) {
                            val.in_stock = Number(product.in_stock);
                            val.in_promotion_stock = Number(product.in_promotion_stock);
                            val.in_warehouse = Number(product.in_warehouse);
                            val.prepick_qty = Number(product.prepick_qty);
                            val.hold_qty = Number(product.hold_qty);
                            val.unit_coefficient = Number(product.unit_coefficient);
                        } else {
                            val.in_warehouse = 0;
                            val.in_promotion_stock = 0;
                            val.in_stock = 0;
                            val.prepick_qty = 0;
                            val.hold_qty = 0;
                            val.unit_coefficient = 1;
                        }
                    })
                })
            }
            this.groupAccessories();
        }

        updateInStockCombo(products) {
            [...this.all_combos].forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) {
                    val.in_stock = product.in_stock;
                    val.prepick_qty = product.prepick_qty;
                } else {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                }
            })
        }

        get accessories() {
            return this.products.reduce((acc, cur) => {
                if (cur.is_export) acc = [...acc, ...cur.accessories];
                return acc;
            }, [])
        }

        get has_accessories() {
            return this.products.find(p => p.accessories.length);
        }

        groupAccessories() {
            this.all_products = [...this.need_export_products];
            return;
            let group = [];
            this.accessories.forEach(a => {
                let exist = group.find(val => val.product_id == a.product_id && val.unit_id == a.unit_id);
                if (exist) exist.qty += a.qty;
                else group.push(a.submit_data);
            })
            this.all_products = [...this.need_export_products, ...group];
            if (this.total_products) {
                this.all_products.forEach(p => {
                    let product = this.total_products.find(val => compareProduct(p, val));
                    if (product) {
                        p.exported_qty = product.exported_qty;
                        p.returned_qty = product.returned_qty;
                        p.base_exported_qty = product.base_exported_qty;
                        p.borrow_returned_qty = product.borrow_returned_qty;
                    } else {
                        p.exported_qty = 0;
                        p.returned_qty = 0;
                        p.base_exported_qty = 0;
                        p.borrow_returned_qty = 0;
                    }
                })
            }
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid && val.need_export);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get product_transfer_requests() {
            return this._product_transfer_requests || [];
        }

        set product_transfer_requests(value) {
            this._product_transfer_requests = (value || []);
            let all_products = this._product_transfer_requests.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, []);
            let grouped_products = all_products.reduce((acc, cur) => {
                let exist = acc.find(val => val.product_id == cur.product_id && val.unit_id == cur.unit_id);
                if (exist) exist.qty = Number(exist.qty) + Number(cur.qty);
                else acc.push({...cur});
                return acc;
            }, []);
            this.products = grouped_products;
        }

        addProductTransferRequest(request) {
            this.product_transfer_requests = [...this.product_transfer_requests, request];
        }

        removeProductTransferRequest(index) {
            this.product_transfer_requests.splice(index, 1);
            this.product_transfer_requests = this.product_transfer_requests;
        }

        get export_base_unit() {
            return !this.products.find(val => val.unit_id != val.base_unit_id);
        }

        get all_combos() {
            return this._all_combos || [];
        }

        set all_combos(value) {
            this._all_combos = (value || []);
        }

        calculateCombo() {
            if (!this.is_rule_contract_export || !this.combo_campaigns) return;
            let all = this.combo_campaigns.reduce((acc, cur) => {
                return [...acc, ...cur.calculated_combo.map(val => val.selected.products)];
            }, []).filter(val => val).flat();
            let result = [];
            all.forEach(val => {
                let exist = result.find(el => el.product_id == val.product_id && el.unit_id == val.unit_id);
                if (exist) exist.qty += Number(val.qty);
                else result.push({...val, qty: Number(val.qty)})
            })
            this.all_combos = result;
        }

        get combo_campaigns() {
            return this._combo_campaigns || [];
        }

        set combo_campaigns(value) {
            this._combo_campaigns = (value || []).map(val => new ProductExportRequestCombo(val, this));
            this.calculateCombo();
        }

        addComboCampaign(campaign) {
            if (!this._combo_campaigns) this._combo_campaigns = [];
            this._combo_campaigns.push(new ProductExportRequestCombo(campaign, this));
            this.calculateCombo();
            this.groupAccessories();
        }

        removeComboCampaign(index) {
            this._combo_campaigns.splice(index, 1);
            this.calculateCombo();
            this.groupAccessories();
        }

        checkInCombo(product) {
            for (let i = 0; i < this.combo_campaigns.length; i++) {
                if (this.combo_campaigns[i].products.find(val => val.product_id == product.product_id)) return true;
            }
            return false;
        }

        get can_change_warehouse() {
            return this.type != 1 || !this.contract || (this.contract && this.contract.type != 4 && this.contract.type != 5);
        }

        get need_check_warehouse() {
            return !(this.type == 1 && this.contract && (this.contract.type == 4 || this.contract.type == 5));
        }

        get contract_url() {
            if (!jQuery.isEmptyObject(this.contract)) {
                if (this.contract.type == 1) {
                    return `/admin/contracts/${this.contract.id}/show`;
                } else if (this.contract.type == 2) {
                    return `/admin/sale/sale_orders/${this.contract.id}/show`;
                } else if (this.contract.type == 3) {
                    return `/admin/sale/rule_contracts/${this.contract.id}/show`;
                } else if (this.contract.type == 4) {
                    return `/admin/sale/liquidation_contracts/${this.contract.id}/show`;
                } else if (this.contract.type == 5) {
                        return `/admin/sale/liquidation_orders/${this.contract.id}/show`;
                } else if (this.contract.type == 6) {
                    return `/admin/sale/contract_addition_annexes/${this.contract.id}/show`;
                } else if (this.contract.type == 7) {
                    return `/admin/sale/rule_contract_annexes/${this.contract.id}/show`;
                } else {
                    return '#';
                }
            } else if (this.contract_costable) {
                return this.contract_costable.link;
            } else {
                return '#';
            }
        }

        get sum_inland_cost_before_vat() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? roundNumber(cur.total_inland_cost) : 0)
            }, 0);
        }

        get vat_inland_cost() {
            return this.sum_inland_cost_before_vat * this.vat_percent_inland_cost / 100;
        }

        get sum_inland_cost_after_vat() {
            return this.sum_inland_cost_before_vat + this.vat_inland_cost;
        }

        get submit_data() {
            return {
                is_export_direct: this.type != 3 ? (this.is_export_direct ? 1 : 0) : 0,
                promo_warehouse_id: this.promo_warehouse_id,
                type: this.type,
                transition_type: this.transition_type,
                total_km_expected: this.total_km_expected,
                warehouse_id: this.warehouse_id,
                warehouse_export_direct_id: this.warehouse_export_direct_id,
                export_company_id: this.export_company_id,
                kind_of_import: this.kind_of_import,
                import_warehouse_id: this.import_warehouse_id,
                contract_id: this.contract ? this.contract.id : null,
                service_contract_id: this.service_contract ? this.service_contract.id : null,
                wr_service_contract_id: this.wr_service_contract ? this.wr_service_contract.id : null,
                firm_contract_id: this.firm_contract ? this.firm_contract.id : null,
                firm_tab_vat_percent: this.firm_tab_vat_percent || 0,
                product_import_request_id: this.product_import_request_id,
                expected_borrow_date: this._expected_borrow_date,
                return_date: this._return_date,
                products: this.products.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                note: this.note,
                product_transfer_requests: this.product_transfer_requests.map(val => val.id),
                combo_campaigns: this.combo_campaigns.map(val => val.submit_data),
                combo: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    qty: val.qty
                })),
                // need_install: this.need_install,
                // warehouse_import_id: this.warehouse_import_id,
                need_install: false,
                customer_id: this.customer_id,
                contract_costable_id: this.contract_costable?.contract_costable_id,
                contract_costable_type: this.contract_costable?.contract_costable_type,
                vat_percent: this._vat_percent,
                vat_cost_allocated: this.vat_cost_allocated,
                sum_amount_allocated: this.sum_amount_allocated,
                sum_amount_allocated_after_vat: this.sum_amount_allocated_after_vat,
                sum_amount: this.sum_amount,
                vat_percent_inland_cost: this.vat_percent_inland_cost,
                sum_amount_after_extra: this.sum_amount_after_extra || 0,
                sum_amount_after_extra_vat: this.sum_amount_after_extra_vat || 0,
                sum_amount_after_extra_after_vat: this.sum_amount_after_extra_after_vat || 0
            }
        }
    }
</script>
