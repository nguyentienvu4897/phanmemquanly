<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin khách hàng</h4>
                <div class="ml-auto" ng-if="show">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Số phiếu cung cấp thông tin</label>
                            <div class="form-control" ng-if="show">
                                <a href="/admin/customer-care/warranty_repair_information_requests/<% form.wr_information_id %>/show" target="_blank"><% form.wr_information_code %></a>
                            </div>
                            <div class="input-group mb-0" ng-if="!show">
                                <input type="text" class="form-control" placeholder="Số phiếu cung cấp thông tin"
                                        ng-model="form.wr_information_code" disabled >
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button" ng-click="wrInformationCode.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    value="<% form.customer_name ? form.customer_code + ' - ' + form.customer_name : '' %>" disabled>
                                <span class="input-group-btn" ng-if="!isShow">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()" ng-disabled="mode">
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
                            <label class="form-label required-label">Người liên hệ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                       ng-value="form.customer.contact.fullname || form.customer_contact_name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-if="!isShow"
                                        ng-disabled="form.customer.customer_type == 'Cá nhân'"
                                        ng-click="addCustomerContact(form.customer_id, form.customer)">
                                        <i class="fa fa-search"></i>
                                    </button>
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
                            <label class="form-label">SĐT</label>
                            <input class="form-control" type="text"
                                   ng-value="form.customer_contact_phones || form.customer.contact.phones" disabled>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ sửa chữa</label>
                            <div class="input-group mb-0" ng-if="!show">
                                <select ng-model="form.delivery_place_id" class="select2 form-control" ng-disabled="show || !form.customer || !form.customer.id" ng-change="form.chooseDeliveryPlace(form.delivery_place_id)">
                                    <option value="">Địa chỉ sửa chữa...</option>
                                    <option ng-repeat="place in form.customer.delivery_places" ng-value="place.id" ng-selected="place.id == form.delivery_place_id"><% place.address %></option>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-white" type="button" ng-disabled="show || !form.customer || !form.customer.id" ng-click="createDeliveryPlaceModal(form.customer, form);">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>

                            <input type="text" class="form-control" ng-if="show" placeholder="Địa chỉ sửa chữa..."
                                ng-disabled="show || !form.customer || !form.customer.id"
                                ng-value="form.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>

                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['delivery_place'] || errors['delivery_place_id']">
                                <strong><% errors['delivery_place'][0] || errors['delivery_place_id'][0] %></strong>
                            </span>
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
                                   ng-model="form.note" ng-disabled="show">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hiệu lực báo giá</label>
                            <input class="form-control" type="text"
                                   ng-model="form.date_of_entering">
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
    <div class="col-md-12">
        {{-- <div class="card">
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
                            <th class="space-normal">STT</th>
                            <th class="space-normal">Nội dung công việc</th>
                            <th class="space-normal">ĐVT</th>
                            <th class="space-normal">Số lượng</th>
                            <th class="space-normal">Đơn giá bán</th>
                            <th class="space-normal">Thành tiền</th>
                            <th class="space-normal">Chi phí được bảo hành <span class="text-danger">(*)</span></th>
                            <th class="space-normal">Khách hàng phải trả</th>
                            <th class="space-normal">Loại công việc <span class="text-danger">(*)</span></th>
                            <th class="space-normal">Thời gian có vật tư (ngày)</th>
                            <th class="space-normal">Ghi chú</th>
                            <th>Tồn dự kiến</th>
                            <th>Đang giữ</th>
                        </tr>
                        </thead>
                        <tbody >
                        <tr ng-repeat-start="product_repair in form.product_warrantys track by $index">
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                            <td class="v-align-middle" colspan="5">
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
                                <label>Serial</label>
                                <input class="form-control" type="text" ng-model="product_repair.serial" ng-if="! product_repair.serials.length" ng-disabled='isShow'>
                                <select class="form-control" ng-select2 ng-model="product_repair.serial_id" ng-if="product_repair.serials.length && product_repair.qty == product_repair.serials.length" ng-disabled='isShow' ng-change="product_repair.changeSerial()">
                                    <option value="">Chọn serial</option>
                                    <option ng-value="s.id" ng-repeat="s in product_repair.serials" ng-selected="s.id == product_repair.serial_id">
                                        <% s.serial %>
                                    </option>
                                </select>
                                <select class="form-control" ng-select2 ng-model="product_repair.serial_id" ng-disabled='isShow' ng-change="product_repair.changeSerial()"
                                        ng-if="product_repair.serials.length && product_repair.qty > product_repair.serials.length && !product_repair.add_serial">
                                    <option value="">Chọn serial</option>
                                    <option ng-value="s.id" ng-repeat="s in product_repair.serials" ng-selected="s.id == product_repair.serial_id">
                                        <% s.serial %>
                                    </option>
                                </select  >

                                <input class="form-control" type="text" ng-model="product_repair.serial" ng-if="product_repair.serials.length && product_repair.qty > product_repair.serials.length && product_repair.add_serial" ng-disabled='isShow'>

                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['product_warrantys.' + $index + '.serial_id']">
                                                    <strong><% errors['product_warrantys.' + $index + '.serial_id'][0] %></strong>
                                </span>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['product_warrantys.' + $index + '.serial']">
                                                    <strong><% errors['product_warrantys.' + $index + '.serial'][0] %></strong>
                                </span>

                                <br><br>
                                <span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                            </td>
                            <td class="v-align-middle" colspan="2" ng-if="show">
                                <span class="text-bold">Serial: <% product_repair.serial %></span>
                                <br><span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                            </td>
                            <td class="v-align-middle td-width-150" >
                                <select class="form-control select2-dynamic" ng-model="product_repair.type_do" ng-change="changeWarrantyToRepair($index)" disabled>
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
                            </td>
                            <td class="text-right v-align-middle"><% product_repair.sell_engineering_work | number %></td>
                            <td class="text-right v-align-middle"><% product_repair.total_sell_engineering_work | number %></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control text-right" ng-model="product_repair.discount_cost" ng-disabled="show">
                            </td>
                            <td class="text-right v-align-middle"><% product_repair.total_cost | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control" ng-model="product_repair.note" ng-disabled="show">
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                            <td class="v-align-middle text-bold">Danh sách dịch vụ
                                <span ng-if="!show" ng-click="product_repair.chooseServices()" class="text-primary cursor-pointer f-14"><i class="fa fa-plus"></i></span>
                            </td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_discount | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_service_after_discount | number %></td>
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
                                    <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="product_repair.removeService($index)"><i class="fa fa-remove"></i></span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.cost_name']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.cost_name'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.quantity" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.quantity']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.quantity'][0] %></strong>
                                </span>
                            </td>

                            <td class="text-right v-align-middle">
                                <span ng-if="service.type == 1"> <% service.sell_price %></span>
                                <input ng-if="service.type == 2" type="text" class="form-control text-right" ng-model="service.sell_price" />
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.sell_price']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.sell_price'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle">
                                <% service.total_sell_price | number %>
                            </td>
                            <td class="text-right v-align-middle">
                                <input class="form-control text-right" ng-model="service.discount_cost" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.discount_cost']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.discount_cost'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-right v-align-middle"><% service.total_cost | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.time_to_has" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.note" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.note']">
                                    <strong><% errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.note'][0] %></strong>
                                </span>
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                            <td class="v-align-middle text-bold">Danh sách vật tư
                                <span ng-if="!show" ng-click="form.type_add_product='wr_product';setObjectCurrent(product_repair);searchProduct({price_type: 1}, {has_product_id: product_repair.product_id})" class="text-primary cursor-pointer f-14"><i class="fa fa-plus"></i></span>
                            </td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-center v-align-middle text-bold"></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_discount | number %></td>
                            <td class="text-right v-align-middle text-bold"><% product_repair.total_product_after_discount | number %></td>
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
                            </td>
                            <td class="text-right v-align-middle"><% product_item.sell_price | number %></td>
                            <td class="text-right v-align-middle"><% product_item.total_sell_price | number %></td>
                            <td class="text-right v-align-middle">
                                <input class="form-control text-right" ng-model="product_item.discount_cost" ng-disabled="show">
                            </td>
                            <td class="text-right v-align-middle"><% product_item.total_cost | number %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.time_to_has" ng-disabled="show">
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.note" ng-disabled="show">
                            </td>
                            <td class="text-center v-align-middle"><% product_item.in_stock || '-' %></td>
                            <td class="text-center v-align-middle"><% product_item.prepick_qty || '-' %></td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        <tr ng-if="form.product_warrantys.length == 0">
                            <td colspan="13">Không có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> --}}

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>A - DỊCH VỤ KIỂM TRA, SỬA CHỮA, BẢO DƯỠNG</h4>
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form, 'repair')">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-header d-flex align-items-center" style="justify-content: space-between;">
                <h4>I -  Dịch vụ kiểm tra, sửa chữa</h4>
                <button type="button" class="btn btn-info" ng-if="!isShow" ng-click="addCustomerProduct()"><i class="fa fa-plus"></i> Thêm mới</button>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Nội dung công việc</th>
                        <th class="space-normal">ĐVT</th>
                        <th class="space-normal">Số lượng</th>
{{--                        <th class="space-normal">Giá vốn</th>--}}
                        <th class="space-normal">Đơn giá bán</th>
                        <th class="space-normal">Thành tiền</th>
                        <th class="space-normal">Chiết khấu</th>
                        <th class="space-normal">Thành tiền sau chiết khấu</th>
                        <th class="space-normal">Loại công việc <span class="text-danger">(*)</span></th>
                        <th class="space-normal">Thời gian có vật tư (ngày)</th>
                        <th class="space-normal">Ghi chú</th>
                        <th>Tồn dự kiến</th>
                        <th>Đang giữ</th>
                    </tr>
                    </thead>
                    <tbody >
                    <tr ng-repeat-start="product_repair in form.product_repairs track by $index">
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                        <td class="v-align-middle" colspan="5">
                            <span class="text-bold" ng-if="! product_repair.product_no_sale_name">
                                <% product_repair.product_name %> - <% product_repair.model_name %> - <% product_repair.product.code %>
                            </span>
                            <span class="text-bold" ng-if="product_repair.product_no_sale_name">
                                <% product_repair.product_no_sale_name %>
                            </span>

                            <br><span ng-if="product_repair.product_no_sale_name">Thiết bị tương đương: <% product_repair.product_name %></span>
                            <br><span>Thiết bị: <% product_repair.type_text %></span>
                            <br><span>Lỗi thiết bị: <% product_repair.device_error_name %></span>
                            <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="removeRepairProduct($index)"><i class="fa fa-remove"></i></span>
                        </td>
                        <td class="v-align-middle" colspan="2" ng-if="!show">
                            <div class="d-flex justify-content-between">
                                <label>Serial</label>
                                <a href="javascript:void(0);" ng-click="product_repair.add_serial = !product_repair.add_serial" ng-if="product_repair.serials.length && product_repair.qty > product_repair.serials.length && !product_repair.add_serial && !isShow && !check" >Nhập serial tạm</a>
                                <a href="javascript:void(0);" ng-click="product_repair.add_serial = !product_repair.add_serial" ng-if="product_repair.serials.length && product_repair.qty > product_repair.serials.length && product_repair.add_serial && !isShow && !check" >Chọn serial</a>

                            </div>
                            {{-- nếu thiết bị chưa có serials nào - hiện input nhập--}}
                            <input class="form-control" type="text" ng-model="product_repair.serial" ng-if="! product_repair.serials.length" ng-disabled='isShow && !check'>
                            {{-- nếu thiết bị có serials và qty = số lượng serial chỉ cho select--}}
                            <select class="form-control" ng-select2 ng-model="product_repair.serial_id" ng-if="product_repair.serials.length && product_repair.qty == product_repair.serials.length" ng-change="product_repair.changeSerial()"
                                    ng-disabled='isShow && !check'>
                                <option value="">Chọn serial</option>
                                <option ng-value="s.id" ng-repeat="s in product_repair.serials" ng-selected="s.id == product_repair.serial_id">
                                    <% s.serial %>
                                </option>
                            </select>
                            {{-- nếu thiết bị có serials và qty > số lượng serial chỉ cho select + tự nhập --}}
                            <select class="form-control" ng-select2 ng-model="product_repair.serial_id" ng-change="product_repair.changeSerial()"
                                    ng-disabled='isShow && !check'
                                    ng-if="product_repair.serials.length && product_repair.qty > product_repair.serials.length && !product_repair.add_serial">
                                <option value="">Chọn serial</option>
                                <option ng-value="s.id" ng-repeat="s in product_repair.serials" ng-selected="s.id == product_repair.serial_id">
                                    <% s.serial %>
                                </option>
                            </select>

                            <input class="form-control" type="text" ng-model="product_repair.serial" ng-if="product_repair.serials.length && product_repair.qty > product_repair.serials.length && product_repair.add_serial" ng-disabled='isShow'>

                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_repairs.' + $index + '.serial_id']">
                                            <strong><% errors['product_repairs.' + $index + '.serial_id'][0] %></strong>
                            </span>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_repairs.' + $index + '.serial']">
                                            <strong><% errors['product_repairs.' + $index + '.serial'][0] %></strong>
                            </span>

                            <br><br>
                            <span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                        </td>
                        <td class="v-align-middle" colspan="2" ng-if="show">
                            <span class="text-bold">Serial: <% product_repair.serial %></span>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                        </td>
                        <td class="v-align-middle td-width-150">
                            {{-- <span ng-if="product_repair.type_undefine">Đi kiểm tra thực tế</span> --}}
                            <select class="form-control select2-dynamic" ng-model="product_repair.type_do" ng-change="changeRepairToWarranty($index)" disabled>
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
                            <b ng-if="product_repair.type_undefine">Công kiểm tra</b>
                            <b ng-if="!product_repair.type_undefine">Công</b>
                        </td>
                        <td></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_repair.engineering_work_qty" disabled>
                        </td>
{{--                        <td class="text-right v-align-middle"><% product_repair.engineering_work | number %></td>--}}
                        <td class="text-right v-align-middle"><% product_repair.sell_engineering_work | number %></td>
                        <td class="text-right v-align-middle"><% product_repair.total_sell_engineering_work | number %></td>
                        <td class="text-right v-align-middle"><% product_repair.tp_discount | number %></td>
                        <td class="text-right v-align-middle"><% product_repair.total_cost_after_discount | number %></td>
                        <td class="text-right v-align-middle"></td>
                        <td class="text-right v-align-middle"></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control" ng-model="product_repair.note" ng-disabled="show">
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
{{--                        <td class="text-center v-align-middle text-bold"></td>--}}
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost | number %></td>
                        <td class="text-right v-align-middle text-bold"><% product_repair.total_service_discount | number %></td>
                        <td class="text-right v-align-middle text-bold"><% product_repair.total_service_after_discount | number %></td>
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
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.quantity" ng-disabled="show">
                        </td>
{{--                        <td class="text-right v-align-middle">--}}
{{--                            <span ng-if="service.type == 1"> <% service.price %></span>--}}
{{--                            <input ng-if="service.type == 2" type="text" class="form-control text-right" ng-model="service.price" />--}}
{{--                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.price']">--}}
{{--                                <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.price'][0] %></strong>--}}
{{--                            </span>--}}
{{--                        </td>--}}
                        <td class="text-right v-align-middle">
                            <span ng-if="service.type == 1"> <% service.sell_price %></span>
                            <input ng-if="service.type == 2" type="text" class="form-control text-right" ng-model="service.sell_price" />
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.sell_price']">
                                <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.sell_price'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>
                        <td class="text-right v-align-middle"><% service.tp_discount | number %></td>
                        <td class="text-right v-align-middle"><% service.total_cost_after_discount | number %></td>
                        <td class="text-right v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.time_to_has" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has']">
                                <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has']">
                                <strong><% errors['product_repairs.' + parent.$index + '.choose_product_items.' + $index +'.time_to_has'][0] %></strong>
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
{{--                        <td class="text-center v-align-middle text-bold"></td>--}}
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost | number %></td>
                        <td class="text-right v-align-middle text-bold"><% product_repair.total_product_discount | number %></td>
                        <td class="text-right v-align-middle text-bold"><% product_repair.total_product_after_discount | number %></td>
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
                        </td>
{{--                        <td class="text-right v-align-middle"><% product_item.price | number %></td>--}}
                        <td class="text-right v-align-middle"><% product_item.sell_price | number %></td>
                        <td class="text-right v-align-middle"><% product_item.total_sell_price | number %></td>
                        <td class="text-right v-align-middle"><% product_item.tp_discount | number %></td>
                        <td class="text-right v-align-middle"><% product_item.total_cost_after_discount | number %></td>
                        <td class="text-right v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_item.time_to_has" ng-disabled="show">
                        </td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_item.note" ng-disabled="show">
                        </td>
                        <td class="text-center v-align-middle"><% product_item.in_stock || '-' %></td>
                        <td class="text-center v-align-middle"><% product_item.prepick_qty || '-' %></td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    </tbody>
                </table>
            </div>

            <div class="card-header d-flex align-items-center justify-content-between">
                <h4>II - Danh mục thiết bị cần bảo dưỡng</h4>
                <button type="button" class="btn btn-info" ng-if="!show" ng-click="addCustomerExtendProduct()" ng-disable="!form.customer_id"><i class="fa fa-plus"></i> Thêm mới</button>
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
                            <tr ng-repeat-start="product in form.extend_products track by $index">
                                <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                <td class="v-align-middle" colspan="5">
                                    <span class="text-bold">
                                        <% product.product_name %> - <% product.product.model.name || product.model_name %> - <% product.product.code || product.product_code %>
                                    </span>
                                    <span ng-if="!show" class="text-danger cursor-pointer ml-1" ng-click="removeExtendProduct($index)"><i class="fa fa-remove"></i></span>
                                    <br><span>Thiết bị: <% product.type_text %></span>
                                </td>
                                <td class="v-align-middle" colspan="3" ng-if="!show">
                                    <div class="d-flex justify-content-between">
                                        <label>Serial</label>
                                        <a href="javascript:void(0);" ng-click="product.add_serial = !product.add_serial" ng-if="product.serials.length && product.qty > product.serials.length && !product.add_serial && !show && !check_" >Nhập serial tạm</a>
                                        <a href="javascript:void(0);" ng-click="product.add_serial = !product.add_serial" ng-if="product.serials.length && product.qty > product.serials.length && product.add_serial && !show && !check_">Chọn serial</a>
                                    </div>
                                    {{-- nếu thiết bị chưa có serials nào - hiện input nhập--}}
                                    <input class="form-control" type="text" ng-model="product.serial" ng-if="! product.serials.length" ng-disabled='show && !check_'>
                                    {{-- nếu thiết bị có serials và qty = số lượng serial chỉ cho select--}}
                                    <select class="form-control" ng-select2 ng-model="product.serial_id" ng-if="product.serials.length && product.qty == product.serials.length" ng-disabled='show && !check_' ng-change="product.changeSerial()">
                                        <option value="">Chọn serial</option>
                                        <option ng-value="s.id" ng-repeat="s in product.serials" ng-selected="s.id == product.serial_id">
                                            <% s.serial %>
                                        </option>
                                    </select>
                                    {{-- nếu thiết bị có serials và qty > số lượng serial chỉ cho select + tự nhập --}}
                                    <select class="form-control" ng-select2 ng-model="product.serial_id" ng-disabled='show && !check_'
                                            ng-if="product.serials.length && product.qty > product.serials.length && !product.add_serial" ng-change="product.changeSerial()">
                                        <option value="">Chọn serial</option>
                                        <option ng-value="s.id" ng-repeat="s in product.serials" ng-selected="s.id == product.serial_id">
                                            <% s.serial %>
                                        </option>
                                    </select>
                                    <input class="form-control" type="text" ng-model="product.serial" ng-if="product.serials.length && product.qty > product.serials.length && product.add_serial" ng-disabled='show && !check_' >
                                    {{-- <input class="form-control" type="text" ng-model="product.serial" ng-if="product.serials.length && product.qty < product.serials.length" ng-disabled='show && !check_' > --}}

                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['extend_products.' + $index + '.serial_id']">
                                                    <strong><% errors['extend_products.' + $index + '.serial_id'][0] %></strong>
                                    </span>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['extend_products.' + $index + '.serial']">
                                                    <strong><% errors['extend_products.' + $index + '.serial'][0] %></strong>
                                    </span>
                                    <br>
                                    <span>Số BBBGNT hoặc BBXNCV: <% product.handover_acceptance_record_code %></span>
                                </td>
                                <td class="v-align-middle" colspan="3" ng-if="show">
                                    <span class="text-bold">Serial: <% product.serial %></span>
                                    <br><span>Số BBBGNT hoặc BBXNCV: <% product.handover_acceptance_record_code %></span>
                                </td>
                                <td class="text-center v-align-middle"><% product.in_stock || '-' %></td>
                                <td class="text-center v-align-middle"><% product.prepick_qty || '-' %></td>
                            </tr>
                            <tr ng-repeat-start="service in product.services">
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
                                </td>
                                <td class="text-right v-align-middle"><% service.price | number %></td>
                                <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>
                                <td class="text-right v-align-middle"><% service.tp_discount | number %></td>
                                <td class="text-right v-align-middle"><% service.total_price | number %></td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control" ng-model="service.note" ng-disabled="show">
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr ng-repeat="product in service.products">
                                <td class="text-center v-align-middle"><% $parent.$parent.$index + 1 %>.<% $parent.$index + 1 %>.<% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <% product.product_name %> <br>
                                    Model: <% product.model_name %> <br>
                                    Mã hàng: <% product.product_code %> <br>
                                    <i ng-if="!show" class="fa fa-times text-danger cursor-pointer" ng-click="service.removeProduct($index)"></i>
                                </td>
                                <td class="v-align-middle">
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-disabled="show">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="product.qty" ng-disabled="show">
                                </td>
                                <td class="text-right no-wrap v-align-middle">
                                    <div><% product.price | number %></div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="product.warning_price_date">
                                        <strong>Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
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
                                </td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control" ng-model="product.note" ng-disabled="show">
                                </td>
                                <td class="text-center v-align-middle"><% product.in_stock || '-' %></td>
                                <td class="text-center v-align-middle"><% product.prepick_qty || '-' %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="form.extend_products.length == 0">
                                <td colspan="11">Không có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>C - LOẠI HÀNG HÓA</h4>
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form, 'merchandise')">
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
                                <th class="space-normal">STT</th>
                                <th class="td-width-150">Ảnh</th>
                                <th class="td-width-300">
                                    Tên dụng cụ, vật tư &nbsp;
                                    <span ng-if="!show" ng-click="form.type_add_product='merchandise';searchProduct({price_type: 1}, {is_service_quotation: false});" class="text-primary cursor-pointer f-14"><i class="fa fa-plus"></i></span>
                                </th>
                                <th class="space-normal">Mã hàng</th>
                                <th class="space-normal">Model </th>
                                <th class="space-normal">ĐVT</th>
                                <th class="space-normal">SL</th>
                                <th class="space-normal">Đơn giá</th>
                                <th class="space-normal">Thành tiền</th>
                                <th class="space-normal">Tồn dự kiến</th>
                                <th class="space-normal">Đang giữ</th>
                                <th></th>
                            </tr>

                            </thead>
                            <tbody >
                                <tr ng-repeat="product in form.merchandises track by $index">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="text-center v-align-middle">
                                        <span ng-bind-html="trustAsHtml(product.fancy_gallery)"></span>
                                    </td>
                                    <td class="v-align-middle">
                                        <b><% product.product_name %></b>
                                        <div><b>Thương hiệu:</b> <% product.brand_name %></div>
                                        <div><b>Xuất xứ:</b> <% product.origin_name %></div>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.product_code %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.model_name %>
                                    </td>
                                    <td class="v-align-middle">
                                        <select ng-if="!show" class="form-control" ng-model="product.unit_id" ng-change="product.changeUnit()">
                                            <option value="" >Chọn đơn vị</option>
                                            <option value="<% u.unit_id %>" ng-repeat="u in product.units" ng-selected="u.unit_id == product.unit_id">
                                                <% u.name %>
                                            </option>
                                        </select>
                                        <span ng-if="show"><% product.unit_name %></span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input type="text" class="form-control" ng-model="product.qty" ng-disabled="show" />
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['merchandises.' + $index + '.qty']">
                                            <strong><% errors['merchandises.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.price %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.amount | number %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.in_stock | number %>
                                    </td>
                                    <td class="v-align-middle">
                                        <% product.prepick_qty | number %>
                                    </td>
                                    <td class="v-align-middle">
                                        <span ng-if="!show" class="text-danger cursor-pointer" ng-click="removeMerchandise($index)"><i class="fa fa-remove"></i></span>
                                    </td>
                                </tr>
                                <tr class="text-bold">
                                    <td colspan="7" class="text-right v-align-middle">Tổng cộng</td>
                                    <td></td>
                                    <td class="text-right v-align-middle"><% form.sum_merchandise.amount | number:0 %></td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>D - CHI PHÍ KHÁC</h4>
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
                                <th rowspan="2" class="td-width-350">Tên chi phí <span class="text-danger">(*)</span></th>
                                <th rowspan="2" class="space-normal">Giá trị <span class="text-danger">(*)</span></th>
                                <th colspan="3" class="space-normal" ng-if="form.product_warrantys.length">Chi phí cho bảo hành</th>
                                <th rowspan="2" class="space-normal">Chi phí cho SC - BD </th>
                                <th rowspan="2" class="space-normal">Khách hàng phải trả</th>
                                <th rowspan="2" class="space-normal">Ghi chú</th>
                            </tr>
                            <tr ng-if="form.product_warrantys.length">
                                <th>Cho bảo hành</th>
                                <th>Miễn phí</th>
                                <th>Trả phí</th>
                            </tr>
                            </thead>
                            <tbody >
                                <tr ng-repeat="cost in form.otherCosts">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="v-align-middle"><% cost.cost_name %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" ng-model="cost.price" ng-disabled="show">
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.warranty_price">
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.free_price">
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
                                        <input class="form-control" ng-model="cost.note" ng-disabled="show">
                                    </td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle">Tổng cộng</td>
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
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.warranty_price">
                                    </td>
                                    <td class="v-align-middle" ng-if="form.product_warrantys.length">
                                        <input class="form-control text-right" ng-model="cost.free_price">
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
                <h4>E - TỔNG HỢP BÁO GIÁ</h4>
            </div>
            {{-- <div class="card-header d-flex align-items-center">
                <h4>I. Bảo hành</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" class="space-normal">STT</th>
                                <th rowspan="2" class="td-width-300">Hạng mục chi phí</th>
                                <th rowspan="2" class="space-normal">Thành tiền</th>
                                <th rowspan="2" class="space-normal">Chi phí được bảo hành</th>
                                <th rowspan="2" class="space-normal">Khách hàng phải trả </th>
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
                                <tr class="text-bold">
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle">Tổng cộng</td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.amount_after_discount | number:0 %></td>
                                </tr>
                            </tbody>
                        </thead>
                    </table>
                </div>
            </div> --}}

            <div class="card-header d-flex align-items-center">
                <h4>I. Sửa chữa - Bảo dưỡng</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" class="space-normal">STT</th>
                                <th rowspan="2" class="td-width-300">Hạng mục chi phí</th>
                                <th rowspan="2" class="space-normal">Thành tiền</th>
                                <th rowspan="2" class="space-normal">Giảm giá</th>
                                <th rowspan="2" class="space-normal">Phải thanh toán</th>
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
                <h4>II. Tổng hợp báo giá</h4>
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
                                {{-- <tr>
                                    <td class="text-center v-align-middle">1</td>
                                    <td class="v-align-middle">Bảo hành</td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.warranty.total.amount_after_discount | number:0 %></td>
                                </tr> --}}
                                <tr>
                                    <td class="text-center v-align-middle">1</td>
                                    <td class="v-align-middle">Sửa chữa bảo dưỡng</td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.repair_maintain.total.amount_after_discount | number:0 %></td>
                                </tr>
                                <tr>
                                    <td class="text-center v-align-middle">2</td>
                                    <td class="v-align-middle">Hàng hóa</td>
                                    <td class="v-align-middle text-right"><% form.sum_merchandise.amount | number:0 %></td>
                                    <td class="v-align-middle text-right">0</td>
                                    <td class="v-align-middle text-right"><% form.sum_merchandise.amount_after_extra | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle"></td>
                                    <td class="v-align-middle"><b>Thành tiền</b></td>
                                    <td class="v-align-middle text-right"><% form.total.amount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.total.discount | number:0 %></td>
                                    <td class="v-align-middle text-right"><% form.total.before_vat | number:0 %></td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle"></td>
                                    <td class="v-align-middle"><b>VAT (%)</b></td>
                                    <td class="v-align-middle text-right"></td>
                                    <td class="v-align-middle text-right">
                                        <input class="form-control text-right" type="text"
                                        only-number decimal-upto="2" ng-model="form.vat_percent" ng-disabled="show">
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% form.total.vat_cost | number:0 %>
                                    </td>
                                </tr>
                                <tr class="text-bold">
                                    <td class="text-center v-align-middle"></td>
                                    <td class="v-align-middle"><b>Thành tiền sau VAT</b></td>
                                    <td class="v-align-middle text-right"></td>
                                    <td class="v-align-middle text-right"></td>
                                    <td class="v-align-middle text-right"><% form.total.after_vat | number:0 %></td>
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
                              ng-model="form.footer" ng-disabled="show" ck-editor>
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.footer">
                        <strong><% errors.footer[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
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
                Lưu & Duyệt
            </button>
            @if (isset($object) && (is_object($object) && $object->canUpdateFile() || is_array($object) && $object['canUpdateFile']))
                <button type="button" class="btn btn-success btn-cons" ng-if="show" ng-click="updateAttachments()"
                        ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Cập nhật File
                </button>
            @endif
            <a href="{{ route('WarrantyRepairServiceQuotations.index') }}?permission=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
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
@include('partials.modals.deliveryPlace')
@include('partials.modals.customerProductModal')
@include('partials.modals.searchServiceProduct')
@include('partials.modals.searchProductEquivalent')
