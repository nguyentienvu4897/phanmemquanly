@include('partials.classes.order.InvoiceShipping2')
@include('partials.classes.order.InvoicePayment2')
@include('partials.classes.order.InvoiceProductDetail2')
@include('partials.classes.order.InvoiceProduct2')
@include('partials.classes.order.InvoiceCost2')
@include('partials.classes.order.Invoice2ProductGuarantee')
@include('partials.classes.order.Invoice2ProductDiscrepancy')
@include('partials.classes.order.Invoice2Promotion')
@include('partials.classes.order.BuyContractProductDetail2')
@include('partials.classes.order.BuyContractProduct2')
<script>
    class Invoice2 {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'total_product_cost', 'sum_cost', 'supplier', 'payments', 'invoice_date', 'payment_invoice', 'amount_invoice'];
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
			this.payment_methods = BUY_CONTRACT_PAYMENT_METHODS;
            this.currencyByCodes = @json(\App\Model\Accounting\Currency::getByCode());
            this.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
            this.ports = @json(App\Model\Order\Port::getForSelect());
            this.scope = options.scope;
            this.mode = options.mode;
            if (form) {
                this.supplier = form.supplier;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this.payments = form.payments || [new InvoicePayment2({percent: 100}, this)];
                this._invoice_date = form.invoice_date;
                this._actual_delivery_date = form.actual_delivery_date;
                if (this.mode == 'edit') {
                    this.addBuyContract2({id: form.buy_contract2_id});
                    this.syncQty();
                }
            }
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

        set products(value) {
            this._products = (value || []).map((val, index) => new InvoiceProduct2({...val, index: index}, this));
        }

        get products() {
            return this._products || [];
        }

        get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new InvoicePayment2(val, this));
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new InvoicePayment2({percent: this.remain_percent}, this));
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
            if (!this.payments) return this.payment_invoice;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.payment_invoice - payed;
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new InvoiceCost2(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new InvoiceCost2({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0)
        }

        get total_product_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.total_amount || 0);
            }, 0) + this.promotions.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0) + this.product_guarantees.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0) + this.product_discrepancies.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0);
        }

        get sale_invoice() {
            if (this._sale_invoice_dot) return !isUndefined(this._sale_invoice) ? this._sale_invoice.toLocaleString('en') + this._sale_invoice_dot : '';
            return !isUndefined(this._sale_invoice) ? numberWithCommas(roundNumber(this._sale_invoice, 2)) : 0;
        }

        set sale_invoice(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._sale_invoice_dot = match_dot ? match_dot[0] : null;
            this._sale_invoice = roundNumber(parseNumberString(value), 2);
        }

        get amount_invoice() {
            return roundNumber(this.total_product_cost, 2) + roundNumber(this.sum_cost, 2) - (this._sale_invoice || 0);
        }

        set payed_contract(value) {
            this._payed_contract = value ? parseNumberString(value) : 0;
        }

        get payed_contract () {
            return this._payed_contract ? this._payed_contract.toLocaleString('en') : 0;
        }

        set payed_invoice(value) {
            if (value > this._payed_contract) value = this._payed_contract;
            this._payed_invoice = value ? parseNumberString(value) : 0;
        }

        get payed_invoice () {
            return this._payed_invoice ? this._payed_invoice.toLocaleString('en') : 0;
        }

        get payment_invoice () {
            return this.amount_invoice - (this._payed_invoice || 0);
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return roundNumber(this.total_cost * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.total_cost + this.vat_cost, 0);
        }

        get invoice_date() {
            return dateGetter(this._invoice_date);
        }

        set invoice_date(value) {
            this._invoice_date = dateSetter(value);
        }

        get actual_delivery_date() {
            return dateGetter(this._actual_delivery_date);
        }

        set actual_delivery_date(value) {
            this._actual_delivery_date = dateSetter(value);
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new Invoice2Promotion(val, this));
        }

        get promotions() {
            return this._promotions || [];
        }

        removePromotion(index) {
            this._promotions.splice(index, 1);
        }

        set product_guarantees(value) {
            this._product_guarantees = (value || []).map(val => new Invoice2ProductGuarantee(val, this));
        }

        get product_guarantees() {
            return this._product_guarantees || []
        }

        removeProductGuarantee(index) {
            this._product_guarantees.splice(index, 1);
        }

        set product_discrepancies(value) {
            this._product_discrepancies = (value || []).map(val => new Invoice2ProductDiscrepancy(val, this));
        }

        get product_discrepancies() {
            return this._product_discrepancies || []
        }


        get submit_data() {
            return {
                code: this.code,
                buy_contract2_id: this.buy_contract2_id,
                buy_contract2_code: this.buy_contract2_code,
                currency_id: this.currency_id,
                supplier_id: this.supplier_id,
                invoice_date: this._invoice_date,
                actual_delivery_date: this._actual_delivery_date,
                nation_id: this.nation_id,
                delivery_condition_id: this.delivery_condition_id,
                address: this.address,
                start_port_id: this.start_port_id,
                end_port_id: this.end_port_id,
                payments: this.payments.map(val => val.submit_data),
                products: JSON.stringify((this._products || []).map(val => val.submit_data)),
                costs: this.costs.map(val => val.submit_data),
                promotions: JSON.stringify(this.promotions.map(val => val.submit_data)),
                product_guarantees: JSON.stringify(this.product_guarantees.map(val => val.submit_data)),
                product_discrepancies: JSON.stringify(this.product_discrepancies.map(val => val.submit_data)),
                total_product_cost: this.total_product_cost || 0,
                sum_cost: this.sum_cost,
                sale_invoice: this._sale_invoice || 0,
                amount_invoice: this.amount_invoice,
                payed_contract: this._payed_contract,
                payed_invoice: this._payed_invoice || 0,
                payment_invoice: this.payment_invoice,
                note: this.note,
                only_promotion: this.only_promotion,
                slow_reason: this.slow_reason,
            };
        }

        calculateProducts () {
            let products = [];
            this.contract_products.forEach(function (product) {
                if (!product.isShow) return;
                product.details.forEach(function (detail) {
                    if (detail.need_create_invoice && product.isShow) {
                        let exist = products.find(val => val.buy_contract_product2_id == product.id);
                        let contract_detail = {
                            buy_contract_detail2_id: detail.id,
                            customer_id: detail.customer_id,
                            customer_name: detail.customer_name,
                            customer: detail.customer,
                            order_request: detail.order_request,
                            order_request2_id: detail.order_request?.id,
                            qty: detail.available_qty,
                            price: detail._price,
                            type: detail.type,
                            request_note: detail.request_note,
                            date_needed: detail._date_needed,
                            note: detail.note,
                            annex_addition_code: detail.annex_addition_code
                        }
                        if (exist) {
                            exist.details.push(contract_detail);
                        } else {
                            products.push({
                                buy_contract_product2_id: product.id,
                                product_id: product.product_id,
                                product_name: product.product_name,
                                product: product.product,
                                pi_number: product.pi_number,
                                pi_date: product._pi_date,
                                model_name: product.model_name,
                                model_id: product.model_id,
                                unit_id: product.unit_id,
                                unit_name: product.unit_name,
                                all_barcodes: product.all_barcodes,
                                details: [contract_detail]
                            })
                        }
                    }
                })
            })
            this.products = products;
        }

        syncQty () {
            let product_details = [];
            this.products.forEach (product => {
                product.details.forEach (detail => {
                    let item = {
                        id: detail.buy_contract_detail2_id,
                        qty: detail.qty
                    }
                    product_details.push(item);
                })
            })


            this.contract_products.forEach (product => {
                product.details.forEach (detail => {
                    let exist = product_details.find(val => val.id == detail.id);
                    if (exist) {
                        detail.invoice_qty -= exist.qty;
                        detail.need_create_invoice = true;
                        detail.available_qty = exist.qty;
                        product.invoice_qty -= exist.qty;
                        product.available_qty += exist.qty;
                    }
                })
            })
        }

        calculateContractProducts () {
            let contract_products = this.contract.products || [];
            // phu luc bo sung
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.products.forEach(function (product) {
                    product.details.forEach (function (detail) {
                        let exist = contract_products.find(val => val.product_id == product.product_id && val.pi_number == product.pi_number);
                        if (exist) {
                            exist.details.push({...detail, annex_addition_code: annex_addition.code});
                        } else {
                            contract_products.push({
                                ...product,
                                details: [
                                    {...detail, annex_addition_code: annex_addition.code},
                                ]
                            })
                        }
                    })
                })
            });
            this.contract_products = contract_products;
        }

        set contract_products(value) {
            let self = this;
            this._contract_products = (value || []).map(val => new BuyContractProduct2(val, self.contract))
        }

        get contract_products() {
            return this._contract_products || [];
        }

        calculatePromotions () {
            let self = this;
            let promotions = this.contract.promotions.filter(val => val.available_qty > 0).map(val => {
                return {...val, annex_addition_json: []};
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.promotions.filter(val => val.available_qty > 0).forEach(function (promotion) {
                    let exist = promotions.find(val => val.product_id == promotion.product_id && val.price == promotion.product_id && val.price_after_discount == promotion.price_after_discount);
                    let annex_addition_item = {code: annex_addition.code, qty: promotion.qty};
                    if (exist) {
                        exist.qty += promotion.qty;
                        exist.amount += promotion.amount,
                        exist.amount_after_discount += promotion.amount_after_discount
                        exist.annex_addition_json.push(annex_addition_item);
                    } else {
                        promotions.push({
                            ...promotion, annex_addition_json: [annex_addition_item]
                        })
                    }
                })
            })
            self.promotions = promotions;
        }

        calculateProductGuarantees () {
            let self = this;
            let product_guarantees = this.contract.product_guarantees.filter(val => val.available_qty > 0).map(val => {
                return {...val, annex_addition_json: []};
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.product_guarantees.filter(val => val.available_qty > 0).forEach(function (prod) {
                    let exist = product_guarantees.find(val => val.product_id == prod.product_id && val.price == prod.product_id && val.price_after_discount == prod.price_after_discount);
                    let annex_addition_item = {code: annex_addition.code, qty: prod.qty};
                    if (exist) {
                        exist.qty += prod.qty;
                        exist.amount += prod.amount,
                        exist.amount_after_discount += prod.amount_after_discount
                        exist.annex_addition_json.push(annex_addition_item);
                    } else {
                        product_guarantees.push({
                            ...prod, annex_addition_json: [annex_addition_item]
                        })
                    }
                })
            })

            self.product_guarantees = product_guarantees;
        }

        calculateProductDiscrepancies () {
            let self = this;
            let product_discrepancies = this.contract.product_discrepancies.filter(val => val.available_qty > 0).map(val => {
                return {...val, annex_addition_json: []};
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.product_discrepancies.filter(val => val.available_qty > 0).forEach(function (prod) {
                    let exist = product_discrepancies.find(val => val.product_id == prod.product_id && val.price == prod.product_id && val.price_after_discount == prod.price_after_discount);
                    let annex_addition_item = {code: annex_addition.code, qty: prod.qty};
                    if (exist) {
                        exist.qty += prod.qty;
                        exist.amount += prod.amount,
                        exist.amount_after_discount += prod.amount_after_discount
                        exist.annex_addition_json.push(annex_addition_item);
                    } else {
                        product_discrepancies.push({
                            ...prod, annex_addition_json: [annex_addition_item]
                        })
                    }
                })
            })

            self.product_discrepancies = product_discrepancies;
        }

        calculateCosts () {
            let costs = [];
            this.contract.costs.forEach(function (cost) {
                costs.push({
                    name: cost.name,
                    cost_id: cost.cost_id,
                    value: cost.value_after_discount,
                    annex_addition_json: []
                })
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.costs.forEach(function (cost) {
                    let exist = costs.find(val => val.cost_id == cost.cost_id);
                    let annex_addition_item = {code: annex_addition.code, value: cost.value_after_discount};
                    if (exist) {
                        exist.value += cost.value_after_discount,
                        exist.annex_addition_json.push(annex_addition_item);
                    } else {
                        costs.push({
                            ...cost, annex_addition_json: [annex_addition_item]
                        })
                    }
                })
            });
            this.costs = costs;
        }

        calculateConditionDelivery () {
            let condition_ids = [];
            this.contract.shippings.forEach(function (shipping) {
                condition_ids.push(shipping.condition_id);
            })
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.shippings.forEach(function (shipping) {
                    condition_ids.push(shipping.condition_id);
                })
            })
            this.delivery_conditions = this.conditions.filter(val => arrayInclude(condition_ids, val.id));

            if (this.delivery_conditions && this.delivery_conditions.length == 1) {
                this.delivery_condition_id = this.delivery_conditions[0].id;
            }
        }

        calculateAddress () {
            let addresses = [];
            this.contract.shippings.forEach(function (shipping) {
                let exist = addresses.find(val => val.address == shipping.address);
                if (!exist) {
                    addresses.push({
                        address: shipping.address
                    });
                }
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.shippings.forEach(function (shipping) {
                    let exist = addresses.find(val => val.address == shipping.address);
                    if (!exist) {
                        addresses.push({
                            address: shipping.address
                        });
                    }
                })
            });

            this.addresses = addresses;

            if (addresses && addresses.length == 1) {
                this.address = addresses[0].address;
            }
        }

        calculateStartPort () {
            let start_port_ids = [];
            this.contract.shippings.forEach((shipping) => {
                start_port_ids.push(shipping.start_port_id);
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.shippings.forEach(function (shipping) {
                    start_port_ids.push(shipping.start_port_id);
                })
            })
            this.start_ports = this.ports.filter(val => arrayInclude(start_port_ids, val.id));
            if (this.start_ports && this.start_ports.lenght == 1) {
                this.start_port_id = this.start_ports[0].id;
            }
        }

        calculatePayment() {
            let payments = [];
            this.contract.payments.forEach(function (payment) {
                payments.push({
                    percent: payment.percent,
                    payment_method: payment.payment_method
                });
            });
            this.payments = payments;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }


        set check_all(bool)
        {
            this.contract_products.map(p => {
                p.details.map(d => {
                    d.need_create_invoice = bool;
                    return d;
                })
                return p;
            })
        }


        get check_all()
        {
            let status = true;
            this.contract_products.forEach(p => {
                p.details.forEach(d => {
                    if (!d.need_create_invoice) status = false;
                    return;
                })
            })

            return status;
        }

        get disabled_check_all ()
        {
            let status = false;
            this.contract_products.forEach(p => {
                p.details.forEach(d => {
                    if (d.invoice_stock_entry) {
                        status = true;
                    }
                })
            })
            return status;
        }

        set check_all_customs_declaration (value) {
            this.promotions.map(p => {
                p.customs_declaration = value;
                return p;
            })
        }

        get check_all_customs_declaration () {
            let status = true;
            this.promotions.forEach(p => {
                if (!p.customs_declaration) status = false;
                return;
            })

            return status;
        }

        set check_all_customs_declaration_guarantee (value) {
            this.product_guarantees.map(p => {
                p.customs_declaration = value;
                return p;
            })
        }

        get check_all_customs_declaration_guarantee () {
            let status = true;
            this.product_guarantees.forEach(p => {
                if (!p.customs_declaration) status = false;
                return;
            })

            return status;
        }

        set check_all_customs_declaration_discrepancy (value) {
            this.product_discrepancies.map(p => {
                p.customs_declaration = value;
                return p;
            })
        }

        get check_all_customs_declaration_discrepancy () {
            let status = true;
            this.product_discrepancies.forEach(p => {
                if (!p.customs_declaration) status = false;
                return;
            })

            return status;
        }




        buyContract2Modal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Hợp đồng mua hàng",
                ajax: {
                    url: "{!! route('buyContract2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.status = 1;
                        d.type = 1;
                        d.supplier_id = self.supplier_id;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng"},
                    {data: 'created_by', title: "Người lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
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
                url: `/admin/orders/buy_contract2/${obj.id}/getDataForInvoice`,
                async: false,
                success: function(response) {
                    if (response.success) {
                        self.contract = response.data.contract;
                        self.annex_additions = response.data.annex_additions;
                        self.buy_contract2_id = self.contract?.id;
                        self.buy_contract2_code = self.contract?.code;
                        self.currency_id = self.currencyByCodes[self.contract?.currency] || null;
                        self.currency = self.contract?.currency;
                        self.payed_contract = self.contract?.payed_contract;
                        self.calculateContractProducts();
                        if (self.mode != 'edit') {
                            self.calculatePromotions();
                            self.calculateProductGuarantees();
                            self.calculateProductDiscrepancies();
                        }
                        self.calculateCosts();
                        self.calculateConditionDelivery();
                        self.calculateAddress();
                        self.calculateStartPort();
                        self.calculatePayment();

                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope);
        }

    }
</script>
