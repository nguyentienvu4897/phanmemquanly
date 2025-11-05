@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách yêu cầu mua dịch vụ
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
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('buyServiceRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu'},
                {data: 'created_at', orderable: false, title: 'Ngày tạo'},
                {data: 'received_time', orderable: false, title: 'Ngày nhận đơn'},
                {data: 'approved_time', title: 'Ngày duyệt giá'},
                {data: 'created_by', orderable: false, title: 'Người yêu cầu'},
                {data: 'department', title: 'Phòng yêu cầu'},
                {data: 'approver', title: 'Người duyệt giá'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {data: 'cost_name', search_type: "text", placeholder: "Tên dịch vụ"},
                {
                    data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt giá",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
            ],
            search_by_info: '{{$type}}' == 'all',
			search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem yêu cầu mua dịch vụ - theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem yêu cầu mua dịch vụ - theo công ty')),
            is_manager: @json(Auth::user()->can('Xem yêu cầu mua dịch vụ - theo phòng ban')),
            create_link: "{{ route('buyServiceRequest.create') }}",
            print_link: "{{ route('buyServiceRequest.printList') }}",
            export_link: "{{ route('buyServiceRequest.exportList') }}",

        }).datatable;


        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {
                type: '{{$type}}'
            };
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {
                type: '{{$type}}'
            };
            mergeSearchV2(data);
            window.location.href = $(this).attr('href') + "?" + $.param(data);
        })

    </script>
    @include('partials.confirm')
@endsection
