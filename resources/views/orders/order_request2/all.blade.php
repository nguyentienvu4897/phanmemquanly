@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý yêu cầu đặt hàng nhập khẩu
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('orderRequest2.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã yêu cầu'},
                {data: 'brand', orderable: false, title: 'Thương hiệu'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'notification', title: 'Luồng mua'},
                {data: 'approver', title: 'Người nhận'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hàn động'}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã yêu cầu"},
                {
                    data: 'brand', search_type: "select", placeholder: "Thương nhận",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã duyệt'}, {id: 2, name: 'Chờ ĐDH duyệt'}, {id: 3, name: 'Đang tạo'}, {id: 6, name: 'Chờ TP duyệt'}, {id: 0, name: 'Đã hủy'}]
                },
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            ],
            search_by_info: true,
            search_by_time: true,
            create_link: '{{ route('orderRequest2.create') }}'
        })
    </script>
    @include('partials.confirm')
@endsection
