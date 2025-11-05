@include('partials.classes.IncomeExpenditure.BillAdjustDeptRequestDetailItem')
<script>
    class BillAdjustDeptRequestDetail extends BaseChildClass {

        before(form) {
            this._items = [];
        }

        after(form) {
            if (!this._money_old) {
                this._money_old = 0;
            }
        }

        get has_exportable() {
            if (this.contract_old_type == 3 || this.contract_old_type == 7) return true;
            return false;
        }

        get is_valid () {
            let sum_money_new = this._items.reduce((acc, cur) => {
                return acc + (cur._money_new ? parseFloat(cur._money_new) : 0);
            }, 0);
            if (this._money_old < sum_money_new) {
                return false;
            }
            return true;
        }

        set money_old(value) {
            this._money_old = value ? parseNumberString(value, true) : 0;
        }

        get money_old() {
            return this._money_old ? roundNumber(this._money_old).toLocaleString('en') : 0;
        }

        set items (value) {
            this._items = (value || []).map(val => new BillAdjustDeptRequestDetailItem(val, this));
        }

        get items () {
            return this._items;
        }

        addItem() {
            this._items.push(new BillAdjustDeptRequestDetailItem({}, this));
        }

        removeItem(index) {
            this._items.splice(index, 1);
        }

        get validateBeginMoneyFrom()
        {
            if (this.is_begin == 1 && this._money_old > this.has_begin) {
                return false;
            }
            return true;
        }

        get validateDebtMoneyTo()
        {
            let status = true;
            this._items.map(val => {
                if (!val.validateDebtMoneyTo) {
                    status = false;
                    return;
                }
            })
            return status;
        }


        get submit_data() {
            return {
                bill_income_report_detail_id: this.bill_income_report_detail_id,
                customer_old_name: this.customer_old_name ?? '',
                customer_old_id: this.customer_old_id ?? '',
                contract_old_code: this.contract_old_code ?? "",
                contract_old_id: this.contract_old_id ?? '',
                contract_old_type: this.contract_old_type ?? '',
                contract_old_created_by: this.contract_old_created_by ?? '',
                money_old: this._money_old,
                exportable_id: this.exportable_id,
                exportable_code: this.exportable_code,
                exportable_type: this.exportable_type,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                is_begin: this.is_begin ? 1 : 0,
                items: this._items.map(val => val.submit_data)
            }
        }

        showModalProductExportRequest = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Phiếu yêu cầu xuất hàng",
                    ajax: {
                        url: "{!! route('searchProductExportRequest') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.contract_id = self.contractable_id;
                            d.contract_type = self.contractable_type;
                            d.type = self.parent.bill_income_report_id ? 'create_adjust_ignore_promotion' : 'create_adjust';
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
                    self.exportable_id = obj.id;
                    self.exportable_code = obj.code_raw;
                    self.exportable_type = obj.exportable_type;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm thành công');
                }).open();
        };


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
                if (self.customer_old_id != obj.id) {
                    self.contractable_id = '';
                    self.contractable_type = '';
                    self.contract_old_id = '';
                    self.contract_old_code = '';
                    self.contract_old_created_by = '';
                    self.contract_old_type = '';
                }
                self.customer_old_id = obj.id;
                self.customer_old_name = obj.code +' - '+ obj.fullname;

                self.parent.scope.$applyAsync();
                toastr.success('Thêm khách hàng thành công!');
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
                        self.contractable_id = response.data.id;
                        self.contractable_type = obj.contractable_type;
                        self.contract_old_id = response.data.id;
                        self.contract_old_code = response.data.code;
                        self.contract_old_created_by = response.data.contract_created_by;
                        self.contract_old_type = response.data.contract_type || null;
                        self.has_begin = response.data.has_begin;
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.parent.scope);
        };

        chooseContract = () => {
            let self = this;
            if (!this.customer_old_id) {
                toastr.warning('Chưa chọn khách hàng');
                return false;
            }
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer = self.customer_old_id;
                        d.type = 'create_bill_adjust_dept_request';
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
                self.addDetail(obj);
            }).open();
        };

        chooseFastContract = (index) => {
            $('#chooseFastContract').modal('show');
            this.scope.detailIndex = index;
            this.scope.search = {
                customer_id: '',
                contract_code: ''
            }
            this.scope.contracts = [];
            triggerSelect2();
            this.scope.$applyAsync();
        }
    }
</script>
