@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
  Danh sách đơn hàng bán hàng hóa - vật tư - thiết bị
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('sale_orders') }}
@endsection

@section('content')
<div class="row" ng-controller="SaleOrder">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table id="table-list">

				</table>
			</div>
		</div>
	</div>

    <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">In đơn hàng</h4>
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
@include('partials.modals.selectEmployeeForPrintAcceptanceReport')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script>
    const urlPrint = '{{ route('saleOrder.printAcceptanceDeliveryReport', 'objectId') }}';
    const genSelectEmployees = true;
	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('contract.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
				d.contract_type = "{{ \App\Contract::DON_HANG }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số đơn hàng"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'approver', orderable: false, title: "Người duyệt"},
			{data: 'approved_date', title: "Ngày duyệt"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số đơn hàng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(\App\Model\Sale\SaleOrder::STATUSES)
			},
		],
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true,
        @if($type == 'index')
        create_link: "{{ route('saleOrder.create') }}"
        @endif
	}).datatable;

    app.controller('SaleOrder', function ($scope) {
        $scope.printOptions = [
            {
                id: 1,
                title: 'In đơn hàng',
                url: '{{ route('saleOrder.print', ['id' => 'contractId', 'not_show_attribute' => 'true']) }}'
            },
            {
                id: 2,
                title: 'In Phụ lục thông số kỹ thuật - khổ dọc',
                url: '{{ route('saleOrder.printSpecifications', ['id' => 'contractId']) }}'
            },
            {
                id: 3,
                title: 'In Phụ lục thông số kỹ thuật - khổ ngang',
                url: '{{ route('saleOrder.printSpecifications', ['id' => 'contractId']) }}?print_type=landscape'
            },
            {
                id: 4,
                title: 'In phụ lục khuyến mại',
                url: '{{ route('contract.printExtraContentPromotion', ['id' => 'contractId']) }}'
            }
        ];

        $scope.contractId = null;
        $(document).on('click', '.print-contract', function (event) {
            event.preventDefault();
            $scope.type = 'word';
            $scope.contractId = $(this).data('id');
            $scope.$applyAsync();
            $('#selectTemplatePrint').modal('show')
        })


        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                let url = o.url.replace('contractId', $scope.contractId);
                window.open(url, '_blank').focus();
            }
        }

    });
</script>
@include('partials.contracts.js.validApproveRequestJs')
@include('partials.confirm')
@endsection
