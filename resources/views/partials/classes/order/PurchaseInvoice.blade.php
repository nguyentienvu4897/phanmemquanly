@include('partials.classes.order.PurchaseInvoiceCost')
@include('partials.classes.order.PurchaseInvoiceProduct')
@include('partials.classes.order.PurchaseInvoicePromotion')
@include('partials.classes.order.PurchaseInvoiceDelivery')
@include('partials.classes.order.PurchaseInvoicePayment')
@include('partials.classes.order.FastDelivery')
<script>
    class PurchaseInvoice {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'pi_date', 'payments', 'order_summary2', 'total_product_cost', 'sum_cost', 'payed_cost', 'sale_invoice'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
			this.payment_methods = BUY_CONTRACT_PAYMENT_METHODS;
            this.currencies = @json(App\Model\Accounting\Currency::getForSelect());
            this.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            this.mode = options.mode;
            this.scope = options.scope;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (form.order_summary2) this.order_summary2 = form.order_summary2;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._created_at = form.created_at;
                this._pi_date = form.pi_date;
            }
			this.payments = (form.payments && form.payments.length) ? form.payments : [new PurchaseInvoicePayment({percent: 100}, this)];
            this.sale_invoice = form.sale_invoice;
		}

        get total_product_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0) + this.promotions.reduce((acc1, cur1) => {
                return acc1 + (cur1.amount_after_discount || 0);
            }, 0);
        }

        get sum_cost () {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur.value || 0);
            }, 0);
        }

        get sale_invoice() {
            if (this._sale_invoice_dot) return !isUndefined(this._sale_invoice) ? this._sale_invoice.toLocaleString('en') + this._sale_invoice_dot : '';
            return !isUndefined(this._sale_invoice) ? numberWithCommas(roundNumber(this._sale_invoice, 2)) : 0;
        }

        set sale_invoice(value) {
            if (roundNumber(value) > (this.total_product_cost + this.sum_cost)) value = this.total_product_cost + this.sum_cost;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._sale_invoice_dot = match_dot ? match_dot[0] : null;
            this._sale_invoice = roundNumber(parseNumberString(value), 2);
        }

        get payed_cost() {
            return this.total_product_cost + this.sum_cost - (this._sale_invoice || 0);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get pi_date() {
            if (!this._pi_date) return '';
            return moment(this._pi_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set pi_date(value) {
            if (!value) return this._pi_date = null;
            this._pi_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get pi_code() {
            return this._pi_code;
        }

        set pi_code(value) {
            this._pi_code = (value || '').toUpperCase();
        }

        set products(value) {
            if (value) this._products = (value || []).map(val => new PurchaseInvoiceProduct(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new PurchaseInvoiceCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new PurchaseInvoiceCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

		get deliveries() {
            return this._deliveries || [];
        }

        set deliveries(value) {
            this._deliveries = (value || []).map(val => new PurchaseInvoiceDelivery(val, this));
        }

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new PurchaseInvoicePromotion(val, this));
        }

        addPromotion(product) {
            if (!this._promotions) this._promotions = [];
            this._promotions.push(new PurchaseInvoicePromotion(product, this));
        }

        removePromotion(index) {
            this._promotions.splice(index, 1);
        }

        set fast_deliveries(value) {
            this._fast_deliveries = (value || []).map(val => new FastDelivery(val, this));
        }

        get fast_deliveries() {
            return this._fast_deliveries || [];
        }

        addFastDelivery(value) {
            if (!this._fast_deliveries) this._fast_deliveries = [];
            this._fast_deliveries.push(new FastDelivery(value, this));
        }

        removeFastDelivery(index) {
            this._fast_deliveries.splice(index, 1);
        }


        get is_valid() {
            return !this.products.find(val => val.total_qty < 0 || !val.is_valid);
        }

        get is_adjusted() {
            return this.products.find(val => val.is_adjusted)
        }

        // get buyer() {
        //     if (!this.suppliers || !this.supplier_id) return {};
        //     return this.suppliers.find(val => val.id == this.supplier_id).buyer;
        // }

        get rowspan() {
            return (this.products.length + 1) + this.products.reduce((acc, cur) => {
                return acc + (cur.deliveries.length + 1) + cur.deliveries.reduce((acc1, cur1) => {
                    return acc1 + (cur1.customers.length);
                }, 0);
            }, 0);
        }

        get contract_qty () {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.contract_qty || 0)
            }, 0);
        }

        changeSupplier () {
            this.deliveries.forEach (function (delivery) {
                delivery.calculateAvailableCondition();
            })
            // lấy đơn giá mua theo theo NCC, DVT, đơn vị tiền gần nhất
            this.priceOfProducts();
        }

        priceOfProducts () {
            let self = this;
            if (!this.currency_id || !this.supplier_id) return;
            sendRequest({
                type: 'get',
                url: "{{ route('purchaseInvoice.priceOfProducts') }}",
                data: {
                    supplier_id: self.supplier_id,
                    currency_id: self.currency_id,
                    products: self.products.map(val => {
                        return {
                            product_id: val.product_id,
                            unit_id: val.unit_id
                        }
                    })
                },
                success: function(response) {
                    if (response.success) {
                        self.products.forEach (product => {
                            let exist = response.data.find(p => p.product_id == product.product_id);
                            if (exist) {
                                product.recommend_prices = exist.recommend_prices;
                                if (self.auto_fill_price) {
                                    product.deliveries.forEach (delivery => {
                                        let recommend_price_latest = exist.recommend_prices[0] ?? null;
                                        if (recommend_price_latest) {
                                            delivery.price = recommend_price_latest.price;
                                            delivery.price_after_discount = recommend_price_latest.price_after_discount;
                                        }
                                    })
                                }

                            }
                        })
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
            }, self.scope);
        }

        get submit_data() {
            return {
                order_summary2_id: this.order_summary2_id,
                order_notifications: this.order_notifications,
                products: this.products.map(val => val.submit_data),
                note: this.note,
                pi_number: this.pi_number,
                pi_date: this._pi_date,
                supplier_id: this.supplier_id,
                currency_id: this.currency_id,
                currency: this.currency,
                buyer_id: this.buyer?.id || '',
                approver_comment: this.approver_comment,
                total_product_cost: this.total_product_cost || 0,
                sum_cost: this.sum_cost || 0,
                payed_cost: this.payed_cost || 0,
                sale_invoice: this._sale_invoice || 0,

                costs: this.costs.map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
				deliveries: this.deliveries.map(val => val.submit_data),
				payments: this.payments.map(val => val.submit_data),
                fast_deliveries: this.fast_deliveries.map(val => val.submit_data)
            }
        }

        get is_init() {
            return this.mode == 'init';
        }

        syncDeliveries(key=1) {
            let self = this;
            let deliveries = [];
            let stop = true;
            this.products.forEach(function (product) {
                product.deliveries.forEach(function (delivery) {
                    delivery.customers.forEach( function (customer) {
                        if (!customer.method || !customer._delivery_expected_time || !customer.group_end_port_id) return;
                        if (key === 0 && stop === true) {
                            let key_delivery = customer._delivery_expected_time+'-'+customer.group_end_port_id+'-'+customer.method;
                            let object_product = {
                                product_id: product.product_id,
                                english_name: product.product_name,
                                product_code: product.product.code,
                                product_name: product.product.name,
                                unit_id: product.unit_id,
                                unit_name: product.unit_name,
                                model_id: product.model_id,
                                model_name: product.model_name,
                                all_barcodes: product.all_barcodes,
                                origin_id: product.origin_id,
                                origin_name: product.product.origin.name
                            }
                            if (deliveries[key_delivery]) {
                                deliveries[key_delivery].products.push(object_product);
                            } else {
                                deliveries[key_delivery] = {
                                    time: customer._delivery_expected_time,
                                    method: customer.method,
                                    group_end_port_id: customer.group_end_port_id,
                                    products: [object_product]
                                }
                            }
                            stop = false;
                        } else if (key !== 0 && stop === true) {
                            let key_delivery = customer._delivery_expected_time+'-'+customer.group_end_port_id+'-'+customer.method;
                            let object_product = {
                                product_id: product.product_id,
                                english_name: product.product_name,
                                product_code: product.product.code,
                                product_name: product.product.name,
                                unit_id: product.unit_id,
                                unit_name: product.unit_name,
                                model_id: product.model_id,
                                model_name: product.model_name,
                                all_barcodes: product.all_barcodes,
                                origin_id: product.origin_id,
                                origin_name: product.product.origin.name
                            }
                            if (deliveries[key_delivery]) {
                                deliveries[key_delivery].products.push(object_product);
                            } else {
                                deliveries[key_delivery] = {
                                    time: customer._delivery_expected_time,
                                    method: customer.method,
                                    group_end_port_id: customer.group_end_port_id,
                                    products: [object_product]
                                }
                            }
                        }

                    })
                })
            })
            this.promotions.forEach(function (product) {
                if (!product.method || !product._delivery_expected_time || !product.group_end_port_id) return;
                let key_delivery = product._delivery_expected_time+'-'+product.group_end_port_id+'-'+product.method;
                let object_product = {
                    product_id: product.product_id,
                    english_name: product.english_name,
                    product_code: product.product_code || product.code,
                    product_name: product.product_name || product.name,
                    unit_id: product.unit_id,
                    unit_name: product.unit_name || product.base_unit.name,
                    model_id: product.model_id || product.model.id,
                    model_name: product.model_name,
                    all_barcodes: product.all_barcodes,
                    origin_id: product.origin_id || product.origin.id,
                    origin_name: product.origin_name
                }
                if (deliveries[key_delivery]) {
                    deliveries[key_delivery].products.push(object_product);
                } else {
                    deliveries[key_delivery] = {
                        time: product._delivery_expected_time,
                        method: product.method,
                        group_end_port_id: product.group_end_port_id,
                        products: [object_product]
                    }
                }
            })
            self._deliveries = [];
            Object.keys(deliveries).forEach(function (index) {
                let delivery = deliveries[index];
                self._deliveries.push(new PurchaseInvoiceDelivery(delivery, self));
            })
        }

        changeCurrency () {
            let objectIndex = this.currencies.findIndex(val => val.id == this.currency_id);
            this.currency = objectIndex != -1 ? this.currencies[objectIndex].name : '';
            this.priceOfProducts();
        }

        removeOrderNotify (index) {
            this.order_notifications.splice(index, 1);
            this.getData();
        }


        getDataSummary2ForPI (obj) {
            let self = this;
            sendRequest({
                type: 'get',
                url: `/admin/orders/order_summary2/${obj.id}/getDataSummary2ForPI`,
                success: function(response) {
                    if (response.success) {
                        self.order_summary2 = response.data.result;
                        self.order_summary2_id = response.data.result.id;
                        self.products = self.order_summary2.products;
                        self.buyer = response.data.buyer;
                        if (!obj.alert) {
                            toastr.success(response.message);
                        }
                    } else {
                        self.scope.errors = response.errors;
                        toastr.warning(response.message);
                        self.scope.loading.submit = false;
                    }
                },
            }, self.scope)
        }

        updateInStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) {
                    val.in_stock = product.in_stock;
                    val.prepick_qty = product.prepick_qty;
                    val.in_warehouse = product.in_warehouse;
                } else {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                    val.in_warehouse = 0;
                }
            })
        }

        syncPreviousPrices(products) {
            if (!products || !products.length) return;
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) {
                    val._supplier_price = Number(product.supplier_price);
                    val.previous_supplier_price = Number(product.supplier_price);
                }
            })
        }

		get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new PurchaseInvoicePayment(val, this));
        }

        get total_price() {
            return this.products.reduce((acc, cur) => {
                return acc + (Number(cur.amount_after_discount || 0));
            }, 0) + this.costs.reduce((acc, cur) => {
                return acc + (cur.value || 0);
            }, 0) + this.promotions.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0);
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new PurchaseInvoicePayment({percent: this.remain_percent}, this));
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

		updateGuarantee(product) {
			if (product == this.products[0]) {
				for (let i = 1; i < this.products.length; i++) {
					let p = this.products[i];
					p.guarantee = product.guarantee;
				}
			}
		}

        validateQtyArrived() {
            let status = true;
            this.products.forEach(function (product) {
                let flowCustomers = [];
                product.deliveries.forEach(function (delivery) {
                    delivery.customers.forEach(function (customer) {
                        let key = customer.order_request2_id+'-'+customer.customer_id;
                        if (flowCustomers[key]) {
                            flowCustomers[key].qty_arrived += customer.qty;
                        } else {
                            flowCustomers[key] = {
                                qty_arrived : customer.qty,
                                customer: customer
                            }
                        }
                    })
                })
                Object.keys(flowCustomers).forEach(function (index) {
                    let item = flowCustomers[index];
                    if (item.customer.order_qty != item.qty_arrived) {
                        status = false;
                        toastr.warning('SL về và SL đặt không bằng nhau. Vui lòng kiểm tra lại!');
                        return false;
                    }
                });
            })
            return status;
        }
    }
</script>
