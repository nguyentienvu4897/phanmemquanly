@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách biên bản bàn giao nghiệm thu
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
                url: '{!! route('handoverAcceptanceRecord.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số BBBG"},
                {data: 'date', title: "Ngày BGNT"},
                {data: 'contractable',orderable: false, title: "Số hợp đồng"},
                {data: 'customer', title: "Khách hàng"},
                {data: 'employee_name', title: "NVKD"},
                {data: 'technical_staff_name', title: "NV kỹ thuật"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số BBBG"},
                {data: 'date', search_type: "date", placeholder: "Ngày BGNT"},
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'technical_staff_id', search_type: "select", placeholder: "NV kỹ thuật",
                    column_data: EMPLOYEES
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\HandoverAcceptanceRecord::STATUSES)
                }
            ],
            search_by_info: "{{ $type }}" == 'all',
            is_big_boss: @json(Auth::user()->can('Xem biên bản bàn giao nghiệm thu theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem biên bản bàn giao nghiệm thu theo công ty')),
            is_manager: @json(Auth::user()->can('Xem biên bản bàn giao nghiệm thu theo phòng ban')),
            search_by_time: true,
            @if(Auth::user()->can('Tạo biên bản bàn giao nghiệm thu'))
            create_link: "{{ route('handoverAcceptanceRecord.create') }}"
            @endif
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
