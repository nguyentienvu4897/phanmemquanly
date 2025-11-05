@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
@if ($quotation_type == 'cost-fix')
Danh sách báo giá sửa chữa và vật tư thay thế
@else
Danh sách báo giá
@endif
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
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2" ng-if="template_id != 117">
                                <input class="border-checkbox" type="checkbox" id="print_specifications">
                                <label class="border-checkbox-label m-0" for="print_specifications" style="font-size: 15px">In kèm bản thông số kỹ thuật</label>
                            </div>
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                                <label class="border-checkbox-label m-0" for="print_landscape" style="font-size: 15px">In khổ ngang</label>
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
    let quotationType = '{{$quotation_type}}';
	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('quotation.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
				d.quotation_type = quotationType === 'cost-fix'  ? "{{ \App\Quotation::SUA_CHUA }}" : "{{ \App\Quotation::THUONG }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số báo giá"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'customer_phone', orderable: false, title: "Số điện thoại"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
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
				column_data: [{id: 1, name: "Đã duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Hết hiệu lực"}]
			},

            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true,
        create_link: '{{ route('quotationCreate'). ($quotation_type == 'cost-fix' ? '?quotation_type=cost-fix' : '') }}',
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
		@include('quotations.partials.customerRegisterJs')
        $scope.printTemplateOptions = {
            '111': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '112': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 2]) }}',
            '113': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 1]) }}&extend=1',
            '114': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 2]) }}&extend=1',
            '115': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 1]) }}&not_show_attribute=1',
            '116': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 2]) }}&not_show_attribute=1',
            '117': '{{ route('quotation.printSpecifications', ['id' => 'quotationId']) }}?',
            '134': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 3]) }}',
            '136': '{{ route('quotation.printMerchandise', ['id' => 'quotationId', 'template_type' => 3]) }}',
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
        $scope.typeOrderContract = [];
        $scope.objCreateContract = {};
        $scope.objCreateSaleOrder = {};
        $scope.objCreateRuleContract = {};

        $scope.quotationId = null;
        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                url += `&template_id=${$scope.template_id}`;

                if ($scope.template_id != 117 && $('#print_specifications').is(':checked')) {
                    url += '&print_specifications=1';
                }

                if ($scope.print_landscape) {
                    url += '&print_type=landscape';
                }
                window.open(url, '_blank').focus();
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
            $('#selectTemplatePrint').modal('show')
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
