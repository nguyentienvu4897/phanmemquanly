@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê kho theo hàng hóa
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table id="table-list">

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
            url: '{!! route('inventory.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Số phiếu'},
            {data: 'created_by', title: 'Người lập'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'warehouse', title: 'Kho'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'action', orderable: false, title: 'Hành động'},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Ngời lập",
                column_data: EMPLOYEES
            },
            {
                data: 'warehouse', search_type: "select", placeholder: "Kho",
                column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
            },
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [{id: 1, name: "Chờ kho duyệt"}, {id: 2, name: "Đang kiểm"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Hoàn thành"}, {id: 5, name: "Đang xử lý"}]
            },
            {data: 'productName', search_type: "text", placeholder: 'Tên hàng'},
            {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
        ],
        search_by_time: true,
        search_by_info: true
    })

</script>
@include('partials.confirm')
@endsection
