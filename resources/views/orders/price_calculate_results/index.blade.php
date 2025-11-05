@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách kết quả tính giá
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
			url: '{!! route('PriceCalculateResult.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'price_asking_request', title: "Yêu cầu hỏi giá"},
			{data: 'price_calculate_request', title: "Yêu cầu tính giá"},
			{data: 'price_calculate', title: "Phiếu tính giá"},
			{data: 'requester', orderable: false, title: "Người yêu cầu"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'price_asking_request', search_type: "text", placeholder: "Yêu cầu hỏi giá"},
			{data: 'price_calculate_request', search_type: "text", placeholder: "Yêu cầu tính giá"},
			{data: 'price_calculate', search_type: "text", placeholder: "Phiếu tính giá"},
			{data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
			{
				data: 'created_by', search_type: "select", placeholder: "Người tạo",
				column_data: EMPLOYEES
			},
			{
				data: 'requester', search_type: "select", placeholder: "Người yêu cầu",
				column_data: EMPLOYEES
			}
		],
		// search_by_info: "{{ $type }}" == 'all',
		search_by_time: true,
		create_link: "{{ route('PriceCalculate.create') }}"
	}).datatable;
</script>
@include('partials.confirm')
@endsection
