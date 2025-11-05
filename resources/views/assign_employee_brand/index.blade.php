@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    DANH SÁCH PHIẾU PHÂN CÔNG NGƯỜI PHỤ TRÁCH HÃNG SẢN XUẤT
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
                url: '{!! route('assign.employee.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số phiếu"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'approved_by', title: "Người duyệt"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Assign\AssignEmployeeBallot::STATUSES)
                },
                {
                    data: 'brands', search_type: "select-multiple", placeholder: "Thương hiệu",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'manufactures', search_type: "select-multiple", placeholder: "Hãng sản xuất",
                    column_data: @json(\App\Model\Product\Manufacture::getForSelect()),
                },
                {data: 'buy_employee_id', search_type: "select-ajax", placeholder: "Người mua hàng", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'brand_employee_id', search_type: "select-ajax", placeholder: "Đại diện hãng", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: '{{$type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem phiếu phân công nhân viên phụ trách theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu phân công nhân viên phụ trách theo công ty')),
            create_link: "{{ route('assign.employee.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
