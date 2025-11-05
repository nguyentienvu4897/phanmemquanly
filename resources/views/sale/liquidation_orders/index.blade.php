@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
  Danh sách đơn hàng thúc đẩy bán
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('sale_orders') }}
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-2 text-right">
					<a href="{{ route('liquidationOrder.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
				</div>
				<table class="table table-bordered table-hover table-head-border" id="table-list">

				</table>
			</div>
		</div>
	</div>
    @include('partials.modals.selectPrintTemplate')
</div>
@include('partials.contracts.chooseExtra')
@include('partials.contracts.validApproveRequest')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script>

    const printOptions = [
        {
            id: 1,
            title: 'In hợp đồng',
            url: '{{ route('liquidationOrder.print', ['id' => 'contractId']) }}'
        },
        {
            id: 2,
            title: 'In phụ lục thông số kỹ thuật - khổ dọc',
            url: '{{ route('contract.printSpecifications', ['id' => 'contractId']) }}'
        },
        {
            id: 3,
            title: 'In phụ lục thông số kỹ thuật - khổ ngang',
            url: '{{ route('contract.printSpecifications', ['id' => 'contractId']) }}?print_type=landscape'
        }
    ];

	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('contract.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
				d.contract_type = "{{ \App\Contract::DON_HANG_THANH_LY }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số đơn hàng"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'approver', orderable: false, title: "Người duyệt"},
			{data: 'approved_date', title: "Ngày duyệt"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số đơn hàng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(\App\Model\Sale\LiquidationOrder::STATUSES)
			},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true
	}).datatable;
</script>
@include('partials.contracts.js.validApproveRequestJs')
@include('partials.confirm')
@endsection
