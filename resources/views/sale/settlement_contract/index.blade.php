@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách quyết toán hợp đồng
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
                url: '{!! route('settlementContract.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'contract_code', title: "Số hợp đồng"},
                {data: 'customer', title: "Khách hàng"},
                {data: 'commission_sale', title: "Doanh số tiêu chuẩn"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'date_accounting', title: "Ngày hạch toán"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'approver_id', title: "Người duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\SettlementContract::STATUSES)
                }
            ],
            search_by_info: "{{ $type }}" == 'all' || "{{ $type }}" == 'accounting',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem quyết toán hợp đồng theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem quyết toán hợp đồng theo công ty')),
            is_manager: @json(Auth::user()->can('Xem quyết toán hợp đồng theo phòng ban')),
            create_link: "{{ route('settlementContract.create') }}",
            export_link: "{{ route('settlementContract.exportList') }}"
        }).datatable;

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{ $type }}';
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" + $.param(data), '_blank').focus();
        })

    </script>
    @include('partials.confirm')
@endsection
