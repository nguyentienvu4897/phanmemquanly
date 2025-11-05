@include('customercare.warranty_repair_assign_tasks.WrAssignTaskProduct')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskMerchandise')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskAssembly')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskExtendProduct')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskCost')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskRevenueCost')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskP3Work')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskP12Work')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskExecutor')
<script>
    class WrAssignTask extends BaseClass {
        before(form) {
            this.no_set = ['sum_amount_rate_effort', 'expected_start_time', 'expected_end_time', 'time_to_go'];
        }

        after(form) {
            this._expected_start_time = form.expected_start_time ? moment(form.expected_start_time, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
            this._expected_end_time = form.expected_end_time ? moment(form.expected_end_time, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
            this._shift_from = form.shift_from ? moment(form.shift_from, "HH:mm").format("HH:mm") : null;
            this._shift_to = form.shift_to ? moment(form.shift_to, "HH:mm").format("HH:mm") : null;
            this._time_to_go = form.time_to_go ? moment(form.time_to_go, "YYYY-MM-DD HH:mm").format("YYYY-MM-DD HH:mm") : null;
            this._places = form.places ? form.places : []
            this.calculateAllServices();
            this.calculateAllItems();
        }

        get timekeeping_begin_day () {
            return this._timekeeping_begin_day;
        }

        set timekeeping_begin_day (value) {
            if (!value) return this._timekeeping_begin_day = null;
            this._timekeeping_begin_day = moment(value, "HH:mm").format("HH:mm:ss");
        }

        get time_to_go () {
            if (!this._time_to_go) return null;
            return moment(this._time_to_go, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set time_to_go (value) {
            if (!value) return this._time_to_go = null;
            this._time_to_go = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get full_timekeeper () {
            return this._full_timekeeper == 1 ? true : false;
        }

        set full_timekeeper (value) {
           this._full_timekeeper = (value ? 1 : 0)
        }

        get fixed_position () {
            return this._fixed_position == 1 ? true : false;
        }

        set fixed_position (value) {
           this._fixed_position = (value ? 1 : 0)
        }

        get has_repair () {
            return this.wr_service_contract_id && (this.type == 1 || this.type == 3);
        }

        get has_warranty () {
            return this.wr_service_contract_id && this.type == 2;
        }

        set shift_from (value) {
            if (!value) return this._shift_from = null;
            this._shift_from = moment(value, "HH:mm").format("HH:mm");
        }

        get shift_from () {
            if (!this._shift_from) return null;
            return moment(this._shift_from, "HH:mm").format("HH:mm");
        }

        set shift_to (value) {
            if (!value) return this._shift_to = null;
            this._shift_to = moment(value, "HH:mm").format("HH:mm");
        }

        get shift_to () {
            if (!this._shift_to) return null;
            return moment(this._shift_to, "HH:mm").format("HH:mm");
        }

        set expected_start_time (value) {
            if (!value) return this._expected_start_time = null;
            this._expected_start_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get expected_start_time () {
            if (!this._expected_start_time) return null;
            return moment(this._expected_start_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get expected_end_time() {
            if (!this._expected_end_time) return null;
            return moment(this._expected_end_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_end_time(value) {
            if (!value) return this._expected_end_time = null;
            this._expected_end_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set product_repairs(value) {
            this._product_repairs = (value || []).map(val => new WrAssignTaskProduct(val, this));
        }

        get product_repairs() {
            return this._product_repairs || [];
        }


        set product_warrantys(value) {
            this._product_warrantys = (value || []).map(val => new WrAssignTaskProduct(val, this));
        }

        get product_warrantys() {
            return this._product_warrantys || [];
        }

        set extend_products(value) {
            this._extend_products = (value || []).map(val => new WrAssignTaskExtendProduct(val, this));
        }

        get extend_products() {
            return this._extend_products || [];
        }

        set costs (value) {
            this._costs = (value || []).map(val => new WrAssignTaskCost(val, this));
        }

        get costs () {
            return this._costs || [];
        }

        set revenue_costs (value) {
            this._revenue_costs = (value || []).map(val => new WrAssignTaskRevenueCost(val, this));
        }

        get revenue_costs () {
            return this._revenue_costs || [];
        }

        set merchandises(value) {
            this._merchandises = (value || []).map(val => new WrAssignTaskMerchandise(val, this));
        }

        get merchandises() {
            return this._merchandises || [];
        }

        set assembly (value) {
            this._assembly = (value || []).map(val => new WrAssignTaskAssembly(val, this));
        }

        get assembly () {
            return this._assembly || [];
        }

        get places() {
            return this._places || []
        }

        set places(value)  {
            this._places = (value || [])
        }

        addAssembly = (data) => {
            if (!this._assembly) this._assembly = [];
            this._assembly.push(new WrAssignTaskAssembly(data, this));
        }

        removeAssembly = (index) => {
            this._assembly.splice(index, 1);
        }

        set work_p3 (value) {
            this._work_p3 = (value || []).map(val => new WrAssignTaskP3Work(val, this));
        }

        get work_p3 () {
            return this._work_p3 || [];
        }

        addWorkP3 () {
            if (!this._work_p3) this._work_p3 = [];
            this._work_p3.push(new WrAssignTaskP3Work({}, this));
        }

        removeWorkP3 (index) {
            this._work_p3.splice(index, 1);
        }


        set work_p12 (value) {
            this._work_p12 = (value || []).map(val => new WrAssignTaskP12Work(val, this));
        }

        get work_p12 () {
            return this._work_p12 || [];
        }


        addWorkP12 (value) {
            if (!this._work_p12) this._work_p12 = [];
            this._work_p12.push(new WrAssignTaskP12Work(value, this));
        }

        removeWorkP12 (index) {
            this._work_p12.splice(index, 1);
        }

        set executors (value) {
            this._executors = (value || []).map(val => new WrAssignTaskExecutor(val, this));
        }

        get executors () {
            return this._executors || [];
        }

        addExecutor (value) {
            if (!this._executors) this._executors = [];
            this._executors.push(new WrAssignTaskExecutor(value, this));
        }

        removeExecutor (index) {
            this._executors.splice(index, 1);
        }

        set product_export_requests (value) {
            this._product_export_requests = value;
        }

        get product_export_requests() {
            return this._product_export_requests || [];
        }

        removeProductExportRequest (index) {
            this._product_export_requests.splice(index, 1);
        }
        // Bảo Hành
        get amount_rate_effort_warranty () {
            return this.product_warrantys.reduce((acc, cur) => {
                return acc + (Number(cur.rate_effort || 0))
            }, 0);
        }

        // Sửa chữa
        get amount_rate_effort_repair () {
            return this.product_repairs.reduce((acc, cur) => {
                return acc + (cur.qty != 0 ? Number(cur.rate_effort || 0) : 0);
            }, 0);
        }

        // bảo dưỡng
        get amount_rate_effort_maintain () {
            return this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + (cur1.qty ? Number(cur1.rate_effort || 0) : 0);
                }, 0);
            }, 0);
        }

        // bảo dưỡng - sưa chữa
        get amount_rate_effort_repair_maintain () {
            return (this.amount_rate_effort_repair || 0) + (this.amount_rate_effort_maintain || 0);
        }


        // lắp đặt bàn giao
        get sum_amount_assembly_qty () {
            return this.assembly.reduce((acc, cur) => {
                return acc + Number(cur._qty || 0);
            }, 0);
        }

        get sum_amount_assembly_rate_effort () {
            return this.assembly.reduce((acc, cur) => {
                return acc + Number(cur.amount_rate_effort || 0);
            }, 0);
        }

        // vật tư bán thêm
        get sum_amount_merchandise_qty () {
            return this.merchandises.reduce((acc, cur) => {
                return acc + Number(cur._qty || 0);
            }, 0);
        }

        // công p3
        get sum_rate_effort_work_p3 () {
            return this.work_p3.reduce((acc, cur) => {
                return acc + parseFloat(cur._rate_effort || 0);
            }, 0);
        }


        // công p12
        get sum_rate_effort_work_p12 () {
            return this.work_p12.reduce((acc, cur) => {
                return acc + parseFloat(cur.rate_effort || 0);
            }, 0);
        }

        get sum_rate_effort_revenue_cost () {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + parseFloat(cur.rate_effort || 0);
            }, 0);
        }

        // tổng công định mức
        get amount_rate_effort_main() {
            return this.amount_rate_effort_warranty + this.amount_rate_effort_repair_maintain + this.sum_amount_assembly_rate_effort + this.sum_rate_effort_revenue_cost;
        }

        get amount_rate_effort_support () {
            return this.sum_rate_effort_work_p3;
        }

        get sum_amount_rate_effort () {
            return this.amount_rate_effort_main + this.amount_rate_effort_support;
        }

        // tổng dịch vụ trả tiền
        get sum_waranty_qty_service () {
            return this.all_services.reduce((acc, cur) => {
                return acc + (cur.warranty_qty || 0)
            }, 0);
        }

        get sum_repair_maintain_qty_service () {
            return this.all_services.reduce((acc, cur) => {
                return acc + (cur.repair_maintain_qty || 0)
            }, 0);
        }

        get sum_qty_service () {
            return this.sum_waranty_qty_service + this.sum_repair_maintain_qty_service;
        }

        addPlace(item) {
            this._places.push(item)
            console.log(this.places)
        }

        removePlace(index) {
            this._places.splice(index, 1)
        }

        calculateAllServices () {
            let services = [];
            this.product_warrantys.forEach (function (product) {
                product.services.forEach (function (service) {
                    let service_item = {
                        service_id: service.cost_id,
                        service_name: service.cost_name,
                        warranty_qty: Number(service.qty),
                        repair_maintain_qty: 0,
                        amount_qty: Number(service.qty)
                    }
                    let exist = services.find(val => val.service_id == service.cost_id);
                    if (exist) {
                        exist.warranty_qty += Number(service.qty);
                        exist.amount_qty += Number(service.qty);

                    } else {
                        services.push(service_item);
                    }
                })
            })
            this.product_repairs.forEach (function (product) {
                product.services.forEach (function (service) {
                    let service_item = {
                        service_id: service.cost_id,
                        service_name: service.cost_name,
                        repair_maintain_qty: Number(service.qty),
                        warranty_qty: 0,
                        amount_qty: Number(service.qty)
                    }
                    let exist = services.find(val => val.service_id == service.cost_id);
                    if (exist) {
                        exist.repair_maintain_qty += Number(service.qty);
                        exist.amount_qty += Number(service.qty);
                    } else {
                        services.push(service_item);
                    }
                })
            })

            this.extend_products.forEach (function (product) {
                product.services.forEach (function (service) {
                    let service_item = {
                        service_id: service.service_id,
                        service_name: service.service_name,
                        repair_maintain_qty: Number(service.qty),
                        warranty_qty: 0,
                        amount_qty: Number(service.qty)
                    }
                    let exist = services.find(val => val.service_id == service.service_id);
                    if (exist) {
                        exist.repair_maintain_qty += Number(service.qty);
                        exist.amount_qty += Number(service.qty);
                    } else {
                        services.push(service_item);
                    }
                })
            })
            this.all_services = services;
        }

        calculateAllItems () {
            let items = [];
            this.product_warrantys.forEach (function (product) {
                product.items.forEach (function (item) {
                    let product_item = {
                        product_id: item.product_id,
                        product_name: item.product_name,
                        product_code: item.product_code,
                        model_name: item.model_name,
                        unit_name: item.unit_name,
                        warranty_qty: Number(item.qty),
                        available_warranty_qty: Number(item.available_qty),
                        repair_maintain_qty: 0,
                        available_repair_maintain_qty: 0,
                        merchandise_qty: 0,
                        available_merchandise_qty: 0,
                        amount_qty: Number(item.qty),
                        amount_available_qty: Number(item.available_qty)
                    }
                    let exist = items.find(val => val.product_id == item.product_id);
                    if (exist) {
                        exist.warranty_qty += Number(item.qty);
                        exist.available_warranty_qty += Number(item.available_qty);
                        exist.amount_qty += Number(item.qty);
                        exist.amount_available_qty += Number(item.available_qty);
                    } else {
                        items.push(product_item);
                    }
                })
            })
            this.product_repairs.forEach (function (product) {
                product.items.forEach (function (item) {
                    let product_item = {
                        product_id: item.product_id,
                        product_name: item.product_name,
                        product_code: item.product_code,
                        model_name: item.model_name,
                        unit_name: item.unit_name,
                        warranty_qty: 0,
                        available_warranty_qty: 0,
                        repair_maintain_qty: Number(item.qty),
                        available_repair_maintain_qty: Number(item.available_qty),
                        merchandise_qty: 0,
                        available_merchandise_qty: 0,
                        amount_qty: Number(item.qty),
                        amount_available_qty: Number(item.available_qty)
                    }
                    let exist = items.find(val => val.product_id == item.product_id);
                    if (exist) {
                        exist.repair_maintain_qty += Number(item.qty);
                        exist.available_repair_maintain_qty += Number(item.available_qty);
                        exist.amount_qty += Number(item.qty);
                        exist.amount_available_qty += Number(item.available_qty);
                    } else {
                        items.push(product_item);
                    }
                })
            })

            this.extend_products.forEach (function (product) {
                product.services.forEach (function (service) {
                    service.products.forEach (function (item) {
                        let product_item = {
                            product_id: item.product_id,
                            product_name: item.product_name,
                            product_code: item.product_code,
                            model_name: item.model_name,
                            unit_name: item.unit_name,
                            warranty_qty: 0,
                            available_warranty_qty: 0,
                            repair_maintain_qty: Number(item.qty),
                            available_repair_maintain_qty: Number(item.available_qty),
                            merchandise_qty: 0,
                            available_merchandise_qty: 0,
                            amount_qty: Number(item.qty),
                            amount_available_qty: Number(item.available_qty)
                        }
                        let exist = items.find(val => val.product_id == item.product_id);
                        if (exist) {
                            exist.repair_maintain_qty += Number(item.qty);
                            exist.available_repair_maintain_qty += Number(item.available_qty);
                            exist.amount_qty += Number(item.qty);
                            exist.amount_available_qty += Number(item.available_qty);
                        } else {
                            items.push(product_item);
                        }
                    })
                })
            })

            this.merchandises.forEach (function (item) {
                let product_item = {
                    product_id: item.product_id,
                    product_name: item.product_name,
                    product_code: item.product_code,
                    model_name: item.model_name,
                    unit_name: item.unit_name,
                    warranty_qty: 0,
                    available_warranty_qty: 0,
                    repair_maintain_qty: 0,
                    available_repair_maintain_qty: 0,
                    merchandise_qty: Number(item.qty),
                    available_merchandise_qty: Number(item.available_qty),
                    amount_qty: Number(item.qty),
                    amount_available_qty: Number(item.available_qty)
                }
                let exist = items.find(val => val.product_id == item.product_id);
                if (exist) {
                    exist.merchandise_qty += Number(item.qty);
                    exist.available_merchandise_qty += Number(item.available_qty);
                    exist.amount_qty += Number(item.qty);
                    exist.amount_available_qty += Number(item.available_qty);
                } else {
                    items.push(product_item);
                }
            })

            this.all_items = items;
        }

        checkRequestValid (data) {
            let assign_request_valid = false;
            console.log(this.all_items);
            this.all_items.forEach(function (item) {
                let assign_request = data.products.find(val => val.product_id == item.product_id);
                if (assign_request) {
                    assign_request_valid = true;
                }
            })
            return assign_request_valid;
        }

        autoFillQtyAssign () {
            let self = this;
            let assign_qty_requests = [];
            this.product_export_requests.forEach(function (export_request) {
                export_request.products.forEach (function (product) {
                    let exist = assign_qty_requests.find(val => val.product_id == product.product_id);
                    if (!exist) {
                        assign_qty_requests.push({...product, qty: Number(product.qty)})
                    } else {
                        exist.qty += Number(product.qty);
                    }
                })
            })
            let auto_fill = true;
            this.all_items.forEach(function (item) {
                let assign_request = assign_qty_requests.find(val => val.product_id == item.product_id);
                if (assign_request && assign_request.qty != item.amount_available_qty) {
                    auto_fill = false;
                    return;
                }
            })

            if (!auto_fill) {
                toastr.warning('Số lượng hàng hóa đã xuất không khớp. Đề nghị tự phân bổ SL giao lần này');
                return false;
            }

        }



        chooseEmployee = (type = '') => {
            let self = this;
            new BaseSearchModal({
                title: "Nhân viên",
                ajax: {
                    url: "{!! route('searchEmployee') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.role_by_company_current = false;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã nhân viên"},
                    {data: 'name', title: "Tên nhân viên"},
                    {data: 'department_name', title: "Phòng ban"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                    {data: 'keyword', search_type: "text", placeholder: "Tên nhân viên"},
                ]
            },
            function(obj) {
                if (type == 'executor') {
                    self.choosesExecutor(obj);
                } else {
                    let status = true;
                    self.work_p12.forEach(function (item) {
                        if (item.employee_id == obj.id) {
                            status = false;
                        }
                    });
                    if (!status) {
                        toastr.warning('Nhân viên đã tồn tại!');
                        return false;
                    }
                    self.addWorkP12({employee_id: obj.id, employee_code: obj.code, employee_name: obj.name});
                }

                self.scope.$applyAsync();
                toastr.success('Thêm nhân viên thành công!');
            }).open();
        };


        choosesExecutor = (obj) => {
            let self = this;
            let status = true;
            self.executors.forEach(function (item) {
                if (item.employee_id == obj.id) {
                    status = false;
                }
            });
            if (!status) {
                toastr.warning('Nhân viên đã tồn tại!');
                return false;
            }
            sendRequest({
                type: 'POST',
                url: "/admin/customer-care/wr_assign_tasks/getDataExecutor",
                data: {ids: [obj.id]},
                success: function(response) {
                    if (response.success) {
                        let bills = response.data[obj.id];
                        console.log(obj);
                        self.addExecutor({
                            employee_id: obj.id,
                            employee_code: obj.code,
                            employee_name: obj.name,
                            bill_deliverying: bills ? bills.length : 0,
                            bills: bills,
                        });
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading.submit = false;
                    }
                },
            }, self.scope)
        }

        productExportRequestModal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Phiếu yêu cầu xuất hàng",
                ajax: {
                    url: "{!! route('productExportRequest.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'create_adjust';
                        d.wr_service_contract_id = self.wr_service_contract_id;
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
                self.product_export_requests.forEach(function (product_export_request) {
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
                url: `/admin/warehouse/product_export_requests/${obj.id}/getForAssignTask`,
                success: function(response) {
                    let assign_request_valid = self.checkRequestValid(response.data);
                    if (!assign_request_valid) {
                        toastr.warning('Không có hàng hóa nào không khớp với phiếu giao việc!');
                        return false;
                    }
                    if (!self._product_export_requests) self._product_export_requests = [];
                    self._product_export_requests.push(response.data);
                    self.autoFillQtyAssign();
                    toastr.success('Thêm thành công');
                }
            }, self.scope);
        };



        get submit_data() {

            return {
                assign_other_request_id: this.assign_other_request_id,
                assembly_request_id: this.assembly_request_id,
                wr_service_contract_id: this.wr_service_contract_id,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_mobile: this.customer_mobile,
                customer_address: this.customer_address,
                customer_contact_id: this.customer_contact_id,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phones: this.customer_contact_phones,
                delivery_place: this.delivery_place,
                sum_amount_rate_effort: this.sum_amount_rate_effort,
                expected_start_time: this._expected_start_time,
                expected_end_time: this._expected_end_time,
                shift_to: this._shift_to,
                shift_from: this._shift_from,
                time_to_go: this._time_to_go,
                timekeeping_begin_day: this._timekeeping_begin_day,
                full_timekeeper: this._full_timekeeper || 0,
                fixed_position: this._fixed_position || 0,
                note: this.note,
                product_export_requests: JSON.stringify(this.product_export_requests.map(val => {
                    delete val.products;
                    return val;
                })),
                product_repairs: this.product_repairs.map(val => val.submit_data),
                product_warrantys: this.product_warrantys.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                extend_products: this.extend_products.map(val => val.submit_data),
                merchandises: this.merchandises.map(val => val.submit_data),
                assembly: this.assembly.map(val => val.submit_data),
                work_p12: this.work_p12.map(val => val.submit_data),
                work_p3: this.work_p3.map(val => val.submit_data),
                executors: this.executors.map(val => val.submit_data),
                places: this.places
            }
        }

    }
</script>
