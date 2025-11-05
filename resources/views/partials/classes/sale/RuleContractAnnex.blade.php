@include('partials.classes.sale.RuleContractAnnexProduct')
<script>
    class RuleContractAnnex extends BaseClass {

        before(form) {
            this.provinces = @json(\App\Model\Common\Province::getForSelect());
            this.no_set = ['id', 'products', 'discount', 'total_extra_cost', 'vat_extra_cost', 'commission_cost',
                'total_cost', 'cost_after_sale', 'cost_after_commission', 'vat_cost', 'payed_cost', 'payments',
                'identity_card_date', 'cost_before_vat', 'quotations', 'sum_adjusted'
            ];
            this.no_set_quotation = [...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path',
                'identity_card_number', 'customer_id', 'customer_type', 'customer_name'];
            this.extra_cost_type = 1;
            this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getRuleContractTemplates())->get());
            this.payment_method_terms = @json(\App\Model\Common\PaymentMethodTerm::getForSelect());
            this.payment_methods = RULE_CONTRACT_PAYMENT_METHODS;
        }

        after(form) {
            this.products = form.products;
            this.code = form.code;
            this._contract_type = form.contract_type;
        }

        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get parent_contract() {
            return this._parent_contract;
        }

        set parent_contract(value) {
            if (this.customer_id && this.quotation && this.quotation.customer_id && this.customer_id != value.customer_id) {
                toastr.warning('Khách hàng báo giá và hợp đồng không trùng nhau!');
            } else {
                this._parent_contract = value;
                if (value) {
                    for (let key in value) {
                        if (!this.no_set.includes(key) && key != 'approver_role_id') this[key] = value[key];
                    }
                    this.code = value.code + "-PL";
                    if (!this.vat_extra_cost_percent) this.vat_extra_cost_percent = value.vat_extra_cost_percent;
                    if (!this.commission_cost_percent) this.commission_cost_percent = value.commission_cost_percent;
                }
            }
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new RuleContractAnnexProduct(val, this));
        }

        get quotation() {
            return this._quotation;
        }

        set quotation(quotation) {
            if (this.customer_id && this.parent_contract && this.parent_contract.customer_id && this.customer_id != quotation.customer_id) {
                toastr.warning('Khách hàng báo giá và hợp đồng không trùng nhau!');
            } else {
                this._quotation = quotation;
                if (quotation) {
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
                    this.products = quotation.products;
                }
            }
        }

        get contract_value_before_annex() {
            if (this.mode == 'show') return this._contract_value_before_annex;
            if (!this.parent_contract) return 0;
            return Number(this.parent_contract.final_value);
        }

        set contract_value_before_annex(value) {
            this._contract_value_before_annex = Number(value);
        }

        get sale_invoice() {
            return 0;
        }

        set sale_invoice(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._sale_invoice = value;
        }

        get credit_limit() {
            return this._credit_limit ? this._credit_limit.toLocaleString('en') : '';
        }

        set credit_limit(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._credit_limit = value;
        }

        get delivery_cost() {
            return this._delivery_cost || 0;
        }

        set delivery_cost(value) {
            this._delivery_cost = Number(value);
        }

        get discount() {
            return 0;
        }

        get total_extra_cost() {
            // return this.products.reduce((acc, cur) => {
            //     return acc + cur._extra_cost;
            // }, 0);
            return 0;
        }

        get vat_extra_cost_percent() {
            // return this._vat_extra_cost_percent ? this._vat_extra_cost_percent.toLocaleString('en') : 0;
            return 0;
        }

        set vat_extra_cost_percent(value) {
            this._vat_extra_cost_percent = parseNumberString(value);
            if (this._vat_extra_cost_percent > 99) this._vat_extra_cost_percent = 99;
        }

        get vat_extra_cost() {
            return roundNumber((this._vat_extra_cost_percent || 0) * this.total_extra_cost / 100, 0);
        }

        get commission_cost_percent() {
            return 0;
        }

        set commission_cost_percent(value) {
            this._commission_cost_percent = parseNumberString(value);
            if (this._commission_cost_percent > 99) this._commission_cost_percent = 99;
        }

        get commission_cost() {
            return roundNumber((this._commission_cost_percent || 0) * this.cost_after_commission / 100, 0);
        }

        get total_cost() {
            return [...this.products].reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get total_quotation_cost() {
            return [...this.products].reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get cost_after_sale() {
            return this.total_cost - (this._sale_invoice || 0) - this.discount;
        }

        get cost_after_commission() {
            return this.cost_after_sale + this.total_extra_cost;
        }

        get cost_before_vat() {
            return this.cost_after_commission + this.delivery_cost;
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

        get created_time() {
            if (this.created_at) return moment(this.created_at, "YYYY-MM-DD HH:mm:ss").format("DD/MM/YYYY HH:mm");
            else return moment().format("DD/MM/YYYY HH:mm");
        }

        get payment_method_term() {
            return this._payment_method_term;
        }

        set payment_method_term(value) {
            if (value == this._payment_method_term) return this._payment_method_term = value;
            let tmp = this._payment_method_term;
            this._payment_method_term = value;
            if (!value) return;
            if (!this.payment_method_content) {
                this.setPaymentMethodContent();
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn thay đổi mẫu điều khoản, thông tin điều khoản thanh toán sẽ bị thay đổi!",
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
                        self.setPaymentMethodContent();
                    } else {
                        self._payment_method_term = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                        }
                    }
                })
            }
        }

        setPaymentMethodContent() {
            this.payment_method_content = (this.payment_method_terms.find(val => val.id == this.payment_method_term) || {}).content;
            if (this.scope) this.scope.$applyAsync();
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
                        self.triggerChange();
                    }
                })
            }
        }

        setTemplate() {
            if (!this.contract_type) this.template = '';
            else this.template = this.templates.find(val => val.id == this.contract_type).template;
            if (this.scope) this.scope.$applyAsync();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

        get total_products_additional_count() {
            if (this.mode == 'show') {
                return this._total_products_additional_count;
            }
            let count = 0,
                total_products_additional_amount = 0,
                total_products_adjust_increase_count = 0,
                total_products_adjust_increase_amount = 0,
                total_products_adjust_reduce_count = 0,
                total_products_adjust_reduce_amount = 0;
            this.products.forEach(p => {
                let product = this.parent_contract?.final_products.find(fp => fp.product_id == p.product_id)
                if (!product) {
                    count++;
                    total_products_additional_amount += p._adjusted_price
                } else {
                    let adjusted_price = parseFloat(product.adjusted_price)
                    if (adjusted_price < p._adjusted_price) {
                        total_products_adjust_increase_count++;
                        total_products_adjust_increase_amount += (p._adjusted_price - adjusted_price)
                    } else if (adjusted_price > p._adjusted_price) {
                        total_products_adjust_reduce_count++;
                        total_products_adjust_reduce_amount += (p._adjusted_price - adjusted_price)
                    }
                }
            })

            this.total_products_additional_amount = total_products_additional_amount;
            this.total_products_adjust_increase_count = total_products_adjust_increase_count;
            this.total_products_adjust_increase_amount = total_products_adjust_increase_amount;
            this.total_products_adjust_reduce_count = total_products_adjust_reduce_count;
            this.total_products_adjust_reduce_amount = total_products_adjust_reduce_amount;
            return count;
        }

        set total_products_additional_count(value) {
            this._total_products_additional_count = Number(value);
        }

        get sum_adjusted() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.sum_adjusted;
            }, 0);
        }

        chooseApprover(approver) {
            this.approver = approver;
            this.approver_role_id = approver.roles[0].id;
            if (this.scope) this.scope.$applyAsync();
        }

        get submit_data() {
            return {
                code: this.code,
                quotation_id: this.quotation ? this.quotation.id : null,
                parent_contract_id: (this.parent_contract || {}).id,
                approver_id: (this.approver || {}).id,
                approver_role_id: this.approver_role_id,
                contract_type: this.contract_type,
                template: this.template,
                credit_limit: this._credit_limit,
                payment_method: this.payment_method,
                payment_method_content: this.payment_method_content,
                payment_slow_limit: this.payment_slow_limit,
                note: this.note,
                products: this.products.map(product => product.submit_data),
                total_products_additional_count: this.total_products_additional_count,
                total_products_additional_amount: this.total_products_additional_amount,
                total_products_adjust_increase_count: this.total_products_adjust_increase_count,
                total_products_adjust_increase_amount: this.total_products_adjust_increase_amount,
                total_products_adjust_reduce_count: this.total_products_adjust_reduce_count,
                total_products_adjust_reduce_amount: this.total_products_adjust_reduce_amount,
            }
        }
    }
</script>
