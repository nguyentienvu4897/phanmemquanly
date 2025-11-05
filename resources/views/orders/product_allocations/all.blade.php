@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách phiếu phân bổ hàng
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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

    new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('productAllocation.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: ''},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'code', title: 'Mã phiếu'},
            {data: 'product_import', orderable: false, title: 'Phiếu nhập hàng'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'created_by', orderable: false, title: 'Người tạo'},
            {data: 'action', orderable: false, title: 'Hành động'}
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}]
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data: EMPLOYEES
            },
        ],
        search_by_info: true
    })


</script>
@include('partials.confirm')
@endsection
