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
    Báo cáo phát triển thị trường theo hàng hóa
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
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.from_date">
                                    <span class="text-danger">
                                        <% errors.from_date %>
                                    </span>
                                </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày</label>
                                <input class="form-control date" ng-model="form.to_date">
                                <span class="text-danger">
                                    <% errors.to_date %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Báo cáo theo</label>
                                <select class="form-control select2 report_type" ng-model="form.report_type">
                                    <option value="">Chọn báo cáo theo</option>
                                    <option ng-repeat="(k,c) in reportTypes" ng-value="k" ng-selected="k == form.report_type"><% c %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.report_type %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Chi tiết theo</label>
                                <select class="form-control select2 report_type_detail" ng-model="form.report_type_detail">
                                    <option value="">Chọn chi tiết theo</option>
                                    <option ng-repeat="(ck,c) in reportTypeDetails" ng-value="ck" ng-selected="ck == form.report_type_detail"><% c %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.report_type_detail %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': form.report_type == 1}">Thương hiệu:</label>
                                <select class="form-control select2 brand_ids" ng-model="form.brand_ids" multiple>
                                    <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.brand_ids %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': form.report_type == 3}">Hãng sản xuất:</label>
                                <select class="form-control select2 manufacture_ids" ng-model="form.manufacture_ids" multiple>
                                    <option ng-repeat="m in manufactures" ng-value="m.id"><% m.name %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.manufacture_ids %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': form.report_type == 6}">Model:</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                                <span class="text-danger">
                                    <% errors.model %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': form.report_type == 5}">Nhóm hàng hóa:</label>
                                <select class="form-control select2 group_ids" ng-model="form.group_ids" multiple>
                                    <option ng-repeat="e in groups" ng-value="e.id" ng-selected="arrayInclude(form.group_ids, e.id)"><% e.name %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.group_ids %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': form.report_type == 2}">Tính chất hàng hóa:</label>
                                <select class="form-control select2 product_types" ng-model="form.product_types" multiple>
                                    <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.product_types %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': form.report_type == 4}">Loại hàng hóa:</label>
                                <select class="form-control select2 product_cates" ng-model="form.product_cates" multiple>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                                <span class="text-danger">
                                    <% errors.product_cates %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label" style="left: 40px">Hàng hóa</label>
                                <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProduct({type: 'include_deleted', price_type: 1})">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product.name %>" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default clear-input" type="button" ng-disabled="!form.product.name">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="text-danger">
                                    <% errors.product_name %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Tỉnh/TP:</label>
                                <select class="form-control select2 province_id" ng-model="form.province_id" multiple>
                                    <option ng-repeat="province in s_provinces" ng-value="province.id"><% province.name %></option>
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
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Xem chi tiết</label>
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
                    <div class="basic-table" ng-if="!loading.search && datas && datas.length && type_details == '1'">
                       <!-- Phân loại theo report type -->
                       @include('reports.commodity.commodity_imployee.product_employee')
                    </div>

                    <div class="basic-table" ng-if="!loading.search && datas && datas.length && type_details == '2'">
                       <!-- Phân loại theo report type -->
                       @include('reports.commodity.commodity_imployee.product_province')
                    </div>
                    <div class="basic-table" ng-if="!loading.search && datas && datas.length && type_details == '3'">
                       <!-- Phân loại theo report type -->
                       @include('reports.commodity.commodity_imployee.product_customer_group')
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
    @include('partials.modals.searchProductQuotation')
    <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Thông tin danh sách khách hàng
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th class="td-width-300">Tên khách</th>
                            <th>Mã khách</th>
                            <th>Địa chỉ</th>
                            <th>Người liên hệ</th>
                            <th>SĐT liên hệ</th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr ng-if="!loading.detail && details && details.length" ng-repeat="detail in details track by $index">
                            <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + $index + 1 %></td>

                            <td class="text-center v-align-middle"><% detail.fullname %></td>
                            <td class="text-center v-align-middle"><% detail.code %></td>
                            <td class="text-center v-align-middle"><% detail.address %></td>
                            <td class="text-center v-align-middle"><% detail.c_fullname %></td>
                            <td class="text-center v-align-middle"><% detail.c_phones %></td>
                        </tr>
                        <tr ng-if="loading.detail">
                            <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.detail && (!details || !details.length)">
                            <td colspan="8">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChangedDetail()" total-items="total_items_detail"
                            ng-model="current.detail.page" max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page"
                            previous-text="‹" next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="modal-quotation" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Thông tin danh sách báo giá
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                    <div class="card-block collapse show">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Số báo giá</label>
                                    <input class="form-control" ng-model="searchQuotation.quotation_code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers-in-modal"
                                            ng-model="searchQuotation.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if='searchQuotation.status == 1'>
                                <div class="form-group custom-group">
                                    <label>Người lập</label>
                                    <select class="form-control select2-in-modal"
                                            ng-model="searchQuotation.employee_id">
                                        <option value="">Chọn nhân viên</option>
                                        <option ng-repeat="e in employees track by $index" value="<% e.id %>">
                                            <% e.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="text-left">
                                    <button class="btn btn-primary" ng-click="filterQuotations(1)" ng-disabled="loading.search">
                                        <i ng-if="!loading.search" class="fa fa-filter"></i>
                                        <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                        Lọc
                                    </button>
                                    <button class="btn btn-success refresh-button mr-1" ng-click="clearSearchQuotation()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Số báo giá</th>
                            <th>Khách hàng</th>
                            <th>Điện thoại</th>
                            <th class="space-normal" rowspan="2" ng-click="sortTable('total_after_vat')">
                                Giá trị báo giá
                                <i ng-if="sortColumn == 'total_payment_cost'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                <i ng-if="sortColumn != 'total_payment_cost'" class="fa fa-sort" aria-hidden="true"></i>
                            </th>
                            <th>Người lập</th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr ng-if="!loading.detail && quotations && quotations.length" ng-repeat="detail in quotations track by $index">
                            <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + $index + 1 %></td>
                            <td class="text-left v-align-middle" ng-bind-html="trustAsHtml(detail.code)"></td>
                            <td class="text-left v-align-middle"><% detail.customer_name %></td>
                            <td class="text-center v-align-middle"><% detail.customer_mobile %></td>
                            <td class="text-right v-align-middle"><% detail.total_after_vat| number:0 %></td>
                            <td class="text-center v-align-middle"><% detail.employee_name %></td>
                        </tr>
                        <tr ng-if="loading.detail">
                            <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.detail && (!quotations || !quotations.length)">
                            <td colspan="8">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChangedQuotationsDetail()" total-items="total_items_quotations"
                            ng-model="current.quotation.page" max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page"
                            previous-text="‹" next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>
        <!-- /.modal-dialog -->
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
@include('partials.classes.reports.CommodityMarketReport')
@include('partials.classes.reports.CommodityMarketTypeReport')
@include('partials.classes.reports.CommodityMarketTypeCompanyReport')
@include('partials.classes.reports.CommodityMarketTypeDepartmentReport')
@include('partials.classes.reports.CommodityMarketTypeEmployeeReport')
@include('partials.classes.reports.CommodityMarketTypeProvinceReport')
@include('partials.classes.reports.CommodityMarketTypeCustomerReport')
@include('partials.classes.reports.CommodityMarketTypeGroupReport')

<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Commodity', function ($scope, $http, $sce) {
        $scope.form = new CommodityMarketReport({});
        $scope.cates = cates;
        $scope.type_details = '';
        $scope.alpha = {
            1: 'A', 2: 'B', 3: 'C', 4: 'D', 5: 'E',
            6: 'F', 7: 'G', 8: 'H', 9: 'I', 10: 'J',
            11: 'K', 12: 'L', 13: 'M', 14: 'N', 15: 'O',
            16: 'P', 17: 'Q', 18: 'R', 19: 'S', 20: 'T',
            21: 'U', 22: 'V', 23: 'W', 24: 'X', 25: 'Y', 26: 'Z'
        };
        $scope.roman_number = { 1:'I', 2:'II', 3:'III', 4:'IV', 5:'V', 6:'VI', 7:'VII', 8:'VIII', 9: 'IX', 10: 'X', 11: 'XI', 12: 'XII', 13:'XIII', 14:'XIV', 15:'XV', 16:'XVI', 17: 'XVII', 18: 'XVIII', 19: 'XIX', 20: 'XX', 21: 'XXI', 22: 'XXII', 23: 'XXIII', 24: 'XXIV', 25: 'XXV', 26: 'XXVI', 27: 'XXVII', 28: 'XXVIII', 29: 'XXIX', 30: 'XXX'};
        $scope.s_provinces = @json($provinces);
        $scope.reportTypes = @json($reportTypes);
        $scope.reportTypeDetails = @json($reportTypeDetails);
        $scope.employees = EMPLOYEES;
        let permissions = @json($permissions);
        @include('reports.commodity.js')
        @include('partials.common-js.company-department-filter-singer-js', ['object_name' => 'obj_co'])

        $scope.trustAsHtml = function (html) {
            return $sce.trustAsHtml(html);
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
                url: "{{ route('report.marketCommoditySearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
                    object_name: $scope.obj_co,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        $scope.datas = response.data.data.map(val => new CommodityMarketTypeReport(val));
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
            $scope.form.group_ids = null;
            $scope.form.product_cates = null;
            $scope.form.product_types = null;
            $scope.form.brand_ids = null;
            $scope.form.manufacture_ids = null;
            $scope.form.product = null;
            $scope.form.model = null;
            $scope.form.to_date = null;
            $scope.form.from_date = null;
            $scope.form.company_id = null;
            $scope.form.department_id = null;
            $scope.form.part_id = null;
            $scope.form.report_type = null;
            $scope.form.report_type_detail = null;
            $scope.form.province_id = null;
            setTimeout(function() {
                $('.brand_ids').val(null).trigger('change');
                $('.product_types').val(null).trigger('change');
                $('.group_ids').val(null).trigger('change');
                $('.manufacture_ids').val(null).trigger('change');
                $('.product_cates').val(null).trigger('change');
                $('#select-company').val("").trigger('change');
                $('#select-department').val("").trigger('change');
                $('#select-part').val(null).trigger('change');
                $('#select-employee').val(null).trigger('change');
                $('.report_type').val(null).trigger('change');
                $('.report_type_detail').val(null).trigger('change');
                $('.province_id').val(null).trigger('change');
            }, 0);
        }

        $scope.clearSearchQuotation = function () {
            $scope.searchQuotation.customer_id = null;
            $scope.searchQuotation.employee_id = null;
            $scope.searchQuotation.quotation_code = null;
            $scope.form.product_cates = null;
            setTimeout(function() {
                $('.select2-customers-in-modal').val(null).trigger('change');
                $('.select2-in-modal').val(null).trigger('change');
            }, 0);
        }

        $scope.checkConditionSearch = () => {
            $scope.errors = {};
            let status = true;
            let search_requires = ['from_date', 'to_date', 'report_type', 'report_type_detail'];
            search_requires.forEach(function (item) {
                if (!$scope.form[item]) {
                    $scope.errors[item] = 'Bắt buộc chọn';
                    status = false;
                } else {
                    if (item == 'report_type') {
                        switch ($scope.form[item]) {
                            case '1':
                                if (!$scope.form.brand_ids) {
                                    $scope.errors['brand_ids'] = 'Bắt buộc chọn';
                                    status = false;
                                }
                                break;
                            case '2':
                                if (!$scope.form.product_types) {
                                    $scope.errors['product_types'] = 'Bắt buộc chọn';
                                    status = false;
                                }
                                break;
                            case '3':
                                if (!$scope.form.manufacture_ids) {
                                    $scope.errors['manufacture_ids'] = 'Bắt buộc chọn';
                                    status = false;
                                }
                                break;
                            case '4':
                                if (!$scope.form.product_cates) {
                                    $scope.errors['product_cates'] = 'Bắt buộc chọn';
                                }
                                break;
                            case '5':
                                if (!$scope.form.group_ids) {
                                    $scope.errors['group_ids'] = 'Bắt buộc chọn';
                                    status = false;
                                }
                                break;
                            case '6':
                                if (!$scope.form.model) {
                                    $scope.errors['model'] = 'Bắt buộc chọn';
                                    status = false;
                                }
                                break;
                            default:
                                break;
                        }
                    }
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

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
        };

        $scope.getColumnName = function(rent_column) {
            let id = rent_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).name;
        }

        $scope.getColumnCode = function(rent_column) {
            let id = rent_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).code;
        }
        $scope.openCustomerDetail = function(customer_id) {
            $('#modal-detail').modal('show');
            $scope.data = {
                id: customer_id
            };
            $scope.filterDetail(1, true);
        }

        $scope.openQuotationsDetail = function(firmQuotations, wrQuotations, type, data) {
            $scope.all_quotations = {};
            $scope.searchQuotation = {};
            $scope.searchQuotation.status = 1;
            if (type == 'company') {
               // $scope.employees = EMPLOYEES.filter(val => val.company_id == data.company_id);
            } else if (type == 'department') {
               // $scope.employees = EMPLOYEES.filter(val => val.company_id == data.department_id);
            } else if (type == 'employee') {
                $scope.searchQuotation.status = 0;
            }
            setTimeout(function() {
                $('.select2-customers-in-modal').val(null).trigger('change');
                $('.select2-in-modal').val(null).trigger('change');
            }, 0);
            $('#modal-quotation').modal('show');
            $scope.all_quotations.firm = firmQuotations;
            $scope.all_quotations.wrs = wrQuotations;
            $scope.filterQuotations(1, true);
        }

        $scope.filterDetail = function (page = 1) {
            $scope.loading.detail = true;
            $.ajax({
                type: 'POST',
                url: "{{ route('searchContactCustomer') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ... $scope.data,
                    per_page: $scope.per_page,
					current_page: page,
                },
                success: function(response) {
                    if (response.success) {
                        $scope.details = response.data.data;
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

        $scope.sortColumn = 'created_at';
        $scope.sortOrder = 'desc';

        $scope.sortTable = function(column) {
            if ($scope.sortColumn === column) {
                // Đảo ngược thứ tự sắp xếp nếu cùng cột đã được sắp xếp trước đó
                $scope.sortOrder = $scope.sortOrder === 'asc' ? 'desc' : 'asc';
            } else {
                // Sắp xếp theo cột mới
                $scope.sortColumn = column;
                $scope.sortOrder = 'asc';
            }
            $scope.filterQuotations(1);
        };

        $scope.filterQuotations = function (page = 1) {
            $scope.loading.detail = true;
            $.ajax({
                type: 'POST',
                url: "{{ route('report.searchQuotations') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ... $scope.all_quotations,
                    customer_id: $scope.searchQuotation.customer_id,
                    employee_id: $scope.searchQuotation.employee_id,
                    quotation_code: $scope.searchQuotation.quotation_code,
                    sortOrder: $scope.sortOrder,
                    sortColumn: $scope.sortColumn,
                    per_page: $scope.per_page,
					current_page: page,
                },
                success: function(response) {
                    if (response.success) {
                        $scope.quotations = response.data.data;
                        $scope.total_items_quotations = response.data.total;
                        $scope.current.quotation.page = response.data.current_page;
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

        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let params = $scope.form.submit_data;
                let template_id = $scope.template_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/stockWareshouseProductPrint?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu in.');
            }
        }

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let params = $scope.form.submit_data;
                let template_id = $scope.export_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/stockWareshouseProductExport?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu xuất excel.');
            }
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/reports/market-commodity/export?${$.param(params)}`;
        }

        $scope.printURL = function() {
            let params = $scope.form.submit_data;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/reports/market-commodity/print?${$.param(params)}`;
        }

        @include('partials.modals.js.searchProductQuotationJs')
    })
</script>
@endsection
