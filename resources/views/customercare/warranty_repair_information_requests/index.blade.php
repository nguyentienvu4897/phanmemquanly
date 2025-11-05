@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    @if ($permission == 'waiting_create_quotation')
    Danh sách phiếu cung cấp thông tin làm báo giá
    @else
    Danh sách phiếu cung cấp thông tin
    @endif
@endsection

@section('content')
    <div class="row" ng-controller="WRinfomation">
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

        app.controller('WRinfomation', function ($scope, $http) {
            $scope.search = {};

            new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('warrantyRepairInformationRequest.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.permission = '{{ $permission }}';
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'code', title: 'Số phiếu cung cấp thông tin'},
                    {data: 'wr_handle_request_code', orderable: false, title: 'Số phiếu xử lí'},
                    {data: 'customer', orderable: false, title: 'Khách hàng'},
                    {data: 'requester', orderable: false, title: 'Người yêu cầu'},
                    {data: 'request_received_time', orderable: false, title: 'Ngày nhận yêu cầu'},
                    {data: 'created_by', title: 'Người lập phiếu'},
                    {data: 'created_at', title: 'Ngày lập phiếu'},
                    {data: 'status', title: 'Trạng thái'},
                    {data: 'status_warranty', title: 'Trạng thái bảo hành'},
                    {data: 'action', orderable: false, title: 'Hành động'},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu cung cấp thông tin"},
                    {data: 'wr_handle_request_code', search_type: "text", placeholder: "Mã phiếu xử lí"},
                    {
                        data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                        url: '{{ route("customers.searchCustomerByKeywords") }}'
                    },
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(\App\Model\Customers\WrServiceQuotation::STATUSES)
                    },
                    {
                        data: 'requester_id', search_type: "select", placeholder: "Người yêu cầu",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'employee_id', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },

                ],
                search_by_time: true,
                search_by_info: "{{ $permission }}" == 'all',
                is_big_boss: @json(Auth::user()->can('Xem phiếu cung cấp thông tin theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem phiếu cung cấp thông tin theo công ty')),
                is_manager: @json(Auth::user()->can('Xem phiếu cung cấp thông tin theo phòng ban')),
                print_link_with_params: true,
                export_link_with_params: true,
                // create_link: '{{ route('warrantyRepairRequest.create') }}'
            })

            $(document).on('click', '.print-button2', function(event) {
                let url = "{{ route('warrantyRepairInformationRequest.printList')}}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{ route('warrantyRepairInformationRequest.exportList')}}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })
        })

    </script>
    @include('partials.confirm')
@endsection
