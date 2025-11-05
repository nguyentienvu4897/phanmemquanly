@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách đủ điều kiện hạch toán hoa hồng tháng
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
                url: '{!! route('contract.listContractEligibleMonthlyAccountingData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'contractable_code', title: "Đơn hàng/Hợp đồng", orderable: false},
                {data: 'valid_date', title: "Ngày hiệu lực"},
                {data: 'product_export_code', title: "Phiếu xuất hàng", orderable: false},
                {data: 'customer_name', title: "Khách hàng", orderable: false},
                {data: 'amount_commission_condition', title: "Điều kiện hưởng HH tháng", orderable: false, class: "text-right"},
                {data: 'amount_paid', title: "Số tiền đã thanh toán", orderable: false, class: "text-right"},
                {data: 'monthly_commission_balance', title: "Số dư hoa hồng tháng", orderable: false, class: "text-right"},
                {data: 'employee_name', title: "NVKD", orderable: false},
                {data: 'department_id', title: "Phòng ban"}
            ],
            search_columns: [
                {data: 'contractable_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'product_export_code', search_type: "text", placeholder: "Số PXH"},
                {data: 'product_export_request_code', search_type: "text", placeholder: "Số PYCXH"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            ],
            search_by_info: true,
            is_big_boss: @json(Auth::user()->can('Xem danh sách theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem danh sách theo công ty')),
            is_manager: @json(Auth::user()->can('Xem danh sách theo phòng ban')),
            is_part: @json(Auth::user()->can('Xem danh sách theo bộ phận')),
            print_link: "{{ route('contract.printListContractEligibleMonthlyAccounting') }}",
            export_link: "{{ route('contract.exportListContractEligibleMonthlyAccounting') }}",
            create_link: "{{ route('monthlyCommissionAccountingRequest.create') }}",
            create_title: "Yêu cầu hạch toán"
        }).datatable;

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
@endsection
