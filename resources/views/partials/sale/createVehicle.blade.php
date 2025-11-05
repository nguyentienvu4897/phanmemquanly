<div class="modal fade" id="createVehicle" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createVehicle">
    <form method="POST" role="form" id="createVehicleForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới xe</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Biển số xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="license_plates" ng-class="{'is-invalid': errors && errors.license_plates}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.license_plates">
                            <strong><% errors.license_plates[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tải trọng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="weight" ng-class="{'is-invalid': errors && errors.weight}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.weight">
                            <strong><% errors.weight[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sở hữu xe</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="owner" data-model="suppliers" ng-class="{'is-invalid': errors && errors.owner}">
                            <option value="-1">Tân Phát</option>
                            <option ng-repeat="supplier in suppliers" ng-value="supplier.id"><% supplier.fullname %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.owner">
                            <strong><% errors.owner[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lái xe</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="drive_id" data-model="drives" ng-class="{'is-invalid': errors && errors.drive_id}">
                            <option value="">Chọn lái xe</option>
                            <option ng-repeat="drive in drives" ng-value="drive.id"><% drive.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.drive_id">
                            <strong><% errors.drive_id[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createVehicle', function ($scope, $http) {
        $scope.suppliers = @json(App\Model\Sale\Supplier::where('status',1)->get());
        $scope.drives = @json(App\Model\Common\Drive::where('status',1)->get());
        $('#createVehicleForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('vehicles.store') !!}";
            var data = $('#createVehicleForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createVehicle').modal('hide');
                    toastr.success(response.message);
                    if (table) table.ajax.reload();
                    $scope.errors = null;
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }

                $scope.loading = false;
                $scope.$apply();
            });
        })
        $('#createVehicle .select2-create').select2({
            dropdownParent: $('#createVehicle .modal-content')
        });
    })
</script>
