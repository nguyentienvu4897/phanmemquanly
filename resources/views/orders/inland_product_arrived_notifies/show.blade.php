@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phiếu báo hàng về: {{ $object->code }}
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng</label>
                                <div class="form-control">
                                    <a href="/admin/orders/inland_buy_contract2/<% form.contract.id %>/show" target="_blank">
                                        <% form.contract.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <select class="form-control" ng-model="form.supplier_id" disabled>
                                    <option value="">Nhà cung cấp</option>
                                    <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="form.supplier_id == s.id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kho nhận</label>
                                <input class="form-control" type="text" value="<% form.warehouse.code %> - <% form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" style="width: 300px">Tên hàng hóa</th>
                                    <th rowspan="2">Mã</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">SL</th>
                                    <th rowspan="2">Dự kiến hàng về</th>
                                    <th colspan="3">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th>Yêu cầu</th>
                                    <th>Khách hàng</th>
                                    <th>SL về</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products track by $index">
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <% product.expected_time %>
                                    </td>
                                    <td colspan="3" class="p-0 border-none"></td>
                                </tr>
                                <tr ng-repeat="d in product.details">
                                    <td>
                                        <div ng-if="d.contract_detail.type == 1">
                                            <a target="_blank" href="/admin/orders/inland_order_request2/<% d.contract_detail.order_request.id %>/show"><% d.contract_detail.order_request.code %></a>
                                            - <% d.contract_detail.order_request.employee_create.info.fullname %> - <% d.contract_detail.order_request.employee_create.info.department.code %>
                                        </div>
                                        <div ng-if="d.contract_detail.type == 2">
                                            Tồn kho công ty
                                        </div>
                                    </td>
                                    <td><% d.customer_name %></td>
                                    <td class="text-center"><% d.qty %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($object->canImport())
        <a href="{{ route('productImportRequest.create') }}?type=12&inland_product_arrived_notify_id={{$object->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo yêu cầu nhập hàng
        </a>
        @endIf
        <a href="{{ route('inlandProductArrivedNotify.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.BuyContractOrderSummaryProductCustomerDetail2')
@include('partials.classes.order.BuyContractOrderSummaryProductDetail2')
@include('partials.classes.order.BuyContractOrderSummaryProduct2')
@include('partials.classes.order.BuyContractOrderSummary2')
@include('partials.classes.order.BuyContractPayment2')
@include('partials.classes.order.BuyContractProductDetail2')
@include('partials.classes.order.BuyContractProduct2')
@include('partials.classes.order.BuyContractCost')
@include('partials.classes.order.BuyContract2')
@include('partials.classes.order.ProductArrivedNotifyProductDetail2')
@include('partials.classes.order.ProductArrivedNotifyProduct2')
@include('partials.classes.order.ProductArrivedNotify2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new ProductArrivedNotify2(@json($object), 'show');
    $scope.loading = {};
})
</script>
@endsection
