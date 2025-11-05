@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh mục Hợp đồng bán đầu kỳ
@endsection

@section('content')
    <div ng-controller="openingContracts" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            <a href="{{ route('openingContracts.create') }}" class="btn btn-info">
                                <i class="fa fa-plus"></i> Thêm mới
                            </a>
                        </div>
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
        var table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('openingContracts.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số hợp đồng"},
                {data: 'sign_day', title: "Ngày ký"},
                {data: 'customer_id', title: "Khách hàng"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'updated_by', title: "Người cập nhật"},
                {data: 'updated_at', title: "Ngày cập nhật"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: '{{ $type }}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem hợp đồng bán đầu kỳ theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem hợp đồng bán đầu kỳ theo công ty')),
            is_manager: @json(Auth::user()->can('Xem hợp đồng bán đầu kỳ theo phòng ban')),
        }).datatable;
        app.controller('openingContracts', function ($scope, $http) {

        });
    </script>
    @include('partials.confirm')
@endsection
