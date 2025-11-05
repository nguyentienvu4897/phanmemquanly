@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<style>
	.category {
		padding: 2px;
		background: #eee;
		border-radius: .25rem;
		margin: 2px;
	}
	#product-list_filter {
		display: none;
	}
	.drag-handle {
		cursor: move;
	}
</style>
@endsection
@section('title')
    Quản lý hàng hóa
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('products') }}
@endsection
@section('content')
<div ng-controller="ProductList">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="button-tool pb-2 d-flex">
						<div class="mr-auto">
							<a href="{{ route('products.editPrices') }}" class="btn btn-info">
								Cập nhật giá
							</a>
							<a href="{{ route('products.deleted') }}" class="btn btn-secondary">
								Thùng rác
							</a>
						</div>
						<div>
							<a href="{{ route('productCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
							<a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import công lắp đặt</a>
							<a href="javascript:void(0)" class="btn btn-inverse" ng-click="columnSetting()"><i class="icon-settings"></i> Tùy chỉnh cột</a>
							<a href="javascript:void(0)"  ng-click="columnExportSetting()" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Xuất Excel</a>
							<!-- <a href="javascript:void(0)" data-href="{{ route('products.exportCSV') }}" class="btn btn-primary export-button"><i class="fa fa-file-word-o"></i> Xuất CSV</a> -->
							<!-- <a href="javascript:void(0)" data-href="{{ route('products.exportExcel') }}" class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i> Xuất Excel</a> -->
							<!-- <a href="javascript:void(0)" data-href="{{ route('products.exportPDF') }}" class="btn btn-primary export-button"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a> -->
                            <a href="{{ route('products.exportExcelNorm') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i>Hàng chưa có công khoán</a>

						</div>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-condensed table-bordered table-head-border" id="product-list">
							<thead>
								<tr id="header">
								</tr>
							</thead>
							<thead class="search-column">
								<tr id="search-header">
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="columnSetting" tabindex="-1" role="dialog"
		aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="semi-bold">Điều chỉnh cột hiển thị</h4>
				</div>
				<div class="modal-body">
					<button class="btn btn-default btn-sm btn-small" ng-click="resetDefault()" style="margin-bottom: 10px"><i class="icon-reload"></i>   Phục hồi mặc định</button>
					<div ui-sortable="sortableOptions" ng-model="tempSetting">
						<div class="d-flex align-items-center order-col-row"
							ng-repeat="column in tempSetting track by $index">
							<div class="border-checkbox-section" style="flex-grow: 1">
								<div class="border-checkbox-group border-checkbox-group-primary">
									<input class="border-checkbox" type="checkbox" id="column-<% $index %>" ng-model="column.visible">
									<label class="border-checkbox-label ml-2 m-0" for="column-<% $index %>"><% column.header %></label>
								</div>
							</div>
                            <div class="box-icon drag-handle">
								<i class="fa fa-bars" aria-hidden="true"></i>
                            </div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-info" data-dismiss="modal" ng-click="applyColumnSetting()"><i class="fa fa-save"></i>   Áp dụng</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Hủy</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>

	<div class="modal fade" id="columnExportSetting" tabindex="-1" role="dialog"
		aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
				</div>
				<div class="modal-body">
					<button class="btn btn-default btn-sm btn-small" ng-click="resetExportDefault()" style="margin-bottom: 10px"><i class="icon-reload"></i>   Phục hồi mặc định</button>
					<button type="button" class="btn btn-info  btn-sm btn-small" data-dismiss="modal" ng-click="applyExportColumnSetting('{{ route('products.exportProduct') }}')"  data-href="{{ route('products.exportProduct') }}" style="margin-bottom: 10px"><i class="fa fa-save"></i>   Áp dụng</button>
					<div ui-sortable="sortableOptions" ng-model="tempExportSetting">
						<div class="d-flex align-items-center order-col-row"
							ng-repeat="column in tempExportSetting track by $index">
							<div class="border-checkbox-section" style="flex-grow: 1">
								<div class="border-checkbox-group border-checkbox-group-primary">
									<input class="border-checkbox" type="checkbox" id="column1-<% $index %>" ng-model="column.visible">
									<label class="border-checkbox-label ml-2 m-0" for="column1-<% $index %>"><% column.header %></label>
								</div>
							</div>
                            <div class="box-icon drag-handle">
								<i class="fa fa-bars" aria-hidden="true"></i>
                            </div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Hủy</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>

	<div class="modal fade" id="show-comment" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="semi-bold">Ghi chú sản phẩm</h4>
				</div>
				<div class="modal-body">
					<% currentProduct.comment %>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Đóng</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>

	<div class="modal fade" id="show-barcode" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="semi-bold">In barcode</h4>
				</div>
				<div class="modal-body">
					<div ng-if="!loading">
						<div class="form-group">
							<label class="form-label">Lô <span class="text-danger">(*)</span></label>
							<select ng-model="product.warehouse_import_lot" ng-change="test()"
									class="form-control">
								<option value="">Chọn lô</option>
								<option ng-repeat="warehouse_import_lot in warehouse_import_lots" ng-value="warehouse_import_lot.id"><% warehouse_import_lot.lot_number %></option>
							</select>
						</div>
						<p ng-if="warehouse_import_lot_select">Phiếu nhập kho: <a target="_blank" href="/admin/warehouse/warehouse_imports/<% warehouse_import_lot_select.parent.id %>/show"><% warehouse_import_lot_select.parent.code %></a>  </p>
						<div class="form-group">
							<label class="form-label">Nhà cung cấp</label>
							<select ng-model="product.supplier_id"
									class="form-control select2-dynamic-modal">
								<option value="" ng-selected="!product.supplier_id">Chọn nhà cung cấp</option>
								<option ng-repeat="supplier in suppliers" ng-value="supplier.id"  ng-selected="product.supplier_id == supplier.id"><% supplier.fullname %></option>
							</select>
						</div>
						<div class="form-group">
							<label class="form-label">Đơn vị</label>
							<select ng-model="product.unit_id"
									class="form-control select2-dynamic-modal">
								<option ng-repeat="unit in units" ng-value="unit.id"  ng-selected="product.unit_id == unit.id"><% unit.name %></option>
							</select>
						</div>
						<div class="form-group" ng-if="product.barcode_template_type == 3">
							<label class="form-label">Ngày sản xuất <span class="text-danger">(*)</span></label>
							<input class="form-control mb-1 date" ng-model="product.nsx" type="text" ng-keydown="$event.preventDefault()" placeholder="Ngày sản xuất"/>
						</div>
						<div class="form-group" ng-if="product.barcode_template_type == 3">
							<label class="form-label">Hạn sử dụng</label>
							<input class="form-control mb-1 date" ng-model="product.hsd" type="text" placeholder="Hạn sử dụng"/>
						</div>
						<div class="form-group" ng-if="product.barcode_template_type != 3">
							<label class="form-label">Năm sản xuất</label>
							<select ng-model="product.year"
									class="form-control select2-dynamic-modal">
								<option value="" ng-selected="!product.year">Chọn năm sản xuất</option>
								<option ng-repeat="year in listYear" ng-value="year"  ng-selected="product.year == year"><% year %></option>
							</select>
						</div>
						<div class="form-group">
							<label class="form-label">Số lượng mã cần in</label>
							<input type="number" name="product.number" ng-model="product.number" class="form-control">
						</div>
					</div>
					<div ng-if="loading">
						<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Đóng</button>
					<button type="button" class="btn btn-success" ng-click="printBarcode('barcode')"><i class="icon-close"></i>   In tem phụ</button>
					<button type="button" class="btn btn-success" ng-click="printBarcode('temp')"><i class="icon-close"></i>   In barcode</button>
					<button type="button" class="btn btn-success" ng-click="printBarcode('all')"><i class="icon-close"></i>   In barcode + tem phụ</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
</div>


@include('partials.modals.importExcel')

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
<script>
    app.controller('ProductList', function ($scope, $http) {
		localStorage.removeItem('product-export-columns');
        $scope.defaultColumns = [
            { data: 'avatar', visible: true, class: "", orderable: false, className: 'product-fancy', header: "Ảnh" },
            { data: 'name', visible: true, class: "text-search font-15", header: "Tên hàng hóa" },
            { data: 'attributes', visible: true, class: "", orderable: false, header: "Thông số cơ bản" },
            { data: 'model_name', visible: true, class: "text-search", header: "Model" },
            { data: 'brand', visible: true, class: "select-search", orderable: false, header: "Thương hiệu" },
            { data: 'price', visible: true, header: "Giá " + getNamePrice(1) },
            { data: 'product_cate', visible: false, class: "select-search", header: "Loại hàng hóa" },
            { data: 'product_type', visible: false, class: "select-search", header: "Tính chất hàng hóa" },
            { data: 'group_id', visible: false, class: "select-search", orderable: false, header: "Nhóm" },
            { data: 'updated_by', visible: false, class: "select-search", header: "Người sửa(gần nhất)", orderable: false },
            { data: 'origin_id', visible: false, class: "select-search", orderable: false, header: "Xuất xứ" },
            { data: 'manufacture_id', visible: false, class: "select-search", orderable: false, header: "Hãng sản xuất" },
            { data: 'code', visible: true, class: "text-search", header: "Mã hàng hóa" },
            { data: 'norm', visible: false, class: "", header: "Định mức công" },
            { data: 'giabuon', visible: false, orderable: false, header: "Giá " + getNamePrice(2) },
            { data: 'daily', visible: false, orderable: false, header: "Giá " + getNamePrice(3) },
            { data: 'giakhac', visible: false, orderable: false, header: "Giá " + getNamePrice(4) },
            { data: 'english_name', visible: false, class: "text-search", header: "Tên tiếng Anh" },
			{ data: 'created_by', visible: false, class: "select-search", header: "Người tạo", orderable: false },
			{ data: 'order_code', visible: false, class: "text-search", header: "Code đặt hàng", orderable: false },
            { data: 'note', visible: false, class: "text-search", header: "Ghi chú" },
			{ data: 'product_recipe_products', orderable: false, visible: false, class: "text-search", header: "Công thức lắp ráp" },
			{ data: 'product_accessories', orderable: false, visible: false, class: "text-search", header: "Phụ kiện mua thêm" },
			{ data: 'product_install_accessories', orderable: false, visible: false, class: "text-search", header: "Phụ kiện lắp đặt" },
            { data: 'created_at', visible: false, class: "", header: "Ngày tạo" },
            { data: 'updated_at', visible: true, class: "", header: "Ngày sửa" },
            { data: 'unit_sale_max_percent', visible: false, class: "", header: "Định mức giảm giá" },
        ];

		$scope.defaultExportColumns = [
			{ data: 'product_type', visible: true, class: "select-search", header: "Tính chất hàng hóa" },
			{ data: 'product_cate', visible: true, class: "select-search", header: "Loại hàng hóa" },
			{ data: 'brand', visible: true, class: "select-search", orderable: false, header: "Thương hiệu" },
			{ data: 'origin_id', visible: true, class: "select-search", orderable: false, header: "Xuất xứ" },
			{ data: 'manufacture_id', visible: true, class: "select-search", orderable: false, header: "Hãng sản xuất" },
			{ data: 'code', visible: true, class: "text-search", header: "Mã hàng hóa" },
			{ data: 'model_name', visible: true, class: "text-search", header: "Model" },
			{ data: 'name', visible: true, class: "text-search font-15", header: "Tên hàng hóa" },
			{ data: 'common_name', visible: false, class: "text-search", header: "Tên hàng thường gọi" },
			{ data: 'english_name', visible: false, class: "text-search", header: "Tên tiếng Anh" },
			{ data: 'barcode', visible: false, class: "select-search", orderable: false, header: "Barcode" },
			{ data: 'norm', orderable: false, visible: false, class: "text-search", header: "Định mức công lắp đặt" },
			{ data: 'tech_coefficient', visible: false, class: "", orderable: false, header: "Hệ số công nghệ" },
			{ data: 'guarantee', visible: false, class: "text-search", header: "Bảo hành" },
			{ data: 'note', visible: false, class: "text-search", header: "Ghi chú" },
			{ data: 'order_code', visible: false, class: "text-search", header: "Code đặt hàng", orderable: false },
			{ data: 'suppliers', visible: false, class: "select-search", header: "Nhà cung cấp" },
			{ data: 'company_id', visible: false, class: "select-search", header: "Công ty" },
			{ data: 'customs_name', visible: false, class: "select-search", header: "Tên khai hải quan" },
			{ data: 'hs_code', visible: false, class: "select-search", header: "HS code" },
			{ data: 'vat_percent', visible: true, class: "select-search", header: "% VAT" },
			{ data: 'import_tax', visible: false, class: "select-search", header: "Thuế nhập khẩu (Không có CO)" },
			{ data: 'import_tax_has_co', visible: false, class: "select-search", header: "Thuế nhập khẩu (Có CO)" },
			{ data: 'antidump_duty', visible: false, class: "select-search", header: "Thuế chống bán phá giá (%)" },
			{ data: 'min_buy_qty', visible: false, class: "select-search", header: "Số lượng tối thiểu nhập mua" },
			{ data: 'environment_tax_coefficient', visible: false, class: "select-search", header: "Hệ số tính thuế bảo vệ môi trường" },
			{ data: 'min_stock_qty', visible: false, class: "select-search", header: "SL tồn kho tối thiểu" },
			{ data: 'weight', visible: false, class: "select-search", header: "Trọng lượng (kg)" },
			{ data: 'size', visible: false, class: "select-search", header: "Kích thước (cm)" },
			{ data: 'group_id', visible: false, class: "select-search", header: "Nhóm hàng hoá" },
			{ data: 'attributes', visible: false, class: "select-search", header: "Thông số cơ bản" },
			{ data: 'accessories', visible: false, class: "select-search", header: "Phụ kiện tuỳ chọn mua thêm" },
			{ data: 'repair_accessories', visible: false, class: "select-search", header: "Vật tư phục vụ sửa chữa - bảo dưỡng" },
			{ data: 'install_accessories', visible: false, class: "select-search", header: "Vật tư phục vụ lắp đặt" },
			{ data: 'recipe_products', visible: false, class: "select-search", header: "Công thức lắp ráp" },
			{ data: 'standard_accessories', visible: false, class: "select-search", header: "Phụ kiện tiêu chuẩn" },
			{ data: 'product_attributes', visible: false, class: "select-search", header: "Đặc điểm" },
			{ data: 'company_coefficients', visible: false, class: "select-search", header: "Hệ số giá theo công ty" },
            { data: 'avatar', visible: true, class: "", orderable: false, className: 'product-fancy', header: "Hình ảnh" },
			{ data: 'videos', visible: false, class: "", orderable: false, className: 'product-fancy', header: "Video" },
        ];

		@if (auth()->user()->can('Quản lý giá'))
			$scope.defaultExportColumns.push(
				{ data: 'price', visible: false, header: "Giá vốn" },
				{ data: 'giabanle', visible: false, header: "Giá bán lẻ" },
				{ data: 'giabanlo', visible: false, header: "Giá bán theo lô" },
				{ data: 'giabuon', visible: false, orderable: false, header: "Giá " + getNamePrice(2) },
				{ data: 'daily', visible: false, orderable: false, header: "Giá " + getNamePrice(3) },
				{ data: 'giakhac', visible: false, orderable: false, header: "Giá " + getNamePrice(4) }
			);
		@endif

        $scope.displayColumns = clone($scope.defaultColumns);

		$scope.displayExportColumns = clone($scope.defaultExportColumns);

        let savedSetting = localStorage.getItem('product-columns');

		let savedExportSetting = localStorage.getItem('product-export-columns');

        if (savedSetting) $scope.displayColumns = JSON.parse(savedSetting);

		if (savedExportSetting) $scope.displayExportColumns = JSON.parse(savedExportSetting);

        $scope.sortableOptions = {
            handle: '> .drag-handle',
        };

        $scope.columnSetting = function () {
            $scope.tempSetting = clone($scope.displayColumns);
            $("#columnSetting").modal("show");
        };

		$scope.columnExportSetting = function () {
            $scope.tempExportSetting = clone($scope.displayExportColumns);
            $("#columnExportSetting").modal("show");
        };

        $scope.resetDefault = function() {
            $scope.tempSetting = clone($scope.defaultColumns);
        }

		$scope.resetExportDefault = function() {
            $scope.tempExportSetting = clone($scope.defaultExportColumns);
        }

        $scope.applyColumnSetting = function () {
            $scope.displayColumns = clone($scope.tempSetting);
            initTable($scope.displayColumns)
            localStorage.setItem('product-columns', JSON.stringify($scope.displayColumns));
        }

		$scope.applyExportColumnSetting = function (url) {
            $scope.displayExportColumns = clone($scope.tempExportSetting);
			localStorage.setItem('product-export-columns', JSON.stringify($scope.displayExportColumns));
			let selectedColumns =  $scope.displayExportColumns.filter(function(column) {return column.visible})
								.map(column => column.data);
			let data = {};
			mergeSearch(data);
			data.columns = selectedColumns.join(',');
			setTimeout(function() {
				window.location.href = url + "?" + $.param(data);
			}, 0);
        }

        $('#product-list').on('click', '.show-comment', function () {
            $scope.currentProduct = datatable.row($(this).parents('tr')).data();
            $scope.$apply();
            $('#show-comment').modal('show');
        });

		$('#product-list').on('click', '.show-barcode', function () {
			$scope.currentProduct = datatable.row($(this).parents('tr')).data();
			console.log($scope.currentProduct);
			$scope.loading = true;
			$scope.product = {
				id: $scope.currentProduct.id,
				number: 1,
				supplier_id: '',
				unit_id: $scope.currentProduct.unit_id,
				barcode_template_type: '',
				nsx: '',
				hsd: '',
				invalid: false
			}
			$scope.warehouse_import_lot_select = null;
			$scope.test = function() {
				$scope.product.supplier_id = null;
				for(let i = 0; i < $scope.warehouse_import_lots.length; i++) {
					if( $scope.warehouse_import_lots[i].id == $scope.product.warehouse_import_lot) {
						this.warehouse_import_lot_select = $scope.warehouse_import_lots[i];
						$scope.product.supplier_id = this.warehouse_import_lot_select.parent.supplier_id;
						$scope.product.unit_id = this.warehouse_import_lot_select.parent.unit_id;
					}
				}
				setTimeout(function () {
					$('.select2-dynamic-modal').trigger('change');
				})

			}
			$scope.$apply();
			$('#show-barcode').modal('show');
			$.ajax({
				type: 'GET',
				url: `/admin/warehouse/warehouse_imports/${$scope.currentProduct.id}/warehouse_import_lots`,
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				success: function(response) {
					if (response.success) {
						$scope.warehouse_import_lots = response.warehouse_import_lots;
						$scope.suppliers = response.suppliers;
						$scope.units = response.units;
						$scope.product.year = Number(response.currentYear);
						$scope.product.barcode_template_type = Number(response.barcode_template_type);
						let tmp = Number($scope.product.year);
						$scope.listYear = [];
						for(let i = 10; i >= 0; i --) {
							$scope.listYear.push(tmp - i);
						}
					} else {
						toastr.warning(response.message);
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading = false;
					$scope.$applyAsync();
				}
			});

			$scope.printBarcode = function(type) {
				if(type != 'barcode') {
					if(!$scope.product.warehouse_import_lot) {
						toastr.error('Phải chọn lô trước khi in');
					} else if((!$scope.product.nsx || $scope.product.nsx == '') && $scope.product.barcode_template_type == 3) {
						toastr.error('Ngày sản xuất bắt buộc chọn');
					} else {
						if(!$scope.product.number || $scope.product.number < 1) {
							$scope.product.number = 1;
						}
						var url = `/admin/products/barcode?nsx[]=${$scope.product.nsx}&hsd[]=${$scope.product.hsd}&warehouse_import_lot_id[]=${$scope.product.warehouse_import_lot}&barcode_number[]=${$scope.product.number}&unit_id[]=${$scope.product.unit_id}&supplier_id=${$scope.product.supplier_id}&year=${$scope.product.year}&type=barcode`;
						if(type == 'all') url = `${url}&show_full=true`
						var win = window.open(url, '_blank');
						win.focus();
					}
				} else {
					if(!$scope.product.number || $scope.product.number < 1) {
						$scope.product.number = 1;
					}
					if((!$scope.product.nsx || $scope.product.nsx == '') && $scope.product.barcode_template_type == 3) {
						toastr.error('Ngày sản xuất bắt buộc chọn');
					} else {
						var url = `/admin/products/barcode?nsx=${$scope.product.nsx}&hsd=${$scope.product.hsd}&product_id=${$scope.product.id}&supplier_id=${$scope.product.supplier_id}&unit_id=${$scope.product.unit_id}&year=${$scope.product.year}&barcode_number=${$scope.product.number}`;
						var win = window.open(url, '_blank');
						win.focus();
					}
				}
			}
		});

        initTable($scope.displayColumns, () => {
            restoreSearch(datatable, saved_search);
        });

        $(document).on('focusin', '.product-fancy', function() {
            $("a.fancybox", this).fancybox();
        })

        let popOverSettings = {
            placement: 'right',
            container: 'body',
            html: true,
            selector: '.product-name',
            trigger: 'hover',
            content: function () {
                return $(this).next('.product-attributes').html();
            }
        }

        $('body').popover(popOverSettings);
    })
</script>
<script>
	column_data = {
		product_type: ALL_PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value)),
		product_cate: all_cates,
		group_id: @json( App\Model\Product\Group::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		brand: @json( App\Model\Product\Brand::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		origin_id: @json( App\Model\Product\Origin::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		manufacture_id: @json( App\Model\Product\Manufacture::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		model: @json(App\Model\Product\ProductModel::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		created_by: EMPLOYEES,
		updated_by: EMPLOYEES,
	}
	var datatable;
	var initTable = function (columns = [], callback = null) {
		if (datatable) datatable.clear().destroy();
		columns = columns.filter(function(column) {return column.visible});
		$("#header").empty();
		$("#search-header").empty();
		columns.forEach(function(column) {
			$("#header").append("<th>" + column.header + "</th>");
			$("#search-header").append("<th class='" + column.class + "' data-column='" + column.data + "'></th>")
		})
		$("#header").append("<th>Hành động</th>");
		$("#search-header").append(`
			<th>
				<div style="width: 75px">
					<button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
					<button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
				</div>
			</th>
		`);
		var attributeColumn = columns.findIndex(function(column) {return column.data == 'product_attributes'});
		var config = {
			responsive: true,
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: "{!! route('products.searchData') !!}",
				data: function (d) {
					mergeSearch(d);
				}
			},
			lengthMenu: [[10, 25, 50], [10, 25, 50]],
			language: i18nDataTable,
			columns: columns.concat({data: 'action', orderable: false}),
			initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#product-list .search-column th:eq(${this.index()}) select`);

					if (select.length && select.data('column')) {
						select.append('<option value="">Tất cả</option>');
						column_data[select.data('column')].forEach(function (el) {
							if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
							else select.append('<option value="' + el.id + '">' + el.name + '</option>');
						});
					}
				});
				if (callback) callback();
			},
			drawCallback: function() {
				saveSearch(datatable);
			}
		}
		if (attributeColumn > -1) {
			config.columnDefs = [{
				targets: [attributeColumn],
				createdCell: function (cell) {
					var $cell = $(cell);
					if ($(cell).contents().length) {
						$(cell).contents().wrapAll("<div class='short-content'></div>");
						var $content = $cell.find(".short-content");

						$(cell).append($(`<button class='btn btn-link btn-mini'>Read more <i class="fa fa-caret-down"></i></button>`));
						$btn = $(cell).find("button");

						$cell.data("isLess", true);

						$btn.click(function () {
							var isLess = $cell.data("isLess");
							$content.toggleClass("short-content");
							$(this).html(isLess ? `Read less <i class="fa fa-caret-up"></i>` : `Read more <i class="fa fa-caret-down"></i>`)
							$cell.data("isLess", !isLess)
						})
					}
				}
			}];
		}
		$('#product-list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
		});
		var tableElement = $('#product-list');
		datatable = tableElement.DataTable(config);
	}

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		$('.select2-dynamic').trigger('change');
		datatable.draw();
	})

	$(document).on('click', '.export-button', function(event) {
		event.preventDefault();
		let data = {};
		mergeSearch(data);
		window.location.href = $(this).data('href') + "?" + $.param(data);
	})

	app.controller('ImportExcel', function ($scope) {
		$scope.sample = "{{ asset('samples/ImportExcel_CongKhoan.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('products.importExcelInstallWork') !!}";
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
