@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý mã khuyến mại
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('comboCampaign.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th>Mã</th>
                            <th>Chương trình</th>
                            <th>Trạng thái</th>
                            <th>Người tạo</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
                            <th class="text-search" data-column="code"></th>
                            <th class="select-search" data-column="category"></th>
                            <th class="select-search" data-column="status"></th>
                            <th class="select-search" data-column="created_by"></th>
                            <th></th>
                            <th>
                                <div style="width: 75px" class="text-left">
                                    <!-- <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button> -->
                                    <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                </div>
                            </th>
                        </tr>
                    </thead>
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
    column_data = {
            status: [{id: 1, name: "Kích hoạt"}, {id: 2, name: "Tạm dừng"}],
            category: @json(\App\Model\Sale\ComboCategory::getForSelect()),
            created_by: EMPLOYEES
        }
        initSearchColumn('table-list');
        var datatable;
        var tableElement = $('#table-list');
        datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('comboCampaign.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'code'},
                {data: 'category', orderable: false},
                {
                    data: 'status',
                    render: function (data) {
                        if(data == 1) {
                            return `Kích hoạt`;
                        } else {
                            return `Tạm dừng`;
                        }
                    }
                },
                {data: 'created_by', orderable: false},
                {data: 'created_at'},
                {data: 'action', orderable: false}
            ],
            columnDefs: [{
                targets: [0],
                sortable: false,
                searchable: false
            }],
            initComplete: datatableInitComplete(),
            drawCallback: function() {
                saveSearch(datatable);
            }
        });

        $(document).on('click', '#search-button', function() {
		    datatable.draw();
        })

        $(document).on('click', '#refresh-button', function() {
            resetSearch();
            datatable.draw();
        })
</script>
@include('partials.confirm')
@endsection