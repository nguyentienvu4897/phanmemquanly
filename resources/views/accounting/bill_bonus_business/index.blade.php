@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu tính thưởng kết quả kinh doanh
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
                url: '{!! route('bill_bonus_business.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'accounting_date',orderable: false ,title: "Ngày hạch toán"},
                {data: 'code',orderable: false ,title: "Số phiếu"},
                {data: 'accounting_obj_name', orderable: false ,title: "Đối tượng hạch toán"},
                {data: 'total_bonus', orderable: false ,title: "Số tiền"},
                {data: 'created_by', orderable: false,title: "Người lập"},
                // {data: 'created_at', orderable: false,title: "Ngày lập"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {data: 'contract_code', search_type: "text", placeholder: "Hợp đồng"},
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'accounting_obj_id', search_type: "select", placeholder: "Đối tượng hạch toán",
                    column_data: @json(\App\Model\Accounting\BillBonusBusiness::getTypeObjects())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Accounting\BillBonusBusiness::STATUSES)
                },


            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu tính thưởng kinh doanh theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu tính thưởng kinh doanh theo công ty')),
            create_link: "{{ auth()->user()->can('Kế toán') ? route('bill_bonus_business.create')  : false }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
