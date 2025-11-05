@include('partials.classes.sale.firm.contract.FirmContractPayment')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.firm.contract.FirmContractCost')
@include('partials.classes.sale.firm.contract.FirmContractGroup')
@include('partials.classes.sale.firm.contract.FirmContractTab')
@include('partials.classes.sale.firm.contract.FirmSupportAccounting')

@include('partials.classes.sale.firm.contract.FirmContractComboGroupOptionProduct')
@include('partials.classes.sale.firm.contract.FirmContractComboGroupOption')
@include('partials.classes.sale.firm.contract.FirmContractComboGroup')
@include('partials.classes.sale.firm.contract.FirmContractComboProduct')
@include('partials.classes.sale.firm.contract.FirmContractCategory')
@include('partials.classes.sale.firm.contract.FirmContractCombo')
<script>
    let contract_templates = @json($templates);
    class MarketCost extends BaseChildClass {
        before(form) {
            this.no_set = ['combo_campaigns', 'gifts', 'vehicle_manufact_ids'];
            this.number = ['amount'];
        }

        get submit_data() {
            return {
                amount: this._amount || 0
            }
        }
    }

    class FirmContract extends BaseClassWithFile {
        before(form) {
            this.no_set = [
                'products',
                // hàng hóa
                'total_product_extra',
                'total_product_before_vat',
                'total_product_vat',
                'total_product_after_vat',
                // Dịch vụ đi kèm
                'total_revenue_extra',
                'total_revenue_discount_percent',
                'total_revenue_discount',
                'total_revenue_before_vat',
                'total_revenue_vat',
                'total_revenue_after_vat',
                // Chi phí khác
                'total_other_extra',
                'total_other_discount_percent',
                'total_other_discount',
                'total_other_before_vat',
                'total_other_vat',
                'total_other_after_vat',
                // Vận chuyển
                'delivery_before_vat',
                'delivery_after_vat',
                // tổng hợp
                'total_extra',
                'total_discount',
                'total_before_vat',
                'total_vat',
                'total_after_vat',
                'total_after_adjustment',
                // thuế điều chỉnh giá
                // Thưởng NVKD
                'market_cost_percent', 'market_cost', 'total_market_costs_percent', 'total_market_costs',
                'template', 'combo_campaigns', 'gifts'
            ];

            this.number = [
                'input_extra_value', 'input_extra_value_revenue', 'total_product_cost', 'total_revenue_cost',
                'total_other_cost', 'delivery_cost', 'delivery_extra', 'total_cost', 'credit_limit'
            ];
            this.decimal = ['delivery_vat_percent'];
            this.no_set_quotation = [
                ...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path', 'revenue_costs',
                'identity_card_number', 'customer_id', 'customer_type', 'customer_name', 'costs', 'sum_cost'
            ];
            this.no_clear = [
                'no_set', 'no_set_quotation', 'no_clear', 'scope', 'mode', 'code', 'code_input',
                'department_main', 'departments_support', 'template_map', 'type'
            ];
            this.active_tab = 0;
            this.active_product = 0;
            this.active_group = 0;
            this.extra_value_type = 1;
            this.extra_value_type_revenue = 1;

            // this.template_map = {
            //     1: {
            //         1: 4,
            //         2: 3
            //     },
            //     2: {
            //         1: 7,
            //         2: 6
            //     },
            //     3: {
            //         1: 8,
            //         2: 8
            //     },
            //     4: {
            //         1: 6,
            //         2: 6
            //     },
            //     5: {
            //         1: 38,
            //         2: 38
            //     },
            //     6: {
            //         1: 118,
            //         2: 118
            //     },
            //     7: {
            //         1: 119,
            //         2: 119
            //     },
            //     8: {
            //         1: 239,
            //         2: 239
            //     },
            //     97: {
            //         1: 97,
            //         2: 97
            //     },
            //     32: {
            //         1: 97,
            //         2: 97
            //     },
            //     34: {
            //         1: 97,
            //         2: 97
            //     },
            //     86: {
            //         1: 97,
            //         2: 97
            //     },
            //     33: {
            //         1: 97,
            //         2: 97
            //     },
            //     192: {
            //         1: 97,
            //         2: 97
            //     },
            //     193: {
            //         1: 97,
            //         2: 97
            //     },
            //     234: {
            //         1: 97,
            //         2: 97
            //     },
            //     248: {
            //         1: 248,
            //         2: 248
            //     },
            //     120: {
            //         1: 120,
            //         2: 120
            //     },
            //     121: {
            //         1: 121,
            //         2: 121
            //     },
            //     122: {
            //         1: 122,
            //         2: 122
            //     },
            //     455: {
            //         1: 455,
            //         2: 455
            //     },
            // }
            this.payment_method_terms = @json(\App\Model\Common\PaymentMethodTerm::getForSelect());
            this.payment_methods = RULE_CONTRACT_PAYMENT_METHODS;
            this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getRuleContractTemplates())->get());

        }

        after(form) {
            this.payments = form.payments || [new FirmContractPayment({percent: 100}, this)];
            this.costs = form.costs;
            this.revenue_costs = form.revenue_costs;
            this.signer = form.signer || {};
            this.tabs = form.tabs;
            this.template = form.template;
            this.groups = form.groups;
            this.customer = form.customer || {};
            if(this.market_costs.length === 0) {
                if (this.commission_cost) {
                    this.market_costs = [{amount: this.commission_cost}, {amount: 0}]
                } else {
                    this.market_costs = [{amount: 0}, {amount: 0}]
                }
            }

            this.contract_type_print = form.contract_type_print;
            this.vat_extra_cost_percent_config = {{\App\Model\Common\Config::getConfig('vat_extra_cost') ?: 0}};
            if (this.customer_id) {
                this.getCustomerAccounts();
            }
        }

        get isPrincipleContract()
        {
            return this.type == 7 || this.type == 9;
        }



        get payments() {
            return this._payments;
        }

        set payments(value) {
            if (value) this._payments = value.map(val => new FirmContractPayment(val, this));
            else this._payments = [];
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new FirmContractTab(val, this))
        }

        get groups() {
            return this._groups || [];
        }

        set groups(value) {
            this._groups = (value || []).map(val => new FirmContractGroup(val, this));
        }

        get customer_type() {
            return this._customer_type;
        }

        set customer_type(value) {
            this._customer_type = value;
            this.getContractTypes();
        }

        get contract_type_print() {
            return this._contract_type_print;
        }

        set contract_type_print(value) {
            if (value == this._contract_type_print) return this._contract_type_print = value;
            let tmp = this._contract_type_print;
            this._contract_type_print = value;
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
                        self._contract_type_print = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                            $('.select2').trigger('change');
                        }
                    }
                })
            }
        }

        getContractTypes() {
            this.contract_types = contract_templates.map(function (val) {
                return {
                    id: val.id,
                    name: val.name
                }
            })


            // this.contract_types = [
            //     {id: 120, name: (contract_templates.find(val => val.id == 120) || {}).name},
            //     {id: 121, name: (contract_templates.find(val => val.id == 121) || {}).name},

            //     {id: 5, name: (contract_templates.find(val => val.id == 38) || {}).name},
            //     {id: 6, name: (contract_templates.find(val => val.id == 118) || {}).name},
            //     {id: 7, name: (contract_templates.find(val => val.id == 119) || {}).name},
            //     {id: 248, name: (contract_templates.find(val => val.id == 248) || {}).name},
            //     {id: 3, name: (contract_templates.find(val => val.id == 8) || {}).name},
            //     {id: 455, name: (contract_templates.find(val => val.id == 455) || {}).name},
            // ];
        }

        setTemplate() {
            if (this.isPrincipleContract) {
                if (!this.contract_type_print) this.template = '';
                else this.template = this.templates.find(val => val.id == this.contract_type_print).template;
            } else {
                if (!this.contract_type_print) this.template = '';
                else {
                    // let template_id = this.template_map[this.contract_type_print][this.customer_type];
                    let template_id = this.contract_type_print;
                    let template = (contract_templates.find(val => val.id == template_id) || {}).template;
                    this.template = template;
                }
            }
            if (this.scope) this.scope.$applyAsync();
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

        onSelectedHasInvoice() {
            this.vat_extra_cost_percent = this.has_invoice ? this.vat_extra_cost_percent_config : 0;
        }

        get has_vat() {
            return this.tabs.some(t => t.vat_percent) && parseInt(this.has_invoice) === 1
        }

        /**
         * Điều khoản thanh toán
         */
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
            return Math.round(this.payed / this.total_after_vat * 100);
        }

        get remain() {
            return this.total_after_vat - this.payed;
        }

        get pay_remain_percent() {
            return Math.round(this.remain / this.total_after_vat * 100);
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new FirmContractPayment({percent: this.remain_percent}, this));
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
            if (!this._payments) return this.total_after_vat;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.total_after_vat - payed;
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

        /**
         * Chọn báo giá
         */
        selectQuotation(quotation) {
            for (let key in quotation) {
                if (!this.no_set_quotation.includes(key)) this[key] = quotation[key];
            }
            this.firm_quotation = quotation;
            this.firm_quotation_id = quotation.id;
            this.firm_quotation_code = quotation.code;
            this.customer_id = quotation.customer_id;
            this.customer_name = quotation.customer_name
            this.customer_address = quotation.customer_address
            this.customer_type = quotation.customer_type;
            this.customer_mobile = quotation.customer_mobile;
            this.customer_fax = quotation.customer_fax;
            this.contact_address = quotation.customer_address;
            this.costs = quotation.costs;
            this.revenue_costs = quotation.revenue_costs;
            this.customer_contact_name = (quotation.customer.customer_type == 1) ?  quotation.customer_name : quotation.customer_contact_name;
            this.customer_contact_phone = (quotation.customer.customer_type == 1) ?  quotation.customer_mobile : quotation.customer_contact_phone;
            this.tabs = quotation.tabs;
            this.groups = quotation.groups;

            if(this.tabs.some(t => t.vat_percent)) {
                this.vat_extra_cost_percent = {{\App\Model\Common\Config::getConfig('vat_extra_cost') ?: 0}};
            }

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
                    this.identity_card_date = customer.grant_date;
                    this.identity_card_place = customer.grant_location;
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
            this.getCustomerAccounts();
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
            this.payments = [new FirmContractPayment({percent: 100, parent_contract: {}}, this)];
            this.signer = {};
            this.triggerChange();
        }

        /**
         * Xóa hợp đồng nguyên tắc
         */
        removeFirmContract() {
            let self = this;
            swal({
                title: "Nếu bạn hủy HĐNT này, các thông tin đã nhập sẽ bị hủy!",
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

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

        /**
         * Khuyến mại
         */
        get all_combos() {
            return this._all_combos || [];
        }

        set all_combos(value) {
            this._all_combos = (value || []);
        }

        calculateCombo() {
            if (!this.combo_campaigns) return;
            let all = this.combo_campaigns.reduce((acc, cur) => {
                return [...acc, ...cur.calculated_combo.map(val => val.list_products)];
            }, []).filter(val => val).flat();
            let result = [];
            all.forEach(val => {
                let exist = result.find(el => el.product_id == val.product_id && el.unit_id == val.unit_id);
                if (exist) exist.qty += Number(val.take_qty);
                else result.push({...val, qty: Number(val.take_qty)})
            })
            this.all_combos = result;
        }

        get combo_campaigns() {
            let result = [];
            for(let i = 0; i < this.combo_categories.length; i++) {
                result = result.concat(this.combo_categories[i].combo_campaigns)
            }
            return result;
        }

        get gifts() {
            let result = [];
            for(let i = 0; i < this.combo_categories.length; i++) {
                result = result.concat(this.combo_categories[i].gifts)
            }
            return result;
        }

        addTabCombo(combo, products, parent) {
            let exist = false;
            for(let i = 0; i < this._tabs.length; i++) {
                if(this._tabs[i].combo_campaign_id == combo.id) {
                    exist = true;
                    if(!this._tabs[i].tab_combo_product) {
                        this._tabs[i].products = products
                    }
                }
            }
            if(!exist) {
                let vat_percent = null;
                if (this.isPrincipleOrder) { // nếu là đơn hàng nguyên tắc thì lấy vat theo nhóm hàng
                    vat_percent = this.tabs[0].vat_percent
                }
                const tab1 = new FirmContractTab({combo_campaign_id: combo.id, name: `Hàng mua theo ${combo.code}`, products: products, vat_percent}, parent);
                const tab2 = new FirmContractTab({combo_campaign_id: combo.id, tab_combo_product: true, name: `Hàng KM theo ${combo.code}`}, parent);
                this._tabs.push(tab1)
                this._tabs.push(tab2)
            }
        }

        addGiftTabCombo(combo, parent) {
            let exist = false;
            for(let i = 0; i < this._tabs.length; i++) {
                if(this._tabs[i].combo_campaign_id == combo.id) {
                    exist = true;
                }
            }
            if(!exist) {
                const tab2 = new FirmContractTab({combo_campaign_id: combo.id, tab_combo_product: true, name: `Khuyến mại ${combo.name}`}, parent);
                this._tabs.push(tab2)
            }
        }

        removeTabCombo(combo, parent) {
            for(let i = 0; i < this._tabs.length; i++) {
                if(this._tabs[i].combo_campaign_id == combo.id) {
                    this._tabs.splice(i);
                }
            }
            for(let i = 0; i < this._tabs.length; i++) {
                if(this._tabs[i].combo_campaign_id == combo.id) {
                    this._tabs.splice(i);
                }
            }
        }

        addComboCategory(category) {
            if (!this._combo_categories) this._combo_categories = [];
            let exist = false
            for(let i = 0; i < this._combo_categories.length; i++) {
                if(this._combo_categories[i].id == category.id || this._combo_categories[i].combo_category_id == category.id) {
                    exist = true;
                }
            }
            if(!exist) {
                this._combo_categories.push(new FirmContractCategory(category, this));
            }
        }

        get combo_categories() {
            return this._combo_categories || [];
        }

        set combo_categories(value) {
            this._combo_categories = (value || []).map(val => new FirmContractCategory(val, this));
            this.calculateCombo();
        }

        removeComboCategory(index) {
            const comboCategory = this._combo_categories[index]
            for(let i = 0; i < comboCategory.combo_campaigns.length; i++) {
                this.removeTabCombo(comboCategory.combo_campaigns[i])
            }
            for(let i = 0; i < comboCategory.gifts.length; i++) {
                this.removeTabCombo(comboCategory.gifts[i])
            }
            this._combo_categories.splice(index, 1);
            this.calculateCombo();
        }

        checkInCombo(product) {
            for (let i = 0; i < this.combo_campaigns.length; i++) {
                if (this.combo_campaigns[i].products.find(val => val.product_id == product.product_id)) return true;
            }
            return false;
        }

        /**
         *  Hàng hóa
         */
        get products() {
            return this.groups.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        checkValidTabProduct(product) {
            for (let p of this.tab_products) {
                if (p == product) continue;
                if (p.isSameWith(product)) {
                    if (this.isPrincipleOrder) {
                        if (p.vat_percent != product.vat_percent) return false;
                    } else {
                        if (p.price_with_extra != product.price_with_extra) return false;
                    }
                }
            }
            return true;
        }

        get total_product_extra() {
            let total_extra = (this.tabs || []).reduce((acc, cur) => {
                return acc + cur.total_extra;
            }, 0);

            return (total_extra);
        }

        get total_product_before_vat() {
            if(this.isPrincipleContract || this.isPrincipleOrder) {
                return (this.tabs || []).reduce((acc, cur) => {
                    return acc + cur.total_before_vat;
                }, 0);
            } else {
                return this._total_product_cost + this.total_product_extra - this.total_product_discount;
            }
        }

        get total_product_vat() {
            let total_product_vat =  (this.tabs || []).reduce((acc, cur) => {
                return acc + (cur.vat_cost_decimal || 0);
            }, 0);
            return Math.round(total_product_vat);
        }

        get total_product_after_vat() {
            return this.total_product_before_vat + this.total_product_vat;
        }

        /**
         * Dịch vụ đi kèm
         */

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new FirmContractCost(val, this));
        }

        allocationExtraValueRevenue() {
            let total_qty_cost = this.revenue_costs.length;
            let total_price = this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
            let extra_cost = this._input_extra_value_revenue || 0;
            if (this.extra_value_type_revenue === 1) {
                let each = Math.round(extra_cost / total_qty_cost);
                return this.revenue_costs.forEach((cost) => {
                    cost._value_extra = each
                });
            } else {
                let each = extra_cost / total_price;
                return this.revenue_costs.forEach((cost) => {
                    cost._value_extra = Math.round(cost._price * each)
                });
            }
            let semitotal_extra = 0;
            const length = this.revenue_costs.length;
            for (const key in this.revenue_costs) {
                if (key < length - 1) {
                    semitotal_extra += Number(this.revenue_costs[key]._value_extra)
                } else {
                    this.revenue_costs[key].value_extra = extra_cost - semitotal_extra;
                }
            }
        }

        get total_revenue_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur._value_extra || 0);
            }, 0)
        }

        get total_revenue_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur._value_discount || 0);
            }, 0)
        }

        get total_revenue_discount_percent() {
            return this.total_revenue_discount / (this._total_revenue_cost + this.total_revenue_extra) * 100;
        }

        get total_revenue_before_vat() {
            if(this.isPrincipleContract || this.isPrincipleOrder) {
                return (this.revenue_costs || []).reduce((acc, cur) => {
                    return acc + cur.value_before_vat;
                }, 0);
            } else {
                return this._total_revenue_cost + this.total_revenue_extra - this.total_revenue_discount
            }
        }

        get total_revenue_vat() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_revenue_after_vat() {
            return this.total_revenue_before_vat + this.total_revenue_vat
        }

        /**
         * Chi phí
         */

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new FirmContractCost(val, this));
        }

        allocationExtraValue() {
            let total_qty_cost = this.costs.length;
            let total_price = this.costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
            let extra_cost = this._input_extra_value || 0;
            if (this.extra_value_type === 1) {
                let each = Math.round(extra_cost / total_qty_cost);
                return this.costs.forEach((cost) => {
                    cost.value_extra = each
                });
            } else {
                let each = extra_cost / total_price;
                return this.costs.forEach((cost) => {
                    cost.value_extra = Math.round(cost._price * each)
                });
            }

            let semitotal_extra = 0;
            const length = this.costs.length;
            for (const key in this.costs) {
                if (key < length - 1) {
                    semitotal_extra += Number(this.costs[key]._value_extra)
                } else {
                    this.costs[key].value_extra = extra_cost - semitotal_extra;
                }
            }
        }

        get total_other_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur._value_extra || 0);
            }, 0)
        }

        get total_other_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur._value_discount || 0);
            }, 0)
        }

        get total_other_discount_percent() {
            return this.total_other_discount / (this._total_other_cost + this.total_other_extra) * 100;
        }

        get total_other_before_vat() {
            return this._total_other_cost + this.total_other_extra - this.total_other_discount
        }

        get total_other_vat() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_other_after_vat() {
            return this.total_other_before_vat + this.total_other_vat
        }

        /**
         * Vận chuyển
         */
        get delivery_after_extra() {
            return this._delivery_cost + (this._delivery_extra || 0)
        }

        get delivery_before_vat() {
            if(this.isPrincipleContract || this.isPrincipleOrder) {
                return this._delivery_cost
            } else {
                return this.delivery_after_extra - Number(this.delivery_discount);
            }
        }

        get delivery_vat() {
            return Math.round(this.delivery_before_vat * (this._delivery_vat_percent || 0) / 100)
        }

        set delivery_vat(value) {
            this._delivery_vat =  Number(value) || 0;
        }

        get delivery_after_vat() {
            return this.delivery_before_vat + this.delivery_vat;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        /**
         * Tổng cộng
         */
        get total_extra() {
            return this.total_product_extra + this.total_revenue_extra + this.total_other_extra + (this._delivery_extra || 0)
        }

        get total_discount() {
            return Math.round(Number(this.total_product_discount) + Number(this.total_revenue_discount) + Number(this.total_other_discount) + Number(this.delivery_discount));
        }

        get total_before_vat() {
            if(this.isPrincipleContract || this.isPrincipleOrder) {
                return this.total_product_before_vat + this.total_revenue_before_vat + this.delivery_before_vat
            } else {
                return this._total_cost + this.total_extra - this.total_discount
            }
        }

        get total_vat() {
            return this.total_product_vat + this.total_revenue_vat + this.total_other_vat + this.delivery_vat;
        }

        get total_after_vat() {
            return this.total_before_vat + this.total_vat
        }

        // giảm giá phần điều chình tăng giá
        get adjustment_price_discount()
        {
            let discount = this.tabs.reduce((acc, t) => {
                return acc + (Number(t.total_extra) * Number(t.total_discount || 0) / Number(t.total_after_extra))
            }, 0)
            discount += this.revenue_costs.reduce((acc, c) => {
                return acc + (Number(c._value_extra || 0) * Number(c._value_discount || 0) / Number(c.value_after_extra))
            }, 0)
            discount += this.costs.reduce((acc, c) => {
                return acc + (Number(c._value_extra || 0) * Number(c._value_discount || 0) / Number(c.value_after_extra))
            }, 0)
            if (this.delivery_after_extra) {
                discount += (this._delivery_extra || 0) * Number(this.delivery_discount) / this.delivery_after_extra;
            }
            return Math.round(discount)
        }

        get adjustment_price_before_vat()
        {
            return this.has_vat ? this.total_extra - this.adjustment_price_discount : 0;
        }

        /**
         * Thưởng NVKD
         */

        get cost_for_commission() {
            return this.total_product_before_vat + this.total_revenue_before_vat
        }

        set market_costs(value) {
            this._market_costs = (value || []).map(val => new MarketCost(val, this))
        }

        get market_costs() {
            return this._market_costs || [];
        }

        get total_market_costs() {
            return this.market_costs.reduce((acc, cur) => {
                return acc + (cur._amount || 0);
            }, 0);
        }

        get total_market_costs_percent() {
            return this.total_market_costs / this.cost_for_commission * 100;
        }

        addMarketCost() {
            this.market_costs.push(new MarketCost({amount: 0}, this))
        }

        /**
         * Tab xuất hàng
         */
        calculateExportSummary(data) {
            let products = [];
            data.forEach(p => {
                let exist = products.find(val => val.product_id == p.product_id && val.unit_id == p.unit_id && val.firm_contract_tab_id == p.firm_contract_tab_id);
                if (exist) {
                    exist[`col-${p.firm_contract_id}-${p.firm_contract_tab_id}`] = p.quantity;
                    exist[`col-export-${p.firm_contract_id}-${p.firm_contract_tab_id}`] = p.exported_qty;
                } else {
                    let new_product = p;
                    new_product[`col-${p.firm_contract_id}-${p.firm_contract_tab_id}`] = p.quantity;
                    new_product[`col-export-${p.firm_contract_id}-${p.firm_contract_tab_id}`] = p.exported_qty;
                    products.push(new_product);
                }
            })
            this.export_products = products;
        }

        getExportedQty(product, col) {
            return Number(product[`col-export-${col.id}-${product.firm_contract_tab_id}`]) || '-';
        }

        getContractQty(product, col) {
            return Number(product[`col-${col.id}-${product.firm_contract_tab_id}`]) || '-';
        }

        get created_time() {
            if (this.created_at) return moment(this.created_at, "YYYY-MM-DD HH:mm:ss").format("DD/MM/YYYY HH:mm");
            else return moment().format("DD/MM/YYYY HH:mm");
        }

        get vehicle_manufact_ids() {
            if (this.customer && this.customer.customer_vehicle_manufacts) return this.customer.customer_vehicle_manufacts.map(val => val.id);
            else return [];
        }

        getCustomerAccounts() {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/customers/${this.customer_id}/getCustomerAccounts`,
                success: function(response) {
                    self.customer_accounts = response.data;
                    if (self.customer_accounts.length == 1 && self.customer_accounts[0].account_number) {
                        self.customer_account_id = self.customer_accounts[0].id;
                        self.account_number = self.customer_accounts[0].account_number;
                        self.account_name = self.customer_accounts[0].account_name;
                        self.bank_name = self.customer_accounts[0].bank_name;
                        self.bank_branch = self.customer_accounts[0].bank_branch;
                        self.bank_province_id = self.customer_accounts[0].bank_province_id;
                        $(`.select2.bank-province`).val(self.bank_province_id).trigger('change');
                    }
                }
            });
        }

        changeCustomerAccounts() {
            let self = this;
            let account = self.customer_accounts.find(val => val.id == self.customer_account_id);
            self.account_number = account?.account_number ?? '';
            self.account_name = account?.account_name ?? '';
            self.bank_name = account?.bank_name ?? '';
            self.bank_branch = account?.bank_branch ?? '';
            self.bank_province_id = account?.bank_province_id ?? '';
            $(`.select2.bank-province`).val(self.bank_province_id).trigger('change');
        }

        get submit_data() {
            let data = {
                is_market: this.is_market || 0,
                firm_quotation_id: this.firm_quotation_id,
                code_input: this.code_input,
                note: this.note,
                price_type: this.price_type,
                guarantee: this.guarantee,
                need_install: this.need_install,
                has_invoice: this.has_invoice,
                type: this.type || 1,
                until_date: this.until_date,

                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_type: this.customer_type,
                customer_address: this.customer_address,
                customer_mobile: this.customer_mobile,
                customer_fax: this.customer_fax,
                customer_contact_name: this.customer_contact_name,
                contact_address: this.contact_address,
                customer_contact_phone: this.customer_contact_phone,

                customer_deputy_id: this.customer_deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,

                customer_account_id: this.customer_account_id,
                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_branch: this.bank_branch,
                bank_province_id: this.bank_province_id,

                identity_card_number: this.identity_card_number,
                identity_card_date: this.identity_card_date,
                identity_card_place: this.identity_card_place,

                company_account_id: this.company_account_id,
                signer_id: this.signer.id,
                signer_role_id: this.signer_role_id,

                contract_process_payments: this.payments.map(payment => payment.submit_data),
                template: this.template,
                template_print_product: this.template_print_product,

                credit_limit: this._credit_limit,
                payment_method: this.payment_method,
                duration_payment_day: this.duration_payment_day,
                payment_slow_limit: this.payment_slow_limit,
                payment_method_content: this.payment_method_content,

                department_main: this.department_main,
                departments_support: this.departments_support,

                groups: this.groups.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),

                total_product_discount: this.total_product_discount || 0,
                delivery_extra: this._delivery_extra || 0,
                delivery_discount_percent: this.delivery_discount_percent || 0,
                delivery_discount: this.delivery_discount || 0,

                vat_extra_cost_percent: this.has_vat ? this.vat_extra_cost_percent || 0 : 0,
                vat_extra_cost: this.has_vat ? this.vat_extra_cost || 0 : 0,

                total_market_costs_percent: this.total_market_costs_percent || 0,
                total_market_costs: this.total_market_costs || 0,
                market_costs: this.market_costs.filter(mc => mc._amount).map(val => val.submit_data),

                contract_type_print: this.contract_type_print,
                combo_categories: this.combo_categories.map(val => val.submit_data),
                firm_contract_promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                }))
            }
            data = jsonToFormData(data);
            return data;
        }
    }
</script>
