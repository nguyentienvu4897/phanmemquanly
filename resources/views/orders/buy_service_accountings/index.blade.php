@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách hạch toán mua dịch vụ
@endsection

@section('content')
    <div class="row" ng-controller="BuyServiceRequest">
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
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('buyServiceAccounting.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu'},
                {data: 'type', orderable: false, title: 'Loại yêu cầu'},
                {data: 'buy_service_accounting_request_code', orderable: false, title: 'Phiếu yêu cầu'},
                {data: 'buy_service_contract_code', orderable: false, title: 'Số hợp đồng'},
                {data: 'supplier', orderable: false, title: 'Nhà cung cấp'},
                {data: 'payed_cost', title: 'Tổng thanh toán'},
                {data: 'created_by', title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'date_accounting', title: 'Ngày hạch toán'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'buy_service_contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'cost_name', search_type: "text", placeholder: "Tên dịch vụ"},
                {data: 'supplier', search_type: "text", placeholder: "Nhà cung cấp"},
                // {
                //     data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt",
                //     url: '{{ route("employee.searchEmployeeByKeyword") }}'
                // },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\BuyServiceAccountingRequest::STATUSES)
                },
                {
                    data: '_type', search_type: 'select', placeholder: "Loại yêu cầu",
                    column_data: @json(\App\Model\Sale\BuyServiceAccountingRequest::TYPES)
                },
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {data: 'buy_service_accounting_request_code', search_type: "text", placeholder: "Phiếu yêu cầu"},

            ],
            search_by_info: '{{$type}}' == 'all',
			search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem hạch toán mua dịch vụ - theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem hạch toán mua dịch vụ - theo công ty')),
            create_link: "{{ route('buyServiceAccounting.create') }}",
            print_link: "{{ route('buyServiceAccounting.printList') }}",
            export_link: "{{ route('buyServiceAccounting.exportList') }}",
        }).datatable;

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{$type}}';
            mergeSearchV2(data);
            window.location.href = $(this).attr('href') + "?" + $.param(data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{$type}}';
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })


    </script>
    @include('partials.confirm')
@endsection
