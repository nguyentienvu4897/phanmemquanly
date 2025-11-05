@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý phiếu báo hàng về
@endsection
@section('content')
    <div ng-controller="Order" ng-cloak>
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
	    app.controller('Order', function ($scope, $http) {
            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: "{!! route('inlandProductArrivedNotify.searchData') !!}",
                    data: function(d, context) {
                        DATATABLE.mergeSearch(d, context);
						d.type = 'warehouse';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã"},
                    {data: 'created_at', title: "Ngày tạo"},
					{data: 'created_by', title: "Người tạo"},
                    {data: 'contract', orderable: false, title: "Hợp đồng"},
                    {data: 'supplier', orderable: false, title: "Nhà cung cấp"},
                    {data: 'warehouse', orderable: false, title: "Kho"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'action', rorderable: false, title: "Hành động"},
                ],
				search_columns: [
					{data: 'code', search_type: 'text', placeholder: "Mã"},
					{data: 'contract', search_type: 'text', placeholder: "Hợp đồng"},
					{data: 'productName', search_type: 'text', placeholder: "Tên hàng"},
					{data: 'productCode', search_type: 'text', placeholder: "Mã hàng"},
					{
						data: 'supplier_id', search_type: 'select', placeholder: "Nhà cung cấp",
						column_data: @json(\App\Model\Sale\Supplier::getForSelect()),
					},
					{
						data: 'warehouse', search_type: 'select', placeholder: "Kho",
						column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect()),
					},
					{
						data: 'created_by', search_type: 'select', placeholder: "Người tạo",
						column_data: EMPLOYEES,
					},
					{
						data: 'status', search_type: 'select', placeholder: "Trạng thái",
						column_data: [{id: 1, name: 'Đã yêu cầu nhập hàng'}, {id: 2, name: 'Đã gửi'}]
					},
				]
            }).datatable;
        })
    </script>
    @include('partials.confirm')
@endsection
