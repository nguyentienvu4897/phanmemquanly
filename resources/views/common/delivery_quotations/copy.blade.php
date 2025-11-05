@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Sao chép mẫu báo giá vận chuyển
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.delivery_quotations.form')

    <div class="modal fade" id="roadModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Tuyến đường</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>

                        <select class="form-control select2-in-modal" name="road_id" ng-model="road_id">
                            <option value="">Chọn tuyến đường</option>
                            <option ng-repeat="r in form.all_roads track by $index" ng-value="r.id">
                                <% r.name %>
                            </option>
                        </select>


                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-click="submitRoad()"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>

                </div>
                <!-- /.modal-content -->
            </div>
        </div>
    </div>

    <div class="modal fade" id="createRoadModal" tabindex="-1" role="dialog" aria-hidden="true">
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
                                <option value="">Chọn điểm xuất phát</option>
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
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-click="addQuickRoad()" ng-disabled="!form.vehicles.length"><i class="fa fa-save"></i> Áp dụng</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="validRoads" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createRoadForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Dữ liệu đã tồn tại</h4>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="min-width: 250px">Tên</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="r in validRoads">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% r %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.common.DeliveryContract')
<script>
app.controller('Common', function($scope) {
    $scope.form = new DeliveryContract(@json($object));
    $scope.form.id = null;
    @include('common.delivery_quotations.formJs')

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('DeliveryQuotation.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('DeliveryQuotation.index') }}";
                } else {
                    if(response.data && response.data.length) {
                        $scope.validRoads = response.data;
                        toastr.warning(response.message);

                        $('#validRoads').modal('show');
                        $scope.loading.submit = false;

                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading.submit = false;
                    }

                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
