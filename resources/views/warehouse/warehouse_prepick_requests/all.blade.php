@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#request-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
  Danh sách phiếu xuất giữ
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table id="request-list">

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

    new DATATABLE('request-list', {
        ajax: {
            url: '{!! route('warehousePrepickRequest.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Mã phiếu'},
            {data: 'product_prepick_request_code', title: 'YCXG'},
            {data: 'employee_created_request', title: 'Người yêu cầu'},
            {data: 'department_created_request', title: 'Phòng yêu cầu'},
            {data: 'created_by', title: 'Người lập'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'action', orderable: false, title: 'Hành động'},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {data: 'product_prepick_request_code', search_type: "text", placeholder: "YCXG"},
            {
                data: 'employee_request', search_type: "select", placeholder: "Người yêu cầu",
                column_data: EMPLOYEES
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data: EMPLOYEES
            },
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data:  [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}]
            },
            {data: 'product', search_type: "text", placeholder: "Tên, mã hàng hóa"},
        ],
        search_by_info: true,
        search_by_time: true,
        is_big_boss: @json(Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem phiếu hàng giữ theo công ty')),
        is_manager: @json(Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')),
        print_link: "{{ route('warehousePrepickRequest.printList') }}",
        export_link: "{{ route('warehousePrepickRequest.exportList') }}"
    })

    $(document).on('click', '.export-button', function(event) {
        event.preventDefault();
        let data = {};
        data.type = 'all';
        mergeSearchV2(data);
        window.location.href = $(this).attr('href') + "?" + $.param(data);
    })

    $(document).on('click', '.print-button', function(event) {
        event.preventDefault();
        let data = {};
        data.type = 'all';
        mergeSearchV2(data);
        window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
    })

</script>
@include('partials.confirm')
@endsection
