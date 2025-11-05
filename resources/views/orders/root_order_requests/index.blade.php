@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    @if ($_type == 'for-approved')
        Yêu cầu đặt hàng cần duyệt
    @else
        Quản lý yêu cầu đặt hàng
    @endif
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="PlanSaleCompany">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                       <table id="table-list"></table>
                    </div>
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

app.controller('PlanSaleCompany', function ($scope, $http) {
            $scope.search = {};

            let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('rootOrderRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                    $scope.search = d;
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false,title: "Số phiếu"},
                {data: 'brand',orderable: false ,title: "Thương hiệu"},
                {data: 'manufacture_name',orderable: false,title: "Hãng sản xuất"},
                {data: 'created_at',title: "Ngày tạo"},
                {data: 'received_time',title: "Ngày nhận đơn"},
                {data: 'approved_time',title: "Ngày tiếp nhận"},
                {data: 'created_by',title: "Người yêu cầu"},
                {data: 'department_name',orderable: false,title: "Phòng yêu cầu"},
                {data: 'approver',orderable: false,title: "Người nhận"},
                {data: 'buyer',orderable: false,title: "Người mua hàng"},
                {data: 'status',orderable: false,title: "Trạng thái"},
                {data: 'action',orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},

                {
                    data: 'approver', search_type: "select", placeholder: "Người nhận",
                    column_data: EMPLOYEES
                },
                {
                    data: 'brand', search_type: "select", placeholder: "Thương hiệu",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'manufacture_id', search_type: "select", placeholder: "Hãng sản xuất",
                    column_data: @json(App\Model\Product\Manufacture::getForSelect())
                },
                {
                    data: 'send_company_id', search_type: "select", placeholder: "Công ty tiếp nhận",
                    column_data: @json(App\Model\Common\Company::getForSelect())
                },
                {
                    data: 'product', search_type: "text", placeholder: "Nhập mã hoặc tên hàng hóa..."
                },
                {
                    data: 'model_name', search_type: "text", placeholder: "Model",
                },
                {
                    data: 'all_barcodes', search_type: "text", placeholder: "Code đặt hàng",
                },
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Order\RootOrderRequest::STATUSES)
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người yêu cầu",
                    column_data: EMPLOYEES
                },
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu yêu cầu đặt hàng theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu yêu cầu đặt hàng theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu yêu cầu đặt hàng theo phòng ban')),
            create_link: "{{ route('rootOrderRequest.create') }}",
            print_link_with_params: true,
            export_link_with_params: true,
        }).datatable;
        let popOverSettings = {
            placement: 'right',
            container: 'body',
            html: true,
            selector: '.product-name',
            trigger: 'hover',
            content: function () {
                return $(this).next('.product-attributes').html();
            }
        }

        $(document).on('click', '.print-button2', function(event) {
                let url = "{{ route('rootOrderRequest.printList') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{ route('rootOrderRequest.exportList') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

        $('body').popover(popOverSettings);

})
    </script>
    @include('partials.confirm')
@endsection
