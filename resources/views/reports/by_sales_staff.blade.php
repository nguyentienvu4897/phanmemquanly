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
    </style>
@endsection

@section('title')
    Báo cáo doanh số theo nhân viên kinh doanh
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
                            @include('partials.common.company-department-filter-singer')

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.bySalesStaff.print')}}" ng-disabled="loading.search || !(data && data.length)">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.bySalesStaff.export')}}" ng-disabled="loading.search || !(data && data.length)">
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
                                    <th class="space-normal v-align-middle head-col-1">STT</th>
                                    <th class="space-normal v-align-middle td-width-350 head-col-2">Nhân viên</th>
                                    <th class="space-normal v-align-middle td-width-300">Tổng giá trị hợp đồng trước thuế</th>
                                    <th class="space-normal v-align-middle">Doanh số xuất hàng</th>
                                    <th class="space-normal v-align-middle">DSTC HĐ có hiệu lực</th>
                                    <th class="space-normal v-align-middle">DSTC HĐ quyết toán </th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th class="head-col-1"></th>
                                    <th class="head-col-2">Tổng cộng</th>
                                    <th class="space-normal v-align-middle text-right"><% summary.total_product_before_vat | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.total_actual_revenue | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.commission_sale | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% summary.settlement_commission_sale | numberOrHyphenNotCommas %></th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part'])
                                        <tr class="text-bold" style="font-size: 13px" ng-if="!loading.search && data && data.length" ng-repeat-start="(dIndex, department) in data track by $index">
                                            <td class="text-left v-align-middle head-col-1"> <% (current.page - 1) * per_page + dIndex + 1 %></td>
                                            <td class="text-left v-align-middle head-col-2"><% department.name %></td>
                                            <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalProductBefore(department.firm_ids, department.wr_ids, '', '', department.name)"><% department.total_product_before_vat | numberOrHyphenNotCommas %></span></td>
                                            <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalActualRevenue(department.firm_revenue_ids, department.wr_revenue_ids, 1, department.department_id, department.name)"><% department.total_actual_revenue | numberOrHyphenNotCommas %></span></td>
                                            <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalCommissionSale(department.firm_support_accounting_ids, department.wr_support_accounting_ids, 1, department.department_id, department.name)"><% department.commission_sale | numberOrHyphenNotCommas %></span></td>
                                            <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalSettlementCommissionSale(1, department.department_id, department.name)"><% department.settlement_commission_sale | numberOrHyphenNotCommas %></span></td>
                                        </tr>
                                            <tr  ng-if="!loading.search && data && data.length" style="font-size: 13px" ng-repeat-start="(eIndex,emp) in department.employee track by $index">
                                                <td class="text-left v-align-middle head-col-1"><% dIndex + 1 %>.<% eIndex + 1 %></td>
                                                <td class="text-left v-align-middle head-col-2"><% emp.fullname %></td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalProductBefore(emp.firm_ids, emp.wr_ids, 2, emp.created_by, emp.fullname)"><% emp.total_product_before_vat | numberOrHyphenNotCommas %></span></td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalActualRevenue(emp.firm_revenue_ids, emp.wr_revenue_ids, 2, emp.created_by, emp.fullname)"><% emp.total_actual_revenue | numberOrHyphenNotCommas %></span</td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalCommissionSale(emp.firm_support_accounting_ids, emp.wr_support_accounting_ids, 2, emp.created_by, emp.fullname)"><% emp.commission_sale | numberOrHyphenNotCommas %></span></td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalSettlementCommissionSale(2, emp.created_by, emp.fullname)"><% emp.settlement_commission_sale | numberOrHyphenNotCommas %></span</td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    @else
                                            <tr  ng-if="!loading.search && data && data.length" style="font-size: 13px" ng-repeat-start="(eIndex,emp) in data track by $index">
                                                <td class="text-left v-align-middle head-col-1"><% dIndex + 1 %>.<% eIndex + 1 %></td>
                                                <td class="text-left v-align-middle head-col-2"><% emp.fullname %></td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalProductBefore(emp.firm_ids, emp.wr_ids, 2, emp.created_by, emp.fullname)"><% emp.total_product_before_vat | numberOrHyphenNotCommas %></span></td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalActualRevenue(emp.firm_revenue_ids, emp.wr_revenue_ids, 2, emp.created_by, emp.fullname)"><% emp.total_actual_revenue | numberOrHyphenNotCommas %></span</td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalCommissionSale(emp.firm_support_accounting_ids, emp.wr_support_accounting_ids, 2, emp.created_by, emp.fullname)"><% emp.commission_sale | numberOrHyphenNotCommas %></span></td>
                                                <td class="space-normal v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openTotalSettlementCommissionSale(2, emp.created_by, emp.fullname)"><% emp.settlement_commission_sale | numberOrHyphenNotCommas %></span</td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                    @endif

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
        @include('reports.modal.modal_total_product_before_vat')
        @include('reports.modal.modal_total_actual_revenue')
        @include('reports.modal.modal_total_commission_sale')
        @include('reports.modal.modal_total_commission_sale_settlement')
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
            $scope.loading = {};
            $scope.contracts = [];
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.employees = EMPLOYEES;
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 10;
            $scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                date_from: '',
                date_to: '',
            };

            $scope.form_detail = {
                employee_id: '',
                customer_name: '',
                customer_id: '',
                code: '',
            }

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

            $scope.changeEmployee = function() {
                $scope.form_detail.employee_id = $scope.form.employee_id;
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
                    url: "{{ route('report.bySalesStaff.searchData') }}",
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

            $scope.clearDetail = function () {
                $scope.form_detail.customer_name = null;
                $scope.form_detail.customer_id = null;
                $scope.form_detail.code = null;
                setTimeout(function() {
                    $('.employee-search').val(null).trigger('change');
                }, 0);
                setTimeout(function() {
                    $('.customer_id').val(null).trigger('change');
                }, 0);
            }

            $scope.openTotalProductBefore = function(firm, wr, typeName, id, titleName) {
                $('#modal-detail').modal('show');
                $scope.contract = {};
                $scope.contract.firm_ids = firm;
                $scope.contract.wr_ids = wr;
                $scope.contract.type = 1;
                $scope.contract.typeName = typeName;
                $scope.detail_title_name = titleName;
                $scope.contract.id = id;
                $scope.clearDetail();
                $scope.filterDetail(1, true);
            }

            $scope.openTotalActualRevenue = function(firm, wr, typeName, id, titleName) {
                $('#modal-detail-revenue').modal('show');
                $scope.contract = {};
                $scope.contract.firm_ids = firm;
                $scope.contract.wr_ids = wr;
                $scope.contract.type = 2;
                $scope.contract.typeName = typeName;
                $scope.detail_title_name = titleName;
                $scope.contract.employee_id_search = $scope.form.employee_id ? $scope.form.employee_id : '';
                $scope.contract.id = id;
                $scope.clearDetail();
                $scope.filterDetail(1, true);
            }

            $scope.openTotalCommissionSale = function(firm, wr, typeName, id, titleName) {
                $('#modal-detail-commission-sale').modal('show');
                $scope.contract = {};
                $scope.contract.firm_ids = firm;
                $scope.contract.wr_ids = wr;
                $scope.contract.type = 3;
                $scope.contract.typeName = typeName;
                $scope.detail_title_name = titleName;
                $scope.contract.id = id;
                $scope.clearDetail();
                $scope.filterDetail(1, true);
            }

            $scope.openTotalSettlementCommissionSale = function(typeName, id, titleName) {
                setTimeout(function() {
                    $('#modal-detail-commission-sale-settlement').modal('show');
                }, 100);
                $scope.contract = {};
                $scope.contract.type = 4;
                $scope.contract.typeName = typeName;
                $scope.detail_title_name = titleName;
                $scope.contract.id = id;
                $scope.contract.employee_id_search = $scope.form.employee_id ? $scope.form.employee_id : '';
                $scope.contract.date_from = $scope.form.date_from ? $scope.form.date_from : '';
                $scope.contract.date_to = $scope.form.date_to ? $scope.form.date_to : '';
                $scope.clearDetail();
                $scope.filterDetail(1, true);
            }

            $scope.filterDetail = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('report.bySalesStaff.search') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.contract,
                        date_from: moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                        date_to: moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                        customer_name: $scope.form_detail.customer_name || '',
                        customer_id: $scope.form_detail.customer_id || '',
                        code: $scope.form_detail.code || '',
                        employee_id: $scope.form_detail.employee_id || '',
                        sortOrder: $scope.sortOrder,
                        sortColumn: $scope.sortColumn,
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.summaryDetail = response.summary;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.pageChangedDetail = function() {
                $scope.filterDetail($scope.current.detail.page);
            };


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

            $(document).on('click', '.print-button-detail', function(event) {
                event.preventDefault();
                let params = {};
                params.date_from = moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD');
                params.date_to = moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD');
                params.customer_name = $scope.form_detail.customer_name || '';
                params.customer_id = $scope.form_detail.customer_id || '';
                params.code = $scope.form_detail.code || '';
                params.employee_id = $scope.form_detail.employee_id || '';
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                let objects = $scope.contract;

                window.open($(this).attr('href') + "?" + $.param({...params,...objects}), '_blank');
            })

            $(document).on('click', '.export-button-detail', function(event) {
                event.preventDefault();
                let params = {};
                params.date_from = moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD');
                params.date_to = moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD');
                params.customer_name = $scope.form_detail.customer_name || '';
                params.customer_id = $scope.form_detail.customer_id || '';
                params.code = $scope.form_detail.code || '';
                params.employee_id = $scope.form_detail.employee_id || '';
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                let objects = $scope.contract;

                window.location.href = $(this).attr('href') + "?" + $.param({...params,...objects});
            })
        })
    </script>
@endsection