@include('partials.classes.order.OrderSummaryCost')
@include('partials.classes.order.OrderSummaryProductCustomerDetail2')
@include('partials.classes.order.OrderSummaryProductDetail2')
@include('partials.classes.order.OrderSummaryProduct2')
@include('partials.classes.order.OrderSummaryPromotion2')
@include('partials.classes.order.OrderSummaryPayment')
@include('partials.classes.order.OrderShipping')
<script>
    class OrderSummary2 {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'pi_date', 'payments'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
			this.currencies = currencies;
			this.payment_methods = BUY_CONTRACT_PAYMENT_METHODS;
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
			this.payments = (form.payments && form.payments.length) ? form.payments : [new OrderSummaryPayment({percent: 100}, this)];
            if (this.mode == 'create') {
                this.getData();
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
            if (value) this._products = value.map(val => new OrderSummaryProduct2(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        get manufacture_name () {
            return this._products[0] ? this._products[0].product.manufacture.name : '';
        }

        get total_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_price;
            }, 0)
        }

        get previous_total_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.previous_total_price;
            }, 0)
        }

        get supplier_rowspan() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.supplier_rowspan + 1;
            }, 0);
        }

        getData() {
            let self = this;
            let  acc = [];
            (this.order_notifications || []).forEach(function (order_notify) {
                let value = order_notify.data;
                if (value) {
                    value.forEach(function(cur) {
                        let key = `${cur.product_id}-${cur.unit_id}`;
                        if (!acc[key]) {
                            acc[key] = {
                                model_id: cur.model_id,
                                model_name: cur.model_name,
                                all_barcodes: cur.all_barcodes,
                                price: cur.price,
                                product_id: cur.product_id,
                                product_name: cur.product.english_name || cur.product_name,
                                english_name: cur.product.english_name,
                                adjusted_qty: 0,
                                qty: 0,
                                addition: 0,
                                order_company_qty: 0,
                                details: [],
                                unit_id: cur.unit_id,
                                unit_name: cur.unit.english_name || cur.unit_name,
                                english_unit_name: cur.unit.english_name,
                                code: cur.code,
                                product: cur.product,
                                unit_coefficient: cur.unit_coefficient,
                                origin_name: cur.origin_name,
                                origin_id: cur.origin_id,
                                listed_price: cur.listed_price,
                            }
                        }
                        // acc[key].adjusted_qty += Number(cur.qty);
                        // acc[key].qty += Number(cur.qty);
                        // acc[key].addition += Number(cur.order_company_qty);
                        // acc[key].order_company_qty += Number(cur.order_company_qty);
                        // cur.order_request.qty = cur.qty;
                        // cur.order_request.order_request = {...cur.order_request};
                        cur.customers.forEach(val => {
                            val.type = 1;
                            val.detail_id = val.id;
                            val.adjusted_qty = val.qty;
                            val.request_note = val.note;
                            val.note = '';
                            val.order_request = cur.order_request;
                            acc[key].details.push(val);
                        })
                        if (cur.order_company_qty > 0) {
                            acc[key].details.push({
                                order_request2_id: cur.order_request.id,
                                order_request: cur.order_request,
                                qty: Number(cur.order_company_qty),
                                adjusted_qty: Number(cur.order_company_qty),
                                type: 2
                            });
                        }
                    });
                }
            });
            this.products = Object.keys(acc).map(key => acc[key]);
        }

        getAddData() {
            let self = this;
            let  acc = [];
            let  add_products = [];

            (this.add_order_notifications || []).forEach(function (order_notify) {
                let value = order_notify.data;
                if (value) {
                    value.forEach(function(cur) {
                        let key = `${cur.product_id}-${cur.unit_id}`;
                        if (!acc[key]) {
                            acc[key] = {
                                model_id: cur.model_id,
                                model_name: cur.model_name,
                                all_barcodes: cur.all_barcodes,
                                price: cur.price,
                                product_id: cur.product_id,
                                product_name: cur.product.english_name || cur.product_name,
                                english_name: cur.product.english_name,
                                adjusted_qty: 0,
                                qty: 0,
                                addition: 0,
                                order_company_qty: 0,
                                details: [],
                                unit_id: cur.unit_id,
                                unit_name: cur.unit.english_name || cur.unit_name,
                                english_unit_name: cur.unit.english_name,
                                code: cur.code,
                                product: cur.product,
                                unit_coefficient: cur.unit_coefficient,
                                origin_name: cur.origin_name,
                                origin_id: cur.origin_id,
                                listed_price: cur.listed_price,
                            }
                        }
                        // acc[key].adjusted_qty += Number(cur.qty);
                        // acc[key].qty += Number(cur.qty);
                        // acc[key].addition += Number(cur.order_company_qty);
                        // acc[key].order_company_qty += Number(cur.order_company_qty);
                        // cur.order_request.qty = cur.qty;
                        // cur.order_request.order_request = {...cur.order_request};
                        cur.customers.forEach(val => {
                            val.type = 1;
                            val.detail_id = val.id;
                            val.adjusted_qty = val.qty;
                            val.request_note = val.note;
                            val.note = '';
                            val.order_request = cur.order_request;
                            acc[key].details.push(val);
                        })
                        if (cur.order_company_qty > 0) {
                            acc[key].details.push({
                                order_request2_id: cur.order_request.id,
                                order_request: cur.order_request,
                                qty: Number(cur.order_company_qty),
                                adjusted_qty: Number(cur.order_company_qty),
                                type: 2
                            });
                        }
                    });
                }
            });
            add_products = Object.keys(acc).map(key => acc[key]);
            add_products.forEach(val => {
                this.products.push(new OrderSummaryProduct2(val, this))
            });
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new OrderSummaryCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new OrderSummaryCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

		get shippings() {
            return this._shippings || [];
        }

        set shippings(value) {
            this._shippings = (value || []).map(val => new OrderShipping(val, this));
        }

        addShipping() {
            if (!this._shippings) this._shippings = [];
            this._shippings.push(new OrderShipping({}, this));
        }

        removeShipping(index) {
            this._shippings.splice(index, 1);
        }

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new OrderSummaryPromotion2(val, this));
        }

        addPromotion(product) {
            if (!this._promotions) this._promotions = [];
            this._promotions.push(new OrderSummaryPromotion2(product, this));
        }

        removePromotion(index) {
            this._promotions.splice(index, 1);
        }

        get is_valid() {
            return !this.products.find(val => val.total_qty < 0 || !val.is_valid);
        }

        get is_adjusted() {
            return this.products.find(val => val.is_adjusted)
        }

        get contacts() {
            if (!this.suppliers || !this.supplier_id) return [];
            return this.suppliers.find(val => val.id == this.supplier_id).contacts;
        }

        get submit_data() {
            return {
                order_notifications: this.order_notifications.map(val => val.id),
                approver_id: this.approver ? this.approver.id : null,
                products: this.products.map(val => val.submit_data),
                note: this.note
            }
        }

        get is_init() {
            return this.mode == 'create';
        }

        get approve_data() {
            return {
                approver_comment: this.approver_comment,
                products: this.products.map(val => val.submit_data),
            };
        }

        removeOrderNotify (index, order_notify) {
            let products = [];
            order_notify.data.forEach(obj => {
                products.push(...this.products.filter(val => {
                    return (
                        val.product_id != obj.product_id &&
                        val.unit_id != obj.unit_id &&
                        !val.details.map(detail => detail.order_request2_id).includes(obj.order_request.id)
                    );
                }))
            });
            this.order_notifications.splice(index, 1);
            this.products = products;
            // this.getData();
        }

        chooseOrderNotifyModal () {
            let self = this;
            new BaseSearchModal({
                title: 'Luồng đặt hàng nhập khẩu',
                ajax: {
                    url: "{!! route('orderNotification2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.brand = self.brand.id;
                        d.manufacture = self.manufacture.id;
                        d.status = 2;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'created_at', orderable: true, title: "Ngày tạo"},
                    {data: 'brand', orderable: false, title: "Thường hiệu"},
                    {data: 'expired_date', orderable: false, title: "Ngày hết hạn"},
                    {data: 'request_count', orderable: false, title: "Số phiếu yêu cầu"},
                ],
                // search_columns: [
                //     {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                //     {data: 'money_debt_from', search_type: "currency", placeholder: "Từ ngày"},
                //     {data: 'money_debt_to', search_type: "currency", placeholder: "Đến ngày"},
                // ]
            },
            function(obj) {
                self.addOrderNotification(obj);
            }).open();
        }

        addOrderNotification (obj) {
            let self = this;
            self.add_order_notifications = [];
            if ((self.order_notifications || []).find(val => val.id == obj.id)) {
                toastr.warning('Luồng đặt hàng đã được chọn');
                return false;
            }
            sendRequest({
                type: 'get',
                url: `/admin/orders/order_notification2/${obj.id}/getDataForSummary`,
                success: function(response) {
                    if (response.success) {
                        self.order_notifications.push(response.data.notification);
                        self.add_order_notifications.push(response.data.notification);
                        console.log(self.order_notifications);
                        self.getAddData();
                        self.brand = response.data.brand;
                        self.manufacture = response.data.manufacture,
                        self.approver = response.approver,
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading.submit = false;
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

		get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new OrderSummaryPayment(val, this));
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new OrderSummaryPayment({percent: this.remain_percent}, this));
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
            if (!this.payments) return this.total_price;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.total_price - payed;
        }

		updateGuarantee(product) {
			if (product == this.products[0]) {
				for (let i = 1; i < this.products.length; i++) {
					let p = this.products[i];
					p.guarantee = product.guarantee;
				}
			}
		}

        updateExpectedPort(product, index) {
            if (index == 0) {
                this.products.map((val) => {
                    if (product != val) {
                        val.expected_port = product.expected_port;
                    }
                    return val;
                })
            }

        }

        updateExpectedTime(product, index) {
            if (index == 0) {
                this.products.map((val) => {
                    if (product != val) {
                        val.expected_time = product.expected_time;
                    }
                    return val;
                })
            }

		}

        updateDeliveryExpectedTime(product, index) {
            if (index == 0) {
                this.products.map((val) => {
                    if (product != val && index == 0) {
                        val.delivery_expected_time = product.delivery_expected_time;
                    }
                    return val;
                })
            }
        }
    }
</script>
