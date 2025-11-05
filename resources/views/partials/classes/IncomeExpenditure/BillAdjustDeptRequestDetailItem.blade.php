<script>
    class BillAdjustDeptRequestDetailItem extends BaseChildClass {

        before(form) {
        }

        after(form) {
        }

        get has_exportable() {
            if (this.contract_new_type == 3 || this.contract_new_type == 7) return true;
            return false;
        }

        set money_new(value) {
            this._money_new = value ? parseNumberString(value) : 0;
            if (this._money_new > this.money_available) {
                this._money_new = this.money_available;
            }
        }

        get money_new() {
            return this._money_new ? roundNumber(this._money_new).toLocaleString('en') : 0;
        }

        get money_available () {
            let total = this.parent.items.reduce((acc, cur) => {
                if (cur != this) {
                    return acc + cur._money_new || 0;
                } else {
                    return acc + 0;
                }
            }, 0)
            return this.parent._money_old - total;
        }

        get validateDebtMoneyTo()
        {
            if (this.is_begin == 1 && this._money_new > this.debt_begin) {
                return false;
            }
            return true;
        }

        get submit_data() {
            return {
                customer_new_name: this.customer_new_name,
                customer_new_id: this.customer_new_id,
                contract_new_id: this.contract_new_id,
                contract_new_code: this.contract_new_code,
                contract_new_type: this.contract_new_type,
                money_new: this._money_new,
                contract_new_created_by: this.contract_new_created_by,
                exportable_id: this.exportable_id,
                exportable_code: this.exportable_code,
                exportable_type: this.exportable_type,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                is_begin: this.is_begin ? 1 : 0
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
                            d.type = self.parent.parent.bill_income_report_id ? 'create_adjust_ignore_promotion' : 'create_adjust';
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã phiếu"},
                        {data: 'created_at', title: "Ngày tạo"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                        {
                            data: 'type_export', search_type: "select", placeholder: "Loại yêu cầu xuất",
                            column_data: [
                                {id: 1, name: 'Yêu cầu xuất hàng'},
                                {id: 2, name: 'Yêu cầu xuất bán hàng mượn'},
                            ]
                        },
                    ]
                },
                function(obj) {
                    self.exportable_id = obj.id;
                    self.exportable_code = obj.code_raw;
                    self.exportable_type = obj.exportable_type;
                    self.parent.scope.$applyAsync();
                    toastr.success('Thêm thành công');
                    // self.addProductExportRequest(obj);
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
                if (self.customer_new_id != obj.id) {
                    self.contractable_id = '';
                    self.contractable_type = '';
                    self.contract_new_id = '';
                    self.contract_new_code = '';
                    self.contract_new_created_by = '';
                    self.contract_new_type = '';
                }
                self.customer_new_id = obj.id;
                self.customer_new_name = obj.code +' - '+ obj.fullname;
                self.parent.scope.$applyAsync();
                toastr.success('Thêm khách hàng thành công!');
            }).open();
        };

        addDetail = (obj) => {
            let self = this;

            let url = `/admin/contracts/${obj.id}/getDataForBillAdjustDeptRequest?type=${obj.type}`;

            sendRequest({
                type: 'GET',
                url: url,
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        self.contractable_id = response.data.id;
                        self.contractable_type = obj.contractable_type;
                        self.contract_new_id = response.data.id;
                        self.contract_new_code = response.data.code;
                        self.contract_new_created_by = response.data.contract_created_by;
                        self.contract_new_type = response.data.contract_type || null;
                        self.debt_begin = response.data.debt_begin;
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.parent.scope);
        };

        chooseContract = () => {
            let self = this;
            if (!this.customer_new_id) {
                toastr.warning('Chưa chọn khách hàng');
                return false;
            }
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer = self.customer_new_id;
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
        } ;
    }
</script>
