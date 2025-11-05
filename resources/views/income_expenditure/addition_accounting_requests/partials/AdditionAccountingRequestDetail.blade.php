<script>
    class AdditionAccountingRequestDetail extends BaseChildClass {

        before(form) {
            this.no_set = ['']
        }

        after(form) {
        }

        // set money(value) {
        //     this._money = value ? parseNumberStringWithDecimal(value) : 0;
        // }

        // get money() {
        //     return this._money ? numberWithDecimal(this._money) : 0;
        // }

        get money() {
            if (this._money_dot) return !isUndefined(this._money) ? numberWithCommas(this._money) : 0;
            return !isUndefined(this._money) ? numberWithCommas(roundNumber(this._money, 2)) : 0;
        }

        set money(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 2) value = roundNumber(value, 2);
            let match_dot = (value || '').toString().match(/\.\d{0,2}$/);
            this._money_dot = match_dot ? match_dot[0] : null;
            this._money = roundDown(parseNumberString(value), 0) + this._money_dot;
        }

        get submit_data() {
            return {
                objectable_id: this.objectable_id,
                objectable_code: this.objectable_code,
                objectable_name: this.objectable_name,
                objectable_type: this.objectable_type,
                contractable_code: this.contractable_code,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                money: this._money || 0,
                note: this.note
            }
        }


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
                        d.customer = self.objectable_id;
                        d.type = 'addition_accounting_request_sell_contract'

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
                self.contractable_code = obj.code;
                toastr.success('Thêm thành công');
                self.parent.scope.$applyAsync();
            }).open();
        }

        chooseImportContract = () => {
            let self = this;
            if (!this.objectable_id) {
                toastr.warning('Chưa chọn đối tượng');
                return false;
            }
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: `{!! route('searchContractForPaymentSupplier') !!}`,
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.supplier_id = self.objectable_id;
                        d.type = 'addition_accounting_request_import_contract';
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
                self.contractable_code = obj.code;
                toastr.success('Thêm thành công');
                self.parent.scope.$applyAsync();
            }).open();
        }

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
                self.objectable_id = obj.id;
                self.objectable_type = obj.type_object;
                self.objectable_code = obj.code;
                self.objectable_name =  obj.fullname;

                self.parent.scope.$applyAsync();
                toastr.success('Thêm đối tượng thành công!');
            }).open();
        }
    }
</script>
