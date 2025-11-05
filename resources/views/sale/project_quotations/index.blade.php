@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách báo giá {{ $type === 'template' ? 'mẫu tổng hợp' : '' }}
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
                        <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                            <input class="border-checkbox" type="checkbox" id="extend">
                            <label class="border-checkbox-label m-0" for="extend">In thông số mở rộng</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                            <input class="border-checkbox" type="checkbox" id="print_specifications">
                            <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                            <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary">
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
{{-- end modal in bao gia --}}
</div>

<div class="modal fade" id="selectOptionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold title"></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <h4 class="content"></h4>
                <div class="option-list">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                    <i class="fa fa-remove"></i> Đóng
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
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
                d.type = '{{ $type }}';
                d.quotation_type = '{{ $quotation_type }}'
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'code', title: "Số báo giá"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'customer_phone', orderable: false, title: "Số điện thoại"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'approver_id', title: "Người duyệt"},
			{data: 'approved_time', title: "Ngày duyệt"},
            {data: 'valid_approver', title: "Người duyệt hiệu lực"},
            {data: 'valid_date', title: "Ngày duyệt hiệu lực"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số báo giá"},
			{data: 'customer_phone', search_type: "text", placeholder: "Số điện thoại"},
            {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(\App\Model\Sale\ProjectQuotation::STATUSES)
			},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_time: true,
		create_link: "{{ route('ProjectQuotation.create', ['type' => $type, 'quotation_type' => $quotation_type]) }}"
	}).datatable;

    $(document).ready(function () {
        $(document).on('click', '.print-extra-content', function (event) {
            event.preventDefault();
            const type = $(this).data('type');
            const price = $(this).data('price');
            const options = $(this).data('options');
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


    })

    app.controller('QuotationIndex', function ($scope) {
        $scope.printTemplateOptions = {
            '130': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '131': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}',
        }
        $scope.templateOptions = @json($merchandiseTemplates);
        $scope.template_id = '';
        $scope.export_id = '';


        $scope.quotationId = null;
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
