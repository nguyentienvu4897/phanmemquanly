@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}"/>
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu nhập hàng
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
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('productImport.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'forAccounting';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã phiếu'},
                {
                    data: 'type',
                    render: function (data) {
                        return findType(ALL_IMPORT_TYPES, data).name;
                    },
                    title: 'Loại'
                },
                {data: 'supplier', title: 'Nhà cung cấp'},
                {data: 'warehouse_import', orderable: false, title: 'Phiếu nhập kho'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'type', search_type: "select", placeholder: "Loại",
                    column_data: ALL_IMPORT_TYPES
                },
                {
                    data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Đã hoàn thành"}, {id: 3, name: "Đang tạo"}]
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'warehouse_id', search_type: "select", placeholder: "Chọn kho",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            ],
            search_by_time: true,
            create_link: '{{ route('productImport.create') }}'
        })

    </script>
    @include('partials.confirm')
@endsection
