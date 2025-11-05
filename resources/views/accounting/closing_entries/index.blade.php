@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Kết chuyển chi phí phải trả
@endsection

@section('content')
    <div ng-controller="closingEntry" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            @if (auth()->user()->can('Tạo kết chuyển chi phí phải trả'))
                                <a href="{{ route('closing_entries.create') }}" class="btn btn-info">
                                    <i class="fa fa-plus"></i> Thêm mới
                                </a>
                            @endif
                        </div>
                        <table id="table-list">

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
        var table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('closing_entries.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số phiếu"},
                {data: 'to_date', title: "Đến ngày"},
                {data: 'date_accounting', title: "Ngày hạch toán"},
                {data: 'department_name', title: "Phòng ban"},
                {data: 'sum_money_debt', title: "Số tiền kết chuyển"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'created_at', title: "Ngày tạo"},
            ],
            search_columns: [
                {data: 'money_from', search_type: "text", placeholder: "Số tiền từ"},
                {data: 'money_to', search_type: "text", placeholder: "Số tiền đến"},
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'work_id', search_type: "select", placeholder: "Vụ việc",
                    column_data: @json(\App\Model\Accounting\Work::getForSelect())
                },
                {
                    data: 'department_id', search_type: "select", placeholder: "Phòng ban",
                    column_data: @json(\App\Model\Common\Department::getForSelect())
                },
            ],
            search_by_time: true
        }).datatable;
        app.controller('closingEntry', function ($scope, $http) {

        });
    </script>
    @include('partials.confirm')
@endsection
