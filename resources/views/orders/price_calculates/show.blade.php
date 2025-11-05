@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết phiếu tính giá {{ $object->code }}
@endsection
@section('content')
<div ng-controller="Order">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<h4>Thông tin chung</h4>
				</div>
				<div class="card-block">
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Yêu cầu tính giá</label>
								<input type="text" class="form-control" placeholder="Yêu cầu tính giá..."
									value="<% form.price_calculate_request.code %>" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<label class="form-label">Đơn vị tiền tệ</label>
							<input type="text" class="form-control" value="<% form.currency %>" disabled>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Tỉ giá</label>
								<input class="form-control" type="text" ng-model="form.exchange_rate" disabled>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">Ghi chú</label>
								<input class="form-control" type="text" ng-model="form.note" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="card">
				<div class="card-header d-flex align-items-center">
					<h4>Chi tiết</h4>
				</div>
				<div class="card-block">
					<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
								Hàng hóa
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab">
								Chi phí
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#tinh_gia" role="tab">
								Tính giá
							</a>
						</li>
					</ul>
					<div class="tab-content tab-custom">
						<div class="tab-pane p-0 active" id="hang_hoa">
							<div class="table-responsive">
								<table class="table table-hover table-condensed table-bordered table-head-border">
									<thead>
									<tr>
										<th>STT</th>
										<th>Tên hàng hóa</th>
										<th>Mã hàng</th>
										<th>Model</th>
										<th>Code đặt hàng</th>
										<th>ĐVT</th>
										<th>Giá NCC (<% form.currency %>)</th>
										<th>Đơn giá VNĐ</th>
										<th>HS code</th>
										<th>Thuế NK</th>
										<th>Tiền thuế NK</th>
									</tr>
									</thead>
									<tbody>
										<tr ng-repeat="product in form.products">
											<td class="text-center"><% $index + 1 %></td>
											<td><% product.product_name %></td>
											<td><% product.code %></td>
											<td><% product.product.model.name %></td>
											<td><% product.product.order_code.name %></td>
											<td><% product.unit_name %></td>
											<td class="text-right"><% product.supplier_price %></td>
											<td class="text-right"><% product.exchanged_price | number %></td>
											<td><% product.product.hs_code %></td>
											<td><% product.import_tax_percent %></td>
											<td><% product.import_tax | number %></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="tab-pane p-0" id="chi_phi">
							<div class="table-responsive">
								<table class="table table-hover table-condensed table-bordered table-head-border">
									<thead>
									<tr>
										<th rowspan="2">STT</th>
										<th rowspan="2">Tên hàng hóa</th>
										<th rowspan="2">Mã hàng</th>
										<th colspan="3">Chi phí</th>
									</tr>
									<tr>
										<th>Tên chi phí</th>
										<th>Tỉ lệ</th>
										<th>Tiền chi phí</th>
									</tr>
									</thead>
									<tbody>
										<tr ng-repeat-start="product in form.has_cost_products" ng-class="{'disabled': !product.chosen}" ng-init="i = $index">
											<td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
											<td rowspan="<% product.rowspan %>"><% product.product_name %></td>
											<td rowspan="<% product.rowspan %>"><% product.code %></td>
											<td colspan="3" class="p-0 border-none"></td>
										</tr>
										<tr ng-repeat="c in product.costs" ng-init="ic = $index">
											<td><% c.cost_name || c.cost.name %></td>
											<td><% c.value %></td>
											<td class="text-right"><% c.cost_value | number %></td>
										</tr>
										<tr ng-repeat-end></tr>
										<tr ng-if="!form.has_cost_products || !form.has_cost_products.length">
											<td colspan="6">
												Chưa có dữ liệu
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="tab-pane p-0" id="tinh_gia">
							<div class="table-responsive">
								<table class="table table-hover table-condensed table-bordered table-head-border">
									<thead>
										<tr>
											<th rowspan="2">STT</th>
											<th rowspan="2">Tên hàng hóa</th>
											<th rowspan="2">Mã hàng</th>
											<th rowspan="2">ĐVT</th>
											<th rowspan="2">Đơn giá VNĐ</th>
											<th rowspan="2">Tổng chi phí</th>
											<th rowspan="2">Chi phí khác</th>
											<th rowspan="2">Giá nhập kho</th>
											<th colspan="6">Giá bán</th>
										</tr>
										<tr>
											<th>Loại</th>
											<th>Hệ số</th>
											<th>Giá công thức</th>
											<th>Giá mới</th>
											<th>Định mức đàm phán giá</th>
											<th style="min-width: 175px">Ngày hiệu lực</th>
										</tr>
									</thead>
									<tbody>
										<tr ng-repeat-start="product in form.chosen_products" ng-init="i = $index">
											<td rowspan="<% product.cost_rowspan %>" class="text-center"><% $index + 1 %></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.product_name %></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.code %></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.unit_name %></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.exchanged_price | number %></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.sum_cost | number %></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.other_cost %></td></td>
											<td rowspan="<% product.cost_rowspan %>"><% product.cost_price | number %></td>
										</tr>
										<tr ng-repeat-start="p in product.prices" ng-init="ip = $index">
											<td rowspan="<% p.rowspan %>" style="min-width: 100px">
												<% getNamePrice(p.price_type_id) %>
											</td>
											<td class="text-center"><% p.coefficient %></td>
											<td class="text-right"><% p.recipe_price | number:0 %></td>
											<td class="text-right"><% p.price %></td>
											<td class="text-center"><% p.sale_max_percent %></td>
											<td><b class="text-success">Đang áp dụng</b></td>
										</tr>
										<tr ng-repeat="ep in p.expected_prices" ng-init="ie = $index">
											<td class="text-center"><% ep.coefficient %></td>
											<td class="text-right"><% ep.recipe_price | number %></td>
											<td class="text-right"><% ep.price %></td>
											<td class="text-center"><% ep.sale_max_percent %></td>
											<td class="text-center"><% ep.effect_date %></td>
										</tr>
										<tr ng-repeat-end></tr>
										<tr ng-repeat-end></tr>
										<tr ng-if="!form.chosen_products || !form.chosen_products.length">
											<td colspan="14">
												Chưa có dữ liệu
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>
	<div class="text-right">
		<a href="{{ route('PriceCalculate.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.PriceCalculate')
<script>
	app.controller('Order', function($scope, $http, $sce) {
		$scope.form = new PriceCalculate(@json($data), {mode: 'show'});
		$scope.loading = {};
		$scope.getNamePrice = getNamePrice;
	});
</script>
@endsection
