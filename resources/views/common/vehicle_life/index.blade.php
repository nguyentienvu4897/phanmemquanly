@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý đời xe
@endsection

@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Vehicle">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool padding-15 text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#vehicleLifeModal" class="btn btn-info" ng-click="errors = null; editing={}">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="vehicleLifeModal" tabindex="-1" role="dialog" aria-hidden="true">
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
                                    <strong><% errors.name[0] %></strong>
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
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    const datatable = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('vehicleLife.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'name', title: "Đời xe"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
            {data: 'updated_by', title: "Người cập nhật"},
            {data: 'updated_at', title: "Ngày cập nhật"},
            {data: 'action', orderable: false, title: "Hành động"}
        ],
        search_columns: [
            {data: 'name', search_type: "text", placeholder: "Đời xe"},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'updated_by', search_type: "select-ajax", placeholder: "Người cập nhật", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            // {
            //     data: 'updated_by', search_type: "select", placeholder: "Người cập nhật",
            //     column_data: EMPLOYEES
            // },
        ]
    }).datatable;

    app.controller('Vehicle', function ($scope, $http) {
        $scope.editing = {};

        $('#table-list').on('click', '.edit', function () {
            let data = datatable.row($(this).parents('tr')).data();
            $scope.editing = {
                id: data.id,
                name: data.name
            }
            $scope.errors = null;
            $scope.$applyAsync();
            $('#vehicleLifeModal').modal('show');
        });

        $scope.submit = function () {
            let url;
            if ($scope.editing.id) {
                url = '{{ route('vehicleLife.update', ['id' => 'vehicleLifeId']) }}'.replace('vehicleLifeId', $scope.editing.id);
            } else {
                url = '{{ route('vehicleLife.store') }}'
            }
            $scope.loading = true;
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.editing,
                success: function(response) {
                    if (response.success) {
                        $('#vehicleLifeModal').modal('hide');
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
