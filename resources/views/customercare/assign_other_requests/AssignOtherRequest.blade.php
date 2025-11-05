
<script>
    class AssignOtherRequest extends BaseClass {
        before (form) {
            this.no_set = ['total_cost'];
            this.customer = {};

        }

        after (form) {
            this._date_expected = form.date_expected ? moment(form.date_expected, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
            if (!this._details) this._details = [];
        }

        set date_expected (value) {
            if (!value) return this._date_expected = null;
            this._date_expected = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get date_expected () {
            if (!this._date_expected) return null;
            return moment(this._date_expected, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get customer() {
            return this._customer;
        }

        set customer(value) {
            this._customer = new Customer(value);
            this.chooseDeliveryPlace({});
        }

        chooseDeliveryPlace(place) {
            this.delivery_place = place.address || this.delivery_place;
        }

        set details (value) {
            this._details = (value || []).map(val => new AssignOtherRequestDetail(val, this));
        }

        get details () {
            return this._details || [];
        }

        firmContractModal = () => {
            let self = this;
            if (!self.customer_id) {
                toastr.warning('Chưa chọn khách hàng!');
                return false;
            }
            let columns = [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                {data: 'created_at', title: "Ngày lập"},
            ];
            let search_columns = [
                {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
            ];

            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer = self.customer_id;
                        d.type = 'assembly_request';
                    }
                },
                language: i18nDataTable,
                columns: columns,
                search_columns: search_columns
            }, function(obj) {
                self.firm_contract_id = obj.id;
                self.firm_contract_code = obj.code;
                self.getDataAssignOther(obj);
                self.scope.$apply();
            }).open();
        }

        getDataAssignOther (obj) {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/sale/firm-contracts/${obj.id}/getDataAssignOther`,
                success: function(response) {
                    if (response.success) {
                        self.details = response.data;
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.scope);
        }

        openService = () => {
            let self = this;
            let columns = [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'name', title: "Tên"},
                {data: 'created_at', title: "Ngày lập"},
            ];
            let search_columns = [
                {data: 'name', search_type: "text", placeholder: "Tên dịch vụ"},
            ];

            new BaseSearchModal({
                title: "Dịch vụ đính kèm",
                ajax: {
                    url: "{!! route('cost.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.revenue_calculation = 1;
                    }
                },
                language: i18nDataTable,
                columns: columns,
                search_columns: search_columns
            }, function(obj) {
                console.log(obj);
                self.addDetail({cost_id: obj.id, cost_name: obj.name});
                self.scope.$apply();
            }).open();
        }

        addDetail = (value) => {
            this._details.push(new AssignOtherRequestDetail(value, this));
        }

        removeDetail = (index) => {
            this._details.splice(index, 1);
        }

        get need_all () {
            let status = true;
            this.details.forEach ((d) => {
                if (!d.need) status = false;
            })
            return status;
        }

        set need_all (value) {
            this.details.forEach ( (d) => {
                d.need = value
            });
        }

        get total_cost () {
            let value_before_vat = this.details.reduce((acc, cur) => {
                return acc + Number(cur.value_before_vat);
            }, 0);

            let vat_cost = this.vat_percent / 100 * value_before_vat;

            let discount = this.details.reduce((acc, cur) => {
                return acc + Number(cur.value_discount);
            }, 0);


            return {
                value_before_vat: value_before_vat,
                vat_cost: vat_cost,
                discount: discount,
                value_after_vat: value_before_vat + vat_cost,
            }
        }


        get submit_data () {
            return {
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                customer_address: this.customer_address,
                customer_contact_id:  this.customer?.contact?.id || this.customer_contact_id,
                customer_contact_name: this.customer?.contact?.fullname || this.customer_contact_name,
                customer_contact_phones: this.customer_contact_phones || this.customer.contact?.phones,
                delivery_place: this.delivery_place,
                firm_contract_id: this.firm_contract_id,
                firm_contract_code: this.firm_contract_code,
                date_expected: this._date_expected,
                details: this.details.map(val => val.submit_data),
                note: this.note,
                department_reception_id: this.department_reception_id,
                total_cost: this.total_cost,
            }
        }


    }
</script>
