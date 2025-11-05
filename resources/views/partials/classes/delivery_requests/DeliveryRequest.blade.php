@include('partials.classes.delivery_requests.DeliveryRequestDetail')
<script>
    class DeliveryRequest extends BaseClass{

        before(form) {
        }

        after(form) {

        }

        set details (value) {
            this._details = (value || []).map(val => new DeliveryRequestDetail(val, this));
        }

        get details () {
            return this._details || [];
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contractable_code: this.contractable_code,
                objectable_id: this.objectable_id,
                objectable_type: this.objectable_type,
                objectable_code: this.objectable_code,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phone: this.customer_contact_phone,
                delivery_place: this.delivery_place,
                delivery_date: this.delivery_date,
                sum_box: this.sum_box,
                carry_method: this.carry_method,
                carry_place: this.carry_place,
                carry_date: this.carry_date,
                note: this.note,
                status: this.status,
                details: this.details.map(val => val.submit_data)
            }
        }

        chooseAllBillRequest = () => {
            let self = this;
            if (!self.contractable_id) {
                toastr.warning('Chưa chọn hợp đồng');
                return false;
            }
            new BaseSearchModal({
                title: "Phiếu yêu cầu xuất hàng/Nhập hàng",
                ajax: {
                    url: "{!! route('searchAllBillRequest') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.contractable_id = self.contractable_id;
                        d.contractable_type = self.contractable_type;
                        d.request_type = 'delivery_request';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'objectable_link', title: "Mã phiếu"},
                    {data: 'created_at', title: "Ngày tạo"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},

                ]
            },
            function(obj) {
                self.clearDataObject();
                self.getDetail(obj);

            }).open();
        };

        getDetail = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/warehouse/product_export_requests/${obj.id}/getDataForDeliveryRequest`,
                success: function(response) {
                    if (response.success) {
                        self.objectable_id = response.data.id;
                        self.objectable_code = response.data.code;
                        self.objectable_link = response.data.link;
                        self.objectable_type = response.data.objectable_type;
                        self.customer_id = response.data.customer_id;
                        self.customer_name = response.data.customer_name;
                        self.customer_code = response.data.customer_code;
                        self.customer_contact_phone = response.data.customer_contact_phone;
                        self.customer_contact_name = response.data.customer_contact_name;
                        self.delivery_place = response.data.delivery_place;
                        self.details = response.data.products;
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope)
        }

        chooseAllContract = () => {
            let self = this;
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'delivery_request';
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
                self.clearDataObject();
                self.contractable_id = obj.contractable_id;
                self.contractable_type = obj.contractable_type;
                self.contractable_code = obj.code;
                toastr.success('Thêm thành công');
                self.scope.$applyAsync();
            }).open();
        };

        clearDataObject = () => {
            this.objectable_id = '';
            this.objectable_code = '';
            this.objectable_link = '';
            this.objectable_type = '';
            this.customer_id = '';
            this.customer_name = '';
            this.customer_code = '';
            this.customer_contact_phone = '';
            this.customer_contact_name = '';
            this.delivery_place = '';
        }


    }

</script>
