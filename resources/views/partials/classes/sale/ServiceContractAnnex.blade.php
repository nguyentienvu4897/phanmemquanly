@include('partials.classes.sale.ServiceContractAnnexProduct')
@include('partials.classes.sale.ServiceContractAnnexItem')
@include('partials.classes.sale.ServiceContractAnnexCost')
<script>
    class ServiceContractAnnex extends BaseClass {

		before(form) {
			this.provinces = @json(\App\Model\Common\Province::getForSelect());
            this.no_set = ['total_decrease', 'products', 'code', 'total_decrease_after_vat', 'template_id'];
            this.products = [];
            this.items = [];
        }

        after(form) {
			this.products = form.products;
            this.items = form.items;
			this._template_id = form.template_id;
			this.code = form.code;
        }

		get code() {
			return this._code;
		}

		set code(value) {
			this._code = (value || '').toUpperCase();
		}

		get contract() {
			return this._contract;
		}

		set contract(value) {
			this._contract = value;
			if (value) this.code = value.code + "-PL";
			if (this.contract && this.contract.customer_type == 1) {
				this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getPersonalDecreaseContractAnnexTemplates())->get());
			} else {
				this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getOrganizationDecreaseContractAnnexTemplates())->get())
			}
			this._template_id = '';
		}
        // hang hoa
        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ServiceContractAnnexProduct(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            let exist = this._products.find(val => val.product_id == product.product_id);
            if (exist) exist.qty++;
            else this._products.push(new ServiceContractAnnexProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }
        // dich vu
        get items() {
            return this._items || [];
        }

        set items(value) {
            this._items = (value || []).map(val => new ServiceContractAnnexItem(val, this));
        }

        addItem(service) {
            if (!this._items) this._items = [];
            let exist = this._items.find(val => val.service_id == service.service_id);
            if (exist) exist.qty++;
            else this._items.push(new ServiceContractAnnexItem(service, this));
        }

        removeItem(index) {
            this._items.splice(index, 1);
        }


        // dịch vụ đính kèm
        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ServiceContractAnnexCost({...val, is_revenue_cost: true}, this));
        }

        addRevenueCost(revenue_cost) {
            if (!this._revenue_costs) this._revenue_costs = [];
            this._revenue_costs.push(new ServiceContractAnnexCost({...revenue_cost, is_revenue_cost: true}, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        // chi phí khác
        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ServiceContractAnnexCost(val, this));
        }

        addCost(cost) {
            if (!this._costs) this._costs = [];
            this._costs.push(new ServiceContractAnnexCost(cost, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

		get contract_value_before_annex() {
			if (this.mode == 'show') return this._contract_value_before_annex;
			if (!this.contract) return 0;
			return Number(this.contract.final_value);
		}

		set contract_value_before_annex(value) {
			this._contract_value_before_annex = Number(value);
		}

        get total_decrease() {
            return this.products.reduce((acc, cur) => {
                return acc + +cur.total_decrease;
            }, 0) + this.items.reduce((acc, cur) => {
                return acc + +cur.total_decrease;
            }, 0) + this.revenue_costs.reduce((acc, cur) => {
                return acc + +cur.contract_price;
            }, 0) + this.costs.reduce((acc, cur) => {
                return acc + +cur.contract_price;
            }, 0) + (this._delivery_annex_discount || 0);

        }

		get vat_percent() {
			if (this.mode == 'show') return this._vat_percent;
			if (!this.contract) return 0;
			return Number(this.contract.vat_percent);
		}

		set vat_percent(value) {
			this._vat_percent = Number(value);
		}

		get vat_cost() {
			if (this.mode == 'show') return this._vat_cost;
			return Math.round(this.total_decrease * this.vat_percent / 100);
		}

		set vat_cost(value) {
			this._vat_cost = Number(value);
		}

		get total_decrease_after_vat() {
			return this.total_decrease + +this.vat_cost;
		}

		get contract_value_after_annex() {
			if (this.mode == 'show') return this._contract_value_after_annex;
			return this.contract_value_before_annex - this.total_decrease_after_vat;
		}

		set contract_value_after_annex(value) {
			this._contract_value_after_annex = Number(value);
		}

		get template_id() {
            return this._template_id;
        }

        set template_id(value) {
            if (value == this._template_id) return this._template_id = value;
            let tmp = this._template_id;
            this._template_id = value;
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
                        self._template_id = tmp;
                        self.triggerChange();
                    }
                })
            }
        }

        setTemplate() {
            if (!this.template_id) this.template = '';
            else this.template = this.templates.find(val => val.id == this.template_id).template;
            if (this.scope) this.scope.$applyAsync();
        }



		triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

		chooseApprover(approver) {
			this.approver = approver;
			this.approver_role_id = approver.roles[0].id;
		}
        // van chuyen
        set delivery_annex_discount(value) {
            this._delivery_annex_discount = value ? parseNumberString(value) : 0;
            if (this._delivery_annex_discount > this.contract_delivery_cost) this._delivery_annex_discount = this.contract_delivery_cost;
        }

        get delivery_annex_discount() {
            return this._delivery_annex_discount ? roundNumber(this._delivery_annex_discount).toLocaleString('en') : 0;
        }

        set delivery_after_annex_discount(value){
            this._delivery_after_annex_discount = value;
        }

        get delivery_after_annex_discount() {
            if (this.mode == 'show') return this._delivery_after_annex_discount;
            return this.contract_delivery_cost - (+this._delivery_annex_discount || 0);
        }

        set contract_delivery_cost(value) {
            this._contract_delivery_cost = value;
        }

        get contract_delivery_cost() {
            if (this.mode == 'show') return this._contract_delivery_cost || 0;
            return +this.contract?.contract_delivery_cost;
        }

        get allowDiscountDelivery(){
            return this.contract?.accounted_delivery_cost == 0 && this.contract_delivery_cost > 0;
        }


        get submit_data() {
            return {
				code: this.code,
				service_contract_id: (this.contract || {}).id,
				template_id: this.template_id,
				template: this.template,
				approver_id: (this.approver || {}).id,
				approver_role_id: this.approver_role_id,
				total_decrease: this.total_decrease,
                note: this.note,
                delivery_annex_discount: this._delivery_annex_discount,
                delivery_after_annex_discount: this.delivery_after_annex_discount,
                contract_delivery_cost: this.contract_delivery_cost,
				products: this.products.map(val => val.submit_data),
                items: this.items.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data)
            }
        }
    }
</script>
