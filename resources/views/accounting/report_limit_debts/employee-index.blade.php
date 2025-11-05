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
Báo cáo hạn mức công nợ nhân viên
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
			url: '{!! route('report_limit_debts.searchDataEmployee') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', orderable: false, title: "Mã nhân viên"},
            {data: 'fullname', orderable: false, title: "Tên nhân viên"},
            {data: 'part', orderable: false, title: "Bộ phận"},
			{data: 'department', orderable: false, title: "Phòng ban"},
            {data: 'limit_export_debt', title: 'Hạn mức công nợ xuất hàng'},
			{data: 'money_debt_current', orderable: false, title: "Tổng công nợ khách hàng hiện tại"},
		],
		search_columns: [
            {{--{--}}
            {{--    data: 'part', search_type: "select", placeholder: "Bộ phận",--}}
            {{--    column_data: @json(\App\Model\Common\Part::getForSelect())--}}
            {{--},--}}
            {data: 'employee_id', search_type: "select-ajax", placeholder: "Nhân viên", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {
                data: 'target', search_type: "select", placeholder: "Chỉ tiêu vượt hạn mức",
                column_data: [
                    {'id': 1, 'name': 'Trong hạn mức'},
                    {'id': 2, 'name': 'Vượt hạn mức'}
                ]
            },
		],
        search_by_time: true,
        search_by_info: true,
	}).datatable;

    app.controller('Dept', function ($scope, $http) {

        $('#table-list').on( 'click', '.show_detail', function () {
            let dataRow = table.row( $(this).parents('tr') ).data();
            $scope.employee_code = dataRow.code_raw;
            $scope.employee_name = dataRow.fullname;
            $scope.getDebtEmployeeByCustomer(dataRow);
            $scope.$applyAsync();
        });

        $scope.convertObjectToParams = (data) => {
            return Object.keys(data).map(key => `${key}=${data[key]}`).join('&')
        }

        $scope.getDebtEmployeeByCustomer = (dataRow) => {
            new BaseSearchModal({
                title: 'Thông tin chi tiết hạn mức dư nợ nhân viên <span class="text-primary">'+ $scope.employee_code +' - '+$scope.employee_name+'</span> theo khách hàng',
                ajax: {
                    url: "{!! route('report_limit_debts.getDebtEmployeeByCustomer') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.employee_id = dataRow.id;
                        d.startDate = $('.startDate').val();
                        d.endDate = $('.endDate').val();
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Mã khách"},
                    {data: 'fullname', orderable: false, title: "Tên khách"},
                    {data: 'money_debt', orderable: true, title: "Công nợ"},
                ],
                search_columns: [
                    {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                    {data: 'money_debt_from', search_type: "currency", placeholder: "Số tiền từ"},
                    {data: 'money_debt_to', search_type: "currency", placeholder: "Số tiền đến"},
                ]
            }, null, {
                size: 'large'
            }).open();
        }
    })
</script>
@include('partials.confirm')
@endsection
