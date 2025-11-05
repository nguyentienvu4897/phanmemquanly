@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css"
href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
        .basic-table thead {
            position: sticky;
            border-bottom: 1px #000 solid;
            top: 0;
            /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
</style>
@endsection

@section('title')
BÁO CÁO CHI TIẾT CHUYẾN XE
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
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày:</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu hạch toán:</label>
                                <input type="text" class="form-control" placeholder="Phiếu hạch toán" ng-model="form.delivery_trip_accounting">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Chuyến xe:</label>
                                <input type="text" class="form-control" placeholder="Chuyến xe..." ng-model="form.delivery_trip">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Tuyến đường:</label>
                                <select class="form-control select2 road_id" ng-model="form.road_id">
                                    <option value="">Chọn tuyến đường</option>
                                    <option ng-repeat="e in roads" ng-value="e.id"  ng-selected="e.id === form.road_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                         <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Lái xe:</label>
                                <input type="text" class="form-control" placeholder="Lái xe..." ng-model="form.driver_staff">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Biển số xe:</label>
                                <select class="form-control select2 license_plate_id" ng-model="form.license_plate_id">
                                    <option value="">Chọn biển số xe</option>
                                    <option ng-repeat="e in license_plates" ng-value="e.id"  ng-selected="e.id === form.license_plate_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu nhập/xuất:</label>
                                <input type="text" class="form-control" placeholder="Phiếu nhập xuất hàng..." ng-model="form.product_export_requests">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Đối tượng chịu phí:</label>
                                <select class="form-control select2 license_plate_id" ng-model="form.subject_to_charge">
                                    <option value="">Tất cả</option>
                                    <option value="1">Nhân viên chịu</option>
                                    <option value="2">Công ty chịu</option>
                                </select>
                            </div>
                        </div>
                        @include('partials.common.company-department-filter-singer')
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
                    <div class="table-responsive mb-2 basic-table">
                        <table class="table table-condensed table-bordered table-head-border ">
                            <thead class="sticky-thead border-bottom">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Ngày vận chuyển</th>
                                    <th rowspan="2">Phiếu hạch toán</th>
                                    <th rowspan="2">Chuyến xe</th>
                                    <th rowspan="2" class="td-width-200" style="word-wrap: break-word">Tuyến đường</th>
                                    <th rowspan="2">KM</th>
                                    <th rowspan="2">KM phụ trội</th>
                                    <th colspan="2">Cước tính toán</th>
                                    <th rowspan="2">Cước thực tế</th>
                                    <th rowspan="2">Thuế</th>
                                    <th rowspan="2">Cước sau thuế</th>
                                    <th rowspan="2">Vé cầu đường</th>
                                    <th colspan="5">Chi tiết</th>
                                    <th rowspan="2">Xe tính cước</th>
                                    <th rowspan="2">Xe</th>
                                    <th rowspan="2">Lái xe</th>
                                </tr>
                                <tr>
                                    <th>Chính</th>
                                    <th>Phụ trội</th>
                                    <th>NVKD</th>
                                    <th>Phiếu</th>
                                    <th class="td-width-200" style="word-wrap: break-word">Khách hàng</th>
                                    <th>NV chịu</th>
                                    <th>Công ty chịu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!(!loading.search && details && details.length)">
                                    <td colspan="21">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && details && details.length" ng-repeat-start="(k1, d) in details">
                                    <td rowspan="<% d.rowspan %>" class="v-align-middle text-center">
                                        <% ((current.page - 1) * 20 + 1) + k1 %>
                                    </td>
                                    <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                        <% d.updated_at %>
                                    </td>
                                    <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                        <a ng-if="d.type == 1" href="/admin/warehouse/delivery_trip_accounting/<% d.dta_id %>" target="_blank"><% d.dta_code %></a>
                                        <a ng-if="d.type == 2" href="/admin/warehouse/other_delivery_trip_accounting/<% d.dta_id %>" target="_blank"><% d.dta_code %></a>
                                    </td>
                                    <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                        <a ng-if="d.type == 1" href="/admin/warehouse/delivery_trips/<% d.id %>/show" target="_blank"><% d.code %></a>
                                        <a ng-if="d.type == 2" href="/admin/other_delivery_trips/<% d.id %>/show" target="_blank"><% d.code %></a>
                                    </td>
                                    <td class="v-align-middle  td-width-250" style="word-wrap: break-word" rowspan="<% d.rowspan %>">
                                        <% d.road_name %>
                                    </td>
                                    <td class="v-align-middle text-right" rowspan="<% d.rowspan %>">
                                        <% d.total_km_actual ? d.total_km_actual : '-' %>
                                    </td>
                                    <td class="v-align-middle text-right" rowspan="<% d.rowspan %>">
                                        <% d.km_additional ? (d.km_additional | my_number) : '-' %>
                                    </td>
                                    <td class="v-align-middle text-right" rowspan="<% d.rowspan %>">
                                        <% d.delivery_recipe ? (d.delivery_recipe | my_number) : '-' %>
                                    </td>
                                    <td class="v-align-middle text-right" rowspan="<% d.rowspan %>">
                                        <% d.price_additional ? (d.price_additional | my_number) : '-' %>
                                    </td>
                                    <td class="v-align-middle text-right" rowspan="<% d.rowspan %>">
                                        <% d.total_cost_transition ? (d.total_cost_transition | my_number) : '-' %>
                                    </td>
                                    <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                        <% d.delivery_tax  ? (d.delivery_tax | my_number) : '-' %>
                                    </td>
                                    <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                        <% d.after_delivery_tax ? (d.after_delivery_tax | my_number) : '-' %>
                                    </td>
                                    <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                        <% d.toll_cost ? (d.toll_cost | my_number) : '-' %>
                                    </td>
                                    <td colspan="5" class="p-0 border-none"></td>
                                    <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                        <% d.vehicle_category_name ? (d.vehicle_category_name) : '-' %>
                                    </td>
                                    <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                        <% d.real_car ? (d.real_car) : '-' %>
                                    </td>
                                    <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                        <% d.driver_staff ? (d.driver_staff) : '-' %>
                                    </td>
                                </tr>
                                    <tr ng-if="!loading.search && d.sub.length" ng-repeat="(sk, s) in d.sub">
                                        <td class="v-align-middle">
                                            <% (s.fullname) ? s.fullname : s.i_fullname %>
                                        </td>
                                        <td ng-if="s.type == 1 && (s.code || s.i_code)" class="v-align-middle">
                                            <a ng-if="s.code" href="/admin/warehouse/warehouse_exports/<% s.e_id %>/show" target="_blank"><% s.code %></a>
                                            <a ng-if="s.i_code" href="/admin/warehouse/warehouse_imports/<% s.i_id %>/show" target="_blank"><% s.i_code %></a>
                                        </td>
                                        <td ng-if="s.type == 2  && (s.code || s.i_code)" class="v-align-middle">
                                            <a ng-if="s.code" href="/admin/warehouse/warehouse_exports/<% s.e_id %>/show" target="_blank"><% s.code %></a>
                                            <a ng-if="s.i_code" href="/admin/warehouse/warehouse_imports/<% s.i_id %>/show" target="_blank"><% s.i_code %></a>
                                        </td>
                                        <td ng-if="!s.code && !s.i_code" class="v-align-middle">
                                           -
                                        </td>
                                        <td ng-if="s.customer_name || s.i_customer_name"  class="v-align-middle td-width-250" style="word-wrap: break-word">
                                            <% (s.customer_name) ? s.customer_code + '-' + s.customer_name : s.i_customer_code + '-' +  s.i_customer_name %>
                                        </td>
                                        <td ng-if="!s.customer_name && !s.i_customer_name"  class="v-align-middle">
                                            -
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="items<% k1 %><% sk %>" ng-model="s.is_bulky" disabled>
                                                    <label class="border-checkbox-label m-0" for="items<% k1 %><% sk %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="items<% k1 %><% sk %>" ng-model="s.is_company_sp" disabled>
                                                    <label class="border-checkbox-label m-0" for="items<% k1 %><% sk %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <tr ng-repeat-end></tr>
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
@include('partials.classes.reports.DetailTripReport')
@include('partials.classes.reports.DetailTripSubReport')
<script>
    let permissions = @json($permissions);
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('ReportEmployee', function ($scope) {
        @include('partials.common-js.company-department-filter-singer-js')
        $scope.form = new SupplierDeliveryReport();
        $scope.roads = @json($roads);
        $scope.all_payloads = @json($all_payloads);
        $scope.license_plates = @json($license_plates);
        $scope.all_vehicle_categories = @json($all_vehicle_categories);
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
                url: "{{ route('report.detailTripReportSearchData') }}",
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
						$scope.details = response.data.data.map(val => new DetailTripReport(val));
						$scope.total_items = response.data.total;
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

        $scope.clear = function () {
            $scope.form.to_date = null;
            $scope.form.from_date = null;
            $scope.form.company_id = null;
            $scope.form.employee_id = '';
            $scope.form.delivery_trip_accounting = null;
            $scope.form.payload_id = null;
            $scope.form.vehicle_categorie_id = null;
            $scope.form.road_id = null;
            $scope.form.license_plate_id = null;
            setTimeout(function() {
                $('.company_id').val("").trigger('change');
                $('.employee_id').val("").trigger('change');
                $('.payload_id').val(null).trigger('change');
                $('.payload_id').val(null).trigger('change');
                $('.vehicle_categorie_id').val(null).trigger('change');
                $('.road_id').val(null).trigger('change');
                $('.license_plate_id').val(null).trigger('change');
            }, 0);
        }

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

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            // let sortColumn = $scope.sortColumn;
            // let sortOrder = $scope.sortOrder;
            // params.sortColumn = sortColumn;
            // params.sortOrder = sortOrder;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/reports/detailTripReportExport?${$.param(params)}`;
        }

        $(document).on('click', '.export-button', function(event) {
        })

        $(document).on('click', '.print-button', function(event) {
        })
    })
</script>
@endsection
