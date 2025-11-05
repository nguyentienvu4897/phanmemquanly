@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý công ty
@endsection

@section('breadcrumb')
{{ Breadcrumbs::render('companies') }}
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('company.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="company_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã</th>
                            <th>Tên công ty</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Trạng thái</th>
                            <th></th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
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
    var tableElement = $('#company_list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('company.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
				{data: 'code'},
                {data: 'name'},
                {data: 'updated_at'},
                {data: 'updated_by', orderable: false},
                {data: 'status'},
                {data: 'config_settlement_period'},
                {data: 'action', orderable: false}
            ],
            columnDefs: [{
                targets: [0],
                sortable: false,
                searchable: false
            }]
        });
</script>
@include('partials.confirm')
@endsection
