<div ng-controller="GroupCreate" class="modal fade" id="createGroup" tabindex="-1" role="dialog" aria-hidden="true">
    <form action="#" method="POST" role="form" id="createGroupForm">
    @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới nhóm</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên nhóm <span class="text-danger">(*)</span></label>
                        <span
                            class="help">VD: "Mỡ bôi trơn"</span>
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
    app.controller('GroupCreate', function ($scope, $http) {

        $scope.submit = function() {
            var url = "{!! route('pi-groups.groupFastStore') !!}";
            var data = $('#createGroupForm').serialize();
            $scope.loading = true;
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createGroup').modal('hide');
                    $('select[name="group_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    toastr.success(response.message);
                    $scope.errors = null;
                    document.getElementById("createGroupForm").reset();
                    $('select[name="group_id"] option:last').attr("selected", "selected");
                    $('select[name="group_id"]').trigger('change');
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
