@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh mục phiếu CSKH
@endsection

@section('content')
    <div class="row" >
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
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('customerCareBills.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'customer_id', title: 'Khách hàng'},
                {data: 'customer_care_type', title: 'Loại chăm sóc'},
                {data: 'customer_care_question_id', title: 'Bộ câu hỏi'},
                {data: 'customer_feedback', title: 'Phản hồi khách hàng'},
                {data: 'updated_by', title: 'Người sửa'},
                {data: 'updated_at', title: 'Ngày sửa'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {{--{data: 'code', search_type: "text", placeholder: "Mã phiếu"},--}}
                {{--{--}}
                {{--    data: 'status', search_type: "select", placeholder: "Trạng thái",--}}
                {{--    column_data: @json(\App\Model\Customers\BillAssign::STATUSES)--}}
                {{--},--}}
            ],
            create_link: "{{ route('customerCareBills.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
