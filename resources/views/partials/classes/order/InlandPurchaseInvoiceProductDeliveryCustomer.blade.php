<script>
    class InlandPurchaseInvoiceProductDeliveryCustomer {
        constructor(form, parent) {
        	this.no_set = ['expected_time', 'date_needed', 'delivery_expected_time'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.contract_qty = this.qty - this.contracted_qty;
            this.need_create_contract = true;
            this._expected_time = form.expected_time;
            this._delivery_expected_time = form.delivery_expected_time;
            if (form.date_needed) {
                this._date_needed = form.date_needed;
            }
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

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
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
            let time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            if (time < moment().format('YYYY-MM-DD')) {
                toastr.warning('Ngày dự kiến giao phải chọn ngày tương lai');
                return false;
            }
            this._delivery_expected_time = time;
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            let time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            if (time < moment().format('YYYY-MM-DD')) {
                toastr.warning('Ngày dự kiến về kho phải chọn ngày tương lai');
                return false;
            }
            this._expected_time = time;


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


        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                inland_order_request_new_id: this.inland_order_request_new_id,
                inland_order_request_new_detail_id: this.detail_id || this.inland_order_request_new_detail_id,
                method: this.method,
                order_qty: this.order_qty,
                qty: this.qty,
                type: this.type || 1,
                expected_time: this._expected_time,
                delivery_expected_time: this._delivery_expected_time,
                request_note: this._request_note || this.detail?.note,
                date_needed: this._date_needed || this.detail?.date_needed,
            }
        }
    }
</script>
