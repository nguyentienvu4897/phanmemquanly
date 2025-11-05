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
    Định mức công hàng hóa
@endsection

@section('content')
<div ng-controller="Tech">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="table-responsive mb-2">
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead class="sticky-thead">
								<tr>
									<th rowspan="2" style="min-width: 150px">Tên hàng hóa</th>
									<th rowspan="2">Đơn vị</th>
									<th rowspan="2">Hãng sản xuất</th>
									<th rowspan="2">Model</th>
									<th rowspan="2">Mã hàng hóa</th>
									<th colspan="3">Định mức công</th>
									<th rowspan="2" style="min-width: 150px">Hành động</th>
								</tr>
								<tr>
									<th style="min-width: 200px">Kiểu công việc</th>
									<th style="min-width: 150px">SP 1</th>
									<th style="min-width: 150px">SP 2+</th>
								</tr>
							</thead>
							<thead>
								<tr id="search-header">
									<th><input type="text" class="form-control" ng-model="search.name" ng-change="filter(1)"></th>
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
									<td colspan="9"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && products && !products.length">
									<td colspan="9">Chưa có dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && products && products.length" ng-repeat-start="product in products">
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.name %></td>
									<td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
										<% product.base_unit %>
									</td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.manufacture.name %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model.name %></td>
									<td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
									<td colspan="4" class="p-0 border-none"></td>
								</tr>
								<tr ng-repeat="n in product.norms" ng-if="!loading.search">
									<td>
										<select class="form-control select2-dynamic" ng-model="n.job_type_id">
											<option value="">Chọn kiểu công việc</option>
											<option ng-repeat="t in n.types" value="<% t.id %>" ng-selected="t.id == n.job_type_id">
												<% t.name %>
											</option>
										</select>
										<span class="invalid-feedback d-block" role="alert">
											<strong><% n.errors.job_type_id[0] %></strong>
										</span>
									</td>
									<td>
										<input type="number" class="form-control" ng-model="n._sp1" ng-disabled="n.loading" step="0.000001">
										<span class="invalid-feedback d-block" role="alert">
											<strong><% n.errors.sp1[0] %></strong>
										</span>
									</td>
									<td>
										<input type="number" class="form-control" ng-model="n._sp2" ng-disabled="n.loading" step="0.000001">
										<span class="invalid-feedback d-block" role="alert">
											<strong><% n.errors.sp2[0] %></strong>
										</span>
									</td>
									<td class="text-center px-0">
										<button type="button" class="btn btn-link mr-1" title="Cập nhật"
											ng-click="updateNorm(n)" ng-disabled="n.loading"
											ng-class="{'text-danger': !n.id}">
											<i ng-if="!n.loading" class="fa fa-save"></i>
											<i ng-if="n.loading" class="fa fa-spin fa-spinner"></i>
										</button>
										<button type="button" class="btn btn-link text-danger mr-1" title="Xóa" ng-if="!n.id"
											ng-click="product.removeNorm($index)" ng-disabled="n.loading">
											<i class="fa fa-times"></i>
										</button>
										<a type="button" class="btn btn-link" title="Lịch sử" ng-if="n.id" target="_blank"
											href="/admin/tech/job_norms/<% n.id %>/history" ng-disabled="n.loading">
											<i class="fa fa-history"></i>
										</a>
									</td>
								</tr>
								<tr ng-if="!loading.search">
									<td colspan="3">
										<a href="javascript:void(0)" ng-click="product.addNorm()">
											<i class="fa fa-plus"></i> Thêm kiểu công việc
										</a>
									</td>
									<td></td>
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
@include('partials.classes.tech.ProductWithNorm')
<script>
	angular.module("App").requires.push('ui.bootstrap');
	app.controller('Tech', function ($scope) {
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
                url: "{{ route('JobNorm.searchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.search,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.products = response.data.data.map(val => new ProductWithNorm(val));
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

		$scope.updateNorm = function(norm) {
			norm.loading = true;
			norm.errors = null;
			let url = "{{ route('JobNorm.store') }}";
			if (norm.id) url = '/admin/tech/job_norms/' + norm.id + '/update';
			$.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: norm.submit_data,
                success: function(response) {
                    if (response.success) {
						norm.id = response.data.id;
						toastr.success(response.message);
					} else {
						norm.errors = response.errors;
						toastr.warning(response.message);
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					norm.loading = false;
					$scope.$applyAsync();
				}
            });

		}
    });
</script>
@endsection
