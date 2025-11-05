@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh mục tiền tệ
@endsection

@section('content')
    <div ng-controller="currencies" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            <a href="javascript:void(0)" class="btn btn-info" data-target="#createModal"
                               data-toggle="modal">
                                <i class="fa fa-plus"></i> Thêm mới</a>
                        </div>
                        <table id="table-list">

                        </table>
                    </div>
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
                            <h4 class="semi-bold">Tiền tệ</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Mã</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="code"
                                       ng-model="editing.code"
                                       ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tên</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name"
                                       ng-model="editing.name"
                                       ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tên gọi khác</label>
                                <input class="form-control" type="text" name="other_name"
                                       ng-model="editing.other_name"
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tỷ giá</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="exchange_rate"
                                       ng-model="editing.exchange_rate"
                                />
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.exchange_rate">
                                        <strong><% errors.exchange_rate[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status"
                                        ng-model="editing.status"
                                        ng-class="{'is-invalid': errors && errors.status}"
                                >
                                    <option ng-repeat="status in statuses" ng-value="status.id"
                                            ng-selected="status.id == editing.status"

                                    >
                                        <% status.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.status">
                                <strong><% errors.status[0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading"><i
                                    class="fa fa-save"></i> Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i
                                    class="fa fa-remove"></i> Hủy
                            </button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>

            </form>
        </div>

        <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="createForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Tiền tệ</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Mã</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="code"
                                       ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tên</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name"
                                       ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tên gọi khác</label>
                                <input class="form-control" type="text" name="other_name">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tỷ giá</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="exchange_rate"
                                     />
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.exchange_rate">
                                        <strong><% errors.exchange_rate[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status"
                                        ng-class="{'is-invalid': errors && errors.status}"
                                >
                                    <option ng-repeat="status in statuses" ng-value="status.id"

                                    >
                                        <% status.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.status">
                                <strong><% errors.status[0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading"><i
                                    class="fa fa-save"></i> Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i
                                    class="fa fa-remove"></i> Hủy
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
        var table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('currencies.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'name', title: "Tên"},
                {data: 'other_name', title: "Tên gọi khác"},
                {data: 'exchange_rate', title: "Tỷ giá"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã tiền tệ"},
                {data: 'name', search_type: "text", placeholder: "Tên tiền tệ"},
            ]
        }).datatable;
        app.controller('currencies', function ($scope, $http) {

            $scope.statuses = [
                {id: 1, name: "Hoạt động"},
                {id: 2, name: "Khóa"},
            ];

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = table.row($(this).parents('tr')).data();

                if ($scope.editing.status === 'Hoạt động') {
                    $scope.editing.status = 1;
                } else {
                    $scope.editing.status = 2;
                }
                $scope.errors = null;
                $scope.$apply();
                $('#editModal').modal('show');
            });

            $('#editForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/accounting/currencies/" + $scope.editing.id;
                var data = $scope.editing;
                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            $('#editModal').modal('hide');
                            document.getElementById("editForm").reset();
                            table.draw();
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            })

            $('#createForm').submit(function (e) {
                e.preventDefault();
                var url = "{!! route('currencies.store') !!}";
                var data = $('#createForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            $('#createModal').modal('hide');
                            document.getElementById("createForm").reset();
                            table.draw();
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            });
        });
    </script>
    @include('partials.confirm')
@endsection
