@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Biên bản xử lý hàng thừa, thiếu sau kiểm kê
@endsection

@section('content')
<div class="row" ng-controller="Warehouse">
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
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    app.controller('Warehouse', function ($scope, $http) {
        $scope.search = {};
	    new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('inventoryAuditReport.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type ?? 'index'}}';
                    $scope.search = d;
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu'},
                {data: 'created_at', title: 'Ngày lập', orderable: false},
                {data: 'warehouse', title: 'Kho', orderable: false},
                {data: 'surplus_qty', title: 'Hàng thừa', orderable: false},
                {data: 'deficient_qty', title: 'Hàng thiếu', orderable: false},
                {data: 'created_by', title: 'Người lập', orderable: false},
                {data: 'approver', title: 'Người duyệt', orderable: false},
                {data: 'approved_time', title: 'Ngày duyệt', orderable: false},
                {data: 'status', title: 'Trạng thái', orderable: false},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'warehouse_id', search_type: "select", placeholder: "Kho", column_data: @json(App\Model\Warehouse\Warehouse::getByCompany())},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: @json(App\Model\Warehouse\Inventory\InventoryAuditReport::STATUSES)
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            // search_by_time: true,
            search_by_info: '{{$type == 'all'}}',
            create_link: "{{ route('inventoryAuditReport.create') }}",
            print_link: "{{ route('inventoryAuditReport.printList') }}",
            export_link: "{{ route('inventoryAuditReport.exportList') }}",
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
