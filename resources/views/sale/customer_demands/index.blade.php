@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh mục nhu cầu khách hàng
@endsection

@section('content')
    <div ng-controller="customer-demand" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            <a href="javascript:void(0)" class="btn btn-info" ng-click="addCustomerDemand()"
                            >
                                <i class="fa fa-plus"></i> Thêm mới</a>
                        </div>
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
                            <h4 class="semi-bold">Nhu cầu khách hàng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Nhu cầu</label>
                                <textarea class="text-editor form-control"  ng-class="{'is-invalid': errors && errors.name}"
                                          rows="10" ng-model="name">
                                </textarea>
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
                            <h4 class="semi-bold">Nhu cầu khách hàng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Nhu cầu</label>

                                <textarea class="text-editor form-control"  ng-class="{'is-invalid': errors && errors.name}"
                                          rows="10" ng-model="name">
                                </textarea>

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
                url: '{!! route('customerDemands.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'name', title: "Nhu cầu khách hàng", orderable: true},
                {data: 'status_custom', title: "Trạng thái"},
                {data: 'created_by', title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'updated_by', title: "Người sửa"},
                {data: 'updated_at', title: "Ngày sửa"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Nhu cầu khách hàng"},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'updated_by', search_type: "select-ajax", placeholder: "Người sửa", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Hoạt động"}, {id: -1, name: "Khóa"}]
                },
            ],
        }).datatable;

        app.controller('customer-demand', function ($scope, $http) {
            $scope.name = null;

            $scope.addCustomerDemand = function () {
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

            $('#table-list').on('click', '.block', function () {
                $scope.editing = table.row($(this).parents('tr')).data();
                let title = '';
                if($scope.editing.status == 1) {
                     title = 'Đồng ý khóa nhu cầu này?';
                } else {
                     title = 'Đồng ý mở khóa?';
                }

                swal({
                    title: "Xác nhận!",
                    text: title,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "/admin/customers/customer-demands/" +  $scope.editing.id + '/block',
                            type: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            success: function(response) {
                                toastr.success('Thao tác thành công');
                                swal.close();
                                table.draw();
                            },
                            error: function() {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                            }
                        });
                    }
                })
            });

            $('#editForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/customers/customer-demands/" + $scope.editing.id + "/update";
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
                var url = "{!! route('customerDemands.store') !!}";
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
