@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý yêu cầu đặt hàng nhập khẩu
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
                                <a href="{{ route('orderRequest2.create') }}" class="btn btn-info">
                                    <i class="fa fa-plus"></i> Tạo yêu cầu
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
                                <th>Người tạo</th>
                                <th>Ngày nhận đơn</th>
                                <th>Phòng ban</th>
                                <th>Luồng mua</th>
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
                                    <th class="select-search" data-column="created_by"></th>
                                    <th></th>
                                    <th class="select-search" data-column="department"></th>
                                    <th class="select-search" data-column="notification"></th>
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
            created_by: EMPLOYEES,
            department: @json(\App\Model\Common\Department::getForSelect()),
            notification: @json($notifications).map(val => ({
                id: val.id,
                name: `${val.employee_create.info.fullname} - ${val.brand.name} - ${val.manufacture ? val.manufacture.name : ''} - ${moment(val.expired_date, "YYYY-MM-DD").format("DD/MM/YYYY")}`
            })),
            status: @json(\App\Model\Order\OrderRequest2::STATUSES)
        };
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('orderRequest2.searchData') !!}",
                data: function(d) {
                    mergeSearch(d);
                    d.type = 'department_approve';
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'brand', orderable: false},
                {data: 'created_at'},
                {data: 'created_by'},
                {data: 'department_received_time'},
                {data: 'department', orderable: false},
                {data: 'notification', orderable: false},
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
