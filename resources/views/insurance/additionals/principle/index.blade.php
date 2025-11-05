@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách phục lục bổ sung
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
                    url: '{!! route('insurance.principleAdditional.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                        d.type = '{{ $_type }}';

                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'additional_code', title: "Số phục lục"},
                    {data: 'insurance_principle_form_code', title: "Số đơn gốc"},
                    {data: 'contract_code', title: "Số hợp đồng"},
                    {data: 'supplier_id', title: "Công ty bảo hiểm"},
                    {data: 'created_at', title: "Ngày tạo"},
                    {data: 'created_by', title: "Người tạo"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {data: 'additional_code', search_type: "text", placeholder: "Số phục lục"},
                    {data: 'insurance_principle_form_code', search_type: "text", placeholder: "Số đơn gốc"},
                    {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'supplier_id', search_type: "select-ajax", placeholder: "Công ty bảo hiểm", url: '{{ route("suppliers.searchSupplierByKeywords") }}'},
                    {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Insurance\InsurancePrincipleAdditional::TYPES)
                    },
                ],
                create_link: "{{ route('insurance.principleAdditional.create') }}",
                print_link: "{{ route('insurance.principleAdditional.printList') }}",
                export_link: "{{ route('insurance.principleAdditional.exportList') }}",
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
