@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh mục xe
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('vehicles') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a href="{{ route('vehicle.create') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Biển số xe</th>
                                <th>Hãng xe</th>
                                <th>Phân loại xe</th>
                                <th>Model xe</th>
                                <th>Tải trọng</th>
                                <th>Sở hữu xe</th>
                                <th>Lái xe</th>
                                <th>Người tạo</th>
                                <th>Ngày tạo</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="text-search" data-column="license_plate"></th>
                                <th class="select-search" data-column="manufact"></th>
                                <th class="select-search" data-column="brand"></th>
                                <th class="select-search" data-column="model"></th>
                                <th class="select-search" data-column="payload"></th>
                                <th class="text-search" data-column="owner"></th>
                                <th></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th></th>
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
            created_by: @json(\App\Employee::getAll()),
            payload: @json(\App\Model\Common\VehiclePayload::getForSelect()),
            manufact: @json(\App\Model\Common\VehicleManufact::getForSelect()),
            brand: @json(\App\Model\Common\VehicleBrand::getForSelect()),
            model: @json(\App\Model\Common\VehicleModel::getForSelect()),
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('vehicle.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'license_plates', orderable: false},
                {data: 'manufact',  orderable: false},
                {data: 'brand', orderable: false},
                {data: 'model', orderable: false},
                {data: 'vehicle_payload_id'},
                {data: 'owner', orderable: false},
                {data: 'drivers', orderable: false},
                {data: 'created_by'},
                {data: 'created_at'},
                {data: 'action', orderable: false}
            ],
            initComplete: datatableInitComplete(),
            drawCallback: function() {
                saveSearch(datatable);
            }
        });
</script>
@include('partials.confirm')
@endsection
