@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh mục Model xe
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('vehicleModels') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="vehicleModels">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createVehicleModel" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên model xe</th>
                                <th>Hãng xe</th>
                                <th>Phân loại xe</th>
                                <th>Trạng thái</th>
                                <th>Người tạo</th>
                                <th>ngày tạo</th>
                                <th>Ngày sửa gần nhất</th>
                                <th>Ngày sửa</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="text-search" data-column="name"></th>
                                <th class="select-search" data-column="vehicle_manufact"></th>
                                <th class="select-search" data-column="vehicle_brand"></th>
                                <th class="select-search" data-column="status"></th>
                                <th></th>
                                <th></th>
                                <th></th>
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
        <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editVehicleModel">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa thông tin Model xe</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên Model xe</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name" ng-model="editingVehicleModel.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hãng xe</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-edit" ng-model="editingVehicleModel.vehicle_manufact_id" ng-class="{'is-invalid': errors && errors.vehicle_manufact_id}" ng-change="getBrands(editingVehicleModel.vehicle_manufact_id)">
                                    <option value="">Chọn hãng xe</option>
                                    <option ng-repeat="manufact in manufacts" ng-value="manufact.id" ng-selected="manufact.id == editingVehicleModel.vehicle_manufact_id">
                                        <% manufact.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vehicle_manufact_id">
                                    <strong>
                                        <% errors.vehicle_manufact_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phân loại xe</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-edit" ng-model="editingVehicleModel.vehicle_brand_id" ng-class="{'is-invalid': errors && errors.vehicle_brand_id}">
                                    <option value="">Chọn phân loại xe</option>
                                    <option ng-repeat="brand in listBrands" ng-value="brand.id" ng-selected="brand.id == editingVehicleModel.vehicle_brand_id">
                                        <% brand.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vehicle_brand_id">
                                    <strong>
                                        <% errors.vehicle_brand_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" ng-model="editingVehicleModel.note" ng-class="{'is-invalid': errors && errors.note}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                    <strong>
                                        <% errors.note[0] %>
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
    @include('partials.sale.createVehicleModel')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
            status: [{id: 1, name: "Hoạt động"}, {id: 2, name: "Khóa"}],
            vehicle_manufact: @json(\App\Model\Common\VehicleManufact::orderBy('name','asc')->get()),
            vehicle_brand: @json(\App\Model\Common\VehicleBrand::orderBy('name','asc')->get()),
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
			url: '{!! route('vehicleModel.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'vehicle_manufact'},
                {data: 'vehicle_brand'},
                {data: 'status',
                    render: function (data) {
                        if(data == 1) {

                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        } else {
                            return `<span class="bg-danger status-span">Khóa</span>`;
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
        app.controller('vehicleModels', function ($scope, $http) {
            $scope.editingVehicleModel = {};
            $scope.brands = [];
            $scope.manufacts = @json(App\Model\Common\VehicleManufact::where('status',1)->get());
            $scope.brands = @json(App\Model\Common\VehicleBrand::where('status',1)->get());
            $scope.listBrands = [];

            $scope.availableBrands = function(obj) {
                if (!obj.vehicle_manufact_id) return [];
                return $scope.brands.filter(val => val.vehicle_manufact_id == obj.vehicle_manufact_id)
            }
            $('#table-list').on('click', '.edit', function () {
                $scope.editingVehicleModel = datatable.row($(this).parents('tr')).data();
                console.log($scope.editingVehicleModel);
                $scope.listBrands = $scope.availableBrands($scope.editingVehicleModel);
                $scope.errors = null;
                $('#edit-modal').modal('show');
                $scope.$apply();
            });

            $scope.getBrands = function(manufact_id, reload = true) {
                $scope.editingVehicleModel.vehicle_brand_id = "";
                $scope.listBrands = $scope.availableBrands($scope.editingVehicleModel);
            }

            $scope.submit = function () {
                var url = "/admin/vehicle-models/" + $scope.editingVehicleModel.id;
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.editingVehicleModel,
                    success: function(response) {
                        if (response.success) {
                            $('#edit-modal').modal('hide');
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
        // angular.element(document).ready(function() {
        //     $('.select2-edit').select2({
        //         dropdownParent: $('#edit-modal .modal-content')
        //     });
        // })

</script>
@include('partials.confirm')
@endsection
