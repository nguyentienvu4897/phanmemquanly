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
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }
    .basic-table .head-col-1 {
        min-width: 50px;
        position: sticky;
        left: 0;
        z-index: 1;
        background-color: #fafafa;
    }

    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 1;
        background-color: #fafafa;
    }

    .basic-table .head-col-3 {
        position: sticky;
        left: 400px;
        z-index: 1;
        background-color: #fafafa;
    }
</style>
<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin Báo giá - Khách hàng</h4>
                <div class="ml-auto">
                    <% form.employee_create.info.fullname %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Báo giá</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.firm_quotation_id">Chưa chọn báo giá</div>
                                <div ng-if="form.firm_quotation_id"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" href="/admin/sale/firm-quotations/<% form.firm_quotation_id %>/show"><% form.firm_quotation_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeQuotation()" ng-if="!form.isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!form.firm_quotation_id">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm báo giá" ng-click="chooseQuotationModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['firm_quotation_id']">
                                <strong><% errors['firm_quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số hợp đồng</label>
                            <input class="form-control" ng-model="form.code_input" type="text" ng-disabled="form.isShow">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && (errors['code'] || errors['code_input'])">
                                    <strong><% errors['code'][0] || errors['code_input'][0] %></strong>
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
                            <input class="form-control" ng-model="form.customer_address" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" value="<% form.customer_mobile %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.customer_fax %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.customer_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control btn-blank" ng-disabled="form.isShow"
                                    ng-model="form.price_type">
                                <option ng-repeat="p in price_types" ng-value="p.id"
                                        ng-selected="form.price_type == p.id"><% p.name %></option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.identity_card_number" ng-disabled="form.isShow"
                                    type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identity_card_number']">
                                <strong><% errors['identity_card_number'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input type="text" date-form class="form-control" ng-model="form.identity_card_date" ng-disabled="form.isShow">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identity_card_date']">
                                    <strong><% errors['identity_card_date'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <input type="text" class="form-control" ng-model="form.identity_card_place" ng-disabled="form.isShow">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['identity_card_place']">
                                <strong><% errors['identity_card_place'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
                <div class="row" ng-if="form.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người đại diện
                            </label>
                            <select class="form-control select2" ng-disabled="form.isShow"
                                    ng-model="form.customer_deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="customer_deputy in form.customer.deputies"
                                        ng-value="customer_deputy.id"
                                        ng-selected="form.customer_deputy_id == customer_deputy.id">
                                    <% customer_deputy.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['customer_deputy_id']">
                                        <strong><% errors['customer_deputy_id'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chức vụ</label>
                            <input class="form-control" type="text"
                                    ng-value="form.deputy_role" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_role']">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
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
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Thời gian bảo hành</label>
                            <div class="input-group mb-0">
                                <input class="form-control" type="number" min="1" ng-model="form.guarantee" ng-disabled="form.isShow">
                                <span class="input-group-addon ng-binding">Tháng</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Cần lắp đặt</label>
                            <span class="text-danger">(*)</span>
                            <div class="form-radio mt-2">
                                <div class="radio radio-inline radio-inverse">
                                    <label>
                                        <input type="radio" ng-model="form.need_install" value="1" ng-disabled="form.isShow">
                                        <i class="helper"></i>Có
                                    </label>
                                </div>
                                <div class="radio radio-inline radio-inverse">
                                    <label>
                                        <input type="radio" ng-model="form.need_install" value="0" ng-disabled="form.isShow">
                                        <i class="helper"></i>Không
                                    </label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.need_install">
                                <strong><% errors.need_install[0] %></strong>
                            </span>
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
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ giao hàng</label>
                            <input class="form-control" ng-model="form.delivery_place || form.firm_quotation.delivery_place" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Hãng</label>
                            <div class="input-group mb-0">
                                <select class="select2 form-control" name="vehicle_manufact_id[]"
                                    ng-class="{'is-invalid': errors && errors.vehicle_manufact_id}" multiple disabled>
                                    <option ng-repeat="vehicle_manufact in form.customer.customer_vehicle_manufacts" value="<% vehicle_manufact.id %>" ng-selected="form.vehicle_manufact_ids.includes(vehicle_manufact.id)">
                                        <% vehicle_manufact.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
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
                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                </div>
                                @if (isset($data) && auth()->user()->id == $data['created_by'])
                                    <div class="document-item" ng-if="form.isShow">
                                        <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                    </div>
                                @endif
                                <div class="document-item" ng-if="!form.isShow">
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
                                <a class="nav-link" data-toggle="tab" href="#khuyen_mai" ng-click="form.active_km_tab = 0"
                                   role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('khuyen_mai')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('khuyen_mai')" title="Vui lòng kiểm tra lại mục này"></i> Chương trình khuyến mãi
                                </a>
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
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#implement_employees"
                                   role="tab" aria-expanded="false"
                                   ng-class="{'text-danger': tabHasError('implement_employees')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('implement_employees')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Nhân sự tham gia<span class="text-danger">(*)</span>
                                </a>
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
                                        <div class="row mb-3" ng-if="!form.isShow && !tab.tab_combo_product">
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
                            <div class="tab-pane p-0" id="khuyen_mai">
                                <ul ui-sortable class="nav nav-tabs tabs nav-quotation" role="tablist" ng-model="form.tabs">
                                    <li class="nav-item" ng-repeat="combo_category in form.combo_categories track by $index">
                                        <a class="nav-link d-flex" data-toggle="tab" href="#combo_category<% $index %>" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_km_tab == $index + 1}" ng-click="form.active_km_tab = $index + 1">
                                            <button class="btn btn-link p-0 mr-1" ng-class="{'text-danger': tab.invalid}">
                                                <% $index + 1 %>. <% combo_category.name || combo_category.combo_category_name %>
                                            </button>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-content tab-custom">
                                        <div class="tab-pane p-0" ng-repeat="combo_category in form.combo_categories track by $index" id="combo_category<% $index %>"
                                            ng-class="{'active': form.active_km_tab == $index + 1}">

                                            <div class="row">
                                               <div ng-repeat="combo_campaign in combo_category.combo_campaigns track by $index" class="col-md-12">
                                                   <h5><% $index + 1 %>. <% combo_campaign.type == '0' ? 'Mã khuyến mãi' : 'Combo' %>: <% combo_campaign.code %></h5>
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
                                                           <tbody>
                                                               <tr ng-repeat="p in combo_campaign.valid_products track by $index">
                                                                   <td><% $index + 1 %></td>
                                                                   <td><% p.product_name %></td>
                                                                   <td><% p.code %></td>
                                                                   <td><% p.unit_name %></td>
                                                                   <td><% p.remaining_quantity %></td>
                                                                   <td ng-if="combo_campaign.type == '1'"><% p.buy_qty %></td>
                                                                   <td>
                                                                       <input disabled class="form-control" ng-model="p.qty">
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
                                                                           <input type="text" class="form-control" disabled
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
                                               <div ng-if="combo_category.gifts.length > 0" class="col-12">
                                                   <h5>HÀNG TẶNG THEO CHƯƠNG TRÌNH KHUYẾN MẠI</h5>
                                                   <div ng-if="combo_campaign.calculated_combo.length > 0" ng-repeat="combo_campaign in combo_category.gifts track by $index" class="col-md-12">
                                                       <div class="table-responsive">
                                                           <table class="table table-bordered no-more-tables table-head-border">
                                                               <thead>
                                                                   <tr>
                                                                       <th colspan="10">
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
                                                                               <input type="text" class="form-control" disabled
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

                                        <div class="form-group">
                                            <label class="form-label">Loại hợp đồng
                                                <span class="text-danger">(*)</span>
                                            </label>
                                            <select class="form-control select2"
                                                    ng-model="form.contract_type_print" ng-disabled="form.isShow">
                                                <option value="" ng-selected="!form.contract_type_print">Loại hợp đồng</option>
                                                <option ng-repeat="type in form.contract_types"
                                                        ng-value="type.id"
                                                        ng-selected="form.contract_type_print == type.id">
                                                    <% type.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['contract_type_print']">
                                        <strong><% errors['contract_type_print'][0] %></strong>
                                    </span>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Mẫu in
                                                <span class="text-danger">(*)</span>
                                            </label>
                                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['template']">
                                        <strong><% errors['template'][0] %></strong>
                                    </span>
                                        </div>

{{--                                        <span class="invalid-feedback d-block" role="alert"--}}
{{--                                              ng-if="errors && errors['template']">--}}
{{--                                            <strong><% errors['template'][0] %></strong>--}}
{{--                                        </span>--}}
{{--                                        <div class="form-group">--}}
{{--                                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>--}}
{{--                                        </div>--}}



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
                            <div class="tab-pane p-0" id="implement_employees">
                                <implement-employees departments="departments" disabled="form.isShow"
                                                     department="form.department_main"
                                                     departments-support="form.departments_support"></implement-employees>
                            </div>
                            <div class="tab-pane p-0" id="xuat_hang">
                                <div class="table-responsive mb-2 basic-table">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2" class="head-col-1">STT</th>
                                            <th rowspan="2" class="head-col-2 td-width-350">Tên hàng</th>
                                            <th rowspan="2" class="head-col-3">Mã hàng</th>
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
                                            <td class="head-col-1 text-center"><% $index + 1 %></td>
                                            <td class="head-col-2 td-width-350" style="white-space: normal"><% product.product_name %></td>
                                            <td class="head-col-3"><% product.code %></td>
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
                @include('sale.firm.contracts.payment-info')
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
                            {{-- <input class="form-control" ng-model="form.account_number" ng-disabled="form.isShow"
                                   type="text"> --}}
                            <select class="form-control select2" ng-disabled="form.isShow"
                                    ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                    ng-model="form.customer_account_id" ng-change="form.changeCustomerAccounts()">
                                <option value="" ng-selected="!form.customer_account_id">Chọn tài khoản</option>
                                <option ng-repeat="account in form.customer_accounts track by $index"
                                        ng-selected="form.customer_account_id == account.id"
                                        value="<% account.id %>">
                                        <% account.account_number %> - <% account.bank_name %> - <% account.bank_branch %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.account_name"
                                   type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name"
                                   type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2 bank-province"
                                    ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                    ng-model="form.bank_province_id" disabled>
                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch"
                                   type="text" disabled>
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
                            <input class="form-control" ng-model="form.customer_contact_name" disabled
                                   type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['customer_contact_name']">
                            <strong><% errors['customer_contact_name'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.contact_address" disabled
                                   type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['contact_address']">
                            <strong><% errors['contact_address'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.customer_contact_phone" disabled
                                   type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['customer_contact_phone']">
                                <strong><% errors['customer_contact_phone'][0] %></strong>
                            </span>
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
                <div class="form-group custom-group" ng-if="!form.isShow">
                    <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                    <select class="form-control select2" ng-model="form.company_account_id">
                        <option value="">Chọn tài khoản</option>
                        <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                            <% acc.account_number %> - <% acc.currency.name %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %> - <% acc.account_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['company_account_id']">
                        <strong><% errors['company_account_id'][0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-if="form.isShow">
                    <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                    <div><% form.company_account_number %> - <% form.company_account.currency.name %> tại <% form.company_bank_name %> chi nhánh <% form.company_bank_branch %> - <% form.company_account_name %></div>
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
                                <input type="text" class="form-control" ng-disabled="form.isShow"
                                       placeholder="Người ký hợp đồng..."
                                       value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['signer_id']">
                                <strong><% errors['signer_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="form.signer && form.signer.id">
                            <label class="form-label required-label">Chức vụ</label>
                             <select class="form-control select2-dynamic" ng-model="form.signer_role_id" ng-disabled="form.isShow">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.signer.roles" ng-value="role.id" ng-selected="form.signer_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['signer_role_id']">
                                <strong><% errors['signer_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($data) && ($data['status'] == 3 || $data['status'] == 4))
            <div class="card">
                <div class="card-header">
                    <h4>Lịch sử duyệt</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>Tài khoản</th>
                            <th>Nội dung</th>
                            <th>Hành động</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="l in form.log_approves">
                            <td>
                                <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                            </td>
                            <td>
                                <% l.note %>
                            </td>
                            <td>
                                <% l.type %>
                            </td>
                            <td>
                                <% l.created_date %>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <br>
            </div>
        @endif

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
    @if(isset($firm_contract) && $firm_contract->canTranferApprove())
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
    @if (isset($data) && auth()->user()->id == $data['created_by'])
    <button type="button" class="btn btn-success btn-cons" ng-click="updateFile()"
            ng-disabled="loading.submit" ng-if="form.isShow && addition_attachments.length > 0">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Cập nhật file
    </button>
    @endif

    @if(isset($data))
    <button type="button" class="btn btn-success btn-cons print-project-quotation" data-id="{{$data['id']}}"  ng-if="form.isShow">
        <i class="fa fa-print"></i>  In
    </button>
    @endif

    <a href="{{ route('firmContract.index', ['contract_type' => $contract_type, 'type' => 'all']) }}" class="btn btn-danger btn-cons">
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
