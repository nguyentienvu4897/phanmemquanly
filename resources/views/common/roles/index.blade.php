@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
	href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#role-list_filter {
		display: none;
	}
</style>
@endsection
@section('title')
Danh sách chức vụ
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('roles') }}
@endsection
@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-3 text-right">
					<a href="{{ route('roleCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
					<a href="{{ route('roles.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
					<a href="{{ route('roles.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
					<a href="{{ route('roles.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="role-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Tên chức vụ</th>
							<th>Trạng thái</th>
							<th>Người tạo</th>
							<th>Ngày tạo</th>
                            <th>Người sửa</th>
							<th>Ngày sửa</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr id="search-header">
							<th></th>
							<th class="text-search" data-column="name"></th>
							<th class="select-search" data-column="status"></th>
							<th></th>
							<th></th>
							<th></th>
							<th></th>
							<th>
								<div style="width: 75px">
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
		status: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}],
	}
	$('#role-list .search-column th').each(function () {
		if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
	});
	var tableElement = $('#role-list');
	var table = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('roles.searchData') !!}',
			data: function (d) {
				d.name = $('#name').val();
				d.status = $('#status').val();
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'name'},
			{
				data: 'status',
				render: function (data) {
					if(data == 0) {
						return `<span class="bg-danger status-span">Khóa</span>`;
					} else {
						return `<span class="bg-success status-span">Hoạt động</span>`;
					}
				}
			},
			{
				data: 'created_by', orderable: false,
			},
			{
				data: 'created_at', orderable: false,
			},
            {
				data: 'updated_by', orderable: false,
			},
            {
				data: 'updated_at', orderable: false,
			},
			{data: 'action', orderable: false}
		],
		initComplete: function () {
			this.api().columns().every(function () {
				var column = this;
				var select = $(`#role-list .search-column th:eq(${this.index()}) select`);
				if (select.length && select.data('column')) {
					select.append('<option value="">Tất cả</option>');
					column_data[select.data('column')].forEach(function (el) {
						select.append('<option value="' + el.id + '">' + el.name + '</option>');
					});
				}
			});
		}
	});

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) table.draw();
	})

	$(document).on('click', '#search-button', function() {
		table.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		$('#name').val('');
		$('#status').val('');
		$('.select2-dynamic').trigger('change');
		table.draw();
	})

</script>
@endsection
