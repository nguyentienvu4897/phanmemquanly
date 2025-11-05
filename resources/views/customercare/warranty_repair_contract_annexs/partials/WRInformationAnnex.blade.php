@include('customercare.warranty_repair_contract_annexs.partials.ProductInformation')
@include('customercare.warranty_repair_contract_annexs.partials.WRInformationExtendProduct')
@include('customercare.warranty_repair_contract_annexs.partials.ProductInformationOtherCost')
@include('customercare.warranty_repair_contract_annexs.partials.WRServiceQuotationMerchandise')
@include('customercare.warranty_repair_contracts.WRServiceContractPayment')
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')

<script>
    class WRInformationAnnex extends BaseClass {
        before(form) {
            this.no_set = ['vat_cost', 'total_after_vat', 'total_before_vat', 'summary_cost', 'warranty', 'repair_maintain', 'sum_merchandise', 'total'];
            this.company = @json(auth()->user()->info->company);
            this.contract_types = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getServiceContractTemplates())->get());
            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());

            this.extra_cost_type = 1;
            this.extra_cost_product_extend_type = 1;
            this.extra_cost_merchandises_type = 1;
            this.config = @json(\App\Model\Common\Config::getConfig());
            this.customer = {};
            this.customer_products = [];
            this._product_warrantys = [];
        }

        after(form) {
            if (!this.payments || this.payments.length == 0) {
                this.payments = [new WRServiceContractPayment({percent: 100}, this)];
            }
            this.contract_type = form.contract_type;
            this.template = form.template;
            this.date_of_entering = form.date_of_entering;

            if (this.mode == 'create') {
                this._merchandise_discount = 0;
                this._work_repair_discount = 0;
                this._service_repair_discount = 0;
                this._item_repair_discount = 0;
                this._work_maintain_discount = 0;
                this._item_maintain_discount = 0;
                this._market_cost = 0;
            } else {
                this._merchandise_discount = form.merchandise_discount;
                this._work_repair_discount = form.work_repair_discount;
                this._service_repair_discount = form.service_repair_discount;
                this._item_repair_discount = form.item_repair_discount;
                this._work_maintain_discount = form.work_maintain_discount;
                this._item_maintain_discount = form.item_maintain_discount;
                this._market_cost = form.market_cost;
            }

        }

        get customer() {
            return this._customer;
        }

        set customer(value) {
            this._customer = new Customer(value);
            this.chooseDeliveryPlace({});
        }


        chooseDeliveryPlace(place) {
            this.delivery_place = place.address || this.delivery_place;
        }

        get market_cost() {
            return this._market_cost ? roundNumber(this._market_cost, 0).toLocaleString('en') : 0;
        }

        set market_cost(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._market_cost = (value || 0);
        }

        updateInStock(products, type) {
            let _products = null;
            if (type == 'repair') {
                _products = this.product_repairs;
            } else if (type == 'warranty') {
                _products = this.product_warrantys;
            } else if (type == 'merchandise') {
                _products = this.merchandises;
            } else {
                _products = this.extend_products;
            }
            if (_products) {
                if (type == 'repair') {
                    this.product_repairs.forEach ( function (product_repair) {
                        let product = products.find(e => e && e.product_id && e.product_id == product_repair.product_id && e.unit_id == product_repair.unit_id);
                        if (product) {
                            product_repair.in_stock = product.in_stock;
                            product_repair.prepick_qty = product.prepick_qty;
                            product_repair.in_warehouse = product.in_warehouse;
                        } else {
                            product_repair.in_stock = 0;
                            product_repair.prepick_qty = 0;
                            product_repair.in_warehouse = 0;
                        }
                        product_repair.choose_product_items.forEach (function (product_item) {
                            let product = products.find(e => e && e.product_id && e.product_id == product_item.product_id && e.unit_id == product_item.unit_id);
                            if (product) {
                                product_item.in_stock = product.in_stock;
                                product_item.prepick_qty = product.prepick_qty;
                                product_item.in_warehouse = product.in_warehouse;
                            } else {
                                product_item.in_stock = 0;
                                product_item.prepick_qty = 0;
                                product_item.in_warehouse = 0;
                            }
                        })
                    })
                } else if (type == 'warranty') {
                    this.product_warrantys.forEach ( function (product_repair) {
                        let product = products.find(e => e && e.product_id && e.product_id == product_repair.product_id && e.unit_id == product_repair.unit_id);
                        if (product) {
                            product_repair.in_stock = product.in_stock;
                            product_repair.prepick_qty = product.prepick_qty;
                            product_repair.in_warehouse = product.in_warehouse;
                        } else {
                            product_repair.in_stock = 0;
                            product_repair.prepick_qty = 0;
                            product_repair.in_warehouse = 0;
                        }
                        product_repair.choose_product_items.forEach (function (product_item) {
                            let product = products.find(e => e && e.product_id && e.product_id == product_item.product_id && e.unit_id == product_item.unit_id);
                            if (product) {
                                product_item.in_stock = product.in_stock;
                                product_item.prepick_qty = product.prepick_qty;
                                product_item.in_warehouse = product.in_warehouse;
                            } else {
                                product_item.in_stock = 0;
                                product_item.prepick_qty = 0;
                                product_item.in_warehouse = 0;
                            }
                        })
                    })
                } else if (type == 'merchandise') {
                    this.merchandises.forEach ( function (merchandise) {
                        let product = products.find(e => e && e.product_id && e.product_id == merchandise.product_id && e.unit_id == merchandise.unit_id);
                        if (product) {
                            merchandise.in_stock = product.in_stock;
                            merchandise.prepick_qty = product.prepick_qty;
                            merchandise.in_warehouse = product.in_warehouse;
                        } else {
                            merchandise.in_stock = 0;
                            merchandise.prepick_qty = 0;
                            merchandise.in_warehouse = 0;
                        }
                    })
                } else {
                    this.extend_products.forEach ( function (product_extend) {
                        let product = products.find(e => e && e.product_id && e.product_id == product_extend.product_id && e.unit_id == product_extend.unit_id);
                        if (product) {
                            product_extend.in_stock = product.in_stock;
                            product_extend.prepick_qty = product.prepick_qty;
                            product_extend.in_warehouse = product.in_warehouse;
                        } else {
                            product_extend.in_stock = 0;
                            product_extend.prepick_qty = 0;
                            product_extend.in_warehouse = 0;
                        }
                        product.services.forEach (function (service) {
                            service.products.forEach (function (product_service) {
                                let product = products.find(e => e && e.product_id && e.product_id == product_service.product_id && e.unit_id == product_service.unit_id);
                                if (product) {
                                    product_service.in_stock = product.in_stock;
                                    product_service.prepick_qty = product.prepick_qty;
                                    product_service.in_warehouse = product.in_warehouse;
                                } else {
                                    product_service.in_stock = 0;
                                    product_service.prepick_qty = 0;
                                    product_service.in_warehouse = 0;
                                }
                            })

                        })
                    })
                }
            }
        }

        set product_repairs(value) {
            this._product_repairs = (value || []).map(val => new ProductInformation(val, this));
        }

        get product_repairs() {
            return this._product_repairs || [];
        }


        set product_warrantys(value) {
            this._product_warrantys = (value || []).map(val => new ProductInformation(val, this));
        }

        get product_warrantys() {
            return this._product_warrantys || [];
        }

        set extend_products(value) {
            this._extend_products = (value || []).map(val => new WRInformationExtendProduct(val, this));
        }

        get extend_products() {
            return this._extend_products || [];
        }

        set costs (value) {
            this._costs = (value || []).map(val => new ProductInformationOtherCost(val, this));
        }

        get costs () {
            return this._costs || [];
        }

        get delivery_costs() {
            return this.costs.filter(val => val.cost_id == 5);
        }

        get otherCosts() {
            return this.costs.filter(val => val.cost_id != 5);
        }

        set merchandises(value) {
            this._merchandises = (value || []).map(val => new WRServiceQuotationMerchandise(val, this));
        }

        get merchandises() {
            return this._merchandises || [];
        }

        addMerchandise(value) {
            if (!this._merchandises) this._merchandises = [];
            this._merchandises.push(new WRServiceQuotationMerchandise(value, this));
        }

        //
        addCustomerService(product) {
            if (!this._product_repairs) this._product_repairs = [];
            this._product_repairs.push(new ProductInformation(product, this));

            this._product_repairs.forEach((product_repair) => {
                product_repair.choose_services.forEach((service) => {
                    if(product_repair.type == 'ncck') {
                        service.sale_percent = 0;
                    } else {
                        service.sale_percent = this.company.old_customer_discount_percent;
                    }

                });
            });

            this._product_repairs.forEach((product_repair) => {
                product_repair.choose_product_items.forEach((product) => {
                    if(product_repair.type == 'ncck') {
                        product.sale_percent = 0;
                    } else {
                        product.sale_percent = this.company.old_customer_discount_percent;
                    }
                });
            });

        }

        addProduct_warrantysService(product_warranty) {
            if (!this._product_warranty) this._product_warranty = [];
            this._product_warranty.push(product_warranty);
        }

        set payments(value) {
            if (value) this._payments = value.map((val, index) => {
                val = {...val, index: index + 1}
                return new WRServiceContractPayment(val, this);
            });
            else this._payments = [];
        }

        get payments() {
            return this._payments || [];
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new WRServiceContractPayment({percent: this.remain_percent}, this));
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

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        // tổng cộng chi phí khác

        get summary_cost () {
            let oc_value = this.otherCosts.reduce((acc, cur) => {
                return acc + Number(cur._price || 0)
            }, 0);
            let oc_warranty_price = this.otherCosts.reduce((acc, cur) => {
                return acc + Number(cur._warranty_price || 0)
            }, 0);
            let oc_warranty_discount = this.otherCosts.reduce((acc, cur) => {
                return acc + Number(cur._free_price || 0)
            }, 0);
            let oc_repair_price = this.otherCosts.reduce((acc, cur) => {
                return acc + Number(cur._repair_price || 0)
            }, 0);
            let oc_repair_price_after_extra = this.otherCosts.reduce((acc, cur) => {
                return acc + Number(cur.repair_price_after_extra || 0)
            }, 0);
            let oc_repair_discount = this.otherCosts.reduce((acc, cur) => {
                return acc + Number(cur._discount_value_repair || 0)
            }, 0);

            let dc_value = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur._price || 0)
            }, 0);
            let dc_warranty_price = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur._warranty_price || 0)
            }, 0);
            let dc_warranty_discount = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur._free_price || 0)
            }, 0);
            let dc_repair_price = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur._repair_price || 0)
            }, 0);
            let dc_repair_price_after_extra = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.repair_price_after_extra || 0)
            }, 0);
            let dc_repair_discount = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur._discount_value_repair || 0)
            }, 0);

            return {
                other_cost: {
                    value: oc_value,
                    warranty_price: oc_warranty_price,
                    warranty_discount: oc_warranty_discount,
                    warranty_payed: oc_warranty_price - oc_warranty_discount,
                    repair_price: oc_repair_price,
                    repair_price_after_extra: oc_repair_price_after_extra,
                    repair_discount: oc_repair_discount,
                    repair_after_discount: oc_repair_price_after_extra - oc_repair_discount,
                    payed: oc_value + (oc_repair_price_after_extra - oc_repair_price) - oc_warranty_discount - oc_repair_discount
                },
                delivery_cost: {
                    value: dc_value,
                    warranty_price: dc_warranty_price,
                    warranty_discount: dc_warranty_discount,
                    warranty_payed: dc_warranty_price - dc_warranty_discount,
                    repair_price: dc_repair_price,
                    repair_price_after_extra: dc_repair_price_after_extra,
                    repair_discount: dc_repair_discount,
                    repair_after_discount: dc_repair_price_after_extra - dc_repair_discount,
                    payed: dc_value + (dc_repair_price_after_extra - dc_repair_price) - dc_warranty_discount - dc_repair_discount
                }
            }
        }

        get warranty () {
            let work_amount = this.product_warrantys.reduce((acc, cur) => {
                return acc + Number(cur.total_sell_engineering_work || 0);
            }, 0);

            let work_discount = this.product_warrantys.reduce((acc, cur) => {
                return acc + Number(cur._discount_cost || 0);
            }, 0);

            let service_amount = this.product_warrantys.reduce((acc, cur) => {
                return acc + Number(cur.total_service_cost || 0);
            }, 0);

            let service_discount = this.product_warrantys.reduce((acc, cur) => {
                return acc + Number(cur.total_service_discount || 0);
            }, 0);

            let item_amount = this.product_warrantys.reduce((acc, cur) => {
                return acc + Number(cur.total_product_cost || 0);
            }, 0);

            let item_discount = this.product_warrantys.reduce((acc, cur) => {
                return acc + Number(cur.total_product_discount || 0);
            }, 0);
            let self = this;
            return {
                total: {
                    amount: work_amount + service_amount + item_amount
                    + self.summary_cost.other_cost.warranty_price + self.summary_cost.delivery_cost.warranty_price,
                    discount: work_discount + service_discount + item_discount
                    + self.summary_cost.other_cost.warranty_discount + self.summary_cost.delivery_cost.warranty_discount,
                    amount_after_discount: (work_amount + service_amount + item_amount)
                    - (work_discount + service_discount + item_discount)
                    + self.summary_cost.other_cost.warranty_payed + self.summary_cost.delivery_cost.warranty_payed
                },
                total_cost: {
                    amount: work_amount + service_amount + item_amount,
                    discount: work_discount + service_discount + item_discount,
                    amount_after_discount: (work_amount + service_amount + item_amount) - (work_discount + service_discount + item_discount),
                },
                work: {
                    amount: work_amount,
                    discount: work_discount,
                    amount_after_discount: work_amount - work_discount
                },
                service: {
                    amount: service_amount,
                    discount: service_discount,
                    amount_after_discount: service_amount - service_discount
                },
                item: {
                    amount: item_amount,
                    discount: item_discount,
                    amount_after_discount: item_amount - item_discount
                },
                other_cost: {
                    amount: self.summary_cost.other_cost.warranty_price,
                    discount: self.summary_cost.other_cost.warranty_discount,
                    amount_after_discount: self.summary_cost.other_cost.warranty_payed
                },
                delivery_cost: {
                    amount: self.summary_cost.delivery_cost.warranty_price,
                    discount: self.summary_cost.delivery_cost.warranty_discount,
                    amount_after_discount: self.summary_cost.delivery_cost.warranty_payed
                }
            }
        }

        get repair_maintain () {
            let repair_work_amount = this.product_repairs.reduce((acc, cur) => {
                return acc + Number(cur.total_sell_engineering_work || 0);
            }, 0);
            let repair_work_amount_after_extra = this.product_repairs.reduce((acc, cur) => {
                return acc + Number(cur.amount_after_extra || 0);
            }, 0);
            let repair_work_discount = this.product_repairs.reduce((acc, cur) => {
                return acc + Number(cur.amount_discount || 0);
            }, 0);
            let repair_service_amount = this.product_repairs.reduce((acc, cur) => {
                let sum = cur.choose_services.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.total_sell_price || 0);
                }, 0);
                return acc + sum;
            }, 0);
            let repair_service_amount_after_extra = this.product_repairs.reduce((acc, cur) => {
                let sum = cur.choose_services.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.amount_after_extra || 0);
                }, 0);
                return acc + sum;
            }, 0);
            let repair_service_discount = this.product_repairs.reduce((acc, cur) => {
                let sum = cur.choose_services.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.amount_discount || 0);
                }, 0);
                return acc + sum;
            }, 0);

            let repair_item_amount = this.product_repairs.reduce((acc, cur) => {
                let sum = cur.choose_product_items.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.total_sell_price || 0);
                }, 0);
                return acc + sum;
            }, 0);
            let repair_item_amount_after_extra = this.product_repairs.reduce((acc, cur) => {
                let sum = cur.choose_product_items.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.amount_after_extra || 0);
                }, 0);
                return acc + sum;
            }, 0);
            let repair_item_discount = this.product_repairs.reduce((acc, cur) => {
                let sum = cur.choose_product_items.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.amount_discount || 0);
                }, 0);
                return acc + sum;
            }, 0);

            // maintain
            let maintain_work_amount = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.total_sell_price || 0)
                },0);
            }, 0);
            let maintain_work_amount_after_extra = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.amount_after_extra || 0)
                },0);
            }, 0);
            let maintain_work_discount = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + Number(cur1.amount_discount || 0)
                },0);
            }, 0);

            let maintain_item_amount = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + cur1.products.reduce((acc2, cur2) => {
                        return acc2 + Number(cur2.total_price_origin || 0)
                    },0);
                },0);
            }, 0);

            let maintain_item_amount_after_extra = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + cur1.products.reduce((acc2, cur2) => {
                        return acc2 + Number(cur2.amount_after_extra || 0)
                    },0);
                },0);
            }, 0);

            let maintain_item_discount = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + cur1.products.reduce((acc2, cur2) => {
                        return acc2 + Number(cur2.amount_discount || 0)
                    },0);
                },0);
            }, 0);

            let self = this;
            let repair = {
                amount: repair_work_amount + repair_service_amount + repair_item_amount,
                amount_after_extra: repair_work_amount_after_extra + repair_service_amount_after_extra + repair_item_amount_after_extra,
                discount: repair_work_discount + repair_service_discount + repair_item_discount,
                sale_discount: (self._work_repair_discount || 0) + (self._service_repair_discount || 0) + (self._item_repair_discount || 0),
                amount_after_discount: (repair_work_amount_after_extra + repair_service_amount_after_extra + repair_item_amount_after_extra)
                - (repair_work_discount + repair_service_discount + repair_item_discount)
                - ((self._work_repair_discount || 0) + (self._service_repair_discount || 0) + (self._item_repair_discount || 0)),
                work: {
                    amount: repair_work_amount,
                    amount_after_extra: repair_work_amount_after_extra,
                    discount: repair_work_discount,
                    amount_after_discount: repair_work_amount_after_extra - repair_work_discount - (self._work_repair_discount || 0),
                },
                service: {
                    amount: repair_service_amount,
                    amount_after_extra: repair_service_amount_after_extra,
                    discount: repair_service_discount,
                    amount_after_discount: repair_service_amount_after_extra - repair_service_discount - (self._service_repair_discount || 0),
                },
                item: {
                    amount: repair_item_amount,
                    amount_after_extra: repair_item_amount_after_extra,
                    discount: repair_item_discount,
                    amount_after_discount: repair_item_amount_after_extra - repair_item_discount - (self._item_repair_discount || 0)
                }
            };

            let maintain = {
                amount: maintain_work_amount + maintain_item_amount,
                amount_after_extra: maintain_work_amount_after_extra + maintain_item_amount_after_extra,
                discount: maintain_work_discount + maintain_item_discount,
                sale_discount: (self._work_maintain_discount || 0) + (self._item_maintain_discount || 0),
                amount_after_discount: (maintain_work_amount_after_extra + maintain_item_amount_after_extra)
                - (maintain_work_discount + maintain_item_discount)
                - ((self._work_maintain_discount || 0) + (self._item_maintain_discount || 0)),
                work: {
                    amount: maintain_work_amount,
                    amount_after_extra: maintain_work_amount_after_extra,
                    discount: maintain_work_discount,
                    amount_after_discount: maintain_work_amount_after_extra - maintain_work_discount - (self._work_maintain_discount || 0),
                },
                item: {
                    amount: maintain_item_amount,
                    amount_after_extra: maintain_item_amount_after_extra,
                    discount: maintain_item_discount,
                    amount_after_discount: maintain_item_amount_after_extra - maintain_item_discount - (self._item_maintain_discount || 0),
                }
            };
            let other_cost = {
                amount: self.summary_cost.other_cost.repair_price,
                amount_after_extra: self.summary_cost.other_cost.repair_price_after_extra,
                discount: self.summary_cost.other_cost.warranty_discount + self.summary_cost.other_cost.repair_discount,
                amount_after_discount: self.summary_cost.other_cost.repair_after_discount,
            };
            let delivery_cost = {
                amount: self.summary_cost.delivery_cost.repair_price,
                amount_after_extra: self.summary_cost.delivery_cost.repair_price_after_extra,
                discount: self.summary_cost.delivery_cost.warranty_discount + self.summary_cost.delivery_cost.repair_discount,
                amount_after_discount: self.summary_cost.delivery_cost.repair_after_discount,
            };
            return {
                total: {
                    amount: repair.amount + maintain.amount + other_cost.amount + delivery_cost.amount,
                    amount_after_extra: repair.amount_after_extra + maintain.amount_after_extra + other_cost.amount_after_extra + delivery_cost.amount_after_extra,
                    discount: repair.discount + maintain.discount,
                    sale_discount: repair.sale_discount + maintain.sale_discount + other_cost.discount + delivery_cost.discount,
                    amount_after_discount: repair.amount_after_discount + maintain.amount_after_discount + other_cost.amount_after_discount + delivery_cost.amount_after_discount,
                },
                repair: repair,
                maintain: maintain,
                other_cost: other_cost,
                delivery_cost: delivery_cost
            }
        }

        get sum_merchandise () {
            let amount = this.merchandises.reduce((acc, cur) => {
                return acc + (cur.amount || 0)
            }, 0);
            let amount_after_extra = this.merchandises.reduce((acc, cur) => {
                return acc + (cur.amount_after_extra || 0)
            }, 0);
            let self = this;
            return {
                amount: amount,
                amount_after_extra: amount_after_extra,
                discount: self._merchandise_discount || 0,
                amount_after_discount: amount_after_extra - (self._merchandise_discount || 0)
            }
        }

        get total () {
            let self = this;
            let amount = self.warranty.total.amount + self.repair_maintain.total.amount + self.sum_merchandise.amount;
            let amount_after_extra = self.warranty.total.amount + self.repair_maintain.total.amount_after_extra + self.sum_merchandise.amount_after_extra;
            let discount = self.warranty.total.discount + self.repair_maintain.total.discount;
            let sale_discount = self.repair_maintain.total.sale_discount + self.sum_merchandise.discount

            let before_vat = (self.warranty.total.amount_after_discount + self.repair_maintain.total.amount_after_discount +
                self.sum_merchandise.amount_after_discount
            ) ;

            let vat_cost = (self.vat_percent * before_vat / 100) || 0;
            let after_vat = before_vat + vat_cost;

            return {
                amount: amount,
                amount_after_extra: amount_after_extra,
                discount: discount,
                sale_discount: sale_discount,
                before_vat: before_vat,
                vat_cost: vat_cost,
                after_vat: after_vat
            }
        }

        calculateDiscount = () => {
            let rate_work_repair = (this.repair_maintain.repair.work.amount_after_extra + this.repair_maintain.repair.work.discount) / (this.wr_service_contract.repair_maintain.repair.work.amount_after_extra + this.wr_service_contract.repair_maintain.repair.work.discount);
            this._work_repair_discount = rate_work_repair * this.wr_service_contract.work_repair_discount;

            let rate_service_repair = (this.repair_maintain.repair.service.amount_after_extra + this.repair_maintain.repair.service.discount) / (this.wr_service_contract.repair_maintain.repair.service.amount_after_extra + this.wr_service_contract.repair_maintain.repair.service.discount);
            this._service_repair_discount = rate_service_repair * this.wr_service_contract.service_repair_discount;

            let rate_item_repair = (this.repair_maintain.repair.item.amount_after_extra + this.repair_maintain.repair.item.discount) / (this.wr_service_contract.repair_maintain.repair.item.amount_after_extra + this.wr_service_contract.repair_maintain.repair.item.discount);
            this._item_repair_discount = rate_item_repair * this.wr_service_contract.item_repair_discount;

            let rate_work_maintain = (this.repair_maintain.maintain.work.amount_after_extra + this.repair_maintain.maintain.work.discount) / (this.wr_service_contract.repair_maintain.maintain.work.amount_after_extra + this.wr_service_contract.repair_maintain.maintain.work.discount);
            this._work_maintain_discount = rate_work_maintain * this.wr_service_contract.work_maintain_discount;

            let rate_item_maintain = (this.repair_maintain.maintain.item.amount_after_extra + this.repair_maintain.maintain.item.discount) / (this.wr_service_contract.repair_maintain.maintain.item.amount_after_extra + this.wr_service_contract.repair_maintain.maintain.item.discount);
            this._item_maintain_discount = rate_item_maintain * this.wr_service_contract.item_maintain_discount;

            let rate_merchandise = (this.sum_merchandise.amount_after_extra) / (this.wr_service_contract.sum_merchandise.amount_after_extra);
            this._merchandise_discount = rate_merchandise * this.wr_service_contract.merchandise_discount;

            let rate_market_cost = (this.repair_maintain.repair.amount_after_discount + this.repair_maintain.maintain.amount_after_discount + this.sum_merchandise.amount_after_discount) / (this.wr_service_contract.repair_maintain.repair.amount_after_discount + this.wr_service_contract.repair_maintain.maintain.amount_after_discount + this.wr_service_contract.sum_merchandise.amount_after_discount);
            this._market_cost = rate_market_cost * this.wr_service_contract.market_cost;
        }

        // II - sửa chữa - bảo dưỡng
        set service_repair_discount (value) {
            this._service_repair_discount =  value ? parseNumberString(value) : 0;;
        }

        get service_repair_discount () {
            return roundNumber(this._service_repair_discount || 0, 0).toLocaleString('en');
        }

        set item_repair_discount (value) {
            this._item_repair_discount = value ? parseNumberString(value) : 0;
        }

        get item_repair_discount () {
            return roundNumber(this._item_repair_discount || 0, 0).toLocaleString('en');
        }

        set work_maintain_discount (value) {
            this._work_maintain_discount = value ? parseNumberString(value) : 0;
        }

        get work_maintain_discount () {
            return roundNumber(this._work_maintain_discount || 0, 0).toLocaleString('en');
        }

        set item_maintain_discount (value) {
            this._item_maintain_discount = parseNumberString(value);
        }

        get item_maintain_discount () {
            return roundNumber(this._item_maintain_discount || 0, 0).toLocaleString('en');
        }


        set work_repair_discount (value) {
            this._work_repair_discount = value ? parseNumberString(value) : 0;
        }

        get work_repair_discount () {
            return this._work_repair_discount ? roundNumber(this._work_repair_discount, 0).toLocaleString('en') : 0;
        }

        set merchandise_discount (value) {
            this._merchandise_discount = value ? parseNumberString(value) : 0;

        }

        get merchandise_discount () {
            return this._merchandise_discount ? roundNumber(this._merchandise_discount, 0).toLocaleString('en') : 0;
        }



        // phần tổng hợp thông tin thanh toán






        // action change
        changeDeputy () {
            let self = this;
            let deputy = this.customer.deputies.find(val => val.id == self.customer_deputy_id);
            this.customer_deputy_name = deputy?.name;
            this.customer_deputy_role = deputy?.role;
        }

        // tính phân bổ

        get input_extra_cost() {
            return this._input_extra_cost ? this._input_extra_cost.toLocaleString('en') : '';
        }

        set input_extra_cost(value) {
            this._input_extra_cost = parseNumberString(value);
        }

        get input_extra_cost_product_extend() {
            return this._input_extra_cost_product_extend ? this._input_extra_cost_product_extend.toLocaleString('en') : '';
        }

        set input_extra_cost_product_extend(value) {
            this._input_extra_cost_product_extend = parseNumberString(value);
        }

        get input_extra_cost_merchandises() {
            return this._input_extra_cost_merchandises ? this._input_extra_cost_merchandises.toLocaleString('en') : '';
        }

        set input_extra_cost_merchandises(value) {
            this._input_extra_cost_merchandises = parseNumberString(value);
        }

        // phân bổ gửi giá dịch vụ sửa chữa bảo dưỡng
        allocationExtraCostRepair() {
            if (this.extra_cost_type == "1") {
                let repair_service_quantity = this.product_repairs.reduce((acc, cur) => {
                    let sum = cur.choose_services.reduce((acc1, cur1) => {
                        return acc1 + (cur1.quantity || 0);
                    }, 0);
                    return acc + sum;
                }, 0);

                let repair_product_quantity = this.product_repairs.reduce((acc, cur) => {
                    let sum = cur.choose_product_items.reduce((acc1, cur1) => {
                        return acc1 + (cur1.quantity || 0);
                    }, 0);
                    return acc + sum;
                }, 0);

                let total_repair_quantity = repair_service_quantity + repair_product_quantity;

                let each = this._input_extra_cost / total_repair_quantity;

                this.product_repairs.forEach((product_repair) => {
                    product_repair.choose_services.forEach((service) => {
                        service.price_extra = Math.round(service.quantity * each / 100) * 100;
                    });
                });

                this.product_repairs.forEach((product_repair) => {
                    product_repair.choose_product_items.forEach((product) => {
                        product.price_extra = Math.round(product.quantity * each / 100) * 100;
                    });
                });

            } else {
                let repair_service_price = this.product_repairs.reduce((acc, cur) => {
                    let sum = cur.choose_services.reduce((acc1, cur1) => {
                        return acc1 + (cur1.total_sell_price || 0);
                    }, 0);
                    return acc + sum;
                }, 0);

                let repair_product_price = this.product_repairs.reduce((acc, cur) => {
                    let sum = cur.choose_product_items.reduce((acc1, cur1) => {
                        return acc1 + (cur1.total_sell_price || 0);
                    }, 0);
                    return acc + sum;
                }, 0);

                let total_repair_price = repair_service_price + repair_product_price;

                let each = this._input_extra_cost / total_repair_price;

                this.product_repairs.forEach((product_repair) => {
                    product_repair.choose_services.forEach((service) => {
                        service.price_extra = Math.round(service.total_sell_price * each / 100) * 100;
                    });
                });

                this.product_repairs.forEach((product_repair) => {
                    product_repair.choose_product_items.forEach((product) => {
                        product.price_extra = Math.round(product.total_sell_price * each / 100) * 100;
                    });
                });

            }
        }

        // phân bổ gửi giá thiết bị cần bảo dưỡng
        allocationExtraCostExtendProduct() {
            if (this.extra_cost_product_extend_type == "1") {
                let extend_product_service_quantity = this.extend_products.reduce((acc, cur) => {
                    let sum = cur.services.reduce((acc1, cur1) => {
                        return acc1 + (cur1.quantity || 0);
                    }, 0);
                    return acc + sum;
                }, 0);

                let extend_product_item_quantity = this.extend_products.reduce((acc, cur) => {
                    let sum = cur.services.reduce((acc1, cur1) => {
                        let sum1 = cur1.products.reduce((acc2, cur2) => {
                            return acc2 + (cur2.qty || 0);
                        }, 0);
                        return acc1 + sum1;
                    }, 0);
                    return acc + sum;
                }, 0);

                let total_extend_product_quantity = extend_product_item_quantity;

                let each = this._input_extra_cost_product_extend / total_extend_product_quantity;

                // this.extend_products.forEach((extend_product) => {
                //     extend_product.services.forEach((service) => {
                //         service.price_extra = Math.round(service.quantity * each / 100) * 100;
                //     });
                // });

                this.extend_products.forEach((extend_product) => {
                    extend_product.services.forEach((service) => {
                        service.products.forEach((product) => {
                            product.price_extra = Math.round(product.qty * each / 100) * 100;
                        });

                    });
                });
            } else {
                let extend_product_service_price = this.extend_products.reduce((acc, cur) => {
                    let sum = cur.services.reduce((acc1, cur1) => {
                        return acc1 + (cur1.total_sell_price || 0);
                    }, 0);
                    return acc + sum;
                }, 0);

                let extend_product_item_price = this.extend_products.reduce((acc, cur) => {
                    let sum = cur.services.reduce((acc1, cur1) => {
                        let sum1 = cur1.products.reduce((acc2, cur2) => {
                            return acc2 + (cur2.total_price_origin || 0);
                        }, 0);
                        return acc1 + sum1;
                    }, 0);
                    return acc + sum;
                }, 0);

                let total_extend_product_price = extend_product_item_price;


                let each = this._input_extra_cost_product_extend / total_extend_product_price;

                // this.extend_products.forEach((extend_product) => {
                //     extend_product.services.forEach((service) => {
                //         service.price_extra = Math.round(service.total_sell_price * each / 100) * 100;
                //     });
                // });

                this.extend_products.forEach((extend_product) => {
                    extend_product.services.forEach((service) => {
                        service.products.forEach((product) => {
                            product.price_extra = Math.round(product.total_price_origin * each / 100) * 100;
                        });

                    });
                });
            }
        }

        // phân bổ gửi giá hàng hóa
        allocationExtraCostMerchandises() {
            if (this.extra_cost_merchandises_type == "1") {
                let merchandises_quantity = this.merchandises.reduce((acc, cur) => {
                    return acc + (cur.qty || 0);
                }, 0);

                let each = this._input_extra_cost_merchandises / merchandises_quantity;

                this.merchandises.forEach((merchandise) => {
                    merchandise.price_extra = Math.round(merchandise.qty * each / 100) * 100;
                });


            } else {
                let merchandises_price = this.merchandises.reduce((acc, cur) => {
                    return acc + (cur.amount || 0);
                }, 0);

                let each = this._input_extra_cost_merchandises / merchandises_price;

                this.merchandises.forEach((merchandise) => {
                    merchandise.price_extra = Math.round(merchandise.amount * each / 100) * 100;
                });
            }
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

            this.merchandises.forEach(p => {
                if (p.warning_price_date && (!result || p.warning_price_date < result)) result = p.warning_price_date;
            })

            this.product_repairs.forEach(product_repair => {
                product_repair.choose_product_items.forEach(p => {
                    if (p.warning_price_date && (!result || p.warning_price_date < result)) result = p.warning_price_date;
                })
            })

            this.extend_products.forEach(extend_product => {
                extend_product.services.forEach(service => {
                    service.products.forEach(product => {
                        if (product.warning_price_date && (!result || product.warning_price_date < result)) result = product.warning_price_date;
                    })
                })
            })

            return result;
        }

        get submit_data() {
            return {
                code: this.code,
                warranty_repair_handle_request_id: this.warranty_repair_handle_request_id,
                warranty_repair_request_id: this.warranty_repair_request_id,
                wr_information_id: this.wr_information_id,
                wr_information_code: this.wr_information_code,
                wr_service_quotation_id: this.wr_service_quotation_id,
                parent_id: this.parent_id,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_tax_code: this.customer_tax_code,
                // customer_type: this.customer_type,
                customer_mobile: this.customer_mobile,
                customer_address: this.customer_address,
                customer_contact_id:  this.customer?.contact?.id || this.customer_contact_id,
                customer_contact_name: this.customer?.contact?.fullname || this.customer_contact_name,
                customer_contact_phones: this.customer_contact_phones || this.customer.contact?.phones,
                customer_deputy_id: this.customer_deputy_id,
                customer_deputy_name: this.customer_deputy_name,
                customer_deputy_role: this.customer_deputy_role,

                customer_account_number: this.customer_account_number,
                customer_account_name: this.customer_account_name,
                customer_bank_name: this.customer_bank_name,
                customer_bank_province: this.customer_bank_province,
                customer_bank_branch: this.customer_bank_branch,

                company_account_number: this.company_account_number,
                approver_id: this.approver_id,

                receiver_name: this.receiver_name,
                receiver_address: this.receiver_address,
                receiver_mobile: this.receiver_mobile,

                delivery_place: this.delivery_place,
                requester: this.requester,
                department_requester: this.department_requester,

                note: this.note,
                department_reception_id: this.department_reception_id,
                quotation_term: this.quotation_term,
                footer: this.footer,
                vat_percent: this.vat_percent || 0,
                vat_cost: this.total.vat_cost || 0,
                // vat_warranty_cost: this.vat_warranty_cost,
                total_before_vat: this.total.before_vat,
                total_after_vat: this.total.after_vat || 0,

                market_cost: this._market_cost || 0,

                contract_type: this.contract_type,
                template: this.template,
                has_invoice: 0,

                merchandise_discount: this._merchandise_discount || 0,
                work_repair_discount: this._work_repair_discount || 0,
                service_repair_discount: this._service_repair_discount || 0,
                item_repair_discount: this._item_repair_discount || 0,
                work_maintain_discount: this._work_maintain_discount || 0,
                item_maintain_discount: this._item_maintain_discount || 0,

                signer_id: this.signer?.id || this.signer_id,
                signer_role_id: this.signer_role_id,

                product_repairs: this.product_repairs.map(val => val.submit_data),
                product_warrantys: this.product_warrantys.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                extend_products: this.extend_products.map(val => val.submit_data),
                merchandises: this.merchandises.map(val => val.submit_data),
                payments: this.payments.map(val => val.submit_data),
                date_of_entering: this.date_of_entering,
                summary_cost: this.summary_cost,
                warranty: this.warranty,
                repair_maintain: this.repair_maintain,
                sum_merchandise: this.sum_merchandise,
                total: this.total,
                comment: this.comment,
            }
        }

        get contract_type() {
            return this._contract_type;
        }

        set contract_type(value) {
            if (value == this._contract_type) return this._contract_type = value;
            let tmp = this._contract_type;
            this._contract_type = value;
            if (!this.template) {
                this.setTemplate();
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn thay đổi loại hợp đồng, thông tin mẫu in sẽ bị thay đổi!",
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
                        self._contract_type = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                            $('.select2').trigger('change');
                        }
                    }
                })
            }
        }

        setTemplate() {
            if (!this.customer_type || !this.contract_type)
                this.template = '';
            else {
                let template_id = this.contract_type;
                let template = (this.contract_types.find(val=>val.id == template_id) || {}).template;
                this.template = template;
            }
            if (this.scope)
                this.scope.$applyAsync();
        }
    }
</script>
