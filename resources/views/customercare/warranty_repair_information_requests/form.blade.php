<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label" ng-class="{'required-label' : !show}">Số phiếu xử lý</label>
                            <div class="form-control" placeholder="Số phiếu xử lý" disabled>
                                <a href="/admin/customer-care/warranty_repair_handle_requests/<% form.warranty_repair_handle_request_id %>/show" target="_blank"><% form.warranty_repair_handle_request_code %></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người yêu cầu</label>
                            <div class="form-control" placeholder="Người yêu cầu" disabled>
                                <% form.requester %>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng yêu cầu</label>
                            <div class="form-control" placeholder="Phòng yêu cầu" disabled>
                                <% form.department_requester %>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày nhận phiếu xử lý</label>
                            <div class="form-control" placeholder="Ngày nhận phiếu xử lý" disabled>
                                <% form.handle_received_time | toDate | date:'dd/MM/yyyy' %>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label" ng-class="{'required-label' : !show}">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    ng-value="form.customer_code + ' - ' + form.customer_name" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label" ng-class="{'required-label' : !show}">Người liên hệ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                       ng-value="form.customer_contact_name" disabled>
                                <span class="input-group-btn">
                            </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['customer_contact_name']">
                                <strong><% errors['customer_contact_name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <input class="form-control" type="text"
                                   ng-value="form.customer_contact_phones" disabled>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label" ng-class="{'required-label' : !show}">Địa chỉ sửa chữa</label>
                            <input class="form-control" type="text"
                                   ng-value="form.delivery_place" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại khách</label>
                            <input class="form-control" type="text"
                                   ng-value="form.customer_type_name" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text"
                                   ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                   ng-if="hasErr && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>A - BẢO HÀNH THIẾT BỊ</h4>
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form, 'warranty')">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th class="space-normal">Nội dung công việc</th>
                            <th class="space-normal">ĐVT</th>
                            <th class="space-normal">Số lượng</th>
                            <th class="space-normal" ng-if="!show">Giá vốn</th>
                            <th class="space-normal">Đơn giá bán</th>
                            <th class="space-normal">Thành tiền</th>
                            <th class="space-normal">Chi phí được bảo hành <span class="text-danger">(*)</span></th>
                            <th class="space-normal">Khách hàng phải trả</th>
                            <th class="td-width-150">Loại công việc <span class="text-danger">(*)</span></th>
                            <th class="space-normal">Thời gian có vật tư (ngày)</th>
                            <th>Ghi chú</th>
                            <th>Tồn dự kiến</th>
                            <th>Đang giữ</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat-start="product_repair in form.product_warrantys track by $index">
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                            <td class="v-align-middle" colspan="<% !show ? '6' : '5' %>">
                                <span class="text-bold" ng-if="! product_repair.product_no_sale_name">
                                    <% product_repair.product_name %> - <% product_repair.model_name %> - <% product_repair.product.code %>
                                </span>

                                <span class="text-bold" ng-if="product_repair.product_no_sale_name">
                                    <% product_repair.product_no_sale_name %>
                                </span>

                                <br><span ng-if="product_repair.product_no_sale_name">Thiết bị tương đương: <% product_repair.product_name %></span>
                                <br><span>Thiết bị: <% product_repair.type_text %></span>
                                <br><span>Lỗi thiết bị: <% product_repair.device_error_name %></span>
                            </td>
                            <td class="v-align-middle" colspan="2">
                                <span class="text-bold">Serial: <% product_repair.serial %></span>
                                <br><span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                            </td>
                            <td class="v-align-middle td-width-150">
                                <select class="form-control select2-dynamic" ng-model="product_repair.type_do" ng-change="changeWarrantyToRepair($index)" ng-disabled="show">
                                    <option value="repair" ng-selected="product_repair.type_do == 'repair'">Sửa chữa</option>
                                    <option value="warranty" ng-selected="product_repair.type_do == 'warranty'">Bảo hành</option>
                                </select>
                            </td>
                            <td></td>
                            <td></td>
                            <td class="v-align-middle text-center"><% product_repair.in_stock || '-' %></td>
                            <td class="v-align-middle text-center"><% product_repair.prepick_qty || '-' %></td>
                        </tr>
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.1</td>
                            <td class="text-left v-align-middle text-bold">
                                <b>Công</b>
                            </td>
                            <td></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_repair.engineering_work_qty" disabled>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + $index + '.engineering_work_qty']">
                                    <strong><% errors['product_warrantys.' + $index + '.engineering_work_qty'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle" ng-if="!show"><% product_repair.engineering_work | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.sell_engineering_work | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.total_sell_engineering_work | number %></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control" ng-model="product_repair.discount_cost">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + $index + '.discount_cost']">
                                    <strong><% errors['product_warrantys.' + $index + '.discount_cost'][0] %></strong>
                                </span>
                            <td class="text-right v-align-middle"><% product_repair.total_cost | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control" ng-model="product_repair.note">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + $index + '.note']">
                                    <strong><% errors['product_warrantys.' + $index + '.note'][0] %></strong>
                                </span>
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        {{-- Dich vu --}}
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                            <td class="v-align-middle text-bold">Danh sách dịch vụ
                                <span ng-if="!show" ng-click="product_repair.chooseServices()" class="text-primary cursor-pointer f-14"><i class="fa fa-plus"></i></span>
                            </td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_discount | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost_after_discount | number %></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr ng-repeat="service in product_repair.choose_services track by $index">
                            <td class="text-center v-align-middle"><% parent.$index + 1 %>.2.<% $index + 1 %></td>
                            <td class="v-align-middle">
                                <div class="d-flex align-items-center">
                                    <span><% service.cost_name %></span>
                                    {{-- <input ng-if="service.type == 2" type="text" class="form-control" ng-model="service.cost_name" /> --}}
                                    <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="product_repair.removeService($index)"><i class="fa fa-remove"></i></span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.cost_name']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.cost_name'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.quantity" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_services.' + $index +'.quantity']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_services.' + $index +'.quantity'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle" ng-if="!show"><% service.price | number %></td>
                            <td class="text-right v-align-middle"><% service.sell_price | number %></td>
                            <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control" ng-model="service.discount_cost" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + $index + '.discount_cost']">
                                    <strong><% errors['product_warrantys.' + $index + '.discount_cost'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle"><% service.total_cost | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.time_to_has" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_services.' + $index +'.time_to_has']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_services.' + $index +'.time_to_has'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_services.' + $index +'.note']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_services.' + $index +'.note'][0] %></strong>
                                </span>
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        {{-- Vat tu --}}
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                            <td class="v-align-middle text-bold">Danh sách vật tư
                                <span ng-if="!show" ng-click="form.type_add_product='wr_product';setObjectCurrent(product_repair);searchProduct({price_type: 1}, {has_product_id: product_repair.product_id})" class="text-primary cursor-pointer f-14"><i class="fa fa-plus"></i></span>
                            </td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_discount | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost_after_discount | number %></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr ng-repeat="product_item in product_repair.choose_product_items track by $index">
                            <td class="text-center v-align-middle"><% parent.$index + 1 %>.3.<% $index + 1 %></td>
                            <td class="v-align-middle">
                                <% product_item.product_name %>
                                <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="product_repair.removeProduct($index)"><i class="fa fa-remove"></i></span>
                            </td>
                            <td class="v-align-middle">
                                <select ng-if="!show" class="form-control" ng-model="product_item.unit_id" ng-change="product_item.changeUnit()">
                                    <option value="" >Chọn đơn vị</option>
                                    <option value="<% u.unit_id %>" ng-repeat="u in product_item.units" ng-selected="u.unit_id == product_item.unit_id">
                                        <% u.name %>
                                    </option>
                                </select>
                                <span ng-if="show"><% product_item.unit_name %></span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.quantity" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.quantity']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.quantity'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle" ng-if="!show"><% product_item.price | number %></td>
                            <td class="text-right v-align-middle"><% product_item.sell_price | number %></td>
                            <td class="text-right v-align-middle"><% product_item.total_sell_price | number %></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control" ng-model="product_item.discount_cost" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index + '.discount_cost']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index + '.discount_cost'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle"><% product_item.total_cost | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.time_to_has" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.note']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.note'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle"><% product_item.in_stock || '-' %></td>
                            <td class="text-center v-align-middle"><% product_item.prepick_qty || '-' %></td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>B - DỊCH VỤ KIỂM TRA, SỬA CHỮA, BẢO DƯỠNG</h4>

                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form, 'repair')">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-header d-flex align-items-center">
                <h4>I -  Dịch vụ kiểm tra, sửa chữa</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="space-normal">Nội dung công việc</th>
                            <th class="space-normal td-width-125">ĐVT</th>
                            <th class="space-normal">Số lượng</th>
                            <th class="space-normal" ng-if="!show">Giá vốn</th>
                            <th class="space-normal">Đơn giá bán</th>
                            <th class="space-normal">Thành tiền</th>
                            <th class="space-normal">Chiết khấu</th>
                            <th class="space-normal">Thành tiền sau chiết khấu</th>
                            <th class="td-width-150">Loại công việc <span class="text-danger">(*)</span></th>
                            <th class="space-normal">Thời gian có vật tư (ngày)</th>
                            <th class="space-normal">Ghi chú</th>
                            <th>Tồn dự kiến</th>
                            <th>Đang giữ</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat-start="product_repair in form.product_repairs track by $index">
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                            <td class="v-align-middle" colspan="<% !show ? '6' : '5' %>">
                                <span class="text-bold" ng-if="! product_repair.product_no_sale_name">
                                    <% product_repair.product_name %> - <% product_repair.model_name %> - <% product_repair.product.code %>
                                </span>

                                <span class="text-bold" ng-if="product_repair.product_no_sale_name">
                                    <% product_repair.product_no_sale_name %>
                                </span>
                                <br><span ng-if="product_repair.product_no_sale_name">Thiết bị tương đương: <% product_repair.product_name %></span>
                                <br><span>Thiết bị: <% product_repair.type_text %></span>
                                <br><span>Lỗi thiết bị: <% product_repair.device_error_name %></span>
                            </td>
                            <td class="v-align-middle" colspan="2">
                                <span class="text-bold">Serial: <% product_repair.serial %></span>
                                <br><span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                            </td>
                            <td class="v-align-middle td-width-150">
                                {{-- <span ng-if="product_repair.type_undefine">Đi kiểm tra thực tế</span> --}}
                                <select class="form-control select2-dynamic" ng-model="product_repair.type_do" ng-change="changeRepairToWarranty($index)" ng-disabled="show">
                                    <option value="repair" ng-selected="product_repair.type_do == 'repair'">Sửa chữa</option>
                                    <option value="warranty" ng-selected="product_repair.type_do == 'warranty'">Bảo hành</option>
                                </select>
                            </td>
                            <td></td>
                            <td></td>
                            <td class="v-align-middle text-center"><% product_repair.in_stock || '-' %></td>
                            <td class="v-align-middle text-center"><% product_repair.prepick_qty || '-' %></td>
                        </tr>
                        <tr>
                            <td class="v-align-middle text-bold"><% $index + 1 %>.1</td>
                            <td class="text-left v-align-middle text-bold">
                                <b ng-if="product_repair.type_undefine">Công kiểm tra</b>
                                <b ng-if="!product_repair.type_undefine">Công</b>
                            </td>
                            <td></td>
                            <td class="v-align-middle" >
                                <input class="form-control" ng-model="product_repair.engineering_work_qty" disabled>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + $index + '.engineering_work_qty']">
                                    <strong><% errors['product_repairs.' + $index + '.engineering_work_qty'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle" ng-if="!show"><% product_repair.engineering_work | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.sell_engineering_work | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.total_sell_engineering_work | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.tp_discount | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.total_cost_after_discount | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control" ng-model="product_repair.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + $index + '.note']">
                                    <strong><% errors['product_repairs.' + $index + '.note'][0] %></strong>
                                </span>
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        {{-- Dich vu --}}
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                            <td class="v-align-middle text-bold">Danh sách dịch vụ
                                <span ng-if="!show" ng-click="product_repair.chooseServices()" class="text-primary cursor-pointer f-14"><i class="fa fa-plus"></i></span>
                            </td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_discount | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost_after_discount | number %></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr ng-repeat="service in product_repair.choose_services track by $index">
                            <td class="text-center v-align-middle"><% parent.$index + 1 %>.2.<% $index + 1 %></td>
                            <td class="v-align-middle">
                                <div class="d-flex align-items-center">
                                    <span><% service.cost_name %></span>
                                    {{-- <input ng-if="service.type == 2" type="text" class="form-control" ng-model="service.cost_name" /> --}}
                                    <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="product_repair.removeService($index)"><i class="fa fa-remove"></i></span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.cost_name']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.cost_name'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.quantity" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + parent.$index + '.choose_services.' + $index +'.quantity']">
                                    <strong><% errors['product_repairs.' + parent.$index + '.choose_services.' + $index +'.quantity'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle" ng-if="!show"><% service.price | number %></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control text-right" ng-model="service.sell_price" ng-disabled="show">
                            </td>

                            <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>

                            <td class="text-right v-align-middle"><% service.tp_discount | number %></td>
                            <td class="text-right v-align-middle"><% service.total_cost_after_discount | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.time_to_has" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + parent.$index + '.choose_services.' + $index +'.time_to_has']">
                                    <strong><% errors['product_repairs.' + parent.$index + '.choose_services.' + $index +'.time_to_has'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + parent.$index + '.choose_services.' + $index +'.note']">
                                    <strong><% errors['product_repairs.' + parent.$index + '.choose_services.' + $index +'.note'][0] %></strong>
                                </span>
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        {{-- Vat tu --}}
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                            <td class="v-align-middle text-bold">Danh sách vật tư
                                <span ng-if="!show" ng-click="form.type_add_product='wr_product';setObjectCurrent(product_repair);searchProduct({price_type: 1}, {has_product_id: product_repair.product_id})" class="text-primary cursor-pointer f-14">
                                    <i class="fa fa-plus"></i></span>
                            </td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold" ng-if="!show"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_discount | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost_after_discount | number %></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr ng-repeat="product_item in product_repair.choose_product_items track by $index">
                            <td class="text-center v-align-middle"><% parent.$index + 1 %>.3.<% $index + 1 %></td>
                            <td class="v-align-middle">
                                <% product_item.product_name %>
                                <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="product_repair.removeProduct($index)"><i class="fa fa-remove"></i></span>
                            </td>
                            <td class="v-align-middle td-width-125">
                                <select ng-if="!show" class="form-control" ng-model="product_item.unit_id" ng-change="product_item.changeUnit()">
                                    <option value="" >Chọn đơn vị</option>
                                    <option value="<% u.unit_id %>" ng-repeat="u in product_item.units" ng-selected="u.unit_id == product_item.unit_id">
                                        <% u.name %>
                                    </option>
                                </select>
                                <span ng-if="show"><% product_item.unit_name %></span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.quantity" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.quantity']">
                                    <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.quantity'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle" ng-if="!show"><% product_item.price | number %></td>
                            <td class="text-right v-align-middle"><% product_item.sell_price | number %></td>
                            <td class="text-right v-align-middle"><% product_item.total_sell_price | number %></td>
                            <td class="text-right v-align-middle"><% product_item.tp_discount | number %></td>
                            <td class="text-right v-align-middle"><% product_item.total_cost_after_discount | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.time_to_has" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has']">
                                    <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.note']">
                                    <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.note'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle"><% product_item.in_stock || '-' %></td>
                            <td class="text-center v-align-middle"><% product_item.prepick_qty || '-' %></td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-header d-flex align-items-center justify-content-between">
                <h4>II - Danh mục thiết bị cần bảo dưỡng</h4>
                <button type="button" class="btn btn-info" ng-if="!show" ng-click="addCustomerExtendProduct()"><i class="fa fa-plus"></i> Thêm mới</button>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="td-width-350">Loại dịch vụ</th>
                            <th class="space-normal">ĐVT</th>
                            <th class="space-normal">Số lượng</th>
                            <th class="space-normal">Đơn giá bán</th>
                            <th class="space-normal">Thành tiền</th>
                            <th class="space-normal">Chiết khấu</th>
                            <th class="space-normal">Thành tiền sau chiết khấu</th>
                            <th class="space-normal">Ghi chú</th>
                            <th>Tồn dự kiến</th>
                            <th>Đang giữ</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product_extend in form.extend_products track by $index">
                                <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                <td class="v-align-middle" colspan="5">
                                    <span class="text-bold">
                                        <% product_extend.product_name %> - <% product_extend.model_name || product_extend.product.model.name %> - <% product_extend.product_code || product_extend.product.code %>
                                    </span>
                                    <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="removeExtendProduct($index)"><i class="fa fa-remove"></i></span>
                                    <br><span>Thiết bị: <% type_text(product_extend.type) %></span>
                                </td>
                                <td class="v-align-middle" colspan="3">
                                    <div class="d-flex justify-content-between">
                                        <label>Serial</label>
                                        <a href="javascript:void(0);" ng-click="inputSerial($index)" ng-if="product_extend.serials.length && product_extend.qty > product_extend.serials.length && !product_extend.add_serial && !show" >Nhập serial tạm</a>
                                        <a href="javascript:void(0);" ng-click="chooseSerial($index)" ng-if="product_extend.serials.length && product_extend.qty > product_extend.serials.length && product_extend.add_serial && !show">Chọn serial</a>
                                    </div>

                                    {{-- nếu thiết bị chưa có serials nào - hiện input nhập--}}
                                    <input class="form-control" type="text" ng-model="product_extend.serial" ng-if="! product_extend.serials.length" ng-disabled='show'>
                                    {{-- nếu thiết bị có serials và qty = số lượng serial chỉ cho select--}}
                                    <select class="form-control" ng-select2 ng-model="product_extend.serial_id" ng-if="product_extend.serials.length && product_extend.qty == product_extend.serials.length" ng-disabled='show' ng-change="product_extend.changeSerial()">
                                        <option value="">Chọn serial</option>
                                        <option ng-value="s.id" ng-repeat="s in product_extend.serials" ng-selected="s.id == product_extend.serial_id">
                                            <% s.serial %>
                                        </option>
                                    </select>
                                    {{-- nếu thiết bị có serials và qty > số lượng serial chỉ cho select + tự nhập --}}
                                    <select class="form-control" ng-select2 ng-model="product_extend.serial_id" ng-disabled='show'
                                            ng-if="product_extend.serials.length && product_extend.qty > product_extend.serials.length && !product_extend.add_serial" ng-change="product_extend.changeSerial()">
                                        <option value="">Chọn serial</option>
                                        <option ng-value="s.id" ng-repeat="s in product_extend.serials" ng-selected="s.id == product_extend.serial_id">
                                            <% s.serial %>
                                        </option>
                                    </select>
                                    <input class="form-control" type="text" ng-model="product_extend.serial" ng-if="product_extend.serials.length && product_extend.qty > product_extend.serials.length && product_extend.add_serial" ng-disabled='show'>

                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['extend_products.' + $index + '.serial_id']">
                                                    <strong><% errors['extend_products.' + $index + '.serial_id'][0] %></strong>
                                    </span>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['extend_products.' + $index + '.serial']">
                                                    <strong><% errors['extend_products.' + $index + '.serial'][0] %></strong>
                                    </span>
                                    <br>
                                    <span>Số BBBGNT hoặc BBXNCV: <% product_extend.handover_acceptance_record_code %></span>
                                </td>
                                <td class="text-center v-align-middle"><% product_extend.in_stock || '-' %></td>
                                <td class="text-center v-align-middle"><% product_extend.prepick_qty || '-' %></td>
                            </tr>
                            <tr ng-repeat-start="service in product_extend.services">
                                <td class="text-center v-align-middle"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <% service.service_name %> (<% service.level_name %>)
                                    <button ng-if="!show" type="button" class="btn btn-link btn-mini d-block" ng-click="form.type_add_product='extend_product';setCurrentItem($parent.$parent.$index, $index);searchProduct({price_type: 1}, {is_service_quotation: true})">
                                        <i class="fa fa-plus"></i> Thêm vật tư
                                    </button>
                                </td>
                                <td class="v-align-middle">Gói</td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control" ng-model="service.quantity" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['extend_products.' + parent.$index + '.services.' + $index +'.quantity']">
                                        <strong><% errors['extend_products.' + parent.$index + '.services.' + $index +'.quantity'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-right v-align-middle"><% service.price | number %></td>
                                <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>
                                <td class="text-right v-align-middle"><% service.tp_discount | number %></td>
                                <td class="text-right v-align-middle"><% service.total_price | number %></td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control" ng-model="service.note" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['extend_products.' + parent.$index + '.services.' + $index +'.note']">
                                        <strong><% errors['extend_products.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                                    </span>
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr ng-repeat="product in service.products">
                                <td class="text-center v-align-middle"><% $parent.$parent.$index + 1 %>.<% $parent.$index + 1 %>.<% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <% product.product_name %> <br>
                                    Model: <% product.model.name || product.model_name %> <br>
                                    Mã hàng: <% product.code || product.product_code %> <br>
                                    <i ng-if="!show" class="fa fa-times text-danger cursor-pointer" ng-click="service.removeProduct($index)"></i>
                                </td>
                                <td class="v-align-middle td-width-125">
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-disabled="show">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="product.qty" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index + '.qty']">
                                        <strong><% errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-right no-wrap v-align-middle">
                                    <div><% product.price | number %></div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="product.warning_price_date">
                                        <strong>Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
                                    </span>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-right v-align-middle">
                                    <% product.total_price_origin | number %>
                                </td>
                                <td class="text-right no-wrap v-align-middle">
                                    <div><% product.discount | number %></div>
                                </td>
                                <td class="text-right v-align-middle">
                                    <% product.total_price | number %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index + '.total_price'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control" ng-model="product.note" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index +'.note']">
                                        <strong><% errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index +'.note'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle"><% product.in_stock || '-' %></td>
                                <td class="text-center v-align-middle"><% product.prepick_qty || '-' %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>C - CHI PHÍ KHÁC</h4>
            </div>
            <div class="card-header d-flex align-items-center">
                <h4>I. Các khoản chi phí liên quan</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" class="space-normal">STT</th>
                                <th rowspan="2" class="td-width-300">Tên chi phí <span class="text-danger">(*)</span></th>
                                <th rowspan="2">Giá trị <span class="text-danger">(*)</span></th>
                                <th colspan="3" class="space-normal" ng-if="form.product_warrantys.length">Chi phí cho bảo hành</th>
                                <th rowspan="2" class="space-normal">Chi phí cho SC - BD </th>
                                <th rowspan="2" class="space-normal">Khách hàng phải trả</th>
                                <th rowspan="2" class="space-normal">Ghi chú</th>
                            </tr>
                            <tr ng-if="form.product_warrantys.length">
                                <th class="space-normal">Cho bảo hành</th>
                                <th class="space-normal">Miễn phí</th>
                                <th class="space-normal">Trả phí</th>
                            </tr>
                            </thead>
                            <tbody >
                                <tr ng-repeat="cost in form.otherCosts">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="v-align-middle"><% cost.cost_name %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" ng-model="cost.price" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.price']">
                                            <strong><% errors['costs.' + $index +'.price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.warranty_price">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.warranty_price']">
                                            <strong><% errors['costs.' + $index +'.warranty_price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.free_price" >
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.free_price']">
                                            <strong><% errors['costs.' + $index +'.free_price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle text-right" ng-if="form.product_warrantys.length">
                                        <% cost.not_free_price | number %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% cost.repair_price | number %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% cost.total_price | number %>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" ng-model="cost.note">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.note']">
                                            <strong><% errors['costs.' + $index +'.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="v-align-middle" colspan="2">Tổng cộng</td>
                                    <td class="v-align-middle text-right"><% form.summary_cost.other_cost.value | number:0 %></td>
                                    <td class="v-align-middle text-right" ng-if="form.product_warrantys.length"><% form.summary_cost.other_cost.warranty_price | number:0 %></td>
                                    <td class="v-align-middle text-right" ng-if="form.product_warrantys.length"><% form.summary_cost.other_cost.warranty_discount | number:0 %></td>
                                    <td class="v-align-middle text-right" ng-if="form.product_warrantys.length"><% form.summary_cost.other_cost.warranty_payed | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.summary_cost.other_cost.repair_price | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.summary_cost.other_cost.payed | number:0 %></td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="card-header d-flex align-items-center">
                <h4>II. Chi phí vận chuyển thiết bị, vật tư</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" class="space-normal">STT</th>
                                <th rowspan="2" class="td-width-300">Tên chi phí <span class="text-danger">(*)</span></th>
                                <th rowspan="2">Giá trị <span class="text-danger">(*)</span></th>
                                <th colspan="3" class="space-normal" ng-if="form.product_warrantys.length">Chi phí cho bảo hành</th>
                                <th rowspan="2" class="space-normal">Chi phí cho SC - BD </th>
                                <th rowspan="2" class="space-normal">Khách hàng phải trả</th>
                                <th rowspan="2" class="space-normal">Ghi chú</th>
                            </tr>
                            <tr ng-if="form.product_warrantys.length">
                                <th class="space-normal">Cho bảo hành</th>
                                <th class="space-normal">Miễn phí</th>
                                <th class="space-normal">Trả phí</th>
                            </tr>
                            </thead>
                            <tbody >
                                <tr ng-repeat="cost in form.delivery_costs">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="v-align-middle"><% cost.cost_name %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" ng-model="cost.price" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.price']">
                                            <strong><% errors['costs.' + $index +'.price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.warranty_price">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.warranty_price']">
                                            <strong><% errors['costs.' + $index +'.warranty_price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.free_price">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.free_price']">
                                            <strong><% errors['costs.' + $index +'.free_price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle text-right" ng-if="form.product_warrantys.length">
                                        <% cost.not_free_price | number %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% cost.repair_price | number %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% cost.total_price | number %>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" ng-model="cost.note" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index +'.note']">
                                            <strong><% errors['costs.' + $index +'.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>D - TỔNG HỢP BÁO GIÁ</h4>
            </div>
            <div class="card-header d-flex align-items-center">
                <h4>I. Bảo hành</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="td-width-300">Hạng mục chi phí</th>
                                <th class="space-normal">Thành tiền</th>
                                <th class="space-normal">Chi phí được bảo hành</th>
                                <th class="space-normal">Khách hàng phải trả </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">1</td>
                                    <td class="v-align-middle">Tổng chi phí bảo hành</td>
                                    <td class="v-align-middle text-right"><% form.warranty.total_cost.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total_cost.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total_cost.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">1.1</td>
                                    <td class="v-align-middle">Công kiểm tra sửa chữa</td>
                                    <td class="v-align-middle text-right"><% form.warranty.work.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.work.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.work.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">1.2</td>
                                    <td class="v-align-middle">Chi phí dịch vụ</td>
                                    <td class="v-align-middle text-right"><% form.warranty.service.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.service.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.service.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">1.3</td>
                                    <td class="v-align-middle">Chi phí vật tư</td>
                                    <td class="v-align-middle text-right"><% form.warranty.item.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.item.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.item.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">2</td>
                                    <td class="v-align-middle">Các khoản chi phí liên quan</td>
                                    <td class="v-align-middle text-right"><% form.warranty.other_cost.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.other_cost.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.other_cost.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">3</td>
                                    <td class="v-align-middle">Chi phí vận chuyển</td>
                                    <td class="v-align-middle text-right"><% form.warranty.delivery_cost.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.delivery_cost.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.delivery_cost.amount_after_discount | number:0 %></td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="card-header d-flex align-items-center">
                <h4>II. Sửa chữa - Bảo dưỡng</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="td-width-300">Hạng mục chi phí</th>
                                <th class="space-normal">Thành tiền</th>
                                <th class="space-normal">Giảm giá</th>
                                <th class="space-normal">Phải thanh toán</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">1</td>
                                    <td class="v-align-middle">Tổng chi phí sửa chữa</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">1.1</td>
                                    <td class="v-align-middle">Công kiểm tra sửa chữa</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.work.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.work.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.work.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">1.2</td>
                                    <td class="v-align-middle">Chi phí dịch vụ</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.service.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.service.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.service.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">1.3</td>
                                    <td class="v-align-middle">Chi phí vật tư</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.item.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.item.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.repair.item.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">2</td>
                                    <td class="v-align-middle"><b>Tổng chi phí bảo dưỡng</b></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">2.1</td>
                                    <td class="v-align-middle">Công bảo dưỡng</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.work.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.work.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.work.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">2.2</td>
                                    <td class="v-align-middle">Chi phí vật tư</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.item.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.item.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.maintain.item.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">3</td>
                                    <td class="v-align-middle">Các khoản chi phí liên quan</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.other_cost.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.other_cost.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.other_cost.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle">4</td>
                                    <td class="v-align-middle">Chi phí vận chuyển</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.delivery_cost.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.delivery_cost.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.delivery_cost.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle"></td>
                                    <td class="v-align-middle">Tổng cộng</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.amount_after_discount | number:0 %></td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="card-header d-flex align-items-center">
                <h4>III. Tổng hợp báo giá</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="td-width-300">Hạng mục công việc</th>
                                <th class="space-normal">Thành tiền</th>
                                <th class="space-normal">Giảm giá</th>
                                <th class="space-normal">Phải thanh toán</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center v-align-middle">1</td>
                                    <td class="v-align-middle">Bảo hành</td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">2</td>
                                    <td class="v-align-middle">Sửa chữa bảo dưỡng</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle"></td>
                                    <td class="v-align-middle"><b>Tổng cộng</b></td>
                                    <td class="v-align-middle text-right"><% (form.warranty.total.amount + form.repair_maintain.total.amount) | number:0 %></td>
                                    <td class="v-align-middle text-right"><% (form.warranty.total.discount + form.repair_maintain.total.discount) | number:0 %></td>
                                    <td class="v-align-middle text-right"><% (form.warranty.total.amount_after_discount + form.repair_maintain.total.amount_after_discount) | number:0 %></td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Điều khoản báo giá</h4>
                <div style="width:250px" class="ml-2">
                    <select class="form-control select2" ng-model="form.quotation_term" ng-change="changeFooter()" ng-disabled="show">
                        <option ng-value="''">Chọn mẫu điều khoản báo giá</option>
                        <option ng-repeat="quotation_term in quotation_terms" ng-selected="form.quotation_term == quotation_term.id"
                                ng-value="quotation_term.id">
                            <% quotation_term.title %>
                        </option>
                    </select>
                </div>
                <div class="card-header-right">
                    <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                </div>
            </div>
            <div class="card-block" id="footer">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="10"
                              ng-model="form.footer" ck-editor ng-disabled="show">
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.footer">
                        <strong><% errors.footer[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @if (isset($object) && $object->canCreateQuotation())
        <div class="card" ng-if="show">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" rows="3" ng-model="form.approve_comment"></textarea>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approve_comment">
                    <strong><% errors.approve_comment[0] %></strong>
                </span>
            </div>
        </div>
        @else
        <div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" rows="3" ng-model="form.approve_comment" disabled></textarea>
                </div>
            </div>
        </div>
        @endif
    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-primary btn-cons" ng-click="submitData(1)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi duyệt
            </button>
            @if (isset($object) && $object->canCreateQuotation())
            <button ng-if="show" type="button" class="btn btn-success btn-cons" ng-click="unApprove()" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endif
            <a href="{{ route('warrantyRepairInformationRequest.index') }}?permission=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchProductQuotation')
@include('partials.modals.searchCustomer')
@include('partials.modals.searchContact')
@include('partials.modals.searchEmployee')
