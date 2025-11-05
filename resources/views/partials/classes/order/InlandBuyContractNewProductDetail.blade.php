<script>
    class InlandBuyContractNewProductDetail {
        constructor(item, parent = null) {
        	this.no_set = ['delivery_expected_time', 'expected_time'];
            this.parent = parent;

            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this._date_needed = item.date_needed;
                this._delivery_expected_time_pi = item.delivery_expected_time_pi;
                this._delivery_expected_time = item.delivery_expected_time;
                this._expected_time = item.expected_time;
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

        get price() {
            if (this._price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this._price_dot : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : '';
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._price_dot = match_dot ? match_dot[0] : null;
            if (parseNumberString(value) > this.price_pi) value = this.price_pi;
            this._price = roundNumber(parseNumberString(value), 4);
        }

        get amount() {
            return roundNumber((this._qty * this._price) || 0, 2);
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

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }


        get vat_cost () {
            return (this.vat_percent || 0) * this.amount / 100
        }

        get canReOrder() {
            return this.status == 1 && this.is_arrived_notify == 0;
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
                        url: "{{ route('inlandBuyContractNew.reOrder') }}",
                        data: {
                            type: type,
                            inland_buy_contract_new_detail_id: self.id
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



        get submit_data() {
            return {
                inland_purchase_invoice_customer_id: this.inland_purchase_invoice_customer_id,
                inland_order_request_new_id: this.order_request?.id,
                inland_order_request_new_detail_id: this.inland_order_request_new_detail_id,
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
                vat_percent: this.vat_percent,
            }
        }
    }
</script>
