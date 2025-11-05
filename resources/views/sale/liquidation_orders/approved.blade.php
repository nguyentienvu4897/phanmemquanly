@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<style>
	#contract-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
  Danh sách đơn hàng thanh lý đã duyệt
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="contract-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Ngày lập</th>
							<th>Số đơn hàng</th>
							<th>Khách hàng</th>
							<th>Tổng thanh toán</th>
							<th>Kinh doanh</th>
							<th>Trạng thái</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="customers"></th>
							<th></th>
							<th class="select-search" data-column="created_by"></th>
							<th></th>
							<th>
								<div style="width: 75px">
									<button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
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
@include('partials.contracts.chooseExtra')
@include('partials.contracts.validApproveRequest')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script>
	column_data = {
		customers: @json($customers),
		created_by: @json($created_by)
	}
	$('#contract-list .search-column th').each(function () {
		if ($(this).hasClass("text-search"))
		$(this).html('<input class="form-control px-0 input-text-search" type="text" id="' + $(this).data('column') + '"/>');
		else if ($(this).hasClass("select-search"))
		$(this).html('<select class="form-control px-0 select2-dynamic" data-column="' + $(this).data('column') + '" id="' + $(this).data('column') + '" style="height: calc(1rem + 2px)"></select>');
	});
	var datatable;
	var tableElement = $('#contract-list');
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('contract.searchData') !!}',
			data: function (d) {
				d.type = 'approved';
				d.code = $('#code').val();
				d.customer = $('#customers').val();
				d.created_by = $('#created_by').val();
				d.contract_type = {{ \App\Model\Sale\LiquidationOrder::DON_HANG_THANH_LY }};
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'created_at'},
			{data: 'code'},
			{data: 'customer_id', orderable: false},
			{data: 'payed_cost'},
			{data: 'created_by', orderable: false},
			{data: 'status'},
			{data: 'action', orderable: false}
		],
		initComplete: function () {
			this.api().columns().every(function () {
				var column = this;
				var select = $(`#contract-list .search-column th:eq(${this.index()}) select`);
				if (select.length && select.data('column')) {
					select.append('<option value="">Tất cả</option>');
					column_data[select.data('column')].forEach(function (el) {
						if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
						else select.append('<option value="' + el.id + '">' + el.name + '</option>');
					});
				}
			});
		}
	});

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		$('#code').val('');
		$('#customers').val('');
		$('#created_by').val('');
		$('.select2-dynamic').trigger('change');
		datatable.draw();
	})
</script>
@include('partials.contracts.js.validApproveRequestJs')
@endsection
