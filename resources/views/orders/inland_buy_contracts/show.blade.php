@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<style>
    .request-area {
        border: 1px dashed grey!important;
        border-radius: 4px;
    }
    .request-item {
        background-color: grey!important;
        color: white;
        border-radius: 4px;
    }
</style>
@endsection

@section('title')
Hợp đồng mua hàng ngoài
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.employee_create ? form.employee_create.info.fullname : '' %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Yêu cầu đặt hàng </label>
                                <span class="text-danger">(*)</span>
                                <div class="p-2 request-area d-flex flex-wrap align-items-center">
                                    <div ng-if="form.buyer_groups" ng-repeat="req in form.buyer_groups"
                                        class="m-1 request-item px-2 py-1">
                                        <a class="text-light" href="/admin/orders/inland_order_requests/<% req.parent.id %>/show"><% req.parent.code %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label"><span>Số hợp đồng</span>
                                <span class="text-danger">(*)</span></label>
                                <input class="form-control" value="<% form.code %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label required-label">
                                    <span>Ngày Hợp Đồng</span>
                                    <span class="text-danger">(*)</span>
                                </label>
                                <input class="form-control date" value = "<% form.date %>" type="text" disabled>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['date'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label required-label">
                                    <span>Ký duyệt</span>
                                    <span class="text-danger">(*)</span>
                                </label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control"
                                        value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['signer_id']">
                                    <strong><% errors['signer_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label required-label">Nhà cung cấp
                                <span class="text-danger">(*)</span>
                                </label>
                                <input class="form-control" value="<% form.supplier.fullname %>" type="text" disabled>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['supplier_id']">
                                    <strong><% errors['supplier_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại</label>
                                <input class="form-control" value="<% form.supplier_mobile %>" type="text" disabled>
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Fax</label>
                                <input class="form-control" value="<% form.supplier_fax %>" type="text" disabled>
                            </div>
                        </div> -->
                        <div class="col-md-3" ng-if="form.supplier_type == 2 || form.supplier_type == 3">
                            <div class="form-group">
                                <label class="form-label">Người đại diện</label>
                                <input class="form-control" ng-model="form.deputy_name" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.supplier_type == 2 || form.supplier_type == 3">
                            <div class="form-group">
                                <label class="form-label">Chức vụ</label>
                                <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.supplier_type == 2 || form.supplier_type == 3">
                            <div class="form-group">
                                <label class="form-label">MST</label>
                                <input class="form-control" value="<% form.supplier_tax_code %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Diễn giải</label>
                                <input class="form-control" ng-model="form.note" disabled/>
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
                            <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                            role="tab" aria-expanded="true">Hàng hóa - Chi phí</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                                role="tab" aria-expanded="false">
                                Giao hàng - Thanh toán
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#template"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="tab1ListProduct">
                            <div class="card-header d-flex">
                                <h4>1. Hàng hóa</h4>
                            </div>
                            <div class="card-block mb-5 basic-table">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" style="width: 250px">Tên hàng</th>
                                            <th rowspan="2">Mã hàng</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">DVT</th>
                                            <th rowspan="2">SL</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>
                                            <th colspan="2">Chi tiết</th>
                                            <th colspan="2">VAT</th>
                                        </tr>
                                        <tr>
                                            <th class="td-width-250">Khách hàng</th>
                                            <th>SL lập HĐ</th>
                                            <th>%</th>
                                            <th>Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products track by $index" ng-if="product.need_contract">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                            <td class="text-right" rowspan="<% product.rowspan %>"><% product.contract_qty | number %></td>
                                            <td class="text-right" rowspan="<% product.rowspan %>"><% product.supplier_price | number %></td>
                                            <td class="text-right" rowspan="<% product.rowspan %>"><% product.total_amount | number %></td>
                                            <td colspan="2" class="p-0"></td>
                                            <td colspan="2" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="(key, d) in product.details" ng-class="{'disabled': !product.need_contract}">
                                        <td>
                                                <% d.customer_code %>
                                                <div>
                                                    <a target="_blank" href="/admin/orders/inland_order_requests/<% d.buyer_group.parent.id %>/show"><% d.buyer_group.parent.code %></a> - <% d.buyer_group.parent.employee_create.info.fullname %>  - <% d.buyer_group.parent.employee_create.info.department.code %>
                                                </div>
                                        </td>
                                        <td class="text-right">
                                            <span><% d.qty %></span>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" ng-if="key == 0">
                                            <span><% product.vat_percent1 %></span>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-right" ng-if="key == 0">
                                            <% product.total_amount_vat | number %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.products.length">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.total_sum_qty | my_number %></b></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"><b><% form.total_cost | number %></b></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"><b><% form.total_sum_vat | number %></b></td>
                                    </tr>
                                    <tr ng-if="!form.products.length">
                                            <td colspan="12">Không có hàng hóa</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Khuyến mại</h4>
                            </div>
                            <div class="card-block mb-5 basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Tên hàng</th>
                                            <th rowspan="2">Mã hàng</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">DVT <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">SL <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">Đơn giá <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">Thành tiền</th>
                                            <th rowspan="2">Đơn giá sau giảm giá <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">Thành tiền sau giảm giá</th>
                                            <th colspan="2">VAT</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.promotions">
                                            <td rowspan="2" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="2">
                                                <% product.name || product.product_name %>
                                            </td>
                                            <td rowspan="2">
                                                <% product.code || product.product_code %>
                                            </td>
                                            <td rowspan="2">
                                                <% product.model.name || product.model_name %>
                                            </td>
                                            <td rowspan="2">
                                                <% product.unit_name %>
                                            </td>
                                            <td rowspan="2" class="text-right" class="td-width-150">
                                                <% product.qty %>
                                            </td>
                                            <td rowspan="2" class="text-right">
                                                <% product.price %>
                                            </td>
                                            <td rowspan="2" class="text-right"><% product.amount | my_number:0 %></td>
                                            <td rowspan="2" class="text-right">
                                                <% product.price_after_discount | my_number %>
                                            </td>
                                            <td rowspan="2" class="text-right"><% product.amount_after_discount | my_number:0 %></td>
                                            <td colspan="2" class="p-0"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right">
                                                <% product.vat_percent %>
                                            </td>
                                            <td class="text-right">
                                                <% product.total_amount_vat2 | my_number %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="form.promotions.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.total_sum_promotion_qty | my_number %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.total_cost_promotion | my_number %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.total_amount_after_discount_promotion | my_number %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.total_amount_vat2_promotion | my_number %></b></td>
                                        </tr>
                                        <tr ng-if="!form.promotions.length">
                                            <td colspan="12">Không có hàng khuyến mại</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['promotions']">
                                    <strong><% errors['promotions'][0] %></strong>
                                </span>
                            </div>
                            <div class="card-header d-flex">
                                <h4>3. Chi phí</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Tên Chi phí <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">Giá trị <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">Giảm giá</th>
                                            <th rowspan="2">Giá trị sau giảm</th>
                                            <th colspan="2">VAT</th>
                                            <th rowspan="2">Giá trị sau VAT</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="cost in form.costs">
                                            <td rowspan="2" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="2">
                                                <% cost.name %>
                                            </td>
                                            <td rowspan="2" class="text-right">
                                                <% cost.root_value %>
                                            </td>
                                            <td rowspan="2" class="text-right">
                                                <% cost.discount_value %>
                                            </td>
                                            <td rowspan="2" class="text-right">
                                                <% cost.value | my_number %>
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value']">
                                                    <strong><% errors['costs.' + $index + '.value'][0] %></strong>
                                                </span>
                                            </td>
                                            <td colspan="2" class="p-0"></td>
                                            <td rowspan="2" class="text-right">
                                                <% cost.after_value_vat | my_number %>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-right">
                                                <% cost.vat_percent | number %>
                                            </td>
                                            <td  class="text-right">
                                                <% cost.total_amount_vat3 | my_number %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="form.costs.length">
                                            <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.total_root_value_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.total_discount_value_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.total_value_cost | my_number %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.total_amount_vat3_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.total_after_value_vat_cost | my_number %></b></td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="8">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs']">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>
                            <div class="card-header">
                                <h4>4. Thông tin thanh toán</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng tiền hàng</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.big_total_cost | my_number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right ">
                                        <b>Tổng chi phí</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.total_value_cost | my_number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng tiền thuế</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% form.big_total_vat | my_number %>" type="text" disabled/>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng thanh toán</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.big_total | my_number %>" type="text" disabled />

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tab1ThanhToan">
                            <div class="card-header d-flex">
                                <h4>1. Giao hàng</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">STT</th>
                                        <th class="space-normal">Thời gian giao <span class="text-danger">(*)</span></th>
                                        <th class="td-width-300">Địa chỉ giao hàng <span class="text-danger ">(*)</span></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="item in form.deliveries">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="text-center">
                                                <% item.time %>
                                            </td>
                                            <td>
                                                <% item.address %>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Thanh toán</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">STT</th>
                                        <th class="text-center v-align-middle">
                                            % thanh toán
                                        </th>
                                        <th class="text-center v-align-middle">
                                            Số tiền thanh toán
                                        </th>
                                        <th class="text-center v-align-middle">
                                            Hình thức thanh toán
                                            <span class="text-danger">(*)</span>
                                        </th>
                                        <th class="text-center v-align-middle">
                                            Thời điểm thanh toán
                                            <span class="text-danger">(*)</span>
                                        </th>
                                        <th class="text-center v-align-middle">
                                            Ghi chú
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="item in form.payments">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle text-right">
                                                <% item.percent | my_number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% item.amount | my_number %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% item.method == 1 ? 'Tiền Mặt' : 'Chuyển Khoản' %>
                                            </td>
                                            <td>
                                                <% item.payment_time %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% item.payment_time %>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="template">
                            <div class="form-group">
                                <label class="form-label">Mẫu in</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.contract_type" disabled>
                                    <option value="">Chọn mẫu in</option>
                                    <option ng-repeat="t in form.templates" ng-value="t.id" ng-selected="t.id == form.contract_type">
                                        <% t.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['contract_type']">
                                    <strong><% errors['contract_type'][0] %></strong>
                                </span>
                            </div>
                            <div class="form-group" ng-if="form.contract_type">
                                <label class="form-label">Mẫu in
                                    <span class="text-danger">(*)</span>
                                </label>
                                <textarea rows="3" ng-model="form.template" ck-editor-print disabled></textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['template']">
                                    <strong><% errors['template'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h4>Tài khoản nhà cung cấp</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label class="form-label">Số tài khoản</label>
                        <input class="form-control" ng-model="form.account_number" type="text" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tên tài khoản</label>
                        <input class="form-control" ng-model="form.account_name" type="text" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ngân hàng</label>
                        <input class="form-control" ng-model="form.bank_name" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type != 3">
                        <label class="form-label">Tỉnh/TP</label>
                        <select class="form-control select2" ng-model="form.bank_province_id" disabled>
                            <option value="" ng-selected="form.bank_province_id == null">Chọn Tỉnh/TP</option>
                            <option ng-repeat="province in provinces track by $index"
                                    ng-selected="form.bank_province_id == province.id"
                                    ng-value="province.id"><% province.name %>
                            </option>
                        </select>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type != 3">
                        <label class="form-label">Chi nhánh</label>
                        <input class="form-control" ng-model="form.bank_branch" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type == 3">
                        <label class="form-label">Swift Code</label>
                        <input class="form-control" ng-model="form.swift_code" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type == 3">
                        <label class="form-label">BIC Code</label>
                        <input class="form-control" ng-model="form.bic_code" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type == 3">
                        <label class="form-label">IBAN Number</label>
                        <input class="form-control" ng-model="form.iban" type="text" disabled>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Tài khoản công ty</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label class="form-label">Tài khoản</label>
                        <select class="form-control select2" ng-model="form.company_account_id" disabled>
                            <option value="" ng-selected="!form.company_account_id">Chọn tài khoản</option>
                            <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Duyệt hợp đồng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Người duyệt</label>
                                <input type="text" class="form-control" placeholder="Người duyệt..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                            </div>
                            <div class="form-group" ng-if="form.approver && form.approver.id">
                                <label class="form-label">Chức vụ</label>
                                <input type="text" class="form-control" ng-value="form.approver_role" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    @if ($contract->canApprove())
                    <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['comment']">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                    @else
                    <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    @endIf
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('inlandBuyContract.print', $contract->id) }}" target="_blank" class="btn btn-info btn-cons">
            <i class="fa fa-print"></i> Xem mẫu in
        </a>
        @if ($contract->canApprove())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="approve(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        <a href="{{ route('inlandBuyContract.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($contract->canCreateProductArrivedNotify())
            <a href="{{ route('productArrivedNotify.create') }}?inland_contract={{ $contract->id }}" class="btn btn-success btn-cons">
                <i class="fa fa-file-o"></i> Tạo phiếu báo hàng về
            </a>
            @endIf
            @if ($contract->canEdit())
            <a href="{{ route('inlandBuyContract.edit', $contract->id) }}" class="btn btn-info btn-cons">
                <i class="fa fa-pencil"></i> Sửa
            </a>
            @endIf
        <a href="{{ route('inlandBuyContract.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @endIf
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.InlandBuyContractDelivery')
@include('partials.classes.order.PurchaseInvoiceCost')
@include('partials.classes.order.InlandBuyContractPromotion')
@include('partials.classes.order.InlandBuyContractPayment')
@include('partials.classes.order.InlandBuyContractProductDetail')
@include('partials.classes.order.InlandBuyContractProduct')
@include('partials.classes.order.InlandBuyContract')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandBuyContract(@json($contract), $scope, 'show');
    $scope.loading = {};
    $scope.provinces = @json($provinces);
    $scope.accounts = @json($accounts);

    $scope.approve = function(status) {
        $scope.loading.submit = true;
        let data = {
            status: status,
            comment: $scope.form.comment,
            buyer_group: $scope.form.buyer_groups
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandBuyContract.approve', $contract->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandBuyContract.forApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
