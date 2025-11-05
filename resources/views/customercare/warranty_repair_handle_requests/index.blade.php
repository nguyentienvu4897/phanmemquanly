@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu xử lý yêu cầu
@endsection

@section('content')
    <div class="row" ng-controller="WRhandle">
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
        app.controller('WRhandle', function ($scope, $http) {
            $scope.search = {};

            new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('warrantyRepairHandleRequest.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = '{{ $type }}';
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'code', title: 'Số phiếu xử lí'},
                    {data: 'request_code', title: 'Số phiếu yêu cầu'},
                    {data: 'customer_name', orderable: false, title: 'Khách hàng'},
                    {data: 'products', orderable: false, title: 'Tên thiết bị liên quan'},
                    {data: 'requester', orderable: false, title: 'Người yêu cầu'},
                    {data: 'request_received_time', orderable: false, title: 'Ngày nhận yêu cầu'},
                    {data: 'created_by', orderable: false, title: 'Người xử lý'},
                    {data: 'approved_time', title: 'Ngày xử lý'},
                    {data: 'status', title: 'Trạng thái'},
                    {data: 'action', orderable: false, title: 'Hành động'},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                    {data: 'request_code', search_type: "text", placeholder: "Phiếu yêu cầu"},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(\App\Model\Customers\WarrantyRepairHandleRequest::STATUSES)
                    },
                    {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                    {data: 'model_name', search_type: "text", placeholder: "Model"},
                    {
                        data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                        url: '{{ route("customers.searchCustomerByKeywords") }}'
                    },
                ],
                search_by_time: true,
                search_by_info: "{{ $type }}" == 'all',
                is_big_boss: @json(Auth::user()->can('Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty')),
                is_manager: @json(Auth::user()->can('Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban')),
                print_link_with_params: true,
                export_link_with_params: true,
                // create_link: '{{ route('warrantyRepairRequest.create') }}'
            })

            $(document).on('click', '.print-button2', function(event) {
                let url = "{{ route('warrantyRepairHandleRequest.printList')}}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{ route('warrantyRepairHandleRequest.exportList')}}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

        })
    </script>
    @include('partials.confirm')
@endsection
