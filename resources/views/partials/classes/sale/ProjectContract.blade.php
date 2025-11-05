@include('partials.classes.sale.ProjectContractPayment')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.ProjectContractCost')
@include('partials.classes.sale.ProjectContractGroup')
@include('partials.classes.sale.ProjectContractTab')
@include('partials.classes.sale.SupportAccounting')
@include('partials.classes.sale.ProjectAccounting2')
<script>

    class ProjectContract extends BaseClassWithFile {
        before(form) {
            this.no_set = [
                'total_other_cost',
                'total_other_cost_value_extra',
                'total_other_cost_value_discount',
                'total_other_cost_after_discount',
                'total_other_cost_before_vat',
                'total_other_cost_vat',
                'total_other_cost_after_vat'
            ];

            this.number = [
                // hàng hóa
                'total_cost',
                'total_extra_cost',
                'sale_invoice',
                'cost_after_sale',
                'cost_before_vat',
                'vat_cost',
                'cost_after_vat',
                // vận chuyển
                'delivery_cost',
                'delivery_cost_extra',
                'delivery_cost_discount_percent',
                'delivery_cost_discount',
                'delivery_cost_after_discount',
                'delivery_vat_percent',
                'delivery_vat_cost',
                'delivery_cost_after_vat',
                // tổng hợp
                'total_cost_all',
                'total_extra_price',
                'total_discount_price',
                'total_cost_all_after_discount',
                'vat_extra_cost_percent',
                'vat_extra_cost',
                'commission_cost_percent',
                'commission_cost',
                'total_before_vat',
                'payed_cost'
            ];
            this.no_set_quotation = [
                ...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path', 'revenue_costs',
                'identity_card_number', 'customer_id', 'customer_type', 'customer_name', 'costs', 'sum_cost'
            ];
            this.no_clear = ['no_set', 'no_set_quotation', 'no_clear', 'scope', 'mode', 'code', 'code_input'];
            this.active_tab = 0;
            this.active_product = 0;
            this.active_group = 0;
        }

        after(form) {
            this.payments = form.payments || [new ProjectContractPayment({percent: 100}, this)];
            this.costs = form.costs;
            this.revenue_costs = form.revenue_costs;
            this.approver = form.approver || {};
            this.tabs = form.tabs;
            this.groups = form.groups;
            this.customer = form.customer || {};
        }

        get accounting() {
            return this._accounting || {};
        }

        set accounting(value) {
            if (this.contract_type == 1) {
                this._accounting = new ProjectAccounting2(value || {}, this);
            } else {
                this._accounting = new SupportAccounting(value || {}, this);
            }
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ProjectContractCost(val, this));
        }

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ProjectContractCost(val, this));
        }

        get payments() {
            return this._payments;
        }

        set payments(value) {
            if (value) this._payments = value.map(val => new ProjectContractPayment(val, this));
            else this._payments = [];
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProjectContractTab(val, this))
        }

        get groups() {
            return this._groups || [];
        }

        set groups(value) {
            this._groups = (value || []).map(val => new ProjectContractGroup(val, this));
        }

        get customer_type() {
            return this._customer_type;
        }

        set customer_type(value) {
            this._customer_type = value;
        }

        get customer_deputy_id() {
            return this._customer_deputy_id;
        }

        set customer_deputy_id(value) {
            this._customer_deputy_id = value;
            if (!this.customer || !this.customer.deputies || !this.customer.deputies.length) return;
            let deputy = this.customer.deputies.find(val => val.id == this.customer_deputy_id);
            if (deputy) {
                this.deputy_name = deputy.name;
                this.deputy_role = deputy.role;
            } else {
                this.deputy_name = '';
                this.deputy_role = '';
            }
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        get payed() {
            if (!this.payments) return 0;
            return this.payments.reduce((acc, cur) => {
                return acc + cur.payed;
            }, 0);
        }

        get payed_percent() {
            return Math.round(this.payed / this.payed_cost * 100);
        }

        get remain() {
            return this.payed_cost - this.payed;
        }

        get pay_remain_percent() {
            return Math.round(this.remain / this.payed_cost * 100);
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new ProjectContractPayment({percent: this.remain_percent}, this));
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
            this.payments = this.payments.map((val,index) => {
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
            if (!this._payments) return this._payed_cost;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this._payed_cost - payed;
        }

        selectQuotation(quotation) {
            for (let key in quotation) {
                if (!this.no_set_quotation.includes(key)) this[key] = quotation[key];
            }
            this.project_quotation = quotation;
            this.project_quotation_id = quotation.id;
            this.project_quotation_code = quotation.code;
            this.customer_id = quotation.customer_id;
            this.customer_name = quotation.customer_name
            this.customer_address = quotation.customer_address
            this.customer_type = quotation.customer_type;
            this.customer_mobile = quotation.customer_mobile;
            this.customer_fax = quotation.customer_fax;
            this.contact_address = quotation.customer_address;
            this.costs = quotation.costs;
            this.revenue_costs = quotation.revenue_costs;
            this.tabs = quotation.tabs;
            this.groups = quotation.groups;

            if (quotation.customer) {
                const customer = quotation.customer;
                this.customer = customer
                this.account_number = customer.account_number;
                this.account_name = customer.account_name;
                this.bank_name = customer.bank_name;
                this.bank_province_id = customer.bank_province_id;
                this.bank_branch = customer.bank_branch;

                this.invoice_export_address = customer.invoice_export_address;
                if (quotation.customer_type == 2) {
                    this.identity_card_number = customer.tax_code;
                } else {
                    this.identity_card_number = customer.identity_card_number;
                }
                if (!this.customer_deputy_id) {
                    if (this.customer && this.customer.deputies.length) this.customer_deputy_id = this.customer.deputies[0].id;
                    else this.customer_deputy_id = null;
                }
            }

            this.active_tab = 0;
            this.active_product = 0;
            this.active_group = 0;
            this.active_product_export = 0;
            toastr.success('Thêm thành công');
        }

        removeQuotation() {
            let self = this;
            swal({
                title: "Nếu bạn hủy báo giá này, các thông tin đã nhập sẽ bị hủy!",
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
                    self.reset();
                }
            })
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.payments = [new ProjectContractPayment({percent: 100}, this)];
            this.approver = {};
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

        get product_discount_percent()
        {
            if (this.project_quotation)
                return Number(this.project_quotation.sale_invoice) / (Number(this.project_quotation.total_cost) + Number(this.project_quotation.total_extra_cost)) * 100;
            return 0
        }

        /**
         * Dịch vụ đi kèm
         */
        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + parseFloat(cur.price);
            }, 0)
        }

        get total_revenue_cost_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.value_extra || 0);
            }, 0)
        }

        get total_revenue_cost_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.value_discount);
            }, 0)
        }

        get total_revenue_cost_after_discount() {
            return this.total_revenue_cost + this.total_revenue_cost_extra - this.total_revenue_cost_discount
        }

        get total_revenue_cost_vat() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_revenue_cost_after_vat() {
            return this.total_revenue_cost_after_discount + this.total_revenue_cost_vat
        }

        /**
         * Chi phí
         */
        get total_other_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + parseFloat(cur.price);
            }, 0)
        }

        get total_other_cost_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.value_extra || 0);
            }, 0)
        }

        get total_other_cost_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.value_discount);
            }, 0)
        }

        get total_other_cost_after_discount() {
            return this.total_other_cost + this.total_other_cost_extra - this.total_other_cost_discount
        }

        get total_other_cost_vat() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_other_cost_after_vat() {
            return this.total_other_cost_after_discount + this.total_other_cost_vat
        }

        // get total_vat_cost() {
        //     console.log(this.project_quotation?.delivery_vat_cost)
        //     return Number(this.project_quotation?.vat_cost) + this.total_revenue_cost_vat + this.total_other_cost_vat + Number(this.project_quotation?.delivery_vat_cost);
        // }
        //
        get amount_after_vat() {
            return Number(this.project_quotation?.total_cost_all_after_discount) + Number(this.total_vat_cost);
        }

        get submit_data() {
            let accounting_data = this.accounting.sumbit_data;
            let data = {
                project_quotation_id: this.project_quotation_id,
                code_input: this.code_input,
                note: this.note,

                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_type: this.customer_type,
                customer_address: this.customer_address,
                customer_contact_name: this.customer_contact_name,
                contact_address: this.contact_address,
                customer_contact_phone: this.customer_contact_phone,
                invoice_export_address: this.invoice_export_address,

                customer_deputy_id: this.customer_deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,

                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_branch: this.bank_branch,
                bank_province_id: this.bank_province_id,

                identity_card_number: this.identity_card_number,
                identity_card_date: this._identity_card_date,
                identity_card_place: this.identity_card_place,

                company_account_id: this.company_account_id,
                approver_id: this.approver.id,
                approver_role_id: this.approver_role_id,

                contract_type: this.contract_type,
                contract_process_payments: this.payments.map(payment => payment.submit_data),
                template: this.template,
                template_print_product: this.template_print_product,
                template_print_other: this.template_print_other,
                price_type: this.price_type,
                ...accounting_data,
            }
            data = jsonToFormData(data);
            if (this.addition_attachments) {
                this.addition_attachments.forEach((a, ia) => {
                    if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                })
            }
            return data;
        }
    }
</script>
