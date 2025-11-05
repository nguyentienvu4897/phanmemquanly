@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
	#search-header th {
		padding: 4px 6px!important;
	}
	.stick-column {
		left: 0;
		position: sticky;
	}
</style>
@endsection
@section('title')
    Cập nhật nhanh giá hàng hóa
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
									<th rowspan="2">Mã lắp ráp</th>
									<th rowspan="2">Hãng sản xuất</th>
									<th rowspan="2" class="no-wrap">
										Model
										<button class="btn btn-link text-secondary" ng-click="orderColumn('model_name')">
											<i ng-if="!isOrdering('model_name')" class="fa fa-fw fa-sort"></i>
											<i ng-if="isOrdering('model_name') && order.value == 'asc'" class="fa fa-fw fa-sort-asc"></i>
											<i ng-if="isOrdering('model_name') && order.value == 'desc'" class="fa fa-fw fa-sort-desc"></i>
										</button>
									</th>
									<th rowspan="2" class="stick-column no-wrap">
										Mã hàng hóa
										<button class="btn btn-link text-secondary" ng-click="orderColumn('code')">
											<i ng-if="!isOrdering('code')" class="fa fa-fw fa-sort"></i>
											<i ng-if="isOrdering('code') && order.value == 'asc'" class="fa fa-fw fa-sort-asc"></i>
											<i ng-if="isOrdering('code') && order.value == 'desc'" class="fa fa-fw fa-sort-desc"></i>
										</button>
									</th>
                                    <th rowspan="2">Loại hàng hóa</th>
                                    <th rowspan="2">Tồn kho</th>
									<th rowspan="2">Giá vốn</th>
									<th rowspan="2">Định mức công</th>
{{--									<th rowspan="2">Định mức đàm phán giá hàng thúc đẩy bán(%)</th>--}}
									<th colspan="7" class="text-center">Giá</th>
									<th rowspan="2">Hành động</th>
								</tr>
								<tr>
									<th>Loại</th>
									<th>Giá hiện tại</th>
									<th>Hệ số</th>
									<th>Giá công thức</th>
									<th>Giá mới</th>
									<th>Định mức đàm phán giá</th>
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
									<th class="stick-column bg-white"><input type="text" class="form-control" ng-model="search.code" ng-change="filter(1)"></th>
									<th>
                                        <select class="form-control select2" ng-model="search.product_cate" ng-change="filter(1)">
                                            <option value="">Loại hàng hóa</option>
                                            <option ng-repeat="cate in product_cates" ng-value="cate.id"><% cate.name %></option>
                                        </select>
                                    </th>
                                    <th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<tr ng-if="loading.search">
									<td colspan="15"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && products && !products.length">
									<td colspan="15">Chưa có dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && products && products.length" ng-repeat-start="product in products">
									<td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.name %></td>
									<td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
										<select class="form-control select2-dynamic" ng-model="product.unit" style="width: 80px" ng-change="updateProductStock(product)">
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
											- <b><% rp.product.code %></b> - <% rp.product.order_code.name %> - <% rp.qty | number %>
										</div>
									</td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.manufacture_name %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model.name %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle stick-column bg-white"><% product.code %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle stick-column bg-white"><% getProductCateName(product.product_cate) %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.in_warehouse %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle" style="min-width: 100px">
										<input type="text" class="form-control" ng-model="product.current_unit.cost_price" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id].cost_price">
											<strong><% errors[product.id].cost_price[0] %></strong>
										</span>
									</td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle">
										<input type="number" class="form-control short-quantity" ng-model="product.norm" ng-disabled="loading[product.id]" step="0.001">
										<span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id].norm">
											<strong><% errors[product.id].norm[0] %></strong>
										</span>
									</td>
{{--                                    <td rowspan="<% product.rowspan %>" class="v-align-middle">--}}
{{--                                        <input type="number" class="form-control short-quantity" ng-model="product.current_unit.liquidation_sale_max_percent_coefficient" ng-disabled="loading[product.id]" step="0.001">--}}
{{--                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id].norm">--}}
{{--											<strong><% errors[product.id].liquidation_sale_max_percent_coefficient[0] %></strong>--}}
{{--										</span>--}}
{{--                                    </td>--}}
									<td colspan="7" class="p-0"></td>
									<td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
										<button type="button" class="btn btn-link" title="Cập nhật" ng-click="updatePrice(product)" ng-disabled="loading[product.id] || !product.current_unit">
											<i ng-if="!loading[product.id]" class="fa fa-save"></i>
											<i ng-if="loading[product.id]" class="fa fa-spin fa-spinner"></i>
										</button>
									</td>
								</tr>
								<tr ng-repeat-start="p in product.current_unit.prices"  ng-if="!loading.search">
									<td rowspan="<% p.rowspan %>" style="min-width: 100px">
										<% getNamePrice(p.price_type_id) %>
										<div ng-if="!p.expected_prices || !p.expected_prices.length">
											<a href="javascript:void(0)" ng-click="p.addExpectedPrice()">
												<small>Thêm giá hiệu lực</small>
											</a>
										</div>
									</td>
									<td style="min-width: 100px"><% p.current_price %></td>
									<td>
										<input type="number" step="0.1" class="form-control short-quantity" ng-model="p.coefficient" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id]['prices.' + $index + '.coefficient']">
											<strong><% errors[product.id]['prices.' + $index + '.coefficient'][0] %></strong>
										</span>
									</td>
									<td><% p.recipe_price | number:0 %></td>
									<td style="min-width: 100px">
										<input type="text" class="form-control" ng-model="p.price" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id]['prices.' + $index + '.price']">
											<strong><% errors[product.id]['prices.' + $index + '.price'][0] %></strong>
										</span>
									</td>
									<td>
										<input type="number" step="1" class="form-control short-quantity" ng-model="p.sale_max_percent" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert" ng-if="errors[product.id] && errors[product.id]['prices.' + $index + '.sale_max_percent']">
											<strong><% errors[product.id]['prices.' + $index + '.sale_max_percent'][0] %></strong>
										</span>
									</td>
									<td><b class="text-success">Đang áp dụng</b></td>
								</tr>
								<tr ng-repeat="ep in p.expected_prices">
									<td>-</td>
                                    <td>
										<input type="number" step="0.1" class="form-control short-quantity" ng-model="ep.coefficient" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert">
											<strong><% errors[product.id]['prices.' + $parent.$index + '.expected_prices.' + $index + '.coefficient'][0] %></strong>
										</span>
									</td>
									<td><% ep.recipe_price | number %></td>
									<td style="min-width: 100px">
										<input type="text" class="form-control" ng-model="ep.price" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert">
										<strong><% errors[product.id]['prices.' + $parent.$index + '.expected_prices.' + $index + '.price'][0] %></strong>
										</span>
									</td>
									<td>
										<input type="number" step="1" class="form-control short-quantity" ng-model="ep.sale_max_percent" ng-disabled="loading[product.id] || !product.current_unit">
										<span class="invalid-feedback d-block" role="alert">
										<strong><% errors[product.id]['prices.' + $parent.$index + '.expected_prices.' + $index + '.sale_max_percent'][0] %></strong>
										</span>
									</td>
                                    <td>
                                        <div class="d-flex">
                                            <input class="form-control date" style="height:38px" ng-model="ep.effect_date" type="text">
                                            <button class="btn btn-link ml-auto text-danger" ng-click="p.removeExpectedPrice($index)">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
										<strong><% errors[product.id]['prices.' + $parent.$index + '.expected_prices.' + $index + '.effect_date'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
								<tr ng-repeat-end></tr>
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
		$scope.manufactures = @json($manufactures);
		$scope.models = @json($models);
		$scope.current = {page: 1};
		$scope.total_items = 0;
		$scope.per_page = 20;
		let draw = 0;

		$scope.search = {
			name: '',
			model: '',
			manufacture: ''
		}
		$scope.order = {};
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
					order: $scope.order,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw,
                    get_stock_of_product: true
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.products = response.data.data.map(val => new ProductWithPrice(val));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;

                        let data = {
                            employee_id: {{\Auth::user()->id}},
                            products: $scope.products.map(val => ({
                                product_id: val.id,
                                unit_id: val.unit
                            })),
                            get_by_company: 1
                        };

                        sendRequest({
                            type: 'POST',
                            url: "{{ route('warehouseInfo.stockOfProducts') }}",
                            data: data,
                            success: function(response) {
                                if (response.success) {
                                    $scope.updateInStock(response.data);
                                } else {
                                    toastr.warning(response.message);
                                }
                            },
                        });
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

		$scope.orderColumn = function(col) {
			let value = 'asc';
			if ($scope.isOrdering(col)) value = $scope.order.value == 'asc' ? 'desc' : 'asc';
			this.order.name = col;
			this.order.value = value;
			$scope.filter();
		}

		$scope.isOrdering = function(col) {
			return $scope.order.name == col;
		}

		$scope.updateProductStock = function (product) {
            let data = {
                employee_id: {{\Auth::user()->id}},
                products: [
                    {
                        product_id: product.id,
                        unit_id: product.unit
                    }
                ],
                get_by_company: 1
            };

            sendRequest({
                type: 'POST',
                url: "{{ route('warehouseInfo.stockOfProducts') }}",
                data: data,
                success: function(response) {
                    if (response.success) {
                        $scope.updateInStock(response.data);
                    } else {
                        toastr.warning(response.message);
                    }
                },
            });
        }

        $scope.updateInStock = function (products){
            $scope.products.forEach((val, k) => {
                let product = products.find(p => p.product_id == val.id);
                if (product)
                    $scope.products[k].in_warehouse = product.in_warehouse ;
            })
            $scope.$apply()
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
        $scope.product_cates = cates;

        $scope.getProductCateName = function (product_cate) {
            return $scope.product_cates.find(val => val.id == product_cate)?.name;
        }
    });
</script>
@include('partials.confirm')
@endsection
