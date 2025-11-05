@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Phiếu chuyển hàng nhập thẳng
@endsection

@section('content')
<div class="row" ng-controller="ProductImportDirect">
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
	app.controller('ProductImportDirect', function ($scope, $http) {
        $scope.search = '';
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('productImportDirectTransfers.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type ?? 'index'}}';
                    $scope.search = d;
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu'},
                {data: 'created_at', orderable: false, title: 'Ngày lập', orderable: false},
                {data: 'created_by', orderable: false, title: 'Người lập', orderable: false},
                {data: 'receiver', orderable: false, title: 'Người nhận', orderable: false},
                {data: 'status', title: 'Trạng thái', orderable: false},
                {data: 'action', orderable: false, title: 'Hành động', width: '90px', className: 'text-center'}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: @json(App\Model\Warehouse\ProductImportDirectTransfer::STATUSES)
                },
                {data: 'product_name', search_type: "text", placeholder: "Nhập tên, mã hàng hóa"},
                {data: 'receiver', search_type: "select-ajax", placeholder: "Người nhận", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: '{{$type == 'all'}}',
            is_big_boss: @json(Auth::user()->can('Xem phiếu chuyển hàng nhập thẳng theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu chuyển hàng nhập thẳng theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu chuyển hàng nhập thẳng theo phòng ban')),
            create_link: "{{ route('productImportDirectTransfers.create') }}",
            print_link: "{{ route('productImportDirectTransfers.printList') }}",
            export_link: "{{ route('productImportDirectTransfers.exportList') }}",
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
