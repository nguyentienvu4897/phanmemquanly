@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('pages/timeline/style.css') }}">
<style>
	.user-profile {
		padding: 0!important;
	}
	.user-profile img {
		border-radius: 100%;
	}
	.cd-container {
		max-width: unset!important;
	}
</style>
@endsection

<!-- @section('title')
Lịch sử phiên bản
@endsection -->

@section('content')
	<div ng-cloak ng-controller="ProductVersionShow">
		<div class="row">
			<div class="col-md-9">
				<div class="card">
					<div class="card-header">
						<h4>Thông tin hàng hóa</h4>
					</div>
					<div class="card-block">
						<div class="row">
							<div class="col-md-8">
								<div class="form-group">
									<label class="form-label">Tên hàng hóa </label>
									<input class="form-control" type="text" ng-model="product.name" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label class="form-label">Loại hàng hóa <span class="text-danger">(*)</span></label>
									<select class="form-control" ng-value="product.product_cate" disabled>
										<option value="">Chọn kiểu hàng hóa</option>
										<option ng-repeat="cate in cates" ng-value="cate.id" ng-selected="product.product_cate == cate.id"><% cate.name %></option>
									</select>
								</div>
							</div>
						</div>
						<div class="row form-row">
							<div class="col-md-12">
								<div class="form-group">
									<div class="form-radio mt-2">
										<div class="radio radio-inline radio-inverse">
											<label>
												<input type="radio" name="product_type" value="product" disabled
												ng-checked="product.product_type == 'product'">
												<i class="helper"></i>Thiết bị
											</label>
										</div>
										<div class="radio radio-inline radio-inverse">
											<label>
												<input type="radio" name="product_type" value="accessories" disabled
													ng-checked="product.product_type == 'accessories'">
												<i class="helper"></i>Phụ kiện
											</label>
										</div>
										<div class="radio radio-inline radio-inverse">
											<label>
												<input type="radio" name="product_type" value="supplies" disabled
													ng-checked="product.product_type == 'supplies'">
												<i class="helper"></i>Vật tư
											</label>
										</div>
										<div class="radio radio-inline radio-inverse">
											<label>
												<input type="radio" name="product_type" ng-checked="product.product_type == 'tool'" value="tool" disabled>
												<i class="helper"></i>Dụng cụ
											</label>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Model</label>
									<input class="form-control" name="model"
										type="text" disabled ng-model="product.model">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Code đặt hàng</label>
									<input class="form-control" type="text" disabled ng-model="product.barcode">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label class="form-label">Đơn vị</label>
									<div class="input-group">
										<select ng-model="product.unit_id" class="form-control" disabled
												ng-options="i.id as (i.name) for i in units">
											<option></option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<label class="form-label">Bảo hành</label>
								<div class="row">
									<div class="col-sm-6 p-r-5">
										<input class="form-control" type="text" ng-model="product.guarantee" disabled>
									</div>
									<div class="col-sm-6 p-l-5">
										<select class="form-control" ng-model="product.guarantee_type" disabled>
											<option value="ngay">Ngày</option>
											<option value="thang">Tháng</option>
											<option value="nam">Năm</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<label class="form-label">Định mức công lắp đặt</label>
								<input class="form-control" disabled type="number" ng-model="product.norm">
							</div>
						</div>

						<label class="form-label" ng-if="attributes.length > 0">Thông số</label>
						<table class="table no-more-tables" ng-if="attributes.length > 0">
							<thead>
							<tr>
								<th>Tên</th>
								<th>Giá trị</th>
								<th>Đơn vị</th>
							</tr>
							</thead>
							<tbody>
							<tr ng-repeat="attribute in attributes">
								<td>
									<% attribute.name %>
								</td>
								<td>
									<input class="form-control" type="text" value="<% product_attributes[$index].value %>" disabled>
								</td>
								<td>
									<select ng-model="product_attributes[$index].unittech_id" class="form-control"
											disabled
											ng-options="i.id as (i.name) for i in unittechs">
										<option></option>
									</select>
								</td>
							</tr>
							</tbody>
						</table>

						<label class="form-label">Video</label>
						<table class="table no-more-tables" >
							<thead>
							<tr>
								<th>Tên</th>
								<th>URL</th>
							</tr>
							</thead>
							<tbody>
							<tr ng-repeat="video in product_video">
								<td>
									<input class="form-control" disabled type="text" ng-model="video.name">
								</td>
								<td>
									<input class="form-control" disabled type="text" ng-model="video.url">
								</td>
							</tr>
							</tbody>
						</table>

						<div class="form-group" ng-if="product.product_attributes">
							<label class="form-label">Thông số kỹ thuật:</label>
							<div ng-bind-html="trustedAppTitle"></div>
						</div>
					</div>
				</div>

				<div class="card">
					<div class="card-header">
						<h4>Giá sản phẩm</h4>
						<div class="tools">
							<a href="javascript:;" class="collapse"></a>
						</div>
					</div>
					<div class="card-block">
						<div class="form-group">
							<label class="form-label">Giá vốn</label>
							<input class="form-control" value="<% toNumber(product.cost_price) %>" disabled>
						</div>
						<table class="table no-more-tables">
							<thead>
								<tr>
									<th class="text-center">Loại giá</th>
									<th class="text-center">Hệ số</th>
									<th class="text-center">Giá công thức</th>
									<th class="text-center">Giá bán</th>
									<th class="text-center">Định mức đàm phán giá (%)</th>
									<th class="text-center">Ngày hiệu lực</th>
								</tr>
							</thead>
							<tbody>
								<tr ng-repeat="item in product_prices">
									<td>
										<% namePrice(item.price_type) %>
									</td>
									<td class="text-center">
										<% toNumber(item.coefficient) %>
									</td>

									<td class="text-center">
										<% toNumber(item.coefficient * product.cost_price) %>
									</td>

									<td class="text-center">
										<% toNumber(item.price) %>
									</td>

									<td class="text-center">
										<% toNumber(item.sale_max_percent) %>
									</td>

									<td class="text-center">
										<% getDate(item.launch_date) | date: 'dd/MM/yyyy' %>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card">
					<div class="card-header">
						<h4>Phân loại</h4>
						<div class="tools">
							<a href="javascript:;" class="collapse"></a>
						</div>
					</div>
					<div class="card-block">
						<br>
						<div class="form-group">
							<label class="form-label">Thương hiệu</label>
							<div class="input-group">
								<select ng-model="product.brand_id" class="form-control" disabled
										ng-options="i.id as (i.name) for i in brands">
									<option></option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="form-label">Hãng sản xuất</label>
							<div class="input-group">
								<select ng-model="product.manufacture_id" class="form-control" disabled
										ng-options="i.id as (i.name) for i in manufactures">
									<option></option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="form-label">Xuất xứ</label>
							<div class="input-group">
								<select ng-model="product.origin_id" class="form-control" disabled
										ng-options="i.id as (i.name) for i in origins">
									<option></option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="form-label">Nhóm sản phẩm <span class="text-danger">(*)</span></label>
							<div class="input-group">
								<select ng-model="product.group_id" class="form-control" disabled
										ng-options="i.id as (i.name) for i in groups">
									<option></option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="form-label"><b>Danh mục:</b> </label>
							<p>
								<span ng-repeat="item in categories">
									<% item.name %><br>
								</span>
							<p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('script')
<script>
    app.controller('ProductVersionShow', function ($scope, $http, $sce) {
        $scope.data = <?php echo json_encode($data); ?>;

        $scope.product = $scope.data.product;

        $scope.cates = cates;
        $scope.categories = $scope.data.product_categories;
        $scope.trustedAppTitle = $sce.trustAsHtml($scope.product.product_attributes);
        $scope.product_prices = $scope.data.product_prices;
        $scope.product_video = $scope.data.product_video;
        $scope.product_attributes = $scope.data.product_attributes;
        $scope.product_galleries = $scope.data.product_galleries;
        $scope.attributes = $scope.data.attributes;
        $scope.unittechs = $scope.data.unittechs;

        $scope.units = <?php echo json_encode($units); ?>;
        $scope.brands = <?php echo json_encode($brands); ?>;
        $scope.manufactures = <?php echo json_encode($manufactures); ?>;
        $scope.origins = <?php echo json_encode($origins); ?>;
        $scope.groups = <?php echo json_encode($groups); ?>;

        $scope.toNumber = function(numberString) {
            if (!numberString || numberString === '' || numberString === null) {
                return null;
            }

            numberString = numberString.toString();
            const number =  parseFloat(numberString.replace(/,/g, ''));
            return Number(number).toLocaleString('en');
        };

        $scope.getDate = function(time) {
            return new Date(time);
        };

        $scope.namePrice = getNamePrice;
    });
</script>
@endsection
