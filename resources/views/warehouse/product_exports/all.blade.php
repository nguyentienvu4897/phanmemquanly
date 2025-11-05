@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách phiếu xuất hàng
@endsection

@section('content')
<div class="row" >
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

    new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('productExport.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Mã phiếu'},
            {
                data: 'type',
                title: 'Loại',
                render: function(data) {
                    return findType(ALL_EXPORT_TYPES, data)?.name;
                }
            },
            {data: 'warehouse_export', orderable: false, title: 'Phiếu Xuất kho'},
            {data: 'requester', orderable: false, title: 'Người đề nghị'},
            {data: 'product_export_requester', orderable: false, title: 'Người yêu cầu'},
            {data: 'contract', orderable: false, title: 'Số HĐ'},
            {data: 'customer', orderable: false, title: 'Khách hàng'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'created_by', orderable: false, title: 'Người lập'},
            {data: 'action', orderable: false, title: 'Hành động'},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'export_type', search_type: "select", placeholder: "Loại",
                column_data: ALL_EXPORT_TYPES
            },
            {data: 'warehouse_export', search_type: "text", placeholder: "Phiếu Xuất kho"},

            {data: 'requester', search_type: "select-ajax", placeholder: "Người đề nghị", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'product_export_requester', search_type: "select-ajax", placeholder: "Người yêu cầu", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'contract_code', search_type: "text", placeholder: "Số HĐ"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [{id: 1, name: "Đã hoàn thành"}, {id: 3, name: "Đang tạo"}]
            },

            {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {
                data: 'warehouse_id', search_type: "select", placeholder: "Chọn kho",
                column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
            },
            {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
        ],
        search_by_time: true,
        search_by_info: true,
        is_big_boss: @json(Auth::user()->can('Xem phiếu xuất hàng theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem phiếu xuất hàng theo công ty')),
        is_manager: @json(Auth::user()->can('Xem phiếu xuất hàng theo phòng ban')),
        create_link: '{{ route('productExport.create') }}'
    })

</script>
@include('partials.confirm')
@endsection
