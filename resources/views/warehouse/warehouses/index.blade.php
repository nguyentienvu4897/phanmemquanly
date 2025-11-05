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
    Quản lý kho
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
                    url: '{!! route('warehouse.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã"},
                    {data: 'name', title: "Tên"},
                    // {data: 'type', title: "Loai", render: function(data) {
                    //         return findType(WAREHOUSE_TYPES, data).name}
                    // },
                    {data: 'stockers', title: "Thủ kho", orderable: false},
                    {data: 'company', title: "Công ty", orderable: false},
                    {data: 'status', title: "Trạng thái", orderable: false},
                    {data: 'updated_at', title: "Ngày cập nhật"},
                    {data: 'created_by', title: "Người cập nhật"},
                    {data: 'action', orderable: false, itle: "Hành động"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã"},
                    {data: 'name', search_type: "text", placeholder: "Tên"},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(App\Model\Warehouse\Warehouse::STATUSES)
                    },
                    {
                        data: 'stocker',
                        search_type: "select-ajax",
                        placeholder: "Thủ kho",
                        url: '{{ route("employee.searchEmployeeByKeyword") }}'
                    },
                    // {
                    //     data: 'accountant',
                    //     search_type: "select-ajax",
                    //     placeholder: "Kế toán kho",
                    //     url: '{{ route("employee.searchEmployeeByKeyword") }}'
                    // },
                    {
                        data: 'group', search_type: "select", placeholder: "Nhóm",
                        column_data: @json(\App\Model\Warehouse\WarehouseGroup::select(['id', 'name'])->get()),
                    },
                    {
                        data: 'company', search_type: "select", placeholder: "Công ty",
                        column_data: @json(\App\Model\Common\Company::select(['id', 'name'])->get()),
                    },
                ],
                create_link: "{{ route('warehouse.create') }}",
            }).datatable;
        })

    </script>
     @include('partials.confirm')
@endsection
