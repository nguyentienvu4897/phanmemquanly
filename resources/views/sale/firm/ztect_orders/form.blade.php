<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin hợp đồng - Khách hàng</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng nguyên tắc</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.parent_contract_id">Chưa chọn HĐNT</div>
                                <div ng-if="form.parent_contract_id"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" target="_blank" href="/admin/sale/principle-contracts/<% form.parent_contract_id %>"><% form.parent_contract.code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeFirmContract()" ng-if="!form.isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!form.parent_contract_id">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm báo giá" ng-click="chooseFirmContractModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['parent_contract_id']">
                                <strong><% errors['parent_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.parent_contract.customer.code %> - <% form.parent_contract.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số đơn hàng</label>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && (errors['code'])">
                                    <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text" ng-disabled="form.isShow">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_address" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" value="<% form.parent_contract.customer_mobile %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    {{-- <div class="col-md-4" ng-if="form.parent_contract.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.parent_contract.customer_fax %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div> --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Xuất hóa đơn</label>
                            <span class="text-danger">(*)</span>
                            <div class="form-radio mt-2">
                                <div class="radio radio-inline radio-inverse">
                                    <label>
                                        <input type="radio" ng-model="form.has_invoice" value="1"
                                               ng-change="form.onSelectedHasInvoice()"
                                               ng-disabled="form.isShow">
                                        <i class="helper"></i>Có
                                    </label>
                                </div>
                                <div class="radio radio-inline radio-inverse">
                                    <label>
                                        <input type="radio" ng-model="form.has_invoice" value="0"
                                               ng-change="form.onSelectedHasInvoice()"
                                               ng-disabled="form.isShow">
                                        <i class="helper"></i>Không
                                    </label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.has_invoice">
                                <strong><% errors.has_invoice[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.parent_contract.identity_card_number" ng-disabled="form.isShow"
                                    type="text">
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
                            <input class="form-control" ng-model="form.parent_contract.identity_card_place" disabled
                            type="text">
                            <!-- <select class="form-control" ng-model="form.parent_contract.identity_card_place" disabled>
                                <option value="" ng-selected="!form.parent_contract.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces" ng-value="province.id"
                                        ng-selected="form.parent_contract.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select> -->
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
                                <a class="nav-link" data-toggle="tab" href="#don_hang"
                                role="tab" aria-expanded="true">Đơn hàng</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#thong_tin_dat_hang" role="tab"
                                   aria-expanded="false" ng-class="{'text-danger': tabHasError('thong_tin_dat_hang')}">
                                   <i class="fa fa-exclamation-circle" ng-if="tabHasError('thong_tin_dat_hang')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Thông tin đặt hàng</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chuong_trinh_khuyen_mai" ng-click="form.active_km_tab = 0"
                                   role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('khuyen_mai')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('khuyen_mai')" title="Vui lòng kiểm tra lại mục này"></i> Chương trình khuyến mãi
                                </a>
                            </li>

							<li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_di_kem" role="tab" aria-expanded="true">Dịch vụ đi kèm</a>
                            </li>

                            <li class="nav-item" ng-if="form.isShow">
                                <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                   aria-expanded="false">Xuất hàng</a>
                            </li>
                            <li class="nav-item" ng-if="form.isShow">
                                <a class="nav-link" data-toggle="tab" href="#phu_luc" role="tab"
                                   aria-expanded="false">Phụ lục</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#implement_employees"
                                   role="tab" aria-expanded="false"
                                   ng-class="{'text-danger': tabHasError('implement_employees')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('implement_employees')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Nhân sự tham gia<span class="text-danger">(*)</span>
                                </a>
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
                                                    <th style="width: 60px" rowspan="2">STT</th>
                                                    <th style="min-width: 350px" rowspan="2">Tên hàng</th>
                                                    <th rowspan="2">Mã hàng</th>
                                                    <th rowspan="2">ĐVT</th>
                                                    <th style="min-width: 100px" rowspan="2">Số lượng</th>
                                                    <th rowspan="2">Giá niêm yết</th>
                                                    <th rowspan="2">Giá bán</th>
                                                    <th rowspan="2">Thành tiền</th>
                                                    <th colspan="3">Xem tồn kho</th>
                                                </tr>
                                                <tr>
                                                    <th style="width: 100px">Tồn dự kiến</th>
                                                    <th style="width: 100px">Có thể LR</th>
                                                    <th style="width: 100px">Đang giữ</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product) || errors['tabs.' + $parent.$index + '.products.'+$index+'.price'] }">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td style="width: 350px">
                                                        <% product.product_name %>
                                                    </td>
                                                    <td><% product.code %></td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-center">
                                                        <input class="form-control is-number text-right" ng-disabled="form.isShow || tab.combo_campaign_id"
                                                               type="text" ng-model="product.quantity" style="max-width: 90px" ng-change="updateProduct(product)">
                                                    </td>
                                                    <td class="text-right"><% product.price %></td>
                                                    <td class="text-right"><% product.allocated_price %></td>
                                                    <td class="text-right"><% product.total_cost_after_extra | number:0 %></td>

                                                    <td class="text-center">
                                                        <% product.display_in_stock || '-' %>
                                                    </td>
                                                    <td class="text-center">
                                                        <% product.display_join_qty || '-' %>
                                                    </td>
                                                    <td class="text-center">
                                                        <% product.display_prepick_qty || '-' %>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <hr>
                                        <div ng-if="!tab.tab_combo_product">
                                            <div class="row">
                                                <div class="offset-md-6 col-md-3 text-right">
                                                    Thành tiền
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
                                                        <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="tab.vat_percent">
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
                            </div>

                            <div class="tab-pane p-0" id="chuong_trinh_khuyen_mai">
                                <ul ui-sortable class="nav nav-tabs tabs nav-quotation" role="tablist" ng-model="form.tabs">
                                    <li class="nav-item" ng-if="!form.isShow">
                                        <a class="nav-link d-flex" data-toggle="tab" href="#tab_khuyen_mai" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_km_tab == 0}" ng-click="form.active_km_tab = 0">
                                            <button class="btn btn-link p-0 mr-1" ng-class="{'text-danger': tab.invalid}">
                                                Danh sách chương trình khuyến mãi
                                            </button>
                                        </a>
                                    </li>
                                    <li class="nav-item" ng-repeat="combo_category in form.combo_categories track by $index">
                                        <a class="nav-link d-flex" data-toggle="tab" href="#combo_category<% $index %>" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_km_tab == $index + 1}" ng-click="form.active_km_tab = $index + 1">
                                            <button class="btn btn-link p-0 mr-1" ng-class="{'text-danger': tab.invalid}">
                                                <% $index + 1 %>. <% combo_category.name || combo_category.combo_category_name %>
                                            </button>
                                            <button class="btn btn-link text-danger p-0" ng-click="form.removeComboCategory($index)" ng-if="!form.isShow">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-content tab-custom">
                                        <div class="tab-pane p-0" id="tab_khuyen_mai" ng-if="!form.isShow"
                                             ng-class="{'active': form.active_km_tab == 0}">
                                            <div class="row mb-4">
                                                <div class="col-3">
                                                    <input class="form-control" type="text" ng-model="searchComboCategory.name" placeholder="Tên chương trình">
                                                </div>
                                                <div class="col-3">
                                                    <input class="form-control" type="text" ng-model="searchComboCategory.product_name" placeholder="Tên hàng hoá">
                                                </div>
                                                <div class="col-2">
                                                    <input class="form-control" type="text" ng-model="searchComboCategory.product_code" placeholder="Mã hàng hoá">
                                                </div>
                                                <div class="col-2">
                                                    <input class="form-control" type="text" ng-model="searchComboCategory.product_model" placeholder="Model">
                                                </div>
                                                <div class="col-2">
                                                    <button class="btn btn-primary" type="button" ng-disabled="!form.parent_contract"
                                                            ng-click="getListComboCategory()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered no-more-tables table-head-border">
                                                            <thead>
                                                            <tr>
                                                                <th>STT</th>
                                                                <th></th>
                                                                <th>Tên chương trình</th>
                                                                <th>Ngày bắt đầu</th>
                                                                <th>Ngày kết thúc</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr ng-repeat="comboCategory in listComboCategory track by $index">
                                                                <td><% $index + 1 %></td>
                                                                <td> <i class="fa fa-plus" ng-click="selectComboCategory(comboCategory)"></i></td>
                                                                <td>
                                                                    <a target="_blank" href="<% '/admin/sale/new_combo_categories/'+ comboCategory.id +'/print'%>">
                                                                        <% comboCategory.name %>
                                                                    </a>
                                                                </td>
                                                                <td><% comboCategory.from_date | date:'dd/MM/yyyy' %></td>
                                                                <td><% comboCategory.to_date | date:'dd/MM/yyyy' %></td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane p-0" ng-repeat="combo_category in form.combo_categories track by $index" id="combo_category<% $index %>"
                                             ng-class="{'active': form.active_km_tab == $index + 1}">

                                            <div class="row mb-4">
                                                <div class="col-3">
                                                    <input class="form-control" type="text" ng-model="combo_category.search_product_name" placeholder="Tên hàng hoá">
                                                </div>
                                                <div class="col-3">
                                                    <input class="form-control" type="text" ng-model="combo_category.search_product_code" placeholder="Mã hàng hoá">
                                                </div>
                                                <div class="col-3">
                                                    <input class="form-control" type="text" ng-model="combo_category.search_product_model" placeholder="Model">
                                                </div>
                                                <div class="col-3">
                                                    <button class="btn btn-primary" type="button"
                                                            ng-click="combo_category.search_data()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div ng-repeat="combo_campaign in combo_category.combo_campaigns track by $index" class="col-md-12">
                                                    <div ng-if="!combo_campaign.hidden">
                                                        <h5><% $index + 1 %>. <% combo_campaign.type == '0' ? 'Mã khuyến mãi' : 'Combo' %>: <% combo_campaign.code %> </h5>
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered no-more-tables table-head-border">
                                                                <thead>
                                                                <tr>
                                                                    <th>STT</th>
                                                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                                                    <th>Mã hàng</th>
                                                                    <th>Đơn vị tính</th>
                                                                    <th>SL còn lại</th>
                                                                    <th ng-if="combo_campaign.type == '1'">SL cần mua</th>
                                                                    <th>SL mua</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody ng-if="combo_campaign.type !== '1'">
                                                                <tr ng-repeat="p in combo_campaign.valid_products track by $index">
                                                                    <td><% $index + 1 %></td>
                                                                    <td><% p.product_name %></td>
                                                                    <td><% p.code %></td>
                                                                    <td><% p.unit_name %></td>
                                                                    <td><% p.remaining_quantity %></td>
                                                                    <td ng-if="combo_campaign.type == '1'"><% p.buy_qty %></td>
                                                                    <td>
                                                                        <input ng-disabled="form.isShow || !p.canInput" class="form-control" ng-model="p.qty">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                        <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                    </span>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                                <tbody ng-if="combo_campaign.type == '1'">
                                                                <tr ng-repeat="p in combo_campaign.valid_products track by $index">
                                                                    <td><% $index + 1 %></td>
                                                                    <td><% p.product_name %></td>
                                                                    <td><% p.code %></td>
                                                                    <td><% p.unit_name %></td>
                                                                    <td><% p.remaining_quantity %></td>
                                                                    <td ng-if="combo_campaign.type == '1'"><% p.buy_qty %></td>
                                                                    <td class="v-align-middle" ng-if="$index == 0" rowspan="<% combo_campaign.valid_products.length %>">
                                                                        <input ng-disabled="form.isShow" class="form-control" ng-model="combo_campaign.select_combo_qty">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                        <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                    </span>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered no-more-tables table-head-border">
                                                                <thead>
                                                                <tr>
                                                                    <th>STT</th>
                                                                    <th>Tổng SL hàng mua</th>
                                                                    <th>SL hàng mua</th>
                                                                    <th>Nhận</th>
                                                                    <th>Mã tặng</th>
                                                                    <th>Hàng hóa tặng</th>
                                                                    <th>ĐVT</th>
                                                                    <th>SL được tặng</th>
                                                                    <th>SL nhận</th>
                                                                    <th>SL còn lại</th>
                                                                    <th>Ghi chú</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr ng-repeat-start="g in combo_campaign.calculated_combo track by $index">
                                                                    <td rowspan="<% g.rowspans %>"><% $index + 1 %></td>
                                                                    <td rowspan="<% g.rowspans %>"><% g.qty %></td>
                                                                    <td rowspan="<% g.rowspans %>"><% g.combo_qty %></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                </tr>
                                                                <tr ng-repeat-start="o in g.options track by $index">
                                                                    <td rowspan="<% o.rowspan %>">
                                                                        <div class="form-group custom-group">
                                                                            <input type="text" class="form-control" ng-disabled="form.isShow"
                                                                                   ng-model="o.select_qty">
                                                                            <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                        </span>
                                                                        </div>
                                                                    </td>
                                                                    <td rowspan="<% o.rowspan %>">
                                                                        <% $index + 1 %>
                                                                    </td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                </tr>
                                                                <tr ng-repeat-start="p in o.products track by $index">
                                                                    <td><% p.product_name %></td>
                                                                    <td><% p.unit_name %></td>
                                                                    <td><% p.total_can_take %></td>
                                                                    <td><% p.take_qty %></td>
                                                                    <td><% p.remaining_quantity %></td>
                                                                    <td><% p.note %></td>
                                                                </tr>
                                                                <tr ng-repeat-end></tr>
                                                                <tr ng-repeat-end></tr>
                                                                <tr ng-repeat-end></tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div ng-if="combo_category.gifts.length > 0" class="col-12">
                                                    <h5>HÀNG TẶNG THEO CHƯƠNG TRÌNH KHUYẾN MẠI</h5>
                                                    <div ng-if="combo_campaign.calculated_combo.length > 0" ng-repeat="combo_campaign in combo_category.gifts track by $index" class="col-md-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered no-more-tables table-head-border">
                                                                <thead>
                                                                <tr>
                                                                    <th colspan="11">
                                                                        <b><% combo_campaign.name %> (<% combo_campaign.group_texts %>)</b>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>STT</th>
                                                                    <th>Tổng SL hàng mua</th>
                                                                    <th>SL hàng mua</th>
                                                                    <th>Nhận</th>
                                                                    <th>Mã tặng</th>
                                                                    <th>Hàng hóa tặng</th>
                                                                    <th>ĐVT</th>
                                                                    <th>SL được tặng</th>
                                                                    <th>SL nhận</th>
                                                                    <th>SL còn lại</th>
                                                                    <th>Ghi chú</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr ng-repeat-start="g in combo_campaign.calculated_combo track by $index">
                                                                    <td rowspan="<% g.rowspans %>"><% $index + 1 %></td>
                                                                    <td rowspan="<% g.rowspans %>"><% g.qty %></td>
                                                                    <td rowspan="<% g.rowspans %>"><% g.combo_qty %></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                </tr>
                                                                <tr ng-repeat-start="o in g.options track by $index">
                                                                    <td rowspan="<% o.rowspan %>">
                                                                        <div class="form-group custom-group">
                                                                            <input type="text" class="form-control" ng-disabled="form.isShow"
                                                                                   ng-model="o.select_qty">
                                                                            <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                        </span>
                                                                        </div>
                                                                    </td>
                                                                    <td rowspan="<% o.rowspan %>">
                                                                        <% $index + 1 %>
                                                                    </td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                    <td class="d-none"></td>
                                                                </tr>
                                                                <tr ng-repeat-start="p in o.products track by $index">
                                                                    <td><% p.product_name %></td>
                                                                    <td><% p.unit_name %></td>
                                                                    <td><% p.total_can_take %></td>
                                                                    <td><% p.take_qty %></td>
                                                                    <td><% p.remaining_quantity %></td>
                                                                    <td><% p.note %></td>
                                                                </tr>
                                                                <tr ng-repeat-end></tr>
                                                                <tr ng-repeat-end></tr>
                                                                <tr ng-repeat-end></tr>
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

                            <div class="tab-pane p-0" id="dich_vu_di_kem">
                                <div class="row">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Chi phí</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th colspan="2">VAT</th>
                                            <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                            <th rowspan="2">Ghi chú</th>
                                            <th rowspan="2"></th>
                                        </tr>
                                        <tr>
                                            <th class="cost-cell">%</th>
                                            <th class="cost-cell">Giá trị</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.revenue_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td  class="text-right"><% cost.allocated_price %></td>
                                            <td class="text-right"><% cost.vat_percent | my_number %></td>
                                            <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                            <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                            <td class="text-right">
                                                <input class="form-control" type="text" ng-model="cost.note" ng-disabled="form.isShow">
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <button class="btn btn-link text-danger p-0" type="button"
                                                        ng-click="form.removeRevenueCost($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.revenue_costs.length">
                                            <td colspan="8">Không có dịch vụ</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['revenue_costs'][0] %></strong>
                            </span>
                                </div>
                                <div class="row" ng-if="!form.isShow">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% form.total_revenue_before_vat | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" only-number
                                                   ng-change="form.onChangeRevenueCostVatPercent()"
                                                   decimal-upto="2" ng-model="form.revenue_cost_vat_percent" >
                                            <span class="input-group-addon">%</span>
                                            <input class="form-control text-right" type="text" value="<% form.total_revenue_vat | number %>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% form.total_revenue_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="xuat_hang">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng</th>
                                        <th rowspan="2">Mã hàng</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th rowspan="2">Nhóm hàng</th>
                                        <th colspan="2" ng-repeat="col in form.export_cols">
                                            <% col.code %>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-repeat-start="col in form.export_cols">Đã lập</th>
                                        <th ng-repeat-end>Đã xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="product in form.export_products">
                                        <td><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.unit_name %></td>
                                        <td><% product.name %></td>
                                        <td class="text-center" ng-repeat-start="col in form.export_cols">
                                            <% form.getContractQty(product, col) %>
                                        </td>
                                        <td class="text-center" ng-repeat-end>
                                            <% form.getExportedQty(product, col) %>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane p-0" id="phu_luc">
                                <div class="form-group">
                                    <label class="form-label">Phụ lục giảm</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!form.decrease_annexes || !form.decrease_annexes.length">Chưa có phụ lục</div>
                                        <div ng-if="form.decrease_annexes" ng-repeat="a in form.decrease_annexes"
                                             class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" href="/admin/sale/firm-contracts-annexes/<% a.id %>" target="_blank"><% a.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phụ lục bổ sung</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!form.addition_annexes || !form.addition_annexes.length">Chưa có phụ lục</div>
                                        <div ng-if="form.addition_annexes" ng-repeat="a in form.addition_annexes"
                                             class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" target="_blank" href="/admin/sale/firm-contracts-addition-annexes/<% a.id %>"><% a.code %></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="implement_employees">
                                <zt-implement-employees departments="departments" disabled="form.isShow"
                                                     department="form.department_main"
                                                     departments-support="form.departments_support" errors="errors"></zt-implement-employees>
                            </div>
                            <div class="tab-pane p-0" id="don_hang">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="min-width: 250px">Tên hàng hóa</th>
                                            <th>Mã hàng hoá</th>
                                            <th>Đơn vị tính</th>
                                            <th>Số lượng</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="product in form.info_final_products track by $index">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-right v-align-middle"><% product.quantity | number:0 %></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="thong_tin_dat_hang">
                                <div class="row">
                                    <div class="col-md-2">
                                        <h6>Thông tin bệnh nhân</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="is_patient1" ng-model="form.is_patient"  ng-checked="form.is_patient == 1" ng-disabled="form.isShow">
                                                    <label class="border-checkbox-label m-0" for="is_patient1">Không có bệnh nhân</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Tên bệnh nhân</label>
                                            <span ng-if="!form.is_patient" class="text-danger">(*)</span>
                                            <input class="form-control" type="text" ng-model="form.patient_name" ng-disabled="form.isShow">
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['patient_name']">
                                                <strong><% errors['patient_name'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Giới tính</label>
                                            <span ng-if="!form.is_patient" class="text-danger">(*)</span>
                                            <div class="form-radio mt-2">
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="form.patient_gender" value="1" ng-disabled="form.isShow">
                                                        <i class="helper"></i>Nam
                                                    </label>
                                                </div>
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="form.patient_gender" value="0" ng-disabled="form.isShow">
                                                        <i class="helper"></i>Nữ
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['patient_gender']">
                                                <strong><% errors['patient_gender'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Điện thoại</label>
                                            <span ng-if="!form.is_patient" class="text-danger">(*)</span>
                                            <input class="form-control telephone-input" type="text"
                                                ng-model="form.patient_mobile" ng-disabled="form.isShow">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['patient_mobile'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="form-label">Địa chỉ</label>
                                            <input class="form-control" ng-model="form.patient_address" type="text" ng-disabled="form.isShow">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['patient_address'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Ngày sinh</label>
                                            <div class="input-group mb-0">
                                                <input class="form-control" date-form take-pastdate type="text" ng-model="form.patient_birthday" ng-disabled="form.isShow">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button">
                                                        <i class="fa fa-calendar"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_birthday">
                                                <strong><% errors.patient_birthday[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Ngày đặt hàng</label>
                                            <span ng-if="!form.is_patient" class="text-danger">(*)</span>
                                            <div class="input-group mb-0">
                                                <input class="form-control" date-form type="text" ng-model="form.patient_order_date" ng-disabled="form.isShow">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button">
                                                        <i class="fa fa-calendar"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_order_date" ng-disabled="form.isShow">
                                                <strong><% errors.patient_order_date[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Ngày trả hàng</label>
                                            <span ng-if="!form.is_patient" class="text-danger">(*)</span>
                                            <div class="input-group mb-0">
                                                <input class="form-control" date-form type="text" ng-model="form.patient_delivery_date" ng-disabled="form.isShow">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button">
                                                        <i class="fa fa-calendar"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_delivery_date">
                                                <strong><% errors.patient_delivery_date[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">File đính kèm</label>
                                            <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.csv,.xls,.xlsx,.rar" id="job_application_file" ng-if="!form.isShow" ng-disabled="form.isShow">
                                            <div class="document-item" ng-if="form.job_application_file">
                                                <a href="<% form.job_application_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="<% form.job_application_file %>" target="_blank" class="mt-1">File</a>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['job_application_file'][0] %></strong>
                                                </span>
                                        </div>
                                    </div> -->
                                    <div class="col-md-12">
                                        <div class="form-group custom-group">
                                            <label>File đính kèm: </label>
                                            <div class="d-flex">
                                                <div class="document-item" ng-repeat="d in form.documents">
                                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!form.isShow">
                                                        <i class="fa fa-times"></i>
                                                    </a>
                                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                                </div>
                                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['job_application_file.' + $index]}">
                                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && !errors['job_application_file.' + $index]"></label>
                                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && !errors['job_application_file.' + $index]"></label>
                                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && errors && errors['job_application_file.' + $index]"  popover-error-file error-content="<% errors['job_application_file.' + $index][0] %>"></label>
                                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && errors && errors['job_application_file.' + $index]"  popover-error-file error-content="<% errors['job_application_file.' + $index][0] %>"></label>
                                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                                    <input class="d-none job_application_file" data-index="<% $index %>" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.csv,.xls,.xlsx,.rar" id="document<% $index %>" name="job_application_file[]">
                                                </div>
                                                <div class="document-item" ng-if="!form.isShow">
                                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                                    ng-click="addFile()"></a>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['job_application_file']">
                                                <strong><% errors['job_application_file'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">Tiểu sử bệnh</label>
                                            <div class="row">
                                                <div class="col-md-2 border-checkbox-section mb-2" ng-repeat="s in medicalHistorys track by $index">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="medical<% $index %>"
                                                            name="medicals[]" ng-value="s.id" ng-click="toggleScope($event)" ng-checked="arrayInclude(form.medicals, s.id)" ng-disabled="form.isShow">
                                                         <label class="border-checkbox-label m-0" for="medical<% $index %>"><% s.name %></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">Ghi chú</label>
                                            <span class="text-danger"></span>
                                            <div class="input-group mb-0">
                                                <input class="form-control" type="text" ng-model="form.patient_note" ng-disabled="form.isShow">
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_note">
                                                <strong><% errors.patient_note[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <h6>Vị trí răng cần làm</h6>
                                        <table class="table informationOrder" id="informationOrder" ng-mouseup="handleMouseUp()">
                                            <tr>
                                                <td colspan="8" style="border-right: 2px solid black !important"><b>Cung I</b></td>
                                                <td colspan="8"><b>Cung II</b></td>
                                            </tr>
                                            <tr class="zt-border-bottom" ng-if="!form.isShow">
                                                <td ng-repeat="(d, data) in form.archListI track by $index"
                                                ng-class="{'zt-border-right': data.id == 8, 'highlighted': isSelected(data.id)}"
                                                data-id="<% data.id %>"
                                                ng-mousedown="handleMouseDown(data.id)"
                                                ng-mouseover="handleMouseOver(data.id)"
                                                >
                                                <div class="input-group">
                                                    <span ng-click="openInformationOrder(d, data)" style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id}"><% data.number %></span>
                                                    <span ng-if="data.product_id && !form.isShow" class="clear-input ng-scope" ng-click="clearInput(data)" title="Xóa lựa chọn">x</span>
                                                </div>
                                                </td>
                                            </tr>
                                            <tr class="zt-border-bottom" ng-if="form.isShow">
                                                <td ng-repeat="(d, data) in form.archListI track by $index"
                                                ng-class="{'zt-border-right': data.id == 8, 'highlighted': isSelected(data.id)}"
                                                data-id="<% data.id %>"
                                                >
                                                <span ng-click="openInformationOrder(d, data)" style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id}"><% data.number %></span></td>
                                            </tr>
                                            <tr ng-if="!form.isShow">
                                                <td ng-repeat="(d, data) in form.archListII track by $index"
                                                    ng-class="{'zt-border-right': data.id == 24, 'highlighted': isSelected(data.id)}"
                                                    data-id="<% data.id %>"
                                                    ng-mousedown="handleMouseDown(data.id)"
                                                    ng-mouseover="handleMouseOver(data.id)"
                                                 > <span ng-click="openInformationOrder(d, data)" style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id}"><% data.number %></span></td>
                                            </tr>
                                            <tr ng-if="form.isShow">
                                                <td ng-repeat="(d, data) in form.archListII track by $index"
                                                    ng-class="{'zt-border-right': data.id == 24, 'highlighted': isSelected(data.id)}"
                                                    data-id="<% data.id %>"
                                                 > <span ng-click="openInformationOrder(d, data)" style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id}"><% data.number %></span></td>
                                            </tr>
                                            <tr>
                                                <td colspan="8" style="border-right: 2px solid black !important"><b>Cung IV</b></td>
                                                <td colspan="8"><b>Cung III</b></td>
                                            </tr>
                                        </table>
                                        <div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.archListI[0] %></strong>
                                            </span>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Màu răng</label>
                                                    <select class="form-control select2" ng-model="form.tooth_color_id" ng-disabled="form.isShow">
                                                        <option value="">Chọn màu</option>
                                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.tooth_color_id">
                                                            <% c.name %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tooth_color_id'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Chỉ dẫn màu</label>
                                                    <input class="form-control" ng-model="form.color_guide" type="text" ng-disabled="form.isShow">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['color_guide'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Màu cùi răng</label>
                                                    <select class="form-control select2" ng-model="form.tooth_pulp_color_id" ng-disabled="form.isShow">
                                                        <option value="">Chọn màu</option>
                                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.tooth_pulp_color_id">
                                                            <% c.name %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tooth_pulp_color_id'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Màu lợi giả</label>
                                                    <select class="form-control select2" ng-model="form.fake_gum_color_id" ng-disabled="form.isShow">
                                                        <option value="">Chọn màu</option>
                                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.fake_gum_color_id">
                                                            <% c.name %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['fake_gum_color_id'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h6>Thiết kế gầm nhịp</h6>
                                <div class="row">
                                    <div class="col-md-2 border-checkbox-section mb-2" ng-repeat="s in roars track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="roar<% $index %>"
                                                name="roars[]" ng-value="s.id"
                                                ng-click="toggleRoars($event)"
                                                ng-checked="arrayInclude(form.roars, s.id)"
                                                ng-disabled="form.isShow">
                                                <label class="border-checkbox-label1 m-0" for="roar<% $index %>"> <img  src="/images/<% s.img %>"></label>
                                        </div>
                                    </div>
                                </div>

                                <h6 style="margin-top: 10rem !important;">Chi tiết với răng thẩm mỹ</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Dáng răng mong muốn</label>
                                            <input class="form-control" ng-model="form.desired_dental" type="text" ng-disabled="form.isShow">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['desired_dental'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Màu</label>
                                            <select class="form-control select2" ng-model="form.color_id" ng-disabled="form.isShow">
                                                <option value="">Chọn màu</option>
                                                <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.color_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['color_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">&nbsp;</label>
                                            <div class="form-radio mt-2">
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="form.open_biting" value="1" ng-disabled="form.isShow">
                                                        <i class="helper"></i>Rìa cắn trong mở
                                                    </label>
                                                </div>
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="form.open_biting" value="0" ng-disabled="form.isShow">
                                                        <i class="helper"></i> Rìa cắn trong suốt
                                                    </label>
                                                </div>
                                            </div>

                                        </div>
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
                @include('sale.firm.orders.payment-info')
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
    @if(isset($firm_contract) && $firm_contract->canCancelApprove())
        <button type="button" ng-click="cancelApprove()" class="btn btn-danger btn-cons" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Hủy duyệt
        </button>
    @endif
    @if(isset($firm_contract) && $firm_contract->canApprove())
        <a href="{{ route('zt.principleOrder.supportAccounting', $firm_contract->id) }}"
           ng-if="form.isShow" class="btn btn-success btn-cons">
            <i class="fa fa-check"></i> Duyệt
        </a>
    @endif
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
        {{ !$department_lead_approve_principle_order ? 'Lưu & Duyệt' : 'Lưu & gửi duyệt' }}
    </button>

    @if(isset($data))
    <button type="button" class="btn btn-success btn-cons print-project-quotation" data-id="{{$data['id']}}"  ng-if="form.isShow">
        <i class="fa fa-print"></i>  In
    </button>
    @endif

    @if(isset($data))
        <a href="{{ route('zt.principleOrder.print', $data['id']) }}" target="_blank" class="btn btn-primary btn-cons">
            <i class="fa fa-print"></i> In thiết kế
        </a>
    @endif
    <a href="{{ route('zt.firmContract.index', ['contract_type' => $contract_type]) }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

@include('partials.sale.models.modalCalculateDeliveryCost')
