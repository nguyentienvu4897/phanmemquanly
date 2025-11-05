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
    KHAI BÁO CÔNG NỢ ĐẦU KỲ NHÀ CUNG CẤP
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
                <div class="modal-dialog modal-lg modal-dialog-full">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold"><% editId ? 'Chỉnh công nợ đầu kỳ nhà cung cấp' : 'Thêm mới công nợ đầu kỳ nhà cung cấp' %></h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Nhà cung cấp</label>
                                        <span class="text-danger">(*)</span>
                                        <select class="form-control select2-supplier-in-modal" ng-model="supplier_id"
                                                ng-disabled="editId" ng-change="clearSupplierData()">
                                            <option value="">Chọn nhà cung cấp</option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors.supplier_id">
                                            <strong><% errors.supplier_id[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="pull-right mb-1" ng-if="!editId">
                                <button type="button" class="btn btn-primary" ng-click="openModalSearchContract()"><i
                                        class="fa fa-search"></i> Chọn Hợp đồng
                                </button>
                            </div>
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Số hợp đồng mua</th>
                                    <th style="min-width: 200px">Tài khoản</th>
                                    <th style="min-width: 150px">Loại tiền <span class="text-danger">(*)</span></th>
                                    <th style="min-width: 200px">Tỷ giá <span class="text-danger">(*)</span></th>
                                    <th style="min-width: 200px">Công nợ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in items  track by $index">
                                    <td><% $index + 1 %></td>
                                    <td><span ng-bind-html="trustAsHtml(item.code)"></span></td>
                                    <td>
                                        <select class="form-control ng-select2 change-account" ng-select2 ng-model="item.account_id" ng-change="changeAccount(item)">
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
                                        <select class="form-control currency_id" ng-model="item.currency_id">
                                            <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="c.id == item.currency_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['items.' + $index + '.currency_id']">
                                            <strong><% errors['items.' + $index + '.currency_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="item.currency_id == 1" ng-init="item.exchange_rate = 1">
                                        <input class="form-control" type="text" ng-model="item.exchange_rate" onlyNumber disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['items.' + $index + '.exchange_rate']">
                                            <strong><% errors['items.' + $index + '.exchange_rate'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="item.currency_id != 1">
                                        <input class="form-control" type="text" ng-model="item.exchange_rate" only-number-comas >
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['items.' + $index + '.exchange_rate']">
                                            <strong><% errors['items.' + $index + '.exchange_rate'][0] %></strong>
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
                                                   ng-model="item.dept_value" only-number-comas>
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
        let ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountDeptNotChildForSelect());

        let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('declareDebtSupplierBeginning.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', orderable: false, title: "Số phiếu"},
                {data: 'account_name', orderable: false, title: "Tài khoản"},
                {data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
                {data: 'deptable_id', orderable: false, title: "Số hợp đồng"},
                {data: 'contractable_employee_name', orderable: false, title: "Người lập hợp đồng"},
                {data: 'currency', title: "Loại tiền"},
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
                    data: 'customer', search_type: "select-ajax", placeholder: "Nhà cung cấp",
                    url: '{{ route("suppliers.searchSupplierByKeywords") }}'
                },
                {
                    data: 'account_id', search_type: "select", placeholder: "Tài khoản",
                    column_data: @json(\App\Model\Accounting\Account::getAccountDeptNotChildForSelect())
                },
                {
                    data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng",
                },
                {
                    data: 'contractable_employee_id', search_type: "select-ajax", placeholder: "Người lập HĐ",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'employee_create', search_type: "select-ajax", placeholder: "Người tạo",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'employee_update', search_type: "select-ajax", placeholder: "Người sửa",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                // {
                //     data: 'money_from', search_type: "currency", placeholder: "Số tiền từ"
                // },
                // {
                //     data: 'money_to', search_type: "currency", placeholder: "Số tiền đến"
                // },
            ],
            search_by_info: true,
            search_by_time: true,
            create_link: "{{ auth()->user()->can('Khai báo thêm công nợ đầu kỳ nhà cung cấp') ? '#' : false }}"
        }).datatable;

        app.controller('Dept', function ($scope, $http, $sce) {
            $scope.accounts = @json(\App\Model\Accounting\Account::getAccountDeptNotChildForSelect());
            $scope.dataBeginning = @json($dataBeginning);
            $scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
            $scope.isStatus = true;

            $scope.openModalSearchContract = () => {
                if (!$scope.supplier_id) {
                    toastr.warning('Chưa chọn nhà cung cấp');
                } else {
                    $scope.searchBuyContract.open();
                }
            }

            $scope.items = []
            $scope.selectContract = (contract) => {
                const check = $scope.items.find(i => i.id === contract.id && i.contractable_type === contract.contractable_type);
                const exist = $scope.dataBeginning.find(i => i.deptable_id === contract.id && i.deptable_type === contract.contractable_type);
                if (check || exist) {
                    toastr.warning('Hợp đồng đã được chọn.');
                } else {
                    let acc = $scope.items.find(i => i.account_id !== '');
                    contract.type_dept = 1;
                    contract.account_id = acc ? acc.account_id : '';
                    contract.contractable_employee_name = contract.employee_create ? contract.employee_create.info.fullname : '';
                    contract.contractable_employee_code = contract.employee_create ? contract.employee_create.info.code : '';
                    contract.contractable_employee_id = contract.employee_create ? contract.employee_create.id : '';
                    if (contract.currency_id == 1) {
                        contract.exchange_rate = 1;
                    }
                    $scope.items.push(contract)
                    $scope.$applyAsync();
                    toastr.success('Thêm thành công.');
                }
            }

            $scope.searchBuyContract = new BaseSearchModal({
                title: "Hợp đồng nhà cung cấp",
                ajax: {
                    url: "{!! route('searchBuyContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        //d.customer = $scope.customer_id;
                        d.supplier_id = $scope.supplier_id;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng"},
                    {data: 'created_at', orderable: false, title: "Ngày lập"},
                    {data: 'created_by', title: "Người lập"}
                ],
                search_columns: [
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

            $scope.changeAccount = function(account) {
                for (let i = 0; i < $scope.items.length; i++) {
                    if ($scope.items[i].contractable_id != account.contractable_id) {
                        $scope.items[i].account_id = account.account_id;
                    }
                }
                $('.change-account').trigger('change');
            }

            

            $scope.clearData = () => {
                $scope.editId = null;
                $scope.errors = null;
                $scope.supplier_id = null;
                $scope.items = [];
                $('.select2-supplier-in-modal').html(`<option value="">Chọn nhà cung cấp</option>`).trigger('change');
                $scope.$applyAsync();
            }

            $scope.clearSupplierData = () => {
                if ($scope.isStatus) {
                    $scope.items = [];
                }
            }

            $scope.onInputBlur = function (item, value) {
                item.exchange_rate  = value != null ? Number(value).toLocaleString('en') : '';
                return;
            }

            $scope.mappingData = (data, dataNew) => {
                for (let key in data) {
                    data[key] = dataNew[key]
                }
                return data;
            }

            $(document).on('click', '.btn-add', function () {
                $scope.isStatus = true;
                $scope.tmp = $scope.items;
                $scope.onAdd()
            })

            $scope.onAdd = () => {
                $scope.clearData();
                $('#form-modal').modal('show');
            }

            $scope.editId = null;
            $('#table-list').on('click', '.edit', function () {
                $scope.isStatus = false;
                $scope.clearData();
                let dataEdit = table.row($(this).parents('tr')).data();
                $scope.supplier_id = dataEdit.supplier_id;
                $scope.items = [
                    {
                        contract_type: dataEdit.deptable_type,
                        code: dataEdit.deptable_id,
                        id: dataEdit.contract_id,
                        account_id: dataEdit.account_id,
                        type_dept: dataEdit.type_dept,
                        dept_value: dataEdit.dept_value,
                        currency_id: dataEdit.currency_id,
                        exchange_rate: dataEdit.exchange_rate,
                    }
                ]
                $scope.editId = dataEdit.id;
                $scope.$applyAsync();
                $('.select2-supplier-in-modal').html(`<option value="${dataEdit.supplier_id}" selected>${dataEdit.customer.code} - ${dataEdit.customer.fullname}</option>`).trigger('change');
                $('#form-modal').modal('show');
            });

            $('#form').submit(function (e) {
                e.preventDefault();
                let supplier_id = parseInt($scope.supplier_id);
                let items = $scope.items.map(i => {
                    return {
                        contractable_employee_name: i.contractable_employee_name,
                        contractable_employee_code: i.contractable_employee_code,
                        contractable_employee_id: i.contractable_employee_id,
                        contract_type: i.contractable_type,
                        contract_id: i.id,
                        account_id: parseInt(i.account_id) || null,
                        type_dept: i.type_dept,
                        dept_value: i.dept_value,
                        currency_id: i.currency_id || null,
                        exchange_rate: i.exchange_rate || null
                    }
                })

                let url = $scope.editId ? "/admin/accounting/declare-debt-supplier-beginning/" + $scope.editId : "{!! route('declareDebtSupplierBeginning.store') !!}";
                let method = $scope.editId ? 'put' : 'post';

                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    url: url,
                    type: method,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {supplier_id, items},
                    success: function (response) {
                        if (response.success) {
                            $('#form-modal').modal('hide');
                            $scope.editId ? table.draw(false) : table.draw();
                            toastr.success(response.message);
                            $scope.dataBeginning = response.data;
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
