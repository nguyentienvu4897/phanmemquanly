@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phiếu báo hàng về: {{ $notify->code }}
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group  custom-group">
                                <label class="form-label required-label">Số hợp đồng</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/orders/inland_buy_contracts/<% form.inland_contract.id %>/show"><% form.inland_contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Kho nhập</label>
                                        <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="show" disabled>
                                            <option value="">Chọn kho nhập</option>
                                            <option ng-repeat="s in form.warehouses" value="<% s.id %>" ng-selected="s.id == form.warehouse_id">
                                               <% s.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['warehouse_id']">
                                            <strong><% errors['warehouse_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group" style="line-height: 10px;">
                                        <label class="form-label"></label>
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" ng-checked="form.bear_the_shipping == 1"
                                                    id="bear_the_shipping" ng-model="form.bear_the_shipping" ng-disabled="show">
                                                <label class="border-checkbox-label m-0" for="bear_the_shipping">Nhập xuất thẳng</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Dự kiến về kho</label>
                                <input type="text" class="form-control date" ng-model="form.expected_time" ng-disabled="show" />
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['expected_time']">
                                    <strong><% errors['expected_time'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" ng-model="form.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['note']">
                                    <strong><% errors['note'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-header d-flex">
                    <h4>1. Hàng hóa</h4>
                </div>
                <div class="card-block mb-5 basic-table" style="max-height: 700px;">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2" style="width: 250px">Tên hàng</th>
                                <th rowspan="2">Mã hàng</th>
                                <th rowspan="2">DVT</th>
                                <th rowspan="2">Tổng SL</th>
                                <th colspan="4" class="p-0"></th>
                            </tr>
                            <tr>
                                <th class="td-width-250">Khách hàng</th>
                                <th>SL</th>
                                <th>SL nhập kho</th>
                                <th>Chênh lệch</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products track by $index"  ng-class="{'disabled': !product.arrived}">
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.product_code %></td>
                                <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.qty %></td>
                                <td colspan="2" class="p-0"></td>
                            </tr>
                            <tr ng-repeat="(key, d) in product.details">
                                <td>
                                    <div>
                                        <% d.customer_code %> <br />
                                        <a target="_blank" href="/admin/orders/inland_order_requests/<% d.inland_contract_detail.buyer_group.parent.id %>/show">
                                            <% d.inland_contract_detail.buyer_group.parent.code %>
                                        </a> - <% d.inland_contract_detail.buyer_group.parent.employee_create.info.fullname %>  - <% d.inland_contract_detail.buyer_group.parent.employee_create.info.department.code %>
                                    </div>
                                    <div ng-if="form.expand">
                                        <div><b>Tên khách:</b> <% d.customer_name %></div>
                                            <div><b>Ngày cần:</b> <% d.date_needed %></div>
                                            <div ng-if="d.request_note"><b>Ghi chú:</b> <% d.request_note %></div>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <% d.qty %>
                                </td>
                                <td class="text-right">
                                    <% d.qty_arrvied %>
                                </td>
                                <td class="text-right">
                                    <% d.diffrent_qty %>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="9">Không có hàng hóa</td>
                            </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                        <strong><% errors['products'][0] %></strong>
                    </span>
                </div>
                <div class="card-header d-flex">
                    <h4>2. Khuyến mại</h4>
                </div>
                <div class="card-block mb-5 basic-table">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng</th>
                                <th>Mã hàng</th>
                                <th>DVT</th>
                                <th>SL</th>
                                <th>SL nhập kho</th>
                                <th>Chênh lệch</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.promotions track by $index">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.name || product.product_name %></td>
                                <td><% product.code || product.product_code %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-right"><% product.qty %></td>
                                <td class="text-right"><% product.qty_arrvied %></td>
                                <td class="text-right"><% product.diffrent_qty %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!form.promotions.length">
                                <td colspan="7">Không có hàng khuyến mại</td>
                            </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['promotions']">
                        <strong><% errors['promotions'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($notify->canProductImportRequest())
        <a href="{{ route('productImportRequest.create') }}?notify_id={{$notify->id}}&type=2" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu yêu cầu nhập hàng
        </a>
        @endIf
        <a href="{{ route('productArrivedNotify.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandProductArrivedPromotion')
@include('partials.classes.order.ProductArrivedNotifyProductDetail')
@include('partials.classes.order.ProductArrivedNotifyProduct')
@include('partials.classes.order.ProductArrivedNotify')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new ProductArrivedNotify({
        ...@json($notify),
        warehouses: @json($warehouses)
    }, {{ $type }}, {mode: 'show', scope: $scope});
    $scope.form.parent = @json($notify);
    $scope.form.products.forEach(val => {
        val.arrived = true;
    })
    // $scope.form = new ProductArrivedNotify(@json($notify), {{ $notify->type }}, 'show');
    // $scope.form.parent = @json($notify->parent);
    $scope.loading = {};
    $scope.show = true;

    $scope.form.products.forEach(product => {
        product.arrived = true;
    })

    $scope.suppliers = @json($suppliers);
    $scope.currencies = currencies;
})
</script>
@endsection
