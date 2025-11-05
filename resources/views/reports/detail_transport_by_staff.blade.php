@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
@endsection

@section('title')
BÁO CÁO CHI PHÍ VẬN CHUYỂN THEO NHÂN VIÊN KINH DOANH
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
                        @if (@$permissions['is_all_company'])
                            <div class="col-md-4" ng-if="companies.length">
                                <div class="form-group custom-group">
                                    <label>Công ty:</label>
                                    <select class="form-control select2 company_id" ng-model="form.company_id" ng-change="resetDepartmentEmployee()">
                                        <option value="">Chọn công ty</option>
                                        <option ng-repeat="e in companies" ng-value="e.id"  ng-selected="e.id === form.company_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        @endif
                        @if (@$permissions['is_all_company'] || @$permissions['is_company'])
                            <div class="col-md-4" ng-if="companies.length">
                                <div class="form-group custom-group">
                                    <label>Phòng ban:</label>
                                    <select class="form-control select2 department_id" ng-model="form.department_id" ng-change="resetEmployee()">
                                        <option value="">Chọn phòng ban</option>
                                        <option ng-repeat="e in getDepartments()" ng-value="e.id"  ng-selected="e.id === form.department_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        @endif
                        @if (@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department'])
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Nhân viên:</label>
                                    <select class="form-control select2 employee_id" ng-model="form.employee_id">
                                        <option value="">Chọn nhân viên</option>
                                        <option ng-repeat="e in getEmployees()" ng-value="e.id"  ng-selected="e.id === form.employee_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Số chuyến xe:</label>
                                <input type="text" class="form-control" placeholder="Số chuyến xe..." ng-model="form.delivery_trip_accounting">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Hợp đồng:</label>
                                <input type="text" class="form-control" placeholder="Hợp đồng..." ng-model="form.contracts">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Yêu cầu xuất hàng:</label>
                                <input type="text" class="form-control" placeholder="Yêu cầu xuất hàng..." ng-model="form.product_export_requests">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Đối tượng chịu phí:</label>
                                <select class="form-control select2 license_plate_id" ng-model="form.subject_to_charge">
                                    <option value="">Tất cả</option>
                                    <option value="1">Nhân viên chịu</option>
                                    <option value="2">Công ty chịu</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-primary" ng-click="filter(1)"  ng-disabled="loading.search || !(form.to_date && form.from_date)">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                        <!-- <a href="<% (!loading.search && products && products.length) ? printURL() : '#' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search  || !(products && products.length)">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a> -->
                        <a href="#" ng-class="{'export-stock-detail': !loading.search && details && details.length}" class="btn btn-primary text-light mr-1" ng-disabled="loading.search  || !(details && details.length)">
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
                            <label class="border-checkbox-label m-0" for="expand">Show chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="basic-table mb-2">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Thời gian</th>
                                    <th>Tải trọng tính cước</th>
                                    <th>Dòng xe tính cước</th>
                                    <th>Xe chạy thực tế</th>
                                    <th>Tuyến đường</th>
                                    <th>Cước vận chuyển</th>
                                    <th>Yêu cầu xuất hàng</th>
                                    <th>Hợp đồng</th>
                                    <th>Số chuyến xe</th>
                                </tr>
                                <tr>
                                    <th colspan="6" class="v-align-middle text-left">Tổng cộng</th>
                                    <th ng-if="loading.search" colspan="4">
                                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                                    </th>
                                    <th ng-if="!loading.search" class="v-align-middle text-right">
                                        <b><% summary_total_freight | my_number %></b>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!(!loading.search && details && details.length)">
                                    <td colspan="10">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && details && details.length" ng-repeat-start="(k1, d) in details">
                                    <td class="v-align-middle text-left">
                                        <b><% ((current.page - 1) * 20 + 1) + k1 %></b>
                                    </td>
                                    <td colspan="5" class="v-align-middle text-left">
                                        <b><% d.name %></b>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <b><% d.total_freight %></b>
                                    </td>
                                    <td class="v-align-middle">
                                    </td>
                                    <td class="v-align-middle">
                                    </td>
                                    <td class="v-align-middle">
                                    </td>
                                </tr>
                                    <tr ng-if="!loading.search && details && details.length" ng-repeat-start="(k, v) in d.sub">
                                        <td class="v-align-middle text-left" style="color: blue;">
                                            <% ((current.page - 1) * 20 + 1) + k1 %>.<% k + 1 %>
                                        </td>
                                        <td colspan="5" class="v-align-middle text-left" style="color: blue;">
                                            <b><% v.e_name %></b>
                                        </td>
                                        <td class="v-align-middle text-right" style="color: blue;">
                                            <b><% v.total_freight %></b>
                                        </td>
                                        <td class="v-align-middle">
                                        </td>
                                        <td class="v-align-middle">
                                        </td>
                                        <td class="v-align-middle">
                                        </td>
                                    </tr>
                                        <tr ng-if="form.expand" ng-repeat="(k2, c) in v.detail">
                                            <td class="v-align-middle">
                                                <% ((current.page - 1) * 20 + 1) + k1 %>.<% k + 1 %>.<% k2 + 1 %>
                                            </td>
                                            <td class="v-align-middle text-left">
                                                <% c.updated_at %>
                                            </td>
                                            <td class="v-align-middle text-left">
                                                <% c.vehicle_payload_name %>
                                            </td>
                                            <td class="v-align-middle text-left">
                                                <% c.vehicle_category_name %>
                                            </td>
                                            <td class="v-align-middle text-left">
                                                <% c.real_car %>
                                            </td>
                                            <td class="v-align-middle text-left">
                                                <% c.road_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.total_freight %>
                                            </td>
                                            <td class="v-align-middle text-left" ng-bind-html="trustAsHtml(c.warehouse_export_code)">
                                                {{-- <% c.warehouse_export_code %> --}}
                                            </td>
                                            <td class="v-align-middle text-left" ng-bind-html="trustAsHtml(c.contract_code)">
                                                {{-- <% c.contract_code %> --}}
                                            </td>
                                            <td class="v-align-middle text-left">
                                                <a ng-if="c.type == 1" href="/admin/warehouse/delivery_trip_accounting/<% c.id %>" target="_blank"><% c.code %></a>
                                                <a ng-if="c.type == 2" href="/admin/warehouse/other_delivery_trip_accounting/<% c.id %>" target="_blank"><% c.code %></a>
                                            </td>
                                        </tr>
                                    <tr ng-repeat-end></tr>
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
    <div class="modal fade" id="selectTemplateExport" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Xuất Excel</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Mẫu excel</label>
                        <select class="form-control" id="select2-export-template" ng-model="export_id">
                            <option value="">Chọn mẫu excel</option>
                            <option ng-value="1">Xuất excel đầy đủ</option>
                            <option ng-value="2">Xuất excel ngắn gọn</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                            <i class="fa fa-file-excel-o"></i> Xuất EXCEL
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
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
@include('partials.classes.reports.SupplierDeliveryReport')
@include('partials.classes.reports.TransportByStaffReport')
<script>
    let permissions = @json($permissions);
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('ReportEmployee', function ($scope) {
        $scope.form = new SupplierDeliveryReport();
        $scope.loading = {};
        $scope.errors = {};
        $scope.arrayInclude = arrayInclude;
        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 20;
        let draw = 0;

        if (permissions.is_all_company) {
            $scope.availableCompanies = @json($companies);
            $scope.availableDepartments = @json($departments);
            $scope.availableEmployees = @json($employee);
        } else if (permissions.is_company) {
            $scope.availableDepartments = @json($departments).filter(val => val.company_id == DEFAULT_USER.company_id);
            $scope.availableEmployees = @json($employee).filter(val => val.company_id == DEFAULT_USER.company_id);
        } else if (permissions.is_department) {
            $scope.availableEmployees = @json($employee).filter(val => val.department_id == DEFAULT_USER.department_id);
        }

        $scope.companies = $scope.availableCompanies;
        $scope.departments = $scope.availableDepartments;
        $scope.employee = $scope.availableEmployees;
        $scope.getIndex = function(index) {
            return ($scope.current.page - 1) * $scope.per_page + index + 1;
        }


        $scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('report.transportByStaffSearchData') }}",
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
						$scope.details = response.data.data.map(val => new TransportByStaffReport(val));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
                        $scope.summary_total_freight = response.summary_total_freight;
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
            $scope.form.department_id = null;
            setTimeout(function() {
                $('.company_id').val("").trigger('change');
                $('.employee_id').val("").trigger('change');
                $('.department_id').val(null).trigger('change');
            }, 0);
        }

        $scope.resetDepartmentEmployee = function() {
            $scope.form.employee_id = '';
            $scope.form.department_id = '';
            setTimeout(function() {
                $('.employee_id').trigger('change');
                $('.department_id').trigger('change');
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

        $scope.getDepartments = function() {
            if (!$scope.form.company_id) return $scope.departments;
            return $scope.departments.filter(e => e.company_id == $scope.form.company_id);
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
            return `/admin/reports/transportByStaffExport?${$.param(params)}`;
        }

        $('#select2-print-template').select2({
            dropdownParent: $('#selectTemplatePrint')
        });
        $('#select2-export-template').select2({
            dropdownParent: $('#selectTemplateExport')
        });

        $(document).on('click', '.export-stock-detail', function (event) {
            event.preventDefault();
            $scope.$apply();
            $('#selectTemplateExport').modal('show');
            $scope.$applyAsync();
        })

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let params = $scope.form.submit_data;
                let template_id = $scope.export_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/reports/transportByStaffExport?${$.param(params)}`, '_blank').focus();
            } else {
                toastr.warning('Vui lòng chọn mẫu xuất excel.');
            }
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
    })
</script>
@endsection
