@include('partials.classes.IncomeExpenditure.BillPaymentRequestDetailProductExportRequest');
<script>
    class BillPaymentRequestDetail extends BaseChildClass {

        before(form) {
            this._product_export_requests = [];
            this.no_set = ['product_export_requests', 'payment_money_real_exchange', 'payment_money_request_exchange', 'payment_money_manage_exchange', 'payment_money_accountant_debt_exchange', 'payment_money_chief_accountant_exchange'];
            this.need_payment = true;
        }

        after(form) {
            if (this.mode == 'show') {
                if (this.parent.status == 2) {
                    this.payment_money_manage = form.payment_money_request;
                }
                if (this.parent.status == 3) {
                    this.payment_money_accountant_debt = form.payment_money_manage;
                }
                if (this.parent.status == 4 || this.parent.status == 5) {
                    this.payment_money_chief_accountant = form.payment_money_accountant_debt;
                }
            }
            this.product_export_requests = form.product_export_requests;
            this.works = @json(App\Model\Accounting\Work::getByCode());
            if (!isUndefined(form.need_payment)) {
                this.need_payment = !!form.need_payment;
            }

        }

        set payment_money(value) {
            this._payment_money = value ? parseNumberString(value) : 0;
        }

        get payment_money() {
            return this._payment_money ? roundNumber(this._payment_money).toLocaleString('en') : 0;
        }

        get payment_money_foreign() {
            return roundNumber((this._payment_money || 0) / this.parent._exchange_rate, 2);
        }

        // set payment_money_request(value) {
        //     this._payment_money_request = value ? parseNumberStringWithDecimal(value) : 0;
        //     if (this._payment_money_request > this.payment_money_foreign && !arrayInclude([10,3,6,1], this.parent.type) && this.mode != 'show' ) {
        //         this._payment_money_request = this.payment_money_foreign;
        //     }
        //     this._payment_money_request_exchange = parseFloat(this._payment_money_request) * this.parent._exchange_rate;
        // }

        // get payment_money_request() {
        //     return this._payment_money_request ? numberWithDecimal(this._payment_money_request) : 0;
        // }

        get payment_money_request() {
            if (this.payment_money_request_dot) return !isUndefined(this._payment_money_request) ? this._payment_money_request.toLocaleString('en') + this.payment_money_request_dot : '';
            return !isUndefined(this._payment_money_request) ? this._payment_money_request.toLocaleString('en') : '';
        }

        set payment_money_request(value) {
            if (this.parent.type_money_id != 1) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payment_money_request_dot = match_dot ? match_dot[0] : null;
            }
            this._payment_money_request = roundNumber(parseNumberString(value), 2);
            if (this._payment_money_request > this.payment_money_foreign && !arrayInclude([10,3,6,1], this.parent.type) && this.mode != 'show' ) {
                this._payment_money_request = this.payment_money_foreign;
            }
            this._payment_money_request_exchange = parseFloat(this._payment_money_request) * this.parent._exchange_rate;
        }

        // set payment_money_request_exchange (value) {
        //     this._payment_money_request_exchange = value ? parseNumberString(value) : 0
        // }

        get payment_money_request_exchange () {
            this._payment_money_request_exchange = this._payment_money_request * this.parent._exchange_rate;
            return this._payment_money_request_exchange ? roundNumber(this._payment_money_request_exchange, 0).toLocaleString('en') : 0;
        }

        // set payment_money_real_exchange (value) {
        //     this._payment_money_real_exchange = value ? parseNumberString(value) : 0
        // }

        get payment_money_real_exchange () {
            this._payment_money_real_exchange = this._payment_money_real * this.parent._exchange_rate;
            return this._payment_money_real_exchange ? roundNumber(this._payment_money_request_exchange, 0).toLocaleString('en') : 0;
        }

        set payment_money_real (value) {
            if (this.parent.type_money_id != 1) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payment_money_real_dot = match_dot ? match_dot[0] : null;
            }
            this._payment_money_real = roundNumber(parseNumberString(value), 2);
            this._payment_money_real_exchange = this._payment_money_real * this.parent._exchange_rate;
        }

        get payment_money_real() {
            if (this.payment_money_real_dot) return !isUndefined(this._payment_money_real) ? this._payment_money_real.toLocaleString('en') + this.payment_money_real_dot : '';
            return !isUndefined(this._payment_money_real) ? this._payment_money_real.toLocaleString('en') : '';
        }

        // tổng cước
        set total_cost_transition(value) {
            this._total_cost_transition = value ? parseNumberString(value) : 0;
        }

        get total_cost_transition() {
            return this._total_cost_transition ? roundNumber(this._total_cost_transition).toLocaleString('en') : 0;
        }

        // số tiền đã thanh toán loại chi vận chuyển
        set money_payed(value) {
            this._money_payed = value ? parseNumberString(value) : 0;
        }

        get money_payed() {
            return this._money_payed ? roundNumber(this._money_payed).toLocaleString('en') : 0;
        }

        set contract_type(value) {
            this._contract_type = value;
        }

        get contract_type() {
            return this._contract_type;
        }

        set payment_money_manage (value) {
            if (this.parent.type_money_id != 1) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payment_money_manage_dot = match_dot ? match_dot[0] : null;
            }
            this._payment_money_manage = roundNumber(parseNumberString(value), 2);
            if (this._payment_money_manage > this._payment_money_request) {
                this._payment_money_manage = this._payment_money_request;
            }
            this._payment_money_manage_exchange = this._payment_money_manage * this.parent._exchange_rate;
        }

        get payment_money_manage() {
            if (this.payment_money_manage_dot) return !isUndefined(this._payment_money_manage) ? this._payment_money_manage.toLocaleString('en') + this.payment_money_manage_dot : '';
            return !isUndefined(this._payment_money_manage) ? this._payment_money_manage.toLocaleString('en') : '';
        }

        // set payment_money_manage(value) {
        //     this._payment_money_manage = value ? parseNumberStringWithDecimal(value) : 0
        //     if (this._payment_money_manage > this._payment_money_request) {
        //         this._payment_money_manage = this._payment_money_request;
        //     }
        //     this._payment_money_manage_exchange = this._payment_money_manage * this.parent._exchange_rate;
        // }

        // get payment_money_manage () {
        //     return this._payment_money_manage ? numberWithDecimal(this._payment_money_manage) : 0;
        // }

        // set payment_money_manage_exchange(value) {
        //     this._payment_money_manage_exchange = value ? parseNumberStringWithDecimal(value) : 0
        // }

        get payment_money_manage_exchange () {
            this._payment_money_manage_exchange = this._payment_money_manage * this.parent._exchange_rate;
            return this._payment_money_manage_exchange ? roundNumber(this._payment_money_manage_exchange, 0).toLocaleString('en') : 0;
        }

        // get payment_money_manage_exchange () {
        //     this._payment_money_manage_exchange = this._payment_money_manage * this.parent._exchange_rate;
        //     return this._payment_money_manage_exchange ? numberWithDecimal(this._payment_money_manage_exchange) : 0;
        // }

        set payment_money_accountant_debt (value) {
            if (this.parent.type_money_id != 1) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payment_money_accountant_debt_dot = match_dot ? match_dot[0] : null;
            }
            this._payment_money_accountant_debt = roundNumber(parseNumberString(value), 2);
            if (this._payment_money_accountant_debt > this._payment_money_manage) {
                this._payment_money_accountant_debt = this._payment_money_manage;
            }
            this._payment_money_accountant_debt_exchange = this._payment_money_accountant_debt * this.parent._exchange_rate;
        }

        get payment_money_accountant_debt() {
            if (this.payment_money_accountant_debt_dot) return !isUndefined(this._payment_money_accountant_debt) ? this._payment_money_accountant_debt.toLocaleString('en') + this.payment_money_accountant_debt_dot : '';
            return !isUndefined(this._payment_money_accountant_debt) ? this._payment_money_accountant_debt.toLocaleString('en') : '';
        }


        // set payment_money_accountant_debt(value) {
        //     this._payment_money_accountant_debt = value ? parseNumberStringWithDecimal(value) : 0
        //     if (this._payment_money_accountant_debt > this._payment_money_manage) {
        //         this._payment_money_accountant_debt = this._payment_money_manage;
        //     }
        //     this._payment_money_accountant_debt_exchange = this._payment_money_accountant_debt * this.parent._exchange_rate;
        // }

        // get payment_money_accountant_debt () {
        //     return this._payment_money_accountant_debt ? numberWithDecimal(this._payment_money_accountant_debt) : 0;
        // }

        // set payment_money_accountant_debt_exchange(value) {
        //     this._payment_money_accountant_debt_exchange = value ? parseNumberStringWithDecimal(value) : 0
        // }

        get payment_money_accountant_debt_exchange () {
            this._payment_money_accountant_debt_exchange = this._payment_money_accountant_debt * this.parent._exchange_rate;
            return this._payment_money_accountant_debt_exchange ? roundNumber(this._payment_money_accountant_debt_exchange, 0).toLocaleString('en') : 0;
        }


        // get payment_money_accountant_debt_exchange () {
        //     this._payment_money_accountant_debt_exchange = this._payment_money_accountant_debt * this.parent._exchange_rate;
        //     return this._payment_money_accountant_debt_exchange ? numberWithDecimal(this._payment_money_accountant_debt_exchange) : 0;
        // }

        set payment_money_chief_accountant (value) {
            if (this.parent.type_money_id != 1) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payment_money_chief_accountant_dot = match_dot ? match_dot[0] : null;
            }
            this._payment_money_chief_accountant = roundNumber(parseNumberString(value), 2);
            if (this._payment_money_chief_accountant > this._payment_money_accountant_debt) {
                this._payment_money_chief_accountant = this._payment_money_accountant_debt;
            }
            this._payment_money_chief_accountant_exchange = this._payment_money_chief_accountant * this.parent._exchange_rate;
        }

        get payment_money_chief_accountant() {
            if (this.payment_money_chief_accountant_dot) return !isUndefined(this._payment_money_chief_accountant) ? this._payment_money_chief_accountant.toLocaleString('en') + this.payment_money_chief_accountant_dot : '';
            return !isUndefined(this._payment_money_chief_accountant) ? this._payment_money_chief_accountant.toLocaleString('en') : '';
        }


        // set payment_money_chief_accountant(value) {
        //     this._payment_money_chief_accountant = value ? parseNumberStringWithDecimal(value) : 0
        //     if (this._payment_money_chief_accountant > this._payment_money_accountant_debt) {
        //         this._payment_money_chief_accountant = this._payment_money_accountant_debt;
        //     }
        //     this._payment_money_chief_accountant_exchange = this._payment_money_chief_accountant * this.parent._exchange_rate;
        // }

        // get payment_money_chief_accountant () {
        //     return this._payment_money_chief_accountant ? numberWithDecimal(this._payment_money_chief_accountant) : 0;
        // }

        // set payment_money_chief_accountant_exchange(value) {
        //     this._payment_money_chief_accountant_exchange = value ? parseNumberStringWithDecimal(value) : 0
        // }

        get payment_money_chief_accountant_exchange () {
            this._payment_money_chief_accountant_exchange = this._payment_money_chief_accountant * this.parent._exchange_rate;
            return this._payment_money_chief_accountant_exchange ? roundNumber(this._payment_money_chief_accountant_exchange, 0).toLocaleString('en') : 0;
        }

        set product_export_requests (value) {
            this._product_export_requests = (value || []).map(val => new BillPaymentRequestDetailProductExportRequest(val, this));
        }

        get product_export_requests () {
            return this._product_export_requests;
        }

        addProductExportRequest () {
            this._product_export_requests.push(new BillPaymentRequestDetailProductExportRequest({}, this));
        }

        removeProductExportRequest (index) {
            this._product_export_requests.splice(index, 1);
        }

        get sum_allocated_value() {
            return this._product_export_requests.reduce((acc, cur) => {
                return acc + (cur._allocated_value || 0);
            }, 0);
        }

        get is_valid_money() {
            // if (this.contract_type == 3 && !this.is_payment_begin) {
            //     let request_money = 0;

            //     if (this.parent.status == 2) {
            //         request_money = this._payment_money_manage || 0;
            //     } else if (this.parent.status == 3) {
            //         request_money = this._payment_money_accountant_debt || 0;
            //     } else if (this.parent.status == 4) {
            //         request_money = this._payment_money_chief_accountant || 0;
            //     } else {
            //         request_money = this._payment_money_request || 0;
            //     }


            //     return request_money == this.sum_allocated_value;
            // }
            return true;
        }

        changeTypePaymentBegin() {
            let self = this;
            if (self.parent.type == 3 && !self.work_id) {
                toastr.warning('Chưa chọn mã vụ việc');
                return false;
            }
            let url = `/admin/contracts/${self.contractable_id}/getDataForBillPaymentRequest?type=${self.parent.type}&is_payment_begin=${self.is_payment_begin ? 1 : 0}`;
            sendRequest({
                type: 'GET',
                url,
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        for (let key in response.data) {
                            self[key] = response.data[key];
                        }
                    } else {
                        self.payment_money = response.data.payment_money;
                        // self.payment_money = 1000000;
                        toastr.warning(response.message);
                    }
                    if (self._payment_money_request > self._payment_money && self.is_payment_begin) {
                        self._payment_money_request = self._payment_money;
                        self._payment_money_request_exchange = self._payment_money_request * self.parent._exchange_rate
                    }
                }
            }, self.parent.scope);
        }




        get submit_data() {
            return {
                note: this.note,
                customer_name: this.customer_name,
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                supplier_id: this.supplier_id,
                supplier_name: this.supplier_name,
                supplier_code: this.supplier_code,
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contract_code: this.contract_code,
                type_contract_import: this.type_contract_import,
                contract_type: this.contract_type,
                payment_money: this._payment_money || 0,
                payment_money_foreign: this.payment_money_foreign,
                payment_money_request: this._payment_money_request || 0,
                payment_money_request_exchange: this._payment_money_request_exchange || 0,
                payment_money_manage: this._payment_money_manage || 0,
                payment_money_manage_exchange: this._payment_money_manage_exchange || 0,
                payment_money_accountant_debt: this._payment_money_accountant_debt || 0,
                payment_money_accountant_debt_exchange: this._payment_money_accountant_debt_exchange || 0,
                payment_money_chief_accountant: this._payment_money_chief_accountant || 0,
                payment_money_chief_accountant_exchange: this._payment_money_chief_accountant_exchange || 0,
                is_payment_begin: this.is_payment_begin ? 1 : 0,
                work_id: this.work_id,
                product_export_requests: this._product_export_requests.map(val => val.submit_data),

                delivery_trip_id: this.delivery_trip_id,
                delivery_trip_code: this.delivery_trip_code,
                other_delivery_trip_id: this.other_delivery_trip_id,
                other_delivery_trip_code: this.other_delivery_trip_code,
                delivery_trip_accounting_id: this.delivery_trip_accounting_id,
                delivery_trip_accounting_code: this.delivery_trip_accounting_code,
                other_delivery_trip_accounting_id: this.other_delivery_trip_accounting_id,
                other_delivery_trip_accounting_code: this.other_delivery_trip_accounting_code,
                total_cost_transition: this._total_cost_transition,
                need_payment: this.need_payment ? 1 : 0,

            }
        }

        clearData = (ignores = []) => {
            let arr = ['contractable_id', 'contractable_type', 'contract_code', 'payment_money', 'payment_money_request', 'note', 'work_id'];
            let self = this;
            arr.forEach(function (item) {
                if (!ignores.includes(item)) {
                    self[item] = '';
                }
            });
        }

        chooseCustomer = () => {
            let self = this;
            new BaseSearchModal({
                title: "Khách hàng",
                ajax: {
                    url: "{!! route('searchCustomer') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'all';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã khách hàng"},
                    {data: 'fullname', title: "Tên khách hàng"},
                    {data: 'customer_type', title: "Loại khách hàng"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã khách hàng"},
                    {data: 'fullname', search_type: "text", placeholder: "Tên khách hàng"},
                ]
            },
            function(obj) {
                self.clearData();
                self.customer_id = obj.id;
                self.customer_name = obj.fullname;
                self.customer_code = obj.code;
                self.parent.scope.$applyAsync();
                toastr.success('Thêm khách hàng thành công!');
            }).open();
        };

        chooseSupplier = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Nhà cung cấp",
                    ajax: {
                        url: "{!! route('suppliers.searchData') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã nhà cung cấp"},
                        {data: 'fullname', title: "Tên nhà cung cấp"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã nhà cung cấp"},
                        {data: 'name', search_type: "text", placeholder: "Tên nhà cung cấp"},
                    ]
                },
                function(obj) {
                    self.clearData();
                    self.supplier_id = obj.id;
                    self.supplier_code = obj.code;
                    self.supplier_name = obj.fullname;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm nhà cung cấp thành công!');
                }).open();
        };

        chooseEmployee = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Khách hàng",
                    ajax: {
                        url: "{!! route('employee.searchData') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã khách hàng"},
                        {data: 'fullname', title: "Tên khách hàng"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã khách hàng"},
                        {data: 'fullname', search_type: "text", placeholder: "Tên khách hàng"},
                    ]
                },
                function(obj) {
                    self.clearData();
                    self.employee_id = obj.id;
                    self.employee_code = obj.code;
                    self.employee_name = obj.fullname;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm khách hàng thành công!');
                }).open();
        };

        addDetail = (obj) => {
            let self = this, url, request_type = obj.type;
            let work_id = '';
            let employee_id = '';
            if (self.parent.type == 6) {
                work_id = self.works['TTHHD'] || '';
                employee_id = self.parent.creator_id;
            } else {
                work_id = self.work_id || '';
            }
            let params = `?type=${self.parent.type}&work_id=${work_id}&employee_id=${employee_id}`;
            let supplier_id = self.parent.type_payment == 1 ? self.supplier_id : self.parent.supplier_id;
            if (request_type === 'wr_contract') {
                url = `/admin/customer-care/warranty_repair_contracts/${obj.id}/getDataForBillPaymentRequest${params}`;
            } else if (request_type === 'opening_contract') {
                url = `/admin/accounting/opening-contracts/${obj.id}/getDataForBillPaymentRequest${params}`;
            } else if (request_type === 'firm_contract') {
                url = `/admin/sale/firm-contracts/${obj.id}/getDataForBillPaymentRequest${params}`;
            } else if (request_type === 'inland_new') {
                url = `/admin/orders/inland_buy_contract_new/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'buy_contract_2') {
                url = `/admin/orders/buy_contract2/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'inland_buy_contract') {
                url = `/admin/orders/inland_buy_contracts/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'buy_debt_contract_beginnings') {
                url = `/admin/accounting/buy-debt-contract-beginning/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'buy_service_contracts') {
                url = `/admin/orders/buy-service-contract/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'insurance_principle_forms') {
                url = `/admin/insurance/form-insurance/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'warehouse_import') {
                url = `/admin/warehouse/warehouse_imports/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            } else if (request_type === 'warehouse_export') {
                url = `/admin/warehouse/warehouse_exports/${obj.id}/getDataForBillPaymentRequest?supplier_id=${supplier_id}`;
            }

            sendRequest({
                type: 'GET',
                url: url,
                success: function(response) {
                    if (response.success) {
                        self.contractable_id = response.data.id;
                        self.contractable_type = obj.contract_costable_type || obj.contractable_type;
                        self.contract_code = response.data.code;
                        self.payment_money = response.data.payment_money;
                        self.contract_type = obj.type;
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.parent.scope);
        };

        showModalChooseContract = () => {
            let self = this;
            if (!this.customer_id && this.parent.type_payment == 1 && this.parent.type != 6) {
                toastr.warning('Chưa chọn khách hàng');
                return false;
            }
            if (!this.parent.customer_id && this.parent.type_payment == 2 && this.parent.type != 6) {
                toastr.warning('Chưa chọn khách hàng');
                return false;
            }
            if (this.parent.type == 3 && !this.work_id) {
                toastr.warning('Chưa chọn mã vụ việc');
                return false;
            }
            let type = '';
            if (this.parent.type == 2 || this.parent.type == 3) {
                type = 'create_bill';
            } else if (this.parent.type == 6) {
                type = 'payment_TTHHD'
            }

            let customer = '';
            if (this.parent.type_payment == 2) {
                customer = self.parent.customer_id;
            } else {
                customer = self.customer_id;
            }

            let search_columns = [
                {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
            ];

            if (self.parent.type == 6) {
                search_columns.push(
                    {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'}
                )
            }

            let columns = [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                {data: 'created_at', title: "Ngày lập"},
            ];

            if (self.parent.type == 6) {
                columns = [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                    {data: 'customer', title: "Khách hàng"},
                    {data: 'created_at', title: "Ngày lập"},
                ]
            }

            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        if (customer) {
                            d.customer = customer;
                        }
                        d.type = type;
                    }
                },
                language: i18nDataTable,
                columns: columns,
                search_columns: search_columns
            }, function(obj) {
                let status = true;
                self.parent._details.forEach(function (detail) {
                    if (detail.contractable_id == obj.id && detail.contractable_type == obj.contract_costable_type && self.parent.type == 3 && self.work_id == detail.work_id) {
                        status = false;
                    }
                    if (detail.contractable_id == obj.id && detail.contractable_type == obj.contract_costable_type && self.parent.type != 3) {
                        status = false;
                    }
                });
                if (!status) {
                    toastr.warning('Hợp đồng đã tồn tại!')
                    return false;
                }
                self.addDetail(obj);
            }).open();
        };

        showModalChooseContractImport = () => {
            let self = this;
            if (!this.supplier_id && this.parent.type_payment == 1) {
                toastr.warning('Chưa chọn nhà cung cấp');
                return false;
            }
            if (!this.parent.supplier_id && this.parent.type_payment == 2) {
                toastr.warning('Chưa chọn nhà cung cấp');
                return false;
            }

            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchContractForPaymentSupplier') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.supplier_id = self.parent.type_payment == 1 ? self.supplier_id : self.parent.supplier_id;
                        d.supplier = self.parent.type_payment == 1 ? self.supplier_id : self.parent.supplier_id;
                        d.type = 'payment_supplier';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                    {data: 'created_at', title: "Ngày lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
                ]
            }, function(obj) {
                let status = true;
                self.parent._details.forEach(function (detail) {
                    if (detail.contractable_id == obj.id && detail.supplier_id == obj.supplier_id) {
                        status = false;
                    }
                });
                if (!status) {
                    toastr.warning('Hợp đồng đã tồn tại!')
                    return false;
                }
                self.addDetail(obj);
            }).open();
        };
    }
</script>
