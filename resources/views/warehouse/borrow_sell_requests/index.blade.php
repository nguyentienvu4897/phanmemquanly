@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu xuất bán hàng mượn
@endsection

@section('content')
<div class="row" ng-controller="Warehouse">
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
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>

	app.controller('Warehouse', function ($scope, $http) {
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('borrowSellRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'code', title: "Mã phiếu"},
                {
                    data: 'type', orderable: false, title: "Loại",
                    render: function(data) {
                        return findType(BORROW_SELL_TYPES, data).name;
                    }
                },
                {data: 'contract_link', orderable: false, title: "Số hợp đồng"},
                {data: 'customer_name', orderable: false, title: "Khách hàng"},
                {data: 'status', title: "Trạng thái"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'approver', orderable: false, title: "Người duyệt"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
                {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
                {
                    data: 'export_type', search_type: "select", placeholder: "Loại",
                    column_data: BORROW_SELL_TYPES
                },
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data:  [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Không duyệt"}, {id: 12, name: "Đang quyết toán"}, {id: 13, name: "Đã quyết toán"}]
                },
                {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: '{{$type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của công ty')),
            is_manager: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của phòng ban')),
            create_link: "{{ route('borrowSellRequest.create') }}"
        }).datatable;
	})

</script>
@include('partials.confirm')
@endsection
