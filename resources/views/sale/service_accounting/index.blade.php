@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Danh sách hạch toán dịch vụ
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
                url: '{!! route('serviceAccounting.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'code', title: "Mã"},
                {data: 'contractable', title: "Số hợp đồng", orderable: false},
                {data: 'customer', title: "Khách hàng", orderable: false},
                {data: 'payed_cost', title: "Tổng thanh toán"},
                {data: 'created_by', title: "Người lập"},
                {data: 'approved_at', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\ServiceAccounting::STATUSES)
                },
                {
                    data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'customer',
                    search_type: "select-ajax",
                    placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {data: 'cost', search_type: "select", placeholder: "Dịch vụ", column_data: @json(\App\Model\Accounting\Cost::getForSelect())},
                {data: 'money_from', search_type: "currency", placeholder: "Số tiền từ"},
                {data: 'money_to', search_type: "currency", placeholder: "Số tiền đến"},
            ],
            search_by_time: true,
            search_by_info: '{{$type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem hạch toán dịch vụ theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem hạch toán dịch vụ theo công ty')),
            is_manager: @json(Auth::user()->can('Xem hạch toán dịch vụ theo phòng ban')),
            create_link: "{{ route('serviceAccounting.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
