@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý phiếu báo hàng về
@endsection
@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table  id="table-list">

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>

        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('productArrivedNotify2.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
					d.type = "{{ $type }}";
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
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                },
                {data: 'invoice_code', search_type: "text", placeholder: "Invoice"},
                {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
                {
                    data: 'warehouse', search_type: "select", placeholder: "Kho",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {data: 'model_name', search_type: "text", placeholder: "Model"},
                {data: 'all_barcodes', search_type: "text", placeholder: "Code đặt hàng"},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người Lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã yêu cầu nhập hàng'}, {id: 2, name: 'Đã gửi'}]
                },
            ],
            search_by_info: '{{$type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu báo hàng về mua nhập khẩu theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu báo hàng về mua nhập khẩu theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu báo hàng về mua nhập khẩu theo phòng ban')),
			create_link: "{{ route('productArrivedNotify2.create') }}"
	    })
    </script>
    @include('partials.confirm')
@endsection
