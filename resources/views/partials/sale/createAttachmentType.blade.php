<div class="modal fade" id="createAttachmentType" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createAttachmentType">
    <form method="POST" role="form" id="createAttachmentTypeForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i>   Thêm mới</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createAttachmentType', function ($scope, $http) {
        $('#createAttachmentTypeForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('AttachmentType.store') !!}";
            var data = $('#createAttachmentTypeForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createAttachmentType').modal('hide');
                    toastr.success(response.message);
                    if (datatable) datatable.ajax.reload();
                    $scope.errors = null;
                    $('select[name="attachment_type_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    document.getElementById("createAttachmentTypeForm").reset();
                    $('select[name="attachment_type_id"] option:last').attr("selected", "selected");
                    $('select[name="attachment_type_id"]').trigger('change');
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
