<div class="modal fade" id="createVehicleCategoryModal" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createVehicleCategory">
    <form method="POST" role="form" id="createVehicleCategoryForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới dòng xe</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.name[0] %></strong>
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
    app.controller('createVehicleCategory', function ($scope, $http) {
        $('#createVehicleCategoryForm').submit(function(e) {
            e.preventDefault();
            var data = $('#createVehicleCategoryForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('vehicleCategory.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createVehicleCategoryModal').modal('hide');
                        document.getElementById('createVehicleCategoryForm').reset();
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
    })
</script>
