<div class="modal fade" id="createVehicleModel" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createVehicleModel">
    <form method="POST" role="form" id="createVehicleModelForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới Model xe</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên Model xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="vehicleModel.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hãng xe</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" ng-model="vehicleModel.vehicle_manufact_id"
                            data-model="manufacts" ng-class="{'is-invalid': errors && errors.manufact}"
                            ng-change="getBrands(vehicleModel.vehicle_manufact_id)">
                            <option value="">Chọn hãng xe</option>
                            <option ng-repeat="manufact in manufacts" ng-value="manufact.id"><% manufact.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufact">
                            <strong><% errors.manufact[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phân loại xe</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" ng-model="vehicleModel.vehicle_brand_id" data-model="brands" ng-class="{'is-invalid': errors && errors.vehicle_brand_id}">
                            <option value="">Chọn phân loại xe</option>
                            <option ng-repeat="brand in brands" ng-value="brand.id"><% brand.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vehicle_brand_id">
                            <strong><% errors.vehicle_brand_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ghi chú</label>
                        <input class="form-control" type="text" ng-model="vehicleModel.note" ng-class="{'is-invalid': errors && errors.note}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                            <strong><% errors.note[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createVehicleModel', function ($scope, $http) {
        $scope.manufacts = @json(App\Model\Common\VehicleManufact::where('status',1)->get());
        $scope.vehicleModel = {
            _token: CSRF_TOKEN,
        };
        $scope.brands = [];
        $scope.getBrands = function(manufact_id) {
            $scope.vehicleModel.vehicle_brand_id = "";
            if (manufact_id) {
                var url = "/admin/vehicle-manufacts/" + manufact_id + "/brands";
                $.get(url, function(response) {
                    if (response.success) {
                        $scope.brands = response.data;
                        $scope.$apply();
                    }
                });
            }
        }

        $('#createVehicleModelForm').submit(function(e) {
            e.preventDefault();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('vehicleModel.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.vehicleModel,
                success: function(response) {
                    if (response.success) {
                        $('#createVehicleModel').modal('hide');
                        toastr.success(response.message);
                        if (datatable) datatable.ajax.reload();
                        $scope.errors = null;
                        $scope.vehicleModel = {
                            _token: CSRF_TOKEN,
                        };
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
        $('#createVehicleModel .select2-create').select2({
            dropdownParent: $('#createVehicleModel .modal-content')
        });
    })
</script>
