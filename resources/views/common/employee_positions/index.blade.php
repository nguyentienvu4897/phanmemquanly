@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý Chức Vụ
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('employee_positions') }}
@endsection
@section('content')
<div class="row" ng-controller="employeePositions" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="" id="show_modal_employee_position" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="employee_position_list">

                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_employee_position" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="form_employee_position">
            @csrf
            <input name="_method" type="hidden" ng-model="editing_employee_position._method">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold" ng-model="modal_title" ng-bind="modal_title"></h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Quản lý"</span>
                            <input class="form-control" type="text" name="name" ng-model="editing_employee_position.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading">
                                <i ng-if="!loading" class="fa fa-save"></i>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                                <i class="fa fa-remove"></i> Hủy
                            </button>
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
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    var table = new DATATABLE('employee_position_list', {
            ajax: {
                url: '{!! route('employeePositions.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);

                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', title: 'Tên chức vụ'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'updated_at', title: 'Ngày cập nhật'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],

        })

        app.controller('employeePositions', function ($scope, $http) {
            $scope.editing_employee_position = {};
            $scope.modal_title  = '';


            $('#employee_position_list').on('click', '.edit', function () {

                $scope.editing_employee_position = table.datatable.row($(this).parents('tr')).data();
                $scope.editing_employee_position._method = 'PUT';
                $scope.errors = null;
                $scope.modal_title  = 'Sửa chức vụ'
                $scope.$apply();
                $('#modal_employee_position').modal('show');
            });

            $('#show_modal_employee_position').on('click', function () {
                $scope.editing_employee_position = {};
                $scope.modal_title  = 'Thêm mới chức vụ';
                $scope.$apply();
                $('#modal_employee_position').modal('show');
            });

            $('#form_employee_position').submit(function (e) {
                e.preventDefault();
                var url = "{!! route('employeePositions.store') !!}",
                    data =  $scope.editing_employee_position;

                $scope.loading = true;
                $scope.$apply();
                if ($scope.editing_employee_position.id) {
                    url = "/admin/employee_positions/" + $scope.editing_employee_position.id;
                }
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                            'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                        },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            $('#modal_employee_position').modal('hide');
                            table.datatable.ajax.reload();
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
                        $scope.$applyAsync();
                    }
                });
            })
        })
</script>
@include('partials.confirm')
@endsection