@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu điều chuyển kho
@endsection

@section('content')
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

@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>

        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('warehouseTransfer.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'index';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã phiếu'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'warehouse_export_request', orderable: false, title: 'Phiếu ĐNXK'},
                {data: 'from_warehouse', orderable: false, title: 'Kho xuất'},
                {data: 'to_warehouse', orderable: false, title: 'Kho nhập'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'approver', orderable: false, title: 'Người duyệt'},
                {data: 'approved_time', title: 'Ngày duyệt'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'from_warehouse', search_type: "select", placeholder: "Kho xuất",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {
                    data: 'to_warehouse', search_type: "select", placeholder: "Kho nhập",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}]
                },
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            ],
            search_by_info: false,
            search_by_time: true,
        })

    </script>
    @include('partials.confirm')
@endsection
