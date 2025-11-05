<div class="modal fade" id="createHamlet" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createHamlet">
    <form method="POST" role="form" id="createHamletForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới Thôn/Ấp</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Quyết Tiến"</span>
                        <input class="form-control" type="text" ng-model="hamlet.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                        <select class="select2-create form-control" ng-change="getProvinces(hamlet.nation_id)"
                        ng-class="{'is-invalid': errors && errors.nation_id}" ng-model="hamlet.nation_id">
                            <option value="">Chọn quốc gia</option>
                            <option ng-repeat="nation in nations" ng-value="nation.id">
                                <% nation.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.nation_id">
                            <strong><% errors.nation_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tỉnh/Thành phố <span class="text-danger">(*)</span></label>
                        <select class="select2-create form-control" ng-change="getDistricts(hamlet.province_id)"
                            ng-class="{'is-invalid': errors && errors.province_id}" ng-model="hamlet.province_id">
                            <option value="">Chọn tỉnh/thành phố</option>
                            <option ng-repeat="province in provinces[hamlet.nation_id]" ng-value="province.id">
                                <% province.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.province_id">
                            <strong><% errors.province_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></label>
                        <select class="select2-create form-control" ng-change="getWards(hamlet.district_id)"
                            ng-class="{'is-invalid': errors && errors.district_id}" ng-model="hamlet.district_id">
                            <option value="">Chọn quận/huyện</option>
                            <option ng-repeat="district in districts[hamlet.province_id]" ng-value="district.id">
                                <% district.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.district_id">
                            <strong><% errors.district_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn Phường/Xã</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Đoàn Kết"</span>
                        <select class="form-control select2-create"
                                ng-class="{'is-invalid': errors && errors.ward}"
                                ng-model="hamlet.ward">
                            <option value="">Chọn Phường/Xã</option>
                            <option ng-repeat="ward in wards[hamlet.district_id]" ng-value="ward.id">
                                <% ward.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.ward">
                            <strong><% errors.ward[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createHamlet', function ($scope, $http) {
        $scope.hamlet = {
            _token: CSRF_TOKEN,
        };
        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
        $scope.provinces = {};
        $scope.districts = {};
        $scope.wards = {};
        $('#createHamletForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('hamletStore') !!}";
            $scope.loading = true;
            $scope.$apply();
            $.post(url, $scope.hamlet, function(response) {
                if (response.success) {
                    $('#createHamlet').modal('hide');
                    toastr.success(response.message);
                    if (tableElement) tableElement.ajax.reload();
                    $scope.errors = null;
                    document.getElementById("createHamletForm").reset();
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        })

            $scope.getProvinces = function(nation) {
                $scope.hamlet.province_id = "";
                $scope.hamlet.district_id = "";
                $scope.hamlet.ward_id = "";
                if (nation && !$scope.provinces[nation]) {
                    var url = "/admin/location/nations/" + nation + "/provinces";
                    $.get(url, function(response) {
                        if (response.success) {
                            $scope.provinces[nation] = response.data;
                            $scope.$apply();
                        }
                    });
                }
            }

            $scope.getDistricts = function(province) {
                $scope.hamlet.district_id = "";
                $scope.hamlet.ward_id = "";
                if (province && !$scope.districts[province]) {
                    var url = "/admin/location/provinces/" + province + "/districts";
                    $.get(url, function(response) {
                        if (response.success) {
                            $scope.districts[province] = response.data;
                            $scope.$apply();
                        }
                    });
                }
            }

            $scope.getWards = function(district) {
                $scope.hamlet.ward_id = "";
                if (district && !$scope.wards[district]) {
                    var url = "/admin/location/districts/" + district + "/wards";
                    $.get(url, function(response) {
                        if (response.success) {
                            $scope.wards[district] = response.data;
                            $scope.$apply();
                        }
                    });
                }
            }

        $('#createHamlet .select2-create').select2({
            dropdownParent: $('#createHamlet .modal-content')
        });
    })
</script>
