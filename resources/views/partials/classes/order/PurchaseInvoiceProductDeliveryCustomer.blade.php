<script>
    class PurchaseInvoiceProductDeliveryCustomer {
        constructor(form, parent) {
        	this.no_set = ['expected_time', 'expected_port', 'date_needed', 'delivery_expected_time', 'method'];
            this.parent = parent;
            this.kpi_orders = @json(App\Model\Product\ManufactureKpiOrder::getData());
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.method = form.method;
            this.shipping_methods = SHIPPING_METHODS;
            this.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            this._expected_time = form.expected_time;
            this._expected_port = form.expected_port;
            this._delivery_expected_time = form.delivery_expected_time;
            if (form.date_needed) {
                this._date_needed = form.date_needed;
            }
            this.contract_qty = this.qty - this.contracted_qty;
            this.need_create_contract = true;
        }

        set qty (value) {
            let self = this;
            if (value < 0) value = 0;
            if (value > this.order_qty) value = this.order_qty;
            this._qty = Number(value);

        }

        get qty () {
            return this._qty || 0;
        }

        set request_note (value) {
            this._request_note = value;
        }

        get request_note () {
            return this._request_note || this.detail?.note;
        }

        set date_needed (value) {
            this._date_needed = value;
        }

        get date_needed () {
            return this._date_needed || this.detail?.date_needed;
        }

        set contract_qty (value) {
            if (value > (this.qty - this.contracted_qty)) value = this.qty - this.contracted_qty;
            this._contract_qty = value;
        }

        get contract_qty() {
            return this._contract_qty || 0;
        }

        get delivery_expected_time() {
            if (!this._delivery_expected_time) return null;
            return moment(this._delivery_expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set delivery_expected_time(value) {
            if (!value) return this._delivery_expected_time = null;
            this._delivery_expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            this.calculateExpectedPort();
            this.calculateExpectedTime();
        }

        get expected_port() {
            if (!this._expected_port) return null;
            return moment(this._expected_port, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_port(value) {
            if (!value) return this._expected_port = null;
            this._expected_port = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            this.calculateExpectedTime();
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set method (value) {
            let self = this;
            this._method = value;
            let form = this.parent.parent.parent;
            if (value) {
                this.kpi_order = this.kpi_orders.find(val => val.manufacture_id == form?.order_summary2?.manufacture?.id && val.method == self.method);
            }
        }

        get method () {
            return this._method;
        }


        calculateExpectedPort() {
            let form = this.parent.parent.parent;
            if (this.kpi_order && this._delivery_expected_time) {
                let number_date_add = (this.kpi_order.date_contract || 0) + (this.kpi_order.date_delivery_inland || 0) + (this.kpi_order.date_delivery_foreign || 0);
                this._expected_port = moment(this._delivery_expected_time, "YYYY-MM-DD").add(number_date_add, 'days').format('YYYY-MM-DD');
            }
        }

        calculateExpectedTime() {
            let form = this.parent.parent.parent;
            if (this.kpi_order && this._expected_port) {
                let number_date_add = (this.kpi_order.date_expected_time || 0);
                this._expected_time = moment(this._expected_port, "YYYY-MM-DD").add(number_date_add, 'days').format('YYYY-MM-DD');
            }
        }

        autoFillExpectedPort = (productIndex, deliveryIndex) => {
            let self = this;
            if (productIndex == 0 && deliveryIndex == 0) {
                self.parent.parent.parent.products.forEach(function (product) {
                    product.deliveries.forEach(function (delivery) {
                        delivery.customers.forEach(function (customer) {
                            customer.expected_port = self.expected_port;
                        })
                    })
                })
            }
        }

        autoFillExpectedTime = (productIndex, deliveryIndex) => {
            let self = this;
            if (productIndex == 0 && deliveryIndex == 0) {
                self.parent.parent.parent.products.forEach(function (product) {
                    product.deliveries.forEach(function (delivery) {
                        delivery.customers.forEach(function (customer) {
                            customer.expected_time = self.expected_time;
                        })
                    })
                })
            }
        }

        autoFillDelivery = (productIndex, deliveryIndex) => {
            let self = this;
            if (productIndex == 0 && deliveryIndex == 0) {
                self.parent.parent.parent.products.forEach(function (product) {
                    product.deliveries.forEach(function (delivery) {
                        delivery.customers.forEach(function (customer) {
                            customer.delivery_expected_time = self.delivery_expected_time;
                        })
                    })
                })
            }
        }

        autoFillShippingMethod = (productIndex, deliveryIndex) => {
            let self = this;
            if (productIndex == 0 && deliveryIndex == 0) {
                self.parent.parent.parent.products.forEach(function (product) {
                    product.deliveries.forEach(function (delivery) {
                        delivery.customers.forEach(function (customer) {
                            customer.method = self.method;
                            customer.calculateExpectedPort();
                            customer.calculateExpectedTime();
                        })
                    })
                })
            }
        }

        autoFillGroupEndPort = (productIndex, deliveryIndex) => {
            let self = this;
            if (productIndex == 0 && deliveryIndex == 0) {
                self.parent.parent.parent.products.forEach(function (product) {
                    product.deliveries.forEach(function (delivery) {
                        delivery.customers.forEach(function (customer) {
                            customer.group_end_port_id = self.group_end_port_id;
                            customer.calculateExpectedPort();
                            customer.calculateExpectedTime();
                        })
                    })
                })
            }
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                order_request2_id: this.order_request2_id,
                order_request_detail2_id: this.detail_id || this.order_request_detail2_id,
                method: this.method,
                group_end_port_id: this.group_end_port_id,
                order_qty: this.order_qty,
                qty: this.qty,
                type: this.type || 1,
                expected_port: this._expected_port,
                expected_time: this._expected_time,
                delivery_expected_time: this._delivery_expected_time,
                request_note: this._request_note || this.detail?.note,
                date_needed: this._date_needed || this.detail?.date_needed,
            }
        }
    }
</script>
