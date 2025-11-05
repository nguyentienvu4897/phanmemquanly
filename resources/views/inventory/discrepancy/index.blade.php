@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu xử lý hàng thiếu nhập kho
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
            url: '{!! route('inventory.discrepancy.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Số phiếu'},
            {data: 'created_at', title: 'Ngày lập'},
			{data: 'warehouse_import_code', title: 'Phiếu nhập kho'},
			{data: 'product_import_request_code', title: 'Yêu cầu nhập'},
			{data: 'supplier', title: 'Nhà cung cấp'},
			{data: 'inland_buy_contract_new_code', title: 'Số hợp đồng'},
            {data: 'invoice2_code', title: 'Invoice'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'accounting', title: 'Hạch toán bổ sung'},
            {data: 'action', orderable: false, title: 'Hành động'}
        ],
        search_columns: [
			{data: 'warehouse_import_code', search_type: "text", placeholder: "Phiếu nhập kho"},
			{data: 'code', search_type: "text", placeholder: "Số phiếu"},
			{data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp", column_data: @json($supplier)},
			{data: 'inland_buy_contract_new_code', search_type: "text", placeholder: "Hợp đồng"},
			{data: 'product_import_request_code', search_type: "text", placeholder: "Yêu cầu nhập"},
            {data: 'invoice2_code', search_type: "text", placeholder: "Invoice"},
            {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
			{
				data: 'status', search_type: 'select', placeholder: "Trạng thái",
				column_data: @json(App\Model\Warehouse\InventoryDiscrepancyHandlingImport::STATUSES)
			},
            {
				data: 'accounting', search_type: 'select', placeholder: "Hạch toán bổ sung",
				column_data: @json(App\Model\Warehouse\InventoryDiscrepancyHandlingImport::ACCOUNTING)
			},
        ],
        search_by_time: true,
        create_link: '{{ route('inventory.discrepancy.create') }}'
    })

</script>
@include('partials.confirm')
@endsection
