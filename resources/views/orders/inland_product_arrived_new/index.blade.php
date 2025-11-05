@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Phiếu báo hàng về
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
				url: '{!! route('inlandProductArrivedNew.searchData') !!}',
				data: function (d, context) {
					DATATABLE.mergeSearch(d, context);
					d.type = "{{ $type }}";
					d._type = "{{ $_type }}";
				}
			},
			columns: [
				{data: 'DT_RowIndex', orderable: false, title: "STT"},
				{data: 'code', orderable: false, title: "Số Phiếu"},
				{data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
				{data: 'expected_time', orderable: true, title: "Dự kiến về kho"},
				{data: 'inland_buy_contract_new_code', title: "Số hợp đồng"},
				{data: 'created_by', title: "Người lập"},
				{data: 'created_at', title: "Ngày lập"},
				{data: 'status', title: "Trạng thái"},
				{data: 'action', orderable: false, title: "Hành động"}
			],
			search_columns: [
				{data: 'code', search_type: "text", placeholder: "Số phiếu báo hàng về"},
				{data: 'contract_code', search_type: "text", placeholder: "Hợp đồng"},
				{data: 'expected_time_from', search_type: "date", placeholder: "Ngày dự kiến về kho từ ngày"},
				{data: 'expected_time_to', search_type: "date", placeholder: "Ngày dự kiến về kho đến ngày"},
				{
					data: 'status', search_type: "select", placeholder: "Trạng thái",
					column_data: @json(\App\Model\Order\InlandProductArrivedNew::STATUSES)
				},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
			],
            search_by_info: '{{$_type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem phiếu báo hàng về mua trong nước theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu báo hàng về mua trong nước theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu báo hàng về mua trong nước theo phòng ban')),
            create_link: "{{ route('inlandProductArrivedNew.create') }}"+'?type='+'{{ $type }}'
		}).datatable;
    </script>
    @include('partials.confirm')
@endsection
