@include('partials.classes.order.InlandPurchaseInvoiceCost')
@include('partials.classes.order.InlandPurchaseInvoiceProduct')
@include('partials.classes.order.InlandPurchaseInvoicePromotion')
@include('partials.classes.order.InlandPurchaseInvoiceDelivery')
@include('partials.classes.order.InlandPurchaseInvoicePayment')
@include('partials.classes.order.FastDelivery')
<script>
    class InlandPurchaseInvoice {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'pi_date', 'payments', 'total_pay'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
			this.payment_methods = INLAND_PAYMENT_METHODS;
            this.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            this.mode = options.mode;
            this.scope = options.scope;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._created_at = form.created_at;
                this._pi_date = form.pi_date;
            }
			this.payments = (form.payments && form.payments.length) ? form.payments : [new InlandPurchaseInvoicePayment({percent: 100}, this)];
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
            if (value) this._products = (value || []).map(val => new InlandPurchaseInvoiceProduct(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new InlandPurchaseInvoiceCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new InlandPurchaseInvoiceCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

		get deliveries() {
            return this._deliveries || [];
        }

        set deliveries(value) {
            this._deliveries = (value || []).map(val => new InlandPurchaseInvoiceDelivery(val, this));
        }

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new InlandPurchaseInvoicePromotion(val, this));
        }

        addPromotion(product) {
            if (!this._promotions) this._promotions = [];
            this._promotions.push(new InlandPurchaseInvoicePromotion(product, this));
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

        priceOfProducts () {
            let self = this;
            if (!this.supplier_id) return;
            sendRequest({
                type: 'get',
                url: "{{ route('inlandPurchaseInvoice.priceOfProducts') }}",
                data: {
                    supplier_id: self.supplier_id,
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
                                        if (recommend_price_latest && !self.rule_contract_id) {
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

        get contract_qty () {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.contract_qty || 0)
            }, 0);
        }

        // tính tổng

        get total_amount_product () {
            let result = 0;
            this.products.forEach (function (product) {
                product.deliveries.forEach (function (delivery) {
                    result += delivery.amount_after_discount;
                })
            })
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.amount_after_discount;
            }, result);
        }

        get total_cost () {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur.value || 0)
            }, 0);
        }

        get total_vat_cost () {
            let result = 0;
            this.products.forEach (function (product) {
                product.deliveries.forEach (function (delivery) {
                    result += (delivery.vat_cost || 0);
                })
            });
            return result + this.promotions.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0);
            }, 0) + this.costs.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0)
            }, 0);
        }

        get total_pay () {
            return this.total_amount_product + this.total_cost + this.total_vat_cost;
        }

        get submit_data() {
            return {
                inland_order_summary_new_id: this.inland_order_summary_new_id,
                products: this.products.map(val => val.submit_data),
                note: this.note,
                pi_number: this.pi_number,
                pi_date: this._pi_date,
                supplier_id: this.supplier_id,
                type: this.type,
                rule_contract_id: this.rule_contract_id,
                rule_contract_code: this.rule_contract_code,
                buyer_id: this.buyer?.id || '',
                approver_comment: this.approver_comment,
                total_pay: this.total_pay,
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

        syncDeliveries() {
            let self = this;
            let deliveries = [];
            this.products.forEach(function (product) {
                product.deliveries.forEach(function (delivery) {
                    delivery.customers.forEach( function (customer) {
                        if (!customer._delivery_expected_time) return;
                        let key_delivery = customer._delivery_expected_time;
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
                                products: [object_product]
                            }
                        }

                    })
                })
            })
            self._deliveries = [];
            Object.keys(deliveries).forEach(function (index) {
                let delivery = deliveries[index];
                self._deliveries.push(new InlandPurchaseInvoiceDelivery(delivery, self));
            })
        }

        removeOrderNotify (index) {
            this.order_notifications.splice(index, 1);
            this.getData();
        }


        getDataSummary2ForPI (obj) {
            let self = this;
            sendRequest({
                type: 'get',
                url: `/admin/orders/inland_order_summary_new/${obj.id}/getDataSummary2ForPI`,
                success: function(response) {
                    if (response.success) {
                        self.inland_order_summary_new = response.data.result;
                        console.log(response.data)
                        self.inland_order_summary_new_id = response.data.result.id;
                        self.type = response.data.result.type;
                        self.products = self.inland_order_summary_new.products;
                        self.buyer = response.data.buyer;
                        if (self.type == 2 && response.data.result.rule_contract_id) {
                            self.products.forEach(pro => {
                                let exist = self.inland_order_summary_new.products.find(val => val.product_id == pro.product_id);
                                pro.deliveries.forEach (delivery => {
                                    if (exist) {
                                        delivery.price = exist.price;
                                    }
                                })
                            })
                            self.supplier_id = response.data.result.supplier_id;
                            self.rule_contract_id = response.data.result.rule_contract_id;
                            self.rule_contract_code = response.data.result.rule_contract_code;
                            self.rule_inland_contract = response.data.result.rule_inland_contract;
                            $('.select_supplier').val(self.supplier_id).select2();
                            // self.scope.changeSupplier(self.supplier_id);
                            self.priceOfProducts();
                        }
                        toastr.success(response.message);
                    } else {
                        self.scope.errors = response.errors;
                        toastr.warning(response.message);
                        self.scope.loading.submit = false;
                    }
                },
            }, self.scope)
        }

        // ruleContractSearch = () => {
        //     let self = this;
        //     if (!self.supplier_id) {
        //         toastr.warning('Chưa chọn nhà cung cấp');
        //         return false;
        //     }
        //     new BaseSearchModal({
        //             title: "Hợp đồng nguyên tắc",
        //             ajax: {
        //                 url: "{!! route('ruleInlandBuyContract.searchData') !!}",
        //                 data: function (d, context) {
        //                     DatatableSearchModal.mergeSearch(d, context);
        //                     d.supplier = self.supplier_id;
        //                     d.type = 'use';
        //                 }
        //             },
        //             language: i18nDataTable,
        //             columns: [
        //                 {data: 'DT_RowIndex', orderable: false, title: "STT"},
        //                 {data: 'code', title: "Số hợp đồng"},
        //                 {data: 'created_at', title: "Ngày tạo"},
        //             ],
        //             search_columns: [
        //                 {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
        //             ]
        //         },
        //         function(obj) {
        //             self.addRuleContract(obj);
        //         }).open();
        // };

        // addRuleContract = (obj) => {
        //     let self = this;
        //     sendRequest({
        //         type: 'GET',
        //         url: `/admin/orders/rule_inland_buy_contracts/${obj.id}/getForPurchaseInvoice`,
        //         success: function(response) {
        //             if (response.success) {

        //                 let valid = true;
        //                 self.products.forEach(pro => {
        //                     let exist = response.data.products.find(val => val.product_id == pro.product_id);
        //                     if (!exist) {
        //                         valid = false;
        //                     }
        //                 })
        //                 if (!valid) {
        //                     toastr.warning('Hàng hóa hợp đồng không khớp PI');
        //                     return false;
        //                 }
        //                 self.rule_contract_id = response.data.id;
        //                 self.rule_contract_code = response.data.code;
        //                 self.products.forEach(pro => {
        //                     let exist = response.data.products.find(val => val.product_id == pro.product_id);
        //                     pro.deliveries.forEach (delivery => {
        //                         if (exist) {
        //                             delivery.price = exist.price_after_discount;
        //                         }
        //                     })
        //                 })

        //                 toastr.success('Thêm thành công');
        //             }
        //         }
        //     }, self.scope);
        // };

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
            this._payments = (value || []).map(val => new InlandPurchaseInvoicePayment(val, this));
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
                this.payments.push(new InlandPurchaseInvoicePayment({percent: this.remain_percent}, this));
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
            if (!this.payments) return this.total_pay;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.total_pay - payed;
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
                        let key = customer.inland_order_request_new_id+'-'+customer.customer_id;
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
                let customers = [];
                Object.keys(flowCustomers).forEach(function (index) {
                    let item = flowCustomers[index];
                    let qty_missing = item.customer.order_qty - item.qty_arrived;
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
