@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu xuất hàng mượn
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
            url: '{!! route('borrowExportRequest.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = '{{ $type }}';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', orderable: false, title: "Người lập"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'status', title: "Trạng thái"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
            {data: 'approved_time', title: "Ngày duyệt"},
            {data: 'action', orderable: false, title: "Hành động"}
        ],
        search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Không duyệt"}]
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
                {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
        ],
        create_link: "{{ route('borrowExportRequest.create') }}",
        search_by_time: true,
        search_by_info: '{{$type}}' == 'all',
        is_big_boss: @json(Auth::user()->can('Xem phiếu hàng mượn theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem phiếu hàng mượn theo công ty')),
        is_manager: @json(Auth::user()->can('Xem phiếu hàng mượn theo phòng ban')),
    })

</script>
@include('partials.confirm')
@endsection
