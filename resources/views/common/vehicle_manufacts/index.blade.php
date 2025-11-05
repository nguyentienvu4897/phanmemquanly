@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh mục hãng xe
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('vehicleManufacts') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="vehicleManufacts">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createVehicleManufact" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hãng</th>
                                <th>Ghi chú</th>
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
        <div class="modal fade" id="editVehicle" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editVehicleManufact">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa thông tin hãng xe</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name" ng-model="editingVehicleManufact.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" name="note" ng-model="editingVehicleManufact.note" ng-class="{'is-invalid': errors && errors.note}">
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
    @include('partials.sale.createVehicleManufact')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
			url: '{!! route('vehicleManufact.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'note'},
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
        app.controller('vehicleManufacts', function ($scope, $http) {
            $scope.editingVehicleManufact = {};
            // $scope.suppliers = @json(App\Model\Sale\Supplier::where('status',1)->get());
            // $scope.drives = @json(App\Model\Common\Drive::where('status',1)->get());
            $('#table-list').on('click', '.edit', function () {
                $scope.editingVehicleManufact = datatable.row($(this).parents('tr')).data();
                $('.select2-edit').each(function () {
                    if (this.dataset.model) {
                        if (!$scope.editingVehicleManufact[this.dataset.model]) $scope.editingVehicleManufact[this.dataset.model] = "";
                        $(this).val($scope.editingVehicleManufact[this.dataset.model]);
                        $(this).trigger('change');
                    }
                })
                $scope.errors = null;
                $scope.$apply();
                $('#editVehicle').modal('show');
            });

            $scope.submit = function () {
                var url = "/admin/vehicle-manufacts/" + $scope.editingVehicleManufact.id;
                var data = $('#editVehicleManufact').serialize();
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
                            $('#editVehicle').modal('hide');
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
        angular.element(document).ready(function() {
            $('.select2-edit').select2({
                dropdownParent: $('#editVehicleManufact .modal-content')
            });
        })
</script>
@include('partials.confirm')
@endsection