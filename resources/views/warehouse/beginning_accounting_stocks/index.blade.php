@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Khai báo tồn đầu kỳ
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool text-right">
					<a href="#import-excel" class="btn btn-info" data-toggle="modal"><i class="fa fa-upload"></i> Import Excel</a>
					<a href="javascript:void(0)" data-href="{{ route('beginningAccountingStock.exportExcel') }}" class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

				</table>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="import-excel" ng-controller="ImportExcel">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="import-excel-form">
				<div class="modal-header">
					<h4 class="modal-title">Import Excel</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group">
						<label class="form-label">Chọn file</label>
						<span class="text-danger">(*)</span>
						<a href="<% sample %>">(File mẫu)</a>
						<input class="form-control" type="file" name="file" id="excel-file">
						<div ng-if="error_details" class="mt-1">
							<div><b><u>Chi tiết:</u></b></div>
							<div class="text-danger">
								<div data-toggle="collapse" data-target="#error-details" class="cursor-pointer collapsed">
									Không hợp lệ: <% invalid_count || 0 %> bản ghi
										<i class="fa" aria-hidden="true"></i>
								</div>
								<div class="ml-2 collapse" id="error-details">
									<div ng-repeat="e in error_details" ng-if="e.details.length">
										- Dòng <% e.index %>: <% e.details.join(", ") %>
									</div>
								</div>
							</div>
						</div>
						<span class=" invalid-feedback d-block" role="alert" ng-if="errors && errors.file">
												<strong>
													<% errors.file[0] %>
												</strong>
												</span>
									</div>
								</div>

								<div class="modal-footer">
									<button type="button" class="btn btn-success btn-cons" ng-click="import()" ng-disabled="loading">
										<i ng-if="!loading" class="fa fa-save"></i>
										<i ng-if="loading" class="fa fa-spin fa-spinner"></i>
										Import
									</button>
									<a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
										<i class="fa fa-remove"></i> Hủy
									</a>
								</div>
			</form>
		</div>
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
            url: '{!! route('beginningAccountingStock.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = 'index';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'product_name', orderable: false, title: "Tên hàng"},
            {data: 'product_code', orderable: false, title: "Mã hàng"},
            {data: 'accounting_warehouse', orderable: false, title: "Kho"},
            {data: 'unit', orderable: false, title: "ĐVT"},
            {data: 'qty', title: "Số lượng"},
            {data: 'total_price', title: "Giá trị"},
            {data: 'created_by', orderable: false, title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
            {data: 'action', orderable: false, title: "Hành động"},
        ],
        search_columns: [
            {data: 'product_name', search_type: "text", placeholder: "Tên hàng"},
            {data: 'product_code', search_type: "text", placeholder: "Mã hàng"},
            {
                data: 'accounting_warehouse', search_type: "select", placeholder: "Kho",
                column_data: @json($accounting_warehouse)
            },
            {data: 'position', search_type: "text", placeholder: "Vị trí"},
            {data: 'created_by', search_type: "select", placeholder: "Người duyệt", column_data: @json($created_by)},
        ],
        search_by_info: true,
        search_only_company: true,
        create_link: '{{ route('beginningAccountingStock.create') }}'
    })

	$(document).on('click', '.export-button', function(event) {
		event.preventDefault();
		let data = {};
		mergeSearchV2(data);
        console.log(data);
		window.location.href = $(this).data('href') + "?" + $.param(data);
	})

	app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/Import_kho_ke_toan_dau_ki.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('beginningAccountingStock.importExcel') !!}";
            var data = new FormData(document.getElementById('import-excel-form'));
            $scope.loading = true;
            $scope.errors = null;
			$scope.error_details = null;
            $.ajax({
                type: 'POST',
                url: url,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
						$('#import-excel').modal('hide');
                        datatable.draw();
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
						if (response.error_details) {
							$scope.error_details = Object.keys(response.error_details).map(key => ({
								index: key,
								details: response.error_details[key]
							}));
							$scope.invalid_count = $scope.error_details.filter(e => e && e.details.length).length;
						}
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
					setTimeout(() => {
						$scope.loading = false;
                    	$scope.$applyAsync();
					}, 1000)
                }
            });
        }

        $('#import-excel').on('hidden.bs.modal', function (e) {
			document.getElementById('import-excel-form').reset();
            $scope.errors = null;
			$scope.error_details = null;
            $scope.$applyAsync();
		})
    });
</script>
@include('partials.confirm')
@endsection
