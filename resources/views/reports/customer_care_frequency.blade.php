@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Báo cáo tần suất chăm sóc khách hàng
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
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Từ ngày</label>
								<input class="form-control" date-form ng-model="form.startDate" ng-change="filter(1)">
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Đến ngày</label>
								<input class="form-control" date-form ng-model="form.endDate" ng-change="filter(1)">
                            </div>
                        </div>
						@if (Auth::user()->isRole('Tổng giám đốc'))
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.companies" multiple ng-change="changeCompany(); filter(1)">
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
                                <select class="form-control select2" ng-model="form.departments" multiple  ng-change="changeDepartment(); filter(1)">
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
                                <select class="form-control select2" ng-model="form.parts" multiple ng-change="changePart(); filter(1)">
                                    <option ng-repeat="c in availableParts" value="<% c.id %>" ng-selected="arrayInclude(form.parts, c.id)">
                                        <% c.name %>
                                    </option>
                                    <option value="not_in_part" ng-selected="arrayInclude(form.parts, c.id)">
                                        Không có bộ phận
                                    </option>
                                </select>
                            </div>
                        </div>
						@endIf
						@if (Auth::user()->isRole('Tổng giám đốc') || Auth::user()->isRole('Giám đốc') || Auth::user()->isRole('Trưởng phòng'))
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhân viên</label>
                                <select class="form-control select2" ng-model="form.employees" multiple ng-change="filter(1)">
                                    <option ng-repeat="c in availableEmployees" value="<% c.id %>" ng-selected="arrayInclude(form.employees, c.id)">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
						@endIf
                    </div>
                    <div class="text-right">
                        <button class="btn btn-info" ng-click="filter(1)">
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
								<th rowspan="2">STT</th>
                                <th rowspan="2">Nhân viên</th>
								<th rowspan="2">SL KH theo dõi</th>
								<th colspan="2">KH được chăm sóc</th>
								<th colspan="3">Khách hàng đăng đăng ký</th>                               
							</tr>
                            <tr>
                                
                                <th>SL</th>
                                <th>Tỷ lệ</th>
                                <th>SL</th>
                                <th>Tỷ lệ chăm sóc</th>
                                <th>Tỷ lệ theo dõi</th>
                            </tr>
                            <tr ng-if="!loading.search && details && details.length">
                                <th colspan="2" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-center"><b><% summary.total_following || 0 | my_number %></b></th>
                                <th class="text-center"><b><% summary.total_taken_care || 0 | my_number %></b></th>
                                <th class="text-center"><b><%  summary.total_following ? ((summary.total_taken_care / summary.total_following) * 100 | my_number) : 0 %></b></th>
                                <th class="text-center"><b><% summary.total_register || 0 | my_number %></b></th>
                                <th class="text-center"><b><%  summary.total_taken_care ? ((summary.total_register / summary.total_taken_care) * 100 | my_number) : 0 %></b></th>
                                <th class="text-center"><b><%  summary.total_following ? ((summary.total_register / summary.total_following) * 100 | my_number) : 0 %></b></th>

                            </tr>
						</thead>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && (!details || !details.length)">
								<td colspan="8">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && details && details.length" ng-repeat="d in details">
                                <td class="text-center"><% (current.page - 1) * per_page + $index + 1 %></td>
                                <td><% d.employee_name %></td>
                                <td class="text-center"><% d.following = d.total_customer_pro_following || 0 + d.total_customer_quotation_following || 0 + d.total_customer_service_following || 0 %></td>
                                <td class="text-center"><% d.taken_care =  d.total_customer_pro_taken_care || 0 + d.total_customer_quotation_taken_care || 0 + d.total_customer_service_taken_care || 0 %></td>
                                <td class="text-center"><% d.following ? ((d.taken_care / d.following || 0) * 100  | my_number) : 0 %></td>
                                <td class="text-center"><% d.register = d.total_customer_register || 0 %></td>
                                <td class="text-center"><% d.taken_care ? ((d.register / d.taken_care || 0) * 100  | my_number) : 0  %></td>
                                <td class="text-center"><% d.following ? ((d.register / d.following || 0) * 100 | my_number) : 0 %></td>
							</tr>
						</tbody>
					</table>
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
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>


<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('Contract', function($scope) {
    $scope.loading = {};
    $scope.current = {page: 1};
    $scope.total_items = 0;
    $scope.per_page = 20;
    let draw = 0;
    $scope.form = {};
	let currentFilter = {};
	let currentDetail = {};
	@include('reports.multiFilterJs')
    $scope.filter = function(page = 1) {
        draw++;
        $scope.current.page = page;
        $scope.loading.search = true;
		currentFilter = {...$scope.form};
        $.ajax({
            type: 'GET',
            url: "{{ route('report.customerCareFrequencySearchData') }}",
            data: {
                ...currentFilter,
                per_page: $scope.per_page,
                current_page: $scope.current.page,
                draw: draw
            },
            success: function(response) {
                if (response.success && response.draw == draw) {
                    $scope.details = response.data.data;
                   
                    $scope.total_items = response.data.total;
                    $scope.current.page = response.data.current_page;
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
        $scope.filter($scope.current.page);
    };
})
</script>
@endsection