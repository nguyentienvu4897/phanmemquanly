@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách đơn bảo hiểm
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

        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In đơn bảo hiểm</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option value="1">Đơn bảo hiểm - mẫu 1</option>
                                <option value="2">Đơn bảo hiểm - mẫu 2</option>
                            </select>
                        </div>

                        <div class="form-group form-print">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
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
            $scope.principleFormId = 0;
            $scope.template_id = '';
            var table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('insurance.principleForm.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                        d.type = '{{ $_type }}';

                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số đơn"},
                    {data: 'contract_code', title: "Số hợp đồng"},
                    {data: 'premium_rate', title: "Tỷ lệ phí"},
                    {data: 'supplier_id', title: "Công ty bảo hiểm"},
                    {data: 'created_at', title: "Ngày tạo"},
                    {data: 'created_by', title: "Người tạo"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số đơn"},
                    {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'supplier_id', search_type: "select-ajax", placeholder: "Công ty bảo hiểm", url: '{{ route("suppliers.searchSupplierByKeywords") }}'},
                    {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Insurance\InsurancePrincipleForm::TYPES)
                    },
                    {data: 'premium_rate', search_type: "text", placeholder: "tỷ lệ phí"},
                ],
                // create_link: "{{ $_type == 'create' ?  route('insurance.principleForm.create') : false }}",
                create_link: "{{ route('insurance.principleForm.create') }}",
                print_link: "{{ route('insurance.principleForm.printList') }}",
                export_link: "{{ route('insurance.principleForm.exportList') }}",
            }).datatable;

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $scope.handlePrint = function () {
                let url = "{{ route('insurance.principleForm.print', ['id' => 'principleFormId']) }}?";
                url = url.replace('principleFormId', $scope.principleFormId);

                if ($scope.template_id) {

                    if ($scope.template_id == 1) {
                        url += '&print_type=form_1';
                    }

                    if ($scope.template_id == 2) {
                        url += '&print_type=form_2';
                    }
                    window.open(url, '_blank').focus();
                } else {
                    toastr.warning('Vui lòng chọn mẫu in');
                }
            }

            $(document).on('click', '.print-principleForm', function (event) {
                event.preventDefault();
                $scope.principleFormId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

        });
    </script>
    @include('partials.confirm')
@endsection
