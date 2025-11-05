@include('partials.classes.sale.QuotationCost')
<script>

    let quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(@$quotation_type == 'cost-fix' ? 7 : 1 ));
    class Quotation {
        constructor(quotation, mode = 'edit', scope = null) {
			this.no_set = ['total_cost', 'vat_cost', 'payed_cost', 'cost_before_vat', 'total_cost_before_liquidation', 'total_liquidation_sale'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
			this.warehouseGroupDefault = @json(\App\Model\Warehouse\WarehouseGroup::getGroupDefault());
			this.templates = @json(\App\Model\Sale\QuotationTemplate::getForSelect());
			this.config = @json(\App\Model\Common\Config::getConfig());
            this.quotation_terms = quotation_terms;
            this.quotation_term = '';
            this.mode = mode;
            this.scope = scope;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (this.warehouseGroupDefault) this.stock_query = this.warehouseGroupDefault.id;

            if (quotation) {
                for (let key in quotation) {
                    if (!this.no_set.includes(key)) this[key] = quotation[key];
                }
                this.parent = quotation.parent ? quotation.parent : {};
                this.price_type = quotation.price_type;
                this.code = quotation.code;
                this.date_of_entering = quotation.date_of_entering;
                this.customer = quotation.customer ? quotation.customer : {};
                this.customer_address = quotation.customer_address;
                this.customer.address = this.customer_address;
                this.contact = quotation.contact;
                this.vat_percent = quotation.vat_percent || 0;
                this.footer = quotation.footer;
                this.note = quotation.note;
                this.price_type = quotation.price_type || 1;
                this.quotation_products = quotation.products;
                this.approve_comment = quotation.approve_comment;
                this.delivery_place = quotation.delivery_place;
                this.delivery_place_id = quotation.delivery_place_id;
                this.delivery_ward = quotation.delivery_ward;
                this.approver = quotation.approver ? quotation.approver : {};
                this.type = quotation.type || 1;
                this.calculatePromo();

                this.province_id = this.delivery_place_root?.province_id;
                this.district_id = this.delivery_place_root?.district_id;
            }
            if (!this.footer && this.quotation_terms.length) {
                this.quotation_term = this.quotation_terms[0].id
            }
        }

        get attachments() {
            return this._attachments || [];
        }

        set attachments(value) {
            this._attachments = value;
        }

        get price_type() {
            return this._price_type;
        }

        set price_type(value) {
            this._price_type = Number(value);
        }

        get price_name() {
            return (price_types.find(val => val.id == this._price_type) || {}).name
        }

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
			this.quotation_products.forEach(p => {
				if (p.warning_price_date && (!result || p.warning_price_date < result)) result = p.warning_price_date;
			})
			return result;
		}

        get total_cost() {
            let total_product = this.quotation_products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
            return roundNumber(total_product, 0);
        }

        get cost_with_delivery() {
            return this.total_cost + (this._delivery_cost || 0);
        }

		get cost_before_vat() {
			return roundNumber(this.cost_with_delivery + this.total_revenue_cost + this.sum_cost, 0);
		}

        get vat_percent() {
            return this._vat_percent ? this._vat_percent : 0;
        }
        set vat_percent(value) {
            this._vat_percent = value;
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return roundNumber(this.cost_before_vat * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.cost_before_vat + this.vat_cost, 0);
        }

        get delivery_cost() {
            return this._delivery_cost ? this._delivery_cost.toLocaleString('en') : '';
        }
        set delivery_cost(value) {
            this._delivery_cost = parseNumberString(value);
        }

        get customer() {
            return this._customer;
        }
        set customer(value) {
            this._customer = new Customer(value);
            this.contact = {};
            this.chooseDeliveryPlace({});
            if (this.quotation_products) this.quotation_products.forEach(val => val.promo_campaign = null);
        }

        get submit_data() {
            return {
                type: this.type,
                price_type: this.price_type,
                code: this.code,
                date_of_entering: this.date_of_entering,
                approver_id: this.approver.id,
                customer_id: this.customer.id,
                customer_name: this.customer.fullname,
                customer_type: this.customer.customer_type,
                customer_mobile: this.customer.mobile,
                customer_address: this.customer.address,
                customer_email: this.customer.email,
                gara_name: this.customer.gara_name,
                customer_contact_id: this.contact ? this.contact.id : null,
                customer_contact_name: this.contact ? this.contact.fullname : null,
                customer_contact_phone: this.contact ? this.contact.phones : null,
                note: this.note,
                total_cost: this.total_cost,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                footer: this.footer,
                parent_id: this.parent.id,
                delivery_place_id: this.delivery_place_id,
                delivery_place: this.delivery_place,
                delivery_ward: this.delivery_ward,
                delivery_cost: this._delivery_cost,
                quotation_attachment_ids: this.attachments.map(quotation_attachment => quotation_attachment.id),
                quotation_products: this.quotation_products.map(product => product.submit_data),
				costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data)
            }
        }

        get quotation_products() {
            return this._quotation_products || [];
        }

        set quotation_products(value) {
            this._quotation_products = (value || []).map(val => new QuotationProduct(val, this));
        }

        addProduct(product, qty = 1) {
            let exist = false;
            for (let i = 0; i < this.quotation_products.length; i++) {
                if (this.quotation_products[i].product_id == product.id) {
                    this.quotation_products[i]._quantity += qty;
                    exist = true;
                    break;
                }
            }
            if (!exist) {
                product.unit_id = product.units[0].unit_id;
                product.qty = qty;
                let new_product = new QuotationProduct(product, this);
                this.quotation_products.push(new_product);
            }
        }

        removeProduct(index) {
            this.quotation_products.splice(index, 1);
        }

        addTmpProduct(product) {
            product.unit_id = product.units[0].unit_id;
            let new_product = new QuotationProduct(product, this, 'tmp_product');
            this.quotation_products.push(new_product);
        }

        removeParent() {
            this.parent = {};
        }

        chooseDeliveryPlace(place) {
            this.delivery_place_id = place.id;
            this.delivery_place = place.address;
            this.delivery_ward = place.ward_id;
            this.province_id = place.province?.id;
            this.district_id = place.district?.id;
        }

        updateInStock(products) {
            this.quotation_products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id);
                if (product) {
                    val.in_stock = product.in_stock;
                    val.prepick_qty = product.prepick_qty;
                } else {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                }
            })
        }

        updateJoinStock(products) {
            this.quotation_products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id);
                if (product) {
                    val.join_qty = product.join_qty;
                } else {
                    val.join_qty = 0;
                }
            })
        }

        updatePromo(data) {
            this.quotation_products.forEach(val => {
                val.has_promo_campaign = data[val.product_id];
            })
        }

        calculatePromo() {
            let all = this.quotation_products.reduce((acc, cur) => {
                return [...acc, ...cur.calculated_promo.map(val => val.selected)];
            }, []).filter(val => val);
            let result = [];
            all.forEach(val => {
                let exist = result.find(el => el.product_id == val.product_id && el.unit_id == val.unit_id);
                if (exist) exist.qty += val.qty;
                else result.push({...val})
            })
            this.all_promos = result;
        }

        get promo_to_check_stock() {
            let campaigns = this.quotation_products.map(val => val.promo_campaign).filter(val => val);
            let products = campaigns.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, []);
            let checkpoints = products.reduce((acc, cur) => {
                return [...acc, ...cur.checkpoints];
            }, []);
            let groups = checkpoints.reduce((acc, cur) => {
                return [...acc, ...cur.groups];
            }, []);
            let options = groups.reduce((acc, cur) => {
                return [...acc, ...cur.options];
            }, []);

            return options;
        }

        updatePromoStock(data) {
            this.promo_to_check_stock.forEach(val => {
                let exist = data.find(el => el.product_id == val.product_id && el.unit_id == val.unit_id);
                if (exist) val.in_stock = exist.in_stock;
            })
            this.quotation_products.forEach(product => {
                product.setPromo();
            })
        }

        useQuotationTemplate(data) {
            this.quotation_products = data.products;
            this._attachments = data.attachments;
        }

		get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0);
        }

		get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new QuotationCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new QuotationCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new QuotationCost(val, this));
        }

        addRevenueCost() {
            if (!this._revenue_costs) this._revenue_costs = [];
            this._revenue_costs.push(new QuotationCost({revenue_calculation: true}, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0);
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
            let content = (this.quotation_terms.find(val => val.id == this.quotation_term) || {}).content;
            let contentReplace = '';
            if(parseNumberString(this.delivery_cost) > 0 ){
                contentReplace = content.replace('chưa bao gồm', 'đã bao gồm');
            } else {
                contentReplace = content;
            }

            this.footer = contentReplace;
            if (this.scope) this.scope.$applyAsync();
        }

    }
</script>
