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
                <table id="table-list">
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
        created_by: @json(\App\Employee::getAll()),
        vehicle_id: @json(\App\Model\Common\Vehicle::getForSelect()).map(val => ({...val, name: val.license_plate.name})),
        status: [{id: 1, name: "Chờ hạch toán"}, {id: 2, name: "Đang tạo"},
            {id: 3, name: "Đã hạch toán"},  {id: 4, name: "Đang chạy"},
            {id: 6, name: "Không duyệt"}, {id: 7, name: "Đang hạch toán"}]
    };

    let tableElement = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('otherDeliveryTrip.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = '{{$type}}';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT', className: 'text-center'},
            {data: 'code', title: 'Số phiếu'},
            {data: 'name', title: 'Chuyến xe'},
            {data: 'vehicle_id', title: 'BSX'},
            {data: 'supplier', title: 'Nhà cung cấp'},
            {data: 'status', title: 'Trạng thái', className: 'text-center'},
            {data: 'created_by', title: 'Người tạo'},
            {data: 'created_at', title: 'Ngày tạo'},
            {data: 'approved_time', title: 'Ngày duyệt'},
            {data: 'action', orderable: false, title: 'Hành động', className: 'text-center'},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số phiếu"},
            {data: 'name', search_type: "text", placeholder: "Chuyến xe"},
            {data: 'vehicle_id', search_type: "select", placeholder: "BSX", column_data: column_data.vehicle_id},
            {data: 'status', search_type: "select", placeholder: "Trạng thái", column_data: column_data.status},
            {data: 'created_by', search_type: "select", placeholder: "Người tạo", column_data: column_data.created_by},
        ],
        search_by_time: true,
        create_link: "{!! route('otherDeliveryTrip.create') !!}",
        print_link: "{!! route('otherDeliveryTrip.printList') !!}",
        export_link: "{!! route('otherDeliveryTrip.exportList') !!}",
    }).datatable;
    app.controller('Common', function ($scope, $http) {

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.location.href = $(this).attr('href') + "?" + $.param(data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })
    })
</script>
@include('partials.confirm')
@endsection
