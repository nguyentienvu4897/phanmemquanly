<div class="modal fade" id="createLicensePlate" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createLicensePlate">
    <form method="POST" role="form" id="createLicensePlateForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới biển số xe</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên biển số</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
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
    app.controller('createLicensePlate', function ($scope, $http) {
        $('#createLicensePlateForm').submit(function(e) {
            e.preventDefault();
            var data = $('#createLicensePlateForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('licensePlate.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createLicensePlate').modal('hide');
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
        $('#createLicensePlate .select2-create').select2({
            dropdownParent: $('#createLicensePlate .modal-content')
        });
    })
</script>