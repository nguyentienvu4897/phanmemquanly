@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý công thức vận chuyển
@endsection
@section('content')
<div ng-cloak>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a href="{{ route('tanPhatDelivery.create') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> Tạo mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã</th>
                                <th>Công ty</th>
                                <th>Kho</th>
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
                                <th class="text-search" data-column="code"></th>
                                <th></th>
                                <th class="select-search" data-column="warehouse"></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th class="select-search" data-column="updated_by"></th>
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
            created_by: EMPLOYEES,
			updated_by: EMPLOYEES,
            warehouse: @json(\App\Model\Warehouse\Warehouse::getForSelect()),
            company: @json(\App\Model\Common\Company::getForSelect()),
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('tanPhatDelivery.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'company', orderable: false},
                {data: 'warehouses', orderable: false},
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
</script>
@include('partials.confirm')
@endsection
