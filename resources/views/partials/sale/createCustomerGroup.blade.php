<div class="modal fade" id="createCustomerGroup" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createCustomerGroup">
    <form method="POST" role="form" id="createCustomerGroupForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới nhóm khách hàng</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên nhóm</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>
					<div class="border-checkbox-section">
						<div class="border-checkbox-group border-checkbox-group-primary">
							<input class="border-checkbox" type="checkbox" id="no_require_vat_create" name="no_require_vat">
							<label class="border-checkbox-label m-0" for="no_require_vat_create">Khách không bắt buộc VAT</label>
						</div>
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
    app.controller('createCustomerGroup', function ($scope, $http) {
        $('#createCustomerGroupForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('customerGroupStore') !!}";
            var data = $('#createCustomerGroupForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createCustomerGroup').modal('hide');
                    toastr.success(response.message);
                    if (table) table.ajax.reload();
                    $scope.errors = null;
                    $('select[name="customer_group_id[]"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    document.getElementById("createCustomerGroupForm").reset();
                    $('select[name="customer_group_id[]"] option:last').attr("selected", "selected");
                    $('select[name="customer_group_id[]"]').trigger('change');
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
