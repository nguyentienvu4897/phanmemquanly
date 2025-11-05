@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu yêu cầu hạch toán bổ sung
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
                url: '{!! route('additionAccountingRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false ,title: "Số phiếu"},
                {data: 'type',orderable: false ,title: "Loại yêu cầu"},
                {data: 'object',orderable: false ,title: "KH/NCC"},
                {data: 'money',orderable: false ,title: "Số tiền"},
                {data: 'note',orderable: false ,title: "Diễn giải"},
                {data: 'created_by',orderable: false ,title: "Người lập"},
                {data: 'send_date',orderable: false ,title: "Ngày gửi"},
                {data: 'approver',orderable: false ,title: "Người duyệt"},
                {data: 'approved_time', orderable: false,title: "Ngày duyệt"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'firm_waranty_confirm_code', search_type: "text", placeholder: "Phiếu xác nhận BH"},
                {
                    data: 'type_request', search_type: 'select', placeholder: "Loại yêu cầu",
                    column_data: @json(\App\Model\IncomeExpenditure\AdditionAccountingRequest::type_for_select())
                },
                {data: 'object_id', search_type: "select-ajax", placeholder: "KH/NCC", url: '{{ route("customers.searchCustomerByKeywords") }}?all=1'},
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\AdditionAccountingRequest::STATUSES)
                },
                {data: 'note', search_type: "text", placeholder: "Diễn giải"},
                {
                    data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                }
            ],
            search_by_info: '{{$type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu yêu cầu hạch toán bổ sung - tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu yêu cầu hạch toán bổ sung - công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu yêu cầu hạch toán bổ sung - phòng ban')),
            create_link: "{{ route('additionAccountingRequest.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
