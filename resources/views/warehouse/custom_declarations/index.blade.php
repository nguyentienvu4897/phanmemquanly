@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Tờ khai hải quan
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table id="table-list">
				</table>
			</div>
		</div>
	</div>
</div>

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    let search = {};
	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('customDeclaration.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
                search = d;
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Mã tờ khai"},
			{data: 'numbers', title: "Số tờ khai"},
			{data: 'date', title: "Ngày tờ khai"},
			{data: 'invoice2', orderable: false, title: "Invoice"},
			{data: 'contract', orderable: false, title: "Hợp đồng"},
			{data: 'supplier', orderable: false, title: "Nhà cung cấp"},
			{data: 'created_by', title: "Người tạo"},
			{data: 'created_at', title: "Ngày tạo"},
			{data: 'approver_id', title: "Người duyệt"},
			{data: 'approved_time', title: "Ngày duyệt"},
            {data: 'status_cancel', title: "Trạng thái hủy"},
            {data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã tờ khai"},
			{data: 'numbers', search_type: "text", placeholder: "Số tờ khai"},
			{data: 'invoice2_code', search_type: "text", placeholder: "Mã Invoice"},
			{data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(\App\Model\Warehouse\CustomDeclaration::STATUSES)
			},
            {
				data: 'status_cancel', search_type: "select", placeholder: "Trạng thái hủy",
				column_data: @json(\App\Model\Warehouse\CustomDeclaration::STATUSES_CANCEL)
			},
		],
        search_by_info: '{{$type}}' == 'all',
		search_by_time: true,
        is_big_boss: @json(Auth::user()->can('Xem tờ khai hải quan theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem tờ khai hải quan theo công ty')),
        is_manager: @json(Auth::user()->can('Xem tờ khai hải quan theo phòng ban')),
		create_link: "{{ route('customDeclaration.create') }}",
		print_link: "{{ route('customDeclaration.printList') }}",
		export_link: "{{ route('customDeclaration.exportList') }}",
	}).datatable;

    $(document).on('click', '.print-button', function(event) {
        event.preventDefault();
        window.open($(this).attr('href') + "?" +  $.param(search), '_blank');
    })

    $(document).on('click', '.export-button', function(event) {
        event.preventDefault();
        window.open($(this).attr('href') + "?" +  $.param(search), '_blank');
    })
</script>
@include('partials.confirm')
@endsection
