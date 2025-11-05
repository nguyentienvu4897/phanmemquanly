@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#request-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
Danh sách yêu cầu xuất hàng
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row">
					<div class="col-md-3">
						<input class="form-control mb-1" type="text" id="daterange" ng-keydown="$event.preventDefault()" autocomplete="off" placeholder="Chọn khoảng thời gian" />
					</div>
					<div class="col-md-3">
						<input type="text" class="form-control mb-1" id="product_name" placeholder="Tên, mã hàng hóa" onkeyup="event.keyCode === 13 && search()">
					</div>
					<div class="col-md-3">
						<select class="select2 form-control" id="warehouse_id">
							<option value="">Chọn kho</option>
							@foreach ($warehouses as $key => $warehouse)
							<option value="{{ $warehouse->id }}">
								{{ $warehouse->name }}
							</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-3 button-tool text-right">
						<button id="search" class="btn btn-info"><i class="fa fa-search"></i> Tìm kiếm</button>
					</div>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="request-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Ngày lập</th>
							<th>Mã phiếu</th>
							<th>Loại</th>
							<th>Số hợp đồng</th>
							<th>Khách hàng</th>
							<th>Người lập</th>
							<th>Phòng ban</th>
							<th>Trạng thái</th>
							<th>Người duyệt</th>
							<th>Ngày nhận</th>
							<th>Ngày duyệt</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column" id="search-header">
						<tr>
							<th></th>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="export_type"></th>
							<th class="text-search" data-column="contract_code"></th>
							<th class="text-search" data-column="customer_name"></th>
							<th class="select-search" data-column="created_by"></th>
							<th class="select-search" data-column="department"></th>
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
		approver: @json(\App\Employee::getAll()),
		status: [{id: 1, name: "Đã đề nghị"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Đang xuất kho"}, {id: 5, name: "Đã hạch toán"}, {id: 6, name: "Đã hủy"}, {id: 7, name: "Đang lập đề nghị"}, {id: 8, name: "Đã xuất kho"}, {id: 9, name: "Đang hạch toán"}],
		export_type: ALL_EXPORT_TYPES,
		department: @json(\App\Model\Common\Department::getForSelect())
	}

	initSearchColumn('request-list');

	var datatable;
	var tableElement = $('#request-list');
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
			url: '{!! route('productExportRequest.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
				d.startDate = filter.startDate;
				d.endDate = filter.endDate;
				d.product_name = $('#product_name').val();
				d.warehouse_id = $( "#warehouse_id").val();
				d.type = 'accounting';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'created_at'},
			{data: 'code'},
			{
				data: 'type',
				render: function(data) {
                    if(data == 13) {
                        return 'Xuất bán (hợp đồng dự án - cũ)';
                    }
					return findType(ALL_EXPORT_TYPES, data)?.name;
				}
			},
			{data: 'contract', orderable: false},
			{data: 'customer_name'},
			{data: 'created_by', orderable: false},
			{data: 'department', orderable: false},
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

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
        resetSearch();
		datatable.draw();
	})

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
