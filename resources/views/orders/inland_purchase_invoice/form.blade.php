<style>
    tr.expand, tr.expand + tr {
        background-color: #dcf7d9;
    }
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
                <div class="card-header-right">
                    <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                </div>
            </div>

            <div class="card-block" id="filter">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Nhà cung cấp</label>
                            <select class="form-control select2 select_supplier" ng-model="form.supplier_id" ng-disabled="form.type == 2 && form.rule_contract_id">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-value="s.id" ng-repeat="s in suppliers" ng-selected="s.id == form.supplier_id" >
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Số PI</label>
                            <input class="form-control" ng-model="form.pi_number">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.pi_number[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày PI</label>
                            <input class="form-control date" ng-model="form.pi_date">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.pi_date">
                                <strong><% errors.pi_date[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 2 && form.rule_contract_id">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng nguyên tắc</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/orders/rule_inland_buy_contracts/<% form.rule_contract_id %>/show"><% form.rule_contract_code %></a>
                            </div>
                            <span ng-repeat="annex in form.rule_inland_contract.annexes">
                                <b>PL: </b>
                                <a target="_blank" href="/admin/orders/rule_inland_buy_contracts/<% annex.id %>/show"><% annex.code %></a>
                                &nbsp;
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Số PO</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/orders/inland_order_summary_new/<% form.inland_order_summary_new.id %>/show"><% form.inland_order_summary_new.code %></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Thương hiệu</label>
                            <input class="form-control" ng-value="form.inland_order_summary_new.brand.name" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Hãng sản xuất</label>
                            <input class="form-control" ng-value="form.inland_order_summary_new.manufacture.name" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Người mua hàng</label>
                            <input class="form-control date" ng-model="form.buyer.info.fullname" disabled>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.buyer_id">
                                <strong><% errors.buyer_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                        </div>
                    </div>
                    <div class="col-md-12">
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
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
									<label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                                    <input class="d-none" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="attachments-chooser" multiple>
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
            <div class="card-header d-flex justify-content-between">
                <h4>Chi tiết</h4>
                <div class="border-checkbox-section my-auto mr-3" title="Xem chi tiết">
                    <div class="border-checkbox-group border-checkbox-group-primary">
                        <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                        <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                    </div>

                    &nbsp;<div class="border-checkbox-group border-checkbox-group-primary">
                        <input class="border-checkbox" type="checkbox" id="show_en" ng-model="form.show_en">
                        <label class="border-checkbox-label m-0" for="show_en">Show Tiếng Anh</label>
                    </div>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true"
                        ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa - Chi phí
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#giao_hang" role="tab" aria-expanded="false"
                        ng-class="{'text-danger': tabHasError('giao_hang')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('giao_hang')" title="Vui lòng kiểm tra lại mục này"></i> Giao hàng - Thanh toán
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#giao_hang_nhanh" role="tab" aria-expanded="false"
                        ng-class="{'text-danger': tabHasError('giao_hang_nhanh')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('giao_hang_nhanh')" title="Vui lòng kiểm tra lại mục này"></i>  Phân bổ chi phí vận chuyển nhanh
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="card-header d-flex">
                            <h4>1. Hàng hóa</h4>
                        </div>
                        <div class="card-block mb-5 basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" class="td-width-300">Hàng hóa</th>
                                        <th rowspan="2">ĐVT</th>

                                        <th rowspan="2" class="td-width-250">Khách hàng</th>
                                        <th rowspan="2" class="td-width-125">Ngày DK giao <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="space-normal">SL đặt</th>
                                        <th rowspan="2" class="td-width-75">SL về <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="td-width-75">Tồn bán được</th>


                                        <th rowspan="2" class="space-normal td-width-150">Đơn giá bán </th>
                                        <th rowspan="2" class="space-normal td-width-150">Đơn giá mua <span class="text-danger">(*)</span> </th>
                                        <th rowspan="2" class="space-normal">Thành tiền </th>
                                        <th rowspan="2" class="space-normal td-width-150">Đơn giá sau giảm <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="space-normal">TT sau giảm giá </th>
                                        <th colspan="2" class="space-normal">VAT</th>
                                        <th rowspan="2" class="td-width-75">Bảo hành <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="space-normal td-width-125">Ngày DK về kho <span class="text-danger">(*)</span></th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products track by $index">
                                        <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="td-width-300">

                                            <span ng-if="form.show_en"><b>(<% product.product.english_name %>)</b> <br></span>
                                            <span><b><% product.product_name %></b></span>

                                            <div><b>Mã hàng: </b><% product.product.code %></div>
                                            <div><b>Model: </b><% product.model_name %></div>
                                            <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                            <div><b>Xuất xứ: </b><% product.product.origin.name %></div>
                                            <div ng-if="product.note">Ghi chú: <% product.note %></div>
                                            <button class="btn btn-link" type="button" ng-click="product.addDelivery()">
                                                <i class="fa fa-plus"></i> Thêm giao hàng
                                            </button>
                                            <span> | </span>
                                            <button class="btn btn-link" type="button" ng-click="openRecommendPriceModal(product)">
                                                 Xem giá nhập gần nhất
                                            </button>
                                        <td rowspan="<% product.rowspan %>"><span ng-if="form.show_en">(<% product.unit_en %>) </span><span><% product.unit_name %></span></td>

                                        <td colspan="4" class="p-0 border-none"></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle" >
                                            <% product.display_in_stock %>
                                        </td>
                                        <td colspan="7" class="p-0 border-none"></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                            <input type="text" class="form-control" ng-model="product.guarantee" ng-change="product.autoFillGuarantee($index)"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.guarantee'][0] %></strong>
                                            </span>
                                        </td>

                                    </tr>
                                    <tr ng-repeat-start="d in product.deliveries track by $index" ng-init="c = d.customers[0]">
                                        <td class="v-align-middle td-width-250">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %></div>
                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>
                                            <div ng-if="c.type == 2">
                                                <div ng-if="c.order_request">
                                                    <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %></div>
                                                    <div><b>Tồn kho</b></div>
                                                </div>
                                                <b ng-if="!c.order_request">Tồn kho đặt bổ sung</b>
                                            </div>
                                        </td>

                                        <td class="v-align-middle">
                                            <input type="text" class="form-control date" ng-model="c.delivery_expected_time" ng-change="c.autoFillDelivery($parent.$index, $index);form.syncDeliveries();"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.delivery_expected_time'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="v-align-middle">
                                            <% c.order_qty | number:0 %>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="c.qty" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.qty'][0] %></strong>
                                            </span>
                                        </td>


                                        <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% product.list_price | number %></td>
                                        <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                            <div class="d-flex align-items-center">
                                                <span ng-if="$index != 0" ng-click="product.removeDelivery($index)" class="text-danger cursor-pointer"><i class="fa fa-remove"></i></span>
                                                <input type="text" class="form-control text-right ml-1" ng-model="d.price" ng-disabled="form.rule_contract_id" />
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index + '.price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% d.amount | number %></td>
                                        <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                            <input type="text" class="form-control text-right" ng-model="d.price_after_discount" ng-disabled="form.rule_contract_id"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index + '.price_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% d.amount_after_discount | number %></td>
                                        <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% d.vat_percent | number %></td>
                                        <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% d.vat_cost | number:0 %></td>


                                        <td class="v-align-middle">
                                            <input type="text" class="form-control date" ng-model="c.expected_time" ng-change="c.autoFillExpectedTime($parent.$index, $index);"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>

                                    <tr ng-repeat="c in d.customers" ng-if="$index > 0">
                                        <td class="v-align-middle td-width-250">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %></div>
                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>
                                            <div ng-if="c.type == 2">
                                                <div ng-if="c.order_request">
                                                    <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %></div>
                                                    <div><b>Tồn kho</b></div>
                                                </div>
                                                <b ng-if="!c.order_request">Tồn kho đặt bổ sung</b>
                                            </div>
                                        </td>

                                        <td class="v-align-middle">
                                            <input type="text" class="form-control date" ng-model="c.delivery_expected_time" ng-change="form.syncDeliveries();"/>

                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.delivery_expected_time'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="v-align-middle">
                                            <% c.order_qty | number:0 %>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="c.qty" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$parent.$parent.$index + '.deliveries.' + $parent.$parent.$index +'.customers.' + $index +'.qty'][0] %></strong>
                                            </span>
                                        </td>


                                        <td class="v-align-middle">
                                            <input type="text" class="form-control date" ng-model="c.expected_time" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr class="p-0 border-none" ng-repeat-end></tr>
                                    <tr ng-if="!form.products || !form.products.length">
                                        <td colspan="21">
                                            Chưa có hàng hóa
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>2. Khuyến mại</h4>
                        </div>
                        <div class="card-block mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" class="td-width-350">Hàng hóa</th>
                                        <th rowspan="2">Đơn vị <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Số lượng <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Đơn giá <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Thành tiền </th>
                                        <th rowspan="2">Đơn giá sau giảm <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Thành tiền sau giảm </th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.promotions">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td class="td-width-350">
                                            {{-- <button ng-if="!product.english_name && !product.update_product" class="btn btn-link p-0 text-danger"
                                                ng-click="product.update_product = !product.update_product">
                                                <b>Tên tiếng anh</b>
                                            </button>
                                            <input class="form-control" ng-model="product.update_english_name"
                                                ng-if="!product.english_name && product.update_product"
                                                placeholder="Tên hàng tiếng Anh" ng-blur="updateEnglishProduct(product)">
                                            <div ng-if="product.english_name"><b><% product.english_name %></b></div> --}}
                                            <div><b><% product.name || product.product.name %></b></div>
                                            <div><b>Mã hàng: </b><% product.code || product.product.code %></div>
                                            <div><b>Model: </b><% product.model.name || product.model_name %></div>
                                            <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                            <div><b>Xuất xứ: </b><% product.origin.name || product.product.origin.name %></div>
                                        </td>
                                        <td>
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
                                        <td>
                                            <input class="form-control" type="text" ng-model="product.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control text-right" type="text" ng-model="product.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right"><% product.amount | number:0 %></td>
                                        <td>
                                            <input class="form-control text-right" type="text" ng-model="product.price_after_discount">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.price_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right"><% product.amount_after_discount | number %></td>
                                        <td class="text-right"><% product.vat_percent | number %></td>
                                        <td class="text-right"><% product.vat_cost | number:0 %></td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removePromotion($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.promotions.length">
                                        <td colspan="10">Không có hàng khuyến mại</td>
                                    </tr>
                                    <tr>
                                        <td colspan="10" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="searchProduct({brand_id: form.inland_order_summary_new.brand_id}, {brand_id: form.inland_order_summary_new.brand_id})">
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
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2">Giá trị <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Giảm giá </th>
                                        <th rowspan="2">Giá trị sau giảm </th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2">Giá trị sau VAT</th>
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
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
                                        <td>
                                            <input class="form-control text-right" type="text" ng-model="cost.root_value">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value']">
                                                <strong><% errors['costs.' + $index + '.root_value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control text-right" type="text" ng-model="cost.discount_value">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.discount_value']">
                                                <strong><% errors['costs.' + $index + '.discount_value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <% cost.value | number %>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value']">
                                                <strong><% errors['costs.' + $index + '.value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control text-center" ng-model="cost.vat_percent" />
                                        </td>
                                        <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                        <td class="text-right"><% cost.value_after_vat | number:0 %></td>

                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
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

                        <div class="card-block">
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng tiền hàng
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.total_amount_product | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng chi phí
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.total_cost | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng tiền thuế
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.total_vat_cost | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng thanh toán
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.total_pay | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane p-0" id="giao_hang">
                        <div class="card-header d-flex">
                            <h4>1. Giao hàng</h4>
                        </div>
                        <div class="card-block mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="space-normal">Thời gian giao <span class="text-danger">(*)</span></th>
                                        <th class="td-width-300">Địa chỉ giao hàng <span class="text-danger ">(*)</span></th>
                                        <th class="space-normal">List hàng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="e in form.deliveries">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <input class="form-control date" type="text" ng-model="e.time" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deliveries.' + $index + '.time'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="td-width-300">
                                            <input class="form-control" type="text" ng-model="e.address">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deliveries.' + $index + '.address'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="v-align-middle">
                                            <a href="#" ng-click="showListProducts(e)">Xem list hàng</a>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.deliveries.length">
                                        <td colspan="4">Không có lần giao hàng</td>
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
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>% thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Số tiền thanh toán</th>
                                    <th>Hình thức thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Thời điểm thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in form.payments">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="item.payment_method">
                                            <option value="">Chọn hình thức</option>
                                            <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                <% m %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['payments.' + $index + '.payment_method'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.payment_time" type="text">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['payments.' + $index + '.payment_time'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.note" type="text">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['payments.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>


                    </div>

                    <div class="tab-pane p-0 basic-table" id="giao_hang_nhanh">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-200">Người chịu phí <span class="text-danger">(*)</span></th>
                                    <th class="td-width-300">Khách hàng <span class="text-danger">(*)</span></th>
                                    <th>Chi phí theo khách hàng <span class="text-danger">(*)</span></th>
                                    <th>File đính kèm <span class="text-danger">(*)</span></th>
                                    <th class="td-width-200">Hàng hóa <span class="text-danger">(*)</span></th>
                                    {{-- <th>Phương thức giao hàng </th> --}}
                                    <th>Tổng chi phí </th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="f in form.fast_deliveries">
                                    <td rowspan="<% f.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% f.rowspan %>" class="v-align-middle td-width-200">
                                        <select class="form-control select2-dynamic" ng-model="f.employee_id" ng-change="f.changeEmployee()">
                                            <option value="">Chọn người chịu phí</option>
                                            <option ng-repeat="e in f.available_employees track by $index" value="<% e.employee_id %>" ng-selected="f.employee_id == e.employee_id">
                                                <% e.employee_code %> - <% e.employee_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $index + '.employee_id'][0] %></strong>
                                        </span>

                                    </td>
                                    <td colspan="4" class="p-0"></td>
                                    <td rowspan="<% f.rowspan %>" class="v-align-middle text-right">
                                        <% f.amount | number:0 %>
                                    </td>
                                    <td rowspan="<% f.rowspan %>" class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeFastDelivery($index)">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat-start="c in f.customers">
                                    <td rowspan="<% c.rowspan %>" class="v-align-middle td-width-300">
                                        <div class="d-flex">
                                            <div style="width: 90%;">
                                                <select class="form-control select2-dynamic" ng-model="c.customer_id" ng-change="c.changeCustomer()">
                                                    <option value="">Chọn khách hàng</option>
                                                    <option ng-repeat="avaliable in c.available_customers" value="<% avaliable.customer_id %>" ng-selected="c.customer_id == avaliable.customer_id">
                                                        <% avaliable.customer_code %> - <% avaliable.customer_name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.customer_id'][0] %></strong>
                                                </span>
                                            </div>

                                            <button style="width: 10%;" class="btn btn-link text-danger p-0" type="button" ng-click="f.removeCustomer($index)">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td rowspan="<% c.rowspan %>" class="v-align-middle text-right" >
                                        <input class="form-control text-right" type="text" ng-model="c.amount" />
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% c.rowspan %>" class="v-align-middle" >
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0" title="<% c.file_name ? c.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="fast_delivery_document<% $parent.$parent.$index %><% $index %>" ng-if="!c.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="fast_delivery_document<% $parent.$parent.$index %><% $index %>" ng-if="c.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="fast_delivery_document<% $parent.$index %><% $index %>"><% c.file_name ? c.file_name : 'Chọn file' %></label>
                                                <input class="d-none fast_delivery_attachments" data-parent_index="<% $parent.$index %>" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="fast_delivery_document<% $parent.$index %><% $index %>">
                                            </div>
                                            <a href="<% c.attachment %>" target="_blank" ng-if="c.attachment && !c._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td colspan="1" class="p-0"></td>
                                </tr>
                                <tr ng-repeat="p in c.products">
                                    <td class="v-align-middle td-width-200">
                                        <div class="d-flex">
                                            <div style="width: 90%;">
                                                <select class="form-control select2-dynamic" ng-model="p.product_id" ng-change="p.changeProduct()">
                                                    <option value="">Chọn hàng hóa</option>
                                                    <option ng-repeat="item in p.available_products" value="<% item.product_id %>" ng-selected="p.product_id == item.product_id">
                                                        <% item.product_code %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['fast_deliveries.' + $parent.$parent.$index + '.customers.' + $parent.$index + '.products.' + $index + '.product_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <button style="width: 10%;" class="btn btn-link text-danger p-0" type="button" ng-click="c.removeProduct($index)">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </div>

                                    </td>
                                    {{-- <td class="v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="p.method">
                                            <option value="">Chọn phương thức</option>
                                            <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="p.method == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $parent.$parent.$index + '.customers.' + $parent.$index + '.products.' + $index + '.method'][0] %></strong>
                                        </span>
                                    </td> --}}
                                </tr>

                                <tr ng-repeat-end>
                                    <td colspan="2">
                                        <button class="btn btn-link p-0" ng-click="c.addProduct()">
                                            <i class="fa fa-plus"></i> Thêm hàng hóa
                                        </button>
                                    </td>
                                </tr>

                                <tr ng-repeat-end>
                                    <td colspan="3">
                                        <button class="btn btn-link p-0" ng-click="f.addCustomer()">
                                            <i class="fa fa-plus"></i> Thêm khách hàng
                                        </button>
                                    </td>
                                </tr>

                                <tr ng-if="!form.fast_deliveries.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addFastDelivery()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['fast_deliveries'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="row" ng-if="form.approver_comment || form.buyer_comment">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Duyệt</h4>
            </div>
            <div class="card-block" ng-if="form.approver_comment">
                <div class="form-group">
                    <label>Ghi chú duyệt</label>
                    <textarea class="form-control" ng-model="form.approver_comment" rows="3" disabled></textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.approver_comment[0] %></strong>
                    </span>
                </div>
            </div>
            <div class="card-block" ng-if="form.buyer_comment">
                <div class="form-group">
                    <label>Ghi chú XNK</label>
                    <textarea class="form-control" ng-model="form.buyer_comment" disabled></textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.buyer_comment[0] %></strong>
                    </span>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="recommend_price" tabindex="-1" role="dialog" aria-labelledby="recommend_price" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="listProductLable" class="semi-bold">Danh sách giá gần nhất</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="text-center v-align-middle">STT</th>
                        <th class="text-center v-align-middle">Số PI</th>
                        <th class="text-center v-align-middle">Ngày PI</th>
                        <th class="text-center v-align-middle">Đơn giá</th>
                        <th class="text-center v-align-middle">Đơn giá sau giảm</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="recommend in recommend_prices">
                        <td class="text-center"><% $index + 1 %></td>
                        <td>
                            <a target="_blank" href="/admin/orders/inland_purchase_invoice/<% recommend.pi_id %>/show">
                                <% recommend.pi_number %>
                            </a>
                        </td>
                        <td><% recommend.pi_date | toDate | date:'dd/MM/yyyy' %></td>
                        <td class="text-center"><% recommend.price | number %></td>
                        <td class="text-center"><% recommend.price_after_discount | number %></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

