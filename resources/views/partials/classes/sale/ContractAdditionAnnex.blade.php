@include('partials.classes.sale.ContractAdditionAnnexProduct')
@include('partials.classes.sale.ContractAdditionAnnexCost')
@include('partials.classes.sale.ContractComboGroupOptionProduct')
@include('partials.classes.sale.ContractComboGroupOption')
@include('partials.classes.sale.ContractComboGroup')
@include('partials.classes.sale.ContractComboProduct')
@include('partials.classes.sale.ContractCombo')
<script>
    class ContractAdditionAnnex extends BaseClass {

		before(form) {
			this.provinces = @json(\App\Model\Common\Province::getForSelect());
            this.no_set = ['products', 'code', 'total_extra_cost', 'total_cost', 'cost_after_sale',
                'cost_after_commission', 'payed_cost', 'cost_before_vat',
                'contract_type', 'sum_cost_before_discount', 'sum_cost_after_discount', 'sum_cost'
            ];
			this.extra_cost_type = 1;
            this.number = ['delivery_cost'];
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
            this.combo_campaigns = [];
            console.log('haha');
			this._parent_contract = value;
			if (value) {
				this.code = value.code + "-PL";
				if (!this.vat_extra_cost_percent) this.vat_extra_cost_percent = value.vat_extra_cost_percent;
				if (!this.commission_cost_percent) this.commission_cost_percent = value.commission_cost_percent;
				this.price_type = value.price_type;
			}

			if (this._parent_contract && this._parent_contract.customer_type == 1) {
				this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getPersonalContractAdditionAnnexTemplates())->get());
			} else {
				this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getOrganizationContractAdditionAnnexTemplates())->get())
			}
			this._contract_type = '';
			this.products = [];
		}

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ContractAdditionAnnexProduct(val, this));
        }

		addProduct(product, qty = 1) {
            let exist = this.products.find(val => val.product_id == product.product_id);
            if (!exist) {
                let new_product = new ContractAdditionAnnexProduct(product, this);
				new_product.quantity = qty;
                this.products.push(new_product);
            } else {
				exist.quantity += qty;
			}
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        // dịch vụ sửa chữa
        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ContractAdditionAnnexCost(val, this));
        }

        addRevenueCost() {
            if (!this._revenue_costs) this._revenue_costs = [];
            this._revenue_costs.push(new ContractAdditionAnnexCost({revenue_calculation: true}, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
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

        // chi phí khác
        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ContractAnnexCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new ContractAnnexCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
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

		get contract_value_before_annex() {
			if (this.mode == 'show') return this._contract_value_before_annex;
			if (!this.parent_contract) return 0;
			return Number(this.parent_contract.final_value);
		}

		set contract_value_before_annex(value) {
			this._contract_value_before_annex = Number(value);
		}

        get total_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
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
            return this.product_extra + this.revenue_cost_extra + this.cost_extra;
        }

        // Khuyến mại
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
            console.log(this._combo_campaigns);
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

        // Thành tiền hàng hóa sau gửi
        get cost_after_commission() {
            return [...this.products].reduce((acc, cur) => {
                return acc + (cur.amount_after_extra || 0);
            }, 0);
        }

        // Thành tiền hàng hóa sau giảm
        get cost_after_sale() {
            return this.cost_after_commission - (this.sale_invoice || 0);
        }

        get cost_for_commission() {
            return this.cost_after_sale + this.sum_revenue_cost_after_discount;
        }

        get total_amount() {
            return this.total_cost + this.sum_revenue_cost + this.sum_cost + (this._delivery_cost || 0)
        }

        get total_discount_amount() {
            return Number(this.sale_invoice) + (this.sum_revenue_cost_after_extra - this.sum_revenue_cost_after_discount)
                + (this.sum_cost_after_extra - this.sum_cost_after_discount)
        }

        get cost_before_vat() {
            return this.cost_after_sale + (this._delivery_cost || 0) + this.sum_revenue_cost_after_discount + this.sum_cost_after_discount;
        }

		get vat_percent() {
			if (this.mode == 'show') return this._vat_percent;
			if (!this.parent_contract) return 0;
			return Number(this.parent_contract.vat_percent);
		}

		set vat_percent(value) {
			this._vat_percent = Number(value);
		}

		get vat_cost() {
			if (this.mode == 'show') return this._vat_cost;
			return Math.round(this.cost_before_vat * this.vat_percent / 100);
		}

		set vat_cost(value) {
			this._vat_cost = Number(value);
		}

        get payed_cost() {
            return roundNumber(this.cost_before_vat + this.vat_cost, 0);
        }

		get contract_value_after_annex() {
			if (this.mode == 'show') return this._contract_value_after_annex;
			return this.contract_value_before_annex + this.payed_cost;
		}

		set contract_value_after_annex(value) {
			this._contract_value_after_annex = Number(value);
		}

		get price_type() {
			if (this.mode == 'show') return this._price_type;
			return (this.parent_contract || {}).price_type;
		}

		set price_type(value) {
			this._price_type = value;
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
                    title: "Thông tin mẫu in sẽ bị thay đổi!",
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

		get input_extra_cost() {
            return this._input_extra_cost ? this._input_extra_cost.toLocaleString('en') : '';
        }
        set input_extra_cost(value) {
            this._input_extra_cost = parseNumberString(value);
        }

        allocationExtraCost() {
            if (this.extra_cost_type == "1") {
                let number = this.products.reduce((acc, cur) => {return acc + cur._quantity}, 0);
                let each = this._input_extra_cost / number;
                this.products.forEach((product) => {product.extra_cost = Math.round(product._quantity * each / 100) * 100});
            } else {
                let each = this._input_extra_cost / this.total_cost;
                this.products.forEach((product) => {product.extra_cost = Math.round(product.total_amount * each / 100) * 100});
            }
        }

		chooseApprover(approver) {
			this.approver = approver;
			this.approver_role_id = approver.roles[0].id;
			if (this.scope) this.scope.$applyAsync();
		}

        get submit_data() {
            return {
				code: this.code,
				parent_contract_id: (this.parent_contract || {}).id,
				contract_type: this.contract_type,
                template: this.template,
				approver_id: (this.approver || {}).id,
				approver_role_id: this.approver_role_id,
                sale_invoice_percent: this.sale_invoice_percent || 0,
				sale_invoice: this.sale_invoice || 0,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this.vat_extra_cost_percent || 0,
                vat_extra_cost: this.vat_extra_cost,
                commission_cost_percent: this.commission_cost_percent || 0,
                commission_cost: this.commission_cost || 0,
                total_cost: this.total_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                delivery_cost: this._delivery_cost || 0,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                note: this.note,
				products: this.products.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                combo_campaigns: this.combo_campaigns.map(val => val.submit_data),
                contract_promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                })),
            }
        }
    }
</script>
