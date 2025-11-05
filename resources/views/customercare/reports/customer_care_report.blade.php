
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo chăm sóc khách hàng
@endsection

@section('content')
    <div class="row" ng-controller="customerCareReport">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Công ty:</label>
                                <select class="form-control select2" ng-model="form.company_id" ng-change="resetDepartment()">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Phòng ban:</label>
                                <select class="form-control select2" ng-model="form.department_id" ng-change="resetEmployee()">
                                    <option value="">Chọn phòng ban</option>
                                    <option ng-repeat="d in getDepartments()" value="<% d.id %>"><% d.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Nhân viên:</label>
                                <select class="form-control select2" ng-model="form.employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in getEmployees()" value="<% e.id %>"><% e.name %></option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Khách hàng</label>
                                <select class="form-control select2-customers" ng-model="form.customer_id">
                                    <option value="">Chọn khách hàng</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">

                            <button class="btn btn-info" ng-click="getCustomerCareData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>


                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                        </div>

                    </div>


                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Mã khách hàng</th>
                            <th rowspan="2">Tên khách hàng</th>
                            <th rowspan="2">Số lần gọi điện</th>
                            <th colspan="4">Phản hồi khách hàng</th>
                            <th rowspan="2">Tỉ lệ hài lòng/ số lần</th>
                        </tr>
                        <tr>
                            <th>Hài lòng</th>
                            <th>Thiết bị</th>
                            <th>NV kinh doanh</th>
                            <th>NV kỹ thuật</th>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat="row in rows" ng-class="{'text-bold': row.fullname}">
                            <td class="text-left v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                            <td><% row.customer.code %> </td>
                            <td><% row.customer.fullname %> </td>
                            <td>
                                <a href="javascript:void(0)" ng-click="showDetail(row)"><% row.total_bill %></a>

                            </td>

                            <td><% row.feedback_type_1 %> </td>
                            <td><% row.feedback_type_2 %> </td>
                            <td><% row.feedback_type_3 %> </td>
                            <td><% row.feedback_type_4 %> </td>
                            <td class="text-right"><% row.feedback_type_1_percent %>%</td>
                        </tr>
                        <tr ng-if="!rows || !rows.length">
                            <td colspan="9">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right" ng-if="rows.length">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page"
                            max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹"
                            next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        @include('partials.modals.customerCareBillDetail')
    </div>
@endsection
@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('customerCareReport', function ($scope) {
            $scope.companies = @json($companies);
            $scope.departments = @json($departments);
            $scope.employees = @json($employees);
            $scope.form = {
                company_id: '',
                department_id: '',
                employee_id: '',
                customer_id: '',
            };

            $scope.rows = [];
            $scope.customer = {};
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_items_detail = 0;
            $scope.per_page = 20;

            $scope.getCustomerCareData = function(page) {
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('customerCareReport.getCustomerCareData') }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.rows = response.data.data;
                            console.log($scope.rows);
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.getCustomerCareData(1);

            $scope.pageChanged = function () {
                $scope.getCustomerCareData($scope.current.page);
            };

            $scope.showDetail = function (row) {
                $scope.customer = row.customer;
                console.log( $scope.customer);
                $scope.$applyAsync();
                $scope.detailModal();
            }

            $scope.searchRequestTable = null;

            $scope.detailModal = function () {
                if (! $scope.searchRequestTable) {
                    $scope.searchRequestTable = new DATATABLE('customer-bill-table', {
                        ajax: {
                            url: '{!! route('customerCareReport.getCustomerCareBillDetail') !!}',
                            data: function (d, context) {
                                d.customer_id = $scope.customer.id
                            }
                        },
                        columns: [
                            {data: 'DT_RowIndex', orderable: false,  class: "text-center"},
                            {data: 'created_at',orderable: false },
                            {data: 'customer_care_type',orderable: false },
                            {data: 'customer_feedback',orderable: false },
                            {data: 'customer_idea',orderable: false },
                            {data: 'customer_rate',orderable: false },
                        ],
                    }).datatable;
                    $scope.$applyAsync();
                } else {
                    $scope.searchRequestTable.draw();
                }

                $("#customerCareBillDetail").modal('show');
            };

            $scope.getDepartments = function() {
                if (!$scope.form.company_id) return $scope.departments;
                return $scope.departments.filter(e => e.company_id == $scope.form.company_id);
            }

            $scope.resetDepartment = function() {
                $scope.form.department_id = '';
                $scope.form.employee_id = '';
                $('.select2').trigger('change');
            }

            $scope.getEmployees = function() {
                if (!$scope.form.department_id) {
                    if (!$scope.form.company_id) return $scope.employees;
                    return $scope.employees.filter(e => e.company_id == $scope.form.company_id);
                }
                return $scope.employees.filter(e => e.department_id == $scope.form.department_id);
            }

            $scope.resetEmployee = function() {
                $scope.form.employee_id = '';
                $('.select2').trigger('change');
            }

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
                $scope.getCustomerCareData(1);
            }

        })
    </script>
@endsection
