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
                <h4>Thông tin hợp đồng - Khách hàng</h4>
                <div class="ml-auto">
                    <% form.employee_create.info.fullname %> - <% form.created_time %>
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
                    <div class="col-md-4" ng-if="form.parent_contract.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.parent_contract.customer_fax %>"
                                    type="text"
                                    disabled>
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
                                <a class="nav-link" data-toggle="tab" href="#list_order"
                                role="tab" aria-expanded="true">Đơn hàng</a>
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
                                                    {{-- <th style="width: 100px">Có thể LR</th> --}}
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
                                                               type="text" ng-model="product.quantity" style="max-width: 90px">
                                                    </td>
                                                    <td class="text-right"><% product.price %></td>
                                                    <td class="text-right"><% product.allocated_price %></td>
                                                    <td class="text-right"><% product.total_cost_after_extra | number:0 %></td>

                                                    <td class="text-center">
                                                        <% product.display_in_stock || '-' %>
                                                    </td>
                                                    {{-- <td class="text-center">
                                                        <% product.display_join_qty || '-' %>
                                                    </td> --}}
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
                            <div class="tab-pane p-0" id="list_order">
                                <div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th style="width: 60px">STT</th>
                                                {{-- <th>Ảnh</th> --}}
                                                <th style="min-width: 350px">Tên hàng</th>
                                                <th>Model</th>
                                                <th>Mã hàng</th>
                                                <th style="min-width: 100px">ĐVT</th>
                                                <th>Số lượng</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="product in form.list_orders">
                                                <td class="text-center"><% $index + 1 %></td>
                                                {{-- <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td> --}}
                                                <td style="width: 350px">
                                                    <% product.product_name %>
                                                </td>
                                                <td><% product.model_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.quantity || product.take_qty %></td>
                                            </tr>
                                            </tbody>
                                        </table>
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
    @if(isset($firm_contract) && $firm_contract->canApprove())
        <a href="{{ route('principleOrder.supportAccounting', $firm_contract->id) }}"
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

    <a href="{{ route('firmContract.index', ['contract_type' => $contract_type]) }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

@include('partials.sale.models.modalCalculateDeliveryCost')
