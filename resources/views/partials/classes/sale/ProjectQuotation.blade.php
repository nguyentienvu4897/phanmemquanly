@include('partials.classes.sale.ProjectQuotationGroup')
@include('partials.classes.sale.ProjectQuotationTab')
@include('partials.classes.sale.ProjectQuotationCost')
<script>
    let quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(4));

    class ProjectQuotationMarketCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
            this.number = ['amount'];
        }

        get submit_data() {
            return {
                amount: this._amount || 0
            }
        }
    }

    class ProjectQuotation extends BaseClassWithFile {
        price_types = price_types;
        types = QUOTATION_TYPES;
        all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('kind_of', App\Model\Accounting\Cost::CHI_PHI_DICH_VU_KHAC)->get());
        all_costs = this.all_costs.map(val => ({...val, cost_id: val.id}));

        before(form) {
            this.no_set = [
                'delivery_place', 'delivery_place_id', 'products', 'groups',
                'total_cost', 'sale_invoice', 'cost_after_sale', 'total_extra_cost', 'cost_after_extra', 'cost_before_vat',
                'vat_cost', 'cost_after_vat', 'payed_cost', 'total_without_vat',
                'total_other_cost', 'delivery_cost_after_vat', 'total_cost_all', 'total_extra_price',
                'total_cost_all_after_discount', 'cost_for_commission', 'total_before_vat',
                'total_other_cost_before_discount', 'total_other_cost_value_discount', 'total_other_cost_value_extra',
                'total_other_cost_after_discount', 'total_other_cost_before_vat', 'total_other_cost_after_vat', 'total_extra_value',
                'total_other_cost_vat', 'delivery_cost_after_extra', 'delivery_cost_after_discount', 'total_discount_price', 'total_vat_cost',
                'total_market_costs', 'total_market_costs_percent'
            ];
            this.active_tab = 0;
            this.active_group = 0;
            this.price_type = 1;
            this.type = 1;
            this.customer = {};
            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
            this.templates = @json(\App\Model\Sale\QuotationTemplate::getForSelect());
            this.config = @json(App\Model\Common\Config::getConfig());
            this.quotation_terms = quotation_terms;
            this.tabs = [{}];
            this.extra_value_type = 1;
            this.number = ['input_extra_value', 'input_extra_value_revenue', 'delivery_cost', 'delivery_cost_extra'
            ];
            this.no_clear = ['no_set', 'no_clear', 'scope', 'mode',
               'department_main', 'departments_support'];
        }

        after(form) {
            this.delivery_vat_percent = 10;
            this.groups = form.groups;
            this.delivery_place = form.delivery_place;
            this.delivery_place_id = form.delivery_place_id;
            this.delivery_ward = form.delivery_ward;
            this.calculateProducts();
            if (!this.footer && this.quotation_terms.length) {
                this.quotation_term = this.quotation_terms[0].id
            }
            if (this.vat_extra_cost_percent == undefined) {
                this.vat_extra_cost_percent = this.config.tndn
            }

            if(this.market_costs.length === 0) {
                if (this.commission_cost) {
                    this.market_costs = [{amount: this.commission_cost}, {amount: 0}]
                } else {
                    this.market_costs = [{amount: 0}, {amount: 0}]
                }
            }
        }

        get date_of_entering() {
            if (this.min_warning_price_date) {
                let now = moment(new Date());
                let end = moment(this.min_warning_price_date);
                let duration = moment.duration(end.diff(now));
                let days = Math.ceil(duration.asDays());

                if(this.config.project_quotation_valid_days < days) return this.config.project_quotation_valid_days;

                return days;
            } else return this.config.project_quotation_valid_days;
        }

        set date_of_entering(value) {
            value = Number(value);
            if (value <= 0) this._date_of_entering = '';
            else this._date_of_entering = value;
        }

        get min_warning_price_date() {
            let result = null;
            this.tabs.forEach(function (tab) {
                tab.products.forEach(function (product) {
                    if (product.warning_price_date && (!result || product.warning_price_date < result)) result = product.warning_price_date;
                })
            })
            return result;
        }

        get price_type() {
            return this._price_type;
        }

        set price_type(value) {
            this._price_type = Number(value);
        }

        get price_name() {
            return (this.price_types.find(val => val.id == this._price_type) || {}).name
        }

        get customer() {
            return this._customer;
        }

        set customer(value) {
            this._customer = new Customer(value);
            this.contact = {};
            this.chooseDeliveryPlace({});
        }

        calculateProducts() {
            let groups = [];
            this.tabs.forEach(tab => {
                let exist = groups.find(val => val.vat_percent == tab.vat_percent);
                if (exist) exist.tabs.push(tab);
                else groups.push({
                    vat_percent: tab.vat_percent,
                    tabs: [tab],
                });
            })
            this.groups = groups;
            this.active_group = 0;
        }

        /**
         * Nhóm hàng hóa
         * @returns {*|[]|unknown[]|*[]}
         */
        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProjectQuotationTab(val, this))
        }

        addTab() {
            if (!this._tabs) this._tabs = [];
            this._tabs.push(new ProjectQuotationTab({}, this));
            this.active_tab = this.tabs.length - 1;
        }

        removeTab(index) {
            this._tabs.splice(index, 1);
            if (index > 0) this.active_tab -= 1;
            else this.active_tab = 0;
            this.calculateProducts();
        }

        addTmpProduct(product) {
            if (!this.tmp_products) this.tmp_products = [];
            this.tmp_products.push(product);
        }

        /**
         * Tổng hợp theo VAT
         * @returns {*|unknown[]|*[]}
         */
        get groups() {
            return this._groups || [];
        }

        set groups(value) {
            this._groups = (value || []).map(val => new ProjectQuotationGroup(val, this));
        }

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
                    if (p.parent.vat_percent != product.parent.vat_percent) return false;
                    if (p.price_with_extra != product.price_with_extra) return false;
                }
            }
            return true;
        }

        checkValidGroupProduct(product) {
            return !product.tab_products.find(val => !this.checkValidTabProduct(val));
        }

        chooseDeliveryPlace(place) {
            this.delivery_place_id = place.id;
            this.delivery_place = place.address;
            this.delivery_ward = place.ward_id;
        }

        checkValid() {
            for (let i = 0; i < this.tab_products.length; i++) {
                if (!this.checkValidTabProduct(this.tab_products[i])) return false;
            }
            return true;
        }

        /**
         * Dịch vụ đi kèm
         */
        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ProjectQuotationCost(val, this));
        }

        addRevenueCost() {
            if (!this._revenue_costs) this._revenue_costs = [];
            this._revenue_costs.push(new ProjectQuotationCost({revenue_calculation: true}, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        allocationExtraValueRevenue() {
            let total_qty_cost = this.revenue_costs.length;


            let total_value_after_discount = this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur.value_after_discount || 0);
            }, 0);

            if (this.extra_value_type_revenue == "1") {

                let each = roundNumber((Number(this._input_extra_value_revenue) / total_qty_cost) || 0, 0);
                return this.revenue_costs.forEach((cost) => {
                    cost._value_extra = each
                });
            } else {
                let each = (Number(this._input_extra_value_revenue) / total_value_after_discount) || 0;
                return this.revenue_costs.forEach((cost) => {
                    cost._value_extra = roundNumber(cost.value_after_discount * each, 0)
                });
            }

        }

        /**
         *
         * Chi phí khác
         */
        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ProjectQuotationCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new ProjectQuotationCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        allocationExtraValue() {
            let total_qty_cost = this.costs.length;


            let total_value_after_discount = this.costs.reduce((acc, cur) => {
                return acc + (cur.value_after_discount || 0);
            }, 0);

            if (this.extra_value_type == "1") {

                let each = roundNumber((Number(this._input_extra_value) / total_qty_cost) || 0, 0);
                return this.costs.forEach((cost) => {
                    cost._value_extra = each
                });
            } else {
                let each = (Number(this._input_extra_value) / total_value_after_discount) || 0;
                return this.costs.forEach((cost) => {
                    cost._value_extra = roundNumber(cost.value_after_discount * each, 0)
                });
            }

        }

        /**
         * Thông tin tổng hợp
         */

        /**
         * Hàng hóa
         */
        get total_cost() {
            return this.groups.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0)
        }

        get total_extra_cost() {
            return this.groups.reduce((acc, cur) => {
                return acc + cur.total_extra_cost;
            }, 0)
        }

        get cost_after_extra() {
            return this.total_cost + this.total_extra_cost;
        }

        get sale_invoice() {
            return this.groups.reduce((acc, cur) => {
                return acc + cur.sale_invoice;
            }, 0)
        }

        get product_discount_percent()
        {
            return this.sale_invoice / this.cost_after_extra * 100;
        }

        get cost_after_sale() {
            return this.cost_after_extra - this.sale_invoice;
        }

        get cost_before_vat() {
            return this.cost_after_sale;
        }

        get vat_cost() {
            return roundNumber(this.groups.reduce((acc, cur) => {
                return acc + cur.vat_cost;
            }, 0))
        }

        get cost_after_vat() {
            return roundNumber(this.cost_before_vat + this.vat_cost, 0)
        }

        /**
         * Dịch vụ đi kèm
         */
        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + cur._price;
            }, 0)
        }

        get total_revenue_cost_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur._value_extra || 0);
            }, 0)
        }

        get total_revenue_cost_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur._value_discount || 0);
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
                return acc + cur._price;
            }, 0)
        }

        get total_other_cost_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur._value_extra || 0);
            }, 0)
        }

        get total_other_cost_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur._value_discount || 0);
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

        /**
         * Dịch vụ đi kèm + chi phí khác
         */
        get total_service_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0) + this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._price || 0);
            }, 0)
        }

        get total_service_cost_value_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0) + this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_extra || 0);
            }, 0)
        }

        get total_service_cost_value_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0) + this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value_discount || 0);
            }, 0)
        }

        get total_service_cost_after_discount() {
            return roundNumber(this.total_other_cost + this.total_other_cost_value_extra - this.total_other_cost_value_discount, 0);
        }

        get total_service_cost_before_vat() {
            return this.total_other_cost_after_discount;
        }

        get total_service_cost_vat() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0);
            }, 0) + this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0);
            }, 0)
        }

        get total_service_cost_after_vat() {
            return this.total_other_cost_before_vat + this.total_other_cost_vat;
        }

        /**
         * Vận chuyển
         */

        get delivery_cost_after_discount() {
            return Number(this._delivery_cost || 0) + Number(this._delivery_cost_extra || 0) - Number(this.delivery_cost_discount)
        }

        get delivery_cost_after_vat() {
            return this.delivery_cost_after_discount + Number(this.delivery_vat_cost || 0);
        }

        /**
         * Tổng hợp
         */
        get total_cost_all() {
            return this.total_cost + this.total_service_cost + Number(this._delivery_cost || 0)
        }

        get total_extra_price() {
            return roundNumber(this.total_extra_cost + this.total_service_cost_value_extra + Number(this._delivery_cost_extra || 0), 0)
        }

        get total_discount_price() {
            return roundNumber(this.sale_invoice + this.total_service_cost_value_discount  + Number(this.delivery_cost_discount || 0), 0);
        }

        get total_cost_all_after_discount() {
            return this.total_cost_all + this.total_extra_price - this.total_discount_price;
        }

        get cost_for_commission() {
            return this.cost_before_vat + this.total_revenue_cost_after_discount;
        }

        get total_before_vat() {
            return this.cost_before_vat + this.total_service_cost_before_vat + this.delivery_cost_after_discount;
        }

        get total_vat_cost() {
            return roundNumber(this.vat_cost + this.total_service_cost_vat + Number(this.delivery_vat_cost || 0), 0);
        }

        get amount_after_vat() {
            return this.total_cost_all_after_discount + this.total_vat_cost;
        }

        get payed_cost() {
            return this.amount_after_vat + Number(this.vat_extra_cost || 0);
        }

        get quotation_term() {
            return this._quotation_term;
        }

        get total_qty_product () {
            return this.groups.reduce((acc, cur) => {
                return acc + cur.sum_qty;
            }, 0)
        }

        set quotation_term(value) {
            if (value == this._quotation_term) return this._quotation_term = value;
            let tmp = this._quotation_term;
            this._quotation_term = value;
            if (!value) return;
            if (!this.footer) {
                this.setFooter();
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn thay đổi mẫu điều khoản, thông tin điều khoản báo giá sẽ bị thay đổi!",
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
                        self.setFooter();
                    } else {
                        self._quotation_term = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                        }
                    }
                })
            }
        }

        setFooter() {
            this.footer = (this.quotation_terms.find(val => val.id == this.quotation_term) || {}).content;
            if (this.scope) this.scope.$applyAsync();
        }

        /**
         * Thưởng NVKD
         */

        set market_costs(value) {
            this._market_costs = (value || []).map(val => new ProjectQuotationMarketCost(val, this))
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
            this.market_costs.push(new ProjectQuotationMarketCost({amount: 0}, this))
        }

        get submit_data() {
            this.calculateProducts();
            let data = {
                is_template: this.is_template,
                quotation_type: this.quotation_type,
                template_quotation_name: this.template_quotation_name,
                type: this.type,
                price_type: this.price_type,
                code: this.code,
                has_invoice: this.has_invoice || false,
                date_of_entering: this.date_of_entering,
                approver_id: (this.approver || {}).id || null,
                customer_id: this.customer.id,
                customer_name: this.customer.fullname,
                customer_type: this.customer.customer_type,
                customer_mobile: this.customer.mobile,
                customer_address: this.customer.address || this.customer_address,
                customer_email: this.customer.email,
                gara_name: this.customer.gara_name,
                customer_contact_id: this.contact ? this.contact.id : null,
                customer_contact_name: this.contact ? this.contact.fullname : null,
                customer_contact_phone: this.contact ? this.contact.phones : null,
                note: this.note,
                footer: this.footer,
                delivery_place_id: this.delivery_place_id,
                delivery_place: this.delivery_place,
                delivery_ward: this.delivery_ward,

                total_cost: this.total_cost || 0,
                total_extra_cost: this.total_extra_cost || 0,
                sale_invoice: this.sale_invoice || 0,
                cost_after_sale: this.cost_after_sale || 0,
                cost_before_vat: this.cost_before_vat || 0,
                vat_cost: this.vat_cost || 0,
                cost_after_vat: this.cost_after_vat || 0,

                total_other_cost: this.total_service_cost || 0,
                total_other_cost_value_extra: this.total_service_cost_value_extra || 0,
                total_other_cost_value_discount: this.total_service_cost_value_discount || 0,
                total_other_cost_after_discount: this.total_service_cost_after_discount || 0,
                total_other_cost_before_vat: this.total_service_cost_before_vat || 0,
                total_other_cost_vat: this.total_service_cost_vat || 0,
                total_other_cost_after_vat: this.total_service_cost_after_vat || 0,

                delivery_cost: this._delivery_cost || 0,
                delivery_cost_extra: this._delivery_cost_extra || 0,
                delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
                delivery_cost_discount: this.delivery_cost_discount || 0,
                delivery_cost_after_discount: this.delivery_cost_after_discount || 0,
                delivery_vat_percent: this.delivery_vat_percent || 0,
                delivery_vat_cost: this.delivery_vat_cost || 0,
                delivery_cost_after_vat: this.delivery_cost_after_vat || 0,

                total_cost_all: this.total_cost_all || 0,
                total_extra_price: this.total_extra_price || 0,
                total_discount_price: this.total_discount_price || 0,
                total_cost_all_after_discount: this.total_cost_all_after_discount || 0,
                vat_extra_cost_percent: this.vat_extra_cost_percent || 0,
                vat_extra_cost: this.vat_extra_cost || 0,
                commission_cost_percent: this.total_market_costs_percent || 0,
                cost_for_commission: this.cost_for_commission || 0,
                commission_cost: this.total_market_costs || 0,
                market_costs: this.market_costs.map(val => val.submit_data),
                total_before_vat: this.total_before_vat || 0,
                total_vat_cost: this.total_vat_cost || 0,
                payed_cost: this.payed_cost || 0,

                delete_template_attachments: this.delete_template_attachments,
                project_quotation_template_id: this.project_quotation_template_id,

                groups: this.groups.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),

                department_main: this.department_main,
                departments_support: this.departments_support,
            }
            data = jsonToFormData(data);
            if (this.addition_template_attachments) {
                this.addition_template_attachments.forEach((a, ia) => {
                    if (a.submit_data) data.append(`template_attachments[${ia}]`, a.submit_data);
                })
            }
            return data;
        }
    }

</script>
