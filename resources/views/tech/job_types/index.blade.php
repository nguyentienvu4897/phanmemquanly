@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Quản lý kiểu công việc
@endsection

@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Tech">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createJobType" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên</th>
                                <th>Người sửa gần nhất</th>
                                <th>Ngày sửa</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="text-search" data-column="name"></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th>
                                    <div style="width: 75px" class="text-left">
                                        <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-hidden="true">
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

                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" ng-disabled="loading" ng-click="submit()"><i class="fa fa-save"></i> Lưu</button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                            </button>
                        </div>

                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
        </div>

        <div class="modal fade" id="createJobType" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="createJobTypeForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thêm mới</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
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
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
        created_by: EMPLOYEES,
    }

    let datatable = initDatatable('table-list', {
        ajax: {
			url: '{!! route('JobType.searchData') !!}',
            data: function (d) {
                mergeSearch(d);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false},
            {data: 'name'},
            {data: 'updated_by'},
            {data: 'updated_at'},
            {data: 'action', orderable: false},
        ],
        column_data
    })

    app.controller('Tech', function ($scope, $http) {
        $scope.editing = {};

        $('#table-list').on('click', '.edit', function () {
            $scope.editing = datatable.row($(this).parents('tr')).data();
            $scope.errors = null;
            $scope.$apply();
            $('#edit-modal').modal('show');
        });

        $scope.submit = function () {
            var url = "/admin/tech/job_types/" + $scope.editing.id + '/update';
            var data = $('#editJobType').serialize();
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

        $('#createJobTypeForm').submit(function(e) {
            e.preventDefault();
            var data = $('#createJobTypeForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                type: 'POST',
                url: "{!! route('JobType.store') !!}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createJobType').modal('hide');
                        document.getElementById('createJobTypeForm').reset();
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
    })
</script>
@include('partials.confirm')
@endsection