@include('partials.classes.order.InlandOrderSummaryNewCustomerDetail')
@include('partials.classes.order.InlandOrderSummaryNewProductDetail')
@include('partials.classes.order.InlandOrderSummaryNewProduct')
<script>
    class InlandOrderSummaryNew {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'pi_date', 'payments'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
			this.currencies = currencies;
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
            if (value) this._products = value.map(val => new InlandOrderSummaryNewProduct(val, this));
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

        set type (value) {
            this._type = value;
        }

        get type () {
            return this._type;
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
                                product_name: cur.product.name || cur.product_name,
                                english_name: cur.product.english_name,
                                adjusted_qty: 0,
                                qty: 0,
                                addition: 0,
                                order_company_qty: 0,
                                details: [],
                                unit_id: cur.unit_id,
                                unit_name: cur.unit.name || cur.unit_name,
                                english_unit_name: cur.unit.english_name,
                                code: cur.code,
                                product: cur.product,
                                unit_coefficient: cur.unit_coefficient,
                                origin_name: cur.origin_name,
                                origin_id: cur.origin_id,
                                listed_price: cur.listed_price,
                                // order_requests: []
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
                                inland_order_request_new_id: cur.order_request.id,
                                order_request: cur.order_request,
                                qty: Number(cur.order_company_qty),
                                adjusted_qty: Number(cur.order_company_qty),
                                type: 2
                            });
                        }
                        // cur.order_request.customers = cur.customers;
                        console.log(acc[key]);
                    });
                }
            });
            this.products = Object.keys(acc).map(key => acc[key]);
        }



        get is_valid() {
            return !this.products.find(val => val.total_qty < 0 || !val.is_valid);
        }

        get is_adjusted() {
            return this.products.find(val => val.is_adjusted)
        }

        get submit_data() {
            return {
                rule_contract_id: this.rule_contract_id,
                rule_contract_code: this.rule_contract_code,
                supplier_id: this.supplier_id,
                supplier_name: this.supplier_name,
                order_notifications: this.order_notifications.map(val => val.id),
                approver_id: this.approver ? this.approver.id : null,
                products: this.products.map(val => val.submit_data),
                note: this.note,
                type: this.type,
                delivery_address: this.delivery_address
            }
        }

        get is_init() {
            return this.mode == 'init';
        }

        get approve_data() {
            return {
                approver_comment: this.approver_comment,
                products: this.products.map(val => val.submit_data),
            };
        }

        removeOrderNotify (index) {
            this.order_notifications.splice(index, 1);
            this.getData();
        }

        chooseOrderNotifyModal () {
            let self = this;
            new BaseSearchModal({
                title: 'Luồng đặt hàng trong nước',
                ajax: {
                    url: "{!! route('inlandOrderNotificationNew.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.brand = self.brand.id;
                        d.manufacture = self.manufacture.id;
                        d.status = 2;
                        d.type = self.type;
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
            },
            function(obj) {
                self.addOrderNotification(obj);
            }).open();
        }

        addOrderNotification (obj) {
            let self = this;
            if ((self.order_notifications || []).find(val => val.id == obj.id)) {
                toastr.warning('Luồng đặt hàng đã được chọn');
                return false;
            }
            sendRequest({
                type: 'get',
                url: `/admin/orders/inland_order_notification_new/${obj.id}/getDataForSummary`,
                success: function(response) {
                    if (response.success) {
                        self.order_notifications.push(response.data.notification);
                        console.log(self.order_notifications);
                        self.getData();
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

        ruleContractSearch = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Hợp đồng nguyên tắc",
                    ajax: {
                        url: "{!! route('ruleInlandBuyContract.searchData') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.type = 'use';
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
                    self.addRuleContract(obj);
                }).open();
        };

        addRuleContract = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/rule_inland_buy_contracts/${obj.id}/getForPurchaseInvoice`,
                success: function(response) {
                    if (response.success) {

                        let products = [...response.data.products];
                        if (response.data.annexes.length > 0) {
                            response.data.annexes.forEach (annex => {
                                annex.products.forEach (pro => {
                                    let exist = products.find(val => val.product_id == pro.product_id);
                                    if (exist) {
                                        exist.price_after_discount = pro.price_after_discount;
                                        exist.supplier_price = pro.supplier_price;
                                    } else {
                                        products.push(pro);
                                    }
                                })
                            })
                        }

                        let valid = true;
                        self.products.forEach(prod => {
                            let exist = products.find(val => val.product_id == prod.product_id);
                            if (!exist) {
                                valid = false;
                            }
                        })

                        if (!valid) {
                            toastr.warning('Hàng hóa hợp đồng không khớp PO');
                            return false;
                        }

                        self.rule_contract_id = response.data.id;
                        self.rule_contract_code = response.data.code;
                        self.supplier_id = response.data.supplier_id;
                        self.supplier_name = response.data.supplier.fullname;

                        self.products.forEach(pro => {
                            let exist = products.find(val => val.product_id == pro.product_id);
                            if (exist) {
                                pro.price = exist.price_after_discount;
                            }
                        })

                        toastr.success('Thêm thành công');
                    }
                }
            }, self.scope);
        };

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
