@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Khai báo tồn đầu kỳ
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                {{-- <div class="card-header">
                    <h4>Chi tiết</h4>
                </div> --}}
                <div class="card-block">
                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.warehouse_id">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id"><% w.code %> - <% w.name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['warehouse_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div> --}}
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Đơn vị tính <span class="text-danger">(*)</span></th>
                                <th>Kho <span class="text-danger">(*)</span></th>
                                <th>Số lượng <span class="text-danger">(*)</span></th>
                                <th>Giá trị <span class="text-danger">(*)</span></th>
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="searchProduct()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="6">Tổng cộng</th>
                                <th><% form.sum_qty | my_number %></th>
                                <th><% form.sum_price | my_number %></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowSpan %>" class="text-center"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.product_name %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.model.name %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.code %></td>
                                    <td rowspan="<% product.rowSpan %>">
                                        <select class="form-control select2" ng-model="product.unit_id">
                                            <option value="">Chọn đơn vị</option>
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                        </span>
                                        <div>
                                            <span class="btn-link cursor-pointer" ng-click="product.addAccWarehouse()"><i class="fa fa-plus"></i>Thêm kho</span>
                                        </div>
                                    </td>
                                    <td class="p-0" colspan="3"></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeProduct($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat="acc in product.acc_warehouses">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <select class="form-control select2" ng-model="acc.accounting_warehouse_id">
                                                <option value="">Chọn kho</option>
                                                <option ng-repeat="w in accounting_warehouses" value="<% w.id %>" ng-selected="acc.accounting_warehouse_id == w.id">
                                                    <% w.code %> - <% w.name %>
                                                </option>
                                            </select>
                                            <span class="text-danger cursor-pointer ml-1" ng-click="product.removeAccWarehouse($index)"><i class="fa fa-remove"></i></span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$index + '.acc_warehouses.' + $index + '.accounting_warehouse_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="number" step=".01" ng-model="acc.qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$index + '.acc_warehouses.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" ng-model="acc.total_price">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$index + '.acc_warehouses.' + $index + '.total_price'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="!form.products.length">
                                    <td colspan="9">Chưa chọn hàng hóa</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['products'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Thêm
        </button>
        <a href="{{ route('beginningStock.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchProduct')
    @include('partials.modals.selectPositionModal')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.BeginningAccountingStockAccWarehouse')
@include('partials.classes.warehouse.BeginningAccountingStockProduct')
@include('partials.classes.warehouse.BeginningAccountingStock')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new BeginningAccountingStock({}, $scope);
    let searchPositionType = 'import';

    @include('partials.modals.js.selectPositionModalJs')
    @include('partials.modals.js.searchProductJs')
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getByCompany());

    $scope.addProduct = function(product) {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            data: {
                request_type: 'begin_accounting_stock'
            },
            success: function(response) {
                if (response.success) {
                    $scope.form.addProduct(response.data);
                    toastr.success('Thêm thành công');
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }


    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('beginningAccountingStock.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (status == 3) window.location.href = "{{ route('beginningAccountingStock.index') }}";
                    else {
                        $scope.form = new BeginningAccountingStock({});
                    }
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
                triggerSelect2();
            }
        });
    }
})
</script>
@endsection
