@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách checksheet
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column mb-1">
					<div class="col-md-12 text-right">
						<a href="{{ route('Checksheet.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>
					</div>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Mã</th>
							<th>Nhóm</th>
							<th>Người sửa gần nhất</th>
							<th>Ngày sửa gần nhất</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="group"></th>
							<th class="select-search" data-column="created_by"></th>
							<th></th>
							<th>
								<div style="width: 75px" class="text-left">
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
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	column_data = {
		created_by: @json(\App\Employee::getAll()),
		group: @json(\App\Model\Product\Group::getForSelect()),
	}

	initDatatable('table-list', {
		ajax: {
			url: '{!! route('Checksheet.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'code'},
			{data: 'groups', orderable: false},
			{data: 'created_by'},
			{data: 'updated_at'},
			{data: 'action', orderable: false}
		],
		column_data
	});

</script>
@include('partials.confirm')
@endsection
