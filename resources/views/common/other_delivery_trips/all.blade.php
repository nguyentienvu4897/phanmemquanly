@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý chuyến xe khác
@endsection

@section('content')
<div class="row" ng-controller="Common">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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
    var datatable;
    app.controller('Common', function ($scope, $http) {
        $scope.filter = {};

        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('otherDeliveryTrip.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', title: 'Tên'},
                {
                    data: 'license_plate', orderable: false,
                    title: 'BSX',
                    render: function(data) {
                        return data.name;
                    }
                },
                {data: 'status', title: 'Trạng thái'},
                {data: 'created_by', title: 'Người tạo'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'approved_time', title: 'Ngày duyệt'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên"},
                {
                    data: 'license_plate', search_type: "select", placeholder: "BSX",
                    column_data: @json(\App\Model\Common\Vehicle::getForSelect()).map(val => ({...val, name: val.license_plate.name}))
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Chờ hạch toán"}, {id: 2, name: "Đang tạo"},
                        {id: 3, name: "Đã hạch toán"},  {id: 4, name: "Đang chạy"},
                        {id: 6, name: "Không duyệt"}, {id: 7, name: "Đang hạch toán"}]
                },
                // {
                //     data: 'created_by', search_type: "select", placeholder: "Người tạo",
                //     column_data: EMPLOYEES
                // },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: true,
            create_link: "{{ route('otherDeliveryTrip.create') }}"
        })
    })
</script>
@include('partials.confirm')
@endsection
