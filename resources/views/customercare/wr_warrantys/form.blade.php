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
                            <label class="form-label required-label">Số phiếu cung cấp thông tin</label>
                            <div class="form-control">
                                <a href="/admin/customer-care/warranty_repair_information_requests/<% form.wr_information_id %>/show"
                                    target="_blank">
                                    <% form.wr_information_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số phiếu bảo hành</label>
                            <input type="text" class="form-control" placeholder="Số phiếu bảo hành..."
                                ng-model="form.code" disabled>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['code'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ sửa chữa</label>
                            <input class="form-control" type="text" ng-value="form.delivery_place" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <input type="text" class="form-control" placeholder="Khách hàng..."
                                ng-value="form.customer_name" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ</label>
                            <input class="form-control" type="text" ng-value="form.customer_address" disabled>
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
                            <input class="form-control" type="text" ng-value="form.customer_identity_card_number"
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
                                ng-change="form.changeDeputy()" ng-disabled="show">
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
                            <input class="form-control" type="text" ng-value="form.guarantee_date" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['guarantee_date']">
                                <strong><% errors['guarantee_date'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note" ng-disabled="show">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng tiếp nhận xử lý</label>
                            <select class="form-control select2" ng-model="form.department_reception_id" ng-disabled="show">
                                <option value="" ng-if="!form.department_reception_id">Chọn phòng tiếp nhận xử lý</option>
                                <option ng-repeat="s in departments" value="<% s.id %>" ng-selected="s.id == form.department_reception_id">
                                    <% s.name %>
                                </option>
                            </select>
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
                        <a class="nav-link active" data-toggle="tab" href="#warranty" role="tab"
                            aria-expanded="true">
                            Lập phiếu xác nhận bảo hành
                        </a>
                    </li>


                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="warranty">
                        <div>
                            <div class="card-header d-flex align-items-center">
                                <h4>A - BẢO HÀNH THIẾT BỊ</h4>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px">STT</th>
                                            <th class="space-normal">Nội dung công việc</th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">Số lượng</th>
                                            <th class="space-normal">Giá vốn</th>
                                            <th class="space-normal">Đơn giá bán</th>
                                            <th class="space-normal">Thành tiền</th>
                                            <th class="space-normal">Chi phí được bảo hành <span
                                                    class="text-danger">(*)</span></th>
                                            <th class="space-normal">Khách hàng phải trả</th>
                                            <th class="td-width-150">Loại công việc <span
                                                    class="text-danger">(*)</span></th>
                                            <th class="space-normal">Thời gian có vật tư (ngày)</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product_repair in form.product_warrantys track by $index">
                                            <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                            <td class="v-align-middle" colspan="6">
                                                <span class="text-bold" ng-if="! product_repair.product_no_sale_name">
                                                    <% product_repair.product_name %> - <% product_repair.model_name %>
                                                    - <% product_repair.product.code %>
                                                </span>
                                                <span class="text-bold" ng-if="product_repair.product_no_sale_name">
                                                    <% product_repair.product_no_sale_name %>
                                                </span>

                                                <br><span ng-if="product_repair.product_no_sale_name">Thiết bị tương đương : <% product_repair.product_name %></span>
                                                <br><span>Thiết bị: <% product_repair.type_text %></span>
                                                <br><span>Lỗi thiết bị: <% product_repair.device_error_name %></span>
                                            </td>
                                            <td class="v-align-middle" colspan="2">
                                                <span class="text-bold">Serial: <% product_repair.serial %></span>
                                                <br><span>Số BBBGNT hoặc BBXNCV:
                                                    <% product_repair.handover_acceptance_record_code %></span>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic"
                                                    ng-model="product_repair.type_do" disabled>
                                                    <option value="repair"
                                                        ng-selected="product_repair.type_do == 'repair'">Sửa chữa
                                                    </option>
                                                    <option value="warranty"
                                                        ng-selected="product_repair.type_do == 'warranty'">Bảo hành
                                                    </option>
                                                </select>
                                            </td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.1</td>
                                            <td class="text-left v-align-middle text-bold">
                                                <b>Công tháo lắp sửa chữa thiết bị</b>
                                            </td>
                                            <td></td>
                                            <td class="text-center v-align-middle">
                                                <% product_repair.engineering_work_qty %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% product_repair.engineering_work | number %></td>
                                            <td class="text-right v-align-middle">
                                                <% product_repair.sell_engineering_work | number %></td>
                                            <td class="text-right v-align-middle">
                                                <% product_repair.total_sell_engineering_work | number %></td>
                                            <td class="text-right v-align-middle">
                                                <% product_repair.discount_cost %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% product_repair.total_cost | number %></td>
                                            <td class="text-right v-align-middle"></td>
                                            <td class="text-right v-align-middle"></td>
                                            <td class="text-right v-align-middle">
                                                <% product_repair.note %>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                                            <td class="v-align-middle text-bold">Danh sách dịch vụ</td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-right v-align-middle text-bold">
                                                <% product_repair.total_service_cost | number %></td>
                                            <td class="text-right v-align-middle text-bold">
                                                <% product_repair.total_service_discount | number %></td>
                                            <td class="text-right v-align-middle text-bold">
                                                <% product_repair.total_service_after_discount | number %></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                        </tr>
                                        <tr ng-repeat="service in product_repair.choose_services track by $index">
                                            <td class="text-center v-align-middle">
                                                <% parent.$index + 1 %>.2.<% $index + 1 %></td>
                                            <td class="v-align-middle"><% service.cost_name %></td>
                                            <td class="v-align-middle"></td>
                                            <td class="text-center v-align-middle">
                                                <% service.quantity %>
                                            </td>
                                            <td class="text-right v-align-middle"><% service.price | number %></td>
                                            <td class="text-right v-align-middle"><% service.sell_price | number %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% service.total_sell_price | number %></td>
                                            <td class="text-right v-align-middle">
                                                <% service.discount_cost %>
                                            </td>
                                            <td class="text-right v-align-middle"><% service.total_cost | number %>
                                            </td>
                                            <td class="text-right v-align-middle"></td>
                                            <td class="text-center v-align-middle">
                                                <% service.time_to_has %>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <% service.note %>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                                            <td class="v-align-middle text-bold">Danh sách vật tư</td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-right v-align-middle text-bold">
                                                <% product_repair.total_product_cost | number %></td>
                                            <td class="text-right v-align-middle text-bold">
                                                <% product_repair.total_product_discount | number %></td>
                                            <td class="text-right v-align-middle text-bold">
                                                <% product_repair.total_product_after_discount | number %></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                            <td class="text-center v-align-middle text-bold"></td>
                                        </tr>
                                        <tr
                                            ng-repeat="product_item in product_repair.choose_product_items track by $index">
                                            <td class="text-center v-align-middle">
                                                <% parent.$index + 1 %>.3.<% $index + 1 %></td>
                                            <td class="v-align-middle"><% product_item.product_name %></td>
                                            <td class="v-align-middle"><% product_item.unit_name %></td>
                                            <td class="text-center v-align-middle">
                                                <% product_item.quantity %>
                                            </td>
                                            <td class="text-right v-align-middle"><% product_item.price | number %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% product_item.sell_price | number %></td>
                                            <td class="text-right v-align-middle">
                                                <% product_item.total_sell_price | number %></td>
                                            <td class="text-right v-align-middle">
                                                <% product_item.discount_cost %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% product_item.total_cost | number %></td>
                                            <td class="text-right v-align-middle"></td>
                                            <td class="text-center v-align-middle">
                                                <% product_item.time_to_has %>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <% product_item.note %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div>
                            <div class="card-header d-flex align-items-center">
                                <h4>B - CHI PHÍ KHÁC</h4>
                            </div>
                            <div class="card-header d-flex align-items-center">
                                <h4>I. Các khoản chi phí liên quan</h4>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="space-normal">STT</th>
                                            <th rowspan="2" class="td-width-300">Tên chi phí <span
                                                    class="text-danger">(*)</span></th>
                                            <th colspan="3" class="space-normal">Chi phí cho bảo hành</th>
                                            <th rowspan="2" class="space-normal">Khách hàng phải trả</th>
                                            <th rowspan="2" class="space-normal">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th class="space-normal">Cho bảo hành</th>
                                            <th class="space-normal">Miễn phí</th>
                                            <th class="space-normal">Trả phí</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.otherCosts">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% cost.cost_name %></td>
                                            <td class="v-align-middle text-right">
                                                <% cost.warranty_price %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% cost.free_price %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% cost.not_free_price | number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% cost.not_free_price | number %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% cost.note %>
                                            </td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td colspan="2">Tổng cộng</td>
                                            <td class="v-align-middle text-right">
                                                <% form.summary_cost.other_cost.warranty_price | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.summary_cost.other_cost.warranty_discount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.summary_cost.other_cost.warranty_payed | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.summary_cost.other_cost.warranty_payed | number %></td>
                                        </tr>
                                    </tbody>
                                    </thead>
                                </table>
                            </div>

                            <div class="card-header d-flex align-items-center">
                                <h4>II. Chi phí vận chuyển thiết bị, vật tư</h4>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="space-normal">STT</th>
                                            <th rowspan="2" class="td-width-300">Tên chi phí <span
                                                    class="text-danger">(*)</span></th>
                                            <th colspan="3" class="space-normal">Chi phí cho bảo hành</th>
                                            <th rowspan="2" class="space-normal">Khách hàng phải trả</th>
                                            <th rowspan="2" class="space-normal">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th class="space-normal">Cho bảo hành</th>
                                            <th class="space-normal">Miễn phí</th>
                                            <th class="space-normal">Trả phí</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.delivery_costs">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% cost.cost_name %></td>
                                            <td class="v-align-middle text-right">
                                                <% cost.warranty_price %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% cost.free_price %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% cost.not_free_price | number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% cost.not_free_price | number %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% cost.note %>
                                            </td>
                                        </tr>

                                    </tbody>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <div>
                            <div class="card-header d-flex align-items-center">
                                <h4>C - TỔNG HỢP THÔNG TIN BẢO HÀNH</h4>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-300">Hạng mục chi phí</th>
                                            <th class="space-normal">Giá trị</th>
                                            <th class="space-normal">Chi phí được bảo hành</th>
                                            <th class="space-normal">Khách hàng phải trả </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center v-align-middle">1</td>
                                            <td class="v-align-middle">Bảo hành</td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total_cost.amount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total_cost.discount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total_cost.amount_after_discount | number %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">2</td>
                                            <td class="v-align-middle">Chi phí khác phải trả</td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.other_cost.amount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.other_cost.discount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.other_cost.amount_after_discount | number %></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center v-align-middle">3</td>
                                            <td class="v-align-middle">Chi phí vận chuyển</td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.delivery_cost.amount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.delivery_cost.discount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.delivery_cost.amount_after_discount | number %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="2">Tổng cộng</td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total.amount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total.discount | number %></td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total.amount_after_discount | number %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="2"><b>VAT (%)</b></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <input class="form-control text-right" type="text"
                                                only-number decimal-upto="2" ng-model="form.vat_percent" ng-disabled="show">
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% form.warranty.total.vat_cost | number %>
                                            </td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td class="v-align-middle text-right" colspan="2"><b>Thành tiền sau VAT</b></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"></td>
                                            <td class="v-align-middle text-right"><% form.warranty.total.after_vat | number %></td>
                                        </tr>
                                    </tbody>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <div>
                            <div class="card-header d-flex align-items-center">
                                <h4>D - ĐIỀU KHOẢN BẢO HÀNH</h4>
                            </div>
                            <div class="card-block">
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
                    <label class="form-label required-label">Tên liên hệ</label>
                    <input type="text" class="form-control" ng-model="form.customer_contact_name" disabled>
                    {{-- <span class="invalid-feedback d-block" role="alert"
                        ng-if="hasErr && errors['customer_contact_name']">
                        <strong><% errors['customer_contact_name'][0] %></strong>
                    </span> --}}
                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Địa chỉ liên hệ</label>
                    <input type="text" class="form-control" ng-model="form.customer_address" disabled>
                    {{-- <span class="invalid-feedback d-block" role="alert"
                        ng-if="hasErr && errors['receiver_address']">
                        <strong><% errors['receiver_address'][0] %></strong>
                    </span> --}}
                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Điện thoại</label>
                    <input type="text" class="form-control" ng-model="form.customer_contact_phones" disabled>
                    {{-- <span class="invalid-feedback d-block" role="alert"
                        ng-if="hasErr && errors['receiver_mobile']">
                        <strong><% errors['receiver_mobile'][0] %></strong>
                    </span> --}}
                </div>
            </div>
        </div>

        {{-- <div class="card">
            <div class="card-header">
                <h4>Tài khoản công ty</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label required-label">Tài khoản</label>
                    <select class="form-control select2" ng-model="form.company_account_number" ng-disabled="show">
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
        </div> --}}

        {{-- <div class="card">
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
        </div> --}}

    </div>

    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-primary btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Duyệt
            </button>
            <a href="{{ route('WrWarrantys.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>

        </div>
    </div>
</div>
@include('partials.modals.searchEmployee')

<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>

