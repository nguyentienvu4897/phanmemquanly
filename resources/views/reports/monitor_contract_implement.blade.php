@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .basic-table {
            max-height: calc(100vh - 50px);
            min-height: 400px;
            width: 100%;
            overflow: scroll;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
        .basic-table .head-col-1 {
            min-width: 60px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-2 {
            position: sticky;
            left: 60px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
    </style>
@endsection

@section('title')
    Báo cáo theo dõi thực hiện hợp đồng
@endsection

@section('content')
    <div ng-controller="commissionQuarter">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">

                            @include('partials.common.company-department-filter-singer')

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" >
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.monitorContractImplement.print')}}" ng-disabled="loading.search || !(data && data.length)">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.monitorContractImplement.export')}}" ng-disabled="loading.search || !(data && data.length)">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th class="space-normal v-align-middle head-col-1" rowspan="2">STT</th>
                                    <th class="space-normal v-align-middle td-width-350 head-col-2" rowspan="2">Hợp đồng</th>
                                    <th class="space-normal v-align-middle td-width-300" rowspan="2">Khách hàng</th>
                                    <th class="space-normal v-align-middle" rowspan="2">Giá trị hợp đồng</th>
                                    <th class="space-normal v-align-middle" colspan="2">Doanh số thực xuất trong kì</th>
                                    <th class="space-normal v-align-middle" rowspan="2">Số tiền thực thu trong kì</th>
                                    <th class="space-normal v-align-middle" colspan="2">Tổng doanh số tiêu chuẩn hợp đồng</th>
                                    <th class="space-normal v-align-middle" colspan="3">Công nợ</th>

                                </tr>
                                <tr>
                                    <th>Theo HĐ</th>
                                    <th>Tiêu chuẩn</th>
                                    <th>Tiêu chuẩn</th>
                                    <th>Thực xuất</th>
                                    <th>Phải thu</th>
                                    <th>Đã thu</th>
                                    <th>Còn nợ</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th class="head-col-1"></th>
                                    <th class="head-col-2">Tổng cộng</th>
                                    <th></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.total_after_vat | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.revenue_contract | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.standard_amount_export | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.income_money | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.standard_amount | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.standard_amount_exported | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.income | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.incomed | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.income_remain | numberOrHyphenNotCommas %></th>

                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold" style="font-size: 13px" ng-if="!loading.search && data && data.length" ng-repeat-start="(dIndex, department) in data track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% dIndex + 1 %></td>
                                    <td class="text-left v-align-middle head-col-2"><% department.department_name %></td>
                                    <td class="space-normal v-align-middle"></td>
                                    <td class="space-normal v-align-middle text-right"><% department.total_after_vat | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.revenue_contract | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.standard_amount_export | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.income_money | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.standard_amount | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.standard_amount_exported | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.income | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.incomed | numberOrHyphenNotCommas %></td>
                                    <td class="space-normal v-align-middle text-right"><% department.income_remain | numberOrHyphenNotCommas %></td>


                                </tr>
                                    <tr class="text-bold-small" style="font-size: 13px" ng-repeat-start="(eIndex,employee) in department.employees track by $index">
                                        <td class="text-left v-align-middle head-col-1"><% dIndex + 1 %>.<% eIndex + 1 %></td>
                                        <td class="text-left v-align-middle head-col-2"><% employee.employee_code %> - <% employee.employee_name %></td>
                                        <td class="space-normal v-align-middle"></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.total_after_vat | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.revenue_contract | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.standard_amount_export | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.income_money | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.standard_amount | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.standard_amount_exported | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.income | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.incomed | numberOrHyphenNotCommas %></td>
                                        <td class="space-normal v-align-middle text-right"><% employee.income_remain | numberOrHyphenNotCommas %></td>

                                    </tr>
                                        <tr ng-repeat="(cIndex, contract) in employee.contracts track by $index">
                                            <td class="text-left v-align-middle head-col-1">
                                                <% dIndex + 1 %>.<% eIndex + 1 %>.<% cIndex + 1 %>
                                            </td>
                                            <td class="text-left v-align-middle head-col-2 td-width-350">
                                                <div ng-bind-html="trustAsHtml(getContractLink(contract))"></div>
                                            </td>
                                            <td class="space-normal v-align-middle"><% contract.customer_code %> - <% contract.customer_name %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.total_after_vat | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.revenue_contract | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.standard_amount_export | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.income_money | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.standard_amount | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.standard_amount_exported | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.income | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.incomed | numberOrHyphenNotCommas %></td>
                                            <td class="space-normal v-align-middle text-right"><% contract.income_remain | numberOrHyphenNotCommas %></td>

                                        </tr>

                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="14"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="14">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('commissionQuarter', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.loading = {};
            $scope.contracts = [];
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 30;
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
            };

            $scope.convertToRoman = convertToRoman;
            let onload = false;
            const urlParams = new URLSearchParams(window.location.search);
            let arr = {...$scope.form};
            for (const item in arr) {
                if (urlParams.get(item)) {
                    onload = true;
                    $scope.form = {...$scope.form, [item]: urlParams.get(item)}
                }
            }
            if (urlParams.get('created_at')) {
                onload = true;
                let created_at = urlParams.get('created_at');
                $scope.form.date_from = created_at;
                $scope.form.date_to = created_at;
            }



            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['date_from', 'date_to'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item] && !$scope.form.contract_code) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
            }

            $scope.filter = function(page = 1, reload = false) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.monitorContractImplement.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        date_from: moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                        date_to: moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                        reload: reload,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.summary = response.summary;
                            $scope.total = response.total;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            if (onload) {
                $scope.filter(1);
            }

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.getAmount = function (amount) {
                if (typeof amount == "undefined") return;
                if (amount < 0) {
                    return `<span class="text-danger">(${roundNumber(Math.abs(amount)).toLocaleString('en')})</span>`;
                }
                return `<span>${roundNumber(Math.abs(amount), 0).toLocaleString('en')}</span>`;
            }

            $scope.getContractLink = function (contract) {
                if (contract.contract_type == 'firm') {
                    return `<a target="_blank" href="/admin/sale/firm-contracts/${contract.contract_id}">${contract.contract_code}</a>`;
                }
                if (contract.contract_type == 'wr') {
                    return `<a target="_blank" href="/admin/customer-care/warranty_repair_contracts/${contract.contract_id}/show">${contract.contract_code}</a>`;
                }
                return '';
            }

            $scope.clear = function () {
                for (const item in $scope.form_detail) {
                    $scope.form_detail[item] = '';
                }
                $scope.errors = {};
                $scope.$applyAsync();
                $('.select2-customers-in-modal').trigger('change');
            }


            $(document).on('click', '.print-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999";
            })
        })
    </script>
@endsection
