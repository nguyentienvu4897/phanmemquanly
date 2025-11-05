@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách báo giá mẫu tổng hợp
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

    {{-- modal in bao gia --}}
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
                            <div class="border-checkbox-group border-checkbox-group-primary">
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
{{--                            <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                <input class="border-checkbox" type="checkbox" id="print_group" ng-model="print_group">--}}
{{--                                <label class="border-checkbox-label m-0" for="print_group">In theo nhóm</label>--}}
{{--                            </div>--}}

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
    {{-- end modal in bao gia --}}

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
			url: '{!! route('ProjectQuotation.searchData') !!}',
			data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'template_quotation_name', title: 'Tên mẫu báo giá'},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'code', title: "Số báo giá"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'updated_by', title: "Người sửa"},
            {data: 'updated_at', title: "Ngày sửa"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
            {data: 'template_quotation_name', search_type: "text", placeholder: "Tên mẫu báo giá"},
			{data: 'code', search_type: "text", placeholder: "Số báo giá"},
			{
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
			{
                data: 'updated_by', search_type: "select", placeholder: "Người sửa",
                column_data: EMPLOYEES
            },
		],
		create_link: "{{ route('ProjectQuotation.create', ['type' => $type]) }}",
        export_link: "{{ route('ProjectQuotation.exportQuotationTemplate') }}",
        print_link: "{{ route('ProjectQuotation.printQuotationTemplate') }}",
	}).datatable;

    app.controller('QuotationIndex', function ($scope) {
        $scope.printTemplateOptions = {
            '197': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '198': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}',
        }
        $scope.templateOptions = @json($merchandiseTemplates);
        $scope.export_id = '';

        console.log($scope.templateOptions);

        $scope.quotationId = null;
        $scope.isTemplate = null;
        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                url += `&template_id=${$scope.template_id}`;

                if ($('#extend').is(':checked')) {
                    url += '&extend=1';
                }

                if ($('#print_specifications').is(':checked')) {
                    url += '&print_specifications=1';
                }

                if ($scope.print_landscape) {
                    url += '&print_type=landscape';
                }

                if ($scope.print_group) {
                    url += '&print_group=1';
                }

                if ($scope.print_short) {
                    url += '&print_short=1';
                }
                window.open(url, '_blank').focus();
            }
        }


        $(document).on('click', '.print-project-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $scope.$applyAsync();
            $('#selectTemplatePrint').modal('show')
        })

    });
</script>
@include('partials.confirm')
@endsection
