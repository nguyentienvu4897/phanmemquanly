@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	.role {
		padding: 2px;
		background: #eee;
		border-radius: .25rem;
		margin: 2px;
	}
	#employee-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
  Danh sách người dùng
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('employees') }}
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
{{--				<div class="button-tool pb-3 text-right">--}}
{{--					<a href="{{ route('employeeCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>--}}
{{--				</div>--}}
				<table class="table table-hover table-condensed table-bordered table-head-border" id="employee-list">
					<thead>
						<tr>
							<th>Tên nhân viên</th>
							<th>Email</th>
							<th>Chức vụ</th>
							<th>Trạng thái</th>
							<th>Người sửa(gần nhất)</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th class="text-search" data-column="fullname"></th>
							<th class="text-search" data-column="email"></th>
							<th class="select-search" data-column="roles"></th>
							<th class="select-search" data-column="status"></th>
							<th></th>
							<th></th>
						</tr>
					</thead>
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
		roles: @json($roles),
		status: [{id: 0, name: "Khóa"}, {id: 1, name: "Hoạt động"}]
	}
	$('#employee-list .search-column th').each(function () {
		if ($(this).hasClass("text-search"))
		$(this).html('<input class="form-control px-0 input-text-search" type="text" id="' + $(this).data('column') + '"/>');
		else if ($(this).hasClass("select-search"))
		$(this).html('<select class="form-control px-0 select2-dynamic" data-column="' + $(this).data('column') + '" id="' + $(this).data('column') + '" style="height: calc(1rem + 2px)"></select>');
		else $(this).html('');
	});
	var datatable;
	var tableElement = $('#employee-list');
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('employee.searchData') !!}',
			data: function (d) {
				d.role = $('#roles').val();
				d.fullname = $('#fullname').val();
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'fullname', orderable: false},
			{data: 'email'},
			{data: 'roles', orderable: false},
			{data: 'status'},
			{data: 'updated_by', orderable: false},
			{data: 'action', orderable: false}
		],
		initComplete: function () {
			this.api().columns().every(function () {
				var column = this;
				var select = $(`#employee-list .search-column th:eq(${this.index()}) select`);
				select.on('change', function () {
					var val = $.fn.dataTable.util.escapeRegex(
						$(this).val()
					);

					if (!['roles', 'updated_by'].includes(select.attr('id'))) {
						column
							.search(val ? '^' + val + '$' : '', true, false)
							.draw();
					} else datatable.draw();
				});
				if (select.length && select.data('column')) {
					select.append('<option value="">Tất cả</option>');
					column_data[select.data('column')].forEach(function (el) {
						if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
						else select.append('<option value="' + el.id + '">' + (el.name) + '</option>');
					});
				}
				$(`#employee-list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
					if ($(this).attr('id') == 'fullname') datatable.draw();
					else if (column.search() !== this.value) {
						column
							.search(this.value)
							.draw();
					}
				});
			});
		}
	});
</script>
@include('partials.confirm')
@endsection
