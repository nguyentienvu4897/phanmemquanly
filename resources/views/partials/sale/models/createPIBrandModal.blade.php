<div ng-controller="BrandCreate" class="modal fade" id="createBrand" tabindex="-1" role="dialog" aria-hidden="true">
    <form action="#" method="POST" role="form" id="createBrandForm">
    @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới thương hiệu</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên thương hiệu <span class="text-danger">(*)</span></label>
                        <span
                            class="help">VD: "ZHONGXING"</span>
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                                name="name" type="text">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mã thương hiệu <span class="text-danger">(*)</span></label>
                        <span class="help">VD: "MNK"</span>
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                                name="code" type="text">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                            <strong><% errors.code[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="submit()" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    app.controller('BrandCreate', function ($scope, $http) {
        $scope.submit = function() {
            var url = "{!! route('pi-brands.brandFastStore') !!}";
            var data = $('#createBrandForm').serialize();
            $scope.loading = true;
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createBrand').modal('hide');
                    $('select[name="brand_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    toastr.success(response.message);
                    $scope.errors = null;
                    document.getElementById("createBrandForm").reset();
                    $('select[name="brand_id"] option:last').attr("selected", "selected");
                    $('select[name="brand_id"]').trigger('change');
                    if (brandCallback) brandCallback(response.data);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        }
    })
    // angular.bootstrap(document.getElementById("createBrand"), ['BrandCreateApp']);
</script>
