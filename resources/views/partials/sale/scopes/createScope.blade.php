<div class="modal fade" id="createScope" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createScope">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm mới Lĩnh vực</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tên Lĩnh vực</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" type="text" ng-model="scope.name" ng-class="{'is-invalid': errors && errors.name}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success" ng-disabled="loading.scope" ng-click="createScope()">
                    <i class="fa fa-save" ng-if="!loading.scope"></i>
                    <i class="fa fa-spinner fa-spin" ng-if="loading.scope"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.scope"><i class="fa fa-remove"></i>   Hủy</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createScope', function ($scope, $http) {
        $scope.loading = {};
        $scope.createScope = function() {
            var url = "{!! route('scope.store') !!}";
            $scope.loading.scope = true;
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.scope,
                success: function(response) {
                    if (response.success) {
                        $('#createScope').modal('hide');
                        toastr.success(response.message);
                        if (table) table.ajax.reload();
                        $scope.errors = null;
                        $scope.scope = null;
                        $('select[name="scope_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                        $('select[name="scope_id"] option:last').attr("selected", "selected");
                        $('select[name="scope_id"]').trigger('change');
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.scope = false;
                    $scope.$applyAsync();
                }
            });
        }
    })
</script>
