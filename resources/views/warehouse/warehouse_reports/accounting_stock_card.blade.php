@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .classify-section {
        height: 300px;
        max-height: 300px;
        overflow: auto;
        border: 1px solid #ccc;
        padding: 5px;
    }
    #summary {
        background-color: #e0ffd9;
    }
</style>
@endsection

@section('title')
    Sổ chi tiết vật tư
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
                        <div class="col-md-2 ">
                            <div class="form-group custom-group">
                                <label>Từ ngày:</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="required-label">Hàng hóa</label>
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
                        @if(auth()->user()->can('Xem báo cáo hàng tồn kho theo tổng công ty'))
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.company_id">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label>Kho:</label>
                                <select class="select2 form-control" multiple ng-model="form.accounting_warehouse_ids">
                                    <option ng-repeat="e in acc_warehouses" ng-selected="arrayInclude(form.accounting_warehouse_ids, e.id)" value="<% e.id %>"> <% e.name %></option>
                                </select>
                            </div>
                        </div>

                    </div>
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-primary" ng-click="filter()" ng-disabled="loading.search || !form.product || !form.accounting_warehouse_ids">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>

                        <button class="btn btn-primary export-button" data-href="{{route('warehouseReport.accountingStockCard.export')}}">
                            <i class="fa fa-file-excel-o"></i>
                            Xuất excel
                        </button>

                        <button class="btn btn-primary print-button" data-href="{{route('warehouseReport.accountingStockCard.print')}}">
                            <i class ="fa fa-print"></i>
                            In
                        </button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
						<thead class="sticky-thead">
							<tr>
								<th rowspan="2">Ngày chứng từ</th>
                                <th rowspan="2">Số chứng từ</th>
                                <th rowspan="2">Khách hàng</th>
                                <th rowspan="2">Diễn giải</th>
                                <th rowspan="2">Đơn giá</th>
                                <th colspan="2">Nhập</th>
                                <th colspan="2">Xuất</th>
                                <th colspan="2">Tồn</th>
                                <th rowspan="2">NVKD</th>
							</tr>
                            <tr>
								<th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
							</tr>
						</thead>
                        <tbody ng-if="!loading.search && product" id="summary">
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Đơn vị tính</b>
                                </td>
                                <td colspan="4"></td>
                                <td colspan="2" style="width: 250px">
                                    <select class="form-control select2-dynamic" ng-model="product.unit">
										<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
											<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
										</option>
									</select>
                                </td>
                                <td></td>
							</tr>
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Tồn đầu kỳ</b>
                                </td>
                                <td colspan="4"></td>
                                <td class="text-center"><b><% product.display_qty_before | number:0 %></b></td>
                                <td class="text-center"><b><% product.value_before | number:0 %></b></td>
                                <td></td>
							</tr>
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Nhập trong kỳ</b>
                                </td>
                                <td class="text-center"><b><% product.display_import_qty ? (product.display_import_qty | numberOrHyphen) : '' %></b></td>
                                <td class="text-center"><b><% product.import_value | number:0 %></b></td>
                                <td colspan="4"></td>
                                <td></td>
							</tr>
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Xuất trong kỳ</b>
                                </td>
                                <td colspan="2"></td>
                                <td class="text-center"><b><% product.display_export_qty ? (product.display_export_qty | number:0) : '' %></b></td>
                                <td class="text-center"><b><% product.export_value | number:0 %></b></td>
                                <td colspan="2"></td>
                                <td></td>
							</tr>
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Tồn cuối kỳ</b>
                                </td>
                                <td colspan="4"></td>
                                <td class="text-center"><b><% product.display_qty_after | numberOrHyphen %></b></td>
                                <td class="text-center"><b><% product.value_after | number:0 %></b></td>
                                <td></td>
							</tr>
                        </tbody>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="12"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && !product">
								<td colspan="12">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && product" ng-repeat="d in product.details">
								<td class="v-align-middle"><% d.license_date %></td>
                                <td class="v-align-middle">
                                    <a target="_blank" href="<% d.license_link %>" ng-if="d.license_link">
                                        <% d.license_code %>
                                    </a>
                                    <span ng-if="!d.license_link"><% d.license_code %></span>
                                </td>
                                <td class="v-align-middle"><% d.target_name %></td>
                                <td class="v-align-middle"><% d.license_note %></td>
                                <td class="v-align-middle"><% d.display_price | number:0 %></td>
								<td class="text-center v-align-middle"><% d.display_import_qty ? (d.display_import_qty| numberOrHyphen) : '' %></td>
                                <td class="text-center v-align-middle"><% d.display_import_value ? (d.display_import_value | number:0) : '' %></td>
								<td class="text-center v-align-middle"><% d.display_export_qty ? (d.display_export_qty | number:0) : '' %></td>
                                <td class="text-center v-align-middle"><% d.display_export_value ? (d.display_export_value |number:0) : '' %></td>
                                <td class="text-center v-align-middle"><% d.display_stock_qty ? (d.display_stock_qty | numberOrHyphen) : '' %></td>
                                <td class="text-center v-align-middle"><% d.value_after ? (d.value_after | number:0) : '' %></td>
                                <td class="v-align-middle"><% d.requester %></td>
							</tr>
						</tbody>
					</table>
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
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.AccountingStockCardProductDetail')
@include('partials.classes.warehouse.AccountingStockCardProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});
        @if ($to_date)
            $scope.form.to_date = "{{ $to_date }}";
        @endif

        @if ($from_date)
            $scope.form.from_date = "{{ $from_date }}";
        @endif

        @if ($product)
            $scope.form.product = @json($product);
        @endif

        @if ($accounting_warehouses)
            let accounting_warehouse_id_ary = @json($accounting_warehouses);
            $scope.form.accounting_warehouse_ids = accounting_warehouse_id_ary.map(w => w.id);
        @endif

        $scope.companies = @json($companies);

        @include('warehouse.warehouse_reports.js')

		$scope.filter = function() {
			draw++;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.accountingStockCardSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        if (response.data) {
                            $scope.product = new AccountingStockCardProduct(response.data);
                            console.log( $scope.product)
                            $scope.product.details = response.details;
                        } else {
                            $scope.product = null;
                        }
					} else {
                        toastr.warning(response.message);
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

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

        if ($scope.form.to_date && $scope.form.from_date && $scope.form.product) {
            $scope.filter();
        }

        $(document).on('click', '.export-button', function(event) {
            if (!$scope.form.product || !$scope.form.accounting_warehouse_ids) {
                toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                return;
            }

            window.location.href = $(this).data('href') + "?" + $.param($scope.form.submit_data) + '&product_unit_id='+$scope.product?.unit;
        })

        $(document).on('click', '.print-button', function(event) {
            if (!$scope.form.product || !$scope.form.accounting_warehouse_ids) {
                toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                return;
            }

            window.open($(this).data('href') + "?" + $.param($scope.form.submit_data)  +'&product_unit_id='+$scope.product?.unit, '_blank');
        })

        @include('partials.modals.js.searchProductJs')
    })
</script>
@endsection
