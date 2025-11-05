@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Danh sách phiếu xuất kho
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column">
					<div class="col-md-3">
						<input class="form-control mb-1" type="text" id="daterange" ng-keydown="$event.preventDefault()" autocomplete="off" placeholder="Chọn khoảng thời gian" />
					</div>
					<div class="col-md-3">
						<input type="text" class="form-control mb-1" data-column="product_name" id="product_name" placeholder="Tên, mã hàng hóa" onkeyup="event.keyCode === 13 && search()">
					</div>
					<div class="col-md-6 button-tool text-right">
						<button id="search" class="btn btn-info"><i class="fa fa-search"></i> Tìm kiếm</button>
						<a href="{{ route('warehouseExport.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>
					</div>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Mã phiếu</th>
							<th>Loại</th>
							<th>Ngày lập</th>
							<th>Phiếu ĐNXK</th>
							<th>Người đề nghị</th>
							<th>Người yêu cầu</th>
							<th>Người lập</th>
							<th>Trạng thái</th>
							<th>Người duyệt</th>
							<th>Ngày nhận</th>
							<th>Ngày duyệt</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="export_type"></th>
							<th></th>
							<th class="text-search" data-column="warehouse_export_request"></th>
							<th class="select-search" data-column="requester"></th>
							<th class="select-search" data-column="product_export_requester"></th>
							<th class="select-search" data-column="creater"></th>
							<th class="select-search" data-column="status"></th>
							<th class="select-search" data-column="approver"></th>
							<th></th>
							<th></th>
							<th>
								<div style="width: 75px" class="text-left">
									<!-- <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button> -->
									<button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
								</div>
							</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>

	@include('partials.modals.selectEmployeeForPrintDeliveryReport')
</div>

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	const urlPrint = '{{ route('warehouseExport.printAcceptanceDeliveryReport', 'objectId') }}'
	column_data = {
		created_by: @json($created_by),
		approver: @json($approver),
		status: [{id: 1, name: "Đã hạch toán"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Không duyệt"}, {id: 5, name: "Đã nhập lại"}, {id: 6, name: "Đã xuất lại"}, {id: 7, name: "Đang hạch toán"}],
		export_type: ALL_EXPORT_TYPES,
		requester: EMPLOYEES,
		product_export_requester: EMPLOYEES,
		creater: EMPLOYEES,
	}

	initSearchColumn('table-list');

	var datatable;
	var tableElement = $('#table-list');
	var filter = {
		startDate: '',
		endDate: ''
	}
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('warehouseExport.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
				d.startDate = filter.startDate;
				d.endDate = filter.endDate;
				d.type = 'approve';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'code'},
			{
				data: 'type',
				render: function(data) {
					return findType(ALL_EXPORT_TYPES, data).name;
				}
			},
			{data: 'created_at'},
			{data: 'warehouse_export_request', orderable: false},
			{data: 'requester', orderable: false},
			{data: 'product_export_requester', orderable: false},
			{data: 'creater', orderable: false},
			{data: 'status'},
			{data: 'approver', orderable: false},
			{data: 'received_time'},
			{data: 'approved_time'},
			{data: 'action', orderable: false}
		],
		initComplete: datatableInitComplete(),
		drawCallback: function() {
			saveSearch(datatable);
		}
	});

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

	$(document).on('click', '#refresh-button', function() {
        resetSearch();
		datatable.draw();
	})


</script>
@include('partials.confirm')
@endsection