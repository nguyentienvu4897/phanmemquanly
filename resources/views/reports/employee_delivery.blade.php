@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Báo cáo phí vận chuyển theo nhân viên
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Phòng ban</label>
                                <select class="form-control select2" ng-model="form.department_id">
                                    <option value="">Chọn phòng ban</option>
                                    <option ng-repeat="d in form.departments" value="<% d.id %>" ng-selected="form.department_id == d.id">
                                        <% d.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Nhân viên</label>
                                <select class="form-control select2" ng-model="form.employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in form.getEmployees()" value="<% e.id %>" ng-selected="form.employee_id == e.id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Số hợp đồng</label>
                                <input class="form-control" ng-model="form.contract_code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Số PXH</label>
                                <input class="form-control" ng-model="form.product_export_code">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Từ ngày</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Đến ngày</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.submit">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                            Lọc
                        </button>
                        <button class="btn btn-info" ng-click="print()" ng-disabled="loading.submit">
                            <i class ="fa fa-print"></i>   In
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
                                <th>PXH</th>
                                <th>Giá trị xuất hàng</th>
                                <th>Địa điểm đến</th>
                                <th>Số km</th>
                                <th>Cước</th>
                                <th>Thuế</th>
                                <th>Cước sau thuế</th>
								<th>Nhân viên chịu</th>
                                <th>Công ty chịu</th>
                                <th>Chi phí trên hợp đồng</th>
                                <th>Chênh lệch</th>
                                <th>Nhân viên</th>
                            </tr>
                            <tr ng-if="!loading.search && details && details.length">
                                <th colspan="4" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-center"><b><% summary.km | my_number %></b></th>
                                <th class="text-right"><b><% summary.total_cost_transition | my_number %></b></th>
                                <th class="text-right"><b><% summary.tax | my_number %></b></th>
                                <th class="text-right"><b><% summary.total_cost_after_tax | my_number %></b></th>
                                <th class="text-right"><b><% summary.payer_employee_amount | my_number %></b></th>
                                <th class="text-right"><b><% summary.payer_company_amount | my_number %></b></th>
                                <th class="text-right"><b><% summary.delivery_cost | my_number %></b></th>
                                <th class="text-right"><b><% summary.delivery_cost - summary.total_cost_transition | my_number %></b></th>
                            </tr>
						</thead>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="11"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && (!details || !details.length)">
								<td colspan="11">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && details && details.length" ng-repeat="d in details">
								<td><% (current.page - 1) * per_page + $index + 1 %></td>
                                <td>
                                    <a href="/admin/warehouse/product_exports/<% d.id %>/show" target="_blank">
                                        <% d.code %>
                                    </a></td>

                                <td><% d.value_export | my_number%></td>
                                <td><% d.customer_address %></td>
                                <td class="text-center"><% d.km | my_number %></td>
                                <td class="text-right"><% d.total_cost_transition | my_number %></td>
                                <td class="text-right"><% d.tax | my_number %></td>
                                <th class="text-right"><% d.total_cost_after_tax | my_number %></th>
                                <td class="text-right"><% d.payer_employee_amount | my_number %></td>
                                <td class="text-right"><% d.payer_company_amount | my_number %></td>
                                <td class="text-right"><% d.delivery_cost | my_number %></td>
                                <td class="text-right"><% d.delivery_cost - d.total_cost_transition | my_number %></td>
                                <td><% d.employee_name %></td>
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
@include('partials.classes.reports.EmployeeDeliveryReport')
<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('Contract', function($scope) {
    $scope.loading = {};

    $scope.current = {page: 1};
    $scope.total_items = 0;
    $scope.per_page = 20;
    let draw = 0;

    $scope.form = new EmployeeDeliveryReport();

    $scope.print = function() {
        var query = $.param($scope.form.submit_data);
        window.location = "{{ route('report.printEmployeeDelivery') }}?" + query;
    }

    $scope.filter = function(page = 1) {
        draw++;
        $scope.current.page = page;
        $scope.loading.search = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('report.employeeDeliverySearchData') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                ...$scope.form.submit_data,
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

    $scope.pageChanged = function() {
        $scope.filter($scope.current.page);
    };
})
</script>
@endsection
