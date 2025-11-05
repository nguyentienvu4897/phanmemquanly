@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách phiếu hạch toán chuyến xe khác
@endsection

@section('content')
    <div class="row" ng-controller="DeliveryTripAccounting">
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
                url: '{!! route('other-delivery-trip-accounting.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số phiếu"},
                {data: 'delivery_trip_id', orderable: false, title: "Số chuyến xe"},
                {data: 'supplier_id', title: "Nhà cung cấp"},
                {data: 'delivery_recipe', title: "Cước vận chuyển theo CT"},
                {data: 'total_cost_transition', title: "Cước vận chuyển thực tế"},
                {data: 'created_by', title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {data: 'delivery_trip', search_type: "text", placeholder: "Số chuyến xe"},
                {data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp", column_data: @json(\App\Model\Sale\Supplier::getForSelect())},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_info: "{{ $type }}" === 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu hạch toán vận chuyển theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu hạch toán vận chuyển theo công ty')),
            create_link: "{{ route('other-delivery-trip-accounting.create') }}",
            print_link: "{{ route('other-delivery-trip-accounting.printList') }}",
            export_link: "{{ route('other-delivery-trip-accounting.exportList') }}"
        }).datatable;

        app.controller('DeliveryTripAccounting', function ($scope) {
        });


    </script>
    @include('partials.confirm')
@endsection
