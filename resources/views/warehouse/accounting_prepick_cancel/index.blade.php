@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách kế toán hủy hàng giữ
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

{{--<div class="row">--}}
{{--	<div class="col-lg-12">--}}
{{--		<div class="card">--}}
{{--			<div class="card-block">--}}
{{--                <div class="row search-column">--}}
{{--                    <div class="col-md-3 mb-1">--}}
{{--                        <a href="{{ route('accountingPrepickCancel.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">--}}
{{--					<thead>--}}
{{--						<tr>--}}
{{--							<th>STT</th>--}}
{{--							<th>Mã phiếu</th>--}}
{{--							<th>Người lập</th>--}}
{{--							<th>Ngày lập</th>--}}
{{--							<th>Hành động</th>--}}
{{--						</tr>--}}
{{--					</thead>--}}
{{--					<thead class="search-column">--}}
{{--						<tr>--}}
{{--							<th></th>--}}
{{--							<th class="text-search" data-column="code"></th>--}}
{{--							<th class="select-search" data-column="created_by"></th>--}}
{{--							<th></th>--}}
{{--							<th></th>--}}
{{--						</tr>--}}
{{--					</thead>--}}
{{--				</table>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    let datatable = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('accountingPrepickCancel.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'index';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', orderable: false, title: "Mã phiếu"},
            {data: 'employee_id', orderable: false, title: "Hủy của nhân viên"},
            {data: 'created_at', orderable: false, title: "Ngày lập"},
            {data: 'created_by', orderable: false, title: "Người lập"},
            {data: 'action', orderable: false, title: "Hành động"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {data: 'product', search_type: "text", placeholder: "Tên hàng/ Mã hàng"},
            {data: 'from_date', search_type: "date", placeholder: "Từ ngày"},
            {data: 'to_date', search_type: "date", placeholder: "Đến ngày"},
            {
                data: 'employee_id', search_type: "select", placeholder: "Hủy của nhân viên",
                column_data: EMPLOYEES
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ],
        search_by_info: true,
        search_only_company: true,
        create_link: '{{ route('accountingPrepickCancel.create') }}'
    })


</script>
@include('partials.confirm')
@endsection
