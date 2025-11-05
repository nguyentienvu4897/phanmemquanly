@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách báo giá {{ \App\Model\Sale\Firm\Quotation\FirmQuotation::TITLE[$quotation_type] }}
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('quotations') }}
@endsection

@section('content')
    <div class="row" ng-controller="QuotationIndex">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">


                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>

        @include('quotations.partials.customerRegister')


        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In báo giá</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in templateOptions"><% t.name %></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="print_short" ng-model="print_short">
                                    <label class="border-checkbox-label m-0" for="print_short">In ngắn gọn</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="extend" ng-model="extend">
                                    <label class="border-checkbox-label m-0" for="extend">In thông số mở rộng</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="print_specifications" ng-model="print_specifications">
                                    <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                                    <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
                                </div>
{{--                                <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                    <input class="border-checkbox" type="checkbox" id="print_group" ng-model="print_group">--}}
{{--                                    <label class="border-checkbox-label m-0" for="print_group">In theo nhóm</label>--}}
{{--                                </div>--}}
                            </div>
                        </div>

                        <div class="form-group form-print">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint(true)" ng-disabled="loading">
                                <span ng-if="!loading">Chia sẻ</span>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                            </button>

                            <span ng-if="path_pdf">
                                <div class="zalo-share-button" data-href="<% path_pdf %>"
                                     data-oaid="3228852600393279210" data-layout="1" data-color="blue"
                                     data-customize="false">
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="selectTemplateExport" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Xuất Excel</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu excel</label>
                            <select class="form-control" id="select2-export-template" ng-model="export_id">
                                <option value="">Chọn mẫu excel</option>
                                <option ng-value="e.id" ng-repeat="e in exportOptions">
                                    <% e.title %>
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                                <i class="fa fa-file-excel-o"></i> Xuất EXCEL
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="selectOrderContract" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="width: 30%">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Lập đơn hàng, hợp đồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <select class="form-control" id="select2-contract-template" ng-model="type_order_id" style="font-size: 15px">
                                <option value="">Chọn loại</option>
                                <option ng-value="t.id" ng-repeat="t in typeOrderContract">
                                    <% t.title %>
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handleCreateOrder()">
                                <i class="fa fa-print"></i> Tạo
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        @include('sale.firm.quotations.partials.customerRegister')

    </div>

@endsection

@section('modal')

@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let quotationType = 1;
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('firmQuotation.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                    d.quotation_type = "{{ $quotation_type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số báo giá"},
                {data: 'customer_id', orderable: false, title: "Khách hàng"},
                {data: 'customer_phone', orderable: false, title: "Số điện thoại"},
                {data: 'total_after_vat', title: "Tổng thanh toán"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số báo giá"},
                {data: 'customer_phone', search_type: "text", placeholder: "Số điện thoại"},
                {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
                {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},

                {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Đang tạo"}, {id: 2, name: "Đã duyệt"}, {id: 3, name: "Đã lập hợp đồng"}, {id: 4, name: "Hết hiệu lực"}]
                },

                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_info: "{{ $type }}" === 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả báo giá')),
            is_boss: @json(Auth::user()->can('Xem báo giá công ty')),
            is_manager: @json(Auth::user()->can('Xem báo giá phòng')),
            @if($canCreate)
            create_link: '{{ route('firmQuotation.create', ['quotation_type' => $quotation_type]) }}',
            @endif
            export_link: '{{ route('quotation.exportExcelList') }}',
            export_pdf_link: '{{ route('quotation.exportPDFList') }}'
        }).datatable;

        $('#select2-print-template').select2({
            dropdownParent: $('#selectTemplatePrint')
        });
        $('#select2-export-template').select2({
            dropdownParent: $('#selectTemplateExport')
        });

        $('#select2-contract-template').select2({
            dropdownParent: $('#selectOrderContract')
        });

        app.controller('QuotationIndex', function ($scope) {
            @include('sale.firm.quotations.partials.customerRegisterJs')
                $scope.printTemplateOptions = {
                '130': '{{ route('firmQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
                '131': '{{ route('firmQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}',
            }
            $scope.templateOptions = @json($merchandiseTemplates);
            console.log($scope.templateOptions);
            $scope.template_id = '';
            $scope.export_id = '';
            $scope.type_order_id = '';

            $scope.can_create_contract = null;
            $scope.can_sale_order = null;
            $scope.can_ruler_contract = null;

            $scope.exportOptions = [
                {
                    id: 1,
                    title: 'Xuất tổng hợp',
                    url: '{{ route('firmQuotation.exportExcel', ['id' => 'quotationId']) }}'
                },
                {
                    id: 2,
                    title: 'Xuất chi tiết',
                    url: '{{ route('firmQuotation.exportExcel', ['id' => 'quotationId', 'export_detail' => true]) }}'
                },
            ];
            $scope.typeOrderContract = [];
            $scope.objCreateContract = {};
            $scope.objCreateSaleOrder = {};
            $scope.objCreateRuleContract = {};

            $scope.quotationId = null;

            $scope.share = false;
            $scope.loading = false;
            $scope.handlePrint = function (getLink = false) {
                $scope.share = false;
                if ($scope.template_id) {
                    let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                    url += `&template_id=${$scope.template_id}`;

                    if ($scope.template_id != 117 && $('#print_specifications').is(':checked')) {
                        url += '&print_specifications=1';
                    }

                    if ($scope.print_landscape) {
                        url += '&print_type=landscape';
                    }

                    if ($scope.print_short) {
                        url += '&print_short=1';
                    }

                    if ($scope.extend) {
                        url += '&extend=1';
                    }
                    if(getLink) {
                        url += '&get_link=1';
                        $scope.loading = true;
                        $.ajax({
                            type: 'GET',
                            url: url,
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            success: function(response) {
                                if (response.success) {
                                    $scope.share = true;
                                    $scope.path_pdf = response.data.path;
                                    console.log( $scope.path_pdf);
                                    console.log(response.data);
                                    // $('.zalo-share-button').attr('data-href',  $scope.path_pdf);
                                    toastr.success(response.message);
                                    $scope.loading = false;
                                    $scope.$apply();
                                    ZaloSocialSDK.reload();
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading = false;
                                $scope.$apply();
                            }
                        });
                        console.log(1);
                    }else {
                        window.open(url, '_blank').focus();
                    }

                } else {
                    toastr.warning('Vui lòng chọn mẫu in.');
                }
            }

            $scope.handleCreateOrder = function () {
                if ($scope.type_order_id) {
                    let o = $scope.typeOrderContract.find(e => e.id == $scope.type_order_id)
                    let url = o.url.replace('quotationId', $scope.quotationId);
                    window.open(url, '_blank').focus();
                }
            }


            $scope.handleExport = function () {
                if ($scope.export_id) {
                    let o = $scope.exportOptions.find(e => e.id == $scope.export_id)
                    let url = o.url.replace('quotationId', $scope.quotationId);
                    window.open(url, '_blank').focus();
                }
            }

            $(document).on('click', '.print-quotation', function (event) {
                event.preventDefault();
                $scope.quotationId = $(this).data('id');
                $scope.path_pdf = null;
                $scope.$apply();
                ZaloSocialSDK.reload();
                $('#selectTemplatePrint').modal('show');
                $scope.$applyAsync();
            })

            $(document).on('click', '.create-order-contract', function (event) {

                event.preventDefault();
                $scope.quotationId = $(this).data('id');

                $scope.can_create_contract = $(this).data('can_create_contract');
                $scope.can_sale_order = $(this).data('can_sale_order');
                $scope.can_ruler_contract = $(this).data('can_ruler_contract');

                $scope.typeOrderContract = [];

                if( $scope.can_create_contract == 1) {
                    $scope.objCreateContract =   {
                        id: 1,
                        title: 'Tạo hợp đồng',
                        url: '{{ route('contractCreate') . '?quotation=' . 'quotationId' }}'
                    };
                    $scope.typeOrderContract.push($scope.objCreateContract);
                }

                if( $scope.can_sale_order == 1) {
                    $scope.objCreateSaleOrder =   {
                        id: 2,
                        title: 'Tạo đơn hàng',
                        url: '{{ route('saleOrder.create') . '?quotation=' . 'quotationId' }}'
                    };
                    $scope.typeOrderContract.push($scope.objCreateSaleOrder);

                }

                if( $scope.can_ruler_contract == 1) {
                    $scope.objCreateRuleContract = {
                        id: 3,
                        title: 'Tạo hợp đồng nguyên tắc',
                        url: '{{route('ruleContract.create') . '?quotation=' . 'quotationId' }}'
                    };
                    $scope.typeOrderContract.push($scope.objCreateRuleContract);

                }

                $scope.$applyAsync();
                $('#selectOrderContract').modal('show')
            })


            $(document).on('click', '.export-quotation', function (event) {
                event.preventDefault();
                $scope.quotationId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplateExport').modal('show')
            })
        });

    </script>
    @include('partials.confirm')
@endsection
