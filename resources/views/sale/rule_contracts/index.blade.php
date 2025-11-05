@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Danh sách hợp đồng nguyên tắc hàng hóa - vật tư - thiết bị
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('rule_contracts') }}
@endsection

@section('content')

    <div class="row" ng-controller="Rule-Contract">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row mb-1">
                        <div class="col-md-12 text-right">
                            <a href="{{ route('ruleContract.create') }}" class="btn btn-info"><i class="fa fa-plus"></i>
                                Thêm mới </a>
                        </div>
                    </div>
                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>


        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In hợp đồng nguyên tắc</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in printOptions"><% t.title %></option>
                            </select>
                        </div>

                        <div class="form-group">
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
    @include('partials.contracts.chooseExtra')
    @include('partials.contracts.validApproveRequest')
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('contract.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                    d.contract_type = "{{ \App\Contract::HOP_DONG_NGUYEN_TAC }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số hợp đồng"},
                {data: 'customer_id', orderable: false, title: "Khách hàng"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'approver', orderable: false, title: "Người duyệt"},
                {data: 'approved_date', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
                {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\RuleContract::STATUSES)
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_info: "{{ $type }}" == 'all',
            search_by_time: true
        }).datatable;

        app.controller('Rule-Contract', function ($scope) {
            $scope.printOptions = [
                {
                    id: 1,
                    title: 'In hợp đồng',
                    url: '{{ route('contract.print', ['id' => 'contractId']) }}'
                },
                {
                    id: 2,
                    title: 'In phụ lục',
                    url: '{{ route('contract.printScheduleProduct', ['id' => 'contractId']) }}'
                }
            ];

            $(document).on('click', '.print-contract', function (event) {
                event.preventDefault();
                $scope.type = 'word';
                $scope.contractId = $(this).data('id');
                $scope.quotations = $(this).data('quotations');
                $scope.contractType = $(this).data('contract_type');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $(document).on('click', '.export-contract', function (event) {
                event.preventDefault();
                $scope.type = 'excel';
                $scope.contractId = $(this).data('id');
                $scope.quotations = $(this).data('quotations');
                $scope.$applyAsync();
                $('#selectTemplateExport').modal('show')
            })

            $scope.handlePrint = function () {
                let templateHDDL = '{{\App\Model\Common\ReportTemplate::HOP_DONG_MUA_BAN_HANG_HOA_DAI_LY_CAP_1_2}}';
                let urls = [];
                if ($scope.template_id) {
                    if ($scope.template_id == 1) {
                        let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                        let url = o.url.replace('contractId', $scope.contractId);
                        urls.push(url);

                        if ($scope.contractType == templateHDDL) {
                            let urlSchedule = '{{ route('contract.printScheduleProduct', ['id' => 'contractId']) }}';
                            urlSchedule = urlSchedule.replace('contractId', $scope.contractId);
                            urls.push(urlSchedule);
                        }

                    } else {
                        if ($scope.contractType == templateHDDL) {
                            let urlSchedule = '{{ route('contract.printScheduleProduct', ['id' => 'contractId']) }}';
                            urlSchedule = urlSchedule.replace('contractId', $scope.contractId);
                            urls.push(urlSchedule);
                        } else {
                            let urlSchedule = '{{ route('ruleContract.printExtraContentProduct', ['id' => 'contractId']) }}';
                            urlSchedule = urlSchedule.replace('contractId', $scope.contractId);
                            urls.push(urlSchedule);
                        }
                    }

                    $.each(urls, function (i) {
                        window.open(urls[i]);
                    })
                }
            }

            $scope.handleExport = function () {
                if ($scope.export_id) {
                    let o = $scope.exportOptions.find(e => e.id == $scope.export_id)
                    let url = o.url.replace('contractId', $scope.contractId);
                    window.open(url, '_blank').focus();
                }
            }

            $scope.chooseContent = function (index) {
                let o, url;
                if ($scope.type === 'excel') {
                    o = $scope.exportOptions.find(e => e.id == $scope.export_id)
                    url = o.url.replace('contractId', $scope.contractId) + `?index=${index}`;
                } else {
                    o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    url = o.url.replace('contractId', $scope.contractId) + `&index=${index}`;
                }

                window.open(url, '_blank').focus();
            }

        });
    </script>
    @include('partials.contracts.js.validApproveRequestJs')
    @include('partials.confirm')
@endsection
