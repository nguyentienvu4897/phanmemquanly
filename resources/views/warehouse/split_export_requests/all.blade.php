@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu xuất tách
@endsection

@section('content')
<div  class="row">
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
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('splitExportRequest.searchData') !!}',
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
            {data: 'status', title: 'Trạng thái'},
            {data: 'created_by', orderable: false, title: 'Người lập'},
            {data: 'approver', orderable: false, title: 'Người duyệt'},
            {data: 'approved_time', title: 'Ngày duyệt'},
            {data: 'action', orderable: false, title: 'Hàn động'}
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'warehouse', search_type: "select", placeholder: "Kho",
                column_data: @json(\App\Model\Warehouse\Warehouse::getByCompany())
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data: EMPLOYEES
            },
            {
                data: 'approver', search_type: "select", placeholder: "Người duyệt",
                column_data: EMPLOYEES
            },
            {data: 'productName', search_type: "text", placeholder: "Tên hàng hóa"},
            {data: 'productCode', search_type: "text", placeholder: "Mã hàng hóa"},
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [{id: 1, name: "Đang đề nghị"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Đang xuất kho"}, {id: 5, name: "Đã xuất kho"}, {id: 6, name: "Đã hủy"}]
            },
        ],
        search_by_info: true,
        search_by_time: true,
        is_big_boss: @json(Auth::user()->can('Xem yêu cầu xuất tách theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem yêu cầu xuất tách theo công ty')),
        is_manager: @json(Auth::user()->can('Xem yêu cầu xuất tách theo phòng ban')),
        create_link: "{{ route('splitExportRequest.create') }}",
    })

</script>
@include('partials.confirm')
@endsection
