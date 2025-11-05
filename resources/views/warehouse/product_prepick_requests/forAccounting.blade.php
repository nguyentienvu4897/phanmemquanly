@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#request-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
  Danh sách yêu cầu xuất giữ
@endsection

@section('content')
<div class="row" ng-controller="ProductPrepickRequest">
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
  let datatable = new DATATABLE('table-list', {
      ajax: {
          url: '{!! route('productPrepickRequest.searchData') !!}',
          data: function (d, context) {
              DATATABLE.mergeSearch(d, context);
              d.type = 'accounting';
          }
      },
      columns: [
          {data: 'DT_RowIndex', orderable: false, title: "STT"},
          {data: 'code', title: "Mã phiếu"},
          {data: 'created_by', orderable: false, title: "Người lập"},
          {data: 'created_at', title: "Ngày lập"},
          {data: 'contract', orderable: false, title: "Hợp đồng"},
          {data: 'status', title: "Trạng thái"},
          {data: 'approver', orderable: false, title: "Người duyệt"},
          {data: 'approved_time', title: "Ngày duyệt"},
          {data: 'action', orderable: false, title: "Hành động"}
      ],
      search_columns: [
          {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
          {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
          {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
          {
              data: 'status', search_type: "select", placeholder: "Trạng thái",
              column_data: @json(App\Model\Warehouse\ProductPrepickRequest::STATUSES)
          },
          {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
          {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
      ],
      search_by_time: true,
      search_by_info: true
  })

</script>
@include('partials.confirm')
@endsection
