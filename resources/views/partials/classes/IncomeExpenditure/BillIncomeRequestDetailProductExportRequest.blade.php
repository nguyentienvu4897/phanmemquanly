<script>
    class BillIncomeRequestDetailProductExportRequest extends BaseChildClass {


        before(form) {
            this.no_set = ['allocated_value']
        }

        after(form) {
            this.allocated_value = form.allocated_value || 0;
        }

        set allocated_value(value) {
            this._allocated_value = value ? parseNumberStringWithDecimal(value) : 0;
            // if (this._allocated_value > this.can_income_money) {
            //     this._allocated_value = this.can_income_money;
            // }
            if (this._allocated_value > this.available_allocated_value) {
                this._allocated_value = this.available_allocated_value
            }
            this._allocated_value_exchange = this._allocated_value * this.parent.parent._exchange_rate;
        }

        get allocated_value() {
            return this._allocated_value ? numberWithDecimal(this._allocated_value) : 0;
        }

        set allocated_value_exchange(value) {
            this._allocated_value_exchange = value ? parseNumberStringWithDecimal(value) : 0
        }

        get allocated_value_exchange () {
            this._allocated_value_exchange = this._allocated_value * this.parent.parent._exchange_rate;
            return this._allocated_value_exchange ? numberWithDecimal(this._allocated_value_exchange) : 0;
        }

        get available_allocated_value() {
            let total_allocated_value_other = this.parent.product_export_requests.reduce((acc, cur) => {
                if (cur != this) {
                    return acc + cur._allocated_value;
                } else {
                    return acc + 0;
                }
            }, 0);
            return this.parent._income_money_request - total_allocated_value_other;
        }

        set total_income_money(value) {
            this._total_income_money = value ? parseNumberStringWithDecimal(value) : 0
        }

        get total_income_money() {
            return this._total_income_money ? numberWithDecimal(this._total_income_money) : 0;
        }

        set sum_amount_allocated_after_vat(value) {
            this._sum_amount_allocated_after_vat = value;
        }

        get sum_amount_allocated_after_vat() {
            return this._sum_amount_allocated_after_vat ? roundNumber(this._sum_amount_allocated_after_vat, 2).toLocaleString('en') : 0;
        }

        get can_income_money() {
            let can_income_money = this._sum_amount_allocated_after_vat - this._total_income_money;
            return can_income_money || 0;
        }

        get submit_data() {
            return {
                objectable_id: this.objectable_id,
                objectable_code: this.objectable_code,
                objectable_type: this.objectable_type,
                allocated_value: this._allocated_value,
                allocated_value_exchange: this._allocated_value_exchange,
                sum_amount_allocated_after_vat: this._sum_amount_allocated_after_vat
            }
        }

        showModalProductExportRequest = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Phiếu yêu cầu xuất hàng",
                    ajax: {
                        url: "{!! route('searchAllProductExportRequest') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.contract_id = self.parent.object_id;
                            d.request_type = 'done_ignore_promotion';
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
                    ]
                },
                function(obj) {
                    let status = true;
                    self.parent._product_export_requests.forEach(function (p) {
                        if (p.objectable_id == obj.objectable_id && p.objectable_type == obj.objectable_type) {
                            status = false;
                        }
                    });
                    if (!status) {
                        toastr.warning('Phiếu yêu cầu xuất hàng đã tồn tại!')
                        return false;
                    }
                    self.addProductExportRequest(obj);
                }).open();
        };

        addProductExportRequest = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/warehouse/product_export_requests/${obj.id}/getDataForBillIncomeRequestDetailDetail?type=${obj.objectable_type}`,
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        if (obj.objectable_type == 'App\\Model\\Warehouse\\ProductExportRequest') {
                            self.product_export_request_id = response.data.objectable_id;
                            self.product_export_request_code = response.data.objectable_code;
                        }
                        self.objectable_id = response.data.objectable_id;
                        self.objectable_type = obj.objectable_type;
                        self.objectable_code = response.data.objectable_code;
                        self.sum_amount_allocated_after_vat = response.data.sum_amount_allocated_after_vat;
                        self.total_income_money = response.data.total_income_money;

                        toastr.success('Thêm thành công');
                    }
                }
            }, self.parent.scope);
        };


    }
</script>
