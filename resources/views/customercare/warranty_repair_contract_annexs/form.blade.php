<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số phụ lục</label>
                            <input type="text" title="<% form.code %>" class="form-control" placeholder="Số hợp đồng..."
                                ng-model="form.code" ng-disabled="edit || show || reception">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['code'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng gốc</label>
                            <div class="form-control">
                                <a href="/admin/customer-care/warranty_repair_contracts/<% form.parent_id %>/show"><% form.parent_code %></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ sửa chữa</label>
                            <input class="form-control" type="text" ng-value="form.delivery_place" ng-disabled="show || reception">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <input type="text" class="form-control" placeholder="Khách hàng..."
                                ng-value="form.customer_code + ' - ' + form.customer_name" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ</label>
                            <input class="form-control" type="text" ng-value="form.customer_address" ng-disabled="show || reception">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại khách</label>
                            <input class="form-control" type="text" ng-value="form.customer_type_name" disabled>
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
                            <label class="form-label">CMND/MST</label>
                            <input class="form-control" type="text" value="<% form.customer_identity_card_number || form.customer_tax_code %>"
                                disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <input class="form-control" type="text" ng-value="form.customer_grant_date" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <input class="form-control" type="text" ng-value="form.customer_grant_location" disabled>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" type="text" ng-value="form.customer_fax " disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đại diện</label>
                            <select class="form-control" ng-model="form.customer_deputy_id"
                                ng-change="form.changeDeputy()">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="d in form.customer.deputies" ng-value="d.id"
                                    ng-selected="d.id == form.customer_deputy_id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_deputy_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" type="text" ng-value="form.customer_deputy_role" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Thời gian bảo hành</label>
                            <input class="form-control" type="text" ng-value="form.guarantee_date" ng-disabled="show || reception">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['guarantee_date']">
                                <strong><% errors['guarantee_date'][0] %></strong>
                            </span>
                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note" ng-disabled="show || reception">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng tiếp nhận xử lý</label>
                            <select class="form-control select2" ng-model="form.department_reception_id" ng-disabled="show">
                                <option value="">Chọn phòng tiếp nhận xử lý</option>
                                <option ng-repeat="s in departments" value="<% s.id %>" ng-selected="s.id == form.department_reception_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="hasErr && errors['department_reception_id']">
                                <strong><% errors['department_reception_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation table-fixed tab-sticky" role="tablist">

                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#repair" role="tab" aria-expanded="true">
                            Sửa chữa - bảo dưỡng - hàng hóa
                        </a>
                    </li>

                    {{-- <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#payment" role="tab" aria-expanded="true">
                            Điều khoản thanh toán
                        </a>
                    </li> --}}
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#template" role="tab" aria-expanded="true" ng-class="{'text-danger': hasErr && errors['template']}">
                            <i class="fa fa-exclamation-circle" ng-if="hasErr && errors['template']" title="Vui lòng kiểm tra lại mục này"></i>
                            Mẫu in hợp đồng <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="repair">
                        <div class="card-header d-flex align-items-center">
                            <h4>A - DỊCH VỤ SỬA CHỮA BẢO DƯỠNG</h4>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="space-normal">STT</th>
                                        <th class="space-normal td-width-150">Nội dung công việc</th>
                                        <th class="space-normal">ĐVT</th>
                                        <th class="space-normal">SL còn lại trên HĐ</th>
                                        <th class="space-normal">SL giảm</th>
                                        <th class="space-normal">Đơn giá</th>
                                        <th class="space-normal">Thành tiền</th>
                                        <th class="space-normal">Doanh số vượt trội</th>
                                        <th class="space-normal">Đơn giá sau điều chỉnh</th>
                                        <th class="space-normal">Thành tiền sau điều chỉnh</th>
                                        <th class="space-normal">% Chiết khấu</th>
                                        <th class="space-normal">Tiền chiết khấu</th>
                                        <th class="space-normal">Thành tiền sau chiết khấu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product_repair in form.product_repairs track by $index">
                                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                        <td class="v-align-middle" colspan="6">
                                            <span class="text-bold" ng-if="! product_repair.product_no_sale_name">
                                                <% product_repair.product_name %> - <% product_repair.model_name %> -
                                                <% product_repair.product.code %>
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
                                        <td class="v-align-middle">
                                            <span ng-if="product_repair.type_undefine"></span>
                                            <select ng-if="!product_repair.type_undefine" class="form-control select2-dynamic" ng-model="product_repair.type_do" disabled>
                                                <option value="repair" ng-selected="product_repair.type_do == 'repair'">
                                                    Sửa chữa
                                                </option>
                                                <option value="warranty" ng-selected="product_repair.type_do == 'warranty'">Bảo hành</option>
                                            </select>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right v-align-middle"></td>
                                    </tr>
                                    <tr>
                                        <td class="v-align-middle text-bold"><% $index + 1 %>.1</td>
                                        <td class="text-left v-align-middle text-bold td-width-150">
                                            <span ng-if="product_repair.type_undefine">Công kiểm tra</span>
                                            <b ng-if="!product_repair.type_undefine">Công tháo lắp sửa chữa thiết bị</b>
                                        </td>
                                        <td></td>
                                        <td class="v-align-middle text-center"><% product_repair.contract_qty | number %> </td>
                                        <td class="v-align-middle text-center">
                                            <input style="width: 50px" class="form-control" ng-model="product_repair.engineering_work_qty" ng-disabled="show" ng-change="form.calculateDiscount();"/>
                                        </td>
                                        <td class="text-right v-align-middle"><% product_repair.sell_engineering_work | number %></td>
                                        <td class="text-right v-align-middle"><% product_repair.total_sell_engineering_work | number %></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"><% product_repair.price_after_extra | number %></td>
                                        <td class="text-right v-align-middle"><% product_repair.amount_after_extra | number %></td>
                                        <td class="text-right v-align-middle"><% product_repair.sale_percent | number %>% </td>
                                        <td class="text-right v-align-middle"><% product_repair.amount_discount | number %></td>
                                        <td class="text-right v-align-middle"><% product_repair.amount_after_discount | number %></td>
                                    </tr>
                                    {{-- Dich vu --}}
                                    <tr>
                                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                                        <td class="v-align-middle text-bold td-width-150">Danh sách dịch vụ</td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost_after_extra | number %></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost_discount | number %></td>
                                        <td class="text-right v-align-middle text-bold"><% product_repair.total_service_cost_after_discount | number %></td>
                                    </tr>
                                    <tr ng-repeat="service in product_repair.choose_services track by $index">
                                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.2.<% $index + 1 %></td>
                                        <td class="v-align-middle td-width-150"><% service.cost_name %></td>
                                        <td class="v-align-middle"></td>
                                        <td class="text-center v-align-middle"><% service.contract_qty | number %></td>
                                        <td class="text-center v-align-middle">
                                            <input style="width: 50px" class="form-control" ng-model="service.quantity" ng-disabled="show" ng-change="form.calculateDiscount();"/>
                                        </td>
                                        <td class="text-right v-align-middle"><% service.sell_price %></td>
                                        <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>
                                        <td class="text-right v-align-middle td-width-125"><% service.price_extra %></td>
                                        <td class="text-right v-align-middle"><% service.price_after_extra | number %></td>
                                        <td class="text-right v-align-middle"><% service.amount_after_extra | number %></td>
                                        <td class="text-right v-align-middle"><% service.sale_percent | number %>%</td>
                                        <td class="text-right v-align-middle"><% service.amount_discount | number %></td>
                                        <td class="text-right v-align-middle"><% service.amount_after_discount | number %></td>
                                    </tr>
                                    {{-- Vat tu --}}
                                    <tr>
                                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                                        <td class="v-align-middle text-bold td-width-150">Danh sách vật tư</td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-center v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost_after_extra | number %></td>
                                        <td class="text-right v-align-middle text-bold"></td>
                                        <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost_discount | number %></td>
                                        <td class="text-right v-align-middle text-bold"><% product_repair.total_product_cost_after_discount | number %></td>
                                    </tr>
                                    <tr ng-repeat="product_item in product_repair.choose_product_items track by $index">
                                        <td class="text-center v-align-middle"><% $parent.$index + 1 %>.3.<% $index + 1 %></td>
                                        <td class="v-align-middle td-width-150"><% product_item.product_name %></td>
                                        <td class="v-align-middle"><% product_item.unit_name %></td>
                                        <td class="text-center v-align-middle"><% product_item.contract_qty | number %></td>
                                        <td class="text-center v-align-middle">
                                            <input style="width: 50px" class="form-control" ng-model="product_item.quantity" ng-disabled="show" ng-change="form.calculateDiscount();"/>
                                        </td>
                                        <td class="text-right v-align-middle"><% product_item.sell_price | number %></td>
                                        <td class="text-right v-align-middle"><% product_item.total_sell_price | number %></td>
                                        <td class="text-right v-align-middle td-width-100"><% product_item.price_extra %></td>
                                        <td class="text-right v-align-middle"><% product_item.price_after_extra | number %></td>
                                        <td class="text-right v-align-middle"><% product_item.amount_after_extra | number %></td>
                                        <td class="text-right v-align-middle"><% product_item.sale_percent | number %>%</td>
                                        <td class="text-right v-align-middle"><% product_item.amount_discount | number %></td>
                                        <td class="text-right v-align-middle"><% product_item.amount_after_discount | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex align-items-center">
                            <h4>II - Danh mục thiết bị cần bảo dưỡng</h4>
                        </div>
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-200">Loại dịch vụ</th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">SL còn lại trên HĐ</th>
                                            <th class="space-normal">SL giảm</th>
                                            <th class="space-normal">Đơn giá</th>
                                            <th class="space-normal">Thành tiền</th>
                                            <th class="space-normal td-width-100">Doanh số vượt trội</th>
                                            <th class="space-normal">Đơn giá sau điều chỉnh</th>
                                            <th class="space-normal">Thành tiền sau điều chỉnh</th>
                                            <th class="space-normal">% Chiết khấu</th>
                                            <th class="space-normal">Tiền chiết khấu</th>
                                            <th class="space-normal">Thành tiền sau chiết khấu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.extend_products track by $index">
                                            <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                            <td class="v-align-middle" colspan="5">
                                                <span class="text-bold">
                                                    <% product.product_name %> - <% product.product.model.name %> -
                                                    <% product.product.code %>
                                                </span>
                                                <br><span>Thiết bị: <% type_text(product.type) %></span>
                                            </td>
                                            <td class="v-align-middle" colspan="3">
                                                <span class="text-bold">Serial: <% product.serial %></span>
                                                <br><span>Số BBBGNT hoặc BBXNCV:<% product.handover_acceptance_record_code %></span>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right"></td>
                                        </tr>
                                        <tr ng-repeat-start="service in product.services">
                                            <td class="text-center v-align-middle"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                                            <td class="v-align-middle td-width-200"><% service.service_name %> (<% service.level_name %>)</td>
                                            <td class="v-align-middle">Gói</td>
                                            <td class="text-center v-align-middle"><% service.contract_qty | number %></td>
                                            <td class="text-center v-align-middle">
                                                <input style="width: 50px" class="form-control" ng-model="service.quantity" ng-disabled="show" ng-change="form.calculateDiscount();"/>
                                            </td>
                                            <td class="text-right v-align-middle"><% service.price | number %></td>
                                            <td class="text-right v-align-middle"><% service.total_sell_price | number %></td>
                                            <td class="text-right v-align-middle td-width-100"><% service.price_extra %></td>
                                            <td class="text-right v-align-middle"><% service.price_after_extra | number %></td>
                                            <td class="text-right v-align-middle"><% service.amount_after_extra | number %></td>
                                            <td class="text-right v-align-middle"><% service.sale_percent | number %>%</td>
                                            <td class="text-right v-align-middle"><% service.amount_discount | number %></td>
                                            <td class="text-right v-align-middle"><% service.amount_after_discount | number %></td>
                                        </tr>
                                        <tr ng-repeat="product in service.products">
                                            <td class="text-center v-align-middle">
                                                <% $parent.$parent.$index + 1 %>.<% $parent.$index + 1 %>.<% $index + 1 %>
                                            </td>
                                            <td class="v-align-middle td-width-200">
                                                <% product.product_name %> <br>
                                                Model: <% product.model_name %> <br>
                                                Mã hàng: <% product.product_code %> <br>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle text-center"><% product.contract_qty | number %></td>
                                            <td class="v-align-middle text-center">
                                                <input style="width: 50px" class="form-control" ng-model="product.qty" ng-disabled="show" ng-change="form.calculateDiscount();"/>
                                            </td>
                                            <td class="text-right no-wrap v-align-middle">
                                                <div><% product.price | number %></div>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="product.warning_price_date">
                                                    <strong>Giá này sẽ thay đổi vào ngày
                                                        <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right v-align-middle"><% product.total_price_origin | number %></td>
                                            <td class="text-right v-align-middle"><% product.price_extra %></td>
                                            <td class="text-right v-align-middle"><% product.price_after_extra | number %></td>
                                            <td class="text-right v-align-middle"><% product.amount_after_extra | number %></td>
                                            <td class="text-right no-wrap v-align-middle"><% product.sale_percent | number %>%</td>
                                            <td class="text-right v-align-middle"><% product.amount_discount | number %></td>
                                            <td class="text-right v-align-middle"><% product.amount_after_discount | number %></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-header d-flex align-items-center">
                            <h4>B - CHI PHÍ KHÁC</h4>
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
                                            <th rowspan="2" class="space-normal">Giá trị còn lại theo HĐ </th>
                                            <th rowspan="2" class="space-normal">Giá trị </th>

                                            <th rowspan="2" class="space-normal">Giảm giá</th>
                                            <th rowspan="2" class="space-normal">Giá trị sau giảm giá</th>
                                            <th rowspan="2" class="space-normal">Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.otherCosts">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% cost.cost_name %></td>
                                            <td class="v-align-middle text-right">
                                                <% cost.repair_price_contract | number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <input class="form-control" ng-model="cost.repair_price" />
                                            </td>

                                            <td class="text-right">
                                                <% cost.discount_value_repair %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.repair_price_before_vat | number %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% cost.note %>
                                            </td>
                                        </tr>

                                    </tbody>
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
                                            <th rowspan="2" class="space-normal">Giá trị còn lại theo HĐ </th>
                                            <th rowspan="2" class="space-normal">Giá trị </th>
                                            <th rowspan="2" class="space-normal">Doanh số vượt trội</th>
                                            <th rowspan="2" class="space-normal">Giá trị sau điều chỉnh</th>
                                            <th rowspan="2" class="space-normal">Giảm giá</th>
                                            <th rowspan="2" class="space-normal">Giá trị sau giảm giá</th>
                                            <th rowspan="2" class="space-normal">Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.delivery_costs">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% cost.cost_name %></td>
                                            <td class="v-align-middle text-right">
                                                <% cost.repair_price_contract | number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <input class="form-control" ng-model="cost.repair_price" ng-disabled="show || reception"/>
                                            </td>
                                            <td>
                                                <input class="form-control text-right" ng-model="cost.repair_price_extra" ng-disabled="show || reception" />
                                            </td>
                                            <td class="text-right">
                                                <% cost.repair_price_after_extra | number %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.discount_value_repair %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.repair_price_before_vat | number %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% cost.note %>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-header">
                            <h4>C - HÀNG HÓA</h4>
                        </div>
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-200">
                                                Tên dụng cụ, vật tư
                                            </th>
                                            <th class="space-normal">Mã hàng hóa</th>
                                            <th class="space-normal">Model </th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">SL còn lại trên HĐ</th>
                                            <th class="space-normal">SL giảm</th>
                                            <th class="space-normal">Đơn giá</th>
                                            <th class="space-normal">Thành tiền</th>
                                            <th class="space-normal td-width-125">Doanh số vượt trội</th>
                                            <th class="space-normal">Đơn giá sau điều chỉnh</th>
                                            <th class="space-normal">Thành tiền sau điều chỉnh</th>
                                            <th>Ảnh</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.merchandises track by $index">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>

                                            <td class="v-align-middle td-width-200">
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
                                                <span><% product.unit_name %></span>
                                            </td>
                                            <td class="v-align-middle">
                                                <% product.contract_qty %>
                                            </td>
                                            <td class="v-align-middle">
                                                <input style="width: 50px" class="form-control" ng-model="product.qty" ng-change="form.calculateDiscount()"/>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% product.price %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% product.amount | number %>
                                            </td>
                                            <td class="v-align-middle td-width-125"><% product.price_extra %></td>
                                            <td class="text-right v-align-middle">
                                                <% product.price_after_extra | number %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% product.amount_after_extra | number %>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <span ng-bind-html="trustAsHtml(product.fancy_gallery)"></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="11" ng-if="form.merchandises.length == 0">
                                                Không có dữ liệu
                                            </td>
                                        </tr>

                                    </tbody>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h4>D - THÔNG TIN THANH TOÁN</h4>
                        </div>
                        <div class="card-header d-flex align-items-center">
                            <h4>I. Theo phụ lục giảm</h4>
                        </div>
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="space-normal">STT</th>
                                            <th rowspan="2" class="td-width-300">Hạng mục chi phí</th>
                                            <th rowspan="2" class="space-normal">Thành tiền</th>
                                            <th rowspan="2" class="space-normal">Doanh số vượt trội</th>
                                            <th rowspan="2" class="space-normal">Tổng chiết khấu</th>
                                            <th rowspan="2" class="space-normal">Giảm giá</th>
                                            <th rowspan="2" class="space-normal">Thành tiền sau giảm giá</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle"></td>
                                            <td class="v-align-middle">Tổng cộng</td>
                                            <td class="v-align-middle text-right"><% form.total.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.total.amount_after_extra - form.total.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.total.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.total.sale_discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.total.before_vat | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold text-info">
                                            <td class="text-center v-align-middle">I</td>
                                            <td class="v-align-middle">Sửa chữa - Bảo dưỡng</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.total.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.total.amount_after_extra - form.repair_maintain.total.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.total.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.total.sale_discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.total.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">1</td>
                                            <td class="v-align-middle">Tổng chí phí sửa chữa</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.repair.amount_after_extra - form.repair_maintain.repair.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.sale_discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">1.1</td>
                                            <td class="v-align-middle">Công kiểm tra sửa chữa</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.work.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.repair.work.amount_after_extra - form.repair_maintain.repair.work.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.work.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.work_repair_discount %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.work.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">1.2</td>
                                            <td class="v-align-middle">Chi phí dịch vụ</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.service.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.repair.service.amount_after_extra - form.repair_maintain.repair.service.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.service.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.service_repair_discount %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.service.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">1.3</td>
                                            <td class="v-align-middle">Chi phí vật tư</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.item.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.repair.item.amount_after_extra - form.repair_maintain.repair.item.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.item.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.item_repair_discount %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.repair.item.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">2</td>
                                            <td class="v-align-middle"><b>Tổng chi phí bảo dưỡng</b></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.maintain.amount_after_extra - form.repair_maintain.maintain.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.sale_discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">2.1</td>
                                            <td class="v-align-middle">Công bảo dưỡng</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.work.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.maintain.work.amount_after_extra - form.repair_maintain.maintain.work.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.work.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.work_maintain_discount %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.work.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">2.2</td>
                                            <td class="v-align-middle">Chi phí vật tư</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.item.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.maintain.item.amount_after_extra - form.repair_maintain.maintain.item.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.item.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.item_maintain_discount %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.maintain.item.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">3</td>
                                            <td class="v-align-middle">Các khoản chi phí liên quan</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.other_cost.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.other_cost.amount_after_extra - form.repair_maintain.other_cost.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.other_cost.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.other_cost.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">4</td>
                                            <td class="v-align-middle">Chi phí vận chuyển</td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.delivery_cost.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.repair_maintain.delivery_cost.amount_after_extra - form.repair_maintain.delivery_cost.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.delivery_cost.discount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% form.repair_maintain.delivery_cost.amount_after_discount | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold text-info">
                                            <td class="text-center v-align-middle">II</td>
                                            <td class="v-align-middle">Hàng hóa</td>
                                            <td class="v-align-middle text-right"><% form.sum_merchandise.amount | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.sum_merchandise.amount_after_extra - form.sum_merchandise.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% form.merchandise_discount %></td>
                                            <td class="v-align-middle text-right"><% form.sum_merchandise.amount_after_discount | number:0 %></td>
                                        </tr>

                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right"><b>Thưởng NVKD</b></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% form.market_cost %></td>
                                            <td class="v-align-middle text-right" colspan="2"><b>Tổng trước thuế</b></td>
                                            <td class="v-align-middle text-right"> </td>
                                            <td class="v-align-middle text-right">
                                                <% form.total.before_vat | number:0 %>
                                            </td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="5"><b>VAT (%)</b></td>
                                            <td class="v-align-middle text-right">
                                                <input class="form-control text-right" type="text"
                                                only-number decimal-upto="2" ng-model="form.vat_percent" disabled>
                                            </td>
                                            <td class="v-align-middle text-right"><% form.total.vat_cost | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="5"><b>Thành tiền sau VAT</b></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% form.total.after_vat | number:0 %></td>
                                        </tr>
                                    </tbody>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div class="card-header d-flex align-items-center">
                            <h4>II. Còn lại theo hợp đồng</h4>
                        </div>
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="space-normal">STT</th>
                                            <th rowspan="2" class="td-width-300">Hạng mục chi phí</th>
                                            <th rowspan="2" class="space-normal">Thành tiền</th>
                                            <th rowspan="2" class="space-normal">Doanh số vượt trội</th>
                                            <th rowspan="2" class="space-normal">Tổng chiết khấu</th>
                                            <th rowspan="2" class="space-normal">Giảm giá</th>
                                            <th rowspan="2" class="space-normal">Thành tiền sau giảm giá</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle"></td>
                                            <td class="v-align-middle">Tổng cộng</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.total.amount - form.total.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.total.amount_after_extra - form.wr_service_contract.total.amount) - (form.total.amount_after_extra - form.total.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.total.discount - form.total.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.total.sale_discount - form.total.sale_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.total.before_vat - form.total.before_vat) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold text-info">
                                            <td class="text-center v-align-middle">I</td>
                                            <td class="v-align-middle">Sửa chữa - Bảo dưỡng</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.total.amount - form.repair_maintain.total.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.total.amount_after_extra - form.wr_service_contract.repair_maintain.total.amount) - (form.repair_maintain.total.amount_after_extra - form.repair_maintain.total.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.total.discount - form.repair_maintain.total.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.total.sale_discount - form.repair_maintain.total.sale_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.total.amount_after_discount - form.repair_maintain.total.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">1</td>
                                            <td class="v-align-middle">Tổng chí phí sửa chữa</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.amount - form.repair_maintain.repair.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.repair.amount_after_extra - form.wr_service_contract.repair_maintain.repair.amount) - (form.repair_maintain.repair.amount_after_extra - form.repair_maintain.repair.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.discount - form.repair_maintain.repair.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.sale_discount - form.repair_maintain.repair.sale_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.amount_after_discount - form.repair_maintain.repair.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">1.1</td>
                                            <td class="v-align-middle">Công kiểm tra sửa chữa</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.work.amount - form.repair_maintain.repair.work.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.work.amount_after_extra - form.wr_service_contract.repair_maintain.repair.work.amount) - (form.repair_maintain.repair.work.amount_after_extra - form.repair_maintain.repair.work.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.work.discount - form.repair_maintain.repair.work.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.work_repair_discount - form._work_repair_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.work.amount_after_discount - form.repair_maintain.repair.work.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">1.2</td>
                                            <td class="v-align-middle">Chi phí dịch vụ</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.service.amount - form.repair_maintain.repair.service.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.repair.service.amount_after_extra - form.wr_service_contract.repair_maintain.repair.service.amount) - (form.repair_maintain.repair.service.amount_after_extra - form.repair_maintain.repair.service.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.service.discount - form.repair_maintain.repair.service.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.service_repair_discount - form._service_repair_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.service.amount_after_discount - form.repair_maintain.repair.service.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">1.3</td>
                                            <td class="v-align-middle">Chi phí vật tư</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.item.amount - form.repair_maintain.repair.item.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.repair.item.amount_after_extra - form.wr_service_contract.repair_maintain.repair.item.amount) - (form.repair_maintain.repair.item.amount_after_extra - form.repair_maintain.repair.item.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.item.discount - form.repair_maintain.repair.item.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.item_repair_discount - form._item_repair_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.repair.item.amount_after_discount - form.repair_maintain.repair.item.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">2</td>
                                            <td class="v-align-middle"><b>Tổng chi phí bảo dưỡng</b></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.amount - form.repair_maintain.maintain.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.maintain.amount_after_extra - form.wr_service_contract.repair_maintain.maintain.amount) - (form.repair_maintain.maintain.amount_after_extra - form.repair_maintain.maintain.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.discount - form.repair_maintain.maintain.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.sale_discount - form.repair_maintain.maintain.sale_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.amount_after_discount - form.repair_maintain.maintain.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">2.1</td>
                                            <td class="v-align-middle">Công bảo dưỡng</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.work.amount - form.repair_maintain.maintain.work.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.maintain.work.amount_after_extra - form.wr_service_contract.repair_maintain.maintain.work.amount) - (form.repair_maintain.maintain.work.amount_after_extra - form.repair_maintain.maintain.work.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.work.discount - form.repair_maintain.maintain.work.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.work_maintain_discount - form._work_maintain_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.work.amount_after_discount - form.repair_maintain.maintain.work.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">2.2</td>
                                            <td class="v-align-middle">Chi phí vật tư</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.item.amount - form.repair_maintain.maintain.item.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.maintain.item.amount_after_extra - form.wr_service_contract.repair_maintain.maintain.item.amount) - (form.repair_maintain.maintain.item.amount_after_extra - form.repair_maintain.maintain.item.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.item.discount - form.repair_maintain.maintain.item.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.item_maintain_discount - form._item_maintain_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.maintain.item.amount_after_discount - form.repair_maintain.maintain.item.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">3</td>
                                            <td class="v-align-middle">Các khoản chi phí liên quan</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.other_cost.amount - form.repair_maintain.other_cost.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.other_cost.amount_after_extra - form.wr_service_contract.repair_maintain.other_cost.amount) - (form.repair_maintain.other_cost.amount_after_extra - form.repair_maintain.other_cost.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.other_cost.discount - form.repair_maintain.other_cost.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.other_cost.amount_after_discount - form.repair_maintain.other_cost.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="text-center v-align-middle">4</td>
                                            <td class="v-align-middle">Chi phí vận chuyển</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.delivery_cost.amount - form.repair_maintain.delivery_cost.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% ((form.wr_service_contract.repair_maintain.delivery_cost.amount_after_extra - form.wr_service_contract.repair_maintain.delivery_cost.amount) - (form.repair_maintain.delivery_cost.amount_after_extra - form.repair_maintain.delivery_cost.amount)) | number:0 %></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.delivery_cost.discount - form.repair_maintain.delivery_cost.discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.repair_maintain.delivery_cost.amount_after_discount - form.repair_maintain.delivery_cost.amount_after_discount) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold text-info">
                                            <td class="text-center v-align-middle">II</td>
                                            <td class="v-align-middle">Hàng hóa</td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.sum_merchandise.amount - form.sum_merchandise.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.sum_merchandise.amount_after_extra - form.wr_service_contract.sum_merchandise.amount) - (form.sum_merchandise.amount_after_extra - form.sum_merchandise.amount) | number:0 %></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.merchandise_discount - form._merchandise_discount) | number:0 %></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.sum_merchandise.amount_after_discount - form.sum_merchandise.amount_after_discount) | number:0 %></td>
                                        </tr>

                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right"><b>Thưởng NVKD</b></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right">
                                                <% (form.wr_service_contract.market_cost - form._market_cost) | number:0 %>
                                            </td>
                                            <td class="v-align-middle text-right" colspan="2"><b>Tổng trước thuế</b></td>
                                            <td class="v-align-middle text-right"> </td>
                                            <td class="v-align-middle text-right">
                                                <% (form.wr_service_contract.total.before_vat - form.total.before_vat) | number:0 %>
                                            </td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="5"><b>VAT (%)</b></td>
                                            <td class="v-align-middle text-right">
                                                <% form.vat_percent %>
                                            </td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.total.vat_cost - form.total.vat_cost) | number:0 %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="5"><b>Thành tiền sau VAT</b></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% (form.wr_service_contract.total.after_vat - form.total.after_vat) | number:0 %></td>
                                        </tr>
                                    </tbody>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="tab-pane p-0" id="payment">
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="text-center v-align-middle">STT</th>
                                            <th class="text-center v-align-middle">
                                                % Thanh toán
                                            </th>
                                            <th class="text-center v-align-middle">
                                                Số tiền thanh toán
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="item in form.payments">
                                            <td class="v-align-middle text-center" rowspan="2"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <input class="form-control is-number" ng-model="item.percent"
                                                    type="text" ng-blur="form.checkPayment()" ng-disabled="show || reception">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['payments.' + $index + '.percent']">
                                                    <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <input class="form-control is-number" ng-model="item.amount"
                                                    type="text" ng-blur="form.checkPayment()" ng-disabled="show || reception">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['payments.' + $index + '.amount']">
                                                    <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end>
                                            <td colspan="2">
                                                <input type="text" class="form-control"
                                                    ng-model="item.addition_content" placeholder="Nội dung bổ sung..." ng-disabled="show || reception">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> --}}
                    <div class="tab-pane p-0" id="template">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại hợp đồng</label>
                            <select class="form-control select2" ng-model="form.contract_type" ng-disabled="show || reception">
                                <option value="" ng-selected="!form.contract_type">Loại hợp đồng</option>
                                <option ng-repeat="type in form.contract_types" ng-value="type.id"
                                    ng-selected="form.contract_type == type.id">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['contract_type']">
                                <strong><% errors['contract_type'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="form.contract_type" ng-disabled="show || reception">
                            <label class="form-label required-label">Mẫu in</label>
                            <textarea rows="3" ng-model="form.template" ng-disabled="show || reception" ck-editor-print></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['template']">
                                <strong><% errors['template'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Tài khoản ngân hàng - Khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">Số tài khoản</label>
                    <input type="text" class="form-control"
                        ng-value="form.customer_account_number" disabled>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Tên tài khoản</label>
                    <input type="text" class="form-control" ng-value="form.customer_account_name"
                        disabled>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Ngân hàng</label>
                    <input type="text" class="form-control" ng-value="form.customer_bank_name"
                        disabled>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label ">Tỉnh/TP</label>
                    <input type="text" class="form-control" ng-value="form.customer_bank_province"
                        disabled>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Chi nhánh</label>
                    <input type="text" class="form-control" ng-value="form.customer_bank_branch"
                        disabled>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Liên hệ</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">Tên liên hệ</label>
                    <input type="text" class="form-control" ng-value="form.customer_contact_name" disabled>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Địa chỉ liên hệ</label>
                    <input type="text" class="form-control" ng-value="form.customer_address" disabled>
                    <!-- <input type="text" class="form-control" ng-model="form.receiver_address" ng-disabled="show"> -->
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Điện thoại</label>
                    <input type="text" class="form-control" ng-value="form.customer_contact_phones" disabled>
                    <!-- <input type="text" class="form-control" ng-model="form.receiver_mobile" ng-disabled="show"> -->
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="hasErr && errors['receiver_mobile']">
                        <strong><% errors['receiver_mobile'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Tài khoản công ty</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label required-label">Tài khoản</label>
                    <select class="form-control select2" ng-model="form.company_account_number" ng-disabled="show || reception">
                        <option value="">Chọn tài khoản</option>
                        <option value="<% acc.account_number %>" ng-repeat="acc in account_companies" ng-selected="acc.account_number == form.company_account_number">
                            <% acc.account_number %> - <% acc.account_name %> - <% acc.bank_name %> - <% acc.bank_branch %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="hasErr && errors['company_account_number']">
                        <strong><% errors['company_account_number'][0] %></strong>
                    </span>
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
        @if (isset($object))
        <div class="card">
            <div class="card-header">
                <h4>Duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label required-label">Ghi chú duyệt</label>
                    <textarea class="form-control" ng-model="form.comment" {{ !$object->canApprove() ? 'disabled' : '' }}></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="hasErr && errors['comment']">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @endif

        <div class="card" ng-if="reception">
            <div class="card-header">
                <h4>Từ chối nhận giao việc</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label required-label">Lý do từ chối</label>
                    <textarea class="form-control" ng-model="form.comment_deny" disabled></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show && !reception" type="button" class="btn btn-primary btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show && !reception" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi duyệt
            </button>
            <button ng-if="reception" type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Gửi phòng tiếp nhận xử lý
            </button>
            @if(isset($object) && $object->canApprove())
            <button ng-if="show" type="button" class="btn btn-success btn-cons" ng-click="approve()"
                ng-disabled="loading">
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
            <button ng-if="show" type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                ng-disabled="loading">
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endif

            @if(@$object)
               <a ng-if="show" href="{{route('WarrantyRepairContractAnnex.print', $object->id)}}" target="_blank"><button type="button" class="btn btn-success btn-cons">
                    In
                </button>
               </a>
            @endif
            @if(isset($object) && $object->canApprove() && !auth()->user()->hasRole('Super Admin'))
                <a href="{{ route('WarrantyRepairContractAnnex.index', ['type' => 'for-approve']) }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @else
                <a href="{{ route('WarrantyRepairContractAnnex.index') }}?type=all" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @endif

        </div>
    </div>
</div>
@include('partials.modals.searchEmployee')

<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>

