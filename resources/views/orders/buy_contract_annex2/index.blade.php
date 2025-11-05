@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #contract_list_filter {
            display: none;
        }
    </style>
@endsection
@section('title')
    Quản lý phụ lục giảm hợp đồng mua hàng
@endsection

@section('content')
<div ng-cloak>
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
</div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
		let datatable = new DATATABLE('table-list', {
			ajax: {
				url: '{!! route('buyContractAnnex2.searchData') !!}',
				data: function (d, context) {
					DATATABLE.mergeSearch(d, context);
					d.type = "{{ $type }}";
				}
			},
			columns: [
				{data: 'DT_RowIndex', orderable: false, title: "STT"},
				{data: 'code', title: "Số phụ lục"},
				{data: 'contract', title: "Số hợp đồng"},
				{data: 'approver', title: "Người duyệt"},
				{data: 'approved_date', title: "Ngày duyệt"},
				{data: 'created_by', orderable: false, title: "Người lập"},
				{data: 'created_at', title: "Ngày lập"},
				{data: 'status', title: "Trạng thái"},
				{data: 'action', orderable: false, title: "Hành động"}
			],
			search_columns: [
				{data: 'code', search_type: "text", placeholder: "Số phụ lục"},
				{data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
				{
					data: 'status', search_type: "select", placeholder: "Trạng thái",
					column_data: @json(\App\Model\Order\BuyContractAnnex2::STATUSES)
				},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
			],
			create_link: '{{ route('buyContractAnnex2.create') }}'
		}).datatable;
    </script>

    @include('partials.confirm')
@endsection
