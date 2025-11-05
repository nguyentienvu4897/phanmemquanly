@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách mã màu
@endsection

@section('content')
    <div class="row" ng-controller="CodeColors">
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

        app.controller('CodeColors', function ($scope, $http) {
            $scope.search = {};
            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('codeColor.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'code', title: 'Mã màu'},
                    {data: 'name', title: 'Tên màu'},
                    {data: 'created_by', title: 'Người lập'},
                    {data: 'created_at', title: 'Ngày lập'},
                    {data: 'updated_by', title: 'Người sửa'},
                    {data: 'updated_at', title: 'Ngày sửa'},
                    {data: 'status', title: 'Trạng thái'},
                    {data: 'action', orderable: false, title: 'Hành động'},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã màu"},
                    {data: 'name', search_type: "text", placeholder: "Tên màu"},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: [{id: 1, name: "hoạt động"}, {id: 2, name: "khóa"}]
                    },
                ],
                @if (auth()->user()->can('Thêm mã màu'))
                    create_link: "{{ route('codeColorCreate') }}",
                @endif
                print_link: "{{ route('codeColor.printList') }}",
                export_link: "{{ route('codeColor.exportList') }}"
            }).datatable;

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

        })
    </script>
    @include('partials.confirm')
@endsection
