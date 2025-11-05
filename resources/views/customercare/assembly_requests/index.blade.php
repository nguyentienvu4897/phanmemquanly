@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu yêu cầu lắp đặt bàn giao
@endsection

@section('content')
    <div class="row" >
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
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>

        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('assemblyRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu'},
                {data: 'contract_code', title: 'Số hợp đồng'},
                {data: 'customer', orderable: false, title: 'Khách hàng'},
                {data: 'date_expected', orderable: false, title: 'Thời gian dự kiến'},
                {data: 'delivery_place', orderable: false, title: 'Địa chỉ lắp đặt'},
                {data: 'department_request', orderable: false, title: 'Phòng yêu cầu'},
                {data: 'created_by', orderable: false, title: 'Người yêu cầu'},
                {data: 'created_at', orderable: false, title: 'Ngày lập'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu yêu cầu"},
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\AssemblyRequest::STATUSES)
                },
            ],
            search_by_info: true,
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu yêu cầu lắp đặt bàn giao theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu yêu cầu lắp đặt bàn giao theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu yêu cầu lắp đặt bàn giao theo phòng ban')),
            create_link: '{{ route('assemblyRequest.create') }}',
            print_link: '{{ route('assemblyRequest.printList') }}',
            export_link: '{{ route('assemblyRequest.exportList') }}',
        })

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.location.href = $(this).attr('href') + "?" + $.param(data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })
    </script>
    @include('partials.confirm')
@endsection
