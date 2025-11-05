<div class="modal fade" id="createDistrict" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createDistrict">
    <form method="POST" role="form" id="createDistrictForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới Quận/Huyện</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên Quận/Huyện</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Thanh Trì"</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn Tỉnh/TP</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Hà Nội"</span>
                        <select class="form-control select2-create" name="province" data-model="provinces" ng-class="{'is-invalid': errors && errors.province}">
                            <option value="">Chọn Tỉnh/TP</option>
                            <option ng-repeat="province in provinces" ng-value="province.id"><% province.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.province">
                                <strong><% errors.province[0] %></strong>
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
    app.controller('createDistrict', function ($scope, $http) {
        $scope.provinces = @json(App\Model\Common\Province::where('status',1)->get());
        $('#createDistrictForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('districtStore') !!}";
            var data = $('#createDistrictForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createDistrict').modal('hide');
                    toastr.success(response.message);
                    if (table) table.ajax.reload();
                    $scope.errors = null;
                    $('select[name="district_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    document.getElementById("createDistrictForm").reset();
                    $('select[name="district_id"] option:last').attr("selected", "selected");
                    $('select[name="district_id"]').trigger('change');
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }

                $scope.loading = false;
                $scope.$apply();
            });
        })
        $('#createDistrict .select2-create').select2({
            dropdownParent: $('#createDistrict .modal-content')
        });
    })
</script>
