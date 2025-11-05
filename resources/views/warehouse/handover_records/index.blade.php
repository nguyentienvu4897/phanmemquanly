@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <style>
        #contract-list_filter {
            display: none;
        }
    </style>
@endsection

@section('title')
    Danh sách biên bản bàn giao, lắp đặt
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool pb-2 text-right">
                        <a href="{{ route('handoverRecords.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                    </div>
                    <table class="table table-bordered table-hover table-head-border" id="table-list">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ngày lập</th>
                            <th>Số biên bản</th>
                            <th>Ngày duyệt</th>
                            <th>Người duyệt</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                        <thead class="search-column">
                        <tr>
                            <th></th>
                            <th></th>
                            <th class="text-search" data-column="code"></th>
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
@endsection
@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        column_data = {
            status: [{id: 1, name: "Đang tạo"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đã duyệt"}, {id: 4, name: "Từ chối"}]
        }

        initDatatable('table-list', {
            ajax: {
                url: '{!! route('handoverRecords.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'created_at'},
                {data: 'code'},
                {data: 'approved_time'},
                {data: 'approver', orderable: false},
                {data: 'status'},
                {data: 'action', orderable: false}
            ],
            column_data
        });
    </script>
@endsection
