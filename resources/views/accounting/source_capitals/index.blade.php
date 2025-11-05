@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh mục nguồn vốn
@endsection

@section('content')
    <div ng-controller="source-capital" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list">

                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="createForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thông tin nguồn vốn</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên</label>
                                <input class="form-control" type="text" ng-model="name"
                                       ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading"><i
                                        class="fa fa-save"></i> Lưu
                                </button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal"
                                        ng-disabled="loading"><i
                                        class="fa fa-remove"></i> Hủy
                                </button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </div>
            </form>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="editForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thông tin nguồn vốn</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên</label>
                                <input class="form-control" type="text" ng-model="name"
                                       ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading"><i
                                        class="fa fa-save"></i> Lưu
                                </button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal"
                                        ng-disabled="loading"><i
                                        class="fa fa-remove"></i> Hủy
                                </button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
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
                url: '{!! route('sourceCapitals.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'name', title: "Tên nguồn vốn"},
                {data: 'created_by', title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'updated_by', title: "Người sửa"},
                {data: 'updated_at', title: "Ngày sửa"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên nguồn vốn"},
            ],
            create_modal: "createModal"
        }).datatable;

        app.controller('source-capital', function ($scope, $http) {
            $scope.name = null;

            $scope.addSourceCapital = function () {
                resetInput();
                $("#createModal").modal('show');
            };

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = table.row($(this).parents('tr')).data();
                $scope.name = $scope.editing.name;
                $scope.errors = null;

                $scope.$applyAsync();

                $('#editModal').modal('show');
            });


            $('#editForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/accounting/source-capitals/" + $scope.editing.id + "/update";
                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'name': $scope.name,
                    },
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
                var url = "{!! route('sourceCapitals.store') !!}";
                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'name': $scope.name,
                    },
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

            function resetInput() {
                $scope.name = null;
                $scope.errors = null;
            }

        });
    </script>
    @include('partials.confirm')
@endsection
