@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
	#search-header th {
		padding: 4px 6px!important;
	}
</style>
@endsection
@section('title')
    Hàng sắp điều chỉnh giá
@endsection

@section('breadcrumb')

@endsection
@section('content')
<div ng-controller="ProductList">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="table-responsive mb-2">
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead class="sticky-thead">
								<tr>
									<th rowspan="2" style="width: 150px">Tên hàng hóa</th>
									<th rowspan="2">Đơn vị</th>
									<th rowspan="2">Code đặt hàng</th>
									<th rowspan="2">Hãng sản xuất</th>
									<th rowspan="2">Model</th>
									<th rowspan="2">Mã hàng hóa</th>
									<th colspan="4" class="text-center">Giá</th>
								</tr>
								<tr>
									<th>Loại</th>
									<th>Giá hiện tại</th>
									<th>Giá sắp điều chỉnh</th>
									<th style="min-width: 175px">Ngày hiệu lực</th>
								</tr>
							</thead>
							<thead>
								<tr id="search-header">
									<th><input type="text" class="form-control" ng-model="search.name" ng-change="filter(1)"></th>
									<th></th>
									<th></th>
									<th>
										<select class="form-control select2" ng-model="search.manufacture" ng-change="filter(1)">
											<option value="">Hãng sản xuất</option>
											<option ng-repeat="m in manufactures" ng-value="m.id"><% m.name %></option>
										</select>
									</th>
									<th>
										<select class="form-control select2" ng-model="search.model" ng-change="filter(1)">
											<option value="">Model</option>
											<option ng-repeat="m in models" ng-value="m.id"><% m.name %></option>
										</select>
									</th>
									<th><input type="text" class="form-control" ng-model="search.code" ng-change="filter(1)"></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<tr ng-if="loading.search">
									<td colspan="10"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && products && !products.length">
									<td colspan="10">Chưa có dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && products && products.length" ng-repeat-start="product in products">
									<td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.name %></td>
									<td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
										<select class="form-control select2-dynamic" ng-model="product.unit" style="width: 80px">
											<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
												<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
											</option>
										</select>
										<span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id].unit_id">
											<strong><% errors[product.id].unit_id[0] %></strong>
										</span>
									</td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle">
										<div ng-repeat="rp in product.recipe_products">
											- <% rp.product.order_code.name %> - <% rp.product.code %> (<% rp.qty | number %>)
										</div>
									</td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.manufacture_name %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model.name %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
									<td colspan="4" class="p-0"></td>
								</tr>
								<tr ng-repeat="p in product.current_unit.prices" ng-if="!loading.search">
									<td style="min-width: 100px">
										<% getNamePrice(p.price_type_id) %>
									</td>
									<td class="text-right"><% p.current_price %></td>
									<td class="text-right"><% p.expected_prices[0].price %></td>
									<td><% p.expected_prices[0].effect_date %></td>
								</tr>
								<tr ng-repeat-end></tr>
							</tbody>
						</table>
					</div>
					<div class="text-right">
						<ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
							class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
@include('partials.classes.sale.ProductWithPrice')
<script>
	angular.module("App").requires.push('ui.bootstrap');
	app.controller('ProductList', function ($scope) {
		$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
		$scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
		$scope.current = {page: 1};
		$scope.total_items = 0;
		$scope.per_page = 20;
		let draw = 0;

		$scope.search = {
			name: '',
			model: '',
			manufacture: ''
		}
		$scope.loading = {};
		$scope.errors = {};

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('products.getProductsAndPrices') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.search,
					type: 'updating',
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.products = response.data.data.map(val => new ProductWithPrice(val, 'updating'));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.search = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.filter(1);

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

		$scope.updatePrice = function(product) {
			$scope.loading[product.id] = true;
			$scope.errors[product.id] = null;
			$.ajax({
                type: 'POST',
                url: `/admin/products/${product.id}/updatePrice`,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: product.submit_data,
                success: function(response) {
                    if (response.success) {
						product.setData(response.data);
						toastr.success(response.message);
					} else {
						$scope.errors[product.id] = response.errors;
						toastr.warning(response.message);
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading[product.id] = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.getNamePrice = getNamePrice;
    });
</script>
@include('partials.confirm')
@endsection
