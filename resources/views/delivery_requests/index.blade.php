@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách phiếu yêu cầu vận chuyển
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('delivery_requests.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', orderable: false, title: "Mã phiếu"},
                {data: 'contractable_link', orderable: false, title: "Số hợp đồng/đơn hàng"},
                {data: 'customer_name', orderable: true, title: "Khách hàng"},
                {data: 'created_at', orderable: false, title: "Ngày lập"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'approved_date', orderable: false, title: "Ngày duyệt"},
                {data: 'approved_by', orderable: false, title: "Người duyệt"},
                {data: 'status', orderable: false, title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Warehouse\DeliveryRequest::STATUSES)
                },
            ],
            search_by_info: '{{$_type}}' === 'all',
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu vận chuyển của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu vận chuyển của công ty')),
            is_manager: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu vận chuyển của phòng ban')),
            search_by_time: true,
            create_link: "{{ route('delivery_requests.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
