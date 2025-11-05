@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý tổng hợp giá vận chuyển đề xuất
@endsection
@section('content')
    <div ng-cloak>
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
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('DeliveryCostSummary.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'approve'
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'base_quotation', title: "Mẫu báo giá"},
                {data: 'note', orderable: false, title: "Ghi chú"},
                {data: 'approver_id', title: "Người duyệt"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'send_time', title: "Ngày gửi"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'note', search_type: "text", placeholder: "Ghi chú"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Common\DeliveryCostSummary::STATUSES),
                },
            ]
        })
    </script>
    @include('partials.confirm')
@endsection
