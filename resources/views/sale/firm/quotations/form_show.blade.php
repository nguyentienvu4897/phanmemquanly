<style>
    #search-product-table_wrapper .row:first-child {
        display: none;
    }
    #search-product-table tbody .product-name {
        color: #007bff;
        text-decoration: underline;
        background-color: transparent;
        cursor: pointer;
    }
    .group-table {
        max-height: 1000px;
    }
    .group-table thead tr:nth-child(1) th {
        position: sticky;
        top: 0;
    }
    .group-table thead tr:nth-child(2) th {
        position: sticky;
        top: 44px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex"></div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer.code %> - <% form.customer.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="addCustomers()"
                                            ng-disabled="form.isShow">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" type="text"
                                   ng-value="form.customer_address" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors['customer_address']">
                                <strong><% errors['customer_address'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Giá áp dụng</label>
                            <select class="form-control btn-blank" ng-disabled="form.isShow"
                                    ng-model="form.price_type">
                                <option ng-repeat="p in price_types" ng-value="p.id"
                                        ng-selected="form.price_type == p.id"><% p.name %></option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Chọn báo giá đã có</label>
                            <div id="search-product" class="input-group margin-bottom-10">
                                <span class="input-group-addon text-dark"
                                      ng-click="chooseFirmQuotationModal.open()" ng-if="!form.isShow">
                                    <i class="fa fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Báo giá hãng gốc"
                                       value="<% form.parent.code %>" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.customer.customer_type != 'Cá nhân' && form.customer.customer_type != 1">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người liên hệ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                       ng-value="form.contact.fullname" disabled>
                                <span class="input-group-btn">
                                <button class="btn btn-default" type="button"
                                        ng-disabled="form.isShow || !form.customer || !form.customer.id"
                                        ng-click="addCustomerContact(form.customer.id, form)">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors['customer_contact_id']">
                                <strong><% errors['customer_contact_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.customer.customer_type == 'Cá nhân' || form.customer.customer_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên đơn vị</label>
                            <input type="text" class="form-control"
                                   ng-value="form.customer.gara_name" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors['gara_name'] || errors['gara_name']">
                                <strong><% errors['gara_name'][0] || errors['gara_name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ giao hàng</label>
                            <div class="input-group mb-0" ng-if="!form.isShow">
                                <select ng-model="form.delivery_place_id" class="select2 form-control" ng-disabled="form.isShow || !form.customer || !form.customer.id" ng-change="form.chooseDeliveryPlace(form.delivery_place_id)">
                                    <option value="">Địa chỉ giao hàng...</option>
                                    <option ng-repeat="place in form.customer.delivery_places" ng-value="place.id" ng-selected="place.id == form.delivery_place_id"><% place.address %></option>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-white" type="button" ng-disabled="form.isShow || !form.customer || !form.customer.id" ng-click="createDeliveryPlaceModal(form.customer, form);">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>

                            <input type="text" class="form-control" ng-if="form.isShow" placeholder="Địa chỉ giao hàng..."
                                   ng-disabled="form.isShow || !form.customer || !form.customer.id"
                                   ng-value="form.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors['delivery_place'] || errors['delivery_place_id']">
                                <strong><% errors['delivery_place'][0] || errors['delivery_place_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <input class="form-control" type="text"
                                   ng-value="form.contact.phones || form.customer.mobile "
                                   disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Báo giá mẫu</label>
                            <div id="search-product" class="input-group margin-bottom-10">
                                <select class="form-control select2-dynamic" ng-model="form.quotation_template_id" ng-change="chooseProjectQuotationTemplate(form.quotation_template_id)" ng-disabled="form.isShow">
                                    <option value="">Chọn báo giá mẫu</option>
                                    <option ng-repeat="t in form.quotation_templates" value="<% t.id %>" ng-selected="t.id == form.quotation_template_id" >
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Nhu cầu khách hàng </label>

                                <select class="select2 form-control"  ng-model="form.customer_demands" multiple
                                        ng-class="{'is-invalid': errors && errors['customer_demands']}" id="customer-demands" ng-disabled="form.isShow">
                                        <option ng-repeat="cd in customerDemands" ng-value="cd.id" ng-selected="arrayInclude(form.customer_demands, cd.id)">
                                            <% cd.name %>
                                        </option>
                                </select>

                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer_demands']">
                                    <strong><%  errors['customer_demands'][0] %></strong>
                                </span>
                            </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú (Thông tin trao đổi thêm với khách hàng)</label>
                            <textarea class="text-editor form-control" rows="3"
                                      ng-model="form.note" ng-disabled="form.isShow">
                            </textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
									<a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header align-items-center">
                <div class="row" style="align-items: center">
                    <div class="col-md-3">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="col-md-9">
                        <div class="" style="text-align: right">
                            <div class="" ng-repeat="d in form.template_attachments">
                                <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-1x"></a>
                                <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabs" ng-click="form.active_tab = 0"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tabs')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tabs')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.quotation_type != 3">
                        <a class="nav-link" data-toggle="tab" href="#chuong_trinh_khuyen_mai" ng-click="form.active_km_tab = 0"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('khuyen_mai')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('khuyen_mai')" title="Vui lòng kiểm tra lại mục này"></i> Chương trình khuyến mãi
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.quotation_type != 3">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop_theo_vat" ng-click="form.active_group = 0"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tong_hop_theo_vat')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tong_hop_theo_vat')" title="Vui lòng kiểm tra lại mục này"></i> Tổng hợp theo VAT
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('dich_vu_sua_chua')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('dich_vu_sua_chua')" title="Vui lòng kiểm tra lại mục này"></i> Dịch vụ đi kèm
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.quotation_type != 3">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí khác
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tong_hop')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tong_hop')" title="Vui lòng kiểm tra lại mục này"></i> Tổng hợp
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <!-- Tab hàng hóa của báo giá hãng --->
                    <div class="tab-pane p-0 active" id="tabs" ng-if="form.quotation_type != 3">
                        <ul ui-sortable class="nav nav-tabs tabs nav-quotation" role="tablist" ng-model="form.tabs">
                            <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                <a class="nav-link d-flex" data-toggle="tab" href="#tab<% $index %>" role="tab" aria-expanded="true"
                                   ng-class="{'active': form.active_tab == $index}" ng-click="form.active_tab = $index">
                                    <button class="btn btn-link p-0 mr-1" ng-if="!tab.edit_name" ng-dblclick="tab.showEditName()"  ng-class="{'text-danger': tab.invalid}">
                                        <% $index + 1 %>. <% tab.name %>
                                    </button>
                                    <input class="form-control mr-1" id="<% tab.input_id %>" ng-model="tab.name" ng-if="tab.edit_name" ng-blur="tab.hideEditName()">
                                    <button class="btn btn-link text-danger p-0" ng-click="form.removeTab($index)" ng-if="!tab.combo_campaign_id">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link no-nav" href="javascript:void(0)" ng-click="form.addTab()">
                                    <i class="fa fa-plus"></i>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0" ng-repeat="(indexT, tab) in form.tabs track by $index" id="tab<% $index %>"
                                 ng-class="{'active': form.active_tab == $index}">
                                <div class="row mb-2" ng-if="!form.isShow && !tab.combo_campaign_id">
                                    <div class="col-md-3">
                                        <select class="form-control select2-dynamic" ng-model="tab.stock_query" ng-change="updateStock(tab)">
                                            <option value="">Xem tồn</option>
                                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == tab.stock_query">
                                                <% w.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-control select2-dynamic" ng-model="tab.quotation_template_id" ng-change="chooseTabQuotationTemplate(tab)">
                                            <option value="">Dữ liệu mẫu</option>
                                            <option ng-repeat="t in form.templates" value="<% t.id %>" ng-selected="t.id == tab.quotation_template_id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-primary" ng-click="searchProductForTab(tab)">
                                            <i class="fa fa-plus"></i> Hàng hóa
                                        </button>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="" style="text-align: right">
                                            <div class="" ng-repeat="d in tab.attachments">
                                                <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-1x"></a>
                                                <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
                                            </div>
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

                                <div class="row" ng-if="!tab.tab_combo_product">
                                    <div class="col-md-12 p-b-15 basic-table table-responsive">
                                        <div class="table-responsive group-table">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th rowspan="2" style="width: 60px">STT</th>
                                                    <th rowspan="2" class="td-width-350">Tên hàng</th>
                                                    <th rowspan="2">Mã hàng hóa</th>
                                                    <th rowspan="2">Model</th>
                                                    <th rowspan="2" style="width: 50px">ĐVT</th>
                                                    <th rowspan="2" style="min-width: 90px">SL</th>
                                                    <th rowspan="2">Đơn giá</th>
                                                    <th rowspan="2">Thành tiền</th>
                                                    <th rowspan="2">Ảnh</th>
                                                    <th colspan="3">Xem tồn kho </th>
                                                </tr>
                                                <tr>
                                                    <th style="width: 100px">Tồn dự kiến</th>
                                                    <th style="width: 100px">Có thể LR</th>
                                                    <th style="width: 100px">Đang giữ</th>
                                                </tr>
                                                </thead>
                                                <tbody ng-model="tab._products">
                                                <tr ng-repeat="(indexP, product) in tab.products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td class="td-width-350">
                                                        <span style="white-space: break-spaces"><% product.product_name %></span>
                                                        <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                                ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                                class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                                        </button>
                                                        <input class="form-control" type="text" ng-if="product.showNote" ng-disabled="form.isShow"
                                                               ng-model="product.note" ng-blur="product.showNote = false">
                                                        <button type="button" class="btn btn-link btn-mini d-block" ng-if="product.has_accessories && !form.isShow"
                                                                ng-click="addAccessoriesModal(product)" title="Thêm phụ kiện">
                                                            Thêm phụ kiện
                                                        </button>
                                                        <div><b>Mã: </b><% product.code %></div>
                                                        <div><b>Model: </b><% product.model.name %></div>
                                                        <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                                            </span>
                                                    </td>
                                                    <td><% product.code %></td>
                                                    <td><% product.model.name %></td>
                                                    <td>
                                                        <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-disabled="form.isShow || tab.combo_campaign_id">
                                                            <option value="">Chọn đơn vị</option>
                                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                            </option>
                                                        </select>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['quotation_products.' + $index + '.unit_id'][0] %></strong>
                                                            </span>
                                                    </td>

                                                    <td>
                                                        <input class="form-control text-right" ng-disabled="form.isShow || tab.combo_campaign_id"
                                                               type="text" ng-model="product.quantity" style="max-width: 90px">
                                                        <span class="invalid-feedback d-block" role="alert"
                                                              ng-if="errors['quotation_products.' + $index + '.quantity']">
                                                                <strong><% errors['quotation_products.' + $index + '.quantity'][0] %></strong>
                                                            </span>
                                                    </td>
                                                    <td class="text-right no-wrap">
                                                        <div><% product.price | number %>
                                                            <i class="more-help fa fa-info tip" data-toggle="tooltip" title=""
                                                               ng-if="product.warning_price_date"
                                                               data-original-title="Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %>"></i>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert"
                                                              ng-if="errors['quotation_products.' + $index + '.price']">
                                                                <strong><% errors['quotation_products.' + $index + '.price'][0] %></strong>
                                                            </span>
                                                    </td>
                                                    <td class="text-right">
                                                        <% product.total_cost | numberOrHyphenNotCommas %>
                                                        <i class="fa fa-times text-danger cursor-pointer" ng-click="tab.removeProduct($index)" ng-if="!form.isShow && !tab.combo_campaign_id"></i>
                                                    </td>
                                                    <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)" style="min-width: 100px">
                                                    </td>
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
                                                <tr ng-if="!tab.products.length">
                                                    <td colspan="13">
                                                        <div class="no-item text-center">
                                                            <img src="{{ asset('images/no-product.svg') }}">
                                                            <p>Chưa có hàng hóa nào</p>
                                                        </div>
                                                    </td>
                                                </tr>

                                                </tbody>
                                            </table>

                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['tabs.'+indexT+'.products'][0] %></strong>
                                            </span>

                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.total_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" only-number
                                                   decimal-upto="2" ng-model="tab.vat_percent" ng-disabled="form.isShow">
                                            <span class="input-group-addon">%</span>
                                            <input class="form-control text-right" type="text" value="<% tab.vat_cost | number %>"disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.cost_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab hàng hóa của báo giá hợp đồng nguyên tắc --->
                    <div class="tab-pane p-0 active" id="tabs" ng-if="form.quotation_type == 3">
                        <div class="row mb-2" ng-if="!form.isShow && !form.tabs[0].combo_campaign_id">
                            <div class="col-md-3">
                                <select class="form-control select2-dynamic" ng-model="form.tabs[0].stock_query" ng-change="updateStock(form.tabs[0])">
                                    <option value="">Xem tồn</option>
                                    <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.tabs[0].stock_query">
                                        <% w.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-control select2-dynamic" ng-model="form.tabs[0].quotation_template_id" ng-change="chooseTabQuotationTemplate(form.tabs[0])">
                                    <option value="">Dữ liệu mẫu</option>
                                    <option ng-repeat="t in form.templates" value="<% t.id %>" ng-selected="t.id == form.tabs[0].quotation_template_id">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary" ng-click="searchProductForTab(form.tabs[0])">
                                    <i class="fa fa-plus"></i> Hàng hóa
                                </button>
                            </div>
                            <div class="col-md-5">
                                <div class="" style="text-align: right">
                                    <div class="" ng-repeat="d in form.tabs[0].attachments">
                                        <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-1x"></a>
                                        <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="!form.tabs[0].tab_combo_product">
                            <div class="col-md-12 p-b-15 basic-table table-responsive">
                                <div class="table-responsive group-table">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 60px">STT</th>
                                            <th rowspan="2" style="width: 400px">Tên hàng</th>
                                            <th rowspan="2">Mã hàng hóa</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2" style="width: 50px">ĐVT</th>
                                            <th rowspan="2" style="min-width: 90px">SL</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>
                                            <th rowspan="2">Ảnh</th>
                                            <th colspan="3">Xem tồn kho</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 100px">Tồn dự kiến</th>
                                            <th style="width: 100px">Có thể LR</th>
                                            <th style="width: 100px">Đang giữ</th>
                                        </tr>
                                        </thead>
                                        <tbody ui-sortable ng-model="form.tabs[0]._products">
                                        <tr ng-repeat="product in form.tabs[0].products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td style="width: 350px; max-width: 350px">
                                                <span style="white-space: break-spaces"><% product.product_name %></span>
                                                <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                        class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                                </button>
                                                <input class="form-control" type="text" ng-if="product.showNote" ng-disabled="form.isShow"
                                                       ng-model="product.note" ng-blur="product.showNote = false">
                                                <button type="button" class="btn btn-link btn-mini d-block" ng-if="product.has_accessories && !form.isShow"
                                                        ng-click="addAccessoriesModal(product)" title="Thêm phụ kiện">
                                                    Thêm phụ kiện
                                                </button>
                                                <div><b>Mã: </b><% product.code %></div>
                                                <div><b>Model: </b><% product.model.name %></div>
                                                <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td><% product.code %></td>
                                            <td><% product.model.name %></td>
                                            <td>
                                                <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-disabled="form.isShow || form.tabs[0].combo_campaign_id">
                                                    <option value="">Chọn đơn vị</option>
                                                    <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['quotation_products.' + $index + '.unit_id'][0] %></strong>
                                                </span>
                                            </td>

                                            <td>
                                                <input class="form-control text-right" ng-disabled="form.isShow || form.tabs[0].combo_campaign_id"
                                                       type="text" ng-model="product.quantity" style="max-width: 90px">
                                                <span class="invalid-feedback d-block" role="alert"
                                                      ng-if="errors['quotation_products.' + $index + '.quantity']">
                                                    <strong><% errors['quotation_products.' + $index + '.quantity'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right no-wrap">
                                                <div><% product.price | number %>
                                                    <i class="more-help fa fa-info tip" data-toggle="tooltip" title=""
                                                       ng-if="product.warning_price_date"
                                                       data-original-title="Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %>"></i>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert"
                                                      ng-if="errors['quotation_products.' + $index + '.price']">
                                                    <strong><% errors['quotation_products.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <% product.total_cost | numberOrHyphenNotCommas %>
                                                <i class="fa fa-times text-danger cursor-pointer" ng-click="form.tabs[0].removeProduct($index)" ng-if="!form.isShow && !form.tabs[0].combo_campaign_id"></i>
                                            </td>
                                            <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)" style="min-width: 100px">
                                            </td>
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
                                        <tr ng-if="!form.tabs[0].products.length">
                                            <td colspan="13">
                                                <div class="no-item text-center">
                                                    <img src="{{ asset('images/no-product.svg') }}">
                                                    <p>Chưa có hàng hóa nào</p>
                                                </div>
                                            </td>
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
                                <input class="form-control text-right" value="<% form.tabs[0].total_cost | number %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="offset-md-6 col-md-3 text-right">
                                VAT
                            </div>
                            <div class="col-md-3 p-b-10">
                                <div class="input-group mb-0">
                                    <input class="form-control text-right" type="text" only-number
                                           decimal-upto="2" ng-model="form.tabs[0].vat_percent" ng-disabled="form.isShow">
                                    <span class="input-group-addon">%</span>
                                    <input class="form-control text-right" type="text" value="<% form.tabs[0].vat_cost | number %>"disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="offset-md-6 col-md-3 text-right">
                                Thành tiền sau VAT
                            </div>
                            <div class="col-md-3 p-b-10">
                                <input class="form-control text-right" value="<% form.tabs[0].cost_after_vat | number %>" type="text" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="chuong_trinh_khuyen_mai" ng-if="form.quotation_type != 3">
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
                                            <button class="btn btn-primary" type="button"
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
                                                                    <input ng-disabled="form.isShow" class="form-control" ng-model="p.qty">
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
                                                                <th>Mã tặng</th>
                                                                <th>Hàng hóa tặng</th>
                                                                <th>ĐVT</th>
                                                                <th>SL được tặng</th>
                                                                <th>Nhận</th>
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
                                                                    <% $index + 1 %>
                                                                </td>
                                                                <td class="d-none"></td>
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
                                                                <td ng-if="$index == 0" rowspan="<% o.rowspan %>">
                                                                    <div class="form-group custom-group">
                                                                        <input type="text" class="form-control" ng-disabled="form.isShow"
                                                                            ng-model="o.select_qty">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                        </span>
                                                                    </div>
                                                                </td>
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
                                                                <th>Mã tặng</th>
                                                                <th>Hàng hóa tặng</th>
                                                                <th>ĐVT</th>
                                                                <th>SL được tặng</th>
                                                                <th>Nhận</th>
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
                                                                    <% $index + 1 %>
                                                                </td>
                                                                <td class="d-none"></td>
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
                                                                <td ng-if="$index == 0" rowspan="<% o.rowspan %>">
                                                                    <div class="form-group custom-group">
                                                                        <input type="text" class="form-control" ng-disabled="form.isShow"
                                                                            ng-model="o.select_qty">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                        </span>
                                                                    </div>
                                                                </td>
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

                    <div class="tab-pane p-0" id="tong_hop_theo_vat" ng-if="form.quotation_type != 3">
                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                            <li class="nav-item" ng-repeat="group in form.groups track by $index">
                                <a class="nav-link" data-toggle="tab" href="#group<% $index %>" role="tab" aria-expanded="true"
                                   ng-class="{'active': form.active_group == $index}" ng-click="form.active_group = $index">
                                    <% group.name %>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0" ng-repeat="(indexG, group) in form.groups track by $index" id="group<% $index %>"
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
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="product in group.products" ng-class="{'invalid': !form.checkValidGroupProduct(product)}">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td style="width: 350px">
                                                        <% product.product_name %>
                                                    </td>
                                                    <td><% product.code %></td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-center"><% product.quantity %></td>
                                                    <td class="text-right"><% product.price | number %></td>
                                                    <td class="text-right"><% product.total_cost | number %></td>
                                                </tr>
                                                <tr ng-if="!group.products.length">
                                                    <td colspan="10">
                                                        <div class="no-item text-center">
                                                            <img src="{{ asset('images/no-product.svg') }}">
                                                            <p>Chưa có hàng hóa nào</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="10">
                                                        <span class="invalid-feedback d-block" role="alert" >
                                                            <strong><%  errors['groups.'+indexG+'.products'][0] %></strong>
                                                        </span>
                                                    </td>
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
                                        <input class="form-control text-right" value="<% group.total_cost | number %>" type="text" disabled>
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
                                            <input class="form-control text-right" type="text" value="<% group.vat_cost | number %>"disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.cost_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="dich_vu_sua_chua">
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
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" ng-disabled="form.isShow">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types_revenue" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>

                                    <td>
                                        <input class="form-control text-right only-number" type="text" ng-model="cost.price" ng-disabled="form.isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.price'][0] %></strong>
                                        </span>
                                    </td>

                                    <td><% cost.vat_percent | my_number %></td>
                                    <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                    <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                    <td class="text-right">
                                        <input class="form-control" type="text" ng-model="cost.note" ng-disabled="form.isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.note'][0] %></strong>
                                        </span>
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
                                <tr ng-if="!form.isShow">
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addRevenueCost()">
                                            <i class="fa fa-plus"></i> Thêm dịch vụ
                                        </button>
                                    </td>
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
                                <input class="form-control text-right" value="<% form.total_revenue_cost | number %>" type="text" disabled>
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

                    <div class="tab-pane p-0" id="chi_phi" ng-if="form.quotation_type != 3">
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
                                <tr ng-repeat="cost in form.costs">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" ng-disabled="form.isShow">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>

                                    <td>
                                        <input class="form-control text-right only-number" type="text" ng-model="cost.price" ng-disabled="form.isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['costs.' + $index + '.price'][0] %></strong>
                                            </span>
                                    </td>
                                    <td><% cost.vat_percent | my_number %></td>
                                    <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                    <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                    <td class="text-right">
                                        <input class="form-control" type="text" ng-model="cost.note" ng-disabled="form.isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.costs.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                                <tr ng-if="!form.isShow">
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['costs'][0] %></strong>
                            </span>
                        </div>
                        <div class="row" ng-if="!form.isShow">
                            <div class="offset-md-6 col-md-3 text-right">
                                Thành tiền
                            </div>
                            <div class="col-md-3 p-b-10">
                                <input class="form-control text-right" value="<% form.total_other_cost | number %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="offset-md-6 col-md-3 text-right">
                                VAT
                            </div>
                            <div class="col-md-3 p-b-10">
                                <div class="input-group mb-0">
                                    <input class="form-control text-right" type="text" only-number
                                           ng-change="form.onChangeOtherCostVatPercent()"
                                           decimal-upto="2" ng-model="form.other_cost_vat_percent" >
                                    <span class="input-group-addon">%</span>
                                    <input class="form-control text-right" type="text" value="<% form.total_other_vat | number %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="offset-md-6 col-md-3 text-right">
                                Thành tiền sau VAT
                            </div>
                            <div class="col-md-3 p-b-10">
                                <input class="form-control text-right" value="<% form.total_other_after_vat | number %>" type="text" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="tong_hop">
                        <div class="row" ng-if="form.quotation_type != 3">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th style="width: 60px">STT</th>
                                            <th style="min-width: 350px">Tên hàng</th>
                                            <th>Mã hàng</th>
                                            <th>Model</th>
                                            <th style="min-width: 50px">ĐVT</th>
                                            <th style="min-width: 60px">Số lượng</th>
                                            <th>Đơn giá</th>
                                            <th>Thành tiền</th>
                                            <th>Ảnh</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'invalid': !form.checkValidGroupProduct(product)}">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td style="width: 350px"><% product.product_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.tab_products[0].model.name %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.quantity %></td>
                                            <td class="text-right"><% product.price | number %></td>
                                            <td class="text-right"><% product.total_cost | number %></td>
                                            <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.tab_products[0].fancy_gallery)" style="min-width: 100px"></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="8">
                                                <div class="no-item text-center">
                                                    <img src="{{ asset('images/no-product.svg') }}">
                                                    <p>Chưa có hàng hóa nào</p>
                                                </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <hr ng-if="form.quotation_type != 3">
                        <div class="card-header">
                            <h4>Thông tin thanh toán (Hiệu lực báo giá: <% form.date_of_entering %> ngày)</h4>
                        </div>
                        @include('sale.firm.quotations.partials.payment-info', ['is_create' => true, 'is_show' => false])
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Điều khoản báo giá</h4>
                <div class="card-header-right">
                    <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                </div>
            </div>
            <div class="card-block collapse show" aria-expanded="true" id="footer">
                <div class="form-group" ng-if="!form.isShow">
                    <label class="form-label">Mẫu điều khoản báo giá</label>
                    <select class="form-control select2" ng-model="form.quotation_term">
                        <option ng-value="''">Chọn mẫu điều khoản báo giá</option>
                        <option ng-repeat="quotation_term in form.quotation_terms" ng-selected="form.quotation_term == quotation_term.id"
                                ng-value="quotation_term.id">
                            <% quotation_term.title %>
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="10"
                              ng-model="form.footer" ck-editor height="200">
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.footer">
                        <strong><% errors.footer[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú của người duyệt</h4>
            </div>
            <div class="card-block" ng-cloak>
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3"
                              ng-model="form.approve_comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

@include('partials.modals.searchEmployee')

@include('partials.modals.searchCustomer')

@include('partials.modals.searchContact')

@include('partials.modals.deliveryPlace')

@include('partials.modals.createHamlet')

@include('partials.modals.searchProductQuotation')

<div class="modal fade" id="accessoriesModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Phụ kiện</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <div ng-if="loadingAccessories">
                    <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                </div>
                <table class="table table-bordered no-more-tables table-head-border" ng-if="!loadingAccessories">
                    <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên hàng</th>
                        <th>Mã hàng</th>
                        <th>Đơn vị</th>
                        <th>Số lượng</th>
                        <th>Số lượng cần báo giá</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="a in accessory_product.accessories">
                        <td class="text-center"><% $index + 1 %></td>
                        <td><% a.product_name %></td>
                        <td><% a.code %></td>
                        <td><% a.accessory_unit %></td>
                        <td class="text-center"><% a.qty | number %></td>
                        <td>
                            <input class="form-control short-qty" type="number" ng-model="a.quotation_qty">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-success" ng-click="addAccessories(a)" ng-disabled="!a.quotation_qty">
                                <i class="fa fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                    <tr ng-if="!accessory_product.accessories.length">
                        <td colspan="7">Không có phụ kiện</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="modal-footer">
                <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Đóng
                </a>
            </div>
        </div>
    </div>
</div>

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"  ng-if="!form.isShow"
            ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1, true)"  ng-if="!form.isShow"
            ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Làm tiếp
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"  ng-if="!form.isShow"
            ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Duyệt
    </button>
    @if (isset($object) && $object->canUpdateFile())
        <button type="button" class="btn btn-success btn-cons" ng-click="updateAttachments()"
                ng-disabled="loading.submit || !form.checkValid()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Cập nhật File
        </button>
    @endif
    <a href="{{ route('firmQuotation.index', ['quotation_type' => $quotation_type]) }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>


@include('partials.sale.models.modalCalculateDeliveryCost')
