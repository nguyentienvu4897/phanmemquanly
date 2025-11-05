@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách hàng không cảnh báo đặt tồn kho
@endsection
@section('content')
<div ng-cloak>
    <div class="row"  ng-controller="WarehouseWarningRequests">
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
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('common.benefit_rates.BenefitRate')
<script>

        app.controller('WarehouseWarningRequests', function ($scope, $http) {
            $scope.search = {};
            let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('warehouse_warning.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'product_name', orderable: false, title: 'Tên hàng'},
                {data: 'model_name', title: 'Model'},
                {data: 'product_code', title: 'Mã hàng'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'product_name', search_type: "text", placeholder: "Tên hàng"},
                {data: 'product_code', search_type: "text", placeholder: "Mã hàng"},
                {
                    data: 'brands', search_type: "select-multiple", placeholder: "Thương hiệu",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'manufactures', search_type: "select-multiple", placeholder: "Hãng sản xuất",
                    column_data: @json(\App\Model\Product\Manufacture::getForSelect())
                },
            ],
            create_link: "{{ route('warehouse_warning.create') }}",
            print_link: "{{ route('warehouse_warning.printList') }}",
            export_link: "{{ route('warehouse_warning.exportList') }}",
        }).datatable;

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
