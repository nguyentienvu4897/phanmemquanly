<style>
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
    .nav-quotation.nav-tabs .nav-link.active {
        background: #fff;
        color: #007bff;
    }
</style>
<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin Hợp đồng - Khách hàng</h4>
                <div class="ml-auto">
                    Ngày tạo: <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng</label>
                            <div class="input-group mb-0" ng-if="!form.isShow">
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       ng-model="form.parent_contract.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="input-group mb-0" ng-if="form.isShow">
                                <a class="form-control" style="padding-top: 10px; color: #0056b3"
                                   href="{{ route("firmContract.show", $parent_contract->id) }}"
                                   target="_blank"><% form.parent_contract.code %></a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['parent_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label  required-label">Báo giá</label>
                            <div class="input-group mb-0">
                                <div class="form-control">
                                    <a href="/admin/sale/firm-quotations/<% form.firm_quotation_id %>/show" target="_blank">
                                        <% form.firm_quotation_code %>
                                    </a>
                                </div>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="chooseQuotationModal.open()" ng-if="!form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['firm_quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số phụ lục</label>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.parent_contract.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_mobile" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_address" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.parent_contract.identity_card_number" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <input class="form-control" type="text" disabled
                                   value="<% form.parent_contract.identity_card_date ? (form.parent_contract.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <select class="form-control" ng-model="form.parent_contract.identity_card_place" disabled>
                                <option value="" ng-selected="!form.parent_contract.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces" ng-value="province.id"
                                        ng-selected="form.parent_contract.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.parent_contract.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đại diện</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_role" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin hàng hóa</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation nav-quotation-detail" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                role="tab" aria-expanded="true">Hàng hóa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabVAT"
                                   role="tab" aria-expanded="false">
                                    Tổng hợp theo VAT
                                </a>
                            </li>

							<li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_di_kem" role="tab" aria-expanded="true">Dịch vụ đi kèm</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">Chi phí khác</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1ThanhToan')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1ThanhToan')" title="Vui lòng kiểm tra lại mục này"></i> Điều khoản thanh toán <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#template" ng-if="form.firm_quotation_id"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item" ng-if="form.isShow">
                                <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                   aria-expanded="false">Xuất hàng</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0" id="tab1ListProduct" ng-class="{'active': form.active_tab == 0}">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_product == $index}" >
                                            <% tab.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab_product<% $index %>"
                                         ng-class="{'active': form.active_product == $index}">
                                        <div class="row mb-3" ng-if="!form.isShow">
                                            <div class="col-md-3">
                                                <input class="form-control text-right" ng-model="tab.input_extra_cost"
                                                       placeholder="Số tiền phân bổ" type="text">
                                            </div>
                                            <div class="col-md-4 my-1">
                                                <div class="form-radio">
                                                    <div class="radio radio-inline radio-inverse">
                                                        <label>
                                                            <input type="radio" ng-model="tab.extra_cost_type" ng-value="1">
                                                            <i class="helper"></i>Số lượng
                                                        </label>
                                                    </div>
                                                    <div class="radio radio-inline radio-inverse">
                                                        <label>
                                                            <input type="radio" ng-model="tab.extra_cost_type" ng-value="2">
                                                            <i class="helper"></i>Giá trị
                                                        </label>
                                                    </div>
                                                    <button type="button" class="btn btn-white"
                                                            ng-click="tab.allocationExtraCost()">
                                                        <i class="fa fa-list"></i> Phân bổ
                                                    </button>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row" ng-if="tab.tab_combo_product">
                                            <div class="col-md-12 p-b-15 basic-table table-responsive">
                                                <div class="table-responsive group-table">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                        <tr>
                                                            <th rowspan="2" style="width: 60px">STT</th>
                                                            <th rowspan="2" style="width: 400px">Tên hàng</th>
                                                            <th rowspan="2">Mã hàng hóa</th>
                                                            <th rowspan="2" style="width: 50px">ĐVT</th>
                                                            <th rowspan="2" style="width: 90px">SL</th>

                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="product in tab.option_products track by $index">
                                                            <td class="text-center"><% $index + 1 %></td>
                                                            <td><% product.product_name %></td>
                                                            <td><% product.code %></td>
                                                            <td class="text-center"><% product.unit_name %></td>
                                                            <td class="text-right"><% product.take_qty %></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="table-responsive" ng-if="!tab.tab_combo_product">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th style="width: 60px">STT</th>
                                                    <th style="min-width: 350px">Tên hàng</th>
                                                    <th>Mã hàng</th>
                                                    <th>ĐVT</th>
                                                    <th>Số lượng</th>
                                                    <th>Đơn giá</th>
                                                    <th>Thành tiền</th>
                                                    <th>Doanh số vượt trội</th>
                                                    <th>Đơn giá bán</th>
                                                    <th>Thành tiền bán</th>
                                                    <th>Định mức đàm phán giá</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td style="width: 350px">
                                                        <% product.product_name %>
                                                    </td>
                                                    <td><% product.code %></td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-center"><% product.quantity %></td>
                                                    <td class="text-right"><% product.price %></td>
                                                    <td class="text-right"><% product.total_cost | numberOrHyphenNotCommas %></td>
                                                    <td class="text-right">
                                                        <input style="min-width: 100px" class="form-control text-right only-number"
                                                               type="text" ng-model="product.total_extra_cost"
                                                               ng-change="product.onChangeTotalExtraCost()"
                                                               ng-disabled="form.isShow">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price_extra'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                    <td class="text-right"><% product.total_cost_after_extra | number:0 %></td>
                                                    <td class="text-right"><% product.sale_max_percent | my_number %>%</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>




{{--                                        <div class="table-responsive">--}}
{{--                                            <table class="table table-bordered no-more-tables table-head-border">--}}
{{--                                                <thead>--}}
{{--                                                <tr>--}}
{{--                                                    <th style="width: 60px">STT</th>--}}
{{--                                                    <th style="min-width: 350px">Tên hàng</th>--}}
{{--                                                    <th>ĐVT</th>--}}
{{--                                                    <th>Số lượng</th>--}}
{{--                                                    <th>Đơn giá</th>--}}
{{--                                                    <th>Thành tiền</th>--}}
{{--                                                    <th>Doanh số vượt trội</th>--}}
{{--                                                    <th>Đơn giá bán</th>--}}
{{--                                                    <th>Thành tiền sau điều chỉnh</th>--}}
{{--                                                </tr>--}}
{{--                                                </thead>--}}
{{--                                                <tbody>--}}
{{--                                                <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">--}}
{{--                                                    <td class="text-center"><% $index + 1 %></td>--}}
{{--                                                    <td style="width: 350px">--}}
{{--                                                        <% product.product_name %>--}}
{{--                                                    </td>--}}
{{--                                                    <td><% product.unit_name %></td>--}}
{{--                                                    <td class="text-center"><% product.quantity %></td>--}}
{{--                                                    <td class="text-right"><% product.price %></td>--}}
{{--                                                    <td class="text-right"><% product.total_cost %></td>--}}
{{--                                                    <td class="text-right">--}}
{{--                                                        <input style="min-width: 100px" class="form-control text-right only-number"--}}
{{--                                                               type="text" ng-model="product.total_extra_cost"--}}
{{--                                                               ng-change="product.onChangeTotalExtraCost()"--}}
{{--                                                               ng-disabled="form.isShow">--}}
{{--                                                        <span class="invalid-feedback d-block" role="alert">--}}
{{--                                                            <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price_extra'][0] %></strong>--}}
{{--                                                        </span>--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-right"><% product.price_with_extra | number:0 %></td>--}}
{{--                                                    <td class="text-right"><% product.total_cost_after_extra | number:0 %></td>--}}
{{--                                                </tr>--}}
{{--                                                </tbody>--}}
{{--                                            </table>--}}
{{--                                        </div>--}}



                                        <hr>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_cost %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Doanh số vượt trội
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_extra | number %>" type="text" disabled>
                                                <span class="invalid-feedback d-block" role="alert">
											<strong><% errors['tabs.' + $index + '.total_extra_cost'][0] %></strong>
										</span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau điều chỉnh
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_after_extra | number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Giảm giá đơn hàng
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_discount | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau giảm giá
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_before_vat | number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="tab.vat_percent" disabled>
                                                    <span class="input-group-addon">%</span>
                                                    <input class="form-control text-right" type="text" value="<% tab.vat_cost | number %>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_after_vat | number %>" type="text" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="tabVAT">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="group in form.groups track by $index">
                                        <a class="nav-link" data-toggle="tab" href="#group<% $index %>" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_group == $index}" >
                                            <% group.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="group in form.groups track by $index" id="group<% $index %>"
                                         ng-class="{'active': form.active_group == $index}">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                        <tr>
                                                            <th style="width: 60px">STT</th>
                                                            <th style="min-width: 350px">Tên hàng</th>
                                                            <th>Mã hàng</th>
                                                            <th>ĐVT</th>
                                                            <th>Số lượng</th>
                                                            <th>Đơn giá</th>
                                                            <th>Thành tiền</th>
                                                            <th>Doanh số vượt trội</th>
                                                            <th>Đơn giá bán</th>
                                                            <th>Thành tiền bán</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="product in group.products">
                                                            <td class="text-center"><% $index + 1 %></td>
                                                            <td style="width: 350px">
                                                                <% product.product_name %>
                                                            </td>
                                                            <td><% product.code %></td>
                                                            <td><% product.unit_name %></td>
                                                            <td class="text-center"><% product.quantity %></td>
                                                            <td class="text-right"><% product.price %></td>
                                                            <td class="text-right"><% product.total_cost | numberOrHyphenNotCommas %></td>
                                                            <td class="text-right"><% product.price_extra | number:0 %></td>
                                                            <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                            <td class="text-right"><% product.total_cost_after_extra | number:0 %></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_cost | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Doanh số vượt trội
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_extra | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau điều chỉnh
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_after_extra | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" value="<% group.vat_percent | my_number %>" disabled>
                                                    <span class="input-group-addon">
                                                        %
                                                    </span>
                                                    <input class="form-control text-right" type="text" value="<% group.vat_cost | my_number %>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_after_vat | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="dich_vu_di_kem">
                                <div class="row mb-3" ng-if="!form.isShow">
                                    <div class="col-md-3">
                                        <input class="form-control text-right" ng-model="form.input_extra_value_revenue"
                                               placeholder="Số tiền phân bổ" type="text">
                                    </div>
                                    <div class="col-md-4 my-1">
                                        <div class="form-radio">
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_value_type_revenue" ng-value="1">
                                                    <i class="helper"></i>Số lượng
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_value_type_revenue" ng-value="2">
                                                    <i class="helper"></i>Giá trị
                                                </label>
                                            </div>
                                            <button type="button" class="btn btn-white"
                                                    ng-click="form.allocationExtraValueRevenue()">
                                                <i class="fa fa-list"></i> Phân bổ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Chi phí</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Doanh số vượt trội</th>
                                            <th rowspan="2">TT sau điều chỉnh</th>
                                            <th rowspan="2">Giảm giá</th>
                                            <th rowspan="2">Giá trị trước VAT <br>(thành tiền sau giảm)</th>
                                            <th colspan="2">VAT</th>
                                            <th rowspan="2">Giá trị sau VAT</th>
                                            <th rowspan="2">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Giá trị</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.revenue_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td  class="text-right"><% cost.price %></td>
                                            <td  class="text-right">
                                                <input class="form-control text-right only-number" type="text" ng-model="cost.value_extra" ng-disabled="form.isShow">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.value_extra'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% cost.value_after_extra | number %></td>
                                            <td  class="text-right">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right only-number" type="text" ng-model="cost.value_discount" ng-disabled="form.isShow">
                                                    <button class="input-group-addon discount_percent" ng-click="open(cost)" ng-disabled="form.isShow"> %</button>
                                                </div>
                                            </td>
                                            <td class="text-right"><% cost.value_before_vat | number %></td>
                                            <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                            <td class="text-right"><% cost.vat_cost | number %></td>
                                            <td class="text-right"><% cost.value_after_vat | number %></td>
                                            <td class="text-right"><% cost.note %></td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="11">Không có chi phí</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>

							<div class="tab-pane p-0" id="chi_phi">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <input class="form-control text-right" ng-model="form.input_extra_value"
                                               placeholder="Số tiền phân bổ" type="text">
                                    </div>
                                    <div class="col-md-4 my-1">
                                        <div class="form-radio">
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_value_type" value="1" ng-value="true">
                                                    <i class="helper"></i>Số lượng
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_value_type" value="2">
                                                    <i class="helper"></i>Giá trị
                                                </label>
                                            </div>
                                            <button type="button" class="btn btn-white"
                                                    ng-click="form.allocationExtraValue()">
                                                <i class="fa fa-list"></i> Phân bổ
                                            </button>
                                        </div>
                                    </div>
                                </div>
								<div class="table-responsive">
									<table class="table table-bordered no-more-tables table-head-border">
										<thead>
											<tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2">Chi phí</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Doanh số vượt trội</th>
                                                <th rowspan="2">TT sau điều chỉnh</th>
                                                <th rowspan="2">Giảm giá</th>
                                                <th rowspan="2">Giá trị trước VAT <br>(thành tiền sau giảm)</th>
                                                <th colspan="2">VAT</th>
                                                <th rowspan="2">Giá trị sau VAT</th>
                                                <th rowspan="2">Ghi chú</th>
											</tr>
                                            <tr>
                                                <th>%</th>
                                                <th>Giá trị</th>
                                            </tr>
										</thead>
										<tbody>
                                            <tr ng-repeat="cost in form.costs">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td  class="text-right"><% cost.price %></td>
                                                <td  class="text-right">
                                                    <input class="form-control text-right only-number" type="text" ng-model="cost.value_extra" ng-disabled="form.isShow">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.value_extra'][0] %></strong>
                                                </span>
                                                </td>
                                                <td class="text-right"><% cost.value_after_extra | number %></td>
                                                <td  class="text-right">
                                                    <div class="input-group mb-0">
                                                        <input class="form-control text-right only-number" type="text" ng-model="cost.value_discount" ng-disabled="form.isShow">
                                                        <button class="input-group-addon discount_percent" ng-click="open(cost)"> %</button>
                                                    </div>
                                                </td>
                                                <td class="text-right"><% cost.value_before_vat | number %></td>
                                                <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                                <td class="text-right"><% cost.vat_cost | number %></td>
                                                <td class="text-right"><% cost.value_after_vat | number %></td>
                                                <td class="text-right"><% cost.note %></td>
                                            </tr>

											<tr ng-if="!form.costs.length">
												<td colspan="11">Không có chi phí</td>
											</tr>
										</tbody>
									</table>
								</div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>

                            <div class="tab-pane p-0" id="tab1ThanhToan">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">STT</th>
                                        <th class="text-center v-align-middle">% thanh toán</th>
                                        <th class="text-center v-align-middle">
                                            Số tiền thanh toán
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="item in form.payments">
                                        <td class="v-align-middle text-center" rowspan="2"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number" ng-disabled="form.isShow"
                                                ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['contract_process_payments.' + $index + '.percent']">
                                                <strong><% errors['contract_process_payments.' + $index + '.percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number" ng-disabled="form.isShow"
                                                ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['contract_process_payments.' + $index + '.amount']">
                                                <strong><% errors['contract_process_payments.' + $index + '.amount'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end>
                                        <td colspan="2">
                                            <input type="text" class="form-control" ng-model="item.addition_content"
                                                   ng-disabled="form.isShow" placeholder="Nội dung bổ sung...">
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane p-0" id="template">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#template_print" role="tab" aria-expanded="true">
                                            Mẫu in hợp đồng
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#template_print_product" role="tab" aria-expanded="true">
                                            Mẫu in phụ lục hàng hóa
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0 active" id="template_print">
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['template']">
                                            <strong><% errors['template'][0] %></strong>
                                        </span>
                                        <div class="form-group">
                                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="template_print_product">
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['template_print_product']">
                                            <strong><% errors['template_print_product'][0] %></strong>
                                        </span>
                                        <div class="form-group">
                                            <textarea rows="3" ng-model="form.template_print_product" ck-editor-print></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="xuat_hang">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_product == $index}" >
                                            <% tab.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab_product<% $index %>"
                                         ng-class="{'active': form.active_product == $index}">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2">Tên hàng</th>
                                                <th rowspan="2">Mã hàng</th>
                                                <th rowspan="2">Model</th>
                                                <th rowspan="2">ĐVT</th>
                                                <th colspan="2">
                                                    Số lượng
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Đã lập</th>
                                                <th>Đã xuất</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="product in tab.products">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.quantity | number %></td>
                                                <td class="text-center"><% (product.exported_qty || '-') | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin thanh toán</h4>
            </div>
            <div class="card-block" ng-cloak>
                @include('sale.firm.zt_addition_annexes.payment-info', ['object_name' => 'form.project_quotation'])
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Tài khoản ngân hàng</h4>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.parent_contract.account_number" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.parent_contract.account_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control" ng-model="form.parent_contract.bank_province_id" disabled>
                                <option value="" ng-selected="!form.parent_contract.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces track by $index"
                                        ng-selected="form.parent_contract.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_branch" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Liên hệ</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.contact_address" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_phone" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Tài khoản công ty</h4>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-value="form.parent_contract.company_account_number" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-value="form.parent_contract.company_account_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_branch" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Ký hợp đồng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ký duyệt</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" disabled
                                       placeholder="Người ký hợp đồng..."
                                       value="<% form.parent_contract.signer.name || form.parent_contract.signer.fullname || form.parent_contract.signer.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chức vụ</label>
                            <select class="form-control select2-dynamic" disabled
                                    ng-model="form.parent_contract.signer_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.parent_contract.signer.roles"
                                        ng-value="role.id" ng-selected="form.parent_contract.signer_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="text-right">
    @if(isset($firm_contract) && $firm_contract->canApprove())
        <a href="{{ route('firmContract.supportAccounting', $firm_contract->id) }}" class="btn btn-success btn-cons">
            <i class="fa fa-check"></i> Duyệt
        </a>
    @else
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData()"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    @endif
    <a href="{{ route('firmContract.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal" modal="showModal"  id="showModalDiscountPercent">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Nhập % giá trị</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <input class="form-control" type="text" ng-model="modalDiscountPercent.discount_percent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" ng-click="confirmDiscountPercent()">Chấp nhận</button>
            </div>
        </div>
    </div>
</div>
