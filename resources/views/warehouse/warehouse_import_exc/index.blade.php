@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
	DANH SÁCH PHIẾU BÁO HÀNG THỪA, THIẾU NHẬP KHO
@endsection

@section('content')
<div class="row" ng-controller="ExcShortage">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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
    app.controller('ExcShortage', function ($scope, $http) {
        $scope.search = {};
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('warehouseImport.excShortage.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                    $scope.search = d;
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'warehouse_import_code', title: 'Phiếu nhập kho'},
                {data: 'product_import_request_code', title: 'Yêu cầu nhập'},
                {data: 'supplier', title: 'Nhà cung cấp'},
                {data: 'inland_buy_contract_new_code', title: 'Số hợp đồng'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {data: 'warehouse_import_code', search_type: "text", placeholder: "Phiếu nhập kho"},
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp", column_data: @json($supplier)},
                {data: 'inland_buy_contract_new_code', search_type: "text", placeholder: "Hợp đồng"},
                {data: 'product_import_request_code', search_type: "text", placeholder: "Yêu cầu nhập"},
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(App\Model\Warehouse\ExcShortageWarehouseImport::STATUSES)
                },
            ],
            search_by_time: true,
            create_link: '{{ route('warehouseImport.excShortage.create') }}',
            print_link: "{{ route('warehouseImport.excShortage.printList') }}",
            export_link: "{{ route('warehouseImport.excShortage.exportList') }}",
        })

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
