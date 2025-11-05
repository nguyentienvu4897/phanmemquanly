<style>
    .quotation-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .quotation-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Thông tin khách hàng</h4>
                <div class="ml-auto mr-3">
                    <% form.creator %>  - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3" ng-if="form.wr_service_contract_id">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">
                                <span ng-if="form.has_repair"> Số hợp đồng</span>
                                <span ng-if="form.has_warranty"> Số phiếu bảo hành</span>
                            </label>
                            <div class="form-control">
                                <a href="/admin/customer-care/warranty_repair_contracts/<% form.wr_service_contract_id %>/show"
                                   target="_blank" ng-if="form.has_repair">
                                    <% form.wr_service_contract_code %>
                                </a>

                                <a href="/admin/customer-care/wr_warrantys/<% form.wr_service_contract_id %>/show"
                                   target="_blank" ng-if="form.has_warranty">
                                    <% form.wr_service_contract_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.assembly_request_id">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">
                                Phiếu yêu cầu lắp đặt, bàn giao
                            </label>
                            <div class="form-control">
                                <a href="/admin/customer-care/assembly_requests/<% form.assembly_request_id %>/show"
                                   target="_blank">
                                    <% form.assembly_request_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.assign_other_request_id">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">
                                Phiếu yêu cầu giao việc
                            </label>
                            <div class="form-control">
                                <a href="/admin/customer-care/assign_other_requests/<% form.assign_other_request_id %>/show"
                                   target="_blank">
                                    <% form.assign_other_request_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <input type="text" class="form-control" placeholder="Khách hàng..."
                                   value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người liên hệ</label>
                            <input type="text" class="form-control" placeholder="Người liên hệ..."
                                   ng-value="form.customer_contact_name" disabled>

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">SĐT liên hệ</label>
                            <input class="form-control" type="text" ng-value="form.customer_contact_phones" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ sửa chữa</label>
                            <input class="form-control" type="text" ng-model="form.delivery_place" disabled>
                        </div>
                    </div>



                    <div class="col-md-9" ng-if="form.wr_service_contract_id">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phiếu yêu cầu xuất hàng</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu yêu cầu xuất hàng</div>
                                <div ng-if="form.product_export_requests" ng-repeat="product_export_request in form.product_export_requests" class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" href="/admin/warehouse/product_export_requests/<% product_export_request.product_export_request_id %>/show"><% product_export_request.product_export_request_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-if="!show" ng-click="form.removeProductExportRequest($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!show">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm phiếu yêu cầu xuất hàng"
                                       ng-click="form.productExportRequestModal()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['quotation_ids']">
                                <strong><% errors['product_export_requests'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card" ng-if="form.has_warranty">
            <div class="card-header d-flex align-items-center">
                <h4>A - BẢO HÀNH</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Nội dung công việc</th>
                        <th class="space-normal">ĐVT</th>
                        <th class="space-normal" ng-if="!show">SL còn trên hợp đồng</th>
                        <th class="space-normal">SL giao lần này</th>
                        <th class="space-normal">Định mức công</th>
                        <th>Ghi chú</th>
                    </tr>
                    </thead>
                    <tbody >
                    <tr ng-repeat-start="product_warranty in form.product_warrantys track by $index">
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                        <td class="v-align-middle" colspan="<% show ? 2 : 3 %>">
                            <span class="text-bold">
                                <% product_warranty.product_name %> - <% product_warranty.model_name %> - <% product_warranty.product_code %>
                            </span>
                            <br><span>Thiết bị: <% product_warranty.type_text %></span>
                            <br><span>Lỗi thiết bị: <% product_warranty.device_error_name %></span>
                        </td>
                        <td class="v-align-middle" colspan="2">
                            <span class="text-bold">Serial: <% product_warranty.serial %></span>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product_warranty.handover_acceptance_record_code %></span>
                        </td>
                        <td class="v-align-middle"></td>
                    </tr>
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.1</td>
                        <td class="text-left v-align-middle text-bold">
                            <b>Công tháo lắp sửa chữa thiết bị</b>
                        </td>
                        <td></td>
                        <td class="text-center v-align-middle" ng-if="!show"><% product_warranty.available_qty | number %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="product_warranty.qty" ng-disabled="show" />
                        </td>
                        <td class="text-center v-align-middle"><% product_warranty.rate_effort | number %></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control" ng-model="product_warranty.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + $index + '.note']">
                                <strong><% errors['product_warrantys.' + $index + '.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Dich vu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                        <td class="v-align-middle text-bold">Danh sách dịch vụ</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="service in product_warranty.services track by $index">
                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.2.<% $index + 1 %></td>
                        <td class="v-align-middle">
                            <span><% service.cost_name %></span>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="text-center v-align-middle" ng-if="!show">
                            <% service.available_qty | number %>
                        </td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="service.qty" ng-disabled="show"/>
                        </td>
                        <td class="text-right v-align-middle"></td>

                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.services.' + $index +'.note']">
                                <strong><% errors['product_warrantys.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Vat tu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                        <td class="v-align-middle text-bold">Danh sách vật tư</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="product_item in product_warranty.items track by $index">
                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.3.<% $index + 1 %></td>
                        <td class="v-align-middle"><% product_item.product_name %></td>
                        <td class="v-align-middle"><% product_item.unit_name %></td>
                        <td class="text-center v-align-middle" ng-if="!show"><% product_item.available_qty | number %></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="product_item.qty" ng-disabled="show" />
                        </td>
                        <td class="text-right v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_item.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.note']">
                                <strong><% errors['product_warrantys.' + parent.$index + '.items.' + $index +'.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="form.product_warrantys.length == 0">
                        <td colspan="7">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="<% show ? 4 : 5 %>">Tổng công định mức</td>
                        <td class="text-center"><% form.amount_rate_effort_warranty | number %></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="form.has_repair">
            <div class="card-header d-flex align-items-center">
                <h4>A - DỊCH VỤ SỬA CHỮA BẢO DƯỠNG</h4>
            </div>
            <div class="card-header d-flex align-items-center">
                <h4>I -  Dịch vụ sửa chữa</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Nội dung công việc</th>
                        <th class="space-normal">ĐVT</th>
                        <th class="space-normal" ng-if="!show">SL còn trền hợp đồng</th>
                        <th class="space-normal">SL giao lần này</th>
                        <th class="space-normal">Định mức công</th>
                        <th class="space-normal">Ghi chú</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="product_repair in form.product_repairs track by $index">
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                        <td class="v-align-middle" colspan="<% show ? 2 : 3 %>">
                            <span class="text-bold">
                                <% product_repair.product_name %> - <% product_repair.model_name %> - <% product_repair.product_code %>
                            </span>
                            <br><span>Thiết bị: <% product_repair.type_text %></span>
                            <br><span>Lỗi thiết bị: <% product_repair.device_error_name %></span>
                        </td>
                        <td class="v-align-middle" colspan="2">
                            <span class="text-bold">Serial: <% product_repair.serial %></span>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="v-align-middle text-bold text-center"><% $index + 1 %>.1</td>
                        <td class="text-left v-align-middle text-bold">
                            <b>Công tháo lắp sửa chữa thiết bị</b>
                        </td>
                        <td></td>
                        <td class="text-center v-align-middle" ng-if="!show">
                            <% product_repair.available_qty | number %>
                        </td>
                        <td class="text-center v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="product_repair.qty" ng-disabled="show" />
                        </td>
                        <td class="text-center v-align-middle"><% product_repair.rate_effort | number %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_repair.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + $index + '.note']">
                                <strong><% errors['product_repairs.' + $index + '.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Dich vu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                        <td class="v-align-middle text-bold">Danh sách dịch vụ</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="(indexService, service) in product_repair.services track by $index">
                        <td class="text-center v-align-middle"><% $parent.$index + 1 %>.2.<% indexService + 1 %></td>
                        <td class="v-align-middle">
                            <span><% service.cost_name %></span>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="text-center v-align-middle" ng-if="!show">
                            <% service.available_qty | number %>
                        </td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="service.qty" ng-disabled="show" />
                        </td>
                        <td class="text-right v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + $parent.$index + '.services.' + $index +'.note']">
                                <strong><% errors['product_repairs.' + $parent.$index + '.services.' + $index +'.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Vat tu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                        <td class="v-align-middle text-bold">Danh sách vật tư</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="(indexItem, product_item) in product_repair.items track by $index">
                        <td class="text-center v-align-middle"><% $parent.$index + 1 %>.3.<% indexItem + 1 %></td>
                        <td class="v-align-middle"><% product_item.product_name %></td>
                        <td class="v-align-middle"><% product_item.unit_name %></td>
                        <td class="text-center v-align-middle" ng-if="!show"><% product_item.available_qty | number %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="product_item.qty" ng-disabled="show"/>
                        </td>
                        <td></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_item.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + $parent.$index + '.items.' + $index +'.note']">
                                <strong><% errors['product_repairs.' + $parent.$index + '.items.' + $index +'.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="form.product_repairs.length == 0">
                        <td colspan="7">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="<% show ? 4 : 5 %>">Tổng công định mức (I)</td>
                        <td class="text-center"><% form.amount_rate_effort_repair | number %></td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-header d-flex align-items-center">
                <h4>II - Danh mục thiết bị cần bảo dưỡng</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="td-width-350">Loại dịch vụ</th>
                        <th class="space-normal">ĐVT</th>
                        <th class="space-normal" ng-if="!show">SL còn trên hợp đồng</th>
                        <th class="space-normal">SL giao lần này</th>
                        <th class="space-normal">Định mức công</th>
                        <th class="space-normal">Ghi chú</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="product in form.extend_products track by $index">
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                        <td class="v-align-middle" colspan="<% show ? 2 : 3%>">
                                <span class="text-bold">
                                    <% product.product_name %> - <% product.model_name %> - <% product.product_code %>
                                </span>
                            <br><span>Thiết bị: <% type_text(product.type) %></span>
                        </td>
                        <td class="v-align-middle" colspan="2">
                            <span class="text-bold">Serial: <% product.serial %></span>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product.handover_acceptance_record_code %></span>
                        </td>
                        <td></td>
                    </tr>
                    <tr ng-repeat-start="service in product.services">
                        <td class="text-center v-align-middle"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                        <td class="v-align-middle"><% service.service_name %> (<% service.level_name %>)</td>
                        <td class="v-align-middle">Gói</td>
                        <td class="text-center v-align-middle" ng-if="!show">
                            <% service.available_qty | number %>
                        </td>
                        <td class="v-align-middle">
                            <input class="form-control text-center"  type="text" ng-model="service.qty" ng-disabled="show" />
                        </td>
                        <td class="v-align-middle text-center">
                            <% service.qty ? (service.rate_effort | number) : '-' %>
                        </td>
                        <td class="v-align-middle">
                            <input class="form-control" ng-model="service.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['extend_products.' + parent.$index + '.services.' + $index +'.note']">
                                    <strong><% errors['extend_products.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                                </span>
                        </td>
                    </tr>
                    <tr ng-repeat="product in service.products">
                        <td class="text-center v-align-middle"><% $parent.$parent.$index + 1 %>.<% $parent.$index + 1 %>.<% $index + 1 %></td>
                        <td class="v-align-middle">
                            <% product.product_name %> <br>
                            Model: <% product.model_name || product.product.model.name %> <br>
                            Mã hàng: <% product.product_code || product.product.code %> <br>
                        </td>
                        <td class="v-align-middle"><% product.unit_name %></td>
                        <td class="v-align-middle text-center" ng-if="!show">
                            <% product.available_qty %>
                        </td>
                        <td class="v-align-middle">
                            <input class="form-control text-center " type="text" ng-model="product.qty" ng-disabled="show"/>
                        </td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index +'.note']">
                                    <strong><% errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index +'.note'][0] %></strong>
                                </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="form.extend_products.length == 0">
                        <td colspan="7">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="<% show ? 4 : 5 %>">Tổng công định mức (II)</td>
                        <td class="text-center"><% form.amount_rate_effort_maintain | number %></td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="<% show ? 4 : 5 %>">Tổng công định mức (I + II)</td>
                        <td class="text-center"><% form.amount_rate_effort_repair_maintain | number %></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="form.assembly_request_id">
            <div class="card-header d-flex align-items-center">
                <h4>A - Lắp đặt bàn giao</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="td-width-300">Hàng hóa <span class="text-danger">(*)</span></th>
                        <th class="space-normal">Model</th>
                        <th class="space-normal">ĐVT</th>
                        <th class="space-normal">SL </th>
                        <th class="space-normal">Định mức công</th>
                        <th class="space-normal">Tổng công định mức</th>
                        {{-- <th class="v-align-middle" ng-if="!show">
                            <span class="text-primary cursor-pointer f-14" ng-click="form.type_add_product='assembly';searchProduct()"><i class="fa fa-plus"></i></span>
                        </th> --}}
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.assembly">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td class="v-align-middle">
                                <% product.product_name %>
                                <div><b>Mã hàng:</b>  <% product.product_code %></div>
                            </td>
                            <td class="v-align-middle text-center"><% product.model_name %></td>
                            <td class="v-align-middle text-center"><% product.unit_name %></td>
                            <td class="v-align-middle">
                                <input class="form-control text-right" ng-model="product.qty"  ng-disabled="show || product.available_qty == 0" />
                            </td>
                            <td class="v-align-middle text-right"><% product.rate_effort | number:2 %></td>
                            <td class="v-align-middle text-right"><% product.amount_rate_effort | number:2 %></td>
                            {{-- <td class="v-align-middle text-center" ng-if="!show">
                                <span class="text-danger cursor-pointer f-14" ng-click="form.removeAssembly()"><i class="fa fa-remove"></i></span>
                            </td> --}}
                        </tr>
                        <tr>
                            <td colspan="7" ng-if="form.assembly.length == 0">
                                Không có dữ liệu
                            </td>
                        </tr>
                        <tr class="text-bold">
                            <td class="v-align-middle" colspan="4">Tổng cộng</td>
                            <td class="v-align-middle text-right"><% form.sum_amount_assembly_qty | number:0 %></td>
                            <td class="v-align-middle text-right"></td>
                            <td class="v-align-middle text-right"><% form.sum_amount_assembly_rate_effort | number:2 %></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="form.assign_other_request_id">
            <div class="card-header d-flex align-items-center">
                <h4>A - Dịch vụ đính kèm</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Dịch vụ đi kèm</th>
                        <th class="space-normal">Định mức công</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="product in form.revenue_costs track by $index">
                        <td class="text-center v-align-middle "><% $index + 1 %></td>
                        <td class="v-align-middle"><% product.cost_name %></td>
                        <td class="v-align-middle text-right">
                            <input class="form-control text-right" ng-model="product.rate_effort" ng-disabled="show" />
                        </td>
                    </tr>
                    <tr ng-if="form.details.length == 0">
                        <td colspan="3">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td class="v-align-middle" colspan="2">Tổng cộng</td>
                        <td class="v-align-middle text-right"><% form.sum_rate_effort_revenue_cost | number %></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="form.wr_service_contract_id">
            <div class="card-header d-flex align-items-center">
                <h4>B - Danh sách vật tư bán thêm</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="td-width-300">Tên vật tư <span class="text-danger">(*)</span></th>
                        <th class="space-normal" ng-if="!show">Số lượng còn trên hợp đồng</th>
                        <th class="space-normal">Số lượng giao lần này</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="product in form.merchandises">
                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                        <td class="v-align-middle">
                            <% product.product_name %>
                            <div>Modle: <% product.model_name %></div>
                            <div>Modle: <% product.unit_name %></div>
                        </td>
                        <td class="v-align-middle text-center" ng-if="!show"><% product.available_qty | number %></td>
                        <td class="v-align-middle">
                            <input class="form-control text-center" ng-model="product.qty" ng-disabled="show" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" ng-if="form.merchandises.length == 0">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td class="v-align-middle" colspan="<% show ? 2 : 3 %>">Tổng cộng</td>
                        <td class="v-align-middle text-center"><% form.sum_amount_merchandise_qty | number:0 %></td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>C - CÔNG VIỆC PHỤ</h4>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card-header d-flex align-items-center">
                        <h4>I. Công phụ tính P3</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Công phụ tính P3 <span class="text-danger">(*)</span></th>
                                <th class="space-normal td-width-75">Công</th>
                                <th class="space-normal td-width-150">Ghi chú</th>
                                <th class="v-align-middle text-center" ng-if="!show">
                                    <span class="text-primary cursor-pointer f-14" ng-click="form.addWorkP3()"><i class="fa fa-plus"></i></span>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="work in form.work_p3">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" type="text" ng-model="work.work_name" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['work_p3.' + $index + '.work_name']">
                                            <strong><% errors['work_p3.' + $index + '.work_name'][0] %></strong>
                                        </span>
                                </td>
                                <td class="v-align-middle td-width-75">
                                    <input class="form-control text-right" ng-model="work.rate_effort" ng-disabled="show"/>
                                </td>
                                <td class="v-align-middle td-width-150">
                                    <input class="form-control" ng-model="work.note"  ng-disabled="show"/>
                                </td>
                                <td class="v-align-middle text-center" ng-if="!show">
                                    <span class="text-danger cursor-pointer f-14" ng-click="form.removeWorkP3()"><i class="fa fa-remove"></i></span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" ng-if="form.work_p3.length == 0">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td class="v-align-middle" colspan="2">Tổng cộng</td>
                                <td class="v-align-middle text-right"><% form.sum_rate_effort_work_p3 | number %></td>
                                <td class="v-align-middle text-right"></td>
                                <td class="v-align-middle text-center" ng-if="!show"></td>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                {{--                <div class="col-md-6">--}}
                {{--                    <div class="card-header d-flex align-items-center">--}}
                {{--                        <h4>II. Công đi đường tính P1 + P2</h4>--}}
                {{--                    </div>--}}
                {{--                    <div class="card-block">--}}
                {{--                        <table class="table table-bordered no-more-tables table-head-border">--}}
                {{--                            <thead>--}}
                {{--                                <tr>--}}
                {{--                                    <th class="space-normal">STT</th>--}}
                {{--                                    <th class="td-width-200">--}}
                {{--                                        Nhân viên <span class="text-danger">(*)</span>--}}
                {{--                                    </th>--}}
                {{--                                    <th class="space-normal">Tuyến đường</th>--}}
                {{--                                    <th class="space-normal td-width-200">Phương tiện</th>--}}
                {{--                                    <th class="space-normal">Công đi đường</th>--}}
                {{--                                    <th class="v-align-middle" ng-if="!show">--}}
                {{--                                        <span class="text-primary cursor-pointer f-14" ng-click="form.chooseEmployee()"><i class="fa fa-plus"></i></span>--}}
                {{--                                    </th>--}}
                {{--                                </tr>--}}
                {{--                            </thead>--}}
                {{--                            <tbody>--}}
                {{--                                <tr ng-repeat="work in form.work_p12">--}}
                {{--                                    <td class="text-center v-align-middle"><% $index + 1 %></td>--}}
                {{--                                    <td class="v-align-middle td-width-200">--}}
                {{--                                        <span><% work.employee_name %></span>--}}
                {{--                                    </td>--}}
                {{--                                    <td class="v-align-middle">--}}
                {{--                                        <select class="form-control" ng-model="work.road_id" ng-change="work.onChange()" ng-disabled="show">--}}
                {{--                                            <option value="">Chọn tuyến đường</option>--}}
                {{--                                            <option ng-repeat="road in work.roads" ng-value="road.id" ng-selected="work.road_id == road.id">--}}
                {{--                                                <% road.name %>--}}
                {{--                                            </option>--}}
                {{--                                        </select>--}}
                {{--                                        <span class="invalid-feedback d-block" role="alert">--}}
                {{--                                            <strong><% errors['work_p12.'+ $index +'.road_id'][0] %></strong>--}}
                {{--                                        </span>--}}
                {{--                                    </td>--}}
                {{--                                    <td class="v-align-middle td-width-200">--}}
                {{--                                        <select class="form-control" ng-model="work.transport_type_id" ng-change="work.onChange()" ng-disabled="show">--}}
                {{--                                            <option value="">Chọn phương tiện</option>--}}
                {{--                                            <option ng-repeat="type in work.types" ng-value="type.id" ng-selected="work.transport_type_id == type.id">--}}
                {{--                                                <% type.name %>--}}
                {{--                                            </option>--}}
                {{--                                        </select>--}}
                {{--                                        <span class="invalid-feedback d-block" role="alert">--}}
                {{--                                            <strong><% errors['work_p12.'+ $index +'.transport_type_id'][0] %></strong>--}}
                {{--                                        </span>--}}
                {{--                                    </td>--}}
                {{--                                    <td class="v-align-middle text-right"><% work.rate_effort | number %></td>--}}
                {{--                                    <td class="v-align-middle text-center" ng-if="!show">--}}
                {{--                                        <span class="text-danger cursor-pointer f-14" ng-click="form.removeWorkP12($index)"><i class="fa fa-remove"></i></span>--}}
                {{--                                    </td>--}}
                {{--                                </tr>--}}
                {{--                                <tr>--}}
                {{--                                    <td colspan="6" ng-if="form.work_p12.length == 0">--}}
                {{--                                        Không có dữ liệu--}}
                {{--                                    </td>--}}
                {{--                                </tr>--}}
                {{--                                <tr class="text-bold">--}}
                {{--                                    <td class="v-align-middle" colspan="4">Tổng cộng</td>--}}
                {{--                                    <td class="v-align-middle text-right"><% form.sum_rate_effort_work_p12 | number:0 %></td>--}}
                {{--                                    <td class="v-align-middle text-right" ng-if="!show"></td>--}}
                {{--                                </tr>--}}

                {{--                            </tbody>--}}
                {{--                        </table>--}}
                {{--                    </div>--}}
                {{--                </div>--}}
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>D - TỔNG HỢP</h4>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card-header d-flex align-items-center">
                        <h4>I. Tổng công định mức</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="td-width-300">Loại công</th>
                                <th class="space-normal">Công</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center v-align-middle">1</td>
                                <td class="v-align-middle">Công chính</td>
                                <td class="v-align-middle text-right"><% form.amount_rate_effort_main | number:2 %></td>
                            </tr>
                            <tr>
                                <td class="text-center v-align-middle">2</td>
                                <td class="v-align-middle">Công phụ</td>
                                <td class="v-align-middle text-right"><% form.amount_rate_effort_support | number:2 %></td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="v-align-middle">Tổng công định mức được giao</td>
                                <td class="v-align-middle text-right"><% form.sum_amount_rate_effort | number:2 %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6" ng-if="form.wr_service_contract_id">
                    <div class="card-header d-flex align-items-center">
                        <h4>II. Tổng dịch vụ trả tiền</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="td-width-300">Tên dịch vụ</th>
                                <th class="space-normal" ng-if="form.has_warranty">Cho bảo hành</th>
                                <th class="space-normal" ng-if="form.has_repair">Cho SC - BH</th>
                                <th class="space-normal">Tổng cộng</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="s in form.all_services">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% s.service_name %></td>
                                <td class="v-align-middle text-center" ng-if="has_warranty"><% s.warranty_qty | number %></td>
                                <td class="v-align-middle text-center" ng-if="has_repair"><% s.repair_maintain_qty | number %></td>
                                <td class="v-align-middle text-center"><% s.amount_qty | number %></td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="v-align-middle">Tổng cộng</td>
                                <td class="v-align-middle text-center" ng-if="has_warranty"><% form.sum_waranty_qty_service | number %></td>
                                <td class="v-align-middle text-center" ng-if="has_repair"><% form.sum_repair_maintain_qty_service | number %></td>
                                <td class="v-align-middle text-center"><% form.sum_qty_service | number %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div ng-if="form.wr_service_contract_id">
                <div class="card-header d-flex align-items-center">
                    <h4>III. Tổng hợp vật tư phải giao</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th class="space-normal" rowspan="<% show ? 1 : 2 %>">STT</th>
                            <th class="td-width-300" rowspan="<% show ? 1 : 2 %>">Tên vật tư</th>
                            <th class="space-normal" rowspan="<% show ? 1 : 2 %>">ĐVT</th>
                            <th class="space-normal" ng-if="form.has_warranty" colspan="<% show ? 1 : 2 %>">SL bảo hành</th>
                            <th class="space-normal" ng-if="form.has_repair" colspan="<% show ? 1 : 2 %>">SL SC - BD</th>
                            <th class="space-normal" colspan="<% show ? 1 : 2 %>">SL bán thêm</th>
                            <th class="space-normal" colspan="<% show ? 1 : 2 %>">Tổng cộng</th>
                        </tr>
                        <tr ng-if="!show">
                            <th ng-if="form.has_warranty">SL còn trên hợp đồng</th>
                            <th ng-if="form.has_warranty">SL giao lần này</th>
                            <th ng-if="form.has_repair">SL còn trên hợp đồng</th>
                            <th ng-if="form.has_repair">SL giao lần này</th>
                            <th>SL còn trên hợp đồng</th>
                            <th>SL giao lần này</th>
                            <th>SL còn trên hợp đồng</th>
                            <th>SL giao lần này</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="item in form.all_items">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td class="v-align-middle">
                                <% item.product_name %>
                                <div><b>Mã hàng: </b><% item.product_code %></div>
                            </td>
                            <td class="v-align-middle text-right"><% item.unit_name %></td>
                            <td class="v-align-middle text-right" ng-if="!show && form.has_warranty"><% item.available_warranty_qty | number %></td>
                            <td class="v-align-middle text-right" ng-if="form.has_warranty"><% item.warranty_qty | number %></td>
                            <td class="v-align-middle text-right" ng-if="!show && form.has_repair"><% item.available_repair_maintain_qty | number %></td>
                            <td class="v-align-middle text-right" ng-if="form.has_repair"><% item.repair_maintain_qty | number %></td>
                            <td class="v-align-middle text-right" ng-if="!show"><% item.available_merchandise_qty | number %></td>
                            <td class="v-align-middle text-right"><% item.merchandise_qty | number %></td>
                            <td class="v-align-middle text-right" ng-if="!show"><% item.amount_available_qty | number %></td>
                            <td class="v-align-middle text-right"><% item.amount_qty | number %></td>
                        </tr>
                        <tr>
                            <td colspan="11" ng-if="form.all_items.length == 0">
                                Không có dữ liệu
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row" ng-if="form.wr_service_contract_id">
                {{-- <div class="col-md-12">
                    <div class="card-header d-flex align-items-center">
                        <h4>IV. Tổng hợp thiết bị cần lắp đặt, bàn giao</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="td-width-300">Hàng hóa</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">ĐVT</th>
                                    <th class="space-normal">SL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="p in form.assembly">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <% p.product_name %>
                                        <div><b>Mã hàng: </b><% p.product_code %></div>
                                    </td>
                                    <td class="v-align-middle text-center"><% p.model_name %></td>
                                    <td class="v-align-middle text-center"><% p.unit_name %></td>
                                    <td class="v-align-middle text-center"><% p.qty %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="v-align-middle" colspan="4">Tổng cộng</td>
                                    <td class="v-align-middle text-center"><% form.sum_amount_assembly_qty | number %></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> --}}
                <div class="col-md-12">
                    <div class="card-header d-flex align-items-center">
                        <h4>V. Chi phí khác</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="td-width-300">Tên chi phí</th>
                                <th class="space-normal">Đơn giá</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="c in form.costs">
                                <td class="v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% c.cost_name %></td>
                                <td class="v-align-middle text-right"><% c.total_price | number %></td>
                            </tr>
                            <tr ng-if="form.costs.lenght == 0">
                                <td colspan="3" class="v-align-middle">Không có dữ liệu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>E - PHÂN CÔNG</h4>
            </div>
            <div class="row">
                {{--                <div class="col-md-6">--}}
                {{--                    <div class="card-header d-flex align-items-center">--}}
                {{--                        <h4>I. Ca làm việc</h4>--}}
                {{--                    </div>--}}
                {{--                    <div class="card-block">--}}
                {{--                        <div class="row">--}}
                {{--                            <div class="col-md-6">--}}
                {{--                                <div class="form-group custom-group">--}}
                {{--                                    <label class="form-label">Từ <span class="text-danger">(*)</span></label>--}}
                {{--                                    <input class="form-control hourPicker" type="text" ng-model="form.shift_from"  ng-disabled="show"/>--}}
                {{--                                    <span class="invalid-feedback d-block" role="alert"--}}
                {{--                                          ng-if="errors && errors['shift_from']">--}}
                {{--                                        <strong><% errors['shift_from'][0] %></strong>--}}
                {{--                                    </span>--}}
                {{--                                </div>--}}
                {{--                            </div>--}}
                {{--                            <div class="col-md-6">--}}
                {{--                                <div class="form-group custom-group">--}}
                {{--                                    <label class="form-label">Đến <span class="text-danger">(*)</span></label>--}}
                {{--                                    <input class="form-control hourPicker" type="text" ng-model="form.shift_to"  ng-disabled="show"/>--}}
                {{--                                    <span class="invalid-feedback d-block" role="alert"--}}
                {{--                                          ng-if="errors && errors['shift_to']">--}}
                {{--                                        <strong><% errors['shift_to'][0] %></strong>--}}
                {{--                                    </span>--}}
                {{--                                </div>--}}
                {{--                            </div>--}}
                {{--                        </div>--}}
                {{--                        <div class="row">--}}
                {{--                            <div class="col-md-6">--}}
                {{--                                <div class="border-checkbox-section" style="margin-bottom: 10px">--}}
                {{--                                    <div class="border-checkbox-group border-checkbox-group-primary">--}}
                {{--                                        <input class="border-checkbox" type="checkbox" id="full_timekeeper"--}}
                {{--                                            ng-model="form.full_timekeeper">--}}
                {{--                                        <label class="border-checkbox-label m-0" for="full_timekeeper">Đủ công ngày xuất phát</label>--}}
                {{--                                    </div>--}}
                {{--                                </div>--}}
                {{--                            </div>--}}
                {{--                            <div class="col-md-6">--}}
                {{--                                <div class="border-checkbox-section" style="margin-bottom: 10px">--}}
                {{--                                    <div class="border-checkbox-group border-checkbox-group-primary">--}}
                {{--                                        <input class="border-checkbox" type="checkbox" id="fixed_position"--}}
                {{--                                            ng-model="form.fixed_position">--}}
                {{--                                        <label class="border-checkbox-label m-0" for="fixed_position">Chấm công tại địa điểm cố định</label>--}}
                {{--                                    </div>--}}
                {{--                                </div>--}}
                {{--                            </div>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </div>--}}
                <div class="col-md-12">
                    <div class="card-header d-flex align-items-center">
                        <h4>Thời gian dự kiến thực hiện</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Từ ngày <span class="text-danger">(*)</span></label>
                                    <input class="form-control date" type="text" ng-model="form.expected_start_time"  ng-disabled="show"/>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['expected_start_time']">
                                        <strong><% errors['expected_start_time'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Đến ngày <span class="text-danger">(*)</span></label>
                                    <input class="form-control date" type="text" ng-model="form.expected_end_time" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['expected_end_time']">
                                        <strong><% errors['expected_end_time'][0] %></strong>
                                    </span>
                                </div>

                            </div>
                        </div>
                        {{--                        <div class="row">--}}
                        {{--                            <div class="col-md-6">--}}
                        {{--                                <div class="form-group custom-group">--}}
                        {{--                                    <label class="form-label">Ngày giờ xuất phát <span class="text-danger">(*)</span></label>--}}
                        {{--                                    <input class="form-control datetime" type="text" ng-model="form.time_to_go"  ng-disabled="show"/>--}}
                        {{--                                    <span class="invalid-feedback d-block" role="alert"--}}
                        {{--                                          ng-if="errors && errors['time_to_go']">--}}
                        {{--                                        <strong><% errors['time_to_go'][0] %></strong>--}}
                        {{--                                    </span>--}}
                        {{--                                </div>--}}
                        {{--                            </div>--}}

                        {{--                            <div class="col-md-6">--}}
                        {{--                                <div class="form-group custom-group">--}}
                        {{--                                    <label class="form-label">Giờ chấm công ngày đầu <span class="text-danger">(*)</span></label>--}}
                        {{--                                    <input class="form-control hourPicker" type="text" ng-model="form.timekeeping_begin_day" ng-disabled="show" />--}}
                        {{--                                    <span class="invalid-feedback d-block" role="alert"--}}
                        {{--                                          ng-if="errors && errors['timekeeping_begin_day']">--}}
                        {{--                                        <strong><% errors['timekeeping_begin_day'][0] %></strong>--}}
                        {{--                                    </span>--}}
                        {{--                                </div>--}}

                        {{--                            </div>--}}
                        {{--                        </div>--}}
                    </div>
                </div>
            </div>
            {{--            <div class="card-header d-flex align-items-center">--}}
            {{--                <h4>II. Địa điểm chấm công <i ng-if="!show" class="text-primary fa fa-plus" ng-click="choosePlace()"></i></h4>--}}
            {{--            </div>--}}
            {{--            <div class="card-block">--}}
            {{--                <table class="table table-bordered no-more-tables table-head-border">--}}
            {{--                    <thead>--}}
            {{--                        <tr>--}}
            {{--                            <th class="space-normal">STT</th>--}}
            {{--                            <th class="space-normal">Địa điểm <span ng-if="!show" class="text-primary cursor-pointer f-14" ng-click="choosePlace()"><i class="fa fa-plus"></i></span></th>--}}
            {{--                            <th></th>--}}
            {{--                        </tr>--}}
            {{--                    </thead>--}}
            {{--                    <tbody>--}}
            {{--                        <tr ng-repeat="item in form.places track by $index">--}}
            {{--                            <td class="text-center v-align-middle"><% $index + 1 %></td>--}}
            {{--                            <td class="v-align-middle">--}}
            {{--                                <% item.place %>--}}
            {{--                            </td>--}}
            {{--                            <td>--}}
            {{--                                <span ng-if="!show" class="text-danger cursor-pointer f-14" ng-click="form.removePlace($index)"><i class="fa fa-remove"></i></span>--}}
            {{--                            </td>--}}
            {{--                        </tr>--}}
            {{--                    </tbody>--}}
            {{--                </table>--}}
            {{--                <span class="invalid-feedback d-block" role="alert">--}}
            {{--                    <strong><% errors['places'][0] %></strong>--}}
            {{--                </span>--}}
            {{--            </div>--}}

            {{--            <div class="card-header d-flex align-items-center">--}}
            {{--                <h4>III. Chi tiết phân công</h4>--}}
            {{--            </div>--}}
            {{--            <div class="card-block">--}}
            {{--                <table class="table table-bordered no-more-tables table-head-border">--}}
            {{--                    <thead>--}}
            {{--                        <tr>--}}
            {{--                            <th class="space-normal">STT</th>--}}
            {{--                            <th class="td-width-300">Người thực hiện--}}
            {{--                                <span ng-if="!show" class="text-primary cursor-pointer f-14" ng-click="form.chooseEmployee('executor')"><i class="fa fa-plus"></i></span></th>--}}
            {{--                            <th class="space-normal">Hệ số công <span class="text-danger">(*)</span></th>--}}
            {{--                            <th class="space-normal" ng-if="!show">Số phiếu đang giao</th>--}}
            {{--                            <th class="space-normal">Số phiếu ưu tiên làm trước</th>--}}
            {{--                            <th></th>--}}
            {{--                        </tr>--}}
            {{--                    </thead>--}}
            {{--                    <tbody>--}}
            {{--                        <tr ng-repeat="item in form.executors">--}}
            {{--                            <td class="text-center v-align-middle"><% $index + 1 %></td>--}}
            {{--                            <td class="v-align-middle">--}}
            {{--                                <% item.employee_name %>--}}
            {{--                            </td>--}}
            {{--                            <td class="v-align-middle text-right">--}}
            {{--                                <input type="text" class="form-control" ng-model="item.rate_effort" ng-disabled="show" />--}}
            {{--                                <span class="invalid-feedback d-block" role="alert" >--}}
            {{--                                    <strong><% errors['executors.' + $index + '.rate_effort'][0] %></strong>--}}
            {{--                                </span>--}}
            {{--                            </td>--}}
            {{--                            <td class="v-align-middle text-right" ng-if="!show"><% item.bill_deliverying | number %></td>--}}
            {{--                            <td class="v-align-middle text-right">--}}
            {{--                                <select class="form-control" ng-model="item.bill_do_first" ng-disabled="show">--}}
            {{--                                    <option value="">Chọn phiếu ưu tiên làm trước</option>--}}
            {{--                                    <option ng-repeat="bill in item.bills" ng-value="bill.id" ng-selected="item.bill_do_first == bill.id">--}}
            {{--                                        <% bill.code %>--}}
            {{--                                    </option>--}}
            {{--                                </select>--}}
            {{--                                <span class="invalid-feedback d-block" role="alert" >--}}
            {{--                                    <strong><% errors['executors.' + $index + '.bill_do_first'][0] %></strong>--}}
            {{--                                </span>--}}
            {{--                            </td>--}}
            {{--                            <td>--}}
            {{--                                <span ng-if="!show" class="text-danger cursor-pointer f-14" ng-click="form.removeExecutor($index)"><i class="fa fa-remove"></i></span>--}}
            {{--                            </td>--}}
            {{--                        </tr>--}}

            {{--                        <tr ng-if="form.executors.length == 0">--}}
            {{--                            <td colspan="5">--}}
            {{--                                Không có dữ liệu--}}
            {{--                            </td>--}}
            {{--                        </tr>--}}
            {{--                    </tbody>--}}
            {{--                </table>--}}
            {{--                <span class="invalid-feedback d-block" role="alert">--}}
            {{--                    <strong><% errors['executors'][0] %></strong>--}}
            {{--                </span>--}}
            {{--            </div>--}}

        </div>
    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
                    ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & duyệt
            </button>
            <a href="{{ route('WrAssignTasks.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchEmployee')
