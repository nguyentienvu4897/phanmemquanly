@include('partials.classes.IncomeExpenditure.BillIncomeRequestDetailProductExportRequest');
<script>
    class BillIncomeRequestDetail extends BaseChildClass {

        before(form) {
                        this._product_export_requests = [];
        }

        after(form) {
                    }

        set dept_after_income_money(value) {
            this._dept_after_income_money = parseNumberStringWithDecimal(value);
        }

        get dept_after_income_money() {
            return this._dept_after_income_money ? numberWithDecimal(this._dept_after_income_money) : 0;
        }

        set income_money_request(value) {
            this._income_money_request = value ? parseNumberStringWithDecimal(value) : 0;
            if (this._income_money_request > this.dept_after_income_money_foreign && this.is_income_begin) {
                this._income_money_request = this.dept_after_income_money_foreign;
            }
            this._income_money_request_exchange = this._income_money_request * this.parent._exchange_rate;
        }

        get dept_after_income_money_foreign() {
            return (this._dept_after_income_money || 0) / this.parent._exchange_rate;
        }

        get income_money_request() {
            return this._income_money_request ? numberWithDecimal(this._income_money_request) : 0;
        }

        set income_money_request_exchange (value) {
            this._income_money_request_exchange = value ? parseNumberStringWithDecimal(value) : 0
        }

        get income_money_request_exchange () {
            this._income_money_request_exchange = this._income_money_request * this.parent._exchange_rate;
            return this._income_money_request_exchange ? numberWithDecimal(this._income_money_request_exchange) : 0;
        }

        set income_money_real_exchange (value) {
            this._income_money_real_exchange = value ? parseNumberStringWithDecimal(value) : 0
        }

        get income_money_real_exchange () {
            return this._income_money_real_exchange ? numberWithDecimal(this._income_money_real_exchange) : 0;
        }

        set income_money_real (value) {
            this._income_money_real = value ? parseNumberStringWithDecimal(value) : 0
            this._income_money_real_exchange = this._income_money_real * this.parent._exchange_rate;
        }

        get income_money_real() {
            return this._income_money_real ? numberWithDecimal(this._income_money_real) : 0;
        }

        set product_export_requests(value) {
            this._product_export_requests = (value || []).map(val => new BillIncomeRequestDetailProductExportRequest(val, this));
        }

        get product_export_requests() {
            return this._product_export_requests;
        }

        set contract_type(value) {
            this._contract_type = value;
        }

        get contract_type() {
            return this._contract_type;
        }

        addProductExportRequest() {
            this._product_export_requests.push(new BillIncomeRequestDetailProductExportRequest({}, this));
        }

        removeProductExportRequest(index) {
            this._product_export_requests.splice(index, 1);
        }

        get can_income_money() {
            return this._product_export_requests.reduce((acc, cur) => {
                return acc + parseFloat(cur._allocated_value || 0);
            }, 0);
        }

        get is_valid_money() {
            if (this._contract_type == 3 && !this.is_income_begin) {
                return this._income_money_request == this.can_income_money;
            }
            return true;
        }

        changeTypeIncomeBegin() {
            let self = this;
            let url = `/admin/contracts/${self.object_id}/getDataForBillIncomeRequest?is_income_begin=${this.is_income_begin ? 1 : 0}`;
            sendRequest({
                type: 'GET',
                url,
                success: function(response) {
                    if (response.success) {
                        for (let key in response.data) {
                            self[key] = response.data[key];
                        }
                        if (self._income_money_request > self.dept_after_income_money_foreign && self.is_income_begin) {
                            self._income_money_request = self.dept_after_income_money_foreign;
                            self._income_money_request_exchange = self._income_money_request * self.parent._exchange_rate
                        }
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.parent.scope);
        }
        get submit_data() {
            return {
                note: this.note,
                customer_name: this.customer_name,
                customer_id: this.customer_id,
                supplier_id: this.supplier_id,
                employee_id: this.employee_id,
                object_id: this.object_id,
                object_code: this.object_code,
                object_type: this.object_type,
                income_money_request: this._income_money_request,
                income_money_request_exchange: this._income_money_request_exchange,
                                is_income_begin: this.is_income_begin ? 1 : 0,
                contract_type: this.contract_type,
                product_export_requests: this._product_export_requests.map(val => val.submit_data)
            }
        }

        handAllocated() {
            let income_money_request = this._income_money_request;
            this._product_export_requests.forEach((detail, index) => {
                if (income_money_request === 0) return;
                if (this._product_export_requests.length - 1 == index) {
                    detail.allocated_value = income_money_request;
                } else {
                    if (detail.can_income_money > income_money_request) {
                        detail.allocated_value = income_money_request;
                    } else {
                        detail.allocated_value = detail.can_income_money;
                    }
                }
                income_money_request -= detail._allocated_value;
            })
        }

        clearData = () => {
            let arr = ['object_id', 'object_code', 'dept_after_income_money', 'income_money_request', 'note'];
            let self = this;
            arr.forEach(function (item) {
                self[item] = '';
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
                self.resetObject();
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
                self.supplier_name = obj.fullname;
                self.supplier_code = obj.code;
                self.resetObject();
                self.parent.scope.$applyAsync();
                toastr.success('Thêm nhà cung cấp thành công!');
            }).open();
        };

        chooseEmployee = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Nhân viên",
                    ajax: {
                        url: "{!! route('employee.searchData') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã nhân viên"},
                        {data: 'fullname', title: "Tên nhân viên"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                        {data: 'name', search_type: "text", placeholder: "Tên nhân viên"},
                    ]
                },
                function(obj) {
                    self.clearData();
                    self.employee_id = obj.id;
                    self.employee_name = obj.fullname;
                    self.employee_code = obj.code;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm nhân viên thành công!');
                }).open();
        };

        addDetail = (obj) => {
            let self = this, url;

            url = `/admin/contracts/${obj.id}/getDataForBillIncomeRequest?type=${obj.type}`;

            sendRequest({
                type: 'GET',
                url,
                success: function(response) {
                    self.is_income_begin = false;
                    if (response.success) {
                        self.object_code = response.data.object_code;
                        self.object_id = response.data.object_id;
                        self.object_type = response.data.object_type;
                        self.dept_after_income_money = response.data.dept_after_income_money;
                        self.contract_created_by = response.data.contract_created_by;
                        // self.contract_type = response.data.contract_type || null;
                        self._product_export_requests = [];
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.parent.scope);
        };

        resetObject = () => {
            let self = this;
            self.object_code = '';
            self.object_id = '';
            self.object_type = '';
            self.dept_after_income_money = 0;
            self.contract_created_by = '';
            self.contract_type = '';
            self._product_export_requests = [];
        }

        addDetailProductExportRequest = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/warehouse/product_export_requests/${obj.id}/getDataForBillIncomeRequest`,
                success: function(response) {
                    if (response.success) {
                        self.dept_after_income_money = response.data.dept_after_income_money;
                        self.object_id = response.data.id;
                        self.object_code = response.data.code;
                        self.object_type = response.data.object_type;
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.parent.scope);
        };

        showModalChooseContract = () => {
            let self = this;
            if (!this.customer_id) {
                toastr.warning('Chưa chọn khách hàng');
                return false;
            }
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer = self.customer_id;
                        d.type = 'create_bill_income';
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
                    if (detail.object_id == obj.contractable_id && detail.object_type == obj.contractable_type) {
                        status = false;
                    }
                });
                if (!status) {
                    toastr.warning('Hợp đồng đã tồn tại!')
                    return false;
                }
                self.addDetail(obj);
            }).open();
        } ;

        chooseModalChooseBuyContract = () => {
            let self = this;
            if (!this.supplier_id) {
                toastr.warning('Chưa chọn nhà cung cấp');
                return false;
            }
            new BaseSearchModal({
                title: "Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer = self.supplier_id;
                        d.type = 'create_bill_income_by_supplier';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Hợp đồng"},
                    {data: 'created_at', title: "Ngày lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                ]
            }, function(obj) {
                let status = true;
                self.parent._details.forEach(function (detail) {
                    if (detail.object_id == obj.contractable_id && detail.object_type == obj.contractable_type) {
                        status = false;
                    }
                });
                if (!status) {
                    toastr.warning('Hợp đồng đã tồn tại!')
                    return false;
                }
                console.log(obj);
                self.addDetail(obj);
            }).open();
        } ;

        chooseProductExportRequest = () => {
            let self = this;
            if (!this.supplier_id) {
                toastr.warning('Chưa chọn nhà cung cấp');
                return false;
            }
            new BaseSearchModal({
                title: "Chọn phiếu yêu cầu xuất",
                ajax: {
                    url: "{!! route('productExportRequest.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.supplier_id = self.supplier_id;
                        d.type = 'bill_income_request_supplier';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã phiếu"},
                    {data: 'created_at', title: "Ngày lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                ]
            }, function(obj) {
                let status = true;
                self.parent._details.forEach(function (detail) {
                    if (detail.object_id == obj.id) {
                        status = false;
                    }
                });
                if (!status) {
                    toastr.warning('Phiếu yêu cầu xuất đã tồn tại!')
                    return false;
                }
                self.addDetailProductExportRequest(obj);
            }).open();
        } ;
    }
</script>
