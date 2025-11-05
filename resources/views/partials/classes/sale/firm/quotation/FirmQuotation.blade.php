@include('partials.classes.sale.firm.quotation.FirmQuotationGroup')
@include('partials.classes.sale.firm.quotation.FirmQuotationTab')
@include('partials.classes.sale.firm.quotation.FirmQuotationCost')

@include('partials.classes.sale.firm.quotation.FirmQuotationComboGroupOptionProduct')
@include('partials.classes.sale.firm.quotation.FirmQuotationComboGroupOption')
@include('partials.classes.sale.firm.quotation.FirmQuotationComboGroup')
@include('partials.classes.sale.firm.quotation.FirmQuotationComboProduct')
@include('partials.classes.sale.firm.quotation.FirmQuotationCategory')
@include('partials.classes.sale.firm.quotation.FirmQuotationCombo')
<script>
    let quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(4));

    class FirmQuotation extends BaseClassWithFile {
        all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('kind_of', App\Model\Accounting\Cost::CHI_PHI_DICH_VU_KHAC)->get());
        all_costs = this.all_costs.map(val => ({...val, cost_id: val.id}));

        before(form) {
            this.no_set = [];
            this.active_tab = 0;
            this.active_group = 0;
            this.price_type = 1;
            this.customer = {};
            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByAllCompany());
            this.warehouseGroupDefault = @json(\App\Model\Warehouse\WarehouseGroup::getGroupDefault());
            this.templates = @json(\App\Model\Sale\QuotationTemplate::getForSelect());
            this.quotation_templates = @json(\App\Model\Sale\ProjectQuotation::getTemplateQuotationForSelect());
            this.config = @json(App\Model\Common\Config::getConfig());
            this.quotation_terms = quotation_terms;
            this.tabs = [{}];
            this.extra_value_type = 1;
            this.number = ['delivery_cost'];
            this.no_clear = ['no_set', 'no_clear', 'scope', 'mode'];
            this.no_set = [
                'total_product_cost', 'total_product_vat', 'total_product_after_vat',
                'total_revenue_cost', 'total_revenue_vat', 'total_revenue_after_vat',
                'total_other_cost', 'total_other_vat', 'total_other_after_vat',
                'delivery_after_vat',
                'total_cost', 'total_vat', 'total_after_vat', 'combo_campaigns', 'gifts'
            ]

            if (this.warehouseGroupDefault) this.stock_query_2 = this.warehouseGroupDefault.id;
        }

        after(form) {
            this.delivery_vat_percent = 0;
            this.groups = form.groups;
            this.delivery_place = form.delivery_place;
            this.delivery_place_id = form.delivery_place_id;
            this.delivery_ward = form.delivery_ward;
            this.revenue_cost_vat_percent = this.revenue_costs[0]?.vat_percent
            this.other_cost_vat_percent = this.costs[0]?.vat_percent
            this.calculateProducts();
            if (!this.footer && this.quotation_terms.length) {
                this.quotation_term = this.quotation_terms[0].id
            }
            this.province_id = this.delivery_place_root?.province_id;
            this.district_id = this.delivery_place_root?.district_id;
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
            // this.chooseDeliveryPlace();
        }

        calculateProducts() {
            let groups = [];
            this.tabs.forEach(tab => {
                if(tab.products.length) {
                    let exist = groups.find(val => val.vat_percent == tab.vat_percent);
                    if (exist) exist.tabs.push(tab);
                    else groups.push({
                        vat_percent: tab.vat_percent,
                        tabs: [tab],
                    });
                    let products = tab.products;
                    products.forEach(p => p.vat_percent = tab.vat_percent)
                }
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
            this._tabs = (value || []).map(val => new FirmQuotationTab(val, this))
        }

        addTab() {
            if (!this._tabs) this._tabs = [];
            this._tabs.push(new FirmQuotationTab({}, this));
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
            this._groups = (value || []).map(val => new FirmQuotationGroup(val, this));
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
                    if (parseFloat(p.vat_percent) != parseFloat(product.vat_percent)) return false;
                }
            }
            return true;
        }

        checkValidGroupProduct(product) {
            return !product.tab_products.find(val => !this.checkValidTabProduct(val));
        }

        chooseDeliveryPlace(place) {
            let delivery_place = this.customer.delivery_places.find(val=> val.id == place);
            this.delivery_place_id = place;
            this.delivery_place = delivery_place.address;
            this.delivery_ward = delivery_place.ward_id;
            this.province_id = delivery_place.province?.id;
            this.district_id = delivery_place.district?.id;

            // this.delivery_place_id = place.id;
            // this.delivery_place = place.address;
            // this.delivery_ward = place.ward_id;
            // this.province_id = place.province?.id;
            // this.district_id = place.district?.id;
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
            this._revenue_costs = (value || []).map(val => new FirmQuotationCost(val, this));
        }

        addRevenueCost() {
            if (!this._revenue_costs) this._revenue_costs = [];
            this._revenue_costs.push(new FirmQuotationCost({revenue_calculation: true, vat_percent: this.revenue_cost_vat_percent}, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        onChangeRevenueCostVatPercent() {
            this.revenue_costs.forEach(c => c.vat_percent = this.revenue_cost_vat_percent)
        }

        /**
         *
         * Chi phí khác
         */
        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new FirmQuotationCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new FirmQuotationCost({vat_percent: this.other_cost_vat_percent}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        onChangeOtherCostVatPercent() {
            this.costs.forEach(c => c.vat_percent = this.other_cost_vat_percent)
        }

        /**
         * Thông tin tổng hợp
         */

        /**
         * Hàng hóa
         */
        get total_product_cost() {
            return this.groups.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0)
        }

        get total_product_vat() {
            return roundNumber(this.groups.reduce((acc, cur) => {
                return acc + cur.vat_cost;
            }, 0))
        }

        get total_product_after_vat() {
            return this.total_product_cost + this.total_product_vat
        }

        /**
         * Dịch vụ đi kèm
         */
        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + cur._price;
            }, 0)
        }

        get total_revenue_vat() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_revenue_after_vat() {
            return this.total_revenue_cost + this.total_revenue_vat
        }

        /**
         * Chi phí
         */
        get total_other_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur._price;
            }, 0)
        }

        get total_other_vat() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_other_after_vat() {
            return this.total_other_cost + this.total_other_vat
        }

        /**
         * Vận chuyển
         */

        get delivery_after_vat() {
            return Number(this._delivery_cost || 0) + Number(this.delivery_vat || 0);
        }

        /**
         * Tổng hợp
         */
        get total_cost() {
            return this.total_product_cost + this.total_revenue_cost + this.total_other_cost + Number(this._delivery_cost || 0)
        }

        get total_vat() {
            return roundNumber(Number(this.total_product_vat) + Number(this.total_revenue_vat) + Number(this.total_other_vat) + Number(this.delivery_vat), 0);
        }

        get total_after_vat() {
            return this.total_cost + this.total_vat;
        }

        get quotation_term() {
            return this._quotation_term;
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

        // ngày hiệu lực báo giá
        get date_of_entering() {
            if (this.mode == 'show') return this._date_of_entering;
            if (this.min_warning_price_date) {
                let now = moment(new Date());
                let end = moment(this.min_warning_price_date);
                let duration = moment.duration(end.diff(now));
                let days = Math.ceil(duration.asDays());

                if(this.config.quotation_valid_days < days) return this.config.quotation_valid_days;

                return days;
            } else return this.config.quotation_valid_days;
        }

        set date_of_entering(value) {
            this._date_of_entering = Number(value);
        }

        get min_warning_price_date() {
            let result = null;
            this.tabs.forEach(tab => {
                tab.products.forEach(p => {
                    if (p.warning_price_date && (!result || p.warning_price_date < result)) result = p.warning_price_date;
                })
            })
            return result;
        }

        // Khuyen mai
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
                const tab1 = new FirmQuotationTab({combo_campaign_id: combo.id, name: `Hàng mua theo ${combo.code}`, products: products}, parent);
                const tab2 = new FirmQuotationTab({combo_campaign_id: combo.id, tab_combo_product: true, name: `Khuyến mại ${combo.code}`}, parent);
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
                const tab2 = new FirmQuotationTab({combo_campaign_id: combo.id, tab_combo_product: true, name: `Khuyến mại ${combo.name}`}, parent);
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
                if(this._combo_categories[i].id == category.id) {
                    exist = true;
                }
            }
            if(!exist) {
                // const addCampaign = {...campaign}
                // if(addCampaign.products) {
                //     for(let i = 0; i < addCampaign.products.length; i++) {
                //         addCampaign.products[i].qty = 0;
                //     }
                // }
                this._combo_categories.push(new FirmQuotationCategory(category, this));
            }
        }

        get combo_categories() {
            return this._combo_categories || [];
        }
        set combo_categories(value) {
            this._combo_categories = (value || []).map(val => new FirmQuotationCategory(val, this));
            this.calculateCombo();
        }

        // addComboCampaign(campaign) {
        //     if (!this._combo_campaigns) this._combo_campaigns = [];
        //     let exist = false
        //     for(let i = 0; i < this._combo_campaigns.length; i++) {
        //         if(this._combo_campaigns[i].id == campaign.id) {
        //             exist = true;
        //         }
        //     }
        //     if(!exist) {
        //         const addCampaign = {...campaign}
        //         if(addCampaign.products) {
        //             for(let i = 0; i < addCampaign.products.length; i++) {
        //                 addCampaign.products[i].qty = 0;
        //             }
        //         }
        //         this._combo_campaigns.push(new FirmQuotationCombo(addCampaign, this));
        //         this.calculateCombo();
        //     }
        // }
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

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            this.calculateProducts();
            let data = {
                customer_type: (this.customer.customer_type === 'Cá nhân' || parseInt(this.customer.customer_type) === 1) ? 1 : 2,
                customer_id: this.customer.id,
                customer_name: this.customer.fullname,
                customer_mobile: this.customer.mobile,
                customer_address: this.customer.address || this.customer_address,
                customer_email: this.customer.email,
                gara_name: this.customer.gara_name,
                customer_contact_id: this.contact ? this.contact.id : null,
                customer_contact_name: this.contact ? this.contact.fullname : null,
                customer_contact_phone: this.contact ? this.contact.phones : null,
                price_type: this.price_type,
                delivery_place_id: this.delivery_place_id,
                delivery_place: this.delivery_place,
                delivery_ward: this.delivery_ward,
                footer: this.footer,

                total_product_cost: this.total_product_cost || 0,
                total_product_vat: this.total_product_vat || 0,
                total_product_after_vat: this.total_product_after_vat || 0,

                total_revenue_cost: this.total_revenue_cost || 0,
                total_revenue_vat: this.total_revenue_vat || 0,
                total_revenue_after_vat: this.total_revenue_after_vat || 0,

                total_other_cost: this.total_other_cost || 0,
                total_other_vat: this.total_other_vat || 0,
                total_other_after_vat: this.total_other_after_vat || 0,

                delivery_cost: this._delivery_cost || 0,
                delivery_vat_percent: this.delivery_vat_percent,
                delivery_vat: this.delivery_vat || 0,
                delivery_after_vat: this.delivery_after_vat || 0,

                total_cost: this.total_cost || 0,
                total_vat: this.total_vat || 0,
                total_after_vat: this.total_after_vat || 0,

                groups: this.groups.length ? JSON.stringify(this.groups.map(val => val.submit_data)) : null,
                tabs: this.tabs.length ? JSON.stringify(this.tabs.map(val => val.submit_data)) : null,
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),

                date_of_entering: this.date_of_entering,
                customer_demands: this.customer_demands || null,
                note: this.note,
                combo_categories: this.combo_categories.map(val => val.submit_data),
                firm_quotation_promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                }))
            }

            return jsonToFormData(data);
        }
    }

</script>
