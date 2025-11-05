@extends('layouts.app')

@section('title')
Quản lý mẫu in
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('templates') }}
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
    href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <table class="table table-hover table-condensed table-bordered table-head-border" id="template-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên mẫu in</th>
                            <th>Mã</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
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
    var tableElement = $('#template-list');
    tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: '{!! route('template.searchData') !!}',
        language: i18nDataTable,
        columns: [
            { data: 'DT_RowIndex', orderable: false },
            { data: 'name' },
            { data: 'code' },
            { data: 'updated_at' },
            { data: 'created_by', orderable: false },
            { data: 'action', orderable: false }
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
