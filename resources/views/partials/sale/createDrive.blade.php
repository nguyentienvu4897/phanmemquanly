<div class="modal fade" id="createDrive" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createDrive">
    <form method="POST" role="form" id="createDriveForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm lái xe</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên lái xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="phone" ng-class="{'is-invalid': errors && errors.phone}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.phone">
                            <strong><% errors.phone[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Năm sinh</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="birth_year" ng-class="{'is-invalid': errors && errors.birth_year}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.birth_year">
                            <strong><% errors.birth_year[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số bằng lái xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="driver_license" ng-class="{'is-invalid': errors && errors.driver_license}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.driver_license">
                            <strong><% errors.driver_license[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">CMND</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="id_card" ng-class="{'is-invalid': errors && errors.id_card}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.id_card">
                            <strong><% errors.id_card[0] %></strong>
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
    app.controller('createDrive', function ($scope, $http) {
        $('#createDriveForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('drives.store') !!}";
            var data = $('#createDriveForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createDrive').modal('hide');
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
    })
</script>
