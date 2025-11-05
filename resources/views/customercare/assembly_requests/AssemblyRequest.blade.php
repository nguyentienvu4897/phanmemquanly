
<script>
    class AssemblyRequest extends BaseClass {
        before (form) {
            this.no_set = [];
            this.customer = {};
            this.exportables = []
        }

        after (form) {
            this._date_expected = form.date_expected ? moment(form.date_expected, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
        }

        get department_creator() {
            return this.employee_create ? this.employee_create.info.department.name : DEFAULT_USER.department_name;
        }

        get phone_creator() {
            return this.employee_create ? this.employee_create.info.telephone : DEFAULT_USER.telephone;
        }

        get email_creator() {
            return this.employee_create ? this.employee_create.email : DEFAULT_USER.email;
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
            // this.chooseDeliveryPlace({});
        }

        chooseDeliveryPlace(place) {
            // this.delivery_place = place.address || this.delivery_place;
            let delivery_place = this.customer.delivery_places.find(val=> val.id == place);
            this.delivery_place_id = place;
            this.delivery_place = delivery_place.address;
        }

        set details (value) {
            this._details = (value || []).map(val => new AssemblyRequestDetail(val, this));
        }

        get details () {
            return this._details || [];
        }

        exportableModal = () => {
            let self = this;
            if (!self.firm_contract_id) {
                toastr.warning('Chưa chọn hợp đồng!');
                return false;
            }
            new BaseSearchModal({
                    title: "Phiếu yêu cầu xuất hàng",
                    ajax: {
                        url: "{!! route('searchAllProductExportRequest') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.firm_contract_id = self.firm_contract_id;
                            d.request_type = 'assembly_request';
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
                    self.addExportable(obj);
                }).open();
        };

        addFirmContractParent = function(obj) {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/sale/firm-contracts/${obj.id}/getDataForFirmContractProduct`,
                success: function(response) {
                    if (response.success) {
                        self._details = [];
                        response.data.forEach(res => {
                            self._details.push(new AssemblyRequestDetail(res, this));
                        });
                        self.type = 'firmContracts';
                        toastr.success('Thêm thành công');
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
            }, self.scope);
        };

        addExportable = (obj) => {
            let self = this;
            let exist = self.exportables.find(val => val.exportable_code == obj.code_raw && val.exportable_id == obj.id && val.exportable_type == obj.objectable_type)
            if (!exist) {
                self.exportables.push({
                    exportable_code : obj.code_raw,
                    exportable_id : obj.id,
                    exportable_type : obj.objectable_type,
                })
                let params = `?exportable_id=${obj.id}&exportable_type=${obj.objectable_type}`;
                sendRequest({
                    type: 'GET',
                    url: `/admin/sale/firm-contracts/getExportForAssembly${params}`,
                    success: function(response) {
                        if (response.success) {
                            // if (self._details) {
                            //     if (!self._details[0].exportable_id) {
                            //         self._details = [];
                            //     }
                            // }
                            if (!self._details) {
                                self._details = [];
                                response.data.forEach(res => {
                                    self._details.push(new AssemblyRequestDetail(res, this));
                                });
                            } else {
                                response.data.forEach(res => {
                                    self._details.push(new AssemblyRequestDetail(res, this));
                                });
                            }

                            self.type == 'exportableType';
                            toastr.success('Thêm thành công');
                        }
                    }
                }, self.scope);
            } else {
                toastr.warning('Phiếu xuất hàng đã được chọn');
            }
        };

        removeProductExportRequest = (obj, index) => {
            let self = this;
            self._details = self._details.filter(val=>val.exportable_id != obj.exportable_id && val.exportable_code != obj.exportable_code && val.exportable_type != obj.exportable_type);
            self.exportables.splice(index, 1);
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
                if (self.scope.form.firm_contract_id != obj.id) {
                    self.scope.form.exportables = [];
                    self.scope.form.details = [];
                    toastr.success('Thêm thành công');
                } else {
                    toastr.warning('Hợp đồng đã được chọn');
                }
                self.scope.form.firm_contract_id = obj.id;
                self.scope.form.firm_contract_code = obj.code;
                // self.addFirmContractParent(obj);
                self.scope.$apply();
            }).open();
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


        get submit_data () {
            return {
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                customer_type: this.customer_type,
                customer_address: this.customer_address,
                customer_contact_id:  this.customer?.contact?.id || this.customer_contact_id,
                customer_contact_name: this.customer?.contact?.fullname || this.customer_contact_name,
                customer_contact_phones: this.customer_contact_phones || this.customer.contact?.phones,
                delivery_place: this.delivery_place,
                delivery_place_id: this.delivery_place_id,
                firm_contract_id: this.firm_contract_id,
                firm_contract_code: this.firm_contract_code,
                // exportable_id: this.exportable_id,
                // exportable_type: this.exportable_type,
                // exportable_code: this.exportable_code,
                exportables: this.exportables,
                date_expected: this._date_expected,
                details: this.details.map(val => val.submit_data),
                note: this.note,
                approve_comment: this.approve_comment,
                department_reception_id: this.department_reception_id
            }
        }


    }
</script>
