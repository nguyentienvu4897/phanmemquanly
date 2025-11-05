@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #request_list_filter {
            display: none;
        }
    </style>
@endsection
@section('title')
    Quản lý đề xuất duyệt Proforma Invoice
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('buy_requests') }}
@endsection
@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="request_list">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã</th>
                                <th>Ngày tạo</th>
                                <th>Thương hiệu</th>
                                <th>Nhà cung cấp</th>
                                <th>Người tạo</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                            </thead>
                            <thead class="search-column">
                                <tr id="search-header">
                                    <th></th>
                                    <th class="text-search" data-column="code"></th>
                                    <th></th>
                                    <th class="select-search" data-column="brand"></th>
                                    <th class="select-search" data-column="supplier"></th>
                                    <th class="select-search" data-column="created_by"></th>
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
            brand: @json($brands),
            supplier: @json($suppliers),
            created_by: @json($created_by),
            status: [{id: 1, name: 'Đã duyệt'}, {id: 2, name: 'Chờ duyệt'}, {id: 3, name: 'Đang tạo'}, {id: 4, name: 'Đã lập hợp đồng'}, {id: 0, name: 'Đã hủy'}]
        }
        $('#request_list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" id="' + this.dataset.column + '" data-column="' + this.dataset.column + '"></select>');
		});
        var tableElement = $('#request_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('buyRequest.searchData') !!}",
                data: function(d) {
                    d.code = $('#code').val();
                    d.brand = $('#brand').val();
                    d.supplier = $('#supplier').val();
                    d.created_by = $('#created_by').val();
                    d.status = $('#status').val();
                    d.type = 'approve';
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'created_at'},
                {data: 'brand', orderable: false},
                {data: 'supplier', orderable: false},
                {data: 'created_by'},
                {data: 'status'},
                {data: 'action', orderable: false},
            ],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#request_list .search-column th:eq(${this.index()}) select`);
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
            $('#code').val('');
            $('#brand').val('');
            $('#supplier').val('');
            $('#created_by').val('');
            $('#status').val('');
            triggerSelect2();
            table.draw();
        })
    </script>
    @include('partials.confirm')
@endsection
