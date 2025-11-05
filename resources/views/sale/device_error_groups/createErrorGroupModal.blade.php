<div ng-controller="errorGroupCreate" class="modal fade" id="createOrigin" tabindex="-1" role="dialog" aria-hidden="true">
    <form action="#" method="POST" role="form" id="errorGroupCreate">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới nhóm lỗi</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên nhóm <span class="text-danger">(*)</span></label>
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                               name="name" type="text">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="submit()" ng-disabled="loading"><i class="fa fa-save"></i>   Thêm mới</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    app.controller('errorGroupCreate', function ($scope, $http) {

        $scope.submit = function() {
            var url = "{!! route('deviceErrorGroup.store') !!}";
            var data = $('#errorGroupCreate').serialize();
            $scope.loading = true;
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#errorGroupCreate').modal('hide');
                    $('select[name="group_error_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    toastr.success(response.message);
                    $scope.errors = null;
                    document.getElementById("errorGroupCreate").reset();
                    $('select[name="group_error_id"] option:last').attr("selected", "selected");
                    $('select[name="group_error_id"]').trigger('change');
                    if (originCallback) originCallback(response.data);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        }
    })
</script>
