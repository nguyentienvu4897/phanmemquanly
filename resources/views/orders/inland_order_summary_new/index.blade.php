@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
@if ($_type == 'all')
@if ($type == 'firm' || $type == 2)
Tổng hợp đơn hỏi hàng - PO trong nước theo hãng
@else
Tổng hợp đơn hỏi hàng - PO trong nước tự do
@endif
@else
@if ($type == 'firm' || $type == 2)
Quản lý đơn hỏi hàng - PO trong nước theo hãng
@else
Quản lý đơn hỏi hàng - PO trong nước tự do
@endif
@endif
@endsection
@section('content')
    <div ng-controller="Order">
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

        @include('orders.inland_order_summary_new.supplierQuotationModal')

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
                url: '{!! route('inlandOrderSummaryNew.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = "{{ $_type }}";
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số đơn"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'brand', orderable: false, title: "Thương hiệu"},
                {data: 'manufacture', orderable: false, title: "Hãng sản xuất"},
                {data: 'created_by', title: "Người tạo"},
                @if($_type == 'index' || $type == 'department' || $_type == 'all')
                {data: 'approved_time', orderable: false, title: "Ngày duyệt"},
                {data: 'approver', orderable: false, title: "Người duyệt"},
                @endif

                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'product', search_type: "text", placeholder: "Tên hoặc mã hàng"},
                {data: 'request_code', search_type: "text", placeholder: "Số phiếu yêu cầu"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {
                    data: 'requester', search_type: "select", placeholder: "Người yêu cầu",
                    column_data: EMPLOYEES
                },
                {
                    data: 'brand', search_type: "select", placeholder: "Thương hiệu",
                    column_data: @json(App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'manufacture', search_type: "select", placeholder: "Hãng sản xuất",
                    column_data: @json(App\Model\Product\Manufacture::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Order\OrderSummary2::STATUSES)
                },
                @if($_type == 'index' || $_type == 'department'|| $_type == 'all')
                {
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                }
                @endif
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo công ty')),
            is_manager: @json(Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo phòng ban')),
        })

        @include('orders.inland_order_summary_new.supplierQuotationModalJs')

    </script>
    @include('partials.confirm')
@endsection
