<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Ngày tạo</label>
                            <input class="form-control" value="<% form.created_at %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Người tạo</label>
                            <input class="form-control" ng-value="form.creator" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_id" ng-change="getSupplier()" ng-disabled="form.id">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 1">
                        <div class="form-group">
                            <label class="form-label">CMT</label>
                            <input class="form-control" value="<% form.supplier.identity_card_number %>" type="text" disabled>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" value="<% form.supplier.address_text %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control" value="<% form.supplier.mobile %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">MST</label>
                            <input class="form-control" value="<% form.supplier.tax_code %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.supplier.fax %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="d in form.supplier.deputies" ng-value="d.id" ng-selected="form.deputy_id == d.id"><% d.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_id']">
                                <strong><% errors['deputy_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm (PDF): </label>
                            <span class="text-danger">(*)</span>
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
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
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

        <div class="card">
            <div class="card-header">
                <h4>Tài khoản</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.account_number" type="text">
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control" ng-model="form.account_name" type="text">
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name" type="text">
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2" ng-model="form.bank_province_id">
                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch" type="text">
                        </div>
                    </div>
                    <div ng-if="form.supplier.type == 3" class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tài khoản NCC</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.supplier_bank_id">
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
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tài khoản công ty</label>
                            <select class="form-control select2" ng-model="form.company_account_id" >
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
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết hợp đồng <span class="text-danger">(*)</span>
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
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="width: 300px">Tên hàng hóa</th>
                                        <th>Mã</th>
                                        <th>Model</th>
                                        <th>ĐVT</th>
                                        <th>SL</th>
                                        <th>Đơn giá</th>
                                        <th>Giảm giá (%)</th>
                                        <th>Đơn giá sau giảm</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products track by $index">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td>
                                            <div><% product.product_name %></div>
                                            <button type="button" class="btn btn-link btn-mini d-block"
                                                ng-click="product.showNote = !product.showNote" title="<% product.note %>">
                                                <i class="fa fa-pencil"></i> <% product.note || "Ghi chú" %>
                                            </button>
                                            <input class="form-control" type="text" ng-if="product.showNote"
                                                ng-model="product.note" ng-blur="product.showNote = false">
                                        </td>
                                        <td><% product.code %></td>
                                        <td><% product.model_name || product.model.name %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="product.unit_id">
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center">1</td>
                                        <td class="cost-cell">
                                            <input class="form-control text-right" ng-model="product.supplier_price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.supplier_price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="cost-cell">
                                            <input class="form-control text-right" ng-model="product.discount_percent">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.discount_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right"><% product.price_after_discount | number %></td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger" ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.products || !form.products.length">
                                        <td colspan="8">
                                            Chưa có hàng hóa
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="9">
                                            <div class="d-flex justify-content-around">
                                                <a class="btn btn-link text-success" href="javascript:void(0)" ng-click="searchProduct()">
                                                    <i class="fa fa-plus"></i> Thêm hàng
                                                </a>
                                                <!-- <a class="btn btn-link text-info" href="javascript:void(0)" ng-click="openBrandModal()">
                                                    <i class="fa fa-plus"></i> Thêm theo thương hiệu
                                                </a> -->
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['products']">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="template">
                        <div class="form-group">
                            <label class="form-label">Loại hợp đồng
                                <span class="text-danger">(*)</span>
                            </label>
                            <select class="form-control select2" ng-model="form.contract_type">
                                <option value="" ng-selected="!form.contract_type">Loại hợp đồng</option>
                                <option ng-repeat="type in form.contract_types"
                                        ng-value="type.id"
                                        ng-selected="form.contract_type == type.id">
                                    <% type.name %>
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
        <div class="card">
            <div class="card-header">
                <h4>Thông tin thanh toán</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        VAT (%)
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" ng-model="form.vat_percent" type="text">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="brandModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm theo thương hiệu</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <select class="select2-in-modal form-control" ng-model="brand_id">
                        <option value="">Chọn thương hiệu</option>
                        <option ng-repeat="b in brands" value="<% b.id %>"><% b.name %></option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-disabled="!brand_id" ng-click="addByBrand(brand_id)">
                    <i class="fa fa-plus"></i> Thêm
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fa fa-remove"></i> Đóng
                </button>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
