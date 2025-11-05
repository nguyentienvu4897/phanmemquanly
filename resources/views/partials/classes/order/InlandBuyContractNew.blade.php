@include('partials.classes.order.InlandBuyContractNewPayment')
@include('partials.classes.order.InlandBuyContractNewProductDetail')
@include('partials.classes.order.InlandBuyContractNewProduct')
@include('partials.classes.order.InlandBuyContractNewCost')
@include('partials.classes.order.InlandBuyContractNewPromotion')
@include('partials.classes.order.InlandBuyContractNewProductGuarantee')
@include('partials.classes.order.InlandBuyContractNewDelivery')
@include('partials.classes.order.InlandBuyContractNewFastDelivery')
@include('partials.classes.order.InlandPurchaseInvoice')
<script>
    class InlandBuyContractNew {
        constructor(form, options = {mode: 'edit'}) {
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());

			this.no_set = ['created_at', 'total_product_cost', 'sum_cost', 'payed_cost', 'lang', 'payments', 'date', 'total_vat_cost', 'template'];
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
			this.payment_methods = INLAND_PAYMENT_METHODS;
			// this.buy_templates = {
			// 	en: @json(\App\Model\Common\ReportTemplate::find(20)).template,
			// 	vi: @json(\App\Model\Common\ReportTemplate::find(19)).template,
			// 	autorpo_en: @json(\App\Model\Common\ReportTemplate::find(88)).template
			// };
            if(form.type == 'free' || form.type == 1) {
                this.buy_templates2 = @json(App\Model\Common\ReportTemplate::getInlandBuyContract2FreeTemplates());
            } else if(form.type == 'firm' || form.type == 2 || form.type == 3) {
                this.buy_templates2 = @json(App\Model\Common\ReportTemplate::getInlandBuyContract2FirmTemplates());
            }

            this.scope = options.scope;
            this.mode = options.mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this.lang = form.lang;
                this.payments = form.payments || [new InlandBuyContractNewPayment({percent: 100}, this)];

                this.signer = form.signer || {};
                this.template = form.template;
                this.template_ = form.template;
                this.lang_ = form.lang;

            }

            if (!this._date) this._date = form.date ? form.date : moment().format("YYYY-MM-DD");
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

        set date (value) {
            this._date = value ? moment(value, 'DD/MM/YYYY').format("YYYY-MM-DD") : null;
        }

        get date () {
            return moment(this._date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set items(value) {
            this._items = (value || []).map(val => new InlandPurchaseInvoice(val, {mode: 'show'}));
            if (this.mode == 'create') {
                this.calculateProducts();
            }

        }

        get items() {
            return this._items || [];
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new InlandBuyContractNewProduct({...val, index: index}, this));
            this.calculateSummaryProducts();
        }

        get products() {
            return this._products || [];
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            let data = {
                ...product,
				product,
                product_name: product.english_name,
                type: 2,
                index: this._products.length,
                details: [{
                    type: 3
                }]
            }
            this._products.push(new InlandBuyContractNewProduct(data, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        set summary_products(value) {
            this._summary_products = (value || []);
        }

        get summary_products() {
            return this._summary_products || [];
        }


        get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new InlandBuyContractNewPayment(val, this));
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new InlandBuyContractNewPayment({percent: this.remain_percent}, this));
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
            // this.payments = this.payments.map((val,index) => {
            //     return {...val, index: index + 1}
            // }).filter(p => p._percent > 0)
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

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new InlandBuyContractNewCost(val, this));
        }

        get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur.value || 0);
            }, 0)
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new InlandBuyContractNewCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new InlandBuyContractNewPromotion({...val, customs_declaration: true}, this));
        }

        addPromotion(product) {
            if (!this._promotions) this._promotions = [];
            this._promotions.push(new InlandBuyContractNewPromotion({...product, customs_declaration: true}, this));
        }

        removePromotion(index) {
            this._promotions.splice(index, 1);
        }

        set product_guarantees(value) {
            this._product_guarantees = (value || []).map(val => new InlandBuyContractNewProductGuarantee(val, this));
        }

        get product_guarantees() {
            return this._product_guarantees || [];
        }

        addProductGuarantee(product) {
            if (!this._product_guarantees) this._product_guarantees = [];
            this._product_guarantees.push(new InlandBuyContractNewProductGuarantee({...product, customs_declaration: true}, this));
            console.log(this._product_guarantees);
        }

        removeProductGuarantee(index) {
            this._product_guarantees.splice(index, 1);
        }

        set check_all_customs_declaration(value) {
            this._check_all_customs_declaration = value;
            this.promotions.map(val => val.customs_declaration = value);
        }

        get check_all_customs_declaration() {
            let status = true;
            this.promotions.forEach(function (promotion) {
                if (!promotion.customs_declaration) {
                    status = false;
                    return false;
                }
            })
            return status;
        }

        set check_all_customs_declaration_product_guarantee(value) {
            this._check_all_customs_declaration_product_guarantee = value;
            this.product_guarantees.map(val => val.customs_declaration = value);
        }

        get check_all_customs_declaration_product_guarantee() {
            let status = true;
            this.product_guarantees.forEach(function (product_guarantee) {
                if (!product_guarantee.customs_declaration) {
                    status = false;
                    return false;
                }
            })
            return status;
        }


        get total_product_cost() {
            return this.summary_products.reduce((acc, cur) => {
                return acc + (cur.amount || 0);
            }, 0) + this.promotions.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0)
            }, 0);
        }

        get total_vat_cost () {
            return this.summary_products.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0);
            }, 0) + this.promotions.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0);
            }, 0) + this.costs.reduce((acc, cur) => {
                return acc + (cur.vat_cost || 0)
            }, 0);
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get payed_cost() {
            return this.total_product_cost + this.sum_cost + this.total_vat_cost;
        }

        get deputy_id() {
            return this._deputy_id;
        }

        set deputy_id(value) {
            this._deputy_id = value;
            if (!this.supplier || !this.supplier.deputies || !this.supplier.deputies.length) return;
            let deputy = this.supplier.deputies.find(val => val.id == this.deputy_id);
            if (deputy) {
                this.deputy_name = deputy.name;
                this.deputy_role = deputy.role;
            } else {
                this.deputy_name = '';
                this.deputy_role = '';
            }
        }

        get supplier() {
            return this._supplier;
        }

        set supplier(value) {
            this._supplier = value;
            if (this._supplier) {
                this.supplier_phone = value.mobile;
                if (this._supplier.deputies && this._supplier.deputies.length == 1) {
                    this.deputy_id = this._supplier.deputies[0]?.id;
                }
            }
        }

        get lang() {
            return this._lang;
        }

        set lang(value) {
            this._lang = value;
            if(this.lang_ && this.lang_ == value) {this.template = this.template_;}
            else {this.template = this.buy_templates2.find(val => val.code == value)?.template; }

            if (this.scope) this.scope.$applyAsync();
        }
        get submit_data() {
            return {
                code: this.code,
                date: this._date,
                supplier_id: this.supplier_id,
                supplier_name: this.supplier_name,
                supplier_phone: this.supplier_phone,
                supplier_type: this.supplier_type,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                currency: this.currency,
                currency_id: this.currency_id,
                lang: this.lang,
                template: this.template,
				shippings: this.shippings.map(val => val.submit_data),
                payments: this.payments.map(val => val.submit_data),
                products: this.products.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                product_guarantees: this.product_guarantees.map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
                fast_deliveries: this.fast_deliveries.map(val => val.submit_data),
                total_product_cost: this.total_product_cost,
                sum_cost: this.sum_cost,
                total_vat_cost: this.total_vat_cost,
                payed_cost: this.payed_cost,
                note: this.note,
                parent_id: this.parent_id,
                parent_code: this.parent_code,
                type: this.type,
                search: this.search,

                signer_id: this.signer.id,
                signer_role_id: this.signer_role_id,
            };
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }


        calculateProducts() {
            let self = this;
            let products = [];
            this.items.forEach(function (pi) {
                if (pi.contract_qty == 0) return;
                pi.products.forEach(function (product) {
                    if (product.contract_qty == 0) return;
                    product.deliveries.forEach(function (delivery) {
                        if (delivery.contract_qty == 0) return;
                        delivery.customers.forEach(function (customer) {
                            if (!customer.need_create_contract || customer.contract_qty == 0) {
                                return;
                            }
                            let exist = products.find(val => val.product_id == product.product_id && val.pi_number == pi.pi_number);
                            let customer_detail = {
                                inland_purchase_invoice_customer_id: customer.id,
                                customer_id: customer.customer_id,
                                customer_name: customer.customer_name,
                                customer: customer.customer,
                                order_request: customer.order_request,
                                date_needed: customer.date_needed,
                                request_note: customer.request_note,
                                type: customer.type,
                                inland_order_request_new_detail_id: customer.inland_order_request_new_detail_id,
                                delivery_expected_time_pi: customer._delivery_expected_time,
                                delivery_expected_time: customer._delivery_expected_time,
                                expected_time: customer._expected_time,
                                price_pi: delivery._price_after_discount,
                                price: delivery.price_after_discount,
                                vat_percent: delivery.vat_percent,
                                qty: customer.contract_qty,
                            }
                            if (exist) {
                                exist.details.push(customer_detail);
                            } else {
                                products.push({
                                    pi_id: pi.id,
                                    pi_number: pi.pi_number,
                                    pi_date: pi._pi_date,
                                    manufacture_id: pi.inland_order_summary_new?.manufacture_id,
                                    product_name: product.product_name,
                                    model_id: product.model_id,
                                    model_name: product.model_name,
                                    all_barcodes: product.all_barcodes,
                                    product_id: product.product_id,
                                    unit_name: product.unit_name,
                                    unit_id: product.unit_id,
                                    product: product.product,
                                    guarantee: product.guarantee,
                                    inland_purchase_invoice_product_id: product.id,
                                    details: [customer_detail]
                                })
                            }
                        })
                    })
                })
            })
            this.products = products;
            this.calculateCosts();
            this.syncShippings();
            this.caculatePromotions();
            this.calculatePayments();
            this.calculateFastDeliveries();
        }

        calculateSummaryProducts() {
            let summary_products = [];
            this.products.forEach(function (product) {
                product.details.forEach(function (detail) {
                    let exist = summary_products.find(val => val.product_id == product.product_id && val.pi_number == product.pi_number && val.price == detail._price && val.delivery_expected_time == detail._delivery_expected_time && val.vat_percent == detail.vat_percent);
                    if (exist) {
                        exist.qty += detail.qty;
                        exist.amount += detail.amount;
                        exist.vat_cost += detail.vat_cost;
                    } else {
                        summary_products.push({
                            pi_id: product.pi_id,
                            pi_number: product.pi_number,
                            pi_date: product.pi_date,
                            product_name: product.product_name,
                            model_id: product.model_id,
                            model_name: product.model_name,
                            all_barcodes: product.all_barcodes,
                            product_id: product.product_id,
                            unit_name: product.unit_name,
                            unit_id: product.unit_id,
                            product: product.product,
                            price: detail._price,
                            qty: detail.qty,
                            amount: detail.amount,
                            vat_percent: detail.vat_percent,
                            vat_cost: detail.vat_cost,
                            delivery_expected_time: detail.delivery_expected_time,
                            expected_time: detail.expected_time,
                            guarantee: product.guarantee,
                        })
                    }
                })
            })
            this.summary_products = summary_products;
            console.log(this.summary_products);
        }

        calculateFastDeliveries() {
            let fast_deliveries = [];
            let self = this;
            this.items.forEach(function (item) {
                let exist_pi = self.products.find(val => val.pi_number == item.pi_number);
                if (exist_pi) {
                    if (item.fast_deliveries.length == 0) return;
                    item.fast_deliveries.forEach(function (fast_delivery) {
                        let exist_employee = fast_deliveries.find(val => val.employee_id == fast_delivery.employee_id);
                        if (exist_employee) {
                            exist_employee.amount += fast_delivery.amount;
                            if (fast_delivery.customers.length == 0) return;
                            fast_delivery.customers.forEach(function (customer) {
                                let exist_customer = (exist_employee.customers || []).find(val => val.customer_id == customer.customer_id);
                                if (exist_customer) {
                                    exist_customer.amount += customer._amount;
                                    exist_customer.attachment = customer.attachment;
                                    if (customer.products.length == 0) return;
                                    customer.products.forEach(function (product) {
                                        let exist_product = exist_customer.products.find(val => val.product_id == product.product_id && val.method == product.method);
                                        if (!exist_product) {
                                            exist_customer.products.push({
                                                ...product.submit_data
                                            })
                                        }
                                    });
                                } else {
                                    exist_employee.customers.push({
                                        ...customer.submit_data,
                                        attachment: customer.attachment
                                    })
                                }
                            });
                        } else {
                            fast_deliveries.push({
                                ...fast_delivery.submit_data
                            });
                        }
                    })
                }
            });
            this.fast_deliveries = fast_deliveries;
        }

        caculatePromotions () {
            let promotions = [];
            let self = this;
            this.items.forEach(function (item) {
                let exist_pi = self.products.find(val => val.pi_number == item.pi_number);
                if (exist_pi) {
                    if (item.promotions.length == 0) return;
                    item.promotions.forEach (function (promotion) {
                        let exist_product = promotions.find(val => val.product_id == promotion.product_id && val.price == promotion.price && val.price_after_discount == promotion.price_after_discount);
                        if (exist_product) {
                            exist_product.qty += promotion.qty;
                        } else {
                            promotions.push({
                                ...promotion,
                            })
                        }
                    })
                }
            })
            this.promotions = promotions;
        }

        calculatePayments () {
            let pi_date_max = '';
            let pi_max = null;
            this.items.forEach(function (item) {
                if (!pi_date_max) {
                    pi_date_max = item._pi_date;
                    pi_max = item;
                } else {
                    if (pi_date_max < item._pi_date) {
                        pi_date_max = item._pi_date;
                        pi_max = item;
                    };
                };
            });
            if (pi_max) {
                this.payments = pi_max.payments.map(val => {
                    return {...val.submit_data};
                });
            }

        }

        syncShippings() {
            let self = this;
            let shippings = [];
            let pis = [];
            // check trong hợp đồng đang có mấy PI
            this.products.forEach(function (product) {
                let exist = pis.find(val => val.pi_number == product.pi_number);
                if (!exist) {
                    pis.push({
                        pi_number: product.pi_number
                    });
                }
            })
            let show_default_data = false;
            if (pis.length == 1) {
                show_default_data = true;
            }

            this.products.forEach(function (product) {
                product.details.forEach(function (detail) {
                    if (!(detail._delivery_expected_time)) return;
                    let key_shipping = detail._delivery_expected_time;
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

                    if (shippings[key_shipping]) {
                        shippings[key_shipping].products.push(object_product);
                    }
                    if (show_default_data) {
                        let pi_choose = self.items.find(val => val.pi_number == pis[0].pi_number);
                        let shipping_exist = pi_choose?.deliveries.find(val => val._time == detail._delivery_expected_time);

                        if (shipping_exist) {
                            shippings[key_shipping] = {
                                ...shipping_exist.submit_data,
                                products: [object_product]
                            }
                        } else {
                            shippings[key_shipping] = {
                                time: detail._delivery_expected_time,
                                products: [object_product]
                            }
                        }
                    } else {
                        shippings[key_shipping] = {
                            time: detail._delivery_expected_time,
                            products: [object_product]
                        }
                    }

                })
            })
            self.shippings = [];
            Object.keys(shippings).forEach(function (index) {
                let shipping = shippings[index];
                self.shippings.push(new InlandBuyContractNewDelivery(shipping, self));
            })
        }

        syncContractQty () {
            let qty_contracts = [];
            this.products.forEach(function (product) {
                product.details.forEach(function (customer) {
                    let item = {
                        id: customer.inland_purchase_invoice_customer_id,
                        qty: customer.qty
                    }
                    qty_contracts.push(item);
                });
            });
            this.items.forEach(function (item) {
                item.products.forEach(function (product) {
                    product.deliveries.forEach (function (delivery) {
                        delivery.customers.forEach (function (customer) {
                            let exist = qty_contracts.find(val => val.id == customer.id);
                            if (exist) {
                                customer.contract_qty = exist.qty || 0;
                                customer.need_create_contract = true;
                            } else {
                                customer.need_create_contract = false;
                            }
                        })
                    })
                })
            })
        }

        calculateCosts () {
            let costs = [];
            let self = this;
            this.items.forEach(function (item) {
                let exist_pi = self.products.find(val => val.pi_number == item.pi_number);
                if (exist_pi) {
                    if (item.costs.length == 0) return;
                    item.costs.forEach (function (cost) {
                        let exist_cost = costs.find(val => val.cost_id == cost.cost_id);
                        if (exist_cost) {
                            exist_cost.root_value += cost._root_value;
                            exist_cost.discount_value += cost._discount_value
                        } else {
                            costs.push({
                                cost_id: cost.cost_id,
                                root_value: cost._root_value,
                                discount_value: cost._discount_value,
                                vat_percent: cost.vat_percent
                            })
                        }
                    })
                }
            })
            this.costs = costs;
        }

		get shippings() {
            return this._shippings || [];
        }

        set shippings(value) {
            this._shippings = (value || []).map(val => new InlandBuyContractNewDelivery(val, this));
        }

        get fast_deliveries() {
            return this._fast_deliveries || [];
        }

        set fast_deliveries(value) {
            this._fast_deliveries = (value || []).map(val => new InlandBuyContractNewFastDelivery(val, this));
        }

        addFastDelivery(value) {
            if (!this._fast_deliveries) this._fast_deliveries = [];
            this._fast_deliveries.push(new InlandBuyContractNewFastDelivery(value, this));
        }

        removeFastDelivery(index) {
            this._fast_deliveries.splice(index, 1);
        }

        buyContract2Search = () => {
            let self = this;
            new BaseSearchModal({
                title: "Hợp đồng mua hàng",
                ajax: {
                    url: "{!! route('buyContract2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.supplier_id = self.supplier_id;
                        d.type = form.type == 'pl_hd_tu_do' ? 'free' : 'firm'; // hop dong
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng"},
                    {data: 'created_at', title: "Ngày tạo"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                ]
            },
            function(obj) {
                self.addBuyContract2(obj);
            }).open();
        }

        addBuyContract2 = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/buy_contract2/${obj.id}/getData`,
                success: function(response) {
                    if (response.success) {
                        self.parent_id = response.data.id;
                        self.parent_code = response.data.code;
                        self.code = self.parent_code + '-' + 'PL';
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.scope);
        }

        set check_all_pi(bool)
        {
            this.items.forEach(item => {
                item.products.forEach(product => {
                    product.deliveries.forEach(delivery => {
                        delivery.customers.forEach(customer => {
                            customer.need_create_contract = bool;
                        })
                    })
                })
            })
        }


        get check_all_pi()
        {
            let status = true;
            this.items.forEach(item => {
                item.products.forEach(product => {
                    product.deliveries.forEach(delivery => {
                        delivery.customers.forEach(customer => {
                            if (!customer.need_create_contract) status = false;
                            return;
                        })
                    })
                })
            })

            return status;
        }

    }
</script>
