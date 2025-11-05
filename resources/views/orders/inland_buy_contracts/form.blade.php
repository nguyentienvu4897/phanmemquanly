<style>
    .request-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .request-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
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
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeBuyerGroup($index)" ng-if="form.buyer_groups.length > 1 || !req.inland_buy_contract_id">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 request-item px-2 py-1">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm đề xuất" ng-click="selectRequest()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['buyer_groups']">
                                <strong><% errors['buyer_groups'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label required-label">
                                <span>Số hợp đồng</span>
                                <span class="text-danger">(*)</span>
                            </label>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="mode == 'edit'">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label required-label">
                                <span>Ngày Hợp Đồng</span>
                                <span class="text-danger">(*)</span>
                            </label>
                            <input class="form-control date" ng-model="form.date" type="text">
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
                                <input type="text" class="form-control" ng-disabled="form.isShow"
                                       placeholder="Người ký hợp đồng..."
                                       value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee_v2.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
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
                            <select class="form-control select2" ng-model="form.supplier_id" ng-change="getSupplier(form)">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control" value="<% form.supplier.mobile %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.deputy_id">
                                <option ng-repeat="d in form.supplier.deputies" ng-value="d.id" ng-selected="form.deputy_id == d.id"><% d.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_id']">
                                <strong><% errors['deputy_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">MST</label>
                            <input class="form-control" value="<% form.supplier.tax_code %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Diễn giải</label>
                            <input class="form-control" ng-model="form.note" />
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
                        role="tab" aria-expanded="true">Hàng hóa - chi phí</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1ThanhToan')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1ThanhToan')" title="Vui lòng kiểm tra lại mục này"></i> Giao hàng - Thanh toán <span class="text-danger">(*)</span>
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
                                    <th class="td-width-200">%</th>
                                    <th>Số tiền</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products track by $index" ng-class="{'disabled': !product.need_contract}">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                        <td class="text-right" rowspan="<% product.rowspan %>"><% product.contract_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.supplier_price | my_number %></td>
                                        <td class="text-right" rowspan="<% product.rowspan %>"><% product.total_amount | my_number %></td>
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
                                        <td>
                                            <input class="form-control" ng-model="d.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" ng-if="key == 0">
                                            <input class="form-control" ng-model="product.vat_percent1">
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-right" ng-if="key == 0">
                                            <% product.total_amount_vat | my_number %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.products.length">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.total_sum_qty | my_number %></b></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"><b><% form.total_cost | my_number %></b></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"><b><% form.total_sum_vat | my_number %></b></td>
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
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th class="td-width-200">%</th>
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
                                            <select class="form-control select2-dynamic" ng-model="product.unit_id">
                                                <option value="">Chọn đơn vị</option>
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="text-right" class="td-width-150">
                                            <input class="form-control" type="text" ng-model="product.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="td-width-150">
                                            <input class="form-control text-right" type="text" ng-model="product.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="text-right"><% product.amount | my_number:0 %></td>
                                        <td rowspan="2">
                                            <input class="form-control text-right" type="text" ng-model="product.price_after_discount">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.price_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="text-right"><% product.amount_after_discount | my_number:0 %></td>
                                        <td colspan="2" class="p-0"></td>
                                        <td rowspan="2" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removePromotion($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input class="form-control" ng-model="product.vat_percent">
                                        </td>
                                        <td class="text-right">
                                            <% product.total_amount_vat2 | number %>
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
                                        <td colspan="13">Không có hàng khuyến mại</td>
                                    </tr>
                                    <tr>
                                        <td colspan="13" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="searchProduct({brand_id: form.order_summary2.brand_id})">
                                                <i class="fa fa-plus"></i> Thêm
                                            </button>
                                        </td>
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
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th class="td-width-200">%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="cost in form.costs">
                                        <td rowspan="2" class="text-center"><% $index + 1 %></td>
                                        <td rowspan="2">
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.cost_id']">
                                                <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="text-right">
                                            <input class="form-control text-right" type="text" ng-model="cost.root_value">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.root_value']">
                                                <strong><% errors['costs.' + $index + '.root_value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="text-right">
                                            <input class="form-control text-right" type="text" ng-model="cost.discount_value">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.discount_value']">
                                                <strong><% errors['costs.' + $index + '.discount_value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="2" class="text-right">
                                            <% cost.value | number %>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value']">
                                                <strong><% errors['costs.' + $index + '.value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                        <td rowspan="2" class="text-right">
                                            <% cost.after_value_vat | my_number %>
                                        </td>
                                        <td rowspan="2" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input class="form-control" ng-model="cost.vat_percent">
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
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="form.addCost()">
                                                <i class="fa fa-plus"></i> Thêm chi phí
                                            </button>
                                        </td>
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
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="item in form.deliveries">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td>
                                            <input class="form-control date" type="text" ng-model="item.time">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deliveries.' + $index + '.time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="item.address">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deliveries.' + $index + '.address'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeDelivery($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="form.addDeliveries()">
                                                <i class="fa fa-plus"></i> Thêm địa chỉ giao hàng
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['deliveries'][0] %></strong>
                            </span>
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
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.percent']">
                                            <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.amount']">
                                            <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="item.method">
                                            <option value="">Chọn phương thức</option>
                                            <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="item.method == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.method']">
                                            <strong><% errors['payments.' + $index + '.method'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                            <input class="form-control" type="text" ng-model="item.payment_time">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['payments.' + $index + '.payment_time'][0] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.note" type="text">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.note']">
                                            <strong><% errors['payments.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="template">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.contract_type">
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
                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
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
            <div class="card-block" ng-if="form.supplier.type != 3">
                <div class="form-group">
                    <label class="form-label">Số tài khoản</label>
                    <input class="form-control" ng-model="form.account_number" type="text">
                </div>
                <div class="form-group">
                    <label class="form-label">Tên tài khoản</label>
                    <input class="form-control" ng-model="form.account_name" type="text">
                </div>
                <div class="form-group">
                    <label class="form-label">Ngân hàng</label>
                    <input class="form-control" ng-model="form.bank_name" type="text">
                </div>
                <div class="form-group">
                    <label class="form-label">Tỉnh/TP</label>
                    <select class="form-control select2" ng-model="form.bank_province_id">
                        <option value="" ng-selected="form.bank_province_id == null">Chọn Tỉnh/TP</option>
                        <option ng-repeat="province in provinces track by $index"
                                ng-selected="form.bank_province_id == province.id"
                                ng-value="province.id"><% province.name %>
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Chi nhánh</label>
                    <input class="form-control" ng-model="form.bank_branch" type="text">
                </div>
            </div>
            <div class="card-block" ng-if="form.supplier.type == 3">
                <div class="form-group">
                    <label class="form-label">Tài khoản</label>
                    <select class="form-control select2" ng-model="form.supplier_bank_id">
                        <option value="" ng-selected="!form.supplier_bank_id">Chọn tài khoản</option>
                        <option ng-repeat="b in form.supplier_banks"
                                ng-selected="form.supplier_bank_id == b.id"
                                value="<% b.id %>">
                            <% b.account_name %> - <% b.account_number %> - <% b.bank_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['supplier_bank_id']">
                        <strong><% errors['supplier_bank_id'][0] %></strong>
                    </span>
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
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.company_account_id" ng-disabled="form.type == 2">
                        <option value="" ng-selected="!form.company_account_id">Chọn tài khoản</option>
                        <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                            <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['company_account_id']">
                        <strong><% errors['company_account_id'][0] %></strong>
                    </span>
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
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người duyệt..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                        ng-click="searchEmployeeModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['approver_id']">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.approver && form.approver.id">
                            <label class="form-label">Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.approver_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.approver.roles" ng-value="role.id" ng-selected="form.approver_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['approver_role_id']">
                                <strong><% errors['approver_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('orders.inland_order_requests.modals.searchForInlandContract')
