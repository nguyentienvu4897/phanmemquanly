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
    Báo cáo khách hàng theo nhân viên kinh doanh
@endsection

@section('content')
    <div ng-controller="Contract">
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
                                    <label class="required-label">Chỉ tiêu báo cáo</label>
                                    <select class="form-control select2"  ng-model="form.target">
                                        <option value="quotation" selected>Báo giá</option>
                                        <option value="contract">Hợp đồng</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Điều kiện lọc KH</label>
                                    <select class="form-control select2"  ng-model="form.condition_customer">
                                        <option value="1" selected>Tất cả</option>
                                        <option value="2">Có phát sinh</option>
                                        <option value="3">Không phát sinh</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khu vực</label>
                                    <select class="form-control select2" ng-model="form.area_ids" multiple ng-change="changeArea()">
                                        <option ng-repeat="area in areas" ng-value="area.id"><% area.name %></option>
                                    </select>

                                    <span class="text-danger">
                                    <% errors.area_ids %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Tỉnh/TP:</label>
                                    <select class="form-control select2 province_id" ng-model="form.province_ids" multiple>
                                        <option ng-repeat="province in s_provinces" ng-value="province.id"><% province.name %></option>
                                    </select>

                                    <span class="text-danger">
                                    <% errors.province_ids %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer" >
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.search || allow">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.customerCareIntervalByEmployee.print')}}" ng-disabled="loading.search || allow">
                                <i class ="fa fa-print" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('report.customerCareIntervalByEmployee.export')}}" ng-disabled="loading.search || allow">
                                <i class="fa fa-file-excel-o" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-striped">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th class="space-normal" style="width: 400px !important;">Khách hàng</th>
                                    <th class="space-normal" ng-repeat="interval in configIntervalCustomerCare">
                                        <% interval.name %>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length">
                                    <th></th>
                                    <th class="text-left v-align-middle text-bold"  style="white-space: normal; max-width: 50%">Tổng cộng (<% totalNumber | my_number %> khách)</th>
                                    <td class="text-center v-align-middle text-bold" ng-repeat="ms in month_summary track by $index">
                                        <span><% (ms) %> khách</span>
                                    </td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="dep in data track by $index">
                                    <td class="text-left v-align-middle text-bold"><b><% (current.page - 1) * per_page + $index + 1 %></b></td>
                                    <td class="text-left v-align-middle text-bold"  style="white-space: normal; max-width: 50%">
                                        <% dep.department_name %> (<% dep.totalMoth | my_number %> khách)
                                    </td>

                                    <td class="text-center v-align-middle text-bold" ng-repeat="monthDep in dep.months track by $index">
                                        <span><% (monthDep) %> khách</span>
                                    </td>
                                </tr>

                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="emp in dep.employees track by $index">
                                    <td class="text-left v-align-middle text-bold"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="text-left v-align-middle text-bold"  style="white-space: normal; max-width: 50%">
                                        <% emp.employee_name %> (<% emp.totalEmp | my_number %> khách)
                                    </td>
                                    <td class="text-center v-align-middle text-bold" ng-repeat="month in emp.months track by $index">
                                        <span><% (month) %> khách</span>
                                    </td>
                                </tr>

                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="p in emp.provinces track by $index">
                                    <td class="text-left v-align-middle text-bold">
                                        <% (current.page - 1) * per_page + ($parent.$parent.$parent.$index + 1) +'.'+ ($parent.$parent.$index + 1) + '.' + ($index + 1) %>

                                    </td>
                                    <td class="text-left v-align-middle text-bold"  style="white-space: normal; max-width: 50%">
                                        <% p.province_name %> (<% p.totalProvince | my_number %> khách)
                                    </td>

                                    <td class="text-center v-align-middle text-bold" ng-repeat="month in p.months track by $index">
                                        <span><% (month) %> khách</span>
                                    </td>
                                </tr>

                                <tr ng-if="!loading.search && data && data.length" ng-repeat="c in p.customers track by $index">
                                    <td class="text-left v-align-middle ">
                                        <% (current.page - 1) * per_page + ($parent.$parent.$parent.$parent.$index + 1) +'.'+ ($parent.$parent.$parent.$index + 1) + '.' + ($parent.$parent.$index + 1) + '.' +($index + 1) %>
                                    </td>
                                    <td class="text-left v-align-middle "  style="white-space: normal; max-width: 50%">
                                        <% c.customer_name %>
                                    </td>
                                    <td class="text-center v-align-middle" ng-repeat="m in c.months track by $index">
                                        <span ng-if="m.value"><% (m.value | toDate | date:'dd/MM/yyyy')  %></span>
                                    </td>
                                </tr>

                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="13">Chưa có dữ liệu</td>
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
    @include('partials.classes.reports.CustomerCareInterval')
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')

            $scope.loading = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                company_id: "{{ Auth::user()->info->company_id }}",
                target: 'quotation',
                condition_customer: 1,

            };
            $scope.errors = {};
            $scope.allow = false;

            $scope.provinces = @json($provinces);
            $scope.areas = @json($areas);
            $scope.companies = @json(\App\Model\Common\Company::getForSelect());

            // mặc định cấu hình thời gian theo dõi kh lấy theo cty đang đăng nhập
            $scope.configIntervalCustomerCare = @json($configIntervalCustomerCare);

            // change company: lấy cấu hình thời gian theo dõi kh theo cty
            $scope.$watch('form.company_id', function () {
                let url = '{{ route('company.getCustomerCareInterval', ['id' => 'cId']) }}';
                url = url.replace('cId', $scope.form.company_id);

                if( $scope.form.company_id) {
                    $.ajax({
                        type: 'GET',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        success: function(response) {
                            if (response.success) {
                                $scope.configIntervalCustomerCare = response.data;

                                if( !$scope.configIntervalCustomerCare.length ) {
                                    $scope.allow = true;
                                } else {
                                    $scope.allow = false;
                                }

                            }
                        },
                        error: function(err) {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function() {
                            $scope.$applyAsync();
                        }
                    });
                }

                $scope.data = null;
            })

            $scope.changeArea = function () {
                $scope.s_provinces = $scope.provinces.filter(val => arrayInclude( $scope.form.area_ids, val.area_id))

                setTimeout(function() {
                    $('.province_id').val(null).trigger('change');
                }, 0);
            }

            $scope.paramsToQueryString = (obj) => {
                let str = [];
                for (let p in obj)
                    if (obj.hasOwnProperty(p)) {
                        str.push(encodeURIComponent(p) + "=" + encodeURIComponent(obj[p]));
                    }
                return str.join("&");
            }

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['company_id'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            $scope.filter = function(page = 1) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }

                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.customerCareIntervalByEmployeeSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data.map(val => new CustomerCareInterval(val, $scope.configIntervalCustomerCare));
                            $scope.total_items = response.data.total;
                            $scope.total = response.total;
                            $scope.current.page = response.data.current_page;

                            $scope.month_summary = {};
                            $scope.totalNumber = 0;

                            let month_arr_summary = [];

                            $scope.data.forEach(d => {
                                month_arr_summary.push(d.months);
                            })

                            $scope.month_summary = $scope.sum(month_arr_summary);
                            $scope.totalNumber = $scope.month_summary.reduce((accumulator, currentValue) => accumulator + currentValue, 0);

                            console.log($scope.data)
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

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.sum = (arrays) => {
                return arrays.reduce((acc, array) => acc.map((sum, i) => sum + array[i]), new Array(arrays[0].length).fill(0));
            }

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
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
