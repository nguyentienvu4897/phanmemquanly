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
            position: relative;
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
            min-width: 50px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-2 {
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-3 {
            min-width: 200px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-4 {
            min-width: 200px;
            position: sticky;
            left: 200px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
    </style>
@endsection

@section('title')
    Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách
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
                            @if (@$permissions['is_all_company'])
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                    <label class="required-label">Công ty</label>
                                        <select class="form-control select2"  id="select-company" ng-model="form.company_id" ng-change="onChangeCompany()">
                                            <option value="">Chọn công ty</option>
                                            <option ng-repeat="c in companies track by $index" value="<% c.id %>" ng-selected="c.id == form.company_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="text-danger">
                                            <% errors.company_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif
                            @if (@$permissions['is_company'] || @$permissions['is_all_company'])
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                    <label>Phòng ban</label>
                                        <select class="form-control select2"  id="select-department" ng-model="form.department_id" ng-change="onChangeDepartment()">
                                            <option value="">Chọn phòng ban</option>
                                            <option ng-repeat="d in departments track by $index" value="<% d.id %>" ng-selected="d.id == form.department_id">
                                                <% d.name %>
                                            </option>
                                        </select>
                                        <span class="text-danger">
                                            <% errors.department_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_id" multiple>
                                        <option ng-repeat="b in brands" ng-value="b.id"><% b.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_id" multiple>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Đại diện hãng</label>
                                    <select class="form-control select2" id="select-employee" ng-model="form.brand_employee_id" multiple>
                                        <option ng-repeat="e in employees track by $index" value="<% e.id %>">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.brand_employee_id %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Người mua hàng</label>
                                    <select class="form-control select2" id="select-employee1" ng-model="form.buy_employee_id" multiple>
                                        <option ng-repeat="e in employees track by $index" value="<% e.id %>">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.buy_employee_id %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Chi tiết theo:</label>
                                    <select class="select2 form-control"
                                            ng-model="form.type" ng-change="changeGroupType()">
                                        <option value="1">Hãng sản xuất</option>
                                        <option value="2">Thương hiệu</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>

                            <button class="btn btn-primary print-button"
                                    data-href="{{route('assign_employee_brand.reportAssignEmployeeBrandsPrint')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button"
                                    data-href="{{route('assign_employee_brand.reportAssignEmployeeBrandsExport')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover" ng-if=" form.type == 1 ">
                                <thead class="sticky-thead">
                                    <tr>
                                        <th class="space-normal td-width-30">STT</th>
                                        <th class="space-normal">Thương hiệu</th>
                                        <th class="space-normal" >Hãng sản xuất</th>
                                        <th class="space-normal" >Đại diện hãng</th>
                                        <th class="space-normal" >Người mua hàng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(index, deparment) in data track by $index">
                                        <td class="text-left v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                        <td class="v-align-middle" colspan="4"><% deparment.department_name %> (<% deparment.count_brand %> Thương hiệu - <% deparment.count_manufacture %> hãng sản xuất)</td>
                                    </tr>
                                        <tr ng-repeat-start="(eIndex, employee) in deparment.employee track by $index" class="text-bold">
                                            <td class="text-left v-align-middle"><% (current.page - 1) * per_page + index + 1 %> . <% eIndex + 1 %></td>
                                            <td class="v-align-middle" colspan="4"><% employee.code %> - <% employee.fullname %> (<% employee.count_brand %> Thương hiệu - <% employee.count_manufacture %> hãng sản xuất)</td>
                                        </tr>
                                            <tr ng-repeat-start="(bIndex, brand) in employee.brands track by $index">
                                                <td rowspan="<% brand.rowspan %>" class="text-left v-align-middle"><% (current.page - 1) * per_page + index + 1 %> . <% eIndex + 1 %> . <% bIndex + 1 %></td>
                                                <td class="v-align-middle" rowspan="<% brand.rowspan %>"><% brand.brand_name %></td>
                                                <td colspan="3" class="p-0"></td>
                                            </tr>
                                                <tr ng-repeat="(mIndex, manufacture) in brand.manufactures track by $index">
                                                    <td class="v-align-middle"><% manufacture.manufactures_name %></td>
                                                    <td class="v-align-middle text-center"><% (manufacture.brand_employee_id) ? 'X' : '' %></td>
                                                    <td class="v-align-middle text-center"><% (manufacture.buy_employee_id) ? 'X' : '' %></td>
                                                </tr>
                                            <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.search">
                                        <td colspan="5"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.search && (!data || !data.length)">
                                        <td colspan="5">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-condensed table-bordered table-head-border table-hover" ng-if=" form.type == 2 ">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal td-width-30">STT</th>
                                    <th class="space-normal">Hãng sản xuất</th>
                                    <th class="space-normal" >Thương hiệu</th>
                                    <th class="space-normal" >Đại diện hãng</th>
                                    <th class="space-normal" >Mua hàng</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(index, deparment) in data track by $index">
                                        <td class="text-left v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                        <td class="v-align-middle" colspan="4"><% deparment.department_name %> (<% deparment.count_manufacture %> hãng sản xuất - <% deparment.count_brand %> Thương hiệu)</td>
                                    </tr>
                                        <tr ng-repeat-start="(eIndex, employee) in deparment.employee track by $index" class="text-bold">
                                            <td class="text-left v-align-middle"><% (current.page - 1) * per_page + index + 1 %> . <% eIndex + 1 %></td>
                                            <td class="v-align-middle" colspan="4"><% employee.code %> - <% employee.fullname %> (<% employee.count_manufacture %> hãng sản xuất - <% employee.count_brand %> Thương hiệu)</td>
                                        </tr>
                                            <tr ng-repeat="(mIndex, manufacture) in employee.manufactures track by $index">
                                                <td class="text-left v-align-middle"><% (current.page - 1) * per_page + index + 1 %> . <% eIndex + 1 %> . <% mIndex + 1 %></td>
                                                <td class="v-align-middle"><% manufacture.manufactures_name %></td>
                                                <td class="v-align-middle"><% manufacture.brand_name %></td>
                                                <td class="v-align-middle text-center"><% (manufacture.brand_employee_id) ? 'X' : '' %></td>
                                                <td class="v-align-middle text-center"><% (manufacture.buy_employee_id) ? 'X' : '' %></td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.search">
                                        <td colspan="5"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.search && (!data || !data.length)">
                                        <td colspan="5">Chưa có dữ liệu</td>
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
    @include('assign_employee_brand.partials.AssignEmployeeBrandReport')
    @include('assign_employee_brand.partials.AssignDepartmentBrandReport')
    @include('assign_employee_brand.partials.AssignDepartmentEmployeeReport')
    @include('assign_employee_brand.partials.AssignDepartmentEmployeeBrandReport')
    @include('assign_employee_brand.partials.AssignDepartmentEmployeeManufacturesReport')

    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            let permissions = @json($permissions);
            @include('assign_employee_brand.report.js')
            $scope.form = new AssignEmployeeBrandReport({});
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.form.type = 1;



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

            $scope.onClear = () => {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.errors = {};
                setTimeout(function() {
                    $('.select2').trigger('change');
                    $('.select2-customers').trigger('change');
                }, 0);
                $scope.$applyAsync();
            }

            $scope.changeGroupType = () => {
                $scope.data = {}
            }

            $scope.filter = function(page = 1, reload = false) {
                if (permissions.is_all_company) {
                    let status = $scope.checkConditionSearch();
                    if (!status) {
                        toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                        return;
                    }
                }

                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('assign_employee_brand.reportAssignEmployeeBrandsSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.data = response.data.data.map(val => new AssignDepartmentBrandReport(val));
                            $scope.total_items = response.data.total;
                            $scope.total = response.total;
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

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $(document).on('click', '.export-button', function (event) {
                if (permissions.is_all_company) {
                    let status = $scope.checkConditionSearch();
                    if (!status) {
                        toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                        return;
                    }
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999999999';
            })

            $(document).on('click', '.print-button', function (event) {
                if (permissions.is_all_company) {
                    let status = $scope.checkConditionSearch();
                    if (!status) {
                        toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                        return;
                    }
                }
                window.open($(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999999999' , '_blank');
            })
        })
    </script>
@endsection
