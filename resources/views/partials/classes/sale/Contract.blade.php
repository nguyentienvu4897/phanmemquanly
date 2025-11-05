@include('partials.classes.sale.ContractPromotion')
@include('partials.classes.sale.ContractPayment')
@include('partials.classes.sale.ContractComboGroupOptionProduct')
@include('partials.classes.sale.ContractComboGroupOption')
@include('partials.classes.sale.ContractComboGroup')
@include('partials.classes.sale.ContractComboProduct')
@include('partials.classes.sale.ContractCombo')
@include('partials.classes.sale.ContractProduct')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.ContractCost')
@include('partials.classes.sale.ContractStateDelivery')
@include('partials.classes.sale.ContractStateDeliveryProduct')
<script>
    let contract_templates = @json($templates);
    class Contract {
        constructor(contract, mode = "edit", scope = null) {
			this.template_map = {
				1: {
					1: 4,
					2: 3
				},
				2: {
					1: 7,
					2: 6
				},
				3: {
					1: 8,
					2: 8
				},
				4: {
					1: 6,
					2: 6
				},
				5: {
					1: 38,
					2: 38
				},
                6: {
                    1: 118,
                    2: 118
                },
                7: {
                    1: 119,
                    2: 119
                },
                8: {
                    1: 239,
                    2: 239
                },
                97: {
                    1: 97,
                    2: 97
                },
                32: {
                    1: 97,
                    2: 97
                },
                34: {
                    1: 97,
                    2: 97
                },
                86: {
                    1: 97,
                    2: 97
                },
                33: {
                    1: 97,
                    2: 97
                },
                192: {
                    1: 97,
                    2: 97
                },
                193: {
                    1: 97,
                    2: 97
                },
                234: {
                    1: 97,
                    2: 97
                },
			}
			this.no_set = ['products', 'discount', 'total_extra_cost', 'total_cost', 'cost_after_sale',
				'cost_after_commission', 'payed_cost', 'quotations', 'payments', 'identity_card_date',
				'delivery_cost', 'cost_before_vat', 'costs', 'delivery_cost_after_extra', 'delivery_cost_before_discount',
				'sum_cost_before_discount', 'sum_cost_after_discount', 'sum_cost', 'total_cost_before_liquidation',
                'total_liquidation_sale', 'state_delivery', 'vat_cost'
			];
			this.no_set_quotation = [...this.no_set, 'code', 'id', 'date_of_entering', 'parent_id', 'path',
				'identity_card_number', 'customer_id', 'customer_type', 'customer_name', 'vat_extra_cost_percent',
				'vat_extra_cost', 'commission_cost_percent', 'commission_cost', 'costs'];
			this.no_clear = ['template_map', 'no_set', 'no_set_quotation', 'no_clear', 'scope', 'mode',
                'code', 'code_input', 'department_main', 'departments_support', 'state_delivery'];
			this.extra_value_type = 1;
            this.extra_revenue_value_type = 1;
			this.scope = scope;
            this.mode = mode;
            this.promotions = [];
            this.products = contract.products || [];
            this.quotations = contract.quotations || [];
            this.payments = contract.payments || [new ContractPayment({percent: 100}, this)];
            this._identity_card_date = contract.identity_card_date;
            if (contract) {
                for (let key in contract) {
                    if (!this.no_set.includes(key)) this[key] = contract[key];
                }
            }
			this.costs = contract.costs?.filter(c => !c.cost?.revenue_calculation);
            this.revenue_costs = contract.costs?.filter(c => c.cost?.revenue_calculation);
            this.approver = contract.approver || {};
			this.export_cols = [{id: this.id, code: 'Hợp đồng'}, ...(this.addition_annexes || [])];
            this.calculateCombo();
            this.state_delivery = contract.state_delivery || [];
        }

        set state_delivery(value) {
            this._state_delivery = (value || []).map(val => new ContractStateDelivery(val, this));
        }

        get state_delivery() {
            return this._state_delivery;
        }

        addStateDelivery() {
            this._state_delivery.push(new ContractStateDelivery({}, this));
        }

        removeStateDelivery(index) {
            this._state_delivery.splice(index, 1);
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            let old_products = this._products;
            value = (value || []).map(val => new ContractProduct(val, this));
            let products = this.groupProducts(value);
            products.forEach(p => {
                let exist = (old_products || []).find(val => val.product_id == p.product_id);
                if (exist) {
                    p.extra_cost = exist.extra_cost;
                    p.calculated_promo = exist.calculated_promo;
                    p.promo_campaign = exist.promo_campaign;
                    p.exported_qty = exist.exported_qty;
                    p.sale_max_percent = exist.sale_max_percent;
                }
            });
            this._products = products;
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
            if (!this._quotations) return {};
            return this._quotations[0] || {};
        }

        get quotations() {
            return this._quotations || [];
        }

        set quotations(quotations) {
            this._quotations = quotations;
            this.combo_campaigns = [];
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
                let products = quotations.reduce((acc, cur) => {
                    return [...acc, ...cur.products];
                }, []);
                this.products = products;

				let all_costs = this.quotations.reduce((acc, cur) => {
					return [...acc, ...(cur.costs || [])];
				}, []);

                let costs = [];
                all_costs.forEach(c => {
                    if (!c.cost.revenue_calculation) {
                        let exist = costs.find(val => val.cost_id == c.cost_id);
                        if (!exist) costs.push({...c, price: c.value});
                        else exist._price = exist._price + Number(c.value);
                    }
                })
                this.costs = costs;

                let revenue_costs = [];
                all_costs.forEach(c => {
                    if (c.cost.revenue_calculation) {
                        let exist = revenue_costs.find(val => val.cost_id == c.cost_id);
                        if (!exist) revenue_costs.push({...c, price: c.value});
                        else exist._price = exist._price + Number(c.value);
                    }
                })
                this.revenue_costs = revenue_costs;

				this.quotation_costs = this.quotations.reduce((acc, cur) => {
					return [...acc, ...(cur.costs?.filter(c => !c.cost.revenue_calculation) || []).map(val => ({parent: cur, ...val}))];
				}, []);

                this.quotation_revenue_costs = this.quotations.reduce((acc, cur) => {
                    return [...acc, ...(cur.costs?.filter(c => c.cost.revenue_calculation) || []).map(val => ({parent: cur, ...val}))];
                }, []);
            }
        }

        get customer_type() {
            return this._customer_type;
        }

        set customer_type(value) {
            this._customer_type = value;
            this.getContractTypes();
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

        get promotions() {
            return this._promotions;
        }

        set promotions(value) {
            if (value) this._promotions = value.map(val => new ContractPromotion(val, this));
            else this._promotions = [];
        }

        get payments() {
            return this._payments;
        }

        set payments(value) {
            if (value) this._payments = value.map((val, index) => {
                val = {...val, index: index + 1}
                return new ContractPayment(val, this);
            });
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

        get discount() {
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.sale_amount;
            }, 0);
        }
        get delivery_cost() {
            return (this.quotations || []).reduce((acc, cur) => {
                return acc + Number(cur.delivery_cost || 0);
            }, 0)
        }

		get delivery_cost_extra() {
            return this._delivery_cost_extra ? this._delivery_cost_extra.toLocaleString('en') : 0;
        }

        set delivery_cost_extra(value) {
            value = parseNumberString(value);
            this._delivery_cost_extra = value;
        }

        get delivery_cost_after_extra() {
            return this.delivery_cost + (this._delivery_cost_extra || 0);
        }

        get delivery_cost_before_discount() {
            return this.delivery_cost + (this._delivery_cost_extra || 0);
        }

        get delivery_cost_after_discount() {
            return this.delivery_cost_after_extra - (this.delivery_cost_discount || 0);
        }

		get product_extra() {
			return this.products.reduce((acc, cur) => {
                return acc + (cur._extra_cost || 0);
            }, 0);
		}

		get cost_extra() {
			return this.costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);
		}

        get revenue_cost_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);
        }

        get total_extra_cost() {
			return this.product_extra + this.revenue_cost_extra + this.cost_extra + (this._delivery_cost_extra || 0);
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

        // Thành tiền hàng hóa sau gửi
        get cost_after_commission() {
            return [...this.products].reduce((acc, cur) => {
                return acc + (cur.amount_after_extra || 0);
            }, 0);
        }

        // Thành tiền hàng hóa sau giảm
        get cost_after_sale() {
            return this.cost_after_commission - (this.sale_invoice || 0) - (this.discount || 0);
        }

		get cost_for_commission() {
			return this.cost_after_sale + this.sum_revenue_cost_after_discount;
		}

        get cost_before_vat() {
            return this.cost_after_sale + this.delivery_cost_after_discount + this.sum_revenue_cost_after_discount + this.sum_cost_after_discount;
        }

        get vat_cost() {
            return roundNumber(this.cost_before_vat * this.vat_percent / 100);
        }

        get payed_cost() {
            return roundNumber(this.cost_before_vat + Number(this.vat_cost), 0);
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

        checkStateDeliveryProduct() {
            let product_stage_delivery = [];
            let status = true;
            if (!this.state_delivery || this.state_delivery.length === 0) return status;
            this.state_delivery.forEach(state => {
                state.products.forEach(product_delivery => {
                    if (product_stage_delivery[product_delivery.product_id]) {
                        product_stage_delivery[product_delivery.product_id] += product_delivery.quantity
                    } else {
                        product_stage_delivery[product_delivery.product_id] = product_delivery.quantity
                    }
                })
            })
            this.products.forEach(product => {
                if (!product_stage_delivery[product.product_id] || product_stage_delivery[product.product_id] != product.quantity) {
                    status = false;
                    return;
                }
            })

            return status;
        }

        get total_amount() {
            return this.total_cost - this.discount + this.sum_revenue_cost + this.sum_cost + this.delivery_cost
        }

        get total_discount_amount() {
            return Number(this.sale_invoice) + (this.sum_revenue_cost_after_extra - this.sum_revenue_cost_after_discount)
            + (this.sum_cost_after_extra - this.sum_cost_after_discount) + Number(this.delivery_cost_discount)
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
                sale_invoice: this.sale_invoice || 0,
                sale_invoice_percent: this.sale_invoice_percent || 0,
                discount: this.discount,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this.vat_extra_cost_percent || 0,
                vat_extra_cost: this.vat_extra_cost || 0,
                commission_cost_percent: this.commission_cost_percent || 0,
                commission_cost: this.commission_cost || 0,
                total_cost: this.total_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent || 0,
                vat_cost: this.vat_cost || 0,
                payed_cost: this.payed_cost,
                quotation_ids: this.quotations.map(val => val.id),
                products: this.products.map(product => product.submit_data),
				delivery_cost_before_discount: this.delivery_cost_before_discount,
                delivery_cost: this.delivery_cost,
				delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
				delivery_cost_discount: this.delivery_cost_discount || 0,
				delivery_cost_extra: this._delivery_cost_extra || 0,
                // contract_promotions: this.promotions.map(product => product.submit_data),
                contract_process_payments: this.payments.map(payment => payment.submit_data),
                approver_role_id: this.approver_role_id,
                company_account_id: this.company_account_id,
                contract_type: this.contract_type,
                template: this.template,
                note: this.note,
                combo_campaigns: this.combo_campaigns.map(val => val.submit_data),
                contract_promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                })),
				costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
				sum_cost_before_discount: this.sum_cost_before_discount,
				sum_cost_after_discount: this.sum_cost_after_discount,
				sum_cost: this.sum_cost,
                state_delivery: this.state_delivery?.map(val => val.submit_data),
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
            if (!this.payments) return this.payed_cost;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.payed_cost - payed;
        }

        setTemplate() {
            if (!this.customer_type || !this.contract_type) this.template = '';
            else {
                let template_id = this.template_map[this.contract_type][this.customer_type];
                let template = (contract_templates.find(val => val.id == template_id) || {}).template;
                this.template = template;
            }
            console.log( this.template);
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
                this.quotations = [...this.quotations, quotation];
                toastr.success('Thêm thành công');

                if(this.quotations[0].vat_percent > 0) {
                    this._vat_extra_cost_percent = {{\App\Model\Common\Config::getConfig('vat_extra_cost') ?: 0}};
                }
            }
        }

        get vat_extra_cost_percent() {
            return this._vat_extra_cost_percent ? this._vat_extra_cost_percent.toLocaleString('en') : 0;
        }

        set vat_extra_cost_percent(value) {
            this._vat_extra_cost_percent = parseNumberString(value);
            if (this._vat_extra_cost_percent > 100) this._vat_extra_cost_percent = 100;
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
            for (let j = 0; j < quotation.products.length; j++) {
                if (quotation.products[j].tmp_product_id) {
                    data.result = true;
                    data.reason = `Báo giá có hàng tạm, không thể tạo thành hợp đồng.`;
                }
                for (let i = 0; i < this._products.length; i++) {
                    if (this._products[i].isConflictWith(quotation.products[j])) {
                        data.result = true;
                        data.reason = `Hàng hóa ${this._products[i].product_name} có thông tin không khớp.`;
                        return data;
                    }
                }
            }
            return data;
        }

        removeQuotation(index) {
            if (!this.quotations || !this.quotations.length) return;
            if (this.quotations.length > 1) {
                this.quotations.splice(index, 1);
                this.quotations = this.quotations;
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
                        self.quotations.splice(index, 1);
                        self.quotations = self.quotations;
                        self.reset();
                    }
                })
            }
        }

        groupProducts(products) {
            let result = [];
            if (!products) return result;
            for (let i = 0; i < products.length; i++) {
                let exists = false;
                for (let j = 0; j < result.length; j++) {
                    if (products[i].isSameWith(result[j])) {
                        result[j]._quantity += products[i]._quantity;
                        result[j]._extra_cost += products[i]._extra_cost;
                        // result[j].setPromo();
                        exists = true;
                        break;
                    }
                }
                if (!exists) result.push(products[i]);
            }
            return result;
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.products = [];
            this.promotions = [];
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
            const extra_cost = this._input_extra_cost;
            if (this.extra_cost_type == "1") {
                let number = this.products.reduce((acc, cur) => {return acc + cur._quantity}, 0);
                let each = extra_cost / number;
                this.products.forEach((product) => {product.extra_cost = Math.round(product._quantity * each)});
            } else {
                let each = extra_cost / this.total_quotation_cost;
                this.products.forEach((product) => {product.extra_cost = Math.round(product.total_amount * each)});
            }
            let semitotal_extra = 0;
            const length = this.products.length;
            for (const key in this.products) {
                if (key < length - 1) {
                    semitotal_extra += Number(this.products[key]._extra_cost)
                } else {
                    this.products[key].extra_cost = extra_cost - semitotal_extra;
                }
            }
        }

        getContractTypes() {
            let common = [
                {id: 3, name: (contract_templates.find(val => val.id == 8) || {}).name},
                {id: 4, name: (contract_templates.find(val => val.id == 6) || {}).name},
                {id: 5, name: (contract_templates.find(val => val.id == 38) || {}).name},
                {id: 6, name: (contract_templates.find(val => val.id == 118) || {}).name},
                {id: 7, name: (contract_templates.find(val => val.id == 119) || {}).name},
                {id: 8, name: (contract_templates.find(val => val.id == 239) || {}).name},
            ];
            if (this.customer_type == 1) {
                this.contract_types = [
                    // {id: 1, name: (contract_templates.find(val => val.id == 4) || {}).name},
                    // {id: 2, name: (contract_templates.find(val => val.id == 7) || {}).name},
                    ...common
                ]
            } else {
                this.contract_types = [
                    // {id: 1, name: (contract_templates.find(val => val.id == 3) || {}).name},
                    // {id: 2, name: (contract_templates.find(val => val.id == 6) || {}).name},
                    ...common
                ]
            }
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

		calculateExportSummary(data) {
			let products = [];
			data.forEach(p => {
				let exist = products.find(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
				if (exist) {
					exist[`col-${p.contract_id}`] = p.quantity;
					exist[`col-export-${p.contract_id}`] = p.exported_qty;
				} else {
					let new_product = p;
					new_product[`col-${p.contract_id}`] = p.quantity;
					new_product[`col-export-${p.contract_id}`] = p.exported_qty;
					products.push(new_product);
				}
			})
			this.export_products = products;
		}

		getExportedQty(product, col) {
			return Number(product[`col-export-${col.id}`]) || '-';
		}

		getContractQty(product, col) {
			return Number(product[`col-${col.id}`]) || '-';
		}

        get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur._price;
            }, 0);
        }

		get sum_cost_after_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur.value_after_extra || 0);
            }, 0);
        }

		get sum_cost_after_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
        }

        get sum_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + cur._price;
            }, 0);
        }

        get sum_revenue_cost_after_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur.value_after_extra || 0);
            }, 0);
        }

        get sum_revenue_cost_after_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
        }

		get input_extra_value() {
            return this._input_extra_value ? this._input_extra_value.toLocaleString('en') : '';
        }

        set input_extra_value(value) {
            value = parseNumberString(value);
            this._input_extra_value = value;
        }

		allocationExtraValue() {
			if (!this.costs.length) return;
            let total_qty_cost = this.costs.length;

            let total_value_after_discount = this.costs.reduce((acc, cur) => {
                return acc + cur.value_after_discount;
            }, 0);

            const extra_cost = this._input_extra_value || 0;
            if (this.extra_value_type == 1) {
                let each = Math.round(extra_cost / total_qty_cost);
                this.costs.forEach((cost) => {cost.value_extra = each});
            } else {
                let each = extra_cost / total_value_after_discount;
                this.costs.forEach((cost) => {cost.value_extra = Math.round(cost.value_after_discount * each)});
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

        get input_revenue_extra_value() {
            return this._input_revenue_extra_value ? this._input_revenue_extra_value.toLocaleString('en') : '';
        }

        set input_revenue_extra_value(value) {
            value = parseNumberString(value);
            this._input_revenue_extra_value = value;
        }

        allocationExtraRevenueValue() {
            if (!this.revenue_costs.length) return;
            let total_qty_cost = this.revenue_costs.length;

            let total_value_after_discount = this.revenue_costs.reduce((acc, cur) => {
                return acc + cur.value_after_discount;
            }, 0);
            const extra_cost = this._input_revenue_extra_value || 0;
            if (this.extra_revenue_value_type == 1) {
                let each = Math.round(extra_cost / total_qty_cost);
                this.revenue_costs.forEach((cost) => {cost.value_extra = each});
            } else {
                let each = extra_cost / total_value_after_discount;
                this.revenue_costs.forEach((cost) => {cost.value_extra = Math.round(cost.value_after_discount * each)});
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
    }
</script>
