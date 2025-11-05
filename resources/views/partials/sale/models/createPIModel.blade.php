<div class="modal fade" id="createModel" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createModel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm mới Model</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tên Model</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control uppercase" type="text" ng-model="model.name" ng-class="{'is-invalid': errors && errors.name}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success" ng-disabled="loading.model" ng-click="createModel()">
                    <i class="fa fa-save" ng-if="!loading.model"></i>
                    <i class="fa fa-spinner fa-spin" ng-if="loading.model"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.model"><i class="fa fa-remove"></i>   Hủy</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createModel', function ($scope, $http) {
        $scope.loading = {};
        $scope.createModel = function() {
            var url = "{!! route('pi-model.store') !!}";
            $scope.loading.model = true;
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.model,
                success: function(response) {
                    if (response.success) {
                        $('#createModel').modal('hide');
                        toastr.success(response.message);
                        if (table) table.ajax.reload();
                        $scope.errors = null;
                        $scope.model = null;
                        $('select[name="model_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                        $('select[name="model_id"] option:last').attr("selected", "selected");
                        $('select[name="model_id"]').trigger('change');
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.model = false;
                    $scope.$applyAsync();
                }
            });
        }
    })
</script>
