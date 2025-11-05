@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách phiếu nhập kho
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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
            url: '{!! route('warehouseImport.searchData') !!}',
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
                render: function(data) {
                    return findType(ALL_IMPORT_TYPES, data).name;
                },
                title: 'Loại'
            },
            {data: 'supplier', title: 'Nhà cung cấp'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'warehouse_import_request', orderable: false, title: 'Phiếu ĐNNK'},
            {data: 'requester', orderable: false, title: 'Người đề nghị'},
            {data: 'product_import_requester', orderable: false, title: 'Người yêu cầu'},
            {data: 'created_by', orderable: false, title: 'Người lập'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'step', orderable: false, title: 'Tiến trình'},
            {data: 'approver', orderable: false, title: 'Người duyệt'},
            {data: 'received_time', title: 'Ngày nhận'},
            {data: 'approved_time', title: 'Ngày duyệt'},
            {data: 'action', orderable: false, title: 'Hành động'}
        ],
        search_columns: [
            {
                data: 'warehouse_id',
                search_type: "select",
                placeholder: "Kho hàng",
                column_data: @json(\App\Model\Warehouse\Warehouse::getWarehousesByCurrentUser())
            },
            {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {data: 'import_type', search_type: "select", placeholder: "Loại", column_data: ALL_IMPORT_TYPES},
            {data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp", column_data: @json($supplier)},
            {data: 'warehouse_import_request', search_type: "text", placeholder: "Phiếu ĐNNK"},
            {data: 'requester', search_type: "select", placeholder: "Người đề nghị", column_data: EMPLOYEES},
            {data: 'product_import_requester', search_type: "select", placeholder: "Người yêu cầu", column_data: EMPLOYEES},
            {data: 'created_by', search_type: "select", placeholder: "Người lập", column_data: EMPLOYEES},
            {
                data: 'status',
                search_type: "select",
                placeholder: "Trạng thái",
                column_data: [
                    {id: 1, name: "Đã hạch toán"},
                    {id: 2, name: "Chờ duyệt"},
                    {id: 3, name: "Đang tạo"},
                    {id: 4, name: "Không duyệt"},
                    {id: 5, name: "Đã xuất lại"},
                    {id: 6, name: "Đã nhập lại"},
                    {id: 7, name: "Đang hạch toán"}
                ],
            },
            {data: 'approver', search_type: "select", placeholder: "Người duyệt", column_data: EMPLOYEES},
        ],
        search_by_time: true,
        search_by_info: true,
        is_big_boss: @json(Auth::user()->can('Xem phiếu nhập kho theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem phiếu nhập kho theo công ty')),
        is_manager: @json(Auth::user()->can('Xem phiếu nhập kho theo phòng ban')),
        create_link: '{{ route('warehouseImport.create') }}'
    })

</script>
@include('partials.confirm')
@endsection
