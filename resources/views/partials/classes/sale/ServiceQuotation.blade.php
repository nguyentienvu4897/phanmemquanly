<script>
    var config = @json(\App\Model\Common\Config::getConfig());
    var default_footer = config ? config.service_quotation_footer : '';
    let quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(3));
    class ServiceQuotation {
        constructor(quotation, mode = 'edit', scope = null) {
            console.log(mode);
			this.no_set = ['product_price', 'work_price', 'sum_cost', 'total_price', 'vat_cost', 'payed_cost'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('kind_of', \App\Model\Accounting\Cost::CHI_PHI_DICH_VU_KHAC)->get());
			this.config = @json(\App\Model\Common\Config::getConfig());
            let company = @json(\Auth::user()->info->company);
            this.old_customer_discount_percent = company.old_customer_discount_percent;
            this.old_customer_discount_supplies_percent = company.old_customer_discount_supplies_percent;
            this.quotation_terms = quotation_terms;
            this.quotation_term = '';
            this.mode = mode;
            this.scope = scope;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (quotation) {
                for (let key in quotation) {
                    if (!this.no_set.includes(key)) this[key] = quotation[key];
                }
                this.price_type = quotation.price_type;
                this.date_of_entering = quotation.date_of_entering;
                this.customer = quotation.customer ? quotation.customer : {};
                this.customer_address = quotation.customer_address;
                this.customer.address = this.customer_address;
                this.contact = quotation.contact;
                this.footer = quotation.footer;
                this.price_type = quotation.price_type || 1;
                this.delivery_place = quotation.delivery_place;
                this.delivery_place_id = quotation.delivery_place_id;
                this.delivery_ward = quotation.delivery_ward;

                this.province_id = this.delivery_place_root?.province_id;
                this.district_id = this.delivery_place_root?.district_id;
            }
            if (!this.footer && this.quotation_terms.length) {
                this.quotation_term = this.quotation_terms[0].id
            }
        }

        get old_customer_discount_percent() {
            return Number(this._old_customer_discount_percent) || 0;
        }

        set old_customer_discount_percent(value) {
            this._old_customer_discount_percent = value;
        }

        get old_customer_discount_supplies_percent() {
            return Number(this._old_customer_discount_supplies_percent) || 0;
        }

        set old_customer_discount_supplies_percent(value) {
            this._old_customer_discount_supplies_percent = value;
        }

        get status() {
            return this._status || 0;
        }

        set status(value) {
            this._status = value;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get price_type() {
            return this._price_type;
        }

        set price_type(value) {
            this._price_type = Number(value);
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
			this.items.forEach(i => {
				i.products.forEach(p => {
					if (p.warning_price_date && (!result || p.warning_price_date < result)) result = p.warning_price_date;
				})
			})

            this.quotation_products.forEach(p => {
                if (p.warning_price_date && (!result || p.warning_price_date < result)) result = p.warning_price_date;
            })

			return result;
		}

        get product_price() {
            let product_price = this.products.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);

            let quotation_product_price = this.quotation_products.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
            return roundNumber(product_price + quotation_product_price, 0);
        }

        get work_price() {
            let work_price = this.items.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0);
            return roundNumber(work_price, 0);
        }

        get total_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0);
        }

        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0);
        }

        get sum_cost() {
            return this.total_cost + this.total_revenue_cost;
        }

        get total_price() {
            return roundNumber(this.product_price + this.work_price + this.sum_cost + parseNumberString(this.delivery_cost), 0);
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            value = Number(value);
            if (value > 99) value = 99;
            this._vat_percent = value;
        }

        get vat_cost() {
            return roundNumber(this.total_price * this.vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.total_price + this.vat_cost, 0);
        }

        get price_name() {
            return getNamePrice(this.price_type);
        }

        get customer() {
            return this._customer;
        }
        set customer(value) {
            this._customer = new Customer(value);
            this.contact = {};
            this.chooseDeliveryPlace({});
        }

        get delivery_cost() {
            return this._delivery_cost ? this._delivery_cost.toLocaleString('en') : '';
        }

        set delivery_cost(value) {
            this._delivery_cost = parseNumberString(value);
        }

        get submit_data() {
            return {
                price_type: this.price_type,
                date_of_entering: this.date_of_entering,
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
                product_price: this.product_price,
                work_price: this.work_price,
                sum_cost: this.sum_cost,
                total_price: this.total_price,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                footer: this.footer,
                delivery_place_id: this.delivery_place_id,
                delivery_place: this.delivery_place,
                delivery_ward: this.delivery_ward,
                delivery_cost: this._delivery_cost,
                items: this.items.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                quotation_products: this.quotation_products.map(val => val.submit_data)
            }
        }

        get items() {
            return this._items || [];
        }

        set items(value) {
            console.log(value);
            this._items = (value || []).map(val => new ServiceQuotationItem(val, this));
        }

        addItem(service, qty = 1) {
            // let exist = false;
            if (!this._items) this._items = [];
            service.qty = qty;
            let new_service = new ServiceQuotationItem(service, this);
            this._items.push(new_service);
        }

        removeItem(index) {
            this.items.splice(index, 1);
            if(this.scope) {
                for (const key in this.scope.errors) {
                    if (key.startsWith('items')) delete this.scope.errors[key];
                }
            }
        }

        get products() {
            return this.items.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, []);
        }

        get quotation_products() {
            return this._quotation_products || [];
        }

        set quotation_products(value) {
            this._quotation_products = (value || []).map(val => new ServiceQuotationItemProduct(val, this));
        }

        addProduct(product, qty = 1) {
            let exist = false;
            if (!this._quotation_products) this._quotation_products = [];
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
                let new_product = new ServiceQuotationItemProduct(product, this);
                this._quotation_products.push(new_product);
            }
        }

        removeProduct(index) {
            this.quotation_products.splice(index, 1);
        }

        chooseDeliveryPlace(place) {
            console.log(place);
            this.delivery_place_id = place.id;
            this.delivery_place = place.address;
            this.delivery_ward = place.ward_id;
            this.province_id = place.province?.id;
            this.district_id = place.district?.id;
            let ward_id = place.ward?.id;
            let self = this;
            // get tuyen duong
            if(this.province_id && this.district_id) {
                sendRequest({
                    type: 'POST',
                    url: `/admin/sale/travel_expenses/calcCost`,
                    data: {
                        province_id: self.province_id,
                        district_id: self.district_id,
                        ward_id: ward_id
                    },
                    success: function(response) {
                        if (response.success) {
                            if(response.data) {
                            let exist = false;
                            console.log(self);
                            console.log(self.costs.length);
                            for(let i = 0; i < self.costs.length; i++) {
                                if(self.costs[i].cost_id == response.data.cost_id) {
                                    if(response.data.value) {
                                        self.costs[i].value = response.data.value;
                                        exist = true;
                                    } else {
                                        self.costs.splice(i, 1);
                                    }
                                }
                            }
                            if(!exist && response.data.value) {
                                if (!self._costs) self._costs = [];
                                self._costs.push(new ServiceQuotationCost(response.data, self));
                            }
                        }

                        }
                    }
                }, self.scope);
            }
        }

        updateInStock(products) {
            this.products.forEach(val => {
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

        updateRelatedProductItem() {
            for(let i = 0; i < this.items.length; i++) {
                const service = this.items[i];
                let customer_id = this.customer.id;
                let params = {
                    customer_id: customer_id
                }
                let self = this;
                sendRequest({
                    type: 'GET',
                    url: `/admin/sale/services/${service.id}/getData${buildQueryString(params)}`,
                    success: function(response) {
                        if (response.success) {
                            console.log(self.items);
                            self.items[i].related_products = response.data.related_products;
                            self.items[i].product_id = '';
                        }
                    }
                }, this.scope);
            }
        }

        updateToRelatedProductItem(service_id, related_products, product_id) {
            for(let i = 0; i < this.items.length; i++) {
                const service = this.items[i];
                if(service.id == service_id) {
                    this.items[i].related_products = related_products;
                    this.items[i].product_id = product_id;
                }
            }
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ServiceQuotationCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new ServiceQuotationCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ServiceQuotationCost(val, this));
        }

        addRevenueCost() {
            if (!this._revenue_costs) this._revenue_costs = [];
            this._revenue_costs.push(new ServiceQuotationCost({revenue_calculation: true}, this));
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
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
    }
</script>
