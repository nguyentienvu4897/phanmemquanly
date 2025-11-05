<script>
    class BillAdjustDeptDetail extends BaseChildClass {

        before(form) {
            this.no_set = ['account_name']
        }

        after(form) {
            if (!this.account_id && this.parent.bill_adjust_dept_request_id) {
                this.account_id = 22;
            }
        }

        get has_exportable() {
            if (this.contract_type == 3) return true;
            return false;
        }

        set bank_id (value) {
            this._bank_id = value;
            let index = BANKS.findIndex(val => val.bank_id == this._bank_id);
            if (index > -1) {
                this.bank_code = BANKS[index].bank_code;
                this.bank_name = BANKS[index].bank_name;
            }
        }

        get bank_id () {
            return this._bank_id;
        }

        get company_accounts()
        {
            if (this.bank_id) {
                return COMPANY_ACCOUNTS.filter(val => val.bank_id == this.bank_id);
            }
            return [];
        }

        set money_value_dept(value) {
            this._money_value_dept = value ? parseNumberStringWithDecimal(value) : 0;
            this._money_value_dept_exchange = this._money_value_dept * this.parent._exchange_rate;
            if (this._money_value_dept) {
                this._money_value_has = 0;
                this._money_value_has_exchange = 0;
            }
        }

        get money_value_dept() {
            return this._money_value_dept ? numberWithDecimal(this._money_value_dept) : 0;
        }

        set money_value_dept_exchange(value) {
            this._money_value_dept_exchange = value ? parseNumberStringWithDecimal(value) : 0;
        }

        get money_value_dept_exchange() {
            return this._money_value_dept_exchange ? numberWithDecimal(this._money_value_dept_exchange) : 0;
        }

        set money_value_has(value) {
            this._money_value_has = value ? parseNumberStringWithDecimal(value) : 0;
            this._money_value_has_exchange = this._money_value_has * this.parent._exchange_rate;
            if (this._money_value_has) {
                this._money_value_dept = 0;
                this._money_value_dept_exchange = 0;
            }
        }

        get money_value_has() {
            return this._money_value_has ? numberWithDecimal(this._money_value_has) : 0;
        }

        set money_value_has_exchange(value) {
            this._money_value_has_exchange = value ? parseNumberStringWithDecimal(value) : 0;
        }

        get money_value_has_exchange() {
            return this._money_value_has_exchange ? numberWithDecimal(this._money_value_has_exchange) : 0;
        }

        set inventory_discrepancy_handling_import_code(value) {
            this._inventory_discrepancy_handling_import_code = value ? value : '';
        }

        get inventory_discrepancy_handling_import_code() {
            return this._inventory_discrepancy_handling_import_code ? this._inventory_discrepancy_handling_import_code : '';
        }

        set inventory_discrepancy_handling_import_id(value) {
            this._inventory_discrepancy_handling_import_id = value ? value : '';
        }

        get inventory_discrepancy_handling_import_id() {
            return this._inventory_discrepancy_handling_import_id ? this._inventory_discrepancy_handling_import_id : '';
        }

        set firm_warranty_confirm_code(value) {
            this._firm_warranty_confirm_code = value ? value : '';
        }

        get firm_warranty_confirm_code() {
            return this._firm_warranty_confirm_code ? this._firm_warranty_confirm_code : '';
        }

        set firm_warranty_confirm_id(value) {
            this._firm_warranty_confirm_id = value ? value : '';
        }

        get firm_warranty_confirm_id() {
            return this._firm_warranty_confirm_id ? this._firm_warranty_confirm_id : '';
        }

        get account_name () {
            let indexObj = ACCOUNTS.findIndex(val => val.id == this.account_id);
            if (indexObj != -1) {
                return ACCOUNTS[indexObj].account_name;
            }
            return null;
        }

        get validateBeginMoney()
        {
            let status = true;
            let message = '';
            if (this.is_begin && this._money_value_has != 0 && this._money_value_has > this.debt_begin) {
                status = false;
                message = 'Số tiền phát sinh có vượt quá số dư nợ đầu kì của hợp đồng';
            }
            if (this.is_begin && this._money_value_dept != 0 && this._money_value_dept > this.has_begin) {
                status = false;
                message = 'Số tiền phát sinh nợ vượt quá số dư có đầu kì của hợp đồng';
            }
            return [status, message];
        }

        get submit_data() {
            return {
                bill_income_report_detail_id: this.bill_income_report_detail_id,
                group_record: this.group_record,
                account_id: this.account_id,
                account_name: this.account_name,
                money_value_dept: this._money_value_dept || 0,
                money_value_dept_exchange: this._money_value_dept_exchange || 0,
                money_value_has: this._money_value_has || 0,
                money_value_has_exchange: this._money_value_has_exchange || 0,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_id: this.customer_id,
                objectable_id: this.objectable_id,
                objectable_code: this.objectable_code,
                objectable_name: this.objectable_name,
                objectable_type: this.objectable_type,
                contract_code: this.contract_code,
                contract_id: this.contract_id,
                contract_type: this.contract_type,
                contract_created_by: this.contract_created_by,
                exportable_id: this.exportable_id,
                exportable_code: this.exportable_code,
                exportable_type: this.exportable_type,
                contractable_id: this.contractable_id ? this.contractable_id : (this.firm_warranty_confirm_id ? this.firm_warranty_confirm_id : this.inventory_discrepancy_handling_import_id || null),
                contractable_type: this.contractable_type,
                bank_id: this.bank_id,
                bank_account_number: this.bank_account_number,
                work_id: this.work_id,
                cost_debt_id: this.cost_debt_id,
                note: this.note,
                is_begin: this.is_begin ? 1 : 0,
                firm_warranty_confirm_id: this.firm_warranty_confirm_id,
                firm_warranty_confirm_code: this.firm_warranty_confirm_code,
                inventory_discrepancy_handling_import_code: this.inventory_discrepancy_handling_import_code,
                inventory_discrepancy_handling_import_id: this.inventory_discrepancy_handling_import_id,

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
                            d.type = 'create_adjust';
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
                    // self.addDetailProductExportRequest(obj);
                    toastr.success('Thêm thành công');
                }).open();
        };


        chooseCustomer = () => {
            let self = this;
            new BaseSearchModal({
                title: "Khách hàng",
                ajax: {
                    url: "{!! route('searchObject') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã đối tượng"},
                    {data: 'fullname', title: "Tên đối tượng"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã khách hàng/NCC"},
                    {data: 'fullname', search_type: "text", placeholder: "Tên khách hàng/NCC"},
                ]
            },
            function(obj) {
                if (obj.type_object == "App\\Model\\Sale\\Customer" || obj.type_object == "App\\Model\\Sale\\Supplier") {
                    self.customer_id = obj.id;
                    self.customer_code = obj.code;
                    self.customer_name =  obj.fullname;
                }
                self.objectable_id = obj.id;
                self.objectable_type = obj.type_object;
                self.objectable_code = obj.code;
                self.objectable_name =  obj.fullname;

                // reset hop dong
                self.contractable_id = '';
                self.contractable_type = '';
                self.contract_id = '';
                self.contract_code = '';
                self.contract_created_by = '';
                self.contract_type = '';

                self.parent.scope.$applyAsync();
                toastr.success('Thêm đối tượng thành công!');
            }).open();
        };

        chooseContract = () => {
            let self = this;
            if (!this.objectable_id) {
                toastr.warning('Chưa chọn đối tượng');
                return false;
            }
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: `{!! route('searchAllContract') !!}`,
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        if (self.objectable_type == 'App\\Model\\Sale\\Customer') {
                            d.customer = self.objectable_id;
                        } else if (self.objectable_type == 'App\\Model\\Sale\\Supplier') {
                            d.supplier_id = self.objectable_id;
                        }
                        d.type = 'bill_adjust_dept'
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
                self.contractable_id = obj.contractable_id;
                self.contractable_type = obj.contractable_type;
                self.contract_id = obj.contractable_id;
                self.contract_code = obj.code;
                self.contract_created_by = obj.created_by;
                self.contract_type = obj.contract_type;
                self.debt_begin = obj.debt_begin;
                self.has_begin = Math.abs(obj.debt_begin);
                toastr.success('Thêm thành công');
                self.parent.scope.$applyAsync();
            }).open();
        } ;
    }
</script>
