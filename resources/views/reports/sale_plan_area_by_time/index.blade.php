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
    Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo thời gian
@endsection

@section('content')
    <div ng-controller="Commodity">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Bộ lọc</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Năm</label>
                                    <select class="form-control select2-dynamic year" ng-model="form.year">
                                        <option value="">Chọn Năm</option>
                                        <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                            <% y.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.year %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ tháng</label>
                                    <select class="form-control select2-dynamic from_month" ng-model="form.from_month">
                                        <option value="">Chọn tháng</option>
                                        <option ng-repeat="m in months" ng-value="m.id" ng-selected="form.from_month ==  m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.from_month %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến tháng</label>
                                    <select class="form-control select2-dynamic to_month" ng-model="form.to_month">
                                        <option value="">Chọn tháng</option>
                                        <option ng-repeat="m in months" ng-value="m.id" ng-selected="form.to_month == m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                    <% errors.to_month %>
                                </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Tỉnh/TP :</label>
                                    <select class="form-control select2 province_ids" ng-model="form.province_ids" multiple>
                                        <option ng-repeat="p in provinces" ng-value="p.id"><% p.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.province_ids %>
                                    </span>
                                </div>
                            </div>
                            @php
                                $form = $object_name ?? 'form';
                                $disable_label = $label ?? 'show';
                                $permissions = $permissions ?? [];
                                $disable_part = $disable_part ?? false;
                                $disable_employee = $disable_employee ?? false;
                                $manager_department_ids = array_unique(auth()->user()->manage_departments);
                            @endphp

                            @if (@$permissions['is_all_company'])
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Công ty</label> 
                                        <select class="form-control select2"  id="select-company" ng-model="{{ $form }}.company_id" ng-change="onChangeCompany()">
                                            <option value="">Chọn công ty</option>
                                            <option ng-repeat="c in companies track by $index" value="<% c.id %>" ng-selected="c.id == {{ $form }}.company_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="text-danger">
                                            <% errors.company_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif
                            @if (@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department'] && count($manager_department_ids) > 1)
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        @if ($disable_label == 'show') <label class="{{ (isset($isRequire)) ? 'required-label' : '' }}">Phòng ban</label> @endif
                                        <select class="form-control select2"  id="select-department" ng-model="{{ $form }}.department_id" ng-change="onChangeDepartment()">
                                            <option value="">Chọn phòng ban</option>
                                            <option ng-repeat="d in departments track by $index" value="<% d.id %>" ng-selected="d.id == {{ $form }}.department_id">
                                                <% d.name %>
                                            </option>
                                        </select>
                                        <span class="text-danger">
                                            <% errors.department_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif
                            @if ((@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department']) && !$disable_part)
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        @if ($disable_label == 'show') <label>Bộ phận</label> @endif
                                        <select class="form-control select2"  id="select-part" ng-model="{{ $form }}.part_id" ng-change="onChangePart()">
                                            <option value="">Chọn bộ phận</option>
                                            <option ng-repeat="b in parts track by $index" value="<% b.id %>" ng-selected="b.id == {{ $form }}.part_id">
                                                <% b.name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                            @if ((@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department'] || @$permissions['is_part']) && !$disable_employee)
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        @if ($disable_label == 'show') <label>Nhân viên</label> @endif
                                        <select class="form-control select2" id="select-employee" ng-model="{{ $form }}.employee_id" ng-change="changeEmployee()">
                                            <option value="">Chọn nhân viên</option>
                                            <option ng-repeat="e in employees track by $index" value="<% e.id %>" ng-selected="e.id == {{ $form }}.employee_id">
                                                <% e.name %>
                                            </option>
                                        </select>
                                        <span class="text-danger">
                                            <% errors.employee_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <a href="<% (!loading.search && datas && datas.length) ? printURL() : 'javascript:void(0);' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search || !(datas && datas.length)">
                                <i ng-if="!loading.search" class="fa fa-print"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                In
                            </a>
                            <a href="<% (!loading.search && datas && datas.length) ? exportExcelURL() : 'javascript:void(0);' %>" target="_blank" class="btn btn-primary text-light mr-1" ng-disabled="loading.search || !(datas && datas.length)">
                                <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Xuất excel
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Chi tiết</h4>
                        <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                                <label class="border-checkbox-label m-0" for="expand">Xem chi tiết nhân viên</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && datas && datas.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="basic-table" ng-if="(!loading.search && datas && datas.length)">
                            <!-- Phân loại theo report type ng-if="!loading.search && datas && datas.length"-->
                            @if (@$permissions['is_all_company'] || @$permissions['is_company'])
                                @include('reports.sale_plan_area_by_time.sub')
                            @elseif(@$permissions['is_department'] || @$permissions['is_part'])
                                @include('reports.sale_plan_area_by_time.plan_month_department_sub')
                            @else
                                @include('reports.sale_plan_area_by_time.plan_month_employee_sub')
                            @endif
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
        @include('reports.sale_plan_by_province.modal.modal_quantity_customer_sales')
        @include('reports.sale_plan_by_province.modal.modal_quantity_contract_sales')
        @include('reports.sale_plan_by_province.modal.modal_quantity_settlement_sales')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.reports.MarketPlanReport')
    @include('partials.classes.reports.MarketPlanReportCompany')
    @include('partials.classes.reports.MarketPlanReportEmployee')
    @include('partials.classes.reports.MarketPlanReportDepartment')
    @include('partials.classes.reports.MarketPlanReportProvince')
    @include('partials.classes.reports.MarketPlanReportMonth')

    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Commodity', function ($scope) {
            let permissions = @json($permissions);

            @include('partials.common-js.company-department-filter-singer-js')

            $scope.form = new MarketPlanReport({});
            $scope.years = @json($years);
            $scope.months = @json($months);
            $scope.provinces = @json($provinces);
            $scope.form.year = @json($now_year);
            $scope.sortColumn = 'created_at';
            $scope.sortOrder = 'desc';

            @include('reports.sale_plan_area_by_time.js')

                $scope.sortTable = function(column) {
                if ($scope.sortColumn === column) {
                    // Đảo ngược thứ tự sắp xếp nếu cùng cột đã được sắp xếp trước đó
                    $scope.sortOrder = $scope.sortOrder === 'asc' ? 'desc' : 'asc';
                } else {
                    // Sắp xếp theo cột mới
                    $scope.sortColumn = column;
                    $scope.sortOrder = 'asc';
                }
                $scope.filter(1);
            };

            $scope.filter = function(page = 1) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.salePlanAreaByTimeSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form.submit_data,
                        object_name: $scope.obj_co,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        sortColumn: $scope.sortColumn,
                        sortOrder: $scope.sortOrder,
                        draw: draw
                    },
                    success: function(response) {
                        if (response.success && response.draw == draw) {
                            $scope.datas = response.data.data.map(val => new MarketPlanReportProvince(val));
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.type_details = response.type_details;
                            $scope.summary = response.total;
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

            $scope.clear = function () {
                $scope.form.year = null;
                $scope.form.to_month = null;
                $scope.form.from_month = null;
                $scope.form.company_id = null;
                $scope.form.department_id = null;
                setTimeout(function() {
                    $('#select-company').val("").trigger('change');
                    $('#select-department').val("").trigger('change');
                    $('#select-part').val(null).trigger('change');
                    $('#select-employee').val(null).trigger('change');
                    $('.to_month').val(null).trigger('change');
                    $('.from_month').val(null).trigger('change');
                    $('.year').val(null).trigger('change');
                }, 0);
            }

            $scope.clearDetail = function () {
                $scope.form_detail.customer_name = null;
                $scope.form_detail.code = null;
                setTimeout(function() {
                    $('.employee-search').val(null).trigger('change');
                }, 0);
            }

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                if (permissions.is_all_company == true) {
                    var search_requires = ['year', 'from_month', 'to_month', 'province_ids', 'company_id'];
                } else {
                    var search_requires = ['year', 'from_month', 'to_month', 'province_ids'];
                }
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            $(document).on('click', '.clear-input', function (event) {
                event.preventDefault();
                $scope.$apply();
                $scope.form.product = null;
                $scope.$applyAsync();
            });


            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.pageChangedDetail = function() {
            $scope.filterDetail($scope.current.detail.page);
        };

        $scope.pageChangedCustomers = function() {
            $scope.filterQuantityCustomers($scope.current.detail.page);
        };

        $scope.pageChangedSettlement = function() {
            $scope.filterSettlement($scope.current.detail.page);
        };

            $('#select2-print-template').select2({
                dropdownParent: $('#selectTemplatePrint')
            });
            $('#select2-export-template').select2({
                dropdownParent: $('#selectTemplateExport')
            });

            $(document).on('click', '.print-stock-detail', function (event) {
                event.preventDefault();
                $scope.$apply();
                $('#selectTemplatePrint').modal('show');
                $scope.$applyAsync();
            })

            $(document).on('click', '.export-stock-detail', function (event) {
                event.preventDefault();
                $scope.$apply();
                $('#selectTemplateExport').modal('show');
                $scope.$applyAsync();
            })

            $scope.exportExcelURL = function() {
                let params = $scope.form.submit_data;
                params.sortColumn = $scope.sortColumn;
                params.sortOrder = $scope.sortOrder;
                params.draw = draw;
                params.expand = $scope.form.expand;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/plan-area-by-time/export?${$.param(params)}&per_page=99999999999999999`;
            }

            $scope.printURL = function() {
                let params = $scope.form.submit_data;
                params.sortColumn = $scope.sortColumn;
                params.sortOrder = $scope.sortOrder;
                params.draw = draw;
                params.expand = $scope.form.expand;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/plan-area-by-time/print?${$.param(params)}&per_page=99999999999999999`;
            }

            $(document).on('click', '.print-button-detail', function(event) {
            event.preventDefault();
            let params = {};
            let objects = {};
            let urlRedirect = $(this).attr('href');
            if ($(this).data('type') == 'contract') {
                params.customer_name = $scope.form_detail.customer_name;
                params.code = $scope.form_detail.code;
                params.employee_id = $scope.form_detail.employee_id;
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                params.per_page = 99999999999999999;
                params.type_print = $(this).data('type') ?? '';
                objects = $scope.quotations_id;
            }
            if ($(this).data('type') == 'customer') {
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                params.per_page = 99999999999999999;
                params.type_print = $(this).data('type') ?? '';
                objects = $scope.customer_ids;
            }
            if ($(this).data('type') == 'settlement') {
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                params.per_page = 99999999999999999;
                params.type_print = $(this).data('type') ?? '';
                objects = $scope.settlement;
            }
            $.ajax({
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                url: "{{route('report.setRequestSession')}}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: JSON.stringify({...params, ...objects}),
                success: function(response) {
                    if (response.success) {
                        window.open(urlRedirect, "_blank");
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.submit = false;
                    $scope.$applyAsync();
                }
            });
        })

        $(document).on('click', '.export-button-detail', function(event) {
            event.preventDefault();
            let params = {};
            let objects = {};
            let urlRedirect = $(this).attr('href');
            if ($(this).data('type') == 'contract') {
                params.customer_name = $scope.form_detail.customer_name;
                params.code = $scope.form_detail.code;
                params.employee_id = $scope.form_detail.employee_id;
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                params.per_page = 99999999999999999;
                params.type_print = $(this).data('type') ?? '';
                objects = $scope.quotations_id;
            }
            if ($(this).data('type') == 'customer') {
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                params.per_page = 99999999999999999;
                params.type_print = $(this).data('type') ?? '';
                objects = $scope.customer_ids;
            }
            if ($(this).data('type') == 'settlement') {
                params.sortOrder = $scope.sortOrder;
                params.sortColumn = $scope.sortColumn;
                params.per_page = 99999999999999999;
                params.type_print = $(this).data('type') ?? '';
                objects = $scope.settlement;
            }
            $.ajax({
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                url: "{{route('report.setRequestSession')}}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: JSON.stringify({...params, ...objects}),
                success: function(response) {
                    if (response.success) {
                        window.open(urlRedirect, "_blank");
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.submit = false;
                    $scope.$applyAsync();
                }
            });
        })

            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
