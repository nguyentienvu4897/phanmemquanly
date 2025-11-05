@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách phiếu xuất bán hàng mượn
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column mb-2">
{{--					<div class="col-md-3">--}}
{{--						<input class="form-control mb-1" type="text" id="daterange" ng-keydown="$event.preventDefault()" autocomplete="off" placeholder="Chọn khoảng thời gian"/>--}}
{{--					</div>--}}
{{--					<div class="col-md-3">--}}
{{--						<input type="text" class="form-control mb-1" data-column="product_name" id="product_name" placeholder="Tên, mã hàng hóa" onkeyup="event.keyCode === 13 && search()">--}}
{{--					</div>--}}
{{--					<div class="col-md-6 text-right">--}}
{{--						<button id="search" class="btn btn-info"><i class="fa fa-search"></i> Tìm kiếm</button>--}}
{{--						<a href="{{ route('borrowSell.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>--}}
{{--					</div>--}}
				</div>
{{--				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">--}}
{{--					<thead>--}}
{{--						<tr>--}}
{{--							<th>STT</th>--}}
{{--							<th>Mã phiếu</th>--}}
{{--							<th>Loại</th>--}}
{{--							<th>Số hợp đồng</th>--}}
{{--							<th>Khách hàng</th>--}}
{{--							<th>Phiếu yêu cầu</th>--}}
{{--							<th>Người yêu cầu</th>--}}
{{--							<th>Người lập</th>--}}
{{--							<th>Ngày lập</th>--}}
{{--							<th>Hành động</th>--}}
{{--						</tr>--}}
{{--					</thead>--}}
{{--					<thead class="search-column">--}}
{{--						<tr>--}}
{{--							<th></th>--}}
{{--							<th class="text-search" data-column="code"></th>--}}
{{--							<th class="select-search" data-column="export_type"></th>--}}
{{--							<th class="text-search" data-column="contract_code"></th>--}}
{{--							<th class="select-search" data-column="customer"></th>--}}
{{--							<th class="text-search" data-column="request_code"></th>--}}
{{--							<th class="select-search" data-column="requester"></th>--}}
{{--							<th class="select-search" data-column="created_by"></th>--}}
{{--							<th></th>--}}
{{--							<th></th>--}}
{{--						</tr>--}}
{{--					</thead>--}}
{{--				</table>--}}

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
	column_data = {
		created_by: @json(\App\Employee::getAll()),
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Không duyệt"}],
		export_type: BORROW_SELL_TYPES,
		customer: @json(\App\Model\Sale\Customer::getForSelect()),
		requester: EMPLOYEES,
	}
    let datatable = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('borrowSell.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d._type = '{{$_type}}';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {
                data: 'type',
                title: 'Loại',
                render: function(data) {
                    return findType(BORROW_SELL_TYPES, data).name;
                }
            },
            {data: 'contract', title: "Số hợp đồng"},
            {data: 'customer', orderable: false, title: "Khách hàng"},
            {data: 'parent', title: "Phiếu yêu cầu"},
            {data: 'requester', orderable: false, title: "Người yêu cầu"},
            {data: 'created_by', title: "Người lập"},
            {data: 'created_at', orderable: false, title: "Ngày lập"},
            {data: 'action', orderable: false, title: "Hành động"}
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'export_type', search_type: "select", placeholder: "Loại",
                column_data: BORROW_SELL_TYPES
            },
            {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'request_code', search_type: "text", placeholder: "Phiếu yêu cầu"},
            {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            {data: 'requester', search_type: "select-ajax", placeholder: "Người yêu cầu", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
        ],
        search_by_time: true,
        search_by_info: '{{$_type}}' == 'all',
        is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu xuất bán hàng mượn của tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem tất cả phiếu xuất bán hàng mượn của công ty')),
        is_manager: @json(Auth::user()->can('Xem tất cả phiếu xuất bán hàng mượn của phòng ban')),
    }).datatable;


	$(document).ready(function() {
		$('#daterange').daterangepicker({
			autoUpdateInput: false,
			locale: {
				format: 'DD/MM/YYYY'
			},
			locale: { cancelLabel: 'Clear' }
		});
		$('#daterange').on('apply.daterangepicker', function(ev, picker) {
			filter.startDate = picker.startDate.format('YYYY-MM-DD');
			filter.endDate = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('DD/MM/YYYY') + " đến " + picker.endDate.format('DD/MM/YYYY'));
		});
		$('#daterange').on('cancel.daterangepicker', function(ev, picker) {
			filter.startDate = '';
			filter.endDate = '';
			$(this).val('');
		});
		$( "#search" ).click(function() {
			datatable.draw();
		});
	})

	var search = function() {
		datatable.draw();
	}

</script>
@include('partials.confirm')
@endsection
