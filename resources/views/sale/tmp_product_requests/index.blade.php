@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu duyệt hàng tạm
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
			url: '{!! route('TmpProductRequest.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số yêu cầu"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'status', orderable: false, title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"},
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số yêu cầu"},
			{data: 'product', search_type: "text", placeholder: "Tên hàng"},
			{data: 'model_id', search_type: "select-ajax", placeholder: "Model", url: '{{ route("model.search") }}'},
			{data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
        search_by_time: true,
        search_by_info: "{{ $type }}" == "all",
        is_big_boss: @json(Auth::user()->can('Xem yêu cầu duyệt hàng tạm theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem yêu cầu duyệt hàng tạm theo công ty')),
        is_manager: @json(Auth::user()->can('Xem yêu cầu duyệt hàng tạm theo phòng ban')),
		create_link: "{{ route('TmpProductRequest.create') }}"
	}).datatable;
</script>
@include('partials.confirm')
@endsection
