@include('partials.classes.sale.firm.contract.FirmContractAnnexProduct')
@include('partials.classes.sale.firm.contract.FirmContractAnnexCost')
<script>
    class FirmContractAnnex extends BaseClass {

        before(form) {
            this.provinces = @json($provinces);
            this.no_set = [
                'code', 'template_id',
                // hàng hóa
                'total_product_cost',
                'total_product_extra',
                'total_product_discount',
                'total_product_before_vat',
                'total_product_vat',
                'total_product_after_vat',
                // Dịch vụ đi kèm
                'total_revenue_cost',
                'total_revenue_extra',
                'total_revenue_discount',
                'total_revenue_before_vat',
                'total_revenue_vat',
                'total_revenue_after_vat',
                // Chi phí khác
                'total_other_cost',
                'total_other_extra',
                'total_other_discount',
                'total_other_before_vat',
                'total_other_vat',
                'total_other_after_vat',
                // Vận chuyển
                'delivery_before_vat',
                'delivery_vat',
                'delivery_after_vat',
                // tổng hợp
                'total_cost',
                'total_extra',
                'total_discount',
                'total_before_vat',
                'total_vat',
                'total_after_vat'
            ];
        }

        after(form) {
            this._template_id = form.template_id;
            this.code = form.code;
        }

        get isPrincipleOrder()
        {
            return this.type == 8 || this.type == 10;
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
            if (value && !this.code) this.code = value.code + "-PL";
            if (this.parent_contract && this.parent_contract.customer_type == 1) {
                this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getPersonalDecreaseContractAnnexTemplates())->get());
            } else {
                this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getOrganizationDecreaseContractAnnexTemplates())->get())
            }
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new FirmContractAnnexProduct(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            let products = this.parent_contract.final_products.filter(val => val.product_id == product.product_id);
            products.forEach(p => {
                let exist = this._products.find(val => val.product_id == p.product_id && val.root_firm_contract_tab_id == p.root_firm_contract_tab_id);
                if (exist) exist.quantity ++;
                else {
                    p.avatar = product.avatar
                    p.quantity = p.contract_quantity;
                    this._products.push(new FirmContractAnnexProduct(p, this))
                };
            })
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        // dịch vụ dinh kem
        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new FirmContractAnnexCost({...val, is_revenue_cost: true}, this));
        }

        addRevenueCost(revenue_cost) {
            if (!this._revenue_costs) this._revenue_costs = [];
            let cost = this.parent_contract.revenue_costs.find(val => val.cost_id == revenue_cost.cost_id);
            let exist = this._revenue_costs.find(val => val.cost_id == cost.cost_id);
            if (!exist)
                this._revenue_costs.push(new FirmContractAnnexCost(cost, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        // chi phí khác
        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new FirmContractAnnexCost(val, this));
        }

        addCost(cost) {
            if (!this._costs) this._costs = [];
            let c = this.parent_contract.costs.find(val => val.cost_id == cost.cost_id);
            let exist = this._costs.find(val => val.cost_id == c.cost_id);
            if (!exist)
                this._costs.push(new FirmContractAnnexCost(c, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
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

        /**
         *  Hàng hóa
         */
        get total_product_cost() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + Number(cur.total_cost || 0);
            }, 0);
        }

        get total_product_extra() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + Number(cur.total_extra || 0);
            }, 0);
        }

        get total_product_discount() {
            let percent = 0;
            if ((Number(this.parent_contract.total_product_cost || 0) + Number(this.parent_contract.total_product_extra || 0)) == 0) {
                percent = 0
            } else {
                percent = Number(this.parent_contract.total_product_discount) / (Number(this.parent_contract.total_product_cost || 0) + Number(this.parent_contract.total_product_extra || 0))
            }
            return Math.round(percent * (this.total_product_cost + this.total_product_extra));
        }

        get total_product_before_vat() {
            return this.total_product_cost + this.total_product_extra - this.total_product_discount;
        }

        get total_product_vat() {
            if (!this.products.length) return 0;
            return Math.round((this.products || []).reduce((acc, cur) => {
                return acc + (cur._quantity * Number(cur.allocated_price || 0) * Number(cur.vat_percent || 0) / 100);
            }, 0));
        }

        get total_product_after_vat() {
            return this.total_product_before_vat + this.total_product_vat;
        }

        /**
         * Dịch vụ đi kèm
         */
        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0)
        }

        get total_revenue_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.value_extra || 0);
            }, 0)
        }

        get total_revenue_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.value_discount || 0);
            }, 0)
        }

        get total_revenue_discount_percent() {
            if ((this.total_revenue_cost + this.total_revenue_extra) == 0) {
                return 0;
            } else {
                return this.total_revenue_discount / (this.total_revenue_cost + this.total_revenue_extra) * 100;
            }
        }

        get total_revenue_before_vat() {
            return this.total_revenue_cost + this.total_revenue_extra - this.total_revenue_discount
        }

        get total_revenue_vat() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost || 0);
            }, 0)
        }

        get total_revenue_after_vat() {
            return this.total_revenue_before_vat + this.total_revenue_vat
        }

        /**
         * Chi phí
         */
        get total_other_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0)
        }

        get total_other_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.value_extra || 0);
            }, 0)
        }

        get total_other_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.value_discount || 0);
            }, 0)
        }

        get total_other_discount_percent() {
            if ((this.total_other_cost + this.total_other_extra) == 0) {
                return 0;
            } else {
                return this.total_other_discount / (this.total_other_cost + this.total_other_extra) * 100;
            }
        }

        get total_other_before_vat() {
            return this.total_other_cost + this.total_other_extra - this.total_other_discount
        }

        get total_other_vat() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost || 0);
            }, 0)
        }

        get total_other_after_vat() {
            return this.total_other_before_vat + this.total_other_vat
        }

        /**
         * Vận chuyển
         */
        get contract_delivery_cost()
        {
            if (this.mode === 'show' || this.mode === 'edit') return this._contract_delivery_cost;
            return this.parent_contract?.contract_delivery_cost || 0;
        }

        set contract_delivery_cost(value){
            this._contract_delivery_cost = value;
        }

        get allowDiscountDelivery() {
            if (this.mode === 'show') {
                return this._delivery_decrease_annex > 0;
            }
            return this.parent_contract?.accounted_delivery_cost == 0 && Number(this.contract_delivery_cost) > 0;
        }

        get delivery_decrease_annex() {
            return this._delivery_decrease_annex ? this._delivery_decrease_annex.toLocaleString('en') : 0;
        }

        set delivery_decrease_annex(value) {
            this._delivery_decrease_annex = value ? parseNumberString(value) : 0;
            if (this._delivery_decrease_annex > Number(this.contract_delivery_cost)) this._delivery_decrease_annex = Number(this.contract_delivery_cost);
        }

        get delivery_after_decrease_annex() {
            if (this.mode === 'show') return this._delivery_after_decrease_annex;

            console.log(this.contract_delivery_cost);

            return this.contract_delivery_cost - (this._delivery_decrease_annex || 0);
        }

        set delivery_after_decrease_annex(value){
            this._delivery_after_decrease_annex = value;
        }

        get delivery_cost() {
            if (this.mode === 'show') return this._delivery_cost || 0;
            return Number(this.contract_delivery_cost) ? Math.round((this._delivery_decrease_annex || 0) / this.contract_delivery_cost * Number(this.parent_contract.delivery_cost)) : 0
        }

        set delivery_cost(value) {
            this._delivery_cost = value;
        }

        get delivery_extra() {
            if (this.mode === 'show') return this._delivery_extra || 0;
            return Number(this.contract_delivery_cost) ? Math.round((this._delivery_decrease_annex || 0) / this.contract_delivery_cost * Number(this.parent_contract.delivery_extra)) : 0;
        }

        set delivery_extra(value) {
            this._delivery_extra = value;
        }

        get delivery_discount() {
            if (this.mode === 'show') return this._delivery_discount || 0;
            return Number(this.contract_delivery_cost) ? Math.round((this._delivery_decrease_annex || 0) / this.contract_delivery_cost * Number(this.parent_contract.delivery_discount)) :0;
        }

        set delivery_discount(value) {
            this._delivery_discount = value;
        }

        get delivery_before_vat() {
            return this._delivery_decrease_annex || 0
        }

        get delivery_vat() {
            return Math.round(this.delivery_before_vat * Number(this.parent_contract.delivery_vat_percent || 0) / 100)
        }

        get delivery_after_vat() {
            return this.delivery_before_vat + this.delivery_vat
        }

        /**
         * Tổng cộng
         */
        get total_cost() {
            return Number(this.total_product_cost) + Number(this.total_revenue_cost) + Number(this.total_other_cost) + Number(this.delivery_cost || 0)
        }

        get total_extra() {
            return Number(this.total_product_extra) + Number(this.total_revenue_extra) + Number(this.total_other_extra) + Number(this.delivery_extra || 0)
        }

        get total_discount() {
            return Number(this.total_product_discount) + Number(this.total_revenue_discount) + Number(this.total_other_discount) + Number(this.delivery_discount || 0);
        }

        get total_before_vat() {
            return this.total_cost + this.total_extra - this.total_discount
        }

        get total_vat() {
            return this.total_product_vat + this.total_revenue_vat + this.total_other_vat + this.delivery_vat;
        }

        get total_after_vat() {
            return this.total_before_vat + this.total_vat
        }

        /**
         * Thuế TNCN tạm tính
         */
        get vat_extra_cost_percent() {
            if (this.mode === 'show') return this._vat_extra_cost_percent || 0;
            return Number(this.parent_contract.vat_extra_cost_percent)
        }

        set vat_extra_cost_percent(value) {
            this._vat_extra_cost_percent = value;
        }

        // giảm giá phần điều chình tăng giá
        get adjustment_price_discount()
        {
            let products = (this.products || []).filter(p => p.total_extra);
            let revenue_costs = (this.revenue_costs || []).filter(c => c.value_extra);
            let costs = (this.costs || []).filter(c => c.value_extra);
            let totalDiscount = products.reduce((acc, p) => {
                let discount = p.quantity * (Number(p.price_with_extra) - Number(p.allocated_price))
                return acc + (p.total_extra * discount / (Number(p.total_cost) + Number(p.total_extra)))
            }, 0)

            totalDiscount += revenue_costs.reduce((acc, c) => {
                let discount = Number(c.value_discount || 0),
                    extra = Number(c.value_extra || 0);
                return acc + (extra * discount / (Number(c.price) + extra))
            }, 0)
            totalDiscount += costs.reduce((acc, c) => {
                let discount = Number(c.value_discount || 0),
                    extra = Number(c.value_extra || 0);
                return acc + (extra * discount / (Number(c.price) + extra))
            }, 0)
            const delivery_after_extra = Number(this.delivery_cost) + Number(this.delivery_extra);
            if (delivery_after_extra) {
                totalDiscount += Math.round(Number(this.delivery_extra) * Number(this.delivery_discount) / delivery_after_extra)
            }
            return Math.round(totalDiscount)
        }

        get adjustment_price_before_vat()
        {
            return this.total_extra - this.adjustment_price_discount
        }

        get vat_extra_cost() {
            if (this.mode === 'show') return this._vat_extra_cost || 0;
            return Math.round(this.vat_extra_cost_percent * this.adjustment_price_before_vat / 100);
        }

        set vat_extra_cost(value) {
            this._vat_extra_cost = value;
        }

        /**
         * Thưởng NVKD
         */

        get cost_for_commission() {
            return this.total_product_before_vat + this.total_revenue_before_vat
        }

        get total_market_costs() {
            if (this.mode === 'show') return this._total_market_costs || 0;
            return Math.round(this.cost_for_commission *
                (Number(this.parent_contract.total_market_costs) /
                    (Number(this.parent_contract.total_product_before_vat) + Number(this.parent_contract.total_revenue_before_vat))));
        }

        set total_market_costs(value) {
            this._total_market_costs = value;
        }

        get total_before_adjustment() {
            if (this.mode === 'show') return this._total_before_adjustment;
            if (!this.parent_contract) return 0;
            return Number(this.parent_contract.final_total_after_vat);
        }

        set total_before_adjustment(value) {
            this._total_before_adjustment = value;
        }

        get submit_data() {
            return {
                type: this.type,
                code: this.code,
                parent_contract_id: (this.parent_contract || {}).id,
                template_id: this.template_id,
                template: this.template,
                note: this.note,

                total_product_cost: this.total_product_cost,
                total_product_extra: this.total_product_extra,
                total_product_discount: this.total_product_discount,
                total_product_before_vat: this.total_product_before_vat,
                total_product_vat: this.total_product_vat,
                total_product_after_vat: this.total_product_after_vat,

                total_revenue_cost: this.total_revenue_cost,
                total_revenue_extra: this.total_revenue_extra,
                total_revenue_discount: this.total_revenue_discount,
                total_revenue_before_vat: this.total_revenue_before_vat,
                total_revenue_vat: this.total_revenue_vat,
                total_revenue_after_vat: this.total_revenue_after_vat,

                total_other_cost: this.total_other_cost,
                total_other_extra: this.total_other_extra,
                total_other_discount: this.total_other_discount,
                total_other_before_vat: this.total_other_before_vat,
                total_other_vat: this.total_other_vat,
                total_other_after_vat: this.total_other_after_vat,

                contract_delivery_cost: this.contract_delivery_cost,
                delivery_decrease_annex: this._delivery_decrease_annex,
                delivery_after_decrease_annex: this.delivery_after_decrease_annex || 0,
                delivery_cost: this.delivery_cost,
                delivery_extra: this.delivery_extra,
                delivery_discount: this.delivery_discount,
                delivery_before_vat: this.delivery_before_vat,
                delivery_vat: this.delivery_vat,
                delivery_after_vat: this.delivery_after_vat,

                total_cost: this.total_cost,
                total_extra: this.total_extra,
                total_discount: this.total_discount,
                total_before_vat: this.total_before_vat,
                total_vat: this.total_vat,
                total_after_vat: this.total_after_vat,

                vat_extra_cost_percent: this.vat_extra_cost_percent,
                vat_extra_cost: this.vat_extra_cost,
                total_market_costs: this.total_market_costs,
                total_before_adjustment: this.total_before_adjustment,

                products: this.products.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data)
            }
        }
    }
</script>
