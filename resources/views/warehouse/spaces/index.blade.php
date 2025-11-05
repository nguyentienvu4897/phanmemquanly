@extends('layouts.app')

@section('title')
Quản lý khoang
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #table-list_filter {
        display: none;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('space.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm
                        mới</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã</th>
                            <th>Tên</th>
                            <th>Kho</th>
                            <th>Nhà</th>
                            <th>Dãy</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="code"></th>
                            <th class="text-search" data-column="name"></th>
                            <th class="select-search" data-column="warehouse"></th>
                            <th class="select-search" data-column="house"></th>
                            <th class="select-search" data-column="row"></th>
                            <th></th>
                            <th></th>
                            <th>
                                <div style="width: 75px">
                                    <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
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
        warehouse: @json(\App\Model\Warehouse\Warehouse::select(['id', 'name'])->get()),
        house: @json(\App\Model\Warehouse\House::getForSelect2()),
        row: @json(\App\Model\Warehouse\Row::getForSelect2()),
    }
    $('#table-list .search-column th').each(function () {
        if ($(this).hasClass("text-search"))
            $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
        else if ($(this).hasClass("select-search"))
            $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
    });
    var tableElement = $('#table-list');
    var datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: "{!! route('space.searchData') !!}",
            data: function (d) {
                d.name = $('#name').val();
                d.code = $('#code').val();
                d.house = $('#house').val();
                d.row = $('#row').val();
                d.warehouse = $('#warehouse').val();
            }
        },
        language: i18nDataTable,
        columns: [
            { data: 'DT_RowIndex', orderable: false },
            { data: 'code' },
            { data: 'name' },
            { data: 'warehouse', orderable: false },
            { data: 'house', orderable: false },
            { data: 'row', orderable: false },
            { data: 'updated_at' },
            { data: 'created_by' },
            { data: 'action', orderable: false }
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: function () {
            this.api().columns().every(function () {
                var column = this;
                var select = $(`#table-list .search-column th:eq(${this.index()}) select`);
                if (select.length && select.data('column')) {
                    select.append('<option value="">Tất cả</option>');
                    column_data[select.data('column')].forEach(function (el) {
                        select.append('<option value="' + el.id + '">' + el.name + '</option>');
                    });
                }
            });
        }
    });

    $(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

    $(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
        $('#name').val('');
		$('#code').val('');
		$('#warehouse').val('');
		$('#house').val('');
		$('#row').val('');
		$('.select2-dynamic').trigger('change');
		datatable.draw();
	})
</script>
@include('partials.confirm')
@endsection
