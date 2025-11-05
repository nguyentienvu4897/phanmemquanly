@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
DANH SÁCH ĐƠN HÀNG VẬN CHUYỂN QUỐC TẾ
@endsection

@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="DeliveryInternationalOrder">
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
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('DeliveryInternationalOrder', function ($scope, $http) {
            $scope.search = {};

            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('delivery_international_order.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = 'employee';
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Số đơn"},
                    {data: 'supplier_id', orderable: false, title: "NCC vận chuyển"},
                    {data: 'contractable_link', orderable: false, title: "Hợp đồng"},
                    {data: 'invoice_link', orderable: true, title: "Invoice"},
                    {data: 'price_before_vat', orderable: true, title: "Tổng tiền"},
                    {data: 'created_by', orderable: false, title: "Người lập"},
                    {data: 'created_at', orderable: false, title: "Ngày lập"},
                    {data: 'status', orderable: false, title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {
                        data: 'code', search_type: "select", placeholder: "Số đơn",
                        column_data:@json($delivery_order_contracts)
                    },
                    {
                        data: 'contract_id', search_type: "select", placeholder: "Hợp đồng",
                        column_data:@json($contracts)
                    },
                    {
                        data: 'invoice_id', search_type: "select", placeholder: "Invoice",
                        column_data:@json($invoices)
                    },
                    {
                        data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                        column_data:@json($supplier_ids)
                    },
                    {
                        data: 'status', search_type: 'select', placeholder: "Trạng thái",
                        column_data: @json(App\Model\ShippingQuote\SummaryOrderShippingPrice::STATUSES)
                    },
                    {
                        data: 'approved_by', search_type: "select", placeholder: "Người duyệt",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'company_id',search_type: "select",placeholder: "Công ty",
                        column_data: @json(\App\Model\Common\Company::getForSelect())
                    },
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                ],
                search_by_info: '{{$_type}}' === 'all',
                search_by_time: true,
                create_link: "{{ route('delivery_international_order.create') }}",
                print_link: "{{ route('delivery_international_order.printList') }}",
                export_link: "{{ route('delivery_international_order.exportList') }}",
            }).datatable;

            let popOverSettings = {
                    placement: 'right',
                    container: 'body',
                    html: true,
                    selector: '.product-name',
                    trigger: 'hover',
                    content: function() {
                        return $(this).next('.product-attributes').html();
                    }
                }

            $('body').popover(popOverSettings);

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
