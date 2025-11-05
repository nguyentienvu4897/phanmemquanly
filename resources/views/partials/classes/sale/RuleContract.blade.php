@include('partials.classes.sale.RuleContractProduct')
@include('partials.classes.sale.Customer')
<script>
    class RuleContract {
        constructor(object, mode = "edit", scope = null) {
			this.no_set = ['products', 'discount', 'total_extra_cost', 'vat_extra_cost', 'commission_cost', 'total_cost', 'cost_after_sale', 'cost_after_commission', 'vat_cost', 'payed_cost', 'payments', 'identity_card_date', 'cost_before_vat', 'quotations', 'sum_adjusted'];
			this.no_set_quotation = [...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path', 'identity_card_number', 'customer_id', 'customer_type', 'customer_name'];
			this.no_clear = ['no_set', 'no_set_quotation', 'no_clear', 'scope', 'mode', 'code', 'code_input'];
			this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getRuleContractTemplates())->get());
            this.payment_method_terms = @json(\App\Model\Common\PaymentMethodTerm::getForSelect());
			this.payment_methods = RULE_CONTRACT_PAYMENT_METHODS;
            this.scope = scope;
            this.mode = mode;
            this.quotation = object.quotation || {};
            if (object.quotations) this.quotations = object.quotations;
            if (object.products) this.products = object.products;
            this._identity_card_date = object.identity_card_date;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.approver = object.approver || {};
            if (!this.template)
                this.setTemplate();
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new RuleContractProduct(val, this));
        }

        set quotations(value) {
            if (value) this.quotation = value[0];
        }

        get quotation() {
            return this._quotation;
        }

        set quotation(quotation) {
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
            return 0;
        }

        get vat_extra_cost_percent() {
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

        get sum_adjusted() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.sum_adjusted;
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
            return this.total_cost;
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
                customer_deputy_id : this.customer_deputy_id,
                identity_card_number: this.identity_card_number,
                identity_card_date: this._identity_card_date,
                identity_card_place: this.identity_card_place,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                sum_adjusted: this.sum_adjusted,
                sale_invoice: this._sale_invoice,
                discount: this.discount,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this._vat_extra_cost_percent,
                vat_extra_cost: this.vat_extra_cost,
                commission_cost_percent: this._commission_cost_percent,
                commission_cost: this.commission_cost,
                total_cost: this.total_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                quotation_id: this.quotation ? this.quotation.id : null,
                products: this.products.map(product => product.submit_data),
                delivery_cost: this.delivery_cost,
                approver_role_id: this.approver_role_id,
                company_account_id: this.company_account_id,
                note: this.note,
                template: this.template,
                contract_type: this.contract_type,
                credit_limit: this._credit_limit,
                payment_method: this.payment_method,
                payment_method_content: this.payment_method_content,
                payment_slow_limit: this.payment_slow_limit,
                duration_payment_day: this.duration_payment_day
            }
        }

        get pay_next_time() {
            return this.payment_method == 2;
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }
    }
</script>
