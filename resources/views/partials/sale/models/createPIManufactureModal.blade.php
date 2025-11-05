<div ng-controller="ManufactureCreate" class="modal fade" id="createManufacture" tabindex="-1" role="dialog" aria-hidden="true">
    <form action="#" method="POST" role="form" id="createManufactureForm">
    @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới hãng sản xuất</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên hãng <span class="text-danger">(*)</span></label>
                        <span
                            class="help">VD: "Tân Phát"</span>
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                                name="name" type="text">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mã hãng <span class="text-danger">(*)</span></label>
                        <input class="form-control uppercase" ng-class="{'is-invalid': errors && errors.code}"
                                name="code" type="text">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                            <strong><% errors.code[0] %></strong>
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
    app.controller('ManufactureCreate', function ($scope, $http) {

        $scope.submit = function() {
            var url = "{!! route('pi-manufactures.fastStore') !!}";
            var data = $('#createManufactureForm').serialize();
            $scope.loading = true;
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createManufacture').modal('hide');
                    $('select[name="manufacture_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    toastr.success(response.message);
                    $scope.errors = null;
                    document.getElementById("createManufactureForm").reset();
                    $('select[name="manufacture_id"] option:last').attr("selected", "selected");
                    $('select[name="manufacture_id"]').trigger('change');
                    if (manufactureCallback) manufactureCallback(response.data);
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
