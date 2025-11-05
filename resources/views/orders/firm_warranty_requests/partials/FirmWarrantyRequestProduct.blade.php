<script>
    class FirmWarrantyRequestProduct extends BaseChildClass {
        before (form) {
            this.no_set = [];
            this._items = [];
            this._costs = [];
            this.in_stock  = false;
            this.addition_attachments = [];
        }

        after (form) {
            if (!isUndefined(form.in_stock)) {
                this.in_stock = !!form.in_stock;
            }
            if (this.parent.mode != 'create') {
                this.documents = (this.attachment || '').split(', ').map(val => val.trim()).filter(val => !!val);
            }
        }



        set items (value) {
            this._items = (value || []).map(val => new FirmWarrantyRequestProductItem(val, this));
        }

        get items () {
            return this._items || [];
        }

        set costs (value) {
            this._costs = (value || []).map(val => new FirmWarrantyRequestProductCost(val, this));
        }

        get costs () {
            return this._costs || [];
        }

        removeItem (index) {
            this._items.splice(index, 1);
        }

        addItem (value) {
            this._items.push(new FirmWarrantyRequestProductItem(value, this));
        }


        addCost () {
            this._costs.push(new FirmWarrantyRequestProductCost({}, this));
        }

        removeCost (index) {
            this._costs.splice(index, 1);
        }


        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }


        searchContractAll = function () {
            let self = this;
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.product_id = self.product_id;
                        d.customer = self.customer_id;
                        d.type = 'firm_warranty_request';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                    {data: 'created_by', title: "Người tạo"},
                    {data: 'created_at', title: "Ngày lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
                    {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                ]
            }, function(obj) {
                self.checkData(obj);
            }).open();
        }

        checkData = (obj) => {
            let self = this;
            sendRequest({
                type: 'POST',
                url: '/admin/orders/firm_warranty_requests/checkData',
                data: {
                    contractable_id: obj.contractable_id,
                    contractable_type: obj.contractable_type,
                    product_id: self.product_id
                },
                success: function(response) {
                    if (response.success) {
                        self.contractable_id = obj.contractable_id;
                        self.contractable_code = obj.code;
                        self.contractable_type = obj.contractable_type;
                        self.handover_date = obj.handover_date;
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.parent.scope);
        }

        // get file_name() {
        //     if (this._file_name) return this._file_name;
        //     if (!this.attachment) return '';
        //     return 'File';
        // }

        addFile = function() {
            if (!this.addition_attachments) this.addition_attachments = [];
            this.addition_attachments.push({});
            // return this.addition_attachments[this.addition_attachments.length - 1];
        }

        removeFile = function(index) {
            this.addition_attachments.splice(index, 1);
        }

        deleteFile = function(index) {
            let self = this;
            swal({
                title: "Xác nhận!",
                text: `Bạn chắc chắn muốn xóa file này?`,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    self.documents.splice(index, 1);
                    console.log( self.documents);
                    self.parent.scope.$apply();
                }
            })
        }





        clearContract () {
            this.contractable_id = '';
            this.contractable_code = '';
            this.contractable_type = '';
            this.handover_date = '';
        }

        clearCustomer () {
            this.customer_id = '';
            this.customer_code = '';
            this.customer_name = '';
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                content: this.content,
                customer_id: this.customer_id,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contractable_code: this.contractable_code,
                handover_date: this.handover_date,
                in_stock: this.in_stock ? 1 : 0,
                serial: this.serial,
                note: this.note,
                attachment_old: this.documents ? this.documents.join() : '',
                items: this.items.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data)
            }
        }



    }
</script>
