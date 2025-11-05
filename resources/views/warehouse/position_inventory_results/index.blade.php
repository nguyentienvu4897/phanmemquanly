@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê theo vị trí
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
            url: '{!! route('positionInventoryResult.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = '{{$type}}';
            }
		},
		columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Số phiếu'},
            {data: 'created_at', title: 'Ngày kiểm kê', orderable: false},
            {data: 'warehouse', title: 'Kho', orderable: false},
            {data: 'status', title: 'Trạng thái', orderable: false},
            {data: 'created_by', orderable: false, title: 'Người lập', orderable: false},
            {data: 'approver', orderable: false, title: 'Người duyệt', orderable: false},
            {data: 'approve_time', title: 'Ngày duyệt', orderable: false},
            {data: 'action', orderable: false, title: 'Hành động'}
		],
		search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'status',
                search_type: "select",
                placeholder: "Trạng thái",
                column_data: @json(App\Model\Warehouse\PositionInventory::KK_STATUSES)
            },
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'product_seach', search_type: "text", placeholder: "Nhập tên hoặc mã hàng hóa"},
		],
		search_by_time: true,
        search_by_warehouse: true,
        search_by_info: '{{$type == 'all'}}',
        is_big_boss: @json(Auth::user()->can('Xem phiếu kiểm kê vị trí - theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem phiếu kiểm kê vị trí - theo công ty')),
		create_link: "{{ route('positionInventoryResult.create') }}",
        print_link: "{{ route('positionInventoryResult.printList') }}",
        export_link: "{{ route('positionInventoryResult.exportList') }}"
	})

    $(document).on('click', '.print-button', function(event) {
        event.preventDefault();
        let data = {};
        data.type = '{{$type}}';
        mergeSearchV2(data);
        window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
    })

    $(document).on('click', '.export-button', function(event) {
        event.preventDefault();
        let data = {};
        data.type = '{{$type}}';
        mergeSearchV2(data);
        window.open( $(this).attr('href') + "?" + $.param(data), "_blank");
    })

</script>
@include('partials.confirm')
@endsection
