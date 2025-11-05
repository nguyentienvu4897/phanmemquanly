@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Tổng hợp phiếu báo hàng về
@endsection
@section('content')
    <div>
		<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
			<li class="nav-item">
				<a class="nav-link active" data-toggle="tab" href="#nhap_khau" role="tab" aria-expanded="false">
					Nhập khẩu
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#trong_nuoc" role="tab" aria-expanded="false">
					Trong nước
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#mua_ngoai" role="tab" aria-expanded="false">
					Mua ngoài
				</a>
			</li>
		</ul>
		<div class="tab-content tab-custom">
			<div class="tab-pane p-0 active" id="nhap_khau">
				<div class="row">
					<div class="col-lg-12">
						<div class="card">
							<div class="card-block">
								<table id="table-list-nhap_khau">

								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="tab-pane p-0" id="trong_nuoc">
				<div class="row">
					<div class="col-lg-12">
						<div class="card">
							<div class="card-block">
								<table id="table-list-trong_nuoc">

								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="tab-pane p-0" id="mua_ngoai">
				<div class="row">
					<div class="col-lg-12">
						<div class="card">
							<div class="card-block">
								<table id="table-list-mua_ngoai">

								</table>
							</div>
						</div>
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
		new DATATABLE('table-list-nhap_khau', {
            ajax: {
                url: '{!! route('productArrivedNotify2.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'warehouse', orderable: false, title: "Kho"},
                {data: 'supplier', orderable: false, title: "Nhà cung cấp"},
                {data: 'invoice', orderable: false, title: "Invoice"},
                {data: 'contract', orderable: false, title: "Hợp đồng"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {
                    data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {data: 'invoice_code', search_type: "text", placeholder: "Invoice"},
                {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
                {
                    data: 'warehouse', search_type: "select", placeholder: "Kho",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {data: 'model_name', search_type: "text", placeholder: "Model"},
                {data: 'all_barcodes', search_type: "text", placeholder: "all_barcodes"},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người Lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã yêu cầu nhập hàng'}, {id: 2, name: 'Đã gửi'}]
                },
            ],
            search_by_time: true,
	    })

		new DATATABLE('table-list-trong_nuoc', {
			ajax: {
				url: "{!! route('inlandProductArrivedNotify.searchData') !!}",
				data: function(d, context) {
					DATATABLE.mergeSearch(d, context);
					d.type = 'all';
				}
			},
			language: i18nDataTable,
			columns: [
				{data: 'DT_RowIndex', orderable: false, title: "STT"},
				{data: 'code', title: "Mã"},
				{data: 'created_at', title: "Ngày tạo"},
				{data: 'contract', orderable: false, title: "Hợp đồng"},
				{data: 'supplier', orderable: false, title: "Nhà cung cấp"},
				{data: 'warehouse', orderable: false, title: "Kho"},
				{data: 'status', title: "Trạng thái"},
			],
			search_columns: [
				{data: 'code', search_type: 'text', placeholder: "Mã"},
				{data: 'contract', search_type: 'text', placeholder: "Hợp đồng"},
				{data: 'productName', search_type: 'text', placeholder: "Tên hàng"},
				{data: 'productCode', search_type: 'text', placeholder: "Mã hàng"},
				{
					data: 'supplier_id', search_type: 'select', placeholder: "Nhà cung cấp",
					column_data: @json(\App\Model\Sale\Supplier::getForSelect()),
				},
				{
					data: 'warehouse', search_type: 'select', placeholder: "Kho",
					column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect()),
				},
				{
					data: 'status', search_type: 'select', placeholder: "Trạng thái",
					column_data: [{id: 1, name: 'Đã yêu cầu nhập hàng'}, {id: 2, name: 'Đã gửi'}]
				},
			]
		});

		new DATATABLE('table-list-mua_ngoai', {
            ajax: {
                url: '{!! route('productArrivedNotify.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
					d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'warehouse', orderable: false, title: "Kho"},
                {data: 'contract', orderable: false, title: "Hợp đồng"},
                {data: 'supplier', orderable: false, title: "Nhà cung cấp"},
                {data: 'status', title: "Trạng thái"},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
                {
                    data: 'warehouse', search_type: "select", placeholder: "Kho",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {
                    data: 'supplier_id', search_type: "select", placeholder: "NCC",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã yêu cầu nhập hàng'}, {id: 2, name: 'Đã gửi'}]
                },
            ],
            search_by_time: true,
			search_by_info: true,
			skip_role: true
	    })
    </script>
    @include('partials.confirm')
@endsection
