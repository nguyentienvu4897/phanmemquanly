@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý HDNT đặt hàng trong nước
@endsection
@section('content')
    <div ng-cloak>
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
                url: '{!! route('ruleInlandBuyContract.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số hợp đồng, phụ lục"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'approver', orderable: false, title: "Người duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'summaries', orderable: false, title: "Đơn hàng"},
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
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect()),
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã duyệt'}, {id: 2, name: 'Chờ duyệt'}, {id: 3, name: 'Đang tạo'}, {id: 0, name: 'Đã hủy'}]
                },
            ],
            search_by_info: '{{$type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem hợp đồng nguyên tắc mua hàng theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem hợp đồng nguyên tắc mua hàng theo công ty')),
            is_manager: @json(Auth::user()->can('Xem hợp đồng nguyên tắc mua hàng theo phòng ban')),
            create_link: "{{ route('ruleInlandBuyContract.create') }}"
        })
    </script>
    @include('partials.confirm')
@endsection
