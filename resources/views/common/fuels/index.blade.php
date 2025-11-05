@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh mục nhiên liệu
@endsection

@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Vehicle">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createFuelModal" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên</th>
                                <th>Giá</th>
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
                                <label class="form-label">Tên</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name" ng-model="editing.name">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Giá</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="number" name="price" ng-model="editing.price">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.price[0] %>
                                    </strong>
                                </span>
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
    @include('partials.sale.createFuel')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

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
        url: '{!! route('fuel.searchData') !!}',
            data: function (d) {
                mergeSearch(d);
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false},
            {data: 'name'},
            {
                data: 'price',
                render: function (data) {
                    return Number(data).toLocaleString('en');
                }
            },
            {
                data: 'status',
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
        $scope.editing = {};
        $('#table-list').on('click', '.edit', function () {
            $scope.editing = datatable.row($(this).parents('tr')).data();
            $scope.editing.price = Number($scope.editing.price);
            $scope.errors = null;
            $scope.$applyAsync();
            $('#editModal').modal('show');
        });
        $scope.submit = function () {
            var url = "/admin/fuels/" + $scope.editing.id;
            var data = $('#editForm').serialize();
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