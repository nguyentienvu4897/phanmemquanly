@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh mục tài liệu
@endsection

@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Common">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createAttachmentType" class="btn btn-info" ng-click="errors = null">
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
                                <th class="text-search"></th>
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
        <div class="modal fade" id="editAttachmentType" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editAttachmentTypeForm">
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
    @include('partials.sale.createAttachmentType')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
            created_by: EMPLOYEES
        }
        let datatable = initDatatable('table-list', {
            ajax: {
                url: '{!! route('AttachmentType.searchData') !!}',
                data: function(d) {
                    mergeSearch(d);
                }
            },
            columns: [
                {data: 'id'},
                {data: 'name'},
                {data: 'updated_by'},
                {data: 'updated_at'},
                {data: 'action', orderable: false},
            ],
            column_data
        });

        app.controller('Common', function ($scope, $http) {
            $scope.editing = {};

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = datatable.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('#editAttachmentType').modal('show');
            });

            $('#editAttachmentTypeForm').submit(function (e) {
                e.preventDefault();
                $scope.loading = true;
                $scope.$apply();
                var url = "/admin/common/attachment_types/" + $scope.editing.id + "/update";
                var data = $('#editAttachmentTypeForm').serialize();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editAttachmentType').modal('hide');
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