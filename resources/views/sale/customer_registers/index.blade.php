@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
	href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#customer-list_filter {
		display: none;
	}
</style>
@endsection
@section('title')
Danh sách đăng ký khách hàng
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('customer_registers') }}
@endsection
@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="customer-list">
					<thead>
						<tr>
							<th>Khách hàng đăng ký</th>
							<th>Ngày đăng ký</th>
							<th>Thời hạn đăng ký</th>
							<th><div style="min-width: 200px">Người đăng ký</div></th>
							<th>Số báo giá</th>
							<th>Ghi chú</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr id="search-header">
							<th class="text-search" data-column="customer_name"></th>
							<th></th>
							<th class="select-search" data-column="status"></th>
							<th class="select-search" data-column="employee"></th>
							<th class="text-search" data-column="quotation_code"></th>
							<th>
                                <div style="min-width: 75px">
									<button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
									<button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
								</div>
                            </th>
						</tr>
					</thead>
					<tbody>
					</tbody>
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
	column_data = {
        status: [{id: 1, name: "Còn hạn"}, {id: 2, name: "Hết hạn"}],
		employee: EMPLOYEES
	}
	initSearchColumn('customer-list');
	var tableElement = $('#customer-list');
	var table = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('customerRegister.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'customer_name', orderable: false},
			{data: 'created_at', orderable: false},
			{data: 'expired_date', orderable: false},
			{data: 'employee_name', orderable: false},
			{data: 'quotation_code', orderable: false},
			{data: 'note', orderable: false}
		],
		initComplete: datatableInitComplete()
	});

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) table.draw();
	})

    $(document).on('click', '#search-button', function() {
		table.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		table.draw();
	})
</script>
@endsection
