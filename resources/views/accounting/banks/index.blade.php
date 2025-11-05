@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh mục ngân hàng - chi nhánh
@endsection

@section('content')
    <div ng-controller="banks" ng-cloak>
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
                            <h4 class="semi-bold">Ngân hàng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Mã</label>
                                <input class="form-control" type="text"
                                       ng-model="editing.code"
                                       ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên</label>
                                <input class="form-control" type="text"
                                       ng-model="editing.name"
                                       ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên giao dịch quốc tế</label>
                                <input class="form-control" type="text"
                                       ng-class="{'is-invalid': errors && errors.international_business_name}"
                                       ng-model="editing.international_business_name">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.international_business_name">
                                        <strong><% errors.international_business_name[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Địa chỉ giao dịch</label>
                                <input class="form-control" type="text"
                                       ng-class="{'is-invalid': errors && errors.business_address}"
                                       ng-model="editing.business_address">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.business_address">
                                        <strong><% errors.business_address[0] %></strong>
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
                            <h4 class="semi-bold">Ngân hàng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Mã ngân hàng</label>
                                <input class="form-control" type="text" name="code"
                                       ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên ngân hàng</label>
                                <input class="form-control" type="text" name="name"
                                       ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên giao dịch quốc tế</label>
                                <input class="form-control" type="text"
                                       ng-class="{'is-invalid': errors && errors.international_business_name}"
                                       name="international_business_name">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.international_business_name">
                                        <strong><% errors.international_business_name[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Địa chỉ giao dịch</label>
                                <input class="form-control" type="text" name="business_address"
                                       ng-class="{'is-invalid': errors && errors.business_address}"
                                >
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.business_address">
                                        <strong><% errors.business_address[0] %></strong>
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

        <div class="modal fade" id="listBranchModal" tabindex="-1" role="dialog"
             aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">

                        <h4 id="myModalLabel" class="semi-bold">Danh sách chi nhánh</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body modal-body-large">
                        <div style="border-bottom: 1px solid black">
                            <div style="text-align: right">
                                <button class="btn btn-info" type="button" ng-click="addBranch()"> <i class="fa fa-plus"></i> Thêm chi nhánh
                                </button>
                            </div>

                            <table class="table table-bordered no-more-tables table-head-border hover table-list-branch" id="branch-table">
                                <thead>
                                <tr>
                                    <th class="text-center v-align-middle">STT</th>
                                    <th class="text-center v-align-middle">Tên</th>
                                    <th class="text-center v-align-middle">Tỉnh/TP</th>
                                    <th class="text-center v-align-middle">Hành động</th>
                                </tr>
                                </thead>
                                <thead class="search-column">
                                <tr id="search-header">
                                    <th class="text-search"></th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="createBranchModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="createBranchForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thêm chi nhánh</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên chi nhánh</label>
                                <input class="form-control" type="text" name="name"
                                       ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                </span>
                                <input type="hidden" name="bank_id" ng-value="bank_id">
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tỉnh/Thành phố</label>
                                <select class="select2-in-modal form-control" name="province_id">
                                    <option value="">Chọn Tỉnh/TP</option>
                                    <option ng-repeat="p in provinces" ng-value="p.id">
                                        <% p.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.province_id">
                                        <strong><% errors.province_id[0] %></strong>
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

        <div class="modal fade" id="editBranchModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="editBranchForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa chi nhánh</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên chi nhánh</label>
                                <input class="form-control" type="text" ng-model="edit_branch_name"
                                       ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                </span>
                                <input type="hidden" ng-mode="edit_branch_id">
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tỉnh/Thành phố</label>
                                <select class="select2-modal form-control" ng-model="edit_branch_province_id">
                                    <option value="">Chọn Tỉnh/TP</option>
                                    <option ng-repeat="p in provinces" ng-value="p.id"
                                            ng-selected="edit_branch_province_id == p.id">
                                        <% p.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.province_id">
                                        <strong><% errors.province_id[0] %></strong>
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
                url: '{!! route('banks.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã ngân hàng"},
                {data: 'name', title: "Tên ngân hàng"},
                {data: 'international_business_name', title: "Tên giao dịch quốc tế"},
                {data: 'business_address', title: "Địa chỉ giao dịch"},
                {data: 'branch', orderable: false, title: "Chi nhánh"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã ngân hàng"},
                {data: 'name', search_type: "text", placeholder: "Tên ngân hàng"},
            ]
        }).datatable;

        app.controller('banks', function ($scope, $http) {
            $scope.provinces = @json($provinces);

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = table.row($(this).parents('tr')).data();

                $scope.errors = null;
                $scope.$applyAsync();
                $('#editModal').modal('show');
            });

            var showListBranch;

            $('#table-list').on('click', '.btn-branch', function () {
                $scope.editing = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $scope.title_button_branch = 'Thêm mới';
                $scope.edit_branch_name = null;
                $scope.edit_branch_id = null;

                if (!showListBranch) {
                     showListBranch = new DATATABLE('branch-table', {
                        ajax: {
                            url: '{!! route('banks.branch.searchData') !!}',
                            data: function (d, context) {
                                d.bank_id = $scope.editing.id;
                                DATATABLE.mergeSearch(d, context);
                            }
                        },
                        columns: [
                            {data: 'DT_RowIndex', orderable: false, title: "STT"},
                            {data: 'name', title:"Tên"},
                            {data: 'province', title:"Tỉnh/TP"},
                            {data: 'action', orderable: false, title:"Hành động"},
                        ],
                        search_columns: [
                            {data: 'name', search_type: "text", placeholder: "Tên chi nhánh"},
                        ]
                    }).datatable;
                } else showListBranch.draw();

                $("#listBranchModal").modal('show');
            });

            $('.table-list-branch').on('click', '.edit', function () {
                $scope.errors = null;
                $scope.editing_branch = showListBranch.row($(this).parents('tr')).data();
                $scope.edit_branch_name = $scope.editing_branch.name;
                $scope.edit_branch_id = $scope.editing_branch.id;
                $scope.edit_branch_province_id = $scope.editing_branch.province_id;

                $('.select2-in-modal').trigger('change');
                $('.select2').trigger('change');
                $scope.provinces = @json($provinces);

                $scope.$applyAsync();
                $("#editBranchModal").modal('show');

            });

            $('.table-list-branch').on('click', '.delete-branch', function () {
                url = "{{ route('banks.branch.delete', ['id' => 'branchId']) }}";

                $.ajax({
                    type: 'GET',
                    url: url.replace('branchId', $(this).data('branchid')),
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function (response) {
                        if (response.success) {
                            showListBranch.draw();
                            toastr.success('Xóa thành công');
                        } else {
                            toastr.warning('Lỗi xảy ra');
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$apply();
                        table.draw();
                    }
                });
                $scope.$applyAsync();
            });

            $scope.addBranch = function () {
                $("#createBranchModal").modal('show');
                $scope.bank_id = $scope.editing.id;
            }

            $('#editForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/accounting/banks/" + $scope.editing.id + "/update";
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
                var url = "{!! route('banks.store') !!}";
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

            $('#createBranchForm').submit(function (e) {
                e.preventDefault();
                var url = "{!! route('banks.branch.add') !!}";
                var data = $('#createBranchForm').serialize();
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
                            $('#createBranchModal').modal('hide');
                            document.getElementById("createBranchForm").reset();
                            showListBranch.draw();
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

            $('#editBranchForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/accounting/banks/edit-branch/" + $scope.edit_branch_id;
                $scope.loading = true;
                $scope.$apply();

                $.ajax({
                    url: url,
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'name':  $scope.edit_branch_name,
                        'province_id': $scope.edit_branch_province_id,
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#editBranchModal').modal('hide');
                            document.getElementById("editBranchForm").reset();
                            showListBranch.draw();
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
