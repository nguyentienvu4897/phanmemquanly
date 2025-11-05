<div class="modal fade" id="createWard" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createWard">
    <form method="POST" role="form" id="createWardForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới Xã/Phường</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Quốc Tử Giám"</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn Huyện/Quận</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Đống Đa"</span>
                        <select class="form-control select2-create" name="district" data-model="districts" ng-class="{'is-invalid': errors && errors.district}">
                            <option value="">Chọn Huyện/Quận</option>
                            <option ng-repeat="district in districts" ng-value="district.id"><% district.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.district">
                                <strong><% errors.district[0] %></strong>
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
    app.controller('createWard', function ($scope, $http) {
        $scope.districts = @json(App\Model\Common\District::select('id','name')->where('status',1)->get());
        $('#createWardForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('wardStore') !!}";
            var data = $('#createWardForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createWard').modal('hide');
                    toastr.success(response.message);
                    if (tableElement) tableElement.ajax.reload();
                    $scope.errors = null;
                    $('select[name="ward_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    document.getElementById("createWardForm").reset();
                    $('select[name="ward_id"] option:last').attr("selected", "selected");
                    $('select[name="ward_id"]').trigger('change');
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        })
        $('#createWard .select2-create').select2({
            dropdownParent: $('#createWard .modal-content')
        });
    })
</script>
