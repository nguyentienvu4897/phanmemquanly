@include('partials.classes.sale.ServiceContractAdditionAnnexItem')
@include('partials.classes.sale.ServiceContractAdditionAnnexItemProduct')
@include('partials.classes.sale.ContractAdditionAnnexCost')
<script>
    class ServiceContractAdditionAnnex extends BaseClass {

		before(form) {
			this.provinces = @json(\App\Model\Common\Province::getForSelect());
            this.no_set = ['contract_products', 'code', 'total_extra_cost', 'total_cost', 'cost_after_sale',
                'cost_after_commission', 'payed_cost', 'cost_before_vat',
                'contract_type', 'sum_cost_before_discount', 'sum_cost_after_discount', 'sum_cost', 'work_price', 'service_item_discount', 'total_sale_invoice',
                'product_price', 'total_price'
            ];
			this.extra_cost_type = 1;
            this.number = ['delivery_cost'];
            this._contract_type = '';
            this.contract_products = [];
            this.items = [];
        }

        after(form) {
			this.contract_products = form.contract_products;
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

		}

        get items() {
            return this._items || [];
        }

        set items(value) {
            this._items = (value || []).map(val => new ServiceContractAdditionAnnexItem(val, this));
            console.log(this._items);
        }

        addItem(service, qty = 1) {
            this._items.push(new ServiceContractAdditionAnnexItem({...service, qty: qty}, this));
        }

        removeItem(index) {
            this._items.splice(index, 1);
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
            this._contract_products = (value || []).map(val => new ServiceContractAdditionAnnexItemProduct(val, this));
        }

        addContractProduct(product, qty = 1) {
            let exist = this.contract_products.find(val => val.product_id == product.product_id);
            if (!exist) {
                let new_product = new ServiceContractAdditionAnnexItemProduct(product, this);
				new_product.qty = qty;
                this.contract_products.push(new_product);
            } else {
				exist.qty += qty;
			}
        }

        removeContractProduct(index) {
            this._contract_products.splice(index, 1);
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

        // chi phí khác
        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ContractAdditionAnnexCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new ContractAdditionAnnexCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }


		get contract_value_before_annex() {
			if (this.mode == 'show') return this._contract_value_before_annex;
			if (!this.parent_contract) return 0;
			return Number(this.parent_contract.final_value);
		}

		set contract_value_before_annex(value) {
			this._contract_value_before_annex = Number(value);
		}


        get product_extra() {
            return this.contract_products.reduce((acc, cur) => {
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

        // Thành tiền hàng hóa sau giảm
        get cost_after_sale() {
            return this.total_price + this.total_extra_cost - (this.total_sale_invoice || 0);
        }
        get cost_before_vat() {
            return this.cost_after_sale;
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

        get work_price() {
            return this.items.reduce((acc, cur) => {
                return acc + cur.work_price;
            }, 0);
        }

        get service_item_discount() {
            return this.items.reduce((acc, cur) => {
                return acc + (cur._total_discount || 0);
            }, 0);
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

        // copy right service contract
        get total_price() {
            return this.work_price + this.product_price + this.revenue_cost_price + this.cost_price + (this._delivery_cost || 0);
        }

        get cost_after_commission() {
            return this.product_price + this.products_extra;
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
                    return acc + cur._quantity
                }, 0);
                let each = this._input_extra_cost / number;
                this.contract_products.forEach((product) => {
                    product.total_extra = Math.round(product._quantity * each / 100) * 100
                });
            } else {
                let each = this._input_extra_cost / this.contract_product_price;
                this.contract_products.forEach((product) => {
                    product.total_extra = Math.round(product.total_price * each / 100) * 100
                });
            }
        }

        get product_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.product_price;
            }, 0) + this.contract_products.reduce((acc, cur) => {
                return acc + cur.product_price;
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

        get revenue_cost_price() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0);
        }

        get revenue_costs_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0);
        }

        get revenue_costs_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0);
        }

        get revenue_costs_after_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur.total_price || 0);
            }, 0);
        }

		chooseApprover(approver) {
			this.approver = approver;
			this.approver_role_id = approver.roles[0].id;
			if (this.scope) this.scope.$applyAsync();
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

        get delivery_cost_extra() {
            return this._delivery_cost_extra ? this._delivery_cost_extra.toLocaleString('en') : 0;
        }

        set delivery_cost_extra(value) {
            value = parseNumberString(value);
            this._delivery_cost_extra = value;
        }

        get delivery_cost_after_extra() {
            return this._delivery_cost + (this._delivery_cost_extra || 0);
        }

        get delivery_cost_after_discount() {
            return this.delivery_cost_after_extra - (this.delivery_cost_discount || 0);
        }
        // end copy right service contract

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
                commission_cost: this.commission_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                delivery_cost: this._delivery_cost || 0,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                note: this.note,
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
                total_price: this.total_price,
                total_sale_invoice: this.total_sale_invoice || 0,
                company_account_id: this.company_account_id,
                delivery_cost_extra: this._delivery_cost_extra || 0,
                delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
                delivery_cost_discount: this.delivery_cost_discount || 0,
                items: this.items.map(val => val.submit_data),
                contract_products: this.contract_products.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                // payments: this.payments.map(payment => payment.submit_data),

            }
        }
    }
</script>
