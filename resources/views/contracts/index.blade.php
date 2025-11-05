@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
  Danh sách hợp đồng
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('contracts') }}
@endsection

@section('content')
<div class="row" ng-controller="Contract">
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

                    <div ng-if="quotations.length > 1 && (template_id == 2 || template_id == 3) ">
                        <div class="p-2 border-bottom extra-item d-flex align-items-center" ng-repeat="quotation in quotations">
                            Phụ lục cho báo giá <% $index + 1 %>:
                            <a href="/admin/quotations/<% quotation.id %>/showData" target="_blank"
                               ng-click="$event.stopPropagation()" class="ml-1">
                                <% quotation.code %>
                            </a>
                            <button ng-click="chooseContent($index)" class="btn btn-info btn-sm ml-auto">
                                <i class="fa fa-print"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group" ng-if="(template_id != 2 && template_id != 3) || quotations.length <= 1">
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
                            <option ng-value="e.id" ng-repeat="e in exportOptions"><% e.title %></option>
                        </select>
                    </div>

                    <div ng-if="quotations.length > 1 && export_id == 2">
                        <div class="p-2 border-bottom extra-item d-flex align-items-center" ng-repeat="quotation in quotations">
                            Phụ lục cho báo giá <% $index + 1 %>:
                            <a href="/admin/quotations/<% quotation.id %>/showData" target="_blank"
                               ng-click="$event.stopPropagation()" class="ml-1">
                                <% quotation.code %>
                            </a>
                            <button ng-click="chooseContent($index)" class="btn btn-info btn-sm ml-auto">
                                <i class="fa fa-print"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group" ng-if="export_id != 2 || quotations.length <= 1">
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
    const urlPrint = '{{ route('contract.printAcceptanceDeliveryReport', 'objectId') }}';
    const genSelectEmployees = true;
	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('contract.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
				d.contract_type = "{{ \App\Contract::HOP_DONG }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số hợp đồng"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'approver', orderable: false, title: "Người duyệt"},
			{data: 'approved_date', title: "Ngày duyệt"},
			{data: 'valid_approver', orderable: false, title: "Người duyệt hiệu lực"},
			{data: 'valid_date', title: "Ngày hiệu lực"},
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
				column_data: @json(\App\Contract::STATUSES)
			},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true,
        create_link: "{{ route('contractCreate') }}",
        export_link: "{{ route('contract.exportExcelList') }}",
        export_pdf_link: "{{ route('contract.exportPDFList') }}"
	}).datatable;

    app.controller('Contract', function ($scope) {
        $scope.quotations = [];
        $scope.printOptions = [
            {
                id: 1,
                title: 'In hợp đồng',
                url: '{{ route('contract.print', ['id' => 'contractId']) }}'
            },
            {
                id: 2,
                title: 'In phụ lục thông số kỹ thuật',
                url: '{{ route('contract.printExtraContent', ['id' => 'contractId']) }}'
            },
            {
                id: 3,
                title: 'In phụ lục thông số kỹ thuật có giá',
                url: '{{ route('contract.printExtraContent', ['id' => 'contractId']) }}?price=1'
            },
            {
                id: 4,
                title: 'In phụ lục hàng hóa',
                url: '{{ route('contract.printExtraContentProduct', ['id' => 'contractId']) }}'
            },
            {
                id: 5,
                title: 'In phụ lục khuyến mại',
                url: '{{ route('contract.printExtraContentPromotion', ['id' => 'contractId']) }}'
            }
        ];
        $scope.exportOptions = [
            {
                id: 1,
                title: 'Xuất Excel Phụ lục thông số kỹ thuật',
                url: '{{ route('contract.exportExtraContentExcel', ['id' => 'contractId']) }}'
            },
            {
                id: 2,
                title: 'Xuất Excel Phụ lục hàng hóa',
                url: '{{ route('contract.exportExtraProductExcel', ['id' => 'contractId']) }}'
            },
            {
                id: 3,
                title: 'Xuất Excel Phụ lục khuyến mãi',
                url: '{{ route('contract.exportExtraPromotionExcel', ['id' => 'contractId']) }}'
            }
        ];

        $scope.type = '';
        $scope.contractId = null;
        $(document).on('click', '.print-contract', function (event) {
            event.preventDefault();
            $scope.type = 'word';
            $scope.contractId = $(this).data('id');
            $scope.quotations = $(this).data('quotations');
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
            if ($scope.template_id) {
                let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                let url = o.url.replace('contractId', $scope.contractId);
                window.open(url, '_blank').focus();
            }
        }

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let o = $scope.exportOptions.find(e => e.id == $scope.export_id)
                let url = o.url.replace('contractId', $scope.contractId);
                window.open(url, '_blank').focus();
            }
        }

        $scope.chooseContent = function(index) {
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
