@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #order_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý tổng hợp đặt hàng
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('order_notifications') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a href="{{ route('orderNotification.create') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> Tạo luồng
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="order_list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Người tạo</th>
                                <th>Ngày tạo</th>
                                <th>Thương hiệu</th>
                                <th>Ngày hết hạn</th>
                                <th>SL phiếu yêu cầu</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th class="select-search" data-column="brand"></th>
                                <th></th>
                                <th></th>
                                <th class="select-search" data-column="status"></th>
                                <th>
                                    <div style="width: 75px">
                                        <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
                                        <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </th>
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
            status: [{id: 1, name: "Đã tổng hợp"}, {id: 2, name: "Đang tổng hợp"}],
            created_by: @json($created_by),
            brand: @json($brand)
        }
        $('#order_list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" id="' + this.dataset.column + '" data-column="' + this.dataset.column + '"></select>');
		});
        var tableElement = $('#order_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('orderNotification.searchData') !!}",
                data: function(d) {
                    d.created_by = $('#created_by').val();
                    d.status = $('#status').val();
                    d.brand = $('#brand').val();
                    d.type = "employee";
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'created_by'},
                {data: 'created_at'},
                {data: 'brand'},
                {data: 'expired_date'},
                {data: 'request_count'},
                {data: 'status'},
                {data: 'action', orderable: false},
            ],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#order_list .search-column th:eq(${this.index()}) select`);
					if (select.length && select.data('column')) {
                        select.append('<option value="">Tất cả</option>');
						column_data[select.data('column')].forEach(function (el) {
							select.append('<option value="' + el.id + '">' + el.name + '</option>');
						});
					}
				});
            },
            columnDefs: [{
                targets: [0],
                sortable: false,
                searchable: false
            }],
        });

        $(document).on('keyup', '.input-text-search', function(event) {
            if (event.keyCode == 13) table.draw();
        })

        $(document).on('click', '#search-button', function() {
            table.draw();
        })

        $(document).on('click', '#refresh-button', function() {
            $('#created_by').val('');
            $('#status').val('');
            $('#brand').val('');
            table.draw();
        })
</script>
@include('partials.confirm')
@endsection