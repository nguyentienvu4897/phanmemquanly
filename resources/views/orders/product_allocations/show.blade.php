@extends('layouts.app')

@section('css')

@endsection

@section('title')
Phiếu phân bổ hàng: {{ $object['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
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
                                <label>Phân bổ cho luồng mua</label>
                                <div class="form-control">
                                    <a href="/admin/orders/order_notifications/<% form.notification.id %>/show" target="_blank">
                                        <% form.notification.employee_create.info.fullname %> - <% form.notification.brand.name %> - <% form.notification.expired_date | date:'dd/MM/yyyy' %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phiếu nhập hàng</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_imports/<% form.product_import.id %>/show" target="_blank">
                                        <% form.product_import.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hợp đồng mua</label>
                                <div class="form-control">
                                    <a href="/admin/orders/buy_contracts/<% form.buy_contract.id %>/show" target="_blank">
                                        <% form.buy_contract.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nhà cung cấp</label>
                                <div class="form-control">
                                    <% form.supplier.fullname %>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">SL về</th>
                                    <th rowspan="2">Đã phân bổ</th>
                                    <th colspan="4">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th style="width: 200px">Yêu cầu</th>
                                    <th style="width: 220px">SL yêu cầu</th>
                                    <th style="width: 220px">SL phân bổ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.sync_products">
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.allocated_qty %></td>
                                    <td colspan="3" class="p-0"></td>
                                </tr>
                                <tr ng-repeat-start="req in product.requests" ng-class="{'expand': req.expand}">
                                    <td rowspan="2"><a href="/admin/orders/order_requests/<% req.id %>/show"><% req.name %></a></td>
                                    <td class="text-center"><% req.adjusted_qty %></td>
                                    <td>
                                        <% req.allocated %>
                                        <a data-toggle="collapse" href="#details-<% $parent.$index %>-<% $index %>" role="button"
                                            aria-expanded="false" title="Chi tiết" ng-click="req.expand = !req.expand">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr ng-repeat-end>
                                    <td colspan="2" id="details-cell-<% $parent.$index %>-<% $index %>" class="p-0">
                                        <div id="details-<% $parent.$index %>-<% $index %>"
                                            data-index="<% $parent.$index %>-<% $index %>" class="details collapse">
                                            <div ng-repeat="c in req.customers" class="d-flex align-items-center border-bottom py-1">
                                                <div class="w-50"><b><% c.customer_name %></b> cần <b><% c.adjusted_qty | number %></b></div>
                                                <div class="ml-auto">
                                                    Được giữ: <b><% c.allocate_qty %></b> đến ngày <b><% c.expire_date %></b>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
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
        @if ($allocation->canEdit())
        <a href="{{ route('productAllocation.edit', $allocation->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('productAllocation.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.order.ProductAllocationProductRequestDetail')
@include('partials.classes.order.ProductAllocationProductRequest')
@include('partials.classes.order.ProductAllocationProduct')
@include('partials.classes.order.ProductAllocation')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.form = new ProductAllocation(@json($object), 'show');
    $scope.loading = {};

    $(document).on('show.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).removeClass('p-0');
    })

    $(document).on('hidden.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).addClass('p-0');
    })
})
</script>
@endsection
