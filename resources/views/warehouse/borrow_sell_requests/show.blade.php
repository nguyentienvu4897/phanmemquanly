@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu xuất bán hàng mượn: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng / đơn hàng</label>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                        value="<% form.contract.code %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Loại</label>
                                <select class="form-control" ng-model="form.type" disabled>
                                    <option value="">Chọn loại</option>
                                    <option ng-repeat="t in types" value="<% t.id %>" ng-selected="t.id == form.type"><% t.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Phiếu xuất mượn</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                    <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                        class="m-1 px-2 py-1 btn btn-secondary">
                                        <a target="_blank" class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.contract.customer.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.contract.customer_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>CMT/MST: </b><% form.contract.identity_card_number || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Số điện thoại: </b><% form.contract.customer.mobile || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ: </b><% form.contract.customer_address || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                            <div class="form-group">
                                <b>Người liên hệ: </b><% form.contract.customer_contact_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                            <div class="form-group">
                                <b>Điện thoại liên hệ: </b><% form.contract.customer_contact_phone || '_____' %>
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
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th rowspan="2">Giá niêm yết</th>
                                        <th rowspan="2" ng-if="form.has_rebate_price">Chiết khấu</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2">Đơn giá bán</th>
                                        <th colspan="4" class="text-center">Số lượng</th>
                                        <th colspan="3" class="text-center">Chi tiết</th>
                                        <th rowspan="2">Thành tiền</th>
                                    </tr>
                                    <tr>
                                        <th>Hợp đồng</th>
                                        <th>Đã xuất kho</th>
                                        <th>Bán hàng mượn</th>
                                        <th>Được duyệt</th>
                                        <th style="min-width: 120px">Phiếu mượn</th>
                                        <th style="min-width: 100px">Bán</th>
                                        <th style="min-width: 100px">Được duyệt</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="product in form.products" ng-class="{'disabled': !product.can_sell}">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>">
                                            <div><% product.product_name %></div>
                                            <div><b>Model: </b><% product.model_name %></div>
                                            <div><b>Mã: </b><% product.code %></div>
                                            <div><b>Thương hiệu: </b><% product.brand_name %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle" ng-if="form.has_rebate_price"><% (product.rebate_price) | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% (product.discount_price) | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price_after_extra | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.objectable.exported_qty | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.approved_qty | number %></td>
                                        <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                        <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                            Chưa có phiếu mượn
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.total_amount_after_extra | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell}">
                                        <td class="text-center v-align-middle">
                                            <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                                <% d.product_export_request.code %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle"><% d.qty %></td>
                                        <td class="text-center v-align-middle"><% d.approved_qty | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.vat_percent > 0">
                                        <td colspan="<% form.has_rebate_price ? '14' : '13' %>" class="text-center"><b>Thành tiền</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0">
                                        <td colspan="<% form.has_rebate_price ? '14' : '13' %>" class="text-center"><b>VAT(<% form.vat_percent %>%)</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.products.length">
                                        <td colspan="<% form.has_rebate_price ? '14' : '13' %>" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice > 0 && !form.has_rebate_price">
                                        <td colspan="<% form.has_rebate_price ? '14' : '13' %>" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                        <td class="text-right"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice > 0 && form.has_rebate_price">
                                        <td colspan="<% form.has_rebate_price ? '14' : '13' %>" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-right"><b><% form.sale_invoice | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.rebate_price > 0 && form.has_rebate_price">
                                        <td colspan="<% form.has_rebate_price ? '14' : '13' %>" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-right"><b><% form.rebate_price | number:0 %></b></td>
                                    </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th rowspan="2">Giá niêm yết</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2">Đơn giá bán</th>
                                        <th colspan="4" class="text-center">Số lượng</th>
                                        <th colspan="3" class="text-center">Chi tiết</th>
                                        <th rowspan="2">Thành tiền</th>
                                    </tr>
                                    <tr>
                                        <th>Hợp đồng</th>
                                        <th>Đã xuất kho</th>
                                        <th>Bán hàng mượn</th>
                                        <th>Được duyệt</th>
                                        <th style="min-width: 120px">Phiếu mượn</th>
                                        <th style="min-width: 100px">Bán</th>
                                        <th style="min-width: 100px">Được duyệt</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="product in tab.products" ng-class="{'disabled': !product.can_sell}">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>">
                                            <div><% product.contract_product.product_name %></div>
                                            <div><b>Model: </b><% product.contract_product.model_name %></div>
                                            <div><b>Mã: </b><% product.contract_product.code %></div>
                                            <div><b>Thương hiệu: </b><% product.contract_product.brand_name %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.contract_product.price | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% (product.discount_price) | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price_after_extra | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.exported_qty | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.approved_qty | number %></td>
                                        <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                        <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                            Chưa có phiếu mượn
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.total_amount_after_extra | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell}">
                                        <td class="text-center v-align-middle">
                                            <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                                <% d.product_export_request.code %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle"><% d.qty %></td>
                                        <td class="text-center v-align-middle"><% d.approved_qty | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" ng-if="form.need_contract_info">
                <div class="card-header">
                    <h4>Thông tin thanh toán hợp đồng (<% form.contract.code %>)</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="footer">
                    @include('warehouse.borrow_sell_requests.payment-info')
                </div>
            </div>

            <div class="card" ng-if="form.comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($object->canApprove() || $object->canManagerApprove() || $object->canBoardOfManagerApprove())
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        @endIf
        @if ($object->canApprove())
        <a href="{{ route('borrowSell.create') }}?borrow_sell_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu xuất bán hàng mượn
        </a>
        @endif
        @if ($object->canManagerApprove())
        <a href="#" ng-click="mangerApprove()" ng-disabled="loading.approved"  class="btn btn-success btn-cons">
             TP duyệt
        </a>
        <a href="#" ng-click="switchBoardOfManager()" ng-disabled="loading.approved"  class="btn btn-success btn-cons">
            Chuyển BGD duyệt
        </a>
        @endIf
        @if ($object->canBoardOfManagerApprove())
            <a href="#" ng-click="mangerApprove()" ng-disabled="loading.approved"  class="btn btn-success btn-cons">
                BGD duyệt
            </a>
        @endIf
        <a href="{{ route('borrowSellRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

    <div class="modal fade" id="denyRequest" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ghi chú duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <textarea rows="3" class="form-control" ng-model="comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="deny()" ng-disabled="loading.deny">
                        <i ng-if="!loading.deny" class="fa fa-save"></i>
                        <i ng-if="loading.deny" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.BorrowSellRequestProductDetail')
@include('partials.classes.warehouse.BorrowSellRequestProduct')
@include('partials.classes.warehouse.BorrowSellRequestTabProduct')
@include('partials.classes.warehouse.BorrowSellRequestTab')
@include('partials.classes.warehouse.BorrowSellRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = BORROW_SELL_TYPES;
    $scope.loading = {};
    $scope.form = new BorrowSellRequest(@json($data), 'show');
    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowSellRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowSellRequest.forAccounting') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.deny = false;
                $scope.$applyAsync();
            }
        });
    }
    $scope.str2Number = function (str) {
        return Number(str);
    }

    $scope.mangerApprove = function() {
        $scope.loading.approved = true;
        sendRequest({
            type: 'get',
            url: "{{ route('borrowSellRequest.managerApprove', $data['id']) }}",
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowSellRequest.index') }}?type=waiting_approve";
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    $scope.switchBoardOfManager = function() {
        $scope.loading.approved = true;
        sendRequest({
            type: 'get',
            url: "{{ route('borrowSellRequest.switchBoardOfManager', $data['id']) }}",
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowSellRequest.index') }}?type=waiting_approve";
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
})
</script>
@endsection
