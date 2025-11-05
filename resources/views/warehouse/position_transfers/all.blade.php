@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách phiếu điều chuyển vị trí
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
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>

    new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('positionTransfer.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Mã phiếu'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'warehouse', orderable: false, title: 'Kho'},
            {data: 'inventory', orderable: false, title: 'Phiếu kiểm kê'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'created_by', orderable: false, title: 'Người lập'},
            {data: 'action', orderable: false, title: 'Hàn động'}
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'warehouse', search_type: "select", placeholder: "Kho",
                column_data:  @json(\App\Model\Warehouse\Warehouse::getForSelect())
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data:  EMPLOYEES
            },
            {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [{id: 1, name: "Đã chuyển"}, {id: 3, name: "Đang tạo"}]
            },
        ],
        search_by_info: true,
        search_by_time: true
    })

</script>
@include('partials.confirm')
@endsection
