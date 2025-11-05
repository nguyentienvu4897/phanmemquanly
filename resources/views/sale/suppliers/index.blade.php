@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	.supplier-group {
		padding: 2px;
		background: #eee;
		border-radius: .25rem;
		margin: 2px;
	}
</style>
@endsection

@section('title')
	Danh sách nhà cung cấp
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('suppliers') }}
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-3 text-right">
					<a href="{{ route('suppliers.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
					<!-- <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a> -->
					<a href="{{ route('suppliers.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
					<a href="{{ route('suppliers.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Xuất Excel</a>
					<a href="{{ route('suppliers.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
				</div>
				<table id="table-list">

				</table>
			</div>
		</div>
	</div>
</div>

@include('partials.modals.importExcel')

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	var table = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('suppliers.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Mã"},
			{data: 'tax_code', title: "MST"},
			{data: 'fullname', title: "Tên"},
			{data: 'type', title: "Đối tượng"},
			{data: 'groups', orderable: false, title: "Nhóm"},
			{data: 'address', orderable: false, title: "Địa chỉ"},
			{data: 'province', orderable: false, title: "Tỉnh/TP"},
			{data: 'buyer', orderable: false, title: "Phụ trách mua hàng"},
			{data: 'status', title: "Trạng thái"},
			{data: 'updated_by', orderable: false, title: "Người sửa (gần nhất)"},
            {
                data: 'config', orderable: false, title: "Cấu hình"
            },
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã"},
			{data: 'tax_code', search_type: "text", placeholder: "MST/SĐT"},
			{data: 'name', search_type: "text", placeholder: "Tên"},
			{
				data: 'type', search_type: "select", placeholder: "Đối tượng",
				column_data: supplier_types
			},
			{
				data: 'group', search_type: "select", placeholder: "Nhóm",
				column_data: @json($groups),
			},
			{
				data: 'province', search_type: "select", placeholder: "Tỉnh/TP",
				column_data: @json($provinces),
			},
			{
				data: 'buyer_id', search_type: "select", placeholder: "Phụ trách mua hàng",
				column_data: EMPLOYEES
			},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: [{id: 0, name: "Khóa"}, {id: 1, name: "Hoạt động"}],
			},
		]
	}).datatable;

	app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/ImportExcel_KhachHang.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('suppliers.importExcel') !!}";
            var data = new FormData(document.getElementById('import-excel-form'));
            $scope.loading = true;
            $scope.errors = null;
			$scope.import_details = null;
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
                        $scope.import_details = response.details;
                        table.draw();
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $('#import-excel').on('hidden.bs.modal', function (e) {
			document.getElementById('import-excel-form').reset();
            $scope.errors = null;
			$scope.import_details = null;
            $scope.$applyAsync();
		})
    });
</script>
@include('partials.confirm')
@endsection
