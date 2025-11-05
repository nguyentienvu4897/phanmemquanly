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
    Báo cáo phân công phòng phụ trách thương hiệu - hãng sản xuất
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

                            @if($permissions['is_all_company'])
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Công ty</label>
                                        <select class="form-control select2" ng-model="form.company_id" ng-change="resetDepartment()">
                                            <option value="">Chọn công ty</option>
                                            <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>
                                        </select>

                                        <span class="text-danger">
                                            <% errors.company_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif

                            @if($permissions['is_company'] || $permissions['is_all_company'])
                                    <div class="col-md-3">
                                        <div class="form-group custom-group">
                                            <label>Phòng ban</label>
                                            <select class="form-control select2" ng-model="form.department_id" ng-change="resetEmployee()">
                                                <option value="">Chọn phòng ban</option>
                                                <option ng-repeat="d in getDepartments()" value="<% d.id %>"><% d.name %></option>
                                            </select>
                                        </div>
                                    </div>
                            @endif

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_ids" multiple>
                                        <option ng-repeat="b in brands" ng-value="b.id"><% b.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_ids" multiple>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phòng đại diện hãng</label>
                                    <select class="form-control select2" ng-model="form.brand_department_id">
                                        <option value="">Chọn phòng ban</option>
                                        <option ng-repeat="d in getBrandDepartments()" value="<% d.id %>"><% d.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phòng mua</label>
                                    <select class="form-control select2" ng-model="form.buy_department_id">
                                        <option value="">Chọn phòng ban</option>
                                        <option ng-repeat="d in getBuyDepartments()" value="<% d.id %>"><% d.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Đại diện hãng</label>
                                    <select class="form-control select2" ng-model="form.brand_employee_id">
                                        <option value="">Chọn nhân viên</option>
                                        <option ng-repeat="e in employeesBrands" value="<% e.id %>"><% e.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Người mua hàng</label>
                                        <select class="form-control select2" ng-model="form.buy_employee_id">
                                            <option value="">Chọn nhân viên</option>
                                            <option ng-repeat="e in employeesBuy" value="<% e.id %>"><% e.name %></option>
                                        </select>
                                    </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Tổng hợp theo:</label>
                                    <select class="select2 form-control"
                                            ng-model="form.group_type" ng-change="changeGroupType()">
                                        <option value="brand">Thương hiệu</option>
                                        <option value="manufacture">Hãng sản xuất</option>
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
                            <button class="btn btn-info" ng-click="refresh()"><i class="fa fa-refresh"></i> Tất cả</button>
                            <button class="btn btn-primary print-button"
                                    data-href="{{route('assign-department-brand.reportAssignDepartmentBrandsPrint')}}" ng-if="canExport">
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button"
                                    data-href="{{route('assign-department-brand.reportAssignDepartmentBrandsExport')}}" ng-if="canExport">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover" ng-if=" form.group_type == 'brand' ">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal">Thương hiệu/ Hãng sản xuất</th>
                                    <th class="space-normal" >Phòng đại diện hãng</th>
                                    <th class="space-normal" >Đại diện hãng</th>
                                    <th class="space-normal" >Phòng mua</th>
                                    <th class="space-normal" >Người mua hàng</th>
                                    <th class="space-normal" >Lịch sử thay đổi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(index, brand) in data track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="v-align-middle" colspan="6"><% brand.brand_name %> (<% brand.qty_manufacture %> hãng)</td>
                                </tr>
                                <tr ng-repeat="(mIndex, manu) in brand.manufactures track by $index">
                                    <td class="text-center v-align-middle"><%  (current.page - 1) * per_page + ($parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% manu.manufactures_name %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% manu.brand_department_name %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% manu.brand_employee_name ? (manu.brand_employee_name + ' - ' + manu.brand_employee_telephone) : '' %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% manu.buy_department_name %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% manu.buy_employee_name ? (manu.buy_employee_name + ' - ' + manu.buy_employee_telephone) : '' %>
                                    </td>
                                    <td class="v-align-middle text-center" style="white-space: normal">
                                        <a href="javascript:void(0)" title="Xen lịch sử" ng-click="showHistory(brand, manu)" ng-if="canExport">
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="loading.search">
                                    <td colspan="20"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="20">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>

                            <table class="table table-condensed table-bordered table-head-border table-hover" ng-if=" form.group_type == 'manufacture' ">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal">Hãng/ Thương hiệu</th>
                                    <th class="space-normal" >Phòng đại diện hãng</th>
                                    <th class="space-normal" >Đại diện hãng</th>
                                    <th class="space-normal" >Phòng mua</th>
                                    <th class="space-normal" >Người mua hàng</th>
                                    <th class="space-normal" >Lịch sử thay đổi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(index, manufacture) in data track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="v-align-middle" colspan="6"><% manufacture.manufactures_name %> (<% manufacture.qty_brand %> thương hiệu)</td>
                                </tr>
                                <tr ng-repeat="(mIndex, brand) in manufacture.brands track by $index">
                                    <td class="text-center v-align-middle"><%  (current.page - 1) * per_page + ($parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% brand.brand_name %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% brand.brand_department_name %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% brand.brand_employee_name ? (brand.brand_employee_name + ' - ' + brand.brand_employee_telephone) : '' %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% brand.buy_department_name %>
                                    </td>
                                    <td class="v-align-middle" style="white-space: normal">
                                        <% brand.buy_employee_name ? (brand.buy_employee_name + ' - ' + brand.buy_employee_telephone) : '' %>
                                    </td>
                                    <td class="v-align-middle text-center" style="white-space: normal">
                                        <a href="javascript:void(0)" title="Xen lịch sử" ng-click="showHistory(brand, manufacture)" ng-if="canExport">
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="loading.search">
                                    <td colspan="20"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="20">Chưa có dữ liệu</td>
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

        <div class="modal fade" id="historyModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-large">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Thương hiệu: <% brandCurrent %> - Hãng sản xuất: <% manufactureCurrent %></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                            <tr>
                                <th>STT</th>
                                <th>Thời gian phụ trách</th>
                                <th>Phòng đại diện hãng</th>
                                <th>Đại diên hãng</th>
                                <th>Phòng mua</th>
                                <th>Người mua hàng</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-if="loading.detail">
                                <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.detail && (!history_page.details || !history_page.details.length)">
                                <td colspan="6">Chưa có dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.detail && history_page.details && history_page.details.length" ng-repeat="d in history_page.details">
                                <td class="text-center"><% (history_page.page - 1) * history_page.per_page + $index + 1 %></td>
                                <td><% d.date_from | toDate | date:'dd/MM/yyyy'  %> - <% d.employee_date_to ? ( d.employee_date_to | toDate | date:'dd/MM/yyyy') : 'nay'  %></td>
                                <td ng-class="{'warning': (d.department_type == 1 || d.department_type == 3)}"><% d.brand_department.name %></td>
                                <td ng-class="{'warning': (d.employee_type == 1 || d.employee_type == 3)}"><% d.brand_employee.info.fullname %></td>
                                <td ng-class="{'warning': (d.department_type == 2 || d.department_type == 3)}"><% d.buy_department.name %></td>
                                <td ng-class="{'warning': (d.employee_type == 2 || d.employee_type == 3)}"><% d.buy_employee.info.fullname %></td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-end">
                            <ul uib-pagination ng-change="detailPageChanged()" total-items="detail_page.total_items" ng-model="detail_page.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="detail_page.per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                            <i class="fa fa-remove"></i> Đóng
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <style>
        .warning {
            background-color: bisque;
        }
    </style>

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    @include('partials.classes.reports.ProductByManufacture')

    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.permissions = @json($permissions);
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.companies = @json($companies);
            $scope.departments = @json($departments);
            $scope.brand_departments = @json($brand_departments);
            $scope.buy_departments = @json($buy_departments);
            $scope.employeesBrands = @json($employeesBrands);
            $scope.employeesBuy = @json($employeesBuy);
            $scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            $scope.groups = @json(App\Model\Product\Group::getForSelect());
            $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
            $scope.cates = cates;
            $scope.shipping_methods = SHIPPING_METHODS;
            $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            $scope.statuses = @json(App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost::STATUSES);;
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.data = [];
            $scope.form = {
                status: '',
                date_from: '',
                date_to: '',
                supplier_id: '',
                firm_warranty_confirm_code: '',
                brand_ids: '',
                manufacture_ids: '',
                group_id: '',
                product_search: '',
                model_name: '',
                company_id: '',
                department_od: '',
                group_type: 'brand',
                brand_department_id: '',
                buy_department_id: '',
                brand_employee_id: '',
                buy_employee_id: '',
                type: getParam('type'),
            };
            $scope.errors = {};
            $scope.history_page = {
                page: 1,
                total_items: 0,
                per_page: 20,
                draw: 0
            };

            $scope.canExport = true;

            if(getParam('type') == 'all') {
                $scope.canExport = false;
            }
            $scope.getDepartments = function() {
                if (!$scope.form.company_id) return $scope.departments;
                return $scope.departments.filter(e => e.company_id == $scope.form.company_id);
            }

            $scope.getBrandDepartments = function() {
                if (!$scope.form.company_id) return $scope.brand_departments;
                return $scope.brand_departments.filter(e => e.company_id == $scope.form.company_id);
            }

            $scope.getBuyDepartments = function() {
                if (!$scope.form.company_id) return $scope.buy_departments;
                return $scope.buy_departments.filter(e => e.company_id == $scope.form.company_id);
            }

            $scope.resetDepartment = function() {
                $scope.form.department_id = '';
                $('.select2').trigger('change');
            }


            $scope.showHistory = function(brand, manufacture) {
                $('#historyModal').modal('show');
                $scope.getHistory(1, brand, manufacture);
            }

            $scope.getHistory = function(page, brand, manufacture) {
                $scope.history_page.draw++;
                $scope.history_page.page = page;
                $scope.loading.detail = true;

                $scope.brandCurrent = brand.brand_name;
                $scope.manufactureCurrent = manufacture.manufactures_name;

                $.ajax({
                    type: 'GET',
                    url: "{{ route('assign-department-brand.getHistoryAssignDepartmentBrand') }}",
                    data: {
                        brand_id: brand.brand_id,
                        manufacture_id: manufacture.manufactures_id,
                        per_page: $scope.history_page.per_page,
                        current_page: $scope.history_page.page,
                        draw: $scope.history_page.draw
                    },
                    success: function(response) {
                        if (response.success && response.draw == $scope.history_page.draw) {
                            $scope.history_page.details = response.data.data;
                            $scope.history_page.total_items = response.data.total;
                            $scope.history_page.page = response.data.current_page;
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

            $scope.changeGroupType = () => {
                $scope.data = {}
            }

            $scope.filter = function(page = 1, reload = false) {
                @if($permissions['is_all_company'])
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                @endif

                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('assign-department-brand.reportAssignDepartmentBrandsSearchData') }}",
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
                            $scope.data = response.data.data.map(val => new ProductByManufacture(val));

                            console.log($scope.data)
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


            $scope.refresh = function() {
                $scope.form = {
                    company_id: '',
                    department_id: '',
                    brand_ids: '',
                    manufacture_ids: '',
                    brand_department_id: '',
                    buy_department_id: '',
                    brand_employee_id: '',
                    buy_employee_id: '',
                    group_type: $scope.form.group_type
                }
                setTimeout(() => {
                    $('.select2').trigger('change');
                })
                $scope.filter(1);
            }

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.getStatus = function (status) {
                let obj = $scope.statuses.find(val => val.id == status);
                return `<label class="badge badge-${obj.type}">${obj.name}</label>`;
            }

            $(document).on('click', '.export-button', function (event) {
                @if($permissions['is_all_company'])
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                @endif
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999999999';
            })

            $(document).on('click', '.print-button', function (event) {
                @if($permissions['is_all_company'])
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                @endif
                window.open($(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999999999', '_blank');
            })
        })
    </script>
@endsection
