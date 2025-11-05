@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu lắp đặt
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column mb-1">
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Từ ngày" id="startDate"/>
					</div>
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Đến ngày" id="endDate"/>
					</div>
					<div class="col-md-3">
						<button class="btn btn-info search-button"><i class="fa fa-search"></i> Tìm kiếm</button>
						<a href="{{ route('InstallRequest.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>
					</div>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Mã phiếu</th>
							<th>Người lập</th>
							<th>Ngày lập</th>
							<th>Khách hàng</th>
							<th>Hợp đồng</th>
							<th>Trạng thái</th>
							<th>Người duyệt</th>
							<th>Ngày duyệt</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="created_by"></th>
							<th></th>
							<th class="select-search" data-column="customer"></th>
							<th class="text-search" data-column="contract"></th>
							<th class="select-search" data-column="status"></th>
							<th class="select-search" data-column="approver"></th>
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
<script type="text/javascript" src="{{ asset('js/yield-js/moment.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	column_data = {
		created_by: @json(\App\Employee::getAll()),
		approver: @json(\App\Employee::getAll()),
		status: @json(\App\Model\Tech\InstallRequest::STATUSES),
		customer: @json(\App\Model\Sale\Customer::getForSelect())
	}

	initDatatable('table-list', {
		ajax: {
			url: '{!! route('InstallRequest.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
				d.type = 'approve';
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'code'},
			{data: 'created_by', orderable: false},
			{data: 'created_at'},
			{data: 'customer', orderable: false},
			{data: 'contract_code'},
			{data: 'status'},
			{data: 'approver', orderable: false},
			{data: 'approved_time'},
			{data: 'action', orderable: false}
		],
		column_data
	});

</script>
@include('partials.confirm')
@endsection
