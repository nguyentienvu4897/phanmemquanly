@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý hợp đồng mua hàng trong nước
@endsection
@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row search-column mb-1">
                            <div class="col-md-3">
                                <input class="form-control mb-1 date" type="text" placeholder="Từ ngày" id="startDate"/>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control mb-1 date" type="text" placeholder="Đến ngày" id="endDate"/>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control mb-1" data-column="product" id="product" placeholder="Tên, mã hàng hóa">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control mb-1" data-column="order_code" id="order_code" placeholder="Phiếu yêu cầu đặt hàng">
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-info search-button"><i class="fa fa-search"></i> Tìm kiếm</button>
                            </div>
                        </div>
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số hợp đồng</th>
                                <th>Ngày tạo</th>
                                <th>Nhà cung cấp</th>
                                <th>Tổng thanh toán</th>
                                <th>Người duyệt</th>
                                <th>Thời gian hàng về dự kiến</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                            </thead>
                            <thead class="search-column">
                                <tr id="search-header">
                                    <th></th>
                                    <th class="text-search" data-column="code"></th>
                                    <th></th>
                                    <th class="select-search" data-column="supplier"></th>
                                    <th></th>
                                    <th class="select-search" data-column="approver"></th>
                                    <th></th>
                                    <th class="select-search" data-column="status"></th>
                                    <th>
                                        <div style="width: 75px">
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        column_data = {
            supplier: @json($suppliers),
            approver: EMPLOYEES,
            status: [{id: 1, name: 'Đã duyệt'}, {id: 2, name: 'Chờ duyệt'}, {id: 3, name: 'Đang tạo'}, {id: 0, name: 'Đã hủy'}]
        };
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('inlandBuyContract2.searchData') !!}",
                data: function(d) {
                    mergeSearch(d);
                    d.type = 'index';
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'created_at'},
                {data: 'supplier_name'},
                {data: 'payed_cost'},
                {data: 'approver'},
                {data: 'expected_time'},
                {data: 'status'},
                {data: 'action', orderable: false},
            ],
            initComplete: datatableInitComplete()
        });

        $(document).on('keyup', '.input-text-search', function(event) {
            if (event.keyCode == 13) datatable.draw();
        })

        $(document).on('click', '.search-button', function() {
            datatable.draw();
        })

        $(document).on('click', '#refresh-button', function() {
            resetSearch();
            datatable.draw();
        })
    </script>
    @include('partials.confirm')
@endsection
