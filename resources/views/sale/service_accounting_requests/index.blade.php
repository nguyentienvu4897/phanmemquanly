@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách yêu cầu hạch toán làm dịch vụ
@endsection

@section('content')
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
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('serviceAccountingRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'code', title: "Mã phiếu"},
                {data: 'contractable', title: "Số đơn hàng/hợp đồng"},
                {data: 'created_by_contract', title: "Kinh doanh"},
                {data: 'customer', title: "Khách hàng"},
                {data: 'payed_cost', title: "Tổng thanh toán"},
                {data: 'created_by', title: "Người lập"},
                {data: 'approver_id', title: "Người duyệt"},
                {data: 'approved_at', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\ServiceAccountingRequest::STATUSES)
                },
                {
                    data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'request_by', search_type: "select", placeholder: "Người yêu cầu",
                    column_data: EMPLOYEES
                },

            ],
            search_by_time: true,
            search_by_info: '{{$type}}' === 'all',
            is_big_boss: @json(Auth::user()->can('Xem yêu cầu hạch toán làm dịch vụ của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem yêu cầu hạch toán làm dịch vụ của công ty')),
            is_manager: @json(Auth::user()->can('Xem yêu cầu hạch toán làm dịch vụ của phòng ban')),
            create_link: "{{ route('serviceAccountingRequest.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
