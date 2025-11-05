@include('partials.classes.sale.ContractPayment')
@include('partials.classes.sale.ServiceQuotationItemProduct')
@include('partials.classes.sale.ServiceQuotationItem')
@include('partials.classes.sale.ServiceQuotationCost')
@include('partials.classes.sale.ServiceQuotation')
@include('partials.classes.sale.ServiceContractItemProduct')
@include('partials.classes.sale.ServiceContractItem')
@include('partials.classes.sale.ServiceContractCost')
@include('partials.classes.sale.Customer')
<script>
    class ServiceContract {
        constructor(contract, mode = "edit", scope = null) {
            this.template_map = {
                "{{ \App\Model\Common\ReportTemplate::HOP_DONG_DICH_VU }}":
                @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HOP_DONG_DICH_VU)).template,
                "{{ \App\Model\Common\ReportTemplate::DON_HANG_DICH_VU_04A }}":
                @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::DON_HANG_DICH_VU_04A)).template,
                "{{ \App\Model\Common\ReportTemplate::HOP_DONG_DAO_TAO_NGHE }}":
                @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HOP_DONG_DAO_TAO_NGHE)).template,
            };
            this.extra_cost_type = 1;
            this.contract_types = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getServiceContractTemplates())->get());
            this.no_set = ['items', 'total_extra_cost', 'sale_invoice', 'product_price', 'contract_product_price',
                'work_price', 'sum_cost', 'total_price', 'cost_after_sale', 'cost_after_commission', 'vat_cost',
                'payed_cost', 'quotations', 'payments', 'identity_card_date', 'cost_before_vat', 'costs', 'revenue_costs', 'delivery_cost_after_extra',
                'total_sale_invoice'];
            this.no_set_quotation = [...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path', 'identity_card_number', 'customer_id', 'customer_type', 'customer_name', 'vat_extra_cost_percent', 'vat_extra_cost', 'commission_cost_percent', 'commission_cost'];
            this.no_clear = ['template_map', 'no_set', 'no_set_quotation', 'no_clear', 'scope', 'mode', 'code', 'code_input', 'department_main', 'departments_support'];
            this.scope = scope;
            this.mode = mode;
            this.items = contract.items;
            this.contract_products = contract.contract_products || contract.quotation_products || [];
            this.quotations = contract.quotations || [];
            this.payments = contract.payments || [new ContractPayment({percent: 100}, this)];
            this.commission_cost_percent_original = contract.commission_cost_percent;
            this.commission_cost_original = contract.commission_cost || 0;
            this._identity_card_date = contract.identity_card_date;
            if (contract) {
                for (let key in contract) {
                    if (!this.no_set.includes(key)) this[key] = contract[key];
                }
            }
            this.approver = contract.approver || {};
            this.costs = contract.costs || [];
            this.revenue_costs = contract.revenue_costs || [];
            this.export_cols = [{id: this.id, code: 'Hợp đồng'}, ...(this.addition_annexes || [])];
        }

        calculateExportSummary(data) {
            let products = [];
            data.forEach(p => {
                let exist = products.find(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
                if (exist) {
                    exist[`col-${p.service_contract_id}`] = p.qty;
                    exist[`col-export-${p.service_contract_id}`] = p.exported_qty;
                    exist[`col-decrease-${p.service_contract_id}`] = p.decrease_qty;
                    exist[`col-returned-${p.service_contract_id}`] = p.returned_qty;
                } else {
                    let new_product = p;
                    new_product[`col-${p.service_contract_id}`] = p.qty;
                    new_product[`col-export-${p.service_contract_id}`] = p.exported_qty;
                    new_product[`col-decrease-${p.service_contract_id}`] = p.decrease_qty;
                    new_product[`col-returned-${p.service_contract_id}`] = p.returned_qty;
                    products.push(new_product);
                }
            })
            this.export_products = products;
        }

        getReturnedQty(product, col) {
            return Number(product[`col-returned-${col.id}`]) || '-';
        }

        getDecreaseQty(product, col) {
            return Number(product[`col-decrease-${col.id}`]) || '-';
        }

        getExportedQty(product, col) {
            return Number(product[`col-export-${col.id}`]) || '-';
        }

        getContractQty(product, col) {
            return Number(product[`col-${col.id}`]) || '-';
        }

        get items() {
            return this._items || [];
        }

        set items(value) {
            let old_products = this.products;
            value = (value || []).map(val => new ServiceContractItem(val, this));
            value.forEach(i => {
                i.products.forEach(p => {
                    let exist = (old_products || []).find(val => val.quotation_item_product_id == p.quotation_item_product_id);
                    if (exist) {
                        p.total_extra = exist.total_extra;
                        p.total_discount = exist.total_discount;
                        p.exported_qty = exist.exported_qty;
                    }
                })
            });
            this._items = value;
        }

        get products() {
            return this.items.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, []);
        }

        get contract_products() {
            return this._contract_products || [];
        }

        set contract_products(value) {
            this._contract_products = (value || []).map(val => new ServiceContractItemProduct(val, this));
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ServiceContractCost(val, this));
        }

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ServiceContractCost(val, this));
        }

        get quotation_costs() {
            return this.quotations.reduce((acc, cur) => {
                let costs = cur.costs.filter(c => !c.cost.revenue_calculation)
                return [...acc, ...costs];
            }, []);
        }

        get quotation_revenue_costs() {
            return this.quotations.reduce((acc, cur) => {
                let revenue_costs = cur.costs.filter(c => c.cost.revenue_calculation)
                return [...acc, ...revenue_costs];
            }, []);
        }

        get quotation() {
            if (!this._quotations) return {};
            return this._quotations[0] || {};
        }

        get quotations() {
            return this._quotations;
        }

        set quotations(quotations) {
            this.origin_quotations = quotations;
            this._quotations = (quotations || []).map(val => new ServiceQuotation(val, this));
            if (quotations && quotations.length) {
                let quotation = quotations[0];
                for (let key in quotation) {
                    if (!this.no_set_quotation.includes(key)) this[key] = quotation[key];
                }
                if (quotation.customer) {
                    this.customer_id = quotation.customer.id;
                    this.customer_name = quotation.customer.fullname;
                    this.customer_type = quotation.customer.customer_type;
                    this.bank_name = quotation.customer.bank_name;
                    this.bank_province_id = quotation.customer.bank_province_id;
                    this.bank_branch = quotation.customer.bank_branch;
                    this.account_number = quotation.customer.account_number;
                    this.account_name = quotation.customer.account_name;
                    this.invoice_export_address = quotation.customer.invoice_export_address;
                    if (quotation.customer_type == 2) {
                        this.identity_card_number = quotation.customer.tax_code;
                    } else {
                        this.identity_card_number = quotation.customer.identity_card_number;
                    }
                    if (!this.customer_deputy_id) {
                        if (this.customer.deputies.length) this.customer_deputy_id = this.customer.deputies[0].id;
                        else this.customer_deputy_id = null;
                    }
                }
                this.contact_address = quotation.customer_address;
                if (this.mode !== 'show') {
                    let items = quotations.reduce((acc, cur) => {
                        return [...acc, ...cur.items];
                    }, []);

                    items.forEach(c => {
                        let exist = this.items.find(val => val.service_id === c.service_id && val.service_level_id === c.service_level_id);
                        if (exist) c.total_discount = exist.total_discount
                    })
                    this.items = items;
                    let all_costs = quotations.reduce((acc, cur) => {
                        let costs = cur.costs.filter(c => !c.cost.revenue_calculation);
                        return [...acc, ...costs];
                    }, []);
                    let costs = [];
                    all_costs.forEach(c => {
                        let exist = costs.find(val => val.cost_id == c.cost_id);
                        if (!exist) costs.push({...c, price: c.value});
                        else exist._price = exist._price + Number(c.value);
                    })
                    this.costs = costs;

                    let all_revenue_costs = quotations.reduce((acc, cur) => {
                        let revenue_costs = cur.costs.filter(c => c.cost.revenue_calculation);
                        return [...acc, ...revenue_costs];
                    }, []);
                    let revenue_costs = [];
                    all_revenue_costs.forEach(c => {
                        let exist = revenue_costs.find(val => val.cost_id == c.cost_id);
                        if (!exist) revenue_costs.push({...c, price: c.value});
                        else exist._price = exist._price + Number(c.value);
                    })
                    this.revenue_costs = revenue_costs;
                }
            }
        }

        get customer_type() {
            return this._customer_type;
        }

        set customer_type(value) {
            this._customer_type = value;
        }

        get contract_type() {
            return this._contract_type;
        }

        set contract_type(value) {
            if (value == this._contract_type) return this._contract_type = value;
            let tmp = this._contract_type;
            this._contract_type = value;
            if (!this.template) {
                this.setTemplate();
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn thay đổi loại hợp đồng, thông tin mẫu in sẽ bị thay đổi!",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        self.setTemplate();
                    } else {
                        self._contract_type = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                            $('.select2').trigger('change');
                        }
                    }
                })
            }
        }

        get payments() {
            return this._payments;
        }

        set payments(value) {
            if (value) this._payments = value.map(val => new ContractPayment(val, this));
            else this._payments = [];
        }

        get customer_deputy_id() {
            return this._customer_deputy_id;
        }

        set customer_deputy_id(value) {
            this._customer_deputy_id = value;
            if (!this.customer || !this.customer.deputies.length) return;
            let deputy = this.customer.deputies.find(val => val.id == this.customer_deputy_id);
            if (deputy) {
                this.deputy_name = deputy.name;
                this.deputy_role = deputy.role;
            } else {
                this.deputy_name = '';
                this.deputy_role = '';
            }
        }

        get product_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.product_price;
            }, 0) + this.contract_products.reduce((acc, cur) => {
                return acc + cur.product_price;
            }, 0);
        }

        get contract_product_price() {
            return this.contract_products.reduce((acc, cur) => {
                return acc + cur.product_price;
            }, 0);
        }

        get work_price() {
            return this.items.reduce((acc, cur) => {
                return acc + cur.work_price;
            }, 0);
        }

        get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0);
        }

        get cost_price() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
        }

        get revenue_cost_price() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
        }

        // get delivery_cost() {
        //     return this._delivery_cost ? this._delivery_cost.toLocaleString('en') : 0;
        // }
        //
        // set delivery_cost(value) {
        //     this._delivery_cost = parseNumberString(value);
        // }

        get total_price() {
            return this.work_price + this.product_price + this.revenue_cost_price + this.cost_price + (this._delivery_cost || 0);
        }

        get sale_invoice() {
            const contract_products_discount = this.contract_products.reduce((acc, cur) => {
                return acc + (cur._total_discount || 0);
            }, 0);
            const products_discount = this.products.reduce((acc, cur) => {
                return acc + (cur._total_discount || 0);
            }, 0);

            return contract_products_discount + products_discount;
        }

        get total_sale_invoice() {
            const service_discount = this.items.reduce((acc, cur) => {
                return acc + (cur._total_discount || 0);
            }, 0);

            const revenue_costs_discount = this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0);
            const costs_discount = this.costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0);
            return this.sale_invoice + service_discount + revenue_costs_discount + costs_discount + Number(this.delivery_cost_discount || 0);
        }

        // 28/02
        get service_item_discount() {
            return this.items.reduce((acc, cur) => {
                return acc + (cur._total_discount || 0);
            }, 0);
        }

        get products_extra() {
            return this.contract_products.reduce((acc, cur) => {
                    return acc + (cur.total_extra_cost || 0);
                }, 0)
                + this.products.reduce((acc, cur) => {
                    return acc + (cur.total_extra_cost || 0);
                }, 0)
        }

        get products_discount() {
            return this.contract_products.reduce((acc, cur) => {
                    return acc + (cur._total_discount || 0);
                }, 0)
                +
                this.products.reduce((acc, cur) => {
                    return acc + (cur._total_discount || 0);
                }, 0);
        }

        get products_after_discount() {
            return this.contract_products.reduce((acc, cur) => {
                    return acc + (cur.total_price || 0);
                }, 0)
                +
                this.products.reduce((acc, cur) => {
                    return acc + (cur.total_price || 0);
                }, 0);
        }

        get revenue_costs_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0);
        }

        get revenue_costs_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);
        }

        get revenue_costs_after_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
        }

        get costs_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);
        }

        get costs_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0);
        }

        get costs_after_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
        }

        get delivery_cost_after_discount() {
            return this.delivery_cost_after_extra - (this.delivery_cost_discount || 0);
        }

        get delivery_cost_after_extra() {
            return this._delivery_cost + (this._delivery_cost_extra || 0);
        }

        get delivery_cost_extra() {
            return this._delivery_cost_extra ? this._delivery_cost_extra.toLocaleString('en') : 0;
        }

        set delivery_cost_extra(value) {
            value = parseNumberString(value);
            this._delivery_cost_extra = value;
        }

        get delivery_cost() {
            return this._delivery_cost ? this._delivery_cost.toLocaleString('en') : 0;
        }

        set delivery_cost(value) {
            value = parseNumberString(value);
            this._delivery_cost = value;
        }

        // 28/02

        get total_extra_cost() {
            const service_extra_cost = this.items.reduce((acc, cur) => {
                return acc + (cur.total_extra_cost || 0);
            }, 0);
            const contract_products_extra_cost = this.contract_products.reduce((acc, cur) => {
                return acc + (cur.total_extra_cost || 0);
            }, 0);
            const revenue_costs_extra_cost = this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);
            const costs_extra_cost = this.costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);

            return service_extra_cost + contract_products_extra_cost + revenue_costs_extra_cost + costs_extra_cost + (this._delivery_cost_extra || 0);
        }

        get cost_for_commission() {
            const service_extra_cost = this.items.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
            const contract_products_extra_cost = this.contract_products.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
            const products_extra_cost = this.products.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
            const revenue_costs_extra_cost = this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
            return service_extra_cost + contract_products_extra_cost + products_extra_cost + revenue_costs_extra_cost;
        }

        get cost_after_commission() {
            return this.product_price + this.products_extra;
        }

        get cost_after_sale() {
            return this.total_price + this.total_extra_cost - (this.total_sale_invoice || 0);
        }

        get cost_before_vat() {
            return this.cost_after_sale;
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }

        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return roundNumber(this.cost_before_vat * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.cost_before_vat + this.vat_cost, 0);
        }

        get identity_card_date() {
            if (!this._identity_card_date) return '';
            return moment(this._identity_card_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set identity_card_date(value) {
            if (!value) return this._identity_card_date = null;
            this._identity_card_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        get created_time() {
            if (this.created_at) return moment(this.created_at, "YYYY-MM-DD HH:mm:ss").format("DD/MM/YYYY HH:mm");
            else return moment().format("DD/MM/YYYY HH:mm");
        }

        get submit_data() {
            return {
                code_input: this.code_input,
                approver_id: this.approver.id,
                customer_id: this.customer_id,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                account_number: this.account_number,
                account_name: this.account_name,
                customer_name: this.customer_name,
                customer_type: this.customer_type,
                customer_address: this.customer_address,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phone: this.customer_contact_phone,
                invoice_export_address: this.invoice_export_address,
                contact_address: this.contact_address,
                customer_deputy_id: this.customer_deputy_id,
                identity_card_number: this.identity_card_number,
                identity_card_date: this._identity_card_date,
                identity_card_place: this.identity_card_place,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                product_price: this.product_price,
                work_price: this.work_price,
                sum_cost: this.sum_cost,
                delivery_cost: (this._delivery_cost || 0),
                total_price: this.total_price,
                sale_invoice: this.sale_invoice || 0,
                total_sale_invoice: this.total_sale_invoice || 0,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this.vat_extra_cost_percent || 0,
                vat_extra_cost: this.vat_extra_cost || 0,
                commission_cost_percent: this.commission_cost_percent || 0,
                commission_cost: this.commission_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                quotation_ids: this.quotations.map(val => val.id),
                items: this.items.map(val => val.submit_data),
                products: this.products.map(val => val.submit_data),
                contract_products: this.contract_products.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                payments: this.payments.map(payment => payment.submit_data),
                approver_role_id: this.approver_role_id,
                company_account_id: this.company_account_id,
                contract_type: this.contract_type,
                template: this.template,
                note: this.note,
                is_order: this.is_order,
                delivery_cost_extra: this._delivery_cost_extra || 0,
                delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
                delivery_cost_discount: this.delivery_cost_discount || 0,
                department_main: this.department_main,
                departments_support: this.departments_support,
                guarantee: this.guarantee
            }
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new ContractPayment({percent: this.remain_percent}, this));
            } else {
                let temp = [];
                for (let i = 0; i < this.payments.length; i++) {
                    let payment = this.payments[i];
                    let remain = this.getRemainPercent(payment);
                    if (remain < payment._percent) {
                        if (remain > 0) {
                            payment.percent = remain;
                            temp.push(payment);
                        }
                        break;
                    } else temp.push(payment);
                }
                this._payments = temp;
            }
            this.payments = this.payments.map((val, index) => {
                return {...val, index: index + 1}
            }).filter(p => p._percent > 0)
        }

        getRemainPercent(current_payment) {
            let payed = 0;
            if (!this.payments) return 100;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._percent;
            }
            return 100 - payed;
        }

        getRemainPayment(current_payment) {
            let payed = 0;
            if (!this.payments) return this.payed_cost;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.payed_cost - payed;
        }

        setTemplate() {
            if (!this.contract_type) this.template = '';
            else {
                let template = this.template_map[this.contract_type];
                this.template = template;
            }
            if (this.scope) this.scope.$applyAsync();
        }

        addQuotation(quotation) {
            if (!this.quotations) this.quotations = [];
            let conflict = this.checkConflict(quotation);
            if (conflict.result) {
                swal({
                    title: "Không thể chọn báo giá này!",
                    text: "Nguyên nhân: " + conflict.reason,
                    type: "error",
                });
            } else {
                this.quotations = [...this.origin_quotations, quotation];
                this.contract_products = [...this.contract_products, ...quotation.quotation_products];
                toastr.success('Thêm thành công');

                if (this.quotations[0].vat_percent > 0) {
                    this._vat_extra_cost_percent = {{\App\Model\Common\Config::getConfig('vat_extra_cost') ?: 0}};
                }
            }
        }

        checkConflict(quotation) {
            let data = {
                result: false
            };
            if (quotation.status != 1) {
                data.result = true;
                data.reason = "Báo giá chưa được duyệt.";
                return data;
            }
            if (!this.quotations) this.quotations = [];
            for (let i = 0; i < this.quotations.length; i++) {
                if (this.quotations[i].id == quotation.id) {
                    data.result = true;
                    data.reason = "Báo giá đã tồn tại trong hợp đồng.";
                    return data;
                }
                if (this.quotations[i].customer_id != quotation.customer_id) {
                    data.result = true;
                    data.reason = "Không cùng khách hàng với các báo giá đã chọn.";
                    return data;
                }
                if (this.quotations[i].price_type != quotation.price_type) {
                    data.result = true;
                    data.reason = "Không cùng bảng giá với các báo giá đã chọn.";
                    return data;
                }
                if (this.quotations[i].vat_percent != quotation.vat_percent) {
                    data.result = true;
                    data.reason = "Có sự chênh lệch về thuế VAT.";
                    return data;
                }
            }
            return data;
        }

        removeQuotation(index) {
            if (!this.quotations || !this.quotations.length) return;
            if (this.quotations.length > 1) {
                this.origin_quotations.splice(index, 1);
                this.quotations = this.origin_quotations;
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn hủy tất cả báo giá, các thông tin đã nhập sẽ bị hủy!",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        self.origin_quotations.splice(index, 1);
                        self.quotations = self.origin_quotations;
                        self.reset();
                    }
                })
            }
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.items = [];
            this.quotations = [];
            this.payments = [new ContractPayment({percent: 100}, this)];
            this.approver = {};
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

        get input_extra_cost() {
            return this._input_extra_cost ? this._input_extra_cost.toLocaleString('en') : '';
        }

        set input_extra_cost(value) {
            this._input_extra_cost = parseNumberString(value);
        }

        allocationExtraCost() {
            if (this.extra_cost_type == "1") {
                let number = this.contract_products.reduce((acc, cur) => {
                    return acc + cur._qty
                }, 0);
                let each = this._input_extra_cost / number;
                this.contract_products.forEach((product) => {
                    product.total_extra = Math.round(product._qty * each / 100) * 100
                });
            } else {
                let each = this._input_extra_cost / this.contract_product_price;
                this.contract_products.forEach((product) => {
                    product.total_extra = Math.round(product.total_price * each / 100) * 100
                });
            }
        }
    }
</script>
