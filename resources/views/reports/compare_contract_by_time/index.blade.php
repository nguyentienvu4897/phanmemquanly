@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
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

        .basic-table th,
        .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }

        .basic-table thead {
            position: sticky;
            top: 0;
            /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
    </style>
@endsection

@section('title')
    Báo cáo so sánh số liệu bán hàng từng khu vực theo thời gian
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
                                    <label class="required-label">So sánh theo</label>
                                    <select class="form-control select2-dynamic year" ng-model="form.compare">
                                        <option ng-repeat="c in compares" ng-value="c.id" ng-selected="form.compare == c.id">
                                            <% c.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.compare %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Năm Cố Định</label>
                                    <select class="form-control select2-dynamic year" ng-model="form.year_p">
                                        <option value="">Chọn Năm</option>
                                        <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year_p == y.id">
                                            <% y.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.year_p %>
                                    </span>
                                </div>
                            </div>
                            <div ng-if="form.compare == 2" class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Quý Cố Định</label>
                                    <select class="form-control select2-dynamic year" ng-model="form.quarterly_p">
                                        <option value="">Chọn Quý</option>
                                        <option ng-repeat="q in quarterlys" ng-value="q.id" ng-selected="form.quarterly_p == q.id">
                                            <% q.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.quarterly_p %>
                                    </span>
                                </div>
                            </div>
                            <div ng-if="form.compare == 3" class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Tháng cố định</label>
                                    <select class="form-control select2-dynamic from_month" ng-model="form.from_month_p">
                                        <option value="">Chọn tháng</option>
                                        <option ng-repeat="m in months" ng-value="m.id"
                                                ng-selected="form.from_month_p ==  m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.from_month_p %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Năm so sánh</label>
                                    <select class="form-control select2-dynamic year" ng-model="form.year_c">
                                        <option value="">Chọn Năm</option>
                                        <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year_c == y.id">
                                            <% y.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.year_c %>
                                    </span>
                                </div>
                            </div>
                            <div ng-if="form.compare == 2" class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Quý so sánh</label>
                                    <select class="form-control select2-dynamic year" ng-model="form.quarterly_c">
                                        <option value="">Chọn Quý</option>
                                        <option ng-repeat="q in quarterlys" ng-value="q.id" ng-selected="form.quarterly_c == q.id">
                                            <% q.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.quarterly_c %>
                                    </span>
                                </div>
                            </div>
                            <div ng-if="form.compare == 3" class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Tháng so sánh</label>
                                    <select class="form-control select2-dynamic from_month" ng-model="form.from_month_c">
                                        <option value="">Chọn tháng</option>
                                        <option ng-repeat="m in months" ng-value="m.id"
                                                ng-selected="form.from_month_c ==  m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.from_month_c %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Chỉ tiêu</label>
                                    <select class="form-control select2-dynamic from_month" ng-model="form.target">
                                        <option value="">Chọn chỉ tiêu</option>
                                        <option ng-repeat="t in targets" ng-value="t.id"
                                                ng-selected="form.target ==  t.id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.target %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Tỉnh/TP:</label>
                                    <select class="form-control select2 province_id" ng-model="form.province_id" multiple>
                                        <option ng-repeat="province in s_provinces" ng-value="province.id">
                                            <% province.name %></option>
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
                            <button class="btn btn-success refresh-button" ng-click="clear()"
                                    ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <a href="<% (!loading.search && datas && datas.length) ? printURL() : 'javascript:void(0);' %>"
                                target="_blank" class="btn btn-primary text-light"
                                ng-disabled="loading.search || !(datas && datas.length)">
                                <i ng-if="!loading.search" class="fa fa-print"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                In
                            </a>
                            <a href="<% (!loading.search && datas && datas.length) ? exportExcelURL() : 'javascript:void(0);' %>"
                                target="_blank" class="btn btn-primary text-light mr-1"
                                ng-disabled="loading.search || !(datas && datas.length)">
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
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && datas && datas.length)">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && datas && datas.length" class="basic-table">
                            <!-- Phân loại theo report type ng-if="!loading.search && datas && datas.length"-->
                            @include('reports.compare_contract_by_time.sub')
                        </div>
                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items"
                                ng-model="current.page" max-size="10" class="pagination-sm" boundary-links="true"
                                items-per-page="per_page" previous-text="‹" next-text="›" first-text="«"
                                last-text="»">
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
    @include('partials.classes.reports.MarketPlanProvinceReport')
    @include('partials.classes.reports.MarketPlanReportProvinceTimes')

    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Commodity', function($scope) {
            $scope.form = new MarketPlanProvinceReport({});
            $scope.years = @json($years);
            $scope.months = @json($months);
            $scope.compares = @json($compare);
            $scope.quarterlys = @json($quarterly);
            $scope.targets = @json($targets);
            $scope.s_provinces = @json($provinces);
            $scope.form.compare = 1;

            let permissions = @json($permissions);
            $scope.sortColumn = 'created_at';
            $scope.sortOrder = 'desc';
            @include('reports.market_plan_detail_department_group_customer.js')
                @include('partials.common-js.company-department-filter-singer-js', [
                    'object_name' => 'obj_co',
                ])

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
                    url: "{{ route('report.compareContractByTimesSearchData') }}",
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
                            $scope.datas = response.data.data.map(val =>
                                new MarketPlanReportProvinceTimes(val));
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.summary = response.total;
                            $scope.table_title = response.table_title;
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

            $scope.clear = function() {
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
                let search_requires = ['compare', 'year_p', 'year_c', 'target'];
                search_requires.forEach(function(item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    } else {
                        if ($scope.form['compare'] == 1) {
                            if ($scope.form['year_p'] && $scope.form['year_c'] && ($scope.form['year_p'] == $scope.form['year_c'])) {
                                $scope.errors['year_c'] = 'Không chọn trùng năm';
                                status = false;
                            }
                        }

                        if ($scope.form['compare'] == 2) {
                            if (!$scope.form['quarterly_p']) {
                                $scope.errors['quarterly_p'] = 'Bắt buộc chọn';
                                status = false;
                            }

                            if (!$scope.form['quarterly_c']) {
                                $scope.errors['quarterly_c'] = 'Bắt buộc chọn';
                                status = false;
                            }

                            if ($scope.form['quarterly_c'] && $scope.form['quarterly_p'] && ($scope.form['quarterly_c'] == $scope.form['quarterly_p']) && ($scope.form['year_p'] == $scope.form['year_c'])) {
                                $scope.errors['quarterly_c'] = 'Không chọn trùng quý';
                                status = false;
                            }
                        }

                        if ($scope.form['compare'] == 3) {
                            if (!$scope.form['from_month_p']) {
                                $scope.errors['from_month_p'] = 'Bắt buộc chọn';
                                status = false;
                            }

                            if (!$scope.form['from_month_c']) {
                                $scope.errors['from_month_c'] = 'Bắt buộc chọn';
                                status = false;
                            }

                            if ($scope.form['from_month_c'] && $scope.form['from_month_p'] && ($scope.form['from_month_c'] == $scope.form['from_month_p']) && ($scope.form['year_p'] == $scope.form['year_c'])) {
                                $scope.errors['from_month_c'] = 'Không chọn trùng tháng';
                                status = false;
                            }
                        }
                    }
                })
                return status;
            }

            $(document).on('click', '.clear-input', function(event) {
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

            $(document).on('click', '.print-stock-detail', function(event) {
                event.preventDefault();
                $scope.$apply();
                $('#selectTemplatePrint').modal('show');
                $scope.$applyAsync();
            })

            $(document).on('click', '.export-stock-detail', function(event) {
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
                Object.keys(params).forEach(function(index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined)
                        delete params[index];
                })
                return `/admin/reports/compare-contract-by-time/export?${$.param(params)}&per_page=999999999999999999`;
            }

            $scope.printURL = function() {
                let params = $scope.form.submit_data;
                params.sortColumn = $scope.sortColumn;
                params.sortOrder = $scope.sortOrder;
                params.draw = draw;
                params.province_id_1 = $scope.form.province_id_1;
                params.province_id_2 = $scope.form.province_id_2;
                params.target = $scope.form.target;
                Object.keys(params).forEach(function(index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined)
                        delete params[index];
                })
                return `/admin/reports/compare-contract-by-time/print?${$.param(params)}&per_page=999999999999999999`;
            }

            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
