@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
@if ($type == '1')
Danh sách luồng trong nước Tự do
@else
Danh sách luồng trong nước theo Hãng
@endif
@endsection
@section('content')
<div ng-cloak>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">

                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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
    let datatable = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('inlandOrderNotificationNew.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d._type = '{{ $_type }}';
                d.type = '{{ $type }}';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'notification', orderable: true, title: "Luồng mua"},
            {data: 'created_by', orderable: true, title: "Người tạo"},
            {data: 'created_at', orderable: true, title: "Ngày tạo"},
            {data: 'brand', orderable: true, title: "Thương hiệu"},
            {data: 'manufacture', orderable: true, title: "Hãng sản xuất"},
            {data: 'expired_date',orderable: false,  title: "Ngày hết hạn"},
            {data: 'request_count', orderable: false,  title: "SL phiếu yêu cầu"},
            {data: 'status', orderable: false, title: "Trạng thái"},
            {data: 'action', orderable: false, title: "Hành động"}
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Phiếu đặt hàng"},
            {data: 'order_created_by', search_type: "select-ajax", placeholder: "Người đặt hàng", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [{id: 4, name: "Tất cả"}, {id: 1, name: "Đã đóng"}, {id: 2, name: "Đang tổng hợp"}, {id: 5, name: "Đã hết hạn"}, {id: 3, name: "Khóa"}]
            },
            {
                data: 'brand', search_type: "select", placeholder: "Thương hiệu",
                column_data: @json(\App\Model\Product\Brand::getForSelect())
            },
            {
                data: 'manufacture', search_type: "select", placeholder: "Hãng sản xuất",
                column_data: @json(\App\Model\Product\Manufacture::getForSelect())
            },
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người kế hoạch mua hàng", url: '{{ route("employee.searchEmployeeByKeyword") }}'},

        ],
        search_by_info: '{{$_type}}' == 'all',
        search_by_time: true,
        is_big_boss: @json(Auth::user()->can('Xem luồng mua trong nước theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem luồng mua trong nước theo công ty')),
        is_manager: @json(Auth::user()->can('Xem luồng mua trong nước theo phòng ban')),
        create_link: '{{ route('inlandOrderNotificationNew.create') }}'+'?type='+'{{ $type }}'

    }).datatable;
</script>
@include('partials.confirm')
@endsection
