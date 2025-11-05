@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Báo cáo phí vận chuyển theo NCC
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
                            <div class="form-group">
                                <label>Loại NCC</label>
                                <select class="form-control select2" ng-model="form.supplier_type">
                                    <option value="">Chọn Loại NCC</option>
                                    <option value="1">Tân Phát</option>
                                    <option value="2">NCC ngoài</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>NCC</label>
                                <span ng-if="form.supplier_type == 2" class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.supplier_id" ng-disabled="!form.supplier_type || form.supplier_type != 2">
                                    <option value="">Chọn NCC</option>
                                    <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="form.supplier_id == s.id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Công ty</label>
                                <span ng-if="form.supplier_type == 1" class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.company_id" ng-disabled="!form.supplier_type || form.supplier_type != 1">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in form.companies" value="<% c.id %>" ng-selected="form.company_id == c.id">
                                        <% c.name %>
                                    </option>
                                </select>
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Xe</label>
                                <select class="form-control select2" ng-model="form.vehicles" multiple>
                                    <option ng-repeat="v in form.available_vehicles" value="<% v.id %>" ng-selected="arrayInclude(form.vehicles, v.id)">
                                        <% v.license_plate.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.search || !form.supplier_type_valid">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                            Lọc
                        </button>
                        <button class="btn btn-info" ng-click="print()" ng-disabled="loading.submit">
                            <i class ="fa fa-print"></i> In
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
                                <th>NVKD</th>
                                <th>Xe</th>
                                <th>Lái xe</th>
                                <th>Địa điểm đến</th>
                                <th>Ngày vận chuyển</th>
                                <th>Số Km</th>
                                <th>Cước</th>
                                <th>Thuế</th>
                                <th>Cước sau thuế</th>
                                <th>Nhân viên chịu</th>
                                <th>Công ty chịu</th>
							</tr>
                            <tr ng-if="!loading.search && details && details.length">
                                <th colspan="8" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-center"><b><% summary.total_km_actual | my_number %></b></th>
                                <th class="text-right"><b><% summary.total_cost_transition | my_number %></b></th>
                                <th class="text-right"><b><% summary.tax | my_number %></b></th>
                                <th class="text-right"><b><% summary.total_cost_after_tax | my_number %></b></th>
                                <th class="text-right"><b><% summary.payer_employee_amount | my_number %></b></th>
                                <th class="text-right"><b><% summary.payer_company_amount | my_number %></b></th>
                            </tr>
						</thead>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && (!details || !details.length)">
								<td colspan="13">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && details && details.length" ng-repeat="d in details">
								<td class="text-center"><% (current.page - 1) * per_page + $index + 1 %></td>
                                <td>
                                    <a href="/admin/warehouse/product_exports/<% d.id %>/show" target="_blank">
                                        <% d.code %>
                                    </a>
                                </td>
                                <td><% d.value_export | my_number%></td>
                                <td><% d.employee_name %></td>
                                <td><% d.license_plate %></td>
                                <td><% d.driver_name %></td>
                                <td><% d.customer_address %></td>
                                <td><% d.transition_date | toDate | date:'dd/MM/yyyy' %></td>
                                <td class="text-center"><% d.total_km_actual | my_number %></td>
                                <td class="text-right"><% d.total_cost_transition | my_number %></td>
                                <td class="text-right"><% d.tax | my_number %></td>
                                <td class="text-right"><% d.total_cost_after_tax | my_number %></td>
                                <td class="text-right"><% d.payer_employee_amount | my_number %></td>
                                <td class="text-right"><% d.payer_company_amount | my_number %></td>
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
@include('partials.classes.reports.SupplierDeliveryReport')
<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('Contract', function($scope) {
    $scope.loading = {};

    $scope.current = {page: 1};
    $scope.total_items = 0;
    $scope.per_page = 20;
    let draw = 0;

    $scope.arrayInclude = arrayInclude;

    $scope.form = new SupplierDeliveryReport();
    $scope.print = function() {
        var query = $.param($scope.form.submit_data);
        window.location = "{{ route('report.printSupplierDelivery') }}?" + query;
    }

    $scope.filter = function(page = 1) {
        draw++;
        $scope.current.page = page;
        $scope.loading.search = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('report.supplierDeliverySearchData') }}",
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

    $scope.filter(1);

    $scope.pageChanged = function() {
        $scope.filter($scope.current.page);
    };
})
</script>
@endsection
