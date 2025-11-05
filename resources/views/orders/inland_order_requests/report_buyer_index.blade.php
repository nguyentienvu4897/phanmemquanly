@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
@endsection

@section('title')
BÁO CÁO CHI TIẾT DUYỆT GIÁ HÀNG MUA NGOÀI
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Bộ lọc</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày:</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu yêu cầu:</label>
                                <input class="form-control" ng-model="form.order_code" placeholder="Nhập phiếu yêu cầu...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Người yêu cầu:</label>
                                <select class="form-control select2 created_by_id" ng-model="form.created_by_id">
                                    <option value="">Chọn người yêu cầu</option>
                                    <option ng-repeat="e in created_by" ng-value="e.id"  ng-selected="e.id === form.created_by_id">
                                        <% e.code + ' - ' + e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phòng yêu cầu:</label>
                                <select class="form-control select2 department_id" ng-model="form.department_id">
                                    <option value="">Chọn phòng yêu cầu</option>
                                    <option ng-repeat="e in departments" ng-value="e.id" ng-selected="e.id === form.department_id">
                                        <% e.code + ' - ' + e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Người duyệt giá:</label>
                                <select class="form-control select2 aprrove_id" ng-model="form.aprrove_id" multiple>
                                    <option ng-repeat="e in aprrove" ng-value="e.id" ng-selected="e.id === form.aprrove_id">
                                        <% e.code + ' - ' + e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hàng hóa</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product.name %>" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="searchProduct({type: 'include_deleted'})">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-primary" ng-click="filter(1)"  ng-disabled="loading.search || !(form.to_date && form.from_date)">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success refresh-button " ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>

                        <a href="<% (!loading.search && products && products.length) ? printURL() : '#' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search  || !(products && products.length)">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a>
                        <a href="<% (!loading.search && products && products.length) ? exportExcelURL() : 'javascript:void(0)' %>" target="<% (!loading.search && products && products.length) ? '_blank' : '' %>" class="btn btn-primary text-light mr-1" ng-disabled="loading.search  || !(products && products.length)">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="table-responsive mb-2">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Phiếu yêu cầu</th>
                                    <th ng-click="sortTable('created_at')">
                                        Ngày yêu cầu
                                    <i ng-if="sortColumn == 'created_at'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'created_at'" class="fa fa-sort" aria-hidden="true"></i>
                                    </th>
                                    <th>Người yêu cầu</th>
                                    <th>Phòng yêu cầu</th>
                                    <th>Người duyệt giá</th>
                                    <th ng-click="sortTable('approved_time')">Ngày duyệt giá
                                    <i ng-if="sortColumn == 'approved_time'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'approved_time'" class="fa  fa-sort" aria-hidden="true"></i>
                                    </th>
                                    <th>Số lượng</th>
                                    <th>Đơn giá đề xuất mua</th>
                                    <th>Thành tiền đề xuất mua</th>
                                    <th>Đơn giá duyệt mua</th>
                                    <th>Thành tiền duyệt mua</th>
                                    <th>Chênh lệch</th>
                                </tr>
                                <tr>
                                    <th colspan="9">Tổng cộng</th>
                                    <th colspan="6" ng-if="loading.search"><i class="fa fa-spin fa-spinner"></i></th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary.sum_qty | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary.sum_total_suggest_price | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary.sum_total_supplier_price | my_number %>
                                    </th>
                                    <th ng-if="!loading.search" class="text-right">
                                        <% summary.sum_diff_price | my_number %>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="loading.search">
                                    <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!(!loading.search && products && products.length)">
                                    <td colspan="15">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && products && products.length" ng-repeat="product in products">
                                    <td class="v-align-middle">
                                    <% ((current.page - 1) * 20 + 1) + $index %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.p_name %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.p_code %>
                                    </td>
                                    <td class="v-align-middle">
                                        <a ng-if="product.type == 1" href="/admin/orders/inland_order_requests/<% product.id  %>/show"  target="_blank"><% product.code  %></a>
                                        <a ng-if="product.type == 2" href="/admin/orders/inland_purchase_invoice/<% product.id  %>/show"  target="_blank"><% product.code  %></a>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.created_at %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.e_fullname %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.d_code %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.ap_fullname %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.approved_time %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.p_qty | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.p_suggest_price | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.total_suggest_price | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.p_supplier_price | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.total_supplier_price | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.diff_price | my_number %>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10" class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.ReportBuyerIndex')
@include('partials.classes.order.ReportBuyerProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form= new ReportBuyerIndex({});
        $scope.created_by = @json($created_by);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.departments = @json($departments);
        $scope.aprrove = @json($aprrove);
        $scope.loading = {};
        $scope.errors = {};
        $scope.arrayInclude = arrayInclude;
        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 20;
        $scope.sortColumn = 'approved_time';
        $scope.sortOrder = 'desc';
        let draw = 0;

        $scope.getIndex = function(index) {
            return ($scope.current.page - 1) * $scope.per_page + index + 1;
        }

        $scope.sortTable = function(column) {
            if ($scope.sortColumn === column) {
                // Đảo ngược thứ tự sắp xếp nếu cùng cột đã được sắp xếp trước đó
                $scope.sortOrder = $scope.sortOrder === 'asc' ? 'desc' : 'asc';
            } else {
                // Sắp xếp theo cột mới
                $scope.sortColumn = column;
                $scope.sortOrder = 'asc';
            }
            $scope.filter(1);
        };


        $scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('inlandOrderRequest.reportForBuyerSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
                    sortColumn: $scope.sortColumn,
                    sortOrder: $scope.sortOrder,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.products = response.data.data.map(val => new ReportBuyerProduct(val));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
                        $scope.summary = response.summary;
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

        $scope.clear = function () {
            $scope.form.to_date = null;
            $scope.form.from_date = null;
            $scope.form.order_code = null;
            $scope.form.created_by_id = '';
            $scope.form.department_id = '';
            $scope.form.aprrove_id = null;
            $scope.form.product = null;
            setTimeout(function() {
                $('.created_by_id').val("").trigger('change');
                $('.department_id').val("").trigger('change');
                $('.aprrove_id').val(null).trigger('change');
            }, 0);
        }

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            let sortColumn = $scope.sortColumn;
            let sortOrder = $scope.sortOrder;
            params.sortColumn = sortColumn;
            params.sortOrder = sortOrder;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/orders/inland_order_requests/exportReportForBuyer?${$.param(params)}`;
        }

        $scope.printURL = function() {
            let params = $scope.form.submit_data;
            let sortColumn = $scope.sortColumn;
            let sortOrder = $scope.sortOrder;
            params.sortColumn = sortColumn;
            params.sortOrder = sortOrder;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/orders/inland_order_requests/printReportForBuyer?${$.param(params)}`;
        }

        $(document).on('click', '.export-button', function(event) {
        })

        $(document).on('click', '.print-button', function(event) {
        })
        @include('partials.modals.js.searchProductJs')
    })
</script>
@endsection
