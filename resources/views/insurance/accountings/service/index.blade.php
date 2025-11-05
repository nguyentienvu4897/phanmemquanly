@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách phiếu yêu cầu hạch toán dịch vụ cần mua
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
                    url: '{!! route('insurance.principleAccounting.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                        d.type = '{{ $_type }}';

                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã phiếu"},
                    {data: 'type', title: "Loại yêu cầu"},
                    {data: 'insurance_principle_accounting_request_code', title: "Phiếu yêu cầu"},
                    {data: 'insurance_principle_contract_code', title: "Số hợp đồng"},
                    {data: 'supplier_id', title: "Nhà cung cấp"},
                    {data: 'total_after_tax', title: "Tổng thanh toán"},
                    {data: 'created_by', title: "Người lập"},
                    {data: 'created_at', title: "Ngày lập"},
                    {data: 'accounting_date', title: "Ngày hạch toán"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {data: 'insurance_principle_contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                    {data: 'supplier_id', search_type: "select-ajax", placeholder: "Nhà cung cấp", url: '{{ route("suppliers.searchSupplierByKeywords") }}'},
                    {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {
                        data: 'type', search_type: "select", placeholder: "Loại yêu cầu",
                    column_data: @json(App\Model\Insurance\InsurancePrincipleAccounting::TYPES)
                    },
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Insurance\InsurancePrincipleAccounting::STATUSES)
                    },
                ],
                search_by_info: true,
                search_by_time: true,
                create_link: "{{ route('insurance.principleAccounting.create') }}",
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
