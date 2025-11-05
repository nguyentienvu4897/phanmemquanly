@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection
@section('title')
    Quản lý yêu cầu chuyển hàng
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
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('productTransferRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã yêu cầu'},
                {data: 'created_by', title: 'Người tạo'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'approver', orderable: false, title: 'Người tiếp nhận'},
                {data: 'approved_time', title: 'Ngày tiếp nhận'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã yêu cầu"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approver', search_type: "select", placeholder: "Người tiếp nhận",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Warehouse\ProductTransferRequest::STATUSES)
                },
            ],
            search_by_time: true,
            search_by_info: true,
            is_big_boss: @json(Auth::user()->can('Xem yêu cầu chuyển hàng theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem yêu cầu chuyển hàng theo công ty')),
            is_manager: @json(Auth::user()->can('Xem yêu cầu chuyển hàng theo phòng ban')),
            create_link: "{{ route('productTransferRequest.create') }}",
        })
    </script>
    @include('partials.confirm')
@endsection
