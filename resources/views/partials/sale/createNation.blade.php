<div class="modal fade" id="createNation" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createNation">
    <form method="POST" role="form" id="createNationForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới quốc gia</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên Quốc gia</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Việt Nam"</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mã Quốc gia</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="country_code" ng-class="{'is-invalid': errors && errors.country_code}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.country_code">
                                <strong><% errors.country_code[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mã bưu chính</label>
                        <input class="form-control" type="text" name="postal_code">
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
    app.controller('createNation', function ($scope, $http) {
        $('#createNationForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('nationStore') !!}";
            var data = $('#createNationForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createNation').modal('hide');
                    toastr.success(response.message);
                    if (table) table.ajax.reload();
                    $scope.errors = null;
                    $('select[name="nation_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    document.getElementById("createNationForm").reset();
                    $('select[name="nation_id"] option:last').attr("selected", "selected");
                    $('select[name="nation_id"]').trigger('change');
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
