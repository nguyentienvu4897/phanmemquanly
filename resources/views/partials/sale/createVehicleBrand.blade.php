<div class="modal fade" id="createVehicleBrand" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createVehicleBrand">
    <form method="POST" role="form" id="createVehicleBrandForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới phân loại xe</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hãng xe</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="manufact" data-model="manufacts" ng-class="{'is-invalid': errors && errors.manufact}">
                            <option value="">Chọn hãng xe</option>
                            <option ng-repeat="manufact in manufacts" ng-value="manufact.id"><% manufact.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufact">
                            <strong><% errors.manufact[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ghi chú</label>
                        <input class="form-control" type="text" name="note" ng-class="{'is-invalid': errors && errors.note}">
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
    app.controller('createVehicleBrand', function ($scope, $http) {
        $scope.manufacts = @json(App\Model\Common\VehicleManufact::where('status',1)->get());
        // $scope.drives = @json(App\Model\Common\Drive::where('status',1)->get());
        $('#createVehicleBrandForm').submit(function(e) {
            e.preventDefault();
            var data = $('#createVehicleBrandForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('vehicleBrand.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createVehicleBrand').modal('hide');
                        toastr.success(response.message);
                        if (datatable) datatable.ajax.reload();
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
        $('#createVehicleBrand .select2-create').select2({
            dropdownParent: $('#createVehicleBrand .modal-content')
        });
    })
</script>
