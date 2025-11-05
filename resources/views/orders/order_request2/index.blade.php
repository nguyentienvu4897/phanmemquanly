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
                        {{-- <div class="row search-column mb-1">
                            <div class="col-md-3">
                                <input class="form-control mb-1 date" type="text" placeholder="Từ ngày" id="startDate"/>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control mb-1 date" type="text" placeholder="Đến ngày" id="endDate"/>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control mb-1" data-column="product" id="product" placeholder="Tên, mã hàng hóa">
                            </div> --}}
                            {{-- <div class="col-md-3">
                                <button class="btn btn-info search-button"><i class="fa fa-search"></i> Tìm kiếm</button>
                                <a href="{{ route('orderRequest2.create') }}" class="btn btn-info">
                                    <i class="fa fa-plus"></i> Tạo yêu cầu
                                </a>
                            </div> --}}
                        {{-- </div> --}}
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                            {{-- <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã yêu cầu</th>
                                <th>Yêu cầu gốc</th>
                                <th>Thương hiệu</th>
                                <th>Ngày tạo</th>
                                <th>Ngày nhận đơn</th>
                                <th>Ngày duyệt đơn</th>
                                <th>Người tạo</th>
                                <th>Phòng ban</th>
                                <th>Luồng mua</th>
                                <th>Loại đặt</th>
                                <th>Người nhận</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                            </thead>
                            <thead class="search-column">
                                <tr id="search-header">
                                    <th></th>
                                    <th class="text-search" data-column="code"></th>
                                    <th class="text-search" data-column="root_code"></th>
                                    <th class="select-search" data-column="brand"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th class="select-search" data-column="type"></th>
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
                            </tbody> --}}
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
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('orderRequest2.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    // d.type = 'index';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã yêu cầu'},
                {data: 'root_order_request_code', title: 'Yêu cầu gốc'},
                {data: 'brand', orderable: false, title: 'Thương hiệu'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'received_time', title: 'Ngày nhận đơn'},
                {data: 'approved_time', title: 'Ngày duyệt đơn'},
                {data: 'created_by', title: 'Người tạo'},
                {data: 'department', title: 'Phòng ban'},
                {data: 'notification', title: 'Luồng mua'},
                {data: 'type', title: 'Loại đặt'},
                {data: 'approver_id', title: 'Người nhận'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hàn động'}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã yêu cầu"},
                {data: 'root_code', search_type: "text", placeholder: "Yêu cầu gốc"},
                {
                    data: 'brand', search_type: "select", placeholder: "Thương hiệu",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'approver', search_type: "select", placeholder: "Người nhận",
                    column_data: EMPLOYEES
                },
                {
                    data: 'type', search_type: "select", placeholder: "Loại đặt",
                    column_data: @json(\App\Model\Order\OrderRequest2::TYPES)
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Order\OrderRequest2::STATUSES)
                },
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            ],
            // search_by_info: true,
            search_by_time: true,
        })
    </script>

    {{-- <script>
        column_data = {
            brand: @json(\App\Model\Product\Brand::getForSelect()),
            approver: EMPLOYEES,
            department: @json(\App\Model\Common\Department::getForSelect()),
            status: @json(\App\Model\Order\OrderRequest2::STATUSES),
            type: @json(\App\Model\Order\OrderRequest2::TYPES)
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
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'root_order_request_code', orderable: false},
                {data: 'brand', orderable: false},
                {data: 'created_at'},
                {data: 'received_time'},
                {data: 'approved_time'},
                {data: 'created_by', orderable: false},
                {data: 'department', orderable: false},
                {data: 'notification', orderable: false},
                {data: 'type', orderable: false},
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
    </script> --}}
    @include('partials.confirm')
@endsection
