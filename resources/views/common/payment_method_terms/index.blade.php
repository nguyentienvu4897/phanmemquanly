@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý điều khoản thanh toán
@endsection

@section('content')
<div ng-cloak>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a href="{{ route('paymentMethodTerms.create') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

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
    let table = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('paymentMethodTerms.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'title', title: 'Tên'},
            {data: 'created_by', title: 'Người tạo'},
            {data: 'created_at', title: 'Ngày tạo'},
            {data: 'updated_by', title: 'Người sửa gần nhất'},
            {data: 'updated_at', title: 'Ngày sửa'},
            {data: 'action', orderable: false, title: 'Hành động'},
        ],
        search_columns: [
            {
                data: 'title',
                search_type: "text",
                placeholder: "Tên điều khoản"
            },
            {
                data: 'payment_method_id',
                search_type: "select",
                placeholder: "Thời gian thanh toán",
                column_data: RULE_CONTRACT_PAYMENT_METHODS
            },
            {
                data: 'created_by',
                search_type: "select",
                placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
            {
                data: 'updated_by',
                search_type: "select",
                placeholder: "Người sửa gần nhất",
                column_data: EMPLOYEES
            },
        ]
    }).datatable
</script>
@include('partials.confirm')
@endsection