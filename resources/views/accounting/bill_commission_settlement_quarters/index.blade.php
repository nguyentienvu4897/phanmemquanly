@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách quyết toán thưởng năng suất quý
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
                url: '{!! route('bill_commission_settlement_quarters.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'date_accounting',orderable: false ,title: "Ngày hạch toán"},
                {data: 'code',orderable: false ,title: "Mã phiếu"},
                {data: 'department_name', orderable: false ,title: "Phòng ban"},
                {data: 'date_range', orderable: false ,title: "Thời gian"},
                {data: 'sum_commission_employee', orderable: false ,title: "Tổng Thưởng năng suất"},
                {data: 'sum_commission_bonus_employee', orderable: false ,title: "Hoa hồng thưởng thêm"},
                {data: 'created_by', orderable: false,title: "Người lập"},
                {data: 'created_at', orderable: false,title: "Ngày lập"},
                {data: 'approved_by', orderable: false,title: "Người duyệt"},
                {data: 'approved_at', orderable: false,title: "Ngày duyệt"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approved_by', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'target', search_type: "select", placeholder: "Chọn chỉ tiêu tìm kiếm",
                    column_data: [
                        {id: 1, name: 'Tổng Thưởng năng suất'},
                        {id: 2, name: 'Hoa hồng thưởng thêm'},
                    ]
                },
                {data: 'money_from', search_type: "currency", placeholder: "Số tiền từ"},
                {data: 'money_to', search_type: "currency", placeholder: "Số tiền đến"},
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Accounting\BillCommissionSettlementQuarter::STATUSES)
                },
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả quyết toán hoa hồng quý của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả quyết toán hoa hồng quý của công ty')),
            is_manager: @json(Auth::user()->can('Xem tất cả quyết toán hoa hồng quý của phòng ban')),
            create_link: "{{ route('bill_commission_settlement_quarters.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
