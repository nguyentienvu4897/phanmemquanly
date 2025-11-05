@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý Invoice
@endsection
@section('content')
    <div ng-cloak>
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
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
		let datatable = new DATATABLE('table-list', {
			ajax: {
				url: '{!! route('invoice2.searchData') !!}',
				data: function (d, context) {
					DATATABLE.mergeSearch(d, context);
					d._type = "{{ $type }}";
				}
			},
			columns: [
				{data: 'DT_RowIndex', orderable: false, title: "STT"},
				{data: 'code', orderable: false, title: "Số Invoice"},
				{data: 'invoice_date', orderable: true, title: "Ngày Invoice"},
				{data: 'amount_invoice', title: "Tổng giá trị"},
				{data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
				{data: 'buy_contract2_code', title: "Số hợp đồng"},
				{data: 'created_by', title: "Người lập"},
				{data: 'created_at', title: "Ngày lập"},
				{data: 'status', title: "Trạng thái"},
				{data: 'action', orderable: false, title: "Hành động"}
			],
			search_columns: [
				{data: 'code', search_type: "text", placeholder: "Số Invoice"},
				{data: 'contract_code', search_type: "text", placeholder: "Hợp đồng"},
				{data: 'invoice_date_from', search_type: "date", placeholder: "Ngày Invoice từ ngày"},
				{data: 'invoice_date_to', search_type: "date", placeholder: "Ngày Invoice đến ngày"},
				{
					data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
					column_data: @json(\App\Model\Sale\Supplier::getForSelect())
				},
				{
					data: 'status', search_type: "select", placeholder: "Trạng thái",
					column_data: @json(\App\Model\Order\Invoice2::STATUSES)
				},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
			],
            search_by_info: '{{$type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem Invoice theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem Invoice theo công ty')),
            is_manager: @json(Auth::user()->can('Xem Invoice theo phòng ban')),
            create_link: "{{ route('invoice2.create') }}"
		}).datatable;
    </script>
    @include('partials.confirm')
@endsection
