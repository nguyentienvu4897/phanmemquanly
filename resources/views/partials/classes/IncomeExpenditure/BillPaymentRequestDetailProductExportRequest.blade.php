<script>
    class BillPaymentRequestDetailProductExportRequest extends BaseChildClass {


        before(form) {
            this.no_set = ['allocated_value']
        }

        after(form) {
            this.allocated_value = form.allocated_value || 0;
        }

        set allocated_value(value) {
            this._allocated_value = value ? parseNumberString(value) : 0;
            if (this.parent.parent.mode != 'show' && this._allocated_value > this._can_payment_money) {
                this._allocated_value = this._can_payment_money;
            }
            if (this._allocated_value > this.available_allocated_value) {
                this._allocated_value = this.available_allocated_value
            }
            this._allocated_value_exchange = this._allocated_value * this.parent.parent._exchange_rate;
        }

        get allocated_value() {
            return this._allocated_value ? roundNumber(this._allocated_value).toLocaleString('en') : 0;
        }

        set allocated_value_exchange(value) {
            this._allocated_value_exchange = value ? parseNumberString(value) : 0
        }

        get allocated_value_exchange () {
            this._allocated_value_exchange = this._allocated_value * this.parent.parent._exchange_rate;
            return this._allocated_value_exchange ? roundNumber(this._allocated_value_exchange).toLocaleString('en') : 0;
        }

        get available_allocated_value() {
            let total_allocated_value_other = this.parent.product_export_requests.reduce((acc, cur) => {
                if (cur != this) {
                    return acc + cur._allocated_value;
                } else {
                    return acc + 0;
                }
            }, 0);
            let request_money = 0;
            if (this.parent.parent.status == 2) {
                request_money = this.parent._payment_money_manage || 0;
            } else if (this.parent.parent.status == 3) {
                request_money = this.parent._payment_money_accountant_debt || 0;
            } else if (this.parent.parent.status == 4) {
                request_money = this.parent._payment_money_chief_accountant || 0;
            } else {
                request_money = this.parent._payment_money_request || 0;
            }
            return request_money - total_allocated_value_other;
        }



        set can_payment_money(value) {
            this._can_payment_money = value ? parseNumberString(value) : 0;
        }

        get can_payment_money () {
            return this._can_payment_money ? roundNumber(this._can_payment_money).toLocaleString('en') : 0;
        }



        get submit_data() {
            return {
                product_export_request_id: this.product_export_request_id,
                allocated_value: this._allocated_value,
                allocated_value_exchange: this._allocated_value_exchange,
            }
        }

        showModalProductExportRequest = () => {
            let self = this;
            new BaseSearchModal({
                    title: "Phiếu yêu cầu xuất hàng",
                    ajax: {
                        url: "{!! route('productExportRequest.searchData') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.contract_id = self.parent.object_id;
                            d.status = 5;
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
                    self.parent._product_export_requests.forEach(function (product_export_request) {
                        if (product_export_request.product_export_request_id == obj.id) {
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
                url: `/admin/warehouse/product_export_requests/${obj.id}/getDataForBillPaymentRequestDetailDetail?type=${self.parent.parent.type}`,
                success: function(response) {
                    console.log(response.data);
                    if (response.success) {
                        for (let key in response.data) {
                            self[key] = response.data[key];
                        }
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.parent.scope);
        };


    }
</script>
