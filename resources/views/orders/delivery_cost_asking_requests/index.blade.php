@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu hỏi giá vận chuyển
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
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>

	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('DeliveryCostAskingRequest.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số yêu cầu"},
			{data: 'manufacture', orderable: false, title: "Hãng sản xuất"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'received_time', title: "Ngày nhận"},
			{data: 'approver', orderable: false, title: "Người duyệt"},
			{data: 'approved_time', title: "Ngày duyệt"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số yêu cầu"},
			{data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
			{data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
				data: 'manufacture_id', search_type: "select", placeholder: "Hãng sản xuất",
				column_data: @json(App\Model\Product\Manufacture::getForSelect())
			},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(App\Model\Order\DeliveryCostAskingRequest::STATUSES)
			},
			{
				data: 'created_by', search_type: "select", placeholder: "Người tạo",
				column_data: EMPLOYEES
			},
			{
				data: 'approver', search_type: "select", placeholder: "Người duyệt",
				column_data: EMPLOYEES
			}
		],
		// search_by_info: "{{ $type }}" == 'all',
		search_by_time: true,
		create_link: "{{ route('DeliveryCostAskingRequest.create') }}"
	}).datatable;
</script>
@include('partials.confirm')
@endsection
