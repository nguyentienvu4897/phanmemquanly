@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  DANH SÁCH PHIẾU NHẬP KHO CHỜ BÁO THỪA, THIẾU
@endsection

@section('content')
<div class="row" ng-controller="Discrepancy">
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
    app.controller('Discrepancy', function ($scope, $http) {
        $scope.search = {};
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('warehouseImport.searchDataDiscrepancy') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                    $scope.search = d;
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã phiếu'},
                {
                    data: 'type',
                    render: function(data) {
                        return findType(ALL_IMPORT_TYPES, data).name;
                    },
                    title: 'Loại'
                },
                {data: 'supplier', title: 'Nhà cung cấp'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'warehouse_import_request', orderable: false, title: 'Phiếu ĐNNK'},
                {data: 'requester', orderable: false, title: 'Người đề nghị'},
                {data: 'product_import_requester', orderable: false, title: 'Người yêu cầu'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {
                    data: 'warehouse_id',
                    search_type: "select",
                    placeholder: "Kho hàng",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getWarehousesByCurrentUser())
                },
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'import_type', search_type: "select", placeholder: "Loại", column_data: ALL_IMPORT_TYPES},
                {data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp", column_data: @json($supplier)},
                {data: 'warehouse_import_request', search_type: "text", placeholder: "Phiếu ĐNNK"},
                {data: 'requester', search_type: "select", placeholder: "Người đề nghị", column_data: EMPLOYEES},
            ],
            search_by_time: true,
            search_by_info: true,
            print_link: "{{ route('warehouseImport.discrepancyPrintList') }}",
            export_link: "{{ route('warehouseImport.discrepancyExportList') }}",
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
