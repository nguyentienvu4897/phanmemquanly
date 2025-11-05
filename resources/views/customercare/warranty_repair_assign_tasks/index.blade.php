@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu giao việc
@endsection

@section('content')
<div ng-controller="WrAssignTask" ng-cloak>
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
</div>

@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        app.controller('WrAssignTask', function ($scope, $http) {
            $scope.search = {};
            new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('WrAssignTasks.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = '{{ $type }}';
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'code', title: 'Số phiếu giao việc'},
                    {data: 'wr_service_contract_code', title: 'Số hợp đồng'},
                    {data: 'request_code', title: 'Số phiếu yêu cầu'},
                    {data: 'customer', orderable: false, title: 'Khách hàng'},
                    {data: 'requester', orderable: false, title: 'Người yêu cầu'},
                    {data: 'created_by', orderable: false, title: 'Người lập'},
                    {data: 'executor', orderable: false, title: 'Người thực hiện'},
                    {data: 'expected_time', title: 'Thời gian dự kiến'},
                    {data: 'sum_amount_rate_effort', title: 'Tổng công định mức'},
                    {data: 'status', title: 'Trạng thái'},
                    {data: 'action', orderable: false, title: 'Hành động'},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số phiếu giao việc"},
                    {data: 'wr_service_contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'request_code', search_type: "text", placeholder: "Số phiếu yêu cầu"},
                    {
                        data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                        url: '{{ route("customers.searchCustomerByKeywords") }}'
                    },
                    {data: 'requester_id', search_type: "select-ajax", placeholder: "Người yêu cầu", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(\App\Model\Customers\WrAssignTask::STATUSES)
                    },
                    {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {data: 'executor', search_type: "select-ajax", placeholder: "Người thực hiện", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {
                        data: 'expected_start_time', search_type: "date", placeholder: "Thời gian dự kiến từ ngày"
                    },
                    {
                        data: 'expected_end_time', search_type: "date", placeholder: "Thời gian dự kiến đến ngày"
                    },
                ],
                search_by_info: "{{ $type }}" == 'all',
                is_big_boss: @json(Auth::user()->can('Xem phiếu giao việc theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem phiếu giao việc theo công ty')),
                is_manager: @json(Auth::user()->can('Xem phiếu giao việc theo phòng ban')),
                // search_by_time: true,
                // create_link: '{{ route('warrantyRepairRequest.create') }}'
                print_link: "{{ route('WrAssignTasks.printList') }}",
                export_link: "{{ route('WrAssignTasks.exportList') }}",
            });
            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })
        });

    </script>
    @include('partials.confirm')
@endsection
