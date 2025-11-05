@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê kho {{ $data->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Ngày kiểm kê</label>
                                <input type="text" class="form-control date"
                                    value="<% form.inventory_date %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Kho</label>
                                <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="show">
                                    <option value="">Chọn kho vật lý</option>
                                    <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id">
                                        <% w.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['warehouse_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['note'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="required-label">File đính kèm: </label>
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis"><% getFileName(d) %></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                            role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-hover table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Tổng SL</th>
                                        <th>Tổng SL thực kiểm</th>
                                        <th>Kho kế toán</th>
                                        <th>SL tồn kho kế toán</th>
                                        <th>Thực kiểm theo từng kho</th>
                                        <th>Chênh lệch</th>
                                        <th>Hành động</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code || product.product_code %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.qty | number %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.real_inventory_qty | number %></td>
                                        </tr>
                                        <tr ng-repeat="acc in product.acc_warehouses" ng-class="{'invalid': acc.invalid}">
                                            <td class="text-center v-align-middle"><% acc.accounting_warehouse.name %></td>
                                            <td class="text-center v-align-middle"><% acc.qty | number %></td>
                                            <td class="text-center v-align-middle">
                                                <input class="form-control" ng-model="acc.real_inventory_qty" />
                                            </td>
                                            <td class="text-center v-align-middle" ng-class="{'text-danger' : acc.diff_qty != 0}"><% acc.diff_qty | number %></td>
                                            <td></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="10">Chưa chọn hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="thanh_vien">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Thành viên</th>
                                    <th class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="form.addEmployee()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="m in form.employees">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <select class="select2-dynamic form-control" ng-model="m.employee_id" ng-disabled="show">
                                                <option value="">Chọn thành viên</option>
                                                <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="m.employee_id == e.id">
                                                    <% e.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.' + $index + '.employee_id'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-center v-align-middle" ng-if="!show">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeEmployee($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.employees.length">
                                        <td colspan="4">Chưa có thành viên</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employees'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="save()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="saveAndApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và duyệt
        </button>
        <a href="{{ route('accountingInventory.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

@include('warehouse.accounting_inventories.partials.AccountingInventoryProductPosition')
@include('warehouse.accounting_inventories.partials.AccountingInventoryProductWarehouse')
@include('warehouse.accounting_inventories.partials.AccountingInventoryProduct')
@include('warehouse.accounting_inventories.partials.AccountingInventoryEmployee')
@include('warehouse.accounting_inventories.partials.AccountingInventory')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new AccountingInventory(@json($data), {scope: $scope, mode: 'approve-result'});
    @include('warehouse.accounting_inventories.formJs')


    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('accountingInventory.storeApproveResult', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('accountingInventory.index') }}";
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
            }
        });
    }

    $scope.save = function () {
        $scope.submit(3);
    }

    $scope.saveAndApprove = function () {
        if ($scope.form.need_handle) {
            $scope.submit(4);
        } else {
            $scope.submit(6);
        }
    }

})
</script>
@endsection
