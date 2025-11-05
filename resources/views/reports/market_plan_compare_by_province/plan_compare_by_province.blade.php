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
    Báo cáo so sánh thực hiện kế hoạch PTTT theo thời gian chi tiết theo tỉnh TP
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
                                    <label class="required-label">Tỉnh/TP cố định:</label>
                                    <select class="form-control select2 province_id" ng-model="form.province_id_1" multiple>
                                        <option ng-repeat="province in s_provinces" ng-value="province.id"><% province.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.province_id_1 %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Tỉnh/TP so sánh:</label>
                                    <select class="form-control select2 province_id" ng-model="form.province_id_2" multiple>
                                        <option ng-repeat="province in s_provinces" ng-value="province.id"><% province.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.province_id_2 %>
                                    </span>
                                </div>

                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Chỉ tiêu:</label>
                                    <select class="form-control select2 province_id" ng-model="form.target">
                                        <option value="1" >Tổng hợp</option>
                                        <option value="2" >Hàng hóa</option>
                                        <option value="3" >Dịch vụ</option>
                                    </select>
                                </div>
                            </div>
                            @include('partials.common.company-department-filter-singer')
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
{{--                    <div class="card-header d-flex justify-content-between">--}}
{{--                        <h4>Chi tiết</h4>--}}
{{--                        <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">--}}
{{--                            <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">--}}
{{--                                <label class="border-checkbox-label m-0" for="expand">Xem chi tiết nhân viên</label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <div class="card-block collapse show" id="filter">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && datas && datas.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="basic-table" ng-if="(!loading.search && datas && datas.length)">
                            <!-- Phân loại theo report type ng-if="!loading.search && datas && datas.length"-->
                            @include('reports.market_plan_compare_by_province.plan_compare_by_province_sub')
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.reports.MarketPlanReport')
    @include('partials.classes.reports.MarketPlanReportCompany')
    @include('partials.classes.reports.MarketPlanReportDepartment')
    @include('partials.classes.reports.MarketPlanReportEmployee')
    @include('partials.classes.reports.MarketPlanReportProvinceTimes')

    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Commodity', function ($scope) {
            let permissions = @json($permissions);
            @include('partials.common-js.company-department-filter-singer-js')
            $scope.form = new MarketPlanReport({});
            $scope.years = @json($years);
            $scope.months = @json($months);
            $scope.form.year = @json($now_year);
            $scope.sortColumn = 'created_at';
            $scope.sortOrder = 'desc';
            $scope.s_provinces = @json($provinces);

            $scope.form.target = 1;
            @include('reports.market_plan.js')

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
                    url: "{{ route('report.marketPlanCompareByProvinceSearchData') }}",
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
                        province_id_1: $scope.form.province_id_1,
                        province_id_2: $scope.form.province_id_2,
                        target: $scope.form.target,
                        draw: draw
                    },
                    success: function(response) {
                        if (response.success && response.draw == draw) {
                            $scope.datas = response.data.data.map(val => new MarketPlanReportProvinceTimes(val));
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

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['year', 'from_month', 'to_month', 'province_id_1', 'province_id_2'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }

                    if($scope.form['province_id_1'] && !Object.keys($scope.form['province_id_1']).length) {
                        $scope.errors['province_id_1'] = 'Bắt buộc chọn';
                        status = false;
                    }

                    if($scope.form['province_id_2'] && !Object.keys($scope.form['province_id_2']).length) {
                        $scope.errors['province_id_2'] = 'Bắt buộc chọn';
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

            $scope.openCustomerDetail = function(customer_id) {
                $('#modal-detail').modal('show');
                $scope.data = {
                    id: customer_id
                };
                $scope.filterDetail(1, true);
            }

            $scope.openQuotationsDetail = function(firmQuotations, wrQuotations) {
                $('#modal-quotation').modal('show');
                $scope.all_quotations = {};
                $scope.all_quotations.firm = firmQuotations;
                $scope.all_quotations.wrs = wrQuotations;
                $scope.filterQuotations(1, true);
            }


            $scope.pageChangedDetail = function() {
                $scope.filterDetail($scope.current.detail.page);
            };

            $scope.pageChangedQuotationsDetail = function() {
                $scope.filterQuotations($scope.current.quotation.page);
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
                params.province_id_1 = $scope.form.province_id_1;
                params.province_id_2 = $scope.form.province_id_2;
                params.target = $scope.form.target;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/market-plan-compare-by-province/export?${$.param(params)}&per_page=999999999999999`;
            }

            $scope.printURL = function() {
                let params = $scope.form.submit_data;
                params.sortColumn = $scope.sortColumn;
                params.sortOrder = $scope.sortOrder;
                params.draw = draw;
                params.province_id_1 = $scope.form.province_id_1;
                params.province_id_2 = $scope.form.province_id_2;
                params.target = $scope.form.target;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/market-plan-compare-by-province/print?${$.param(params)}&per_page=999999999999999`;
            }

            $scope.getNameProvince1 = function (province_id_1) {
                if(province_id_1) {
                   return $scope.s_provinces.filter(val => arrayInclude(province_id_1, val.id)).map(u => u.name).join(', ');
                }

                return 'Chọn Tỉnh/TP cố định';
            }

            $scope.getNameProvince2 = function (province_id_2) {
                if(province_id_2) {
                    return $scope.s_provinces.filter(val => arrayInclude(province_id_2, val.id)).map(u => u.name).join(', ');
                }

                return 'Chọn Tỉnh/TP so sánh';
            }

            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
