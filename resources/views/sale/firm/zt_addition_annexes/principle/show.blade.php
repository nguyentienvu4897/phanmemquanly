@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
@endsection
@section('title')
    Chi tiết phụ lục bổ sung hợp đồng nguyên tắc: {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="ContractShow">
        @include('sale.firm.zt_addition_annexes.principle.form')

        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In hợp đồng</h4>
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

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContractAdditionAnnex')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContractAdditionAnnex(@json($data), {mode: 'edit', scope: $scope});
            $scope.price_types = price_types;
            $scope.form.parent_contract = @json($parent_contract);
            $scope.form.firm_quotation_id = {{ $firm_quotation->id }};
            $scope.form.firm_quotation_code = '{{ $firm_quotation->code }}';
            $scope.form.isShow = true;
        });
        $(document).on('click', '.nav-quotation-detail .nav-link', function () {
            let href = $(this).attr('href');
            if ($(`${href} .nav-item`).length) {
                $(`${href} .nav-link:first`).addClass('active')
                $(`${href} .tab-pane:first`).addClass('active')
            }
        })
    </script>
@endsection
