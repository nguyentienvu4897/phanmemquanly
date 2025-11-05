@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .sum_box {
        position: relative;
    }
    .operator {
        font-size: 15px;
    }
</style>
@endsection

@section('title')
Danh sách báo giá
@endsection

@section('breadcrumb')
{{ Breadcrumbs::render('quotations') }}
@endsection

@section('content')
<div class="row" ng-controller="QuotationIndex">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block d-flex justify-content-between align-items-center">
                <div class="sum_box">
                    <h5>Vật tư - hàng hóa - thiết bị</h5>
                    <p class="mb-0 text-info"><% statistical.statistical_quotation.record_qty ?
                            ((statistical.statistical_quotation.record_qty + statistical.statistical_firm_quotation.record_qty) | number:0)
                            : 0 %> = <% statistical.statistical_quotation.payed_cost ? ( total_quotation_cost | number:0 ) : 0 %>đ</p>
                </div>
                <span class="operator">+</span>
                <div class="sum_box">
                    <h5>Thúc đẩy</h5>
                    <p class="mb-0 text-info"><% statistical.statistical_liquidation_quotation.record_qty ? (statistical.statistical_liquidation_quotation.record_qty | number:0) : 0 %> = <% statistical.statistical_liquidation_quotation.payed_cost ? (statistical.statistical_liquidation_quotation.payed_cost | number:0) : 0 %>đ</p>
                </div>
{{--                <span class="operator">+</span>--}}
{{--                <div class="sum_box">--}}
{{--                    <h5>Hãng</h5>--}}
{{--                    <p class="mb-0 text-info"><% statistical.statistical_firm_quotation.record_qty ? (statistical.statistical_firm_quotation.record_qty | number:0) : 0 %> = <% statistical.statistical_firm_quotation.payed_cost ? (statistical.statistical_firm_quotation.payed_cost | number:0) : 0 %>đ</p>--}}
{{--                </div>--}}
                <span class="operator">+</span>
                <div class="sum_box">
                    <h5>Dịch vụ bảo dưỡng, sửa chữa</h5>
                    <p class="mb-0 text-info"><% statistical.statistical_service_quotation.record_qty ? (statistical.statistical_service_quotation.record_qty | number:0) : 0 %> = <% statistical.statistical_service_quotation.payed_cost ? (statistical.statistical_service_quotation.payed_cost  | number:0) : 0 %>đ</p>
                </div>
                <span class="operator">+</span>
                <div class="sum_box">
                    <h5>Dự án - hãng</h5>
                    <p class="mb-0 text-info"><% statistical.statistical_project_quotation.record_qty ? ( statistical.statistical_project_quotation.record_qty | number:0) : 0 %> = <% statistical.statistical_project_quotation.payed_cost ? (statistical.statistical_project_quotation.payed_cost | number:0) : 0 %>đ</p>
                </div>
                <span class="operator">=</span>
                <div class="sum_box">
                    <h5>Tổng báo giá</h5>
                    <p class="mb-0 text-info"><% statistical.sum_record_qty ? (statistical.sum_record_qty | number:0) : 0 %> = <% statistical.sum_payed_cost ? (statistical.sum_payed_cost | number:0) : 0 %>đ</p>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-block">

                <table id="table-list">

                </table>
            </div>
        </div>
    </div>

    @include('quotations.partials.customerRegister')
    <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true" >
        <div class="modal-dialog modal-lg" style="width: 30%">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">In báo giá</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Mẫu in</label>
                        <select class="form-control" id="select2-print-template" ng-model="template_id" style="font-size: 15px">
                            <option value="">Chọn mẫu in</option>
                            <option ng-value="t.id" ng-repeat="t in templateOptions">
                                <% t.name %>
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <div class="border-checkbox-section" ng-if="quotation_type == 1 || quotation_type == 3">

                            <div class="border-checkbox-group border-checkbox-group-primary mr-2" ng-if="template_id != 117">
                                <input class="border-checkbox" type="checkbox" id="print_specifications">
                                <label class="border-checkbox-label m-0" for="print_specifications" style="font-size: 15px">In kèm bản thông số kỹ thuật</label>
                            </div>
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                                <label class="border-checkbox-label m-0" for="print_landscape" style="font-size: 15px">In khổ ngang</label>
                            </div>
                        </div>

                        <div class="border-checkbox-section" ng-if="quotation_type == 2">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2" ng-if="template_id != 117" style="font-size: 15px">
                                <input class="border-checkbox" type="checkbox" id="print_specifications">
                                <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
                            </div>
                        </div>

                        <div class="border-checkbox-section" ng-if="quotation_type == 4">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                               <input class="border-checkbox" type="checkbox" id="print_check_list">
                               <label class="border-checkbox-label m-0" for="print_check_list">In kèm checklist</label>
                           </div>

                           <div class="border-checkbox-group border-checkbox-group-primary">
                               <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                               <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
                           </div>
                       </div>
                       <div class="border-checkbox-section" ng-if="quotation_type == 5">
                            <div class="border-checkbox-group border-checkbox-group-primary my-1 mr-2">
                                <input class="border-checkbox" type="checkbox" id="extend">
                                <label class="border-checkbox-label m-0" for="extend">In thông số mở rộng</label>
                            </div>
                            <div class="border-checkbox-group border-checkbox-group-primary my-1 mr-2">
                                <input class="border-checkbox" type="checkbox" id="print_specifications">
                                <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
                            </div>
                            <div class="border-checkbox-group border-checkbox-group-primary my-1">
                                <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                                <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
                            </div>
                            <div class="border-checkbox-group border-checkbox-group-primary my-1">
                                <input class="border-checkbox" type="checkbox" id="print_group" ng-model="print_group">
                                <label class="border-checkbox-label m-0" for="print_group">In theo nhóm</label>
                            </div>
                        </div>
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
                        <select class="form-control" id="select2-print-template" ng-model="export_id">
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
                        <select class="form-control" id="select2-print-template" ng-model="type_order_id" style="font-size: 15px">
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

    <div class="modal fade" id="selectCreateQuotation" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="width: 30%">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Lập báo giá</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <select class="form-control select2-in-modal" ng-model="create_quotation_type" style="font-size: 15px">
                            <option value="">Chọn loại</option>
                            <option ng-value="t.id" ng-repeat="t in allQuotation">
                                <% t.name %>
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button ng-disabled="!create_quotation_type" type="button" class="btn btn-success btn-cons" ng-click="handleCreateQuotation()">
                            <i class="fa fa-print"></i> Tạo
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="selectTemplateFirmQuotationPrint" tabindex="-1" role="dialog" aria-hidden="true">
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
                            <option ng-value="t.id" ng-repeat="t in templateOptionsFirmQuotation"><% t.name %></option>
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
                        <button type="button" class="btn btn-success btn-cons" ng-click="handlePrintFirmQuotation()">
                            <i class="fa fa-print"></i> IN
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="selectTemplateFirmQuotationExport" tabindex="-1" role="dialog" aria-hidden="true">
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
                            <option ng-value="e.id" ng-repeat="e in exportOptionsFirmQuotation">
                                <% e.title %>
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="button" class="btn btn-success btn-cons" ng-click="handleExportFirmQuotation()">
                            <i class="fa fa-file-excel-o"></i> Xuất EXCEL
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
	let objDatatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('quotationAll.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
                d._type = "all";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số báo giá"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'customer_phone', orderable: false, title: "Số điện thoại"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'quotation_type', orderable: false, title: "Loại báo giá"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'approved_date', title: "Ngày duyệt"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số báo giá"},
			{data: 'customer_phone', search_type: "text", placeholder: "Số điện thoại"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},

            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(App\Services\Sale\QuotationAllService::getStatus())
			},
            {
				data: 'quotation_type', search_type: "select", placeholder: "Loại báo giá",
				column_data: @json(App\Services\Sale\QuotationAllService::getQuotationType())
			},

            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_info: "{{auth()->user()->can('Xem tất cả báo giá')}}",
		search_by_time: true,
        create_link: '#',
	});

    $('#select2-print-template').select2({
        dropdownParent: $('#selectTemplatePrint')
    });

    $(document).ready(function () {
        $(document).on('click', '.print-extra-content', function (event) {
            event.preventDefault();
            const type = $(this).data('type');
            const price = $(this).data('price');
            const id = $(this).data('id');
            const options = getVatOptions(id, type);
            const url = $(this).attr('href');
            if(options && options.length > 1) {
                const title = price ? 'In Phụ lục thông số kỹ thuật có giá' : 'In thông số đầy đủ';
                let buttons;
                if (type === 'detail') {
                    buttons = options.map(tab => `<a href="${url}?type=${type}&price=${price ? price : ''}&tab_id=${tab.id}" class="btn btn-primary mr-2"> ${tab.name}</a>`)
                } else  {
                    buttons = options.map(vat_percent => `<a href="${url}?type=${type}&price=${price ? price : ''}&vat_percent=${vat_percent}" class="btn btn-primary mr-2"> ${Math.round(vat_percent)}%</a>`)
                }

                buttons.unshift(`<a href="${url}?type=${type}&price=${price ? price : ''}" class="btn btn-primary mr-2"> Tổng hợp</a>`)
                genModalContentAndOpen(title, type === 'detail' ? 'Chọn nhóm hàng hóa' : 'Chọn nhóm VAT', buttons);
            } else {
                location.href = `${url}?type=${type}&price=${price ? price : ''}`;
            }
        })

        function genModalContentAndOpen(title, content, buttons)
        {
            $('#selectOptionModal h4.title').text(title);
            $('#selectOptionModal h4.content').text(content);
            $('#selectOptionModal .option-list').html(buttons);
            $('#selectOptionModal').modal('show');
        }

        function getVatOptions(id, type)
        {
            let options = [];
            sendRequest({
                type: 'GET',
                url: `/admin/quotation_all/${id}/getVatOptions?type=${type}`,
                async: false,
                success: function(response) {
                    if (response.success) {
                        options = response.data;
                    }
                }
            }, null)
            return options;
        }


    });

    getStatistical = function () {
        let statistical = [];
        sendRequest({
            type: 'GET',
            url: `/admin/quotation_all/getStatistical`,
            data: objDatatable.getSavedSearch(),
            async: false,
            success: function(response) {
                if (response.success) {
                    statistical = response.data;
                    console.log(statistical);
                }
            }
        }, null);
        return statistical;
    }
    let statistical = getStatistical();

	app.controller('QuotationIndex', function ($scope) {
		@include('quotations.partials.customerRegisterJs')
        $scope.statistical = statistical;
        $scope.total_quotation_cost = parseFloat(statistical.statistical_quotation.payed_cost) + parseFloat(statistical.statistical_firm_quotation.payed_cost);
        console.log($scope.statistical);
        $scope.printTemplateOptions = {};
        $scope.templateOptions = {};
        $scope.template_id = '';
        $scope.export_id = '';
        $scope.type_order_id = '';

        $scope.can_create_contract = null;
        $scope.can_sale_order = null;
        $scope.can_ruler_contract = null;

        $scope.exportOptions = [
            {
                id: 1,
                title: 'Xuất Excel khổ dọc',
                url: '{{ route('quotation.exportExcel', ['id' => 'quotationId', 'orientation' => 'portrait']) }}'
            },
            {
                id: 2,
                title: 'Xuất Excel khổ ngang',
                url: '{{ route('quotation.exportExcel', ['id' => 'quotationId', 'orientation' => 'landscape']) }}'
            },
            {
                id: 3,
                title: 'Xuất Excel Phụ lục',
                url: '{{ route('quotation.exportExtraContentExcel', ['id' => 'quotationId']) }}'
            }
        ];
        $scope.exportOptionsFirmQuotation = [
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
        $scope.allQuotation = @json(App\Services\Sale\QuotationAllService::getQuotationType());
        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                url += `&template_id=${$scope.template_id}`;

                if ($('#extend').is(':checked')) {
                    url += '&extend=1';
                }

                if ($scope.template_id != 117 && $('#print_specifications').is(':checked')) {
                    url += '&print_specifications=1';
                }

                if ($scope.print_landscape) {
                    url += '&print_type=landscape';
                }

                if ($('#print_check_list').is(':checked')) {
                    url += '&print_check_list=1';
                }

                if ($scope.print_group) {
                    url += '&print_group=1';
                }
                window.open(url, '_blank').focus();
            }
        }

        $(document).on('click', '.print-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $scope.quotation_type = $(this).data('type');
            if ($scope.quotation_type == 1 || $scope.quotation_type == 3) {
                $scope.printTemplateOptions = {
                    '111': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 1]) }}',
                    '112': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 2]) }}',
                    '113': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 1]) }}&extend=1',
                    '114': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 2]) }}&extend=1',
                    '115': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 1]) }}&not_show_attribute=1',
                    '116': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 2]) }}&not_show_attribute=1',
                    '117': '{{ route('quotation.printSpecifications', ['id' => 'quotationId']) }}?',
                    '134': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 3]) }}',
                    '136': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 3]) }}'
                };
            } else if ($scope.quotation_type == 2) {
                $scope.printTemplateOptions = {
                    '128': '{{ route('liquidationQuotation.printMerchandisePromoteSale', ['id' => 'quotationId', 'template_type' => 1]) }}',
                    '129': '{{ route('liquidationQuotation.printMerchandisePromoteSale', ['id' => 'quotationId', 'template_type' => 2]) }}'
                };
            } else if ($scope.quotation_type == 4) {
                $scope.printTemplateOptions = {
                    '134': '{{ route('serviceQuotation.print-template', ['id' => 'quotationId', 'template_type' => 1]) }}',
                    '135': '{{ route('serviceQuotation.print-template', ['id' => 'quotationId', 'template_type' => 2]) }}'
                };
            } else {
                $scope.printTemplateOptions = {
                    '130': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
                    '131': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}'
                };
            }
            $scope.getTemplateOptions();
            $('#selectTemplatePrint').modal('show');
            $scope.$applyAsync();

        })

        $scope.getTemplateOptions = function () {
            sendRequest({
                type: 'GET',
                url: `/admin/quotation_all/getTemplateOptions?quotation_type=${$scope.quotation_type}`,
                success: function(response) {
                    if (response.success) {
                        $scope.templateOptions = response.data;
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning('Thêm khách hàng thất bại');
                    }
                }
            }, $scope);
        }

        $scope.handleCreateOrder = function () {
            if ($scope.type_order_id) {
                let o = $scope.typeOrderContract.find(e => e.id == $scope.type_order_id)
                let url = o.url.replace('quotationId', $scope.quotationId);
                window.open(url, '_blank').focus();
            }
        }

        $(document).on('click', '.create-order-contract', function (event) {

            event.preventDefault();
            $scope.quotationId = $(this).data('id');

            $scope.can_create_contract = $(this).data('can_create_contract');
            $scope.can_sale_order = $(this).data('can_sale_order');
            $scope.can_ruler_contract = $(this).data('can_ruler_contract');
            $scope.quotation_type = $(this).data('type');

            $scope.typeOrderContract = [];
            let route_create_contract = '{{ route('contractCreate') }}'+`?quotation=${$scope.quotationId}`;
            let route_create_sale_order = '{{ route('saleOrder.create')}}'+`?quotation=${$scope.quotationId}`;
            if ($scope.quotation_type == 2) {
                route_create_contract = '{{  route('liquidationContractCreate') }}'+`?quotation=${$scope.quotationId}`;
                route_create_sale_order = '{{ route('liquidationOrder.create') }}'+`?quotation=${$scope.quotationId}`;
            }
            if($scope.can_create_contract == 1) {
                $scope.objCreateContract =   {
                    id: 1,
                    title: 'Tạo hợp đồng',
                    url: route_create_contract
                };
                $scope.typeOrderContract.push($scope.objCreateContract);
            }
            if( $scope.can_sale_order == 1) {
                $scope.objCreateSaleOrder =   {
                    id: 2,
                    title: 'Tạo đơn hàng',
                    url: route_create_sale_order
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

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let o = $scope.exportOptions.find(e => e.id == $scope.export_id)
                let url = o.url.replace('quotationId', $scope.quotationId);
                window.open(url, '_blank').focus();
            }
        }

        $(document).on('click', '.export-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $scope.$applyAsync();
            $('#selectTemplateExport').modal('show')
        })

        $scope.handleCreateQuotation = function () {
            if (!$scope.create_quotation_type) {
                toastr.warning('Chưa chọn loại báo giá');
                return false;
            }
            let indexQuotation = $scope.allQuotation.findIndex(val => val.id == $scope.create_quotation_type);
            let quotation = $scope.allQuotation[indexQuotation];
            let create_route = quotation.create_route;
            window.location.href = create_route;
        }

        $(document).on('click', '.btn-add', function (e) {
            e.preventDefault();
            $('#selectCreateQuotation').modal('show');
        });

        $(document).on('click', '.search-button', function (e) {
            $scope.statistical = getStatistical();
            $scope.$applyAsync();
        });

        $(document).on('click', '.remove-tag', function (e) {
            $scope.statistical = getStatistical();
            $scope.$applyAsync();
        });

        $scope.printTemplateOptionsFirmQuotation = {
            '130': '{{ route('firmQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '131': '{{ route('firmQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}',
        }
        $scope.templateOptionsFirmQuotation = @json($merchandiseTemplates);

        $scope.handlePrintFirmQuotation = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptionsFirmQuotation[$scope.template_id].replace('quotationId', $scope.quotationId);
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
                window.open(url, '_blank').focus();
            } else {
                toastr.warning('Vui lòng chọn mẫu in.');
            }
        }


        $(document).on('click', '.print-firm-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $('#selectTemplateFirmQuotationPrint').modal('show');
            $scope.$applyAsync();
        })

        $(document).on('click', '.export-firm-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $scope.$applyAsync();
            $('#selectTemplateFirmQuotationExport').modal('show')
        })

        $scope.handleExportFirmQuotation = function () {
            if ($scope.export_id) {
                let o = $scope.exportOptionsFirmQuotation.find(e => e.id == $scope.export_id)
                let url = o.url.replace('quotationId', $scope.quotationId);
                window.open(url, '_blank').focus();
            }
        }

    });
</script>
@include('partials.confirm')
@endsection
