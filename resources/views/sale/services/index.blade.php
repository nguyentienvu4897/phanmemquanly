@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý gói bảo dưỡng
@endsection

@section('content')
<div ng-cloak>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a href="{{ route('service.create') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                        <a href="{{ route('service.export') }}" class="btn btn-primary export-button mr-1">
                            <i class="fa fa-file-excel-o"></i> Xuất excel
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên</th>
                                <th>Mã</th>
                                <th>Công ty quản lý gói bảo dưỡng</th>
                                <th>Trạng thái</th>
                                <th>Người tạo</th>
                                <th>Ngày tạo</th>
                                <th>Người sửa</th>
                                <th>Ngày sửa</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="text-search" data-column="name"></th>
                                <th class="text-search" data-column="code"></th>
                                <th class="text-search"></th>
                                <th class="select-search" data-column="status"></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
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
    column_data = {
            created_by: @json(\App\Employee::getAll()),
            status: [{id: 1, name: 'Hoạt động'}, {id: 0, name: 'Khóa'}]
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('service.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'code'},
                {data: 'company'},
                {data: 'status'},
                {data: 'created_by'},
                {data: 'created_at'},
                {data: 'updated_by'},
                {data: 'updated_at'},
                {data: 'action', orderable: false}
            ],
            initComplete: datatableInitComplete(),
            drawCallback: function() {
                saveSearch(datatable);
            }
        });

    let popOverSettings = {
        placement: 'right',
        container: 'body',
        html: true,
        selector: '.product-name',
        trigger: 'hover',
        content: function () {
            return $(this).next('.product-attributes').html();
        }
    }

    $('body').popover(popOverSettings);

</script>
@include('partials.confirm')
@endsection
