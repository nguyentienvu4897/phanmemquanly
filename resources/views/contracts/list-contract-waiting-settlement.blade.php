@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách chờ quyết toán hợp đồng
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
                url: '{!! route('contract.listContractWaitingSettlementData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'contractable_code', title: "Đơn hàng/Hợp đồng", orderable: false},
                {data: 'valid_date', title: "Ngày hiệu lực"},
                {data: 'customer_name', title: "Khách hàng", orderable: false},
                {data: 'employee_name', title: "NVKD", orderable: false},
                {data: 'department_id', title: "Phòng ban"},
                {data: 'action', orderable: false, title: "Hành động", class: "text-center"}
            ],
            search_columns: [
                {
                    data: 'employee', search_type: "select", placeholder: "Nhân viên",
                    column_data: EMPLOYEES
                },
                {data: 'contractable_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            ],
            search_by_info: true,
            is_big_boss: @json(Auth::user()->can('Xem danh sách theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem danh sách theo công ty')),
            is_manager: @json(Auth::user()->can('Xem danh sách theo phòng ban')),
            is_part: @json(Auth::user()->can('Xem danh sách theo bộ phận')),
            print_link: "{{ route('contract.printListContractWaitingSettlement') }}",
            export_link: "{{ route('contract.exportListContractWaitingSettlement') }}",
            option_link: "{{ route('contract.updateListContractWaitingSettlement') }}",
            option_title: "Cập nhật danh sách"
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

        $(document).on('click', '.option-btn', function(event) {
            event.preventDefault();
            $(this).prop( "disabled", true );
            $(this).find('span').append('<i class="fa fa-spin fa-spinner"></i>')
            const elm = this;
            $.ajax({
                type: 'PUT',
                url: $(this).attr('href'),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                    $(elm).find('.fa').remove();
                    $(elm).prop( "disabled", false );
                },
                error: function(e) {
                    toastr.error('Đã có lỗi xảy ra');
                }
            });
        })

    </script>
@endsection
