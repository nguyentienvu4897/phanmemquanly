@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .select2-dropdown {
        z-index: 10000;
    }
</style>
@endsection
@section('title')
Báo cáo hạn mức công nợ khách hàng
@endsection
@section('content')
<div class="row" ng-controller="Dept" ng-cloak>
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool padding-15 text-right">
{{--					<a data-toggle="modal" href="javascript:void(0)"--}}
{{--                        class="btn btn-info" ng-click="onAdd()">--}}
{{--                        <i class="fa fa-plus"></i> Thêm mới--}}
{{--                    </a>--}}
				</div>
				<table id="table-list">

                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let table = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('report_limit_debts.searchDataCustomer') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', orderable: false, title: "Mã khách hàng"},
            {data: 'fullname', orderable: false, title: "Tên khách hàng"},
            {data: 'address', orderable: false, title: "Địa chỉ"},
			{data: 'contacts', orderable: false, title: "Người liên hệ"},
			{data: 'mobile', orderable: false, title: "Số điện thoại"},
            {data: 'limit_debt_interest', title: "Hạn mức tính lãi"},
            {data: 'limit_debt_export', title: 'Hạn mức được nợ'},
			{data: 'money_debt_current', orderable: false, title: "Số dư nợ hiện tại"},
		],
        columnDefs: [
            {
                targets: 4,
                className: 'w-200px'
            }
        ],
		search_columns: [
            {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
                data: 'customer_type', search_type: "select", placeholder: "Loại khách",
                column_data: customer_types
            },
            {
                data: 'target', search_type: "select", placeholder: "Chỉ tiêu vượt hạn mức",
                column_data: [
                    {'id': 1, 'name': 'Trong hạn mức tính lãi'},
                    {'id': 2, 'name': 'Trong hạn mức được nợ'},
                    {'id': 3, 'name': 'Vượt hạn mức tính lãi'},
                    {'id': 4, 'name': 'Vượt hạn mức công nợ'},
                ]
            },
		],
        search_by_time: true,
	}).datatable;

    app.controller('Dept', function ($scope, $http) {

        $('#table-list').on( 'click', '.show_detail_employee', function () {
            let dataRow = table.row( $(this).parents('tr') ).data();
            $scope.customer_code = dataRow.code_raw;
            $scope.customer_name = dataRow.fullname;
            $scope.getDebtCustomerByEmployee(dataRow);
            $scope.$applyAsync();
        });

        $scope.getDebtCustomerByEmployee = (dataRow) => {
            new BaseSearchModal({
                title: 'Thông tin chi tiết hạn mức dư nợ khách hàng <span class="text-primary">'+ $scope.customer_code +' - '+$scope.customer_name+'</span> theo NVKD',
                ajax: {
                    url: "{!! route('report_limit_debts.getDebtCustomerByEmployee') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer_id = dataRow.id;
                        d.startDate = $('.startDate').val();
                        d.endDate = $('.endDate').val();
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Mã nhân viên"},
                    {data: 'fullname', orderable: false, title: "Tên nhân viên"},
                    {data: 'part', orderable: false, title: "Bộ phận"},
                    {data: 'department', orderable: false, title: "Phòng ban"},
                    {data: 'money_debt', orderable: true, title: "Công nợ"},
                ],
                search_columns: [
                    {data: 'employee_id', search_type: "select-ajax", placeholder: "Nhân viên", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                ]
            }).open();
        }

    })
</script>
@include('partials.confirm')
@endsection
