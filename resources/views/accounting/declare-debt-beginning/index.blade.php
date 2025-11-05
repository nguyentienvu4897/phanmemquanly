@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .select2-dropdown {
            z-index: 10000;
        }
    </style>
@endsection
@section('title')
    Công nợ đầu kỳ theo khách hàng - hợp đồng
@endsection
@section('content')
    <div class="row" ng-controller="Dept" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="form-modal" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="form">
                @csrf
                <div class="modal-dialog modal-lg modal-dialog-large">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold"><% editId ? 'Chỉnh công nợ đầu kỳ' : 'Thêm mới công nợ đầu kỳ' %></h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Khách hàng/Nhà cung cấp</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-customers-in-modal" ng-model="customer_id"
                                        ng-disabled="editId">
                                    <option value="">Chọn khách hàng</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.customer_id">
                                    <strong><% errors.customer_id[0] %></strong>
                                </span>
                            </div>
                            <div class="pull-right mb-1" ng-if="!editId">
                                <button type="button" class="btn btn-primary" ng-click="openModalSearchContract()"><i
                                        class="fa fa-search"></i> Hợp đồng/đơn hàng
                                </button>
                            </div>
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Loại</th>
                                    <th>Số hợp đồng</th>
                                    <th>Tài khoản</th>
                                    <th style="width: 250px">Công nợ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in items  track by $index">
                                    <td><% $index + 1 %></td>
                                    <td><% item.contract_type %></td>
                                    <td><span ng-bind-html="trustAsHtml(item.code)"></span></td>
                                    <td>
                                        <select class="form-control ng-select2" ng-select2 ng-model="item.account_id">
                                            <option value="">Chọn tài khoản nợ</option>
                                            <option ng-repeat="t in accounts track by $index" ng-value="t.id"
                                                    ng-selected="t.id == item.account_id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['items.' + $index + '.account_id']">
                                            <strong><% errors['items.' + $index + '.account_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <div class="btn-group" role="group" style="margin-top: 1px">
                                                <button id="btnGroupDrop1" type="button"
                                                        class="btn btn-secondary dropdown-toggle" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                    <% item.type_dept == 1 ? 'Dư nợ' : 'Dư có' %>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                    <a class="dropdown-item" href="#" ng-click="item.type_dept = 1">Dư
                                                        nợ</a>
                                                    <a class="dropdown-item" href="#" ng-click="item.type_dept = 2">Dư
                                                        có</a>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" style="width: 250px"
                                                   ng-model="item.dept_value" currency>
                                            <i class="fa fa-times text-danger cursor-pointer"
                                               style="margin-top: 10px; margin-left: 10px" ng-if="!editId"
                                               ng-click="removeItem($index)"></i>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['items.' + $index + '.dept_value']">
                                            <strong><% errors['items.' + $index + '.dept_value'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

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
        let ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountDeptForSelect());

        let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('declareDebtBeginning.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', orderable: false, title: "Mã"},
                {data: 'account_name', orderable: false, title: "Tài khoản"},
                {data: 'customer_name', orderable: false, title: "Khách hàng"},
                {data: 'deptable_type', orderable: false, title: "Loại hợp đồng"},
                {data: 'deptable_id', orderable: false, title: "Mã hợp đồng"},
                {data: 'dept', title: "Dư nợ"},
                {data: 'dept_have', title: 'Dư có'},
                {data: 'employee_create', title: "Người tạo"},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'employee_update', title: "Người sửa"},
                {data: 'updated_at', title: 'Ngày sửa'},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {
                    data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'account_id', search_type: "select", placeholder: "Tài khoản",
                    column_data: @json(\App\Model\Accounting\Account::getAccountsForSelect())
                },
                {
                    data: 'contract_code', search_type: "text", placeholder: "Mã hợp đồng",
                },
                {
                    data: 'employee_create', search_type: "select-ajax", placeholder: "Người tạo",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'employee_update', search_type: "select-ajax", placeholder: "Người sửa",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'money_from', search_type: "currency", placeholder: "Số tiền từ"
                },
                {
                    data: 'money_to', search_type: "currency", placeholder: "Số tiền đến"
                },
            ],
            search_by_info: true,
            search_by_time: true,
            create_link: '#'
        }).datatable;

        app.controller('Dept', function ($scope, $http, $sce) {
            $scope.accounts = @json(\App\Model\Accounting\Account::getAccountsForSelect());

            $scope.openModalSearchContract = () => {
                if (!$scope.customer_id) {
                    toastr.warning('Chưa chọn khách hàng');
                } else {
                    $scope.searchAllContract.open();
                }
            }

            $scope.items = []
            $scope.selectContract = (contract) => {
                const check = $scope.items.find(i => i.id === contract.id && i.contract_costable_type === contract.contract_costable_type);
                if (check) {
                    toastr.warning('Hợp đồng đã được chọn.');
                } else {
                    contract.type_dept = 1;
                    $scope.items.push(contract)
                    $scope.$applyAsync();
                    toastr.success('Thêm thành công.');
                }
            }

            $scope.searchAllContract = new BaseSearchModal({
                title: "Hợp đồng/Đơn hàng",
                ajax: {
                    url: "{!! route('searchContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'declare-debt-beginning';
                        d.customer = $scope.customer_id;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'contract_type', title: "Loại hợp đồng"},
                    {data: 'contract_code', title: "Số hợp đồng"},
                    {data: 'customer_id', orderable: false, title: "Khách hàng"},
                    {data: 'payed_cost', title: "Tổng thanh toán"},
                    {data: 'employee_create', title: "Người lập"}
                ],
                search_columns: [
                    {
                        data: 'contract_type', search_type: "select", placeholder: "Loại hợp đồng",
                        column_data: [
                            {id: 'firm', name: 'Hợp đồng hãng'},
                            {id: 1, name: 'Hợp đồng'},
                            {id: 2, name: 'Đơn hàng'},
                            {id: 3, name: 'Hợp đồng nguyên tắc'},
                            {id: 4, name: 'Hợp đồng thúc đẩy bán'},
                            {id: 5, name: 'Đơn hàng thúc đẩy bán'},
                            {id: 6, name: 'Phụ lục bổ sung'},
                            {id: 7, name: 'Phụ lục HĐNT'},
                            {id: 'services', name: 'Hợp đồng gói dịch vụ'},
                            {id: 'projects', name: 'Hợp đồng dự án'},
                            {id: 'opening_contract', name: 'Hợp đồng đầu kỳ'},
                            {id: 'buy_contracts_2', name: 'Hợp đồng mua nước ngoài'},
                            {id: 'inland_buy_contracts', name: 'Hợp đồng mua ngoài'},
                            {id: 'inland_buy_contracts_2', name: 'Hợp đồng mua trong nước'},
                        ]
                    },
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                ],
                in_modal: true
            }, function (obj) {
                $scope.selectContract(obj);
                $scope.$applyAsync();
            })

            $scope.removeItem = (idx) => {
                $scope.items.splice(idx, 1);
                $scope.$applyAsync();
            }

            $scope.trustAsHtml = function (html) {
                return $sce.trustAsHtml(html);
            }

            $scope.clearData = () => {
                $scope.editId = null;
                $scope.errors = null;
                $scope.customer_id = null;
                $scope.items = [];
                $('.select2-customers-in-modal').html(`<option value="">Chọn khách hàng</option>`).trigger('change');
                $scope.$applyAsync();
            }

            $scope.mappingData = (data, dataNew) => {
                for (let key in data) {
                    data[key] = dataNew[key]
                }
                return data;
            }

            $(document).on('click', '.btn-add', function () {
                $scope.onAdd()
            })

            $scope.onAdd = () => {
                $scope.clearData();
                $('#form-modal').modal('show');
            }

            $scope.editId = null;
            $('#table-list').on('click', '.edit', function () {
                $scope.clearData();
                let dataEdit = table.row($(this).parents('tr')).data();
                $scope.customer_id = dataEdit.customer_id;
                $scope.items = [
                    {
                        contract_type: dataEdit.deptable_type,
                        code: dataEdit.deptable_id,
                        id: dataEdit.contract_id,
                        account_id: dataEdit.account_id,
                        type_dept: dataEdit.type_dept,
                        dept_value: dataEdit.dept_value.toLocaleString('en'),
                        deptable_type: dataEdit.deptable_type
                    }
                ]
                $scope.editId = dataEdit.id;
                $scope.$applyAsync();
                $('.select2-customers-in-modal').html(`<option value="${dataEdit.customer_id}" selected>${dataEdit.customer.code} - ${dataEdit.customer.fullname}</option>`).trigger('change');
                $('#form-modal').modal('show');
            });

            $('#form').submit(function (e) {
                e.preventDefault();
                let customer_id = parseInt($scope.customer_id);
                let items = $scope.items.map(i => {
                    return {
                        contract_type: i.contract_costable_type,
                        contract_id: i.id,
                        account_id: parseInt(i.account_id) || null,
                        type_dept: i.type_dept,
                        dept_value: parseNumberString(i.dept_value)
                    }
                })

                let url = $scope.editId ? "/admin/accounting/declare-debt-beginning/" + $scope.editId : "{!! route('declareDebtBeginning.store') !!}";
                let method = $scope.editId ? 'put' : 'post';

                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    url: url,
                    type: method,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {customer_id, items},
                    success: function (response) {
                        if (response.success) {
                            $('#form-modal').modal('hide');
                            $scope.editId ? table.draw(false) : table.draw();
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
        })
    </script>
    @include('partials.confirm')
@endsection
