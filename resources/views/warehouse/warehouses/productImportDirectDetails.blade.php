@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
    .basic-table .head-col-1 {
        min-width: 50px;
        position: sticky;
        left: 0;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
</style>
@endsection
@section('title')
    Báo cáo tồn hàng nhập xuất thẳng theo nhân viên
@endsection

@section('breadcrumb')

@endsection
@section('content')
<div ng-controller="ProductImportDirectDetail">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Bộ lọc</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        @include('partials.common.company-department-filter-singer')
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-1">
                            <div class="form-group custom-group">
                                <label >Thương hiệu</label>
                                <select class="select2 form-control" ng-model="form.brand">
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="b in brands" value="<% b.id %>">
                                        <% b.name %>
                                    </option>
                                </select>
                            </div>
						</div>
						<div class="col-md-3 mb-1">
                            <div class="form-group custom-group">
                                <label >Hãng sản xuất</label>
                                <select class="select2 form-control" ng-model="form.manufacture">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="m in manufactures" value="<% m.id %>">
                                        <% m.name %>
                                    </option>
                                </select>
                            </div>
						</div>
						<div class="col-md-3 mb-1">
                            <div class="form-group custom-group">
                                <label >Tên hàng</label>
							    <input class="form-control" ng-model="form.name" placeholder="Tên hàng...">
                            </div>
						</div>
						<div class="col-md-3 mb-1">
                            <div class="form-group custom-group">
                                <label >Mã hàng</label>
							    <input class="form-control" ng-model="form.code" placeholder="Mã hàng...">
                            </div>
						</div>
                    </div>


                    <div class="text-right">
                        <button class="btn btn-info" ng-click="filter(1)" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                            Lọc
                        </button>
                        <button class="btn btn-primary print-button" data-href="{{route('warehouseInfo.productImportDirectDetailsPrint')}}">
                            <i class ="fa fa-print" ng-if="!loading.search"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                            In
                        </button>
                        <button class="btn btn-primary export-button"
                                data-href="{{route('warehouseInfo.productImportDirectDetailsExport')}}">
                            <i class="fa fa-file-excel-o" ng-if="!loading.search"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                            Xuất excel
                        </button>
                        <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                            class="fa fa-refresh"></i></button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-block">
                    <div class="basic-table">
                        <table class="table table-condensed table-bordered table-head-border table-hover">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên hàng</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Mã hàng</th>
                                <th class="space-normal">Thương hiệu</th>
                                <th class="space-normal">ĐVT</th>
                                <th class="space-normal">SL tồn</th>
                            </tr>
                            <tr class="text-bold" ng-if="!loading.search && data && data.length">
                                <th class="text-center v-align-middle"></th>
                                <th class="text-center v-align-middle" colspan="5">Tổng cộng</th>
                                <th class="text-right v-align-middle"><% total.qty | numberOrHyphen %></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="text-bold" ng-if="!loading.search && data && data.length" ng-repeat-start="(index, department) in data track by $index">
                                <td class="text-left v-align-middle"><b><% $index + 1 %></b></td>
                                <td class="text-left v-align-middle" colspan="5" style="white-space: normal;"><% department.department_name %></td>
                                <td class="text-right v-align-middle"><% department.qty | numberOrHyphen %></td>
                            </tr>
                            <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(key, employee) in department.employees track by $index">
                                <td class="text-left v-align-middle"><b><% $parent.$parent.$index + 1 %>.<% $index+1 %></b></td>
                                <td class="text-left v-align-middle" colspan="5" style="white-space: normal;"><b><% employee.employee_name %></b></td>
                                <td class="text-right v-align-middle"><b><% employee.qty | numberOrHyphen %></b></td>
                            </tr>
                            <tr ng-if="!loading.search && data && data.length" ng-repeat="(pindex, product) in employee.products track by $index">
                                <td class="text-left v-align-middle"><% $parent.$parent.$parent.$index + 1 %>.<% $parent.$parent.$index + 1 %>.<% $index+1 %></td>
                                <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_name %></td>
                                <td class="text-left v-align-middle" style="white-space: normal;"><% product.model %></td>
                                <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_code %></td>
                                <td class="text-left v-align-middle" style="white-space: normal;"><% product.brand %></td>
                                <td class="text-left v-align-middle" style="white-space: normal;"><% product.unit_name %></td>
                                <td class="text-right v-align-middle"><% product.qty | numberOrHyphen %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-repeat-end></tr>

                            <tr ng-if="loading.search">
                                <td colspan="10"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && (!data || !data.length)">
                                <td colspan="10">Chưa có dữ liệu</td>
                            </tr>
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
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>

<script>
	angular.module("App").requires.push('ui.bootstrap');
	app.controller('ProductImportDirectDetail', function ($scope) {
	    let permissions = @json($permissions);
        @include('partials.common-js.company-department-filter-singer-js')
		$scope.brands = @json($brands);
		$scope.models = @json($models);
		$scope.manufactures = @json($manufactures);
        $scope.current = {page: 1};
		$scope.total_items = 0;
		$scope.per_page = 10;
        $scope.total = {};
		let draw = 0;

		$scope.form = {
			name: '',
			code: '',
			manufacture: '',
			brand: '',
            company_id: '',
			department_id: '',
			part_id: '',
			employee_id: ''
        }

		$scope.loading = {};
		$scope.errors = {};

		let current_search = $scope.form;

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseInfo.productImportDirectDetailSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.data = response.data.data;
                        $scope.total_items = response.data.total;
						$scope.total = response.total;
						$scope.current.page = response.data.current_page;
						current_search = $scope.search;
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

        $scope.onClear = () => {
            for (const item in $scope.form) {
                $scope.form[item] = '';
            }
            $scope.errors = {};
            setTimeout(function() {
                $('.select2').trigger('change');
            }, 0);
            $scope.$applyAsync();
        }

		$scope.filter(1);

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

        $(document).on('click', '.export-button', function (event) {
            window.location.href = $(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999";
        })

        $(document).on('click', '.print-button', function(event) {
            window.open($(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999", '_blank');
        })
    });
</script>
@endsection
