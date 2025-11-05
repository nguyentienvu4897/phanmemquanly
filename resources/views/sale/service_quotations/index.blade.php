@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách báo giá dịch vụ bảo dưỡng - sửa chữa
@endsection

@section('content')
<div class="row" ng-controller="QuotationIndex">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

				</table>
			</div>
		</div>
	</div>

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

                             <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                <input class="border-checkbox" type="checkbox" id="print_check_list">
                                <label class="border-checkbox-label m-0" for="print_check_list">In kèm checklist</label>
                            </div>

                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                                <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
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

</div>

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('serviceQuotation.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = '{{$type}}';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'code', title: 'Số báo giá'},
            {data: 'customer_id', orderable: false, title: 'Khách hàng'},
            {data: 'customer_phone', orderable: false, title: 'Số điện thoại'},
            {data: 'payed_cost', title: 'Tổng thanh toán'},
            {data: 'created_by', orderable: false, title: 'Người lập'},
            {data: 'created_at', orderable: false, title: 'Ngày lập'},
            {data: 'approved_time', orderable: false, title: 'Ngày duyệt'},
            {data: 'status', orderable: false, title: 'Trạng thái'},
            {data: 'action', orderable: false, title: 'Hành động'}
        ],
        search_columns: [
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'code', search_type: "text", placeholder: "Số báo giá"},
            {data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
            {data: 'service', search_type: "text", placeholder: "Tên, mã dịch vụ"},
        ],
        search_by_time : true,
        search_by_info: true,
        create_link: '{{ route('serviceQuotation.create') }}'
    })

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		datatable.draw();
	})

	app.controller('QuotationIndex', function ($scope) {
        $scope.printTemplateOptions = {
            '134': '{{ route('serviceQuotation.print-template', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '135': '{{ route('serviceQuotation.print-template', ['id' => 'quotationId', 'template_type' => 2]) }}',
        }
        $scope.templateOptions = @json($merchandiseTemplates);
        $scope.template_id = '';
        $scope.export_id = '';


        $scope.quotationId = null;
        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                url += `&template_id=${$scope.template_id}`;

                if ($('#print_check_list').is(':checked')) {
                    url += '&print_check_list=1';
                }

                if ($scope.print_landscape) {
                    url += '&print_type=landscape';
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
    });
</script>
@include('partials.confirm')
@endsection
