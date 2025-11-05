<div class="modal fade" id="createDeliveryTripModal" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createVehicleCategory">
    <form method="POST" role="form" id="createDeliveryTripForm">
        @csrf
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Tạo chuyến</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6" style="margin-bottom: 10px">
                            <input class="border-checkbox" name="shipping" type="checkbox" id="shipping" ng-model="shipping" ng-click="checkBoxShipping()">
                            <label class="border-checkbox-label m-0" for="shipping"><b>Gửi hàng</b></label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6" style="margin-bottom: 10px">
                            <b>Xe chạy thực tế</b>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Biển số xe</label>
                                <select class="form-control select2-in-modal vehicle_id" name="vehicle_id" ng-model="vehicle_id" ng-change="getDriverName(vehicle_id)">
                                    <option value="">Chọn xe</option>
                                    <option ng-repeat="v in vehicles" value="<% v.id %>">
                                        <% v.is_tanphat ? 'TP' : v.supplier.code %> - <% v.payload.name %> - <% v.license_plate.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.vehicle_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="shipping">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Lái xe</label>
                                <select class="form-control select2-in-modal driver_id" name="driver_id" ng-model="driver_id">
                                    <option value="">Chọn lái xe</option>
                                    <option ng-repeat="e in drivers" ng-value="e.id" ng-selected="e.id == driver_id">
                                                <% e.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.driver_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="shipping">
                            <div class="form-group custom-group">
                                <label class="form-label">SĐT Lái xe</label>
                                <input class="form-control uppercase" type="text" name="phone" ng-value="getPhoneNumber(driver_id)" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <input class="form-control uppercase" type="text" ng-value="getSupplierName(vehicle_id)" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="shipping">
                            <div class="form-group custom-group">
                                <label class="form-label required-label employee_id">Người gửi hàng</label>
                                <select class="form-control select2-create" name="employee_id" ng-model="employee_id">
                                    <option value="">Chọn người gửi hàng</option>
                                    <option ng-repeat="e in employees" ng-value="e.id" ng-selected="e.id == employee_id">
                                                <% e.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.employee_id[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6" ng-if="shipping">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Ghi chú</label>
                                <textarea class="form-control" name="note" rows="3" ng-model="note"></textarea>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.note[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div class="row" ng-if="!shipping">
                        <div class="col-md-6" style="margin-bottom: 10px">
                            <b>Thông tin tính cước</b>
                        </div>
                    </div>

                    <div class="row" ng-if="!shipping">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Dòng xe</label>
                                <select class="form-control select2-in-modal" name="vehicle_category_id" ng-model="c.id" ng-change="chaneVehicleCategory(c.id)">
                                    <option value="">Dòng xe</option>
                                    <option ng-repeat="c in vehicle_categories" ng-value="c.id">
                                        <% c.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.vehicle_id[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tải trọng xe</label>
                                <select class="form-control select2-in-modal" name="vehicle_payload_id">
                                    <option value="">Tải trọng xe</option>
                                    <option ng-repeat="p in vehicle_payloads" value="<% p.id %>">
                                        <% p.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.vehicle_id[0] %></strong>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-click="close()" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
<script>
    var select;
    $(document).on('click', '.addDeliveryTrip', function() {
        select = $(this).closest('.input-group').find('select');
    })
    app.controller('createVehicleCategory', function ($scope, $http) {
        $scope.vehicles = @json(\App\Model\Common\Vehicle::getForSelect());
        // dòng xe có trong bảng giá hiệu lực
        $scope.vehicle_categories = @json(\App\Model\Common\PriceListValidDelivery::getVehicleCategory());
        $scope.vehicle_payloads = null;
        $scope.drivers = [];
        $scope.employees = @json(\App\Employee::getAll());
        $('#createDeliveryTripForm').submit(function(e) {
            e.preventDefault();
            var data = $('#createDeliveryTripForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('deliveryTrip.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createDeliveryTripModal').modal('hide');
                        document.getElementById('createDeliveryTripForm').reset();
                        toastr.success(response.message);
                        if (datatable) datatable.ajax.reload();
                        $('select[name="trip_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                        if (!select) {
                            $('select[name="trip_id"] option:last').attr("selected", "selected");
                            $('select[name="trip_id"]').trigger('change');
                        } else {
                            $(select).find('option:last').attr("selected", "selected");
                            $(select).trigger('change');
                        }
                        $scope.errors = null;
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$apply();
                }
            });
        })

        $scope.chaneVehicleCategory = function (vehicle_category_id) {
            if (! vehicle_category_id) {
                $scope.vehicle_payloads = [];
                return;
            }

            $.ajax({
                type: 'GET',
                url: '/admin/price-list-valid-deliveries/getVehiclePayloads/' + vehicle_category_id,
                headers: {
                    'X-CSRF-TOKEN': "{{csrf_token()}}"
                },
                success: function(response) {
                    $scope.vehicle_payloads = response.data;
                },
                error: function(e) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        }

        $scope.getDriverName = function (vehicle_id) {
            if(! vehicle_id ) {
                return false;
            }
            let vehicle = $scope.vehicles.find(val => val.id == vehicle_id);

            if (vehicle.driver_type == 1) {
                let drivers = vehicle.drivers;
                if (drivers.length === 1) {
                    $scope.driver_id = drivers[0].id;
                    $scope.phone = drivers[0].phone;
                }
                $scope.drivers = drivers
            }
            else {
                let drivers = vehicle.company_drivers;
                if (drivers.length === 1) {
                    $scope.driver_id = drivers[0].id;
                    $scope.phone = drivers[0].phone;
                }
                $scope.drivers = drivers;
            }

            return;
        }

        $scope.getPhoneNumber = function (driver_id) {
            if(! driver_id ) return ;
            let driver = $scope.drivers.find(val => val.id == driver_id);
            return driver.phone;
        }

        $scope.getSupplierName = function (vehicle_id) {
            if(! vehicle_id ) return ;
            let vehicle = $scope.vehicles.find(val => val.id == vehicle_id);

            if(vehicle.is_tanphat) return 'Tân Phát';

            return vehicle.supplier.fullname;
        }

        $scope.checkBoxShipping = function () {
            $scope.errors = null;
            setTimeout(() => {
                $('.select2-create').select2({
                    dropdownParent: $('#createDeliveryTripModal .modal-content')
                });
            }, 0);
        }

        $scope.close = function () {
            $scope.errors = null;
            $scope.vehicle_id = null;
            $scope.driver_id = null;
            $scope.phone = null;
            $scope.employee_id = null;
            setTimeout(function() {
                $('.vehicle_id').val(null).trigger('change');
                $('.driver_id').val(null).trigger('change');
                $('.employee_id').val(null).trigger('change');
            }, 0);
        }
    })
</script>
