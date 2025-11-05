@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách hợp đồng nguyên tắc mua bảo hiểm
@endsection

@section('content')
    <div ng-controller="ContractCreate" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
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
        app.controller('ContractCreate', function ($scope, $http) {
            $scope.search = {};

            var table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('insurance.principleContract.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                        d.type = '{{ $_type }}';

                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng"},
                    {data: 'contract_signing_date', title: "Ngày ký"},
                    {data: 'premium_rate', title: "Tỷ lệ phí"},
                    {data: 'supplier_id', title: "Công ty bảo hiểm"},
                    {data: 'created_at', title: "Ngày tạo"},
                    {data: 'created_by', title: "Người tạo"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'supplier_id', search_type: "select-ajax", placeholder: "Công ty bảo hiểm", url: '{{ route("suppliers.searchSupplierByKeywords") }}'},
                    {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {data: 'premium_rate', search_type: "currency", placeholder: "tỷ lệ phí"},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Insurance\InsurancePrincipleContract::TYPES)
                    },
                ],
                search_by_info: '{{$_type}}' == 'all',
                is_big_boss: @json(Auth::user()->can('Xem bảo hiểm theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem bảo hiểm theo công ty')),
                is_manager: @json(Auth::user()->can('Xem bảo hiểm theo phòng ban')),
                create_link: "{{ route('insurance.principleContract.create') }}",
            }).datatable;

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })
        });
    </script>
    @include('partials.confirm')
@endsection
