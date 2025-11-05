@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách điểm đầu
@endsection

@section('content')
<div class="row" ng-controller="Common">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createStartPoint" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên</th>
                            <th>Người sửa gần nhất</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
                            <th class="select-search" data-column="updated_by"></th>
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
            @method('PUT')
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
                            <span class="help">VD: "Liên Ninh, Hà Nội"</span>
                            <input class="form-control" type="text" name="name" ng-model="editing.name">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
    </div>
</div>
@include('partials.modals.createDeliveryStartPoint')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
            updated_by: @json(\App\Employee::getAll())
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('deliveryStartPoint.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'updated_by'},
                {data: 'action', orderable: false},
            ],
            initComplete: datatableInitComplete()
        });
        app.controller('Common', function ($scope, $http) {
            $scope.editing = {};

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = datatable.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('#editModal').modal('show');
            });

            $('#editForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/delivery_start_points/" + $scope.editing.id;
                var data = $('#editForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        datatable.ajax.reload();
                        toastr.success(response.message);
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
@include('partials.confirm')
@endsection