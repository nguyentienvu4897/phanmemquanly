<div class="modal fade" id="createComboCategory" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createComboCategory">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm mới</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tên</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" type="text" ng-model="newCategory.name">
                    <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.name[0] %></strong>
                        </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-disabled="loading" ng-click="create()">
                    <i class="fa fa-save" ng-if="!loading"></i>
                    <i class="fa fa-spinner fa-spin" ng-if="loading"></i>
                    Thêm mới
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createComboCategory', function ($scope, $http) {
        $scope.newCategory = {};

        $scope.create = function() {
            $scope.loading = true;
            $scope.$applyAsync();
            var url = "{{ route('comboCategory.store') }}";
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.newCategory,
                success: function(response) {
                    if (response.success) {
                        $('#createComboCategory').modal('hide');
                        $scope.newCategory = {};
                        $scope.errors = null;
                        datatable.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }
    })
</script>
