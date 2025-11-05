@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý yêu cầu đặt hàng trong nước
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
                                <button class="btn btn-info search-button"><i class="fa fa-search"></i> Tìm kiếm</button>
                                <a href="{{ route('inlandOrderRequest2.create') }}" class="btn btn-info">
                                    <i class="fa fa-plus"></i> Tạo mới
                                </a>
                            </div>
                        </div>
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã yêu cầu</th>
                                <th>Thương hiệu</th>
                                <th>Ngày tạo</th>
                                <th>Ngày nhận đơn</th>
                                <th>Ngày duyệt đơn</th>
                                <th>Người tạo</th>
                                <th>Phòng ban</th>
                                <th>Luồng mua</th>
                                <th>Người nhận</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                            </thead>
                            <thead class="search-column">
                                <tr id="search-header">
                                    <th></th>
                                    <th class="text-search" data-column="code"></th>
                                    <th class="select-search" data-column="brand"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th class="select-search" data-column="approver"></th>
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
            brand: @json(\App\Model\Product\Brand::getForSelect()),
            approver: EMPLOYEES,
            department: @json(\App\Model\Common\Department::getForSelect()),
            status: @json(\App\Model\Order\InlandOrderRequest2::STATUSES)
        };
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('inlandOrderRequest2.searchData') !!}",
                data: function(d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'brand', orderable: false},
                {data: 'created_at'},
                {data: 'received_time'},
                {data: 'approved_time'},
                {data: 'created_by', orderable: false},
                {data: 'department', orderable: false},
                {data: 'notification', orderable: false},
                {data: 'approver', orderable: false},
                {data: 'status', orderable: false},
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
