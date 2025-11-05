@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Báo cáo tổng hợp báo giá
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
						@if ($show_select_company)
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
						@if ($show_select_department)
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Phòng ban</label>
                                <select class="form-control select2" ng-model="form.departments" multiple ng-change="changeDepartment(); filter(1)">
                                    <optgroup ng-repeat="c in departmentsGroupByCompany" label="<% c.name %>">
                                        <option ng-repeat="d in c.departments" value="<% d.id %>" ng-selected="arrayInclude(form.departments, d.id)">
                                            <% d.name %>
                                        </option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
						@endIf
                        @if ($show_select_part)
						<div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Bộ phận</label>
                                <select class="form-control select2" ng-model="form.parts" multiple ng-change="changePart(); filter(1)">
                                    <optgroup ng-repeat="d in partsGroupByDepartment" label="<% d.name %>">
                                        <option ng-repeat="p in d.parts" value="<% p.id %>" ng-selected="arrayInclude(form.parts, p.id)">
                                            <% p.name %>
                                        </option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
						@endIf
                        @if ($show_select_employee)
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

                        <button class="btn btn-primary export-button" data-href="{{route('export.quotation_count')}}">
                            <i class="fa fa-file-excel-o"></i>
                           Xuất excel
                        </button>

                        <button class="btn btn-primary print-button" data-href="{{route('print.quotation_count')}}">
                            <i class ="fa fa-print"></i>
                            In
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
								<th><% title %></th>
                                <th>SL báo giá</th>
								<th>Giá trị báo giá</th>
							</tr>
                            <tr ng-if="!loading.search && details && details.length" class="text-bold">
                                <th colspan="2" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-right"><b><% summary.quotation_qty | my_number %></b></th>
                                <th class="text-right"><b><% summary.quotation_value | my_number %></b></th>
                            </tr>
						</thead>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="7"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && (!details || !details.length)">
								<td colspan="7">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && details && details.length" ng-repeat="d in details"
                                ng-class="{'text-bold': d.text_bold, 'text-bold-small': d.text_bold_small, 'text-italic': d.text_italic}">
								<td class="text-center"><% d.number_order || $index %></td>
                                <td><% d.employee_name || d.part || d.department || d.company %></td>
                                <td class="text-right">
									<a href="javascript:void(0)" ng-click="showDetail(d)">
										<% d.quotation_qty | my_number %>
									</a>
								</td>
                                <td class="text-right"><% d.quotation_value | my_number %></td>
							</tr>
						</tbody>
					</table>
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
app.controller('Contract', function($scope, $timeout) {
    @include('reports.commonFilterJs')
	let currentDetail = {};

    $scope.filter = function() {
        $scope.loading.search = true;
        currentFilter = {...$scope.form};
        console.log($scope.form);
        $.ajax({
            type: 'GET',
            url: "{{ route('report.quotationCountSearchData') }}",
            data: {
                ...currentFilter,
                draw: draw
            },
            success: function(response) {
                if (response.success) {
                    $scope.details = response.data;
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

    $scope.filter();

	$scope.quotationModal = new BaseSearchModal({
		title: "Báo giá",
		ajax: {
			url: "{!! route('quotation.searchData') !!}",
			data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
				Object.keys(currentFilter).forEach(key => {
					d[key] = currentFilter[key];
				})
				d.status = [1, 4];
				d.type = 'count_report';
                d.companies = [currentDetail.company_id];
                d.departments = currentDetail.department_ids;
                d.parts = currentDetail.part_ids === null ? ['not_in_part'] : currentDetail.part_ids
                d.employees = currentDetail.employee_ids;
                // d.created_by = currentDetail.employee_id;
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'code', title: "Số báo giá"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'customer_phone', orderable: false, title: "Số điện thoại"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'created_by', orderable: false, title: "Người lập"},
		],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số báo giá"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data: EMPLOYEES
            },
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'payed_cost_from', search_type: "currency", placeholder: "Số tiền từ"},
            {data: 'payed_cost_to', search_type: "currency", placeholder: "Số tiền đến"},
        ],
        search_by_time: true,
	}, null, { size: 'large'});

	$scope.showDetail = function(d) {
		currentDetail = d;
		$scope.quotationModal.open();
	}

    $(document).on('click', '.export-button', function(event) {
        event.preventDefault();
        console.log($.param(currentFilter));
        window.location.href = $(this).data('href') + "?" + $.param(currentFilter);
    })

    $(document).on('click', '.print-button', function(event) {
        event.preventDefault();
        window.open($(this).data('href') + "?" + $.param(currentFilter), '_blank');
    })
})
</script>
@endsection
