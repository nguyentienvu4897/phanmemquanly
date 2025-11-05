@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #contract_list_filter {
            display: none;
        }
    </style>
@endsection
@section('title')
    Danh sách hợp đồng mua ngoài
@endsection
@section('content')
        <div class="row" ng-controller="BuyerRequest">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="contract_list">
                        </table>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('BuyerRequest', function ($scope, $http) {
            $scope.search = {};
            let datatable = new DATATABLE('contract_list', {
                ajax: {
                    url: '{!! route('inlandBuyContract.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = "approve";
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Số hợp đồng"},
                    {data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
                    {data: 'payed_cost',title: "Tổng thanh toán"},
                    {data: 'created_by', orderable: false, title: "Người lập"},
                    {data: 'created_at', title: "Ngày lập"},
                    {data: 'approver', orderable: false, title: "Người duyệt"},
                    {data: 'approved_time', title: "Ngày duyệt"},
                    {data: 'status',orderable: false, title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                    {
                        data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                        column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                    },
                    {data: 'product', search_type: "text", placeholder: "Hàng hóa"},
                    {
                        data: 'status', search_type: 'select', placeholder: "Trạng thái",
                        column_data: [{id: 1, name: 'Đã duyệt'}, {id: 2, name: 'Chờ duyệt'}, {id: 3, name: 'Đang tạo'}]
                    },
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                    {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {data: 'payed_cost_start', search_type: "text", placeholder: "Số tiền từ khoảng..."},
                    {data: 'payed_cost_end', search_type: "text", placeholder: "Số tiền đến khoảng..."},
                ],
                search_by_time: true,
                // create_link: "{{ route('inlandBuyContract.create') }}",
                // export_link: "{{ route('inlandBuyContract.export') }}",
                print_link_with_params: true,
                export_link_with_params: true,
                // create_link: "{{ route('buyContract2.create') }}"
            }).datatable;

            $(document).on('click', '.print-button2', function(event) {
                let url = "" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{route('inlandBuyContract.export') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', 'a.cancel', function($event, confirm) {
                var self = this;
                $event.preventDefault();
                swal({
                    title: "Xác nhận hủy!",
                    text: "Bạn chắc chắn muốn hủy hợp đồng đặt hàng ngoài?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: false
                }, function(isConfirm) {
                    if (isConfirm) {
                        window.location.href = $(self).attr("href");
                    }
                })
            })
         })
    </script>
    @include('partials.confirm')
@endsection
