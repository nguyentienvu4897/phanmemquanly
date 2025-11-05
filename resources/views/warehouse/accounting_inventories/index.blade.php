@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Kiểm kho kế toán
@endsection


@section('content')
    <div class="row" ng-controller="Warehouses">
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script>
        app.controller('Warehouses', function($scope, $http, $location) {
            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('accountingInventory.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số phiếu"},
                    {data: 'created_by', title: "Người lập"},
                    {data: 'inventory_date', title: "Ngày kiểm kê", orderable: false},
                    {data: 'warehouse', title: "Kho vật lý"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'action', orderable: false, itle: "Hành động"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã"},
                    {data: 'name', search_type: "text", placeholder: "Tên"},
                ],
                create_link: "{{ route('accountingInventory.create') }}",
            }).datatable;
        })

    </script>
@endsection
