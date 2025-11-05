@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh mục mẫu in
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
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('printTemplate.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã mẫu in'},
                {data: 'name', title: 'Tên mẫu in'},
                {data: 'type', title: 'Loại'},
                {data: 'supplier_id', title: 'Nhà cung cấp'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'updated_by', title: 'Người sửa'},
                {data: 'updated_at', title: 'Ngày sửa'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'keyword', search_type: "text", placeholder: "Mã hoặc tên mẫu in"},
                {
                    data: 'type', search_type: 'select', placeholder: "Loại",
                    column_data: @json(\App\Model\Common\PrintTemplate::TYPES)
                },
                {
                    data: 'supplier_id', search_type: 'select', placeholder: "Nhà cung cấp",
                    column_data: @json(\App\Model\Sale\Supplier::query()->where('status', 1)->select([DB::raw('fullname as name'), 'id'])->get())
                },
                {
                    data: 'updated_by', search_type: "select-ajax", placeholder: "Người sửa",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
            ],
            create_link: "{{ route('printTemplate.create') }}"
        }).datatable;

    </script>

    @include('partials.confirm')
@endsection
