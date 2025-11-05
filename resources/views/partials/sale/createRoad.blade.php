<div class="modal fade" id="createRoadModal" tabindex="-1" role="dialog" aria-hidden="true" ng-controller="createRoad">
    <form method="POST" role="form" id="createRoadForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới tuyến đường</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Điểm xuất phát</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-in-modal" ng-model="road.start_point_id" name="start_point_id">
                            <option value="" ng-selected="!road.start_point_id">Chọn điểm xuất phát</option>
                            <option ng-repeat="p in start_points" value="<% p.id %>" ng-selected="p.id == road.start_point_id">
                                <% p.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.start_point_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tỉnh</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-in-modal" ng-model="road.province_id" name="province_id" ng-change="changeProvince(road)">
                            <option value="" ng-selected="!road.province_id">Chọn tỉnh</option>
                            <option ng-repeat="p in provinces" value="<% p.id %>" ng-selected="p.id == road.province_id">
                                <% p.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.province_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Huyện</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-in-modal" ng-model="road.district_id" name="district_id" ng-change="changeDistrict(road)">
                            <option value="" ng-selected="!road.district_id">Chọn huyện</option>
                            <option ng-repeat="d in availableDistricts(road)" value="<% d.id %>" ng-selected="d.id == road.district_id">
                                <% d.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.district_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phường/Xã</label>
                        <select class="form-control select2-in-modal" ng-model="road.ward_id" name="ward_id">
                            <option value="" ng-selected="!road.ward_id">Chọn phường xã</option>
                            <option ng-repeat="w in availableWards(road)" value="<% w.id %>" ng-selected="w.id == road.ward_id">
                                <% w.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.ward_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số km</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="number" name="km" ng-model="road.km">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.km[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chi tiết</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="note" ng-model="road.note">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.note[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="is_urban_create" name="is_urban" ng-model="road.is_urban">
                                <label class="border-checkbox-label m-0" for="is_urban_create">Nội thành</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
<script>
    app.controller('createRoad', function ($scope, $http) {
        $scope.road = new Road({});

        $('#createRoadForm').submit(function(e) {
            e.preventDefault();
            var data = $scope.road.submit_data;
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('road.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createRoadModal').modal('hide');
                        $scope.road = new Road({});
                        toastr.success(response.message);
                        if (datatable) datatable.ajax.reload();
                        $scope.errors = null;
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$apply();
                }
            });
        })

        $scope.provinces = @json(\App\Model\Common\Province::getForSelect());
        $scope.districts = @json(\App\Model\Common\District::getForSelect());
        $scope.wards = @json(\App\Model\Common\Ward::getForSelect());
        $scope.start_points = @json(\App\Model\Common\DeliveryStartPoint::getForSelect());

        $scope.availableDistricts = function(obj) {
            if (!obj.province_id) return [];
            return $scope.districts.filter(val => val.province_id == obj.province_id);
        }

        $scope.availableWards = function(obj) {
            if (!obj.district_id) return [];
            return $scope.wards.filter(val => val.district_id == obj.district_id);
        }

        $scope.changeProvince = function(obj) {
            if (!$scope.availableDistricts(obj).find(val => val.id == obj.district_id)) obj.district_id = '';
        }

        $scope.changeDistrict = function(obj) {
            if (!$scope.availableWards(obj).find(val => val.id == obj.ward_id)) obj.ward_id = '';
        }
    })
</script>
