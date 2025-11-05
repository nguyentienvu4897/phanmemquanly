<div class="modal fade" id="createProvince" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createProvince">
    <form method="POST" role="form" id="createProvinceForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới Tỉnh/TP</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên Tỉnh/TP</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Hà Nội"</span>
                        <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Biển số xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="license_plate"
                                ng-class="{'is-invalid': errors && errors.license_plate}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.license_plate">
                            <strong><% errors.license_plate[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn Quốc gia</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Việt Nam"</span>
                        <select class="form-control select2-in-modal" name="nation" data-model="nation" ng-model="selectedNation" ng-change="chooseNation(selectedNation)" ng-class="{'is-invalid': errors && errors.nation}">
                            <option value="">Chọn quốc gia</option>
                            <option ng-repeat="nation in nations" ng-value="nation.id"><%
                                nation.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.nation">
                                <strong><% errors.nation[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn Khu vực</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Bắc bộ"</span>
                        <select class="form-control select2-in-modal" name="area" data-model="area" ng-class="{'is-invalid': errors && errors.area}" ng-disabled="!selectedNation">
                            <option value="">Chọn khu vực</option>
                            <option ng-repeat="area in filter_areas" ng-value="area.id"><%
                                area.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.area">
                                <strong><% errors.area[0] %></strong>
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
    app.controller('createProvince', function ($scope, $http) {
        $scope.nations = @json(App\Model\Common\Nation::where('status',1)->get());
        $scope.areas = @json(App\Model\Common\Area::getForSelect());
        $scope.nation_id = '';
        $scope.chooseNation = function(val) {
            $scope.nation_id = val;
            $scope.filter_areas = $scope.areas.filter(val => val.nation_id == $scope.nation_id);
        }
        $('#createProvinceForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('provinceStore') !!}";
            var data = $('#createProvinceForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createProvince').modal('hide');
                    toastr.success(response.message);
                    if (table) table.ajax.reload();
                    $scope.errors = null;
                    $('select[name="province_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    document.getElementById("createProvinceForm").reset();
                    $('select[name="province_id"] option:last').attr("selected", "selected");
                    $('select[name="province_id"]').trigger('change');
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
