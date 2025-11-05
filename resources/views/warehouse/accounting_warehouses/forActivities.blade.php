@extends('layouts.app')

@section('title')
Theo dõi hoạt động kho
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
    href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã</th>
                            <th>Tên</th>
                            <th>Nhóm</th>
                            <th>Công ty</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="code"></th>
                            <th class="text-search" data-column="name"></th>
                            <th class="select-search" data-column="group"></th>
                            <th class="select-search" data-column="company"></th>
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
        company: @json(\App\Model\Common\Company::select(['id', 'name'])->get()),
        group: @json(\App\Model\Warehouse\WarehouseGroup::select(['id', 'name'])->get()),
    }
    initSearchColumn('table-list');
    var tableElement = $('#table-list');
    var datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: "{!! route('warehouse.searchData') !!}",
            data: function (d) {
                mergeSearch(d);
            }
        },
        language: i18nDataTable,
        columns: [
            { data: 'DT_RowIndex', orderable: false },
            {
                data: 'code',
                render: function(data, b, obj) {
                    return `<a target="_blank" href="/admin/warehouse/warehouses/${obj.id}/activities">${data}</a>`;
                }
            },
            {
                data: 'name',
                render: function(data, b, obj) {
                    return `<a target="_blank" href="/admin/warehouse/warehouses/${obj.id}/activities">${data}</a>`;
                }
            },
            { data: 'warehouse_group', orderable: false },
            { data: 'companies', orderable: false },
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: datatableInitComplete()
    });

    $(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

</script>
@include('partials.confirm')
@endsection
