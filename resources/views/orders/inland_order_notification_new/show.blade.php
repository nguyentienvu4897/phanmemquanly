@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
DANH SÁCH PHIẾU ĐẶT HÀNG THEO LUỒNG
@endsection
@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <b>Thương hiệu:</b> {{ $object->brand->name }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <b>Hãng sản xuất:</b> {!! $object->manufacture->name !!}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <b>Ngày hết hạn:</b> {{ \Carbon\Carbon::parse($object->expired_date)->format('d/m/Y') }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <b>Kế hoạch mua hàng:</b> {{ $object->employee_create->fullname }}
                                </div>
                            </div>

                        </div>
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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
				url: '{!! route('inlandOrderRequestNew.searchData') !!}',
				data: function (d, context) {
					DATATABLE.mergeSearch(d, context);
                    // d.type = 'approve';
                    d.notification = "{{ $object->id }}";
				}
			},
			columns: [
				{data: 'DT_RowIndex', orderable: false, title: "STT"},
				{data: 'code', orderable: false, title: "Phiếu đặt hàng"},
				{data: 'created_at', orderable: true, title: "Ngày tạo"},
				{data: 'received_time', orderable: true, title: "Ngày nhận đơn"},
				{data: 'approved_time', orderable: true, title: "Ngày tiếp nhận"},
				{data: 'created_by',orderable: false,  title: "Người yêu cầu"},
				{data: 'department', orderable: false,  title: "Phòng yêu cầu"},
				{data: 'status', orderable: false, title: "Trạng thái"},
				{data: 'action', orderable: false, title: "Hành động"}
			],
			search_columns: [
				{data: 'code', search_type: "text", placeholder: "Phiếu đặt hàng"},
				{data: 'product', search_type: "text", placeholder: "Hàng hóa"},
				{data: 'model_name', search_type: "text", placeholder: "Model"},
				{data: 'all_barcodes', search_type: "text", placeholder: "Code đặt hàng"},
				{
					data: 'department', search_type: "select", placeholder: "Phòng yêu cầu",
					column_data: @json(App\Model\Common\Department::getForSelect())
				},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người yêu cầu", url: '{{ route("employee.searchEmployeeByKeyword") }}'},

			],
            search_by_time: true

		}).datatable;
    </script>
    @include('partials.confirm')
@endsection
