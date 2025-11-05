@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh mục tài khoản ngân hàng
@endsection

@section('content')
    <div ng-controller="account-bank" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            <a href="javascript:void(0)" class="btn btn-info" ng-click="addAccount()"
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
                            <h4 class="semi-bold">Thông tin tài khoản ngân hàng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số tài khoản</label>
                                <input class="form-control" type="text" ng-model="account_number"
                                       ng-class="{'is-invalid': errors && errors.account_number}">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.account_number">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Loại tiền tệ</label>
                                <select class="select2-in-modal form-control" ng-model="currency_id">
                                    <option value="">Chọn loại tiền tệ</option>
                                    <option ng-repeat="b in currency" ng-value="b.id" ng-selected="currency_id == b.id">
                                        <% b.name %>
                                    </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.bank_id">
                                    <strong><% errors.bank_id[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Chủ tài khoản</label>
                                <input class="form-control" type="text" ng-model="account_name"
                                       ng-class="{'is-invalid': errors && errors.account_name}">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.account_name">
                                        <strong><% errors.account_name[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Ngân hàng</label>
                                <select class="select2-in-modal form-control" ng-model="bank_id"
                                        ng-change="chooseBank(bank_id)">
                                    <option value="">Chọn ngân hàng</option>
                                    <option ng-repeat="b in banks" ng-value="b.id"
                                            ng-selected="bank_id == b.id"><% b.name %>
                                    </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.bank_id">
                                    <strong><% errors.bank_id[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Chi nhánh</label>
                                <select class="select2-in-modal form-control" ng-model="bank_branch_id"
                                >
                                    <option value="">Chọn chi nhánh</option>
                                    <option ng-repeat="bb in bankBranches" ng-value="bb.id"
                                            ng-selected="bank_branch_id == bb.id"><% bb.name %>
                                    </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.bank_branch_id">
                                    <strong><% errors.bank_branch_id[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="select2-in-modal form-control" ng-model="status"
                                >
                                    <option ng-repeat="s in statues" ng-value="s.id"
                                            ng-selected="status == s.id"><% s.name %>
                                    </option>
                                </select>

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
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thông tin tài khoản ngân hàng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số tài khoản</label>
                                <input class="form-control" type="text" ng-model="account_number"
                                       ng-class="{'is-invalid': errors && errors.account_number}">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.account_number">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Loại tiền tệ</label>
                                <select class="select2-in-modal form-control" ng-model="currency_id">
                                    <option value="">Chọn loại tiền tệ</option>
                                    <option ng-repeat="b in currency" ng-value="b.id" ng-selected="currency_id == b.id">
                                        <% b.name %>
                                    </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.bank_id">
                                    <strong><% errors.bank_id[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Chủ tài khoản</label>
                                <input class="form-control" type="text" ng-model="account_name"
                                       ng-class="{'is-invalid': errors && errors.account_name}">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.account_name">
                                        <strong><% errors.account_name[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Ngân hàng</label>
                                <select class="select2-in-modal form-control" ng-model="bank_id"
                                        ng-change="chooseBank(bank_id)">
                                    <option value="">Chọn ngân hàng</option>
                                    <option ng-repeat="b in banks" ng-value="b.id"
                                            ng-selected="bank_id == b.id"><% b.name %>
                                    </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.bank_id">
                                    <strong><% errors.bank_id[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label required-label">Chi nhánh</label>
                                <select class="select2-in-modal form-control" ng-model="bank_branch_id"
                                >
                                    <option value="">Chọn chi nhánh</option>
                                    <option ng-repeat="bb in bankBranches" ng-value="bb.id"
                                            ng-selected="bank_branch_id == bb.id"><% bb.name %>
                                    </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.bank_branch_id">
                                    <strong><% errors.bank_branch_id[0] %></strong>
                                </span>
                            </div>

                            <div class="form-group custom-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="select2-in-modal form-control" ng-model="status"
                                >
                                    <option ng-repeat="s in statues" ng-value="s.id"
                                            ng-selected="status == s.id"><% s.name %>
                                    </option>
                                </select>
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
                url: '{!! route('account_banks.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'account_number', title: "Số tài khoản"},
                {data: 'currency', title: "Loại tiền tệ"},
                {data: 'account_name', title: "Chủ tài khoản"},
                {data: 'bank_name', title: "Ngân hàng"},
                {data: 'bank_branch', title: "Chi nhánh"},
                {data: 'statues', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'account_number', search_type: "text", placeholder: "Số tài khoản"},
                {data: 'account_name', search_type: "text", placeholder: "Chủ tài khoản"},
                {data: 'bank_name', search_type: "text", placeholder: "Ngân hàng"},
                {data: 'bank_branch', search_type: "text", placeholder: "Chi nhánh"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "hoạt động"}, {id: 0, name: "khóa"}]
                },
            ],
        }).datatable;

        app.controller('account-bank', function ($scope, $http) {
            $scope.banks = @json($banks);
            $scope.statues = [{
                'id': 1,
                'name': 'hoạt động',
            }, {
                'id': 0,
                'name': 'khóa',
            }];
            $scope.account_name = null;
            $scope.account_number = null;
            $scope.bank_id = null;
            $scope.bank_branch_id = null;
            $scope.currency_id = null;
            $scope.status = 1;

            let bankBranches = @json($bankBranches);
            $scope.currency = @json(\App\Model\Accounting\Currency::getForSelect());

            $scope.chooseBank = function (bank_id) {
                $scope.bankBranches = bankBranches.filter(element => element.bank_id == bank_id);
            };

            $scope.addAccount = function () {
                resetInput();
                $("#createModal").modal('show');
            };

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = table.row($(this).parents('tr')).data();

                $scope.account_name = $scope.editing.account_name;
                $scope.account_number = $scope.editing.account_number;
                $scope.bank_id = $scope.editing.bank_id;
                $scope.currency_id = $scope.editing.currency_id;
                $scope.bank_branch_id = $scope.editing.bank_branch_id;
                $scope.status = $scope.editing.status;
                $scope.bankBranches = @json($bankBranches);

                $scope.errors = null;

                $('.select2-in-modall').trigger('change');
                $('.select2').trigger('change');
                $scope.banks = @json($banks);
                $scope.statues = [{
                    'id': 1,
                    'name': 'hoạt động',
                }, {
                    'id': 0,
                    'name': 'khóa',
                }];

                $scope.$applyAsync();

                $('#editModal').modal('show');
            });


            $('#table-list').on('click', '.btn-branch', function () {
                $scope.editing = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
            });

            $('#editForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/accounting/account-banks/" + $scope.editing.id + "/update";
                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'currency_id': $scope.currency_id,
                        'account_number': $scope.account_number,
                        'account_name': $scope.account_name,
                        'bank_id': $scope.bank_id,
                        'bank_branch_id': $scope.bank_branch_id,
                        'status': $scope.status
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
                var url = "{!! route('account_banks.store') !!}";
                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'currency_id': $scope.currency_id,
                        'account_number': $scope.account_number,
                        'account_name': $scope.account_name,
                        'bank_id': $scope.bank_id,
                        'bank_branch_id': $scope.bank_branch_id,
                        'status': $scope.status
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
                $scope.currency_id = null;
                $scope.account_name = null;
                $scope.account_number = null;
                $scope.bank_id = null;
                $scope.bank_branch_id = null;
                $scope.bankBranches = null;
                $scope.status = 1;
            }

        });
    </script>
    @include('partials.confirm')
@endsection
