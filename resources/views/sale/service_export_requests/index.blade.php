@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách yêu cầu làm dịch vụ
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
    @include('sale.service_export_requests.completeRequest')
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('serviceExportRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'code', title: "Mã"},
                {data: 'contractable', title: "Số hợp đồng"},
                {data: 'cost_before_vat', title: "Tổng thanh toán"},
                {data: 'customer', title: "Khách hàng"},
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
                    column_data: @json(\App\Model\Sale\ServiceExportRequest::STATUSES)
                },
                {
                    data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: '{{$type}}' === 'all',
            is_big_boss: @json(Auth::user()->can('Xem yêu cầu làm dịch vụ của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem yêu cầu làm dịch vụ của công ty')),
            is_manager: @json(Auth::user()->can('Xem yêu cầu làm dịch vụ của bộ phận')),
            create_link: "{{ route('serviceExportRequest.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
