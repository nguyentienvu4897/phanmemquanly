@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý tuyến đường
@endsection

@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Vehicle">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createRoadModal" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên</th>
                                <th>Km</th>
                                <th>Trạng thái</th>
                                <th>Người tạo</th>
                                <th>Ngày tạo</th>
                                <th>Người sửa gần nhất</th>
                                <th>Ngày sửa</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="text-search" data-column="name"></th>
                                <th></th>
                                <th class="select-search" data-column="status"></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th class="select-search" data-column="updated_by"></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Điểm xuất phát</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-in-modal" ng-model="editing.start_point_id" name="start_point_id">
                                    <option value="" ng-selected="!editing.start_point_id">Chọn điểm xuất phát</option>
                                    <option ng-repeat="p in start_points" value="<% p.id %>" ng-selected="p.id == editing.start_point_id">
                                        <% p.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.start_point_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tỉnh</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-in-modal" ng-model="editing.province_id" name="province_id" ng-change="changeProvince(editing)">
                                    <option value="" ng-selected="!editing.province_id">Chọn tỉnh</option>
                                    <option ng-repeat="p in provinces" value="<% p.id %>" ng-selected="p.id == editing.province_id">
                                        <% p.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.province_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Huyện</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-in-modal" ng-model="editing.district_id" name="district_id" ng-change="changeDistrict(road)">
                                    <option value="" ng-selected="!editing.district_id">Chọn huyện</option>
                                    <option ng-repeat="d in availableDistricts(editing)" value="<% d.id %>" ng-selected="d.id == editing.district_id">
                                        <% d.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.district_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phường/Xã</label>
                                <select class="form-control select2-in-modal" ng-model="editing.ward_id" name="ward_id">
                                    <option value="" ng-selected="!editing.ward_id">Chọn Phường/Xã</option>
                                    <option ng-repeat="d in availableWards(editing)" value="<% d.id %>" ng-selected="d.id == editing.ward_id">
                                        <% d.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.ward_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Số km</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="number" name="km" ng-model="editing.km">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.km[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Chi tiết</label>
                                <input class="form-control" type="text" name="note" ng-model="editing.note">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.note[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="is_urban" name="is_urban" ng-model="editing.is_urban">
                                        <label class="border-checkbox-label m-0" for="is_urban">Nội thành</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control" ng-model="editing.status" name="status">
                                    <option value="">Chọn trạng thái</option>
                                    <option value="0" ng-selected="editing.status == 0">Khóa</option>
                                    <option value="1" ng-selected="editing.status == 1">Hoạt động</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.status[0] %>
                                    </strong>
                                </span>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading" ng-click="submit()"><i class="fa fa-save"></i> Lưu</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                                </button>
                            </div>

                        </div>
                        <!-- /.modal-content -->
                    </div>
                </div>
            </form>
        </div>
    </div>
    @include('partials.sale.createRoad')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.common.Road')
<script>
    column_data = {
        created_by: @json(\App\Employee::getAll()),
        updated_by: @json(\App\Employee::getAll()),
        status: [{id: 0, name: "Khóa"}, {id: 1, name: "Hoạt động"}]
    }
    initSearchColumn('table-list');
    var tableElement = $('#table-list');
    var datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
        url: '{!! route('road.searchData') !!}',
            data: function (d) {
                mergeSearch(d);
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false},
            {data: 'name'},
            {data: 'km',
                render: function (data) {
                    return Number(data || 0);
                }
            },
            {data: 'status',
                render: function (data) {
                    if(data == 0) {
                        return `<span class="bg-danger status-span">Khóa</span>`;
                    } else {
                        return `<span class="bg-success status-span">Hoạt động</span>`;
                    }
                }
            },
            {data: 'created_by'},
            {data: 'created_at'},
            {data: 'updated_by'},
            {data: 'updated_at'},
            {data: 'action', orderable: false},
        ],
        initComplete: datatableInitComplete(),
        drawCallback: function() {
            saveSearch(datatable);
        }
    });
    app.controller('Vehicle', function ($scope, $http) {
        $scope.editing = new Road({});
        $('#table-list').on('click', '.edit', function () {
            $scope.editing = new Road(datatable.row($(this).parents('tr')).data());
            console.log($scope.editing );
            $scope.errors = null;
            $scope.$applyAsync();
            setTimeout(() => {
                $('.select2-in-modal').trigger('change');
            })
            $('#editModal').modal('show');
        });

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

        $scope.submit = function () {
            var url = "/admin/roads/" + $scope.editing.id;
            var data = $scope.editing.submit_data;
            $scope.loading = true;
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        datatable.ajax.reload();
                        toastr.success(response.message);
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
        }
    })
</script>
@include('partials.confirm')
@endsection
