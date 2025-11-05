@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu báo có
@endsection

@section('content')
<div ng-cloak>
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
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('bill_income_report.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false ,title: "Mã phiếu"},
                {data: 'type',orderable: false ,title: "Loại thu"},
                {data: 'total_amount',orderable: true ,title: "Tổng PS"},
                {data: 'exchange_rate',orderable: false ,title: "Tỷ giá"},
                {data: 'total_amount_exchange',orderable: true ,title: "Tổng PS VND"},
                {data: 'note', orderable: false ,title: "Diễn giải"},
                {data: 'customer',orderable: false ,title: "Khách hàng"},
                {data: 'created_at', orderable: false ,title: "Ngày lập"},
                {data: 'date_accounting', orderable: false ,title: "Ngày hạch toán"},
                {data: 'created_by', orderable: false ,title: "Người lập"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'type', search_type: 'text', placeholder: "Loại thu"},
                {data: 'date_accounting_from', search_type: 'date', placeholder: "Hạch toán từ"},
                {data: 'date_accounting_to', search_type: 'date', placeholder: "Hạch toán đến"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\BillIncomeReport::STATUSES)
                },
                {
                    data: 'bank_id', search_type: 'select', placeholder: "Ngân hàng",
                    column_data: @json(\App\Model\Accounting\Bank::get_for_select())
                },
                {
                    data: 'account_number', search_type: 'text', placeholder: "Tài khoản ngân hàng",
                },
                {
                    data: 'customer_name', search_type: 'text', placeholder: "Khách hàng",
                },
                {
                    data: 'note', search_type: 'text', placeholder: "Ghi chú",
                },
                // {
                //     data: 'adjusted', search_type: 'select', placeholder: "Lọc phiếu",
                //     column_data: [
                //         {'id' : 1, 'name' : 'Đã điều chỉnh hết công nợ'},
                //         {'id' : 2, 'name' : 'Chưa điều chỉnh hết công nợ'}
                //     ]
                // },
            ],
            search_by_time: true,
            search_by_info: '{{$_type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu báo có của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu báo có của công ty')),
            @if(\Auth::user()->can('Quản lý phiếu báo có'))
            create_link:  "{{ route('bill_income_report.create') }}"
            @endif
        }).datatable;

</script>
@include('partials.confirm')
@endsection
