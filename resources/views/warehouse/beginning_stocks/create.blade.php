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
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.warehouse_id">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id"><% w.name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['warehouse_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Công ty</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.company_id" ng-change="form.changeCompany()">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in companies" value="<% w.id %>" ng-selected="w.id == form.company_id"><% w.name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['company_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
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
                                <th>Tổng số lượng</th>
                                <th>Vị trí <span class="text-danger">(*)</span></th>
                                <th>Số lượng <span class="text-danger">(*)</span></th>
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button" ng-disabled="!form.warehouse_id"
                                        ng-click="searchProduct({request_type: begin_stock, warehouse_id: form.warehouse_id})">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="7">Tổng cộng</th>
                                <th><% form.sum_qty | my_number %></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowSpan %>" class="text-center"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.product_name %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.model.name || product.model_name %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.code || product.product_code %></td>
                                    <td rowspan="<% product.rowSpan %>">
                                        <select ng-if="product.units" class="form-control select2" ng-model="product.unit_id" disabled>
                                            <option value="">Chọn đơn vị</option>
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                        <input ng-if="product.unit" class="form-control select2" ng-model="product.unit.name" value="<% product.unit.name %>" disabled>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center">
                                        <% product.qty | number %>
                                        <div>
                                            <span class="btn-link cursor-pointer" ng-click="product.addPosition()"><i class="fa fa-plus"></i>Thêm kho</span>
                                        </div>
                                    </td>
                                    <td colspan="2" class="p-0"></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center v-align-middle">
                                        <button class="btn btn-link text-dangerr p-0" type="button"
                                            ng-click="form.removeProduct($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat="pos in product.positions">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Chọn vị trí..."
                                                    value="<% pos.position.code %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-secondary" type="button" ng-disabled="!product.unit_id || !form.warehouse_id"
                                                        ng-click="selectPosition(pos, product.id || product.product_id, product.unit_id, form.warehouse_id)">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="text-danger cursor-pointer ml-1" ng-click="product.removePosition($index)"><i class="fa fa-remove"></i></span>
                                        </div>

                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$index + '.positions.' + $index + '.position_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="number" step=".01" ng-model="pos.qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$index + '.positions.' + $index + '.qty'][0] %></strong>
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
@include('partials.classes.warehouse.BeginningStockProductPosition')
@include('partials.classes.warehouse.BeginningStockProduct')
@include('partials.classes.warehouse.BeginningStock')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new BeginningStock({}, $scope);
    let searchPositionType = 'import';

    @include('partials.modals.js.selectPositionModalJs')
    @include('partials.modals.js.searchProductJs')
    $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
    $scope.companies = @json(\App\Model\Common\Company::getForSelect());

    $scope.addProduct = function(product) {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            data: {
                request_type: 'begin_stock',
                warehouse_id: $scope.form.warehouse_id,
                company_id: $scope.form.company_id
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

    $scope.choosePosition = function(obj, position) {
        let status = true;
        obj.parent.positions.forEach ((pos) => {
            if (pos.position_id == position.id) {
                status = false;
                return;
            }
        })
        if (!status) {
            toastr.warning('Vị trí đã được chọn!');
            return false;
        }
        obj.position = position;
        obj.position_id = position.id;
        obj.position_code = position.code;
        $("#searchPosition").modal('hide');
    }

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('beginningStock.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (status == 3) window.location.href = "{{ route('beginningStock.index') }}";
                    else {
                        $scope.form = new BeginningStock({});
                        $scope.form.warehouse_id = '';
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
