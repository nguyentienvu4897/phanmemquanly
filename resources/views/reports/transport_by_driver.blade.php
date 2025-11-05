@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
@endsection

@section('title')
BÁO CÁO TỔNG HỢP CHI PHÍ VẬN CHUYỂN THEO LÁI XE
@endsection

@section('content')
<div ng-controller="ReportEmployee">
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
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày:</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="companies.length">
                            <div class="form-group custom-group">
                                <label>Công ty:</label>
                                <select class="form-control select2 company_id" ng-model="form.company_id" ng-change="resetEmployee()">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="e in companies" ng-value="e.id"  ng-selected="e.id === form.company_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhân viên:</label>
                                <select class="form-control select2 company_id" ng-model="form.employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in getEmployees()" ng-value="e.id"  ng-selected="e.id === form.employee_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <a href="<% (!loading.search && details && details.length) ? exportExcelURL() : 'javascript:void(0)' %>" target="<% (!loading.search && details && details.length) ? '_blank' : '' %>" class="btn btn-primary text-light" ng-disabled="loading.search  || !(details && details.length)">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                        <!-- <a href="<% (!loading.search && products && products.length) ? printURL() : '#' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search  || !(products && products.length)">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a> -->
                        <button class="btn btn-primary" ng-click="filter(1)"  ng-disabled="loading.search || !(form.to_date && form.from_date)">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success refresh-button mr-1" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>

                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="table-responsive mb-2">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Nhân viên lái xe</th>
                                    <th rowspan="2">Công lái xe</th>
                                    <th colspan="2">Chi phí</th>
                                    <th rowspan="2">Công tác phí</th>
                                    <th rowspan="2">Vé cầu đường</th>
                                    <th rowspan="2">Cộng</th>
                                    <th rowspan="2">KM định mức</th>
                                    <th rowspan="2">KM thực chạy</th>
                                    <th rowspan="2">Chênh lệch (KM)</th>
                                    <th rowspan="2">% Chênh lệch</th>
                                </tr>
                                <tr>
                                    <th>Xăng xe</th>
                                    <th>Khác</th>
                                </tr>
                                    <th colspan="2">Tổng cộng</th>
                                    <th ng-if="loading.search" colspan="9">
                                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_clx | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_xxe | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_cpk | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_ctp | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_vcd | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_phi_total | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_km | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_distance | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_diff_km | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary_total_diff_per_km | my_number %>%
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!(!loading.search && details && details.length)">
                                    <td colspan="11">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && details && details.length" ng-repeat="d in details">
                                    <td class="v-align-middle">
                                    <% ((current.page - 1) * 20 + 1) + $index %>
                                    </td>
                                    <td class="v-align-middle">
                                        <a href="/admin/reports/detailTransportByDriver?from_date=<% form.from_date %>&to_date=<% form.to_date %>&employee_id=<% d.employee_id %>" target="_blank"><% d.name %></a>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.work_CLX %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.work_XXE %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.work_CPK %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.work_CTP %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.work_VCD %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                     <% d.total_work %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.total_km | my_number %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% d.total_distance | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% d.diff_km %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% d.diff_per_km %>%
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10" class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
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
@include('partials.classes.reports.SupplierDeliveryReport')
@include('partials.classes.reports.TransportByDriverReport')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('ReportEmployee', function ($scope) {
        $scope.form = new SupplierDeliveryReport();
        $scope.companies = @json($companies);
        $scope.employee = @json($employee);
        $scope.loading = {};
        $scope.errors = {};
        $scope.arrayInclude = arrayInclude;
        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 20;
        let draw = 0;

        $scope.getIndex = function(index) {
            return ($scope.current.page - 1) * $scope.per_page + index + 1;
        }
        
        $scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('report.transportByDriverSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
                    sortColumn: $scope.sortColumn,
                    sortOrder: $scope.sortOrder,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.details = response.data.data.map(val => new TransportByDriverReport(val));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
                        $scope.summary_total_clx = response.summary_total_clx;
                        $scope.summary_total_xxe = response.summary_total_xxe;
                        $scope.summary_total_cpk = response.summary_total_cpk;
                        $scope.summary_total_vcd = response.summary_total_vcd;
                        $scope.summary_total_ctp = response.summary_total_ctp;
                        $scope.summary_total_distance = response.summary_total_distance;
                        $scope.summary_phi_total = response.summary_phi_total;
                        $scope.summary_total_km = response.summary_total_km;
                        $scope.summary_total_diff_km = response.summary_total_diff_km;
                        $scope.summary_total_diff_per_km = response.summary_total_diff_per_km;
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
            $scope.form.to_date = null;
            $scope.form.from_date = null;
            $scope.form.company_id = null;
            $scope.form.employee_id = null;
            setTimeout(function() {
                $('.company_id').val("").trigger('change');
                $('.employee_id').val("").trigger('change');
            }, 0);
        }

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

        $scope.resetEmployee = function() {
            $scope.form.employee_id = '';
            setTimeout(function() {
                $('.employee_id').trigger('change');
            }, 0);
        }

        $scope.getEmployees = function() {
            if ($scope.form.department_id) {
                return $scope.employee.filter(e => e.department_id == $scope.form.department_id);
            } else if ($scope.form.company_id) {
                return $scope.employee.filter(e => e.company_id == $scope.form.company_id);
            }
            return $scope.employee;
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            // let sortColumn = $scope.sortColumn;
            // let sortOrder = $scope.sortOrder;
            // params.sortColumn = sortColumn;
            // params.sortOrder = sortOrder;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/reports/transportByDriverExport?${$.param(params)}`;
        }

        $scope.printURL = function() {
            let params = $scope.form.submit_data;
            let sortColumn = $scope.sortColumn;
            let sortOrder = $scope.sortOrder;
            params.sortColumn = sortColumn;
            params.sortOrder = sortOrder;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/orders/inland_order_requests/printReportForBuyer?${$.param(params)}`;
        }

        $(document).on('click', '.export-button', function(event) {
        })

        $(document).on('click', '.print-button', function(event) {
        })
        @include('partials.modals.js.searchProductJs')
    })
</script>
@endsection
