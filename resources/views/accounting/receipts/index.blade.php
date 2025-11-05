@extends('layouts.app')

@section('title')
Quản lý phiếu thu
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #receipt-list_filter {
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
                    <a href="{{ route('receipt.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Lập phiếu</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="receipt-list">
                    <thead>
                        <tr>
                            <th class="text-center">STT</th>
                            <th class="text-center">Mã phiếu</th>
                            <th class="text-center">Ngày thanh toán</th>
                            <!-- <th class="text-center">Số tiền</th> -->
                            <th class="text-center">Người lập</th>
                            <th class="text-center">Ngày lập</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th></th>
                            <th></th>
                            <!-- <th></th> -->
                            <th class="select-search" data-column="created_by"></th>
                            <th></th>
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
        created_by: @json($created_by)
    }
    $('#receipt-list .search-column th').each(function () {
        if ($(this).hasClass("text-search"))
            $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
        else if ($(this).hasClass("select-search"))
            $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
    });
    var tableElement = $('#receipt-list');
    var datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '{!! route('receipt.searchData') !!}',
            data: function (d) {
                d.created_by = $('#created_by').val();
            }
        },
        language: i18nDataTable,
        columns: [
            { data: 'DT_RowIndex', orderable: false, className: 'text-center' },
            { data: 'code' },
            { data: 'payed_time' },
            // { data: 'amount' },
            { data: 'created_by', orderable: false },
            { data: 'created_at' }
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: function () {
            this.api().columns().every(function () {
                var column = this;
                var select = $(`#receipt-list .search-column th:eq(${this.index()}) select`);
                select.on('change', function () {
					datatable.draw();
				});
                if (select.length && select.data('column')) {
                    select.append('<option value="">Tất cả</option>');
                    column_data[select.data('column')].forEach(function (el) {
                        select.append('<option value="' + el.id + '">' + el.name + '</option>');
                    });
                }
            });
        }
    });
</script>
@include('partials.confirm')
@endsection