@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
	href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Nhật ký cập nhật giá
@endsection
@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>Ngày</th>
							<th>File</th>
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
	var tableElement = $('#table-list');
	var table = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('priceLog.searchData') !!}',
		},
		language: i18nDataTable,
		columns: [
			{data: 'date'},
			{data: 'file'},
		],
	});
</script>
@endsection
