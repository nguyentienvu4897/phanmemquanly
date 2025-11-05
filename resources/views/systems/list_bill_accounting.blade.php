@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách loại phiếu hạch toán
@endsection

@section('content')
    <div ng-controller="Order">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        {{-- <a data-toggle="modal" href="javascript:void(0)" --}} {{-- class="btn btn-info" ng-click="onAdd()">--}}
                            {{-- <i class="fa fa-plus"></i> Thêm mới--}}
                            {{-- </a>--}}
                        {{-- <button class="btn btn-primary export-button" data-href="">
                            <i class="fa fa-file-excel-o"></i>
                            Xuất excel
                        </button> --}}
                    </div>
                    <table id="table-list">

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

    </script>
    @include('partials.confirm')
    <script>
        app.controller('Order', function($scope, $http, $location, $sce) {
            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('system.listBillSearchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'name', orderable: false, title: "Loại phiếu"},
                    {data: 'type',orderable: false, title: "Phân loại"},
                    {data: 'accounting',orderable: false, title: "Hạch toán riêng"},
                ],
                search_columns: [
                    {
                        data: 'type', search_type: "select", placeholder: "Phân loại",
                        column_data: @json(\App\Model\Accounting\ListBillAccounting::TYPES)
                    },
                    {data: 'name', search_type: "text", placeholder: "Loại phiếu"},
                ],
            }).datatable;

        })
    </script>
@endsection
