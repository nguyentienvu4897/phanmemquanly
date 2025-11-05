@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu xuất bán hàng mượn: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#chung" role="tab" aria-expanded="true">
                                Thông tin chung
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                                Hạch toán
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="chung">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phiếu yêu cầu xuất bán hàng mượn</label>
                                        <input type="text" class="form-control" placeholder="Phiếu yêu cầu xuất bán hàng mượn..."
                                               value="<% form.parent.code %>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Hợp đồng / đơn hàng</label>
                                        <span class="form-control" ng-bind-html="trustAsHtml(form.contract_link)"></span>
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
                        </div>
                        <div class="tab-pane p-0" id="hach_toan">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th class="v-align-middle">Tên tài khoản</th>
                                    <th class="v-align-middle">Số tài khoản</th>
                                    <th class="v-align-middle">Nợ</th>
                                    <th class="v-align-middle">Có</th>
                                    <th class="v-align-middle">Mã đối tượng</th>
                                    <th class="v-align-middle">Tên đối tượng</th>
                                    <th class="v-align-middle">Mã vụ việc</th>
                                    <th class="v-align-middle">Tên vụ việc</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="a in form.accounting track by $index">
                                    <td class="text-left"><% a.account.name %></td>
                                    <td  class="text-left"><% a.account.identify_number %></td>
                                    <td class="text-right v-align-middle"><% a.type == 1 ? (a.money_value_exchange | number) : '' %></td>
                                    <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange | number) : '' %></td>

                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                                        <span ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                                        <span ng-if="a.product_id"><% a.product.code %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.fullname "><% a.customer.fullname %></span>
                                        <span ng-if="a.customer_id && !a.customer.fullname "><% a.supplier.fullname %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                        <span ng-if="a.product_id"><% a.product.name %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                                        <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                    </td>

                                    <td class="text-left v-align-middle" >
                                        <span ng-if="a.work_id"><% a.work.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.work_id"><% a.work.name %></span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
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

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"></label>
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" ng-checked="form.bear_the_shipping == 1"
                                               id="bear_the_shipping" ng-model="form.bear_the_shipping" disabled>
                                        <label class="border-checkbox-label m-0" for="bear_the_shipping">KD chịu vận chuyển</label>
                                    </div>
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
                                        <th colspan="3" class="text-center">Số lượng</th>
                                        <th colspan="3" class="text-center">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Hợp đồng</th>
                                        <th class="text-center">Đã xuất kho</th>
                                        <th class="text-center">Bán hàng mượn</th>
                                        <th style="min-width: 120px">Phiếu mượn</th>
                                        <th style="min-width: 100px">Bán</th>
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
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle" ng-if="form.has_rebate_price"><% product.rebate_price | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.discount_price | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price_after_extra | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.exported_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                        <td colspan="2" class="p-0" ng-if="product.details.length"></td>
                                        <td colspan="2" class="text-center v-align-middle" ng-if="!product.details.length">
                                            Chưa có phiếu mượn
                                        </td>
                                    </tr>
                                    <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell}">
                                        <td class="text-center v-align-middle">
                                            <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                                <% d.product_export_request.code %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <% d.qty %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.vat_percent > 0">
                                        <td class="text-center" colspan="5"><b>Thành tiền</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra | number %></b></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0">
                                        <td class="text-center" colspan="5"><b>VAT(<% form.vat_percent %>%)</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra_vat | number %></b></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" colspan="5"><b>Tổng</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra_after_vat | number %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice > 0 && !form.has_rebate_price">
                                        <td colspan="5" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                        <td class="text-center"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice > 0 && form.has_rebate_price">
                                        <td colspan="5" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.rebate_price > 0 && form.has_rebate_price">
                                        <td colspan="5" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-center"><b><% form.rebate_price | number:0 %></b></td>
                                    </tr>
                                    </tbody>
                                </table>

                                {{-- <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2" class="text-center">Số lượng</th>
                                        <th colspan="3" class="text-center">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th style="min-width: 120px">Phiếu mượn</th>
                                        <th style="min-width: 100px">Bán</th>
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
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                        <td colspan="2" class="p-0" ng-if="product.details.length"></td>
                                        <td colspan="2" class="text-center v-align-middle" ng-if="!product.details.length">
                                            Chưa có phiếu mượn
                                        </td>
                                    </tr>
                                    <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell}">
                                        <td class="text-center v-align-middle">
                                            <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                                <% d.product_export_request.code %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <% d.qty %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    </tbody>
                                </table> --}}
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index" >
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.contract.type != 3">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th rowspan="2">Giá niêm yết</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2">Đơn giá bán</th>
                                        <th colspan="3" class="text-center">Số lượng</th>
                                        <th colspan="3" class="text-center">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Hợp đồng</th>
                                        <th class="text-center">Đã xuất kho</th>
                                        <th class="text-center">Bán hàng mượn</th>
                                        <th style="min-width: 120px">Phiếu mượn</th>
                                        <th style="min-width: 100px">Bán</th>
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
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_product.price | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% (product.discount_price) | number:0 %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price_after_extra | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.exported_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                        <td colspan="2" class="p-0" ng-if="product.details.length"></td>
                                        <td colspan="2" class="text-center v-align-middle" ng-if="!product.details.length">
                                            Chưa có phiếu mượn
                                        </td>
                                    </tr>
                                    <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell}">
                                        <td class="text-center v-align-middle">
                                            <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                                <% d.product_export_request.code %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <% d.qty %>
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
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('borrowSell.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.BorrowSellProductDetail')
@include('partials.classes.warehouse.BorrowSellProduct')
@include('partials.classes.warehouse.BorrowSellTab')
@include('partials.classes.warehouse.BorrowSellTabProduct')
@include('partials.classes.warehouse.BorrowSell')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = BORROW_SELL_TYPES;
    $scope.loading = {};
    $scope.form = new BorrowSell(@json($data), 'show');
    $scope.str2Number = function (str) {
        return Number(str);
    }
})
</script>
@endsection
