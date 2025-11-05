@include('partials.classes.sale.ContractPromotion')
@include('partials.classes.sale.ContractComboGroupOptionProduct')
@include('partials.classes.sale.ContractComboGroupOption')
@include('partials.classes.sale.ContractComboGroup')
@include('partials.classes.sale.ContractComboProduct')
@include('partials.classes.sale.ContractCombo')
@include('partials.classes.sale.ContractProduct')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.ContractCost')
<script>
    class SaleOrder {
        constructor(object, mode = "edit", scope = null) {
            this.no_set = ['products', 'discount', 'total_extra_cost', 'vat_extra_cost', 'total_cost',
                'cost_after_sale', 'cost_after_commission', 'payed_cost', 'payments', 'identity_card_date',
                'cost_before_vat', 'quotations', 'sum_cost', 'sum_cost_before_discount', 'sum_cost_after_discount',
                'sum_revenue_cost_before_discount', 'sum_revenue_cost_after_discount', 'vat_cost'
            ];
            this.no_set_quotation = [...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path',
                'identity_card_number', 'customer_id', 'customer_type', 'customer_name', 'costs'];
            this.no_clear = ['no_set', 'no_set_quotation', 'no_clear', 'scope', 'mode', 'code', 'code_input'];
            this.scope = scope;
            this.mode = mode;
            this.promotions = [];
            this.contract_templates = @json($templates);
            this.contract_template_id = '';
            this.quotation = object.quotation || {};
            if (object.quotations) this.quotations = object.quotations;
            if (object.products) this.products = object.products;
            this._identity_card_date = object.identity_card_date;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.costs = object.costs?.filter(c => !c.cost?.revenue_calculation);
                this.revenue_costs = object.costs?.filter(c => c.cost?.revenue_calculation);
            }
            this.approver = object.approver || {};
            this.calculateCombo();
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ContractProduct(val, this));
        }

        get quotations() {
            return this._quotations || [];
        }

        set quotations(value) {
            this._quotations = value;
            if (value) this.quotation = value[0];
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ContractCost(val, this));
        }

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ContractCost(val, this));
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
                const all_costs = quotation.costs || [];
                this.costs = all_costs.filter(c => !c.cost.revenue_calculation).map(c => { return {...c, price: c.value}});
                this.revenue_costs = all_costs.filter(c => c.cost.revenue_calculation).map(c => { return {...c, price: c.value}});

                this.quotation_costs = all_costs.filter(c => !c.cost.revenue_calculation).map(val => ({parent: quotation, ...val}));
                this.quotation_revenue_costs = all_costs.filter(c => c.cost.revenue_calculation).map(val => ({parent: quotation, ...val}));
            }
        }

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new ContractPromotion(val, this));
        }

        get payments() {
            return this._payments;
        }

        set payments(value) {
            this._payments = (value || []).map(val => new ContractPayment(val, this));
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

        get delivery_cost() {
            return this._delivery_cost || 0;
        }

        set delivery_cost(value) {
            this._delivery_cost = Number(value);
        }

        get discount() {
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.sale_amount;
            }, 0);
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

        get total_cost() {
            return [...this.products, ...this.promotions].reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get total_quotation_cost() {
            return [...this.products].reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get cost_after_sale() {
            return this.total_cost - (this.sale_invoice || 0) - this.discount;
        }

        // Thành tiền hàng hóa sau gửi
        get cost_after_commission() {
            return this.total_cost;
        }

        get cost_for_commission() {
            return this.cost_after_sale + this.sum_revenue_cost_after_discount;
        }

        get cost_before_vat() {
            return this.cost_after_sale + this.delivery_cost_after_discount + this.sum_cost + this.sum_revenue_cost_after_discount;
        }

        get vat_cost() {
            return this.cost_before_vat * this.vat_percent / 100;
        }

        get payed_cost() {
            return this.cost_before_vat + Number(this.vat_cost);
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

        get sum_cost_after_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
        }

        get sum_cost_before_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

        get all_combos() {
            return this._all_combos || [];
        }

        set all_combos(value) {
            this._all_combos = (value || []);
        }

        calculateCombo() {
            if (!this.combo_campaigns) return;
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
            this._combo_campaigns = (value || []).map(val => new ContractCombo(val, this));
            this.calculateCombo();
        }

        addComboCampaign(campaign) {
            if (!this._combo_campaigns) this._combo_campaigns = [];
            this._combo_campaigns.push(new ContractCombo(campaign, this));
            this.calculateCombo();
        }

        removeComboCampaign(index) {
            this._combo_campaigns.splice(index, 1);
            this.calculateCombo();
        }

        checkInCombo(product) {
            for (let i = 0; i < this.combo_campaigns.length; i++) {
                if (this.combo_campaigns[i].products.find(val => val.product_id == product.product_id)) return true;
            }
            return false;
        }

        get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
        }

        get sum_revenue_cost_after_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
        }

        get sum_revenue_cost_before_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
        }

        get contract_template_id() {
            return this._contract_template_id;
        }

        set contract_template_id(value) {
            if (value == this._contract_template_id) return this._contract_template_id = value;
            let tmp = this._contract_template_id;
            this._contract_template_id = value;
            if (!value) return;
            if (!this.template) {
                this.setTemplate();
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn thay đổi mẫu in, thông tin mẫu in sẽ bị thay đổi!",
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
                        self._contract_template_id = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                        }
                    }
                })
            }
        }

        setTemplate() {
            this.template = (this.contract_templates.find(val => val.id == this._contract_template_id) || {}).template;
            if (this.scope) this.scope.$applyAsync();
        }

        get total_amount() {
            return this.total_cost - this.discount + this.sum_revenue_cost_before_discount + this.sum_cost_before_discount + this.delivery_cost
        }

        get total_discount_amount() {
            return Number(this.sale_invoice) + (this.sum_revenue_cost_before_discount - this.sum_revenue_cost_after_discount)
                + (this.sum_cost_before_discount - this.sum_cost) + Number(this.delivery_cost_discount)
        }

        get delivery_cost_after_discount() {
            return this.delivery_cost - (this.delivery_cost_discount || 0);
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
                sale_invoice: this.sale_invoice || 0,
                sale_invoice_percent: this.sale_invoice_percent,
                discount: this.discount,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this._vat_extra_cost_percent,
                vat_extra_cost: this.vat_extra_cost,
                commission_cost_percent: this.commission_cost_percent || 0,
                commission_cost: this.commission_cost || 0,
                total_cost: this.total_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                quotation_id: this.quotation ? this.quotation.id : null,
                products: this.products.map(product => product.submit_data),
                delivery_cost: this.delivery_cost,
                delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
                delivery_cost_discount: this.delivery_cost_discount || 0,
                // promotions: this.promotions.map(product => product.submit_data),
                approver_role_id: this.approver_role_id,
                company_account_id: this.company_account_id,
                note: this.note,
                combo_campaigns: this.combo_campaigns.map(val => val.submit_data),
                promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                })),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                sum_cost: this.sum_cost,
                template: this.template,
                sum_cost_after_discount: this.sum_cost_after_discount,
                sum_cost_before_discount: this.sum_cost_before_discount,
                guarantee: this.guarantee,
            }
        }
    }
</script>
