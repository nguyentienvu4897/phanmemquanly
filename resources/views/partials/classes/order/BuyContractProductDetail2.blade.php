<script>
    class BuyContractProductDetail2 {
        constructor(item, parent = null) {
        	this.no_set = ['delivery_expected_time', 'expected_time', 'expected_port'];
            this.parent = parent;
            this.kpi_orders = @json(App\Model\Product\ManufactureKpiOrder::getData());
            this.shipping_methods = SHIPPING_METHODS;
            this.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this._date_needed = item.date_needed;
                this._delivery_expected_time_pi = item.delivery_expected_time_pi;
                this._delivery_expected_time = item.delivery_expected_time;
                this._expected_time = item.expected_time;
                this._expected_port = item.expected_port;

            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get available_qty() {
            return this._available_qty || 0;
        }

        set available_qty(value) {
            value = Number(value);
            if (value > (this.qty - this.invoice_qty - this.annex_qty)) value = (this.qty - this.invoice_qty - this.annex_qty);
            this._available_qty = value;
        }

        get price() {
            if (this._price_dot) return !isUndefined(this._price) ? numberWithCommas(this._price) : 0;
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : 0;
        }

        set price(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._price_dot = match_dot ? match_dot[0] : null;
            // if (parseNumberString(value) > this.price_pi) value = this.price_pi;
            this._price = roundDown(parseNumberString(value), 0) + this._price_dot;
        }

        get amount() {
            return roundNumber((this._qty || 0) * (this._price || 0), 2);
        }

        get delivery_expected_time_pi() {
            if (!this._delivery_expected_time_pi) return null;
            return moment(this._delivery_expected_time_pi, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set delivery_expected_time_pi(value) {
            if (!value) return this._delivery_expected_time_pi = null;
            this._delivery_expected_time_pi = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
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

        get delivery_expected_time() {
            if (!this._delivery_expected_time) return null;
            return moment(this._delivery_expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_port(value) {
            if (!value) return this._expected_port = null;
            this._expected_port = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get expected_port() {
            if (!this._expected_port) return null;
            return moment(this._expected_port, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        calculateExpectedPort() {
            let product = this.parent;
            let self = this;
            if (self.method) {
                this.kpi_order = this.kpi_orders.find(val => val.manufacture_id == product.manufacture_id && val.method == self.method);
                if (this.kpi_order && this._delivery_expected_time) {
                    let number_date_add = (this.kpi_order.date_contract || 0) + (this.kpi_order.date_delivery_inland || 0) + (this.kpi_order.date_delivery_foreign || 0);
                    this._expected_port = moment(this._delivery_expected_time, "YYYY-MM-DD").add(number_date_add, 'days').format('YYYY-MM-DD');
                }
            }
        }

        calculateExpectedTime() {
            let product = this.parent;
            let self = this;
            if (self.method) {
                this.kpi_order = this.kpi_orders.find(val => val.manufacture_id == product.manufacture_id && val.method == self.method);
                if (this.kpi_order && this._expected_port) {
                    let number_date_add = (this.kpi_order.date_expected_time || 0);
                    this._expected_time = moment(this._expected_port, "YYYY-MM-DD").add(number_date_add, 'days').format('YYYY-MM-DD');
                }
            }
        }

        get canReOrder() {
            return this.status == 1 && this.invoice_qty == 0;
        }

        reOrder(type) {
            let self = this;
            swal({
                title: "Bạn chắc chắn muốn hủy mục hàng này!",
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
                    sendRequest({
                        type: 'POST',
                        url: "{{ route('buyContract2.reOrder') }}",
                        data: {
                            type: type,
                            buy_contract_detail2_id: self.id
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                self.status = 0;
                            } else {
                                toastr.warning(response.message);
                            }
                        }
                    }, self.parent.parent.scope);
                }
            })
        }

        autoFillDelivery = (productIndex, deliveryIndex) => {
            let self = this;
            if (productIndex == 0 && deliveryIndex == 0) {
                self.parent.parent.products.forEach(function (product) {
                    product.details.forEach(function (delivery) {
                        delivery.delivery_expected_time = self.delivery_expected_time;
                    })
                })
            }
        }

        get submit_data() {
            return {
                purchase_invoice_customer_id: this.purchase_invoice_customer_id,
                order_request2_id: this.order_request?.id,
                order_request_detail2_id: this.order_request_detail2_id,
                delivery_expected_time_pi: this._delivery_expected_time_pi,
                delivery_expected_time: this._delivery_expected_time,
                expected_time: this._expected_time,
                expected_port: this._expected_port,
                method: this.method,
                group_end_port_id: this.group_end_port_id,
                type: this.type,
                customer_id: this.customer_id,
                qty: this.qty,
                price: this._price,
                price_pi: this.price_pi,
                date_needed: this._date_needed,
                request_note: this.request_note,
            }
        }
    }
</script>
