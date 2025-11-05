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
    <div ng-controller="Warehouse" ng-cloak>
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
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('Warehouse', function ($scope, $http) {
            $scope.search = '';
            new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('productTransferRequest.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = '{{$type ?? 'index'}}';
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'code', title: 'Mã yêu cầu'},
                    {data: 'created_by', orderable: false, title: 'Người tạo'},
                    {data: 'created_at', orderable: false, title: 'Ngày tạo'},
                    {data: 'approver', orderable: false, title: 'Người tiếp nhận'},
                    {data: 'approved_time', orderable: false, title: 'Ngày tiếp nhận'},
                    {data: 'status', title: 'Trạng thái', orderable: false},
                    {data: 'action', orderable: false, title: 'Hành động', width: '90px', className: 'text-center'}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã yêu cầu"},
                    {
                        data: 'status',
                        search_type: "select",
                        placeholder: "Trạng thái",
                        column_data: @json(App\Model\Warehouse\ProductTransferRequest::STATUSES)
                    },
                    {data: 'product_name', search_type: "text", placeholder: "Nhập tên, mã hàng hóa"},
                    {data: 'approver', search_type: "select", placeholder: "Người tiếp nhận", column_data: EMPLOYEES},
                    {data: 'created_by', search_type: "select", placeholder: "Người tạo", column_data: EMPLOYEES},
                ],
                search_by_time: true,
                search_by_info: '{{$type == 'all'}}',
                is_big_boss: @json(Auth::user()->can('Xem yêu cầu chuyển hàng theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem yêu cầu chuyển hàng theo công ty')),
                is_manager: @json(Auth::user()->can('Xem yêu cầu chuyển hàng theo phòng ban')),
                create_link: "{{ route('productTransferRequest.create') }}",
            })

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })
        })
    </script>
    @include('partials.confirm')
@endsection
