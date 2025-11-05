@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Báo cáo phân tích thị trường theo địa phương
@endsection

@section('content')
<div ng-controller="Report">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Từ ngày</label>
								<input class="form-control" date-form ng-model="form.startDate">
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Đến ngày</label>
								<input class="form-control" date-form ng-model="form.endDate">
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Tên, mã hàng</label>
								<input class="form-control" ng-model="form.product">
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhóm hàng</label>
								<select class="form-control select2" ng-model="form.groups" multiple>
                                    <option ng-repeat="c in groups" value="<% c.id %>" ng-selected="arrayInclude(form.groups, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất</label>
								<select class="form-control select2" ng-model="form.manufactures" multiple>
                                    <option ng-repeat="c in manufactures" value="<% c.id %>" ng-selected="arrayInclude(form.manufactures, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Thương hiệu</label>
								<select class="form-control select2" ng-model="form.brands" multiple>
                                    <option ng-repeat="c in brands" value="<% c.id %>" ng-selected="arrayInclude(form.brands, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Tỉnh/TP</label>
								<select class="form-control select2" ng-model="form.provinces" multiple>
                                    <option ng-repeat="c in provinces" value="<% c.id %>" ng-selected="arrayInclude(form.provinces, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						<!-- <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhóm khách hàng</label>
								<select class="form-control select2" ng-model="form.customer_groups" multiple>
                                    <option ng-repeat="c in customer_groups" value="<% c.id %>" ng-selected="arrayInclude(form.customer_groups, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						@if (Auth::user()->isRole('Tổng giám đốc'))
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.companies" multiple ng-change="changeCompany()">
                                    <option ng-repeat="c in companies" value="<% c.id %>" ng-selected="arrayInclude(form.companies, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						@endIf
						@if (Auth::user()->isRole('Tổng giám đốc') || Auth::user()->isRole('Giám đốc'))
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Phòng ban</label>
                                <select class="form-control select2" ng-model="form.departments" multiple  ng-change="changeDepartment()">
                                    <option ng-repeat="c in availableDepartments" value="<% c.id %>" ng-selected="arrayInclude(form.departments, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						@endIf
						@if (Auth::user()->isRole('Tổng giám đốc') || Auth::user()->isRole('Giám đốc') || Auth::user()->isRole('Trưởng phòng'))
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Bộ phận</label>
                                <select class="form-control select2" ng-model="form.parts" multiple ng-change="changePart()">
                                    <option ng-repeat="c in availableParts" value="<% c.id %>" ng-selected="arrayInclude(form.parts, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						@endIf
						@if (Auth::user()->isRole('Tổng giám đốc') || Auth::user()->isRole('Giám đốc') || Auth::user()->isRole('Trưởng phòng'))
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhân viên</label>
                                <select class="form-control select2" ng-model="form.employees" multiple>
                                    <option ng-repeat="c in availableEmployees" value="<% c.id %>" ng-selected="arrayInclude(form.employees, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						@endIf -->
                    </div>
                    <div class="text-right">
                        <button class="btn btn-info" ng-click="filter(1)" ng-disabled="!canSearch()">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                            Lọc
                        </button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border">
						<thead class="sticky-thead">
							<tr>
								<th>STT</th>
                                <th>Tỉnh/TP</th>
								<th>SL tiêu thụ</th>
								<th>Giá trị tiêu thụ</th>
								<th>SL trả lại</th>
								<th>Giá trị trả lại</th>
							</tr>
                            <tr ng-if="!loading.search && details && details.length">
                                <th colspan="2" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-center"><b><% summary.exported_qty | my_number %></b></th>
                                <th class="text-right"><b><% summary.exported_value | my_number %></b></th>
                                <th class="text-center"><b><% summary.returned_qty | my_number %></b></th>
								<th class="text-right"><b><% summary.returned_value | my_number %></b></th>
                            </tr>
						</thead>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && (!details || !details.length)">
								<td colspan="6">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && details && details.length" ng-repeat="d in details">
								<td class="text-center"><% (main_page.page - 1) * main_page.per_page + $index + 1 %></td>
                                <td>
									<a href="javascript:void(0)" title="Click để xem chi tiết" ng-click="showDetail(d)">
										<% d.name %>
									</a>
								</td>
                                <td class="text-center"><% d.exported_qty | my_number %></td>
                                <td class="text-right"><% d.exported_value | my_number %></td>
                                <td class="text-center"><% d.returned_qty | my_number %></td>
								<td class="text-right"><% d.returned_value | my_number %></td>
							</tr>
						</tbody>
					</table>
					<div class="text-right">
						<ul uib-pagination ng-change="pageChanged()" total-items="main_page.total_items" ng-model="main_page.page" max-size="10"
							class="pagination-sm" boundary-links="true" items-per-page="main_page.per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
						</ul>
					</div>
                </div>
            </div>
        </div>
    </div>

	<div class="modal fade" id="detailModal" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Chi tiết</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
					<table class="table table-condensed table-bordered table-head-border">
						<thead class="sticky-thead">
							<tr>
								<th>STT</th>
                                <th>Hàng hóa</th>
								<th>SL tiêu thụ</th>
								<th>Giá trị tiêu thụ</th>
								<th>SL trả lại</th>
								<th>Giá trị trả lại</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.detail">
								<td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.detail && (!detail_page.details || !detail_page.details.length)">
								<td colspan="6">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.detail && detail_page.details && detail_page.details.length" ng-repeat="d in detail_page.details">
								<td class="text-center"><% (detail_page.page - 1) * detail_page.per_page + $index + 1 %></td>
                                <td><% d.product_name %></td>
                                <td class="text-center"><% d.exported_qty | my_number %></td>
                                <td class="text-right"><% d.exported_value | my_number %></td>
                                <td class="text-center"><% d.returned_qty | my_number %></td>
								<td class="text-right"><% d.returned_value | my_number %></td>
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
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('Report', function($scope) {
    $scope.loading = {};

	$scope.main_page = {
		page: 1,
		total_items: 0,
		per_page: 20,
		draw: 0
	};

	$scope.detail_page = {
		page: 1,
		total_items: 0,
		per_page: 20,
		draw: 0
	};

    $scope.form = {};

	$scope.groups = @json(App\Model\Product\Group::getForSelect());
	$scope.brands = @json(App\Model\Product\Brand::getForSelect());
	$scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
	$scope.provinces = @json(App\Model\Common\Province::getForSelect());
	$scope.customer_groups = @json(App\Model\Sale\CustomerGroup::getForSelect());

	@include('reports.multiFilterJs')

	$scope.canSearch = function() {
		return $scope.form.startDate && $scope.form.endDate;
	}

    $scope.filter = function(page = 1) {
		if (!$scope.canSearch()) return;
        $scope.main_page.draw++;
        $scope.main_page.page = page;
        $scope.loading.search = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('report.marketAnalysisLocationSearchData') }}",
            data: {
                ...$scope.form,
                per_page: $scope.main_page.per_page,
                current_page: $scope.main_page.page,
                draw: $scope.main_page.draw
            },
            success: function(response) {
                if (response.success && response.draw == $scope.main_page.draw) {
                    $scope.details = response.data.data;
                    $scope.main_page.total_items = response.data.total;
                    $scope.main_page.page = response.data.current_page;
                    $scope.summary = response.summary;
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

    $scope.filter(1);

    $scope.pageChanged = function() {
        $scope.filter($scope.main_page.page);
    };

	$scope.showDetail = function(detail) {
		$('#detailModal').modal('show');
		$scope.currentDetail = detail;
		$scope.getDetail(1);
	}

	$scope.getDetail = function(page) {
		$scope.detail_page.draw++;
        $scope.detail_page.page = page;
        $scope.loading.detail = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('report.marketAnalysisLocationDetail') }}",
            data: {
                ...$scope.form,
				province_id: $scope.currentDetail.province_id,
                per_page: $scope.detail_page.per_page,
                current_page: $scope.detail_page.page,
                draw: $scope.detail_page.draw
            },
            success: function(response) {
                if (response.success && response.draw == $scope.detail_page.draw) {
                    $scope.detail_page.details = response.data.data;
                    $scope.detail_page.total_items = response.data.total;
                    $scope.detail_page.page = response.data.current_page;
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

	$scope.detailPageChanged = function() {
		$scope.getDetail($scope.detail_page.page);
	}
})
</script>
@endsection
