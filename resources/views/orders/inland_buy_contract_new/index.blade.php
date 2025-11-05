@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
@if ($type == 'rule_contract')
    Đơn hàng theo HĐNT
@elseif ($type == 'free' || $type == 1)
    Danh sách hợp đồng trong nước tự do
@elseif ($type == 'firm' || $type == 2)
    Danh sách hợp đồng trong nước theo hãng
@else
    Danh sách hợp đồng trong nước
@endif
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
        let type = "{{ $type }}";
        let is_big_boss = '';
        let is_boss = '';
        let is_manager = '';
        if (type == 'rule_contract') {
            is_big_boss = @json(Auth::user()->can('Xem đơn hàng nguyên tắc trong nước theo tổng công ty'));
            is_boss = @json(Auth::user()->can('Xem đơn hàng nguyên tắc trong nước theo công ty'));
            is_manager = @json(Auth::user()->can('Xem đơn hàng nguyên tắc trong nước theo phòng ban'));
        } else {
            is_big_boss = @json(Auth::user()->can('Xem hợp đồng mua hàng trong nước theo tổng công ty'));
            is_boss = @json(Auth::user()->can('Xem hợp đồng mua hàng trong nước theo công ty'));
            is_manager = @json(Auth::user()->can('Xem hợp đồng mua hàng trong nước theo phòng ban'));
        }
		let datatable = new DATATABLE('table-list', {
			ajax: {
				url: '{!! route('inlandBuyContractNew.searchData') !!}',
				data: function (d, context) {
					DATATABLE.mergeSearch(d, context);
					d.type = "{{ $type }}";
					d._type = "{{ $_type }}";
				}
			},
			columns: [
				{data: 'DT_RowIndex', orderable: false, title: "STT"},
                @if ($type == 'rule_contract')
                {data: 'code', title: "Số đơn hàng"},
                {data: 'rule_contract_code', title: "HĐNT"},
                {data: 'pi_number', title: "Số PI"},
                @else
                {data: 'code', title: "Số hợp đồng"},
                @endif
				{data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
				{data: 'payed_cost', title: "Tổng thanh toán"},
				{data: 'created_by', orderable: false, title: "Người lập"},
				{data: 'created_at', title: "Ngày lập"},
				{data: 'approver', title: "Người duyệt"},
				{data: 'approved_time', title: "Ngày duyệt"},
				{data: 'status', title: "Trạng thái"},
				{data: 'action', orderable: false, title: "Hành động"}
			],
			search_columns: [
				{data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                {
					data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
					column_data: @json(\App\Model\Sale\Supplier::getForSelect())
				},
				{data: 'product', search_type: "text", placeholder: "Hàng hóa"},
                {
					data: 'status', search_type: "select", placeholder: "Trạng thái",
					column_data: @json(\App\Model\Order\InlandBuyContractNew::STATUSES)
				},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
				{data: 'pi_number', search_type: "text", placeholder: "Số PI"},
				{data: 'order_code', search_type: "text", placeholder: "Yêu cầu đặt hàng"},
			],
            search_by_info: '{{$_type}}' == 'all',
			search_by_time: true,
            is_big_boss: is_big_boss,
            is_boss: is_boss,
            is_manager: is_manager,
            // create_link: "{{ route('buyContract2.create') }}"
		}).datatable;
    </script>
    @include('partials.confirm')
@endsection
