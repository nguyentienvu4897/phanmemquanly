@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách báo giá hàng thúc đẩy bán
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

	@include('sale.liquidation_quotations.partials.customerRegister')

    <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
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
                            <option ng-value="t.id" ng-repeat="t in templateOptions"><% t.name %></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2" ng-if="template_id != 117" style="font-size: 15px">
                                <input class="border-checkbox" type="checkbox" id="print_specifications">
                                <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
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
                            <option ng-value="t.id" ng-repeat="t in typeOrderContract"><% t.title %></option>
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

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('quotation.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
				d.quotation_type = "{{ \App\Quotation::THANH_LY }}";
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
				column_data: [{id: 1, name: "Đã duyệt"}, {id: 3, name: "Đang tạo"}]
			},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		create_link: "{{ route('liquidationQuotationCreate') }}",
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true
	}).datatable;

	app.controller('QuotationIndex', function ($scope) {
		@include('sale.liquidation_quotations.partials.customerRegisterJs')
        $scope.printTemplateOptions = {
            '128': '{{ route('liquidationQuotation.printMerchandisePromoteSale', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '129': '{{ route('liquidationQuotation.printMerchandisePromoteSale', ['id' => 'quotationId', 'template_type' => 2]) }}',
        }
        $scope.templateOptions = @json($merchandiseTemplates);
        $scope.template_id = '';
        $scope.export_id = '';

        $scope.quotationId = null;

        $scope.can_create_liquidation_contract = null;
        $scope.can_create_liquidation_order = null;

        $scope.typeOrderContract = [];
        $scope.objCreateContract = {};
        $scope.objCreateOrder= {};

        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                url += `&template_id=${$scope.template_id}`;

                if ($('#print_specifications').is(':checked')) {
                    url += '&print_specifications=1';
                }

                window.open(url, '_blank').focus();
            }
        }

        $(document).on('click', '.print-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $scope.$applyAsync();
            $('#selectTemplatePrint').modal('show')
        })


        $(document).on('click', '.create-order-contract', function (event) {

            event.preventDefault();
            $scope.quotationId = $(this).data('id');

            $scope.can_create_liquidation_contract = $(this).data('can_create_liquidation_contract');
            $scope.can_create_liquidation_order = $(this).data('can_create_liquidation_order');

            $scope.typeOrderContract = [];

            if( $scope.can_create_liquidation_contract == 1) {
                $scope.objCreateContract =   {
                    id: 1,
                    title: 'Tạo hợp đồng',
                    url: '{{  route('liquidationContractCreate')  . '?quotation=' . 'quotationId' }}'
                };
                $scope.typeOrderContract.push($scope.objCreateContract);
            }

            if( $scope.can_create_liquidation_order == 1) {
                $scope.objCreateOrder =   {
                    id: 2,
                    title: 'Tạo đơn hàng',
                    url: '{{ route('liquidationOrder.create') . '?quotation=' . 'quotationId' }}'
                };
                $scope.typeOrderContract.push($scope.objCreateOrder);

            }

            $scope.$applyAsync();
            $('#selectOrderContract').modal('show')
        })

        $scope.handleCreateOrder = function () {
            if ($scope.type_order_id) {
                let o = $scope.typeOrderContract.find(e => e.id == $scope.type_order_id)
                let url = o.url.replace('quotationId', $scope.quotationId);
                window.open(url, '_blank').focus();
            }
        }
    });
</script>
@include('partials.confirm')
@endsection
