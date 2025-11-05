<script>
    class BillIncomeReportDetail extends BaseChildClass {

        before(form) {
            this.is_begin = 0
        }

        after(form) {
            if (this.parent.type == 1 && !this.account_has) {
                this.account_has = 22;
            }
            if (this.parent.type == 2 && !this.account_has) {
                this.account_has = 99;
            }

        }

        set money(value) {
            if (this.parent.is_foreign) {
                this._money = value ? parseNumberStringForeign(value) : 0;
            } else {
                this._money = value ? parseNumberString(value) : 0;
            }
            this.money_exchange = this._money * this.parent._exchange_rate;
        }

        get money() {
            if (this.parent.is_foreign) {
                return this._money ? numberToStringForeign(this._money) : 0;
            }
            return this._money ? roundNumberToString(this._money, 0) : 0;
        }

        set money_exchange (value) {
           this._money_exchange = value ? parseNumberString(value, true) : 0;
        }

        get money_exchange () {
            return this._money_exchange ? roundNumberToString(this._money_exchange, 0) : 0;
        }

        set money_adjusted(value) {
            if (this.parent.is_foreign) {
                this._money_adjusted = value ? parseNumberStringForeign(value) : 0;
            } else {
                this._money_adjusted = value ? parseNumberString(value, true) : 0;
            }
            this.money_adjusted_exchange = this._money_adjusted * this.parent._exchange_rate;
        }

        get money_adjusted() {
            if (this.parent.is_foreign) {
                return this._money_adjusted ? numberToStringForeign(this._money_adjusted) : 0;
            }
            return this._money_adjusted ? roundNumberToString(this._money_adjusted) : 0;
        }

        set money_adjusted_exchange (value) {
            this._money_adjusted_exchange = value ? parseNumberString(value, true) : 0
        }

        get money_adjusted_exchange () {
            return this._money_adjusted_exchange ? roundNumberToString(this._money_adjusted_exchange, 0) : 0;
        }

        get money_remain () {
            return this._money - this._money_adjusted;
        }

        get money_remain_exchange () {
            return this._money_exchange - this._money_adjusted_exchange;
        }

        set need_adjust_dept(value) {
            this._need_adjust_dept = value;
        }

        get need_adjust_dept() {
            return this._need_adjust_dept;
        }

        get allow_checked () {
            if (this.money_remain > 0) {
                return true;
            }
            return false;
        }

        get account_name () {
            let indexObj = ACCOUNTS.findIndex(val => val.id == this.account_has);
            if (indexObj != -1) {
                return ACCOUNTS[indexObj].account_name;
            }
            return null;
        }

        get validateDebtMoney()
        {
            if (this.is_begin == 1 && this._money_exchange > this.debt_begin) {
                return false;
            }
            return true;
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                supplier_id: this.supplier_id,
                object_id: this.object_id,
                object_code: this.object_code,
                object_type: this.object_type,
                account_has: this.account_has,
                note: this.note,
                money: this._money,
                money_exchange: this._money_exchange,
                is_begin: this.is_begin ? 1 : 0,
                is_rule_contract: this.is_rule_contract,
                export_requestable_id: this.export_requestable_id,
                export_requestable_code: this.export_requestable_code,
                export_requestable_type: this.export_requestable_type,
            }
        }

        clearData = () => {
            let arr = ['object_id', 'object_code'];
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
                    self.customer_code = obj.code;
                    self.customer_name = obj.fullname;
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
                    console.log(obj);
                    self.supplier_id = obj.id;
                    self.supplier_code = obj.code;
                    self.supplier_name = obj.fullname;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm nhà cung cấp thành công!');
                }).open();
        };

        addDetail = (obj) => {
            let self = this;
            let url = '';

            url = `/admin/contracts/${obj.id}/getDataForBillAdjustDeptRequest?type=${obj.type}`;

            sendRequest({
                type: 'GET',
                url: url,
                success: function(response) {
                    if (response.success) {
                        self.object_code = response.data.code;
                        self.object_id = response.data.id;
                        self.object_type = obj.contractable_type;
                        self.is_rule_contract = obj.contract_type == 3;
                        self.contract_created_by = response.data.contract_created_by;
                        self.debt_begin = response.data.debt_begin;
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.parent.scope);
        };

        addDetailProductExport = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/warehouse/product_exports/${obj.id}/getDataForBillIncomeReport`,
                success: function(response) {
                    if (response.success) {
                        self.object_id = response.data.id;
                        self.object_code = response.data.code;
                        self.object_type = response.data.object_type;
                        self.contract_created_by = response.data.contract_created_by;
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
                        d.type = 'bill_income_report';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                    {data: 'created_by', title: "NVKD"},
                    {data: 'department_name', title: "Phòng ban"},
                    {data: 'created_at', title: "Ngày lập"},
                    // {data: 'payed_cost', title: "Giá trị hợp đồng"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
                    {data: 'created_by_name', search_type: "text", placeholder: "NVKD"},
                    {data: 'department_name', search_type: "text", placeholder: "Phòng ban"},
                ]
            }, function(obj) {
                let status = true;
                self.parent._details.forEach(function (detail) {
                    if (detail.object_id == obj.id) {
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

        chooseProductExport = () => {
            let self = this;
            if (!this.supplier_id) {
                toastr.warning('Chưa chọn nhà cung cấp');
                return false;
            }
            new BaseSearchModal({
                title: "Phiếu xuất hàng",
                ajax: {
                    url: "{!! route('productExport.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.supplier_id = self.supplier_id;
                        d.type = 'bill_income_report_supplier';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã phiếu"},
                    {data: 'sum_amount_after_extra_after_vat', title: "Tổng giá trị"},
                    {data: 'created_at', title: "Ngày lập"},
                    {data: 'created_by', title: "Người lập"},
                    {data: 'requester', title: "Người yêu cầu"},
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
                    toastr.warning('Phiếu đã tồn tại!')
                    return false;
                }
                self.addDetailProductExport(obj);
            }).open();
        } ;

        showModalProductExportRequest = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Phiếu yêu cầu xuất hàng",
                    ajax: {
                        url: "{!! route('searchProductExportRequest') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.contract_id = self.object_id;
                            d.contract_type = self.object_type;
                            d.type = 'create_adjust_ignore_promotion';
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã phiếu"},
                        {data: 'created_at', title: "Ngày tạo"},
                    ],
                    search_columns: [
                        {
                            data: 'type_export', search_type: "select", placeholder: "Loại yêu cầu xuất",
                            column_data: [
                                {id: 1, name: 'Yêu cầu xuất hàng'},
                                {id: 2, name: 'Yêu cầu xuất bán hàng mượn'},
                            ]
                        },
                        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},

                    ]
                },
                function(obj) {
                    self.export_requestable_id = obj.id;
                    self.export_requestable_code = obj.code_raw;
                    self.export_requestable_type = obj.exportable_type;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm thành công');
                }).open();
        };
    }
</script>
