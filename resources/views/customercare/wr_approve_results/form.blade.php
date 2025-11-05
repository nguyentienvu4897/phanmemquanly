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

            <ul class="nav nav-tabs  tabs nav-quotation align-items-center" role="tablist">
                <li class="nav-item active">
                    <a class="nav-link" data-toggle="tab" href="#thong_tin_khach_hang" role="tab" aria-expanded="false">
                        Thông tin khách hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#cham_cong" role="tab" aria-expanded="false">
                        Chấm công
                    </a>
                </li>
                <div class="ml-auto mr-3">
                    <% form.creator %>  - <% form.created_time %>
                </div>
            </ul>
            <div class="tab-content tab-custom">
                <div class="tab-pane p-0 active" id="thong_tin_khach_hang">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số phiếu giao việc</label>
                                <div class="form-control">
                                    <a href="/admin/customer-care/wr_assign_tasks/<% form.wr_assign_task_id %>/show"
                                        target="_blank">
                                        <% form.wr_assign_task_code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số phiếu nhập kết quả</label>
                                <div class="form-control">
                                    <a href="/admin/customer-care/wr_import_results/<% form.wr_import_result_id %>/show" target="_blank">
                                        <% form.wr_import_result_code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.wr_service_contract_id">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">
                                    <span ng-if="form.has_repair"> Số hợp đồng</span>
                                    <span ng-if="form.has_warranty"> Số phiếu bảo hành</span>

                                </label>
                                <div class="form-control">
                                    <a href="/admin/customer-care/warranty_repair_contracts/<% form.wr_service_contract_id %>/show"
                                        target="_blank" ng-if="form.type == 1 || form.type == 3">
                                        <% form.wr_service_contract_code %>
                                    </a>

                                    <a href="/admin/customer-care/wr_warrantys/<% form.wr_service_contract_id %>/show"
                                       target="_blank" ng-if="form.type == 2">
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
                                    Phiếu yêu cầu giao việc khác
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
                                    ng-value="form.customer_name" disabled>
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
                                <input class="form-control" type="text" ng-value="form.delivery_place" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane p-0" id="cham_cong">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan='2' class="space-normal">STT</th>
                                <th rowspan='2' class="space-normal">Ngày làm việc</th>
                                <th colspan='3' class="space-normal">Chấm công theo HRM</th>
                                <th colspan='3' class="space-normal">Điều chỉnh theo thực tế</th>
                            </tr>
                            <tr>
                                <th class="space-normal">Checkin</th>
                                <th class="space-normal">Checkout</th>
                                <th class="space-normal">Giờ làm việc</th>
                                <th class="space-normal">Checkin</th>
                                <th class="space-normal">Checkout</th>
                                <th class="space-normal">Giờ làm việc</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="p in form.wr_assign_task_timesheet">
                                <td class="text-center space-normal"><% $index + 1 %></td>
                                <td class="text-center space-normal"><% p.day | date:'dd/MM/yyyy' %></td>
                                <td class="text-center space-normal"><% p.checkin %></td>
                                <td class="text-center space-normal"><% p.checkout %></td>
                                <td class="text-center space-normal"><% p.time %></td>
                                <td class="text-warning text-center space-normal"><% p.checkin_actual %></td>
                                <td class="text-warning text-center space-normal"><% p.checkout_actual %></td>
                                <td class="text-warning text-center space-normal"><% p.time_actual %></td>
                            </tr>
                        </tbody>
                    </table>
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
                        <th class="space-normal">SL</th>
                        <th class="space-normal">Đã hoàn thành</th>
                        <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                        <th class="space-normal">Công khoán duyệt</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính (sau khi nhân hệ số)</th>
                        <th class="space-normal">Giá thuê ngoài</th>
                        <th class="space-normal">Giá đề xuất thanh toán</th>
                        <th class="space-normal">Ghi chú duyệt</th>
                        <th class="space-normal">Định mức giá vốn</th>
                        <th class="space-normal">Giá bán</th>
                        <th class="space-normal">Ghi chú trên phiếu nhập kết quả</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="product_warranty in form.product_warrantys track by $index">
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                        <td class="v-align-middle" colspan="9">
                            <span class="text-bold">
                                <% product_warranty.product_name %> - <% product_warranty.model_name %> - <% product_warranty.product_code %>
                            </span>
                            <br><span>Thiết bị: <% product_warranty.type_text %></span>
                            <br><span>Lỗi thiết bị: <% product_warranty.device_error_name %></span>
                        </td>
                        <td class="v-align-middle" colspan="2">
                            <span class="text-bold" ng-if="!product_warranty.add_serial">Serial: <% product_warranty.serial %></span>
                            <div class="form-group" ng-if="product_warranty.add_serial" ng-disabled='show'>
                                <label class="text-bold">Serial: </label>
                                <input class="form-control" type="text" ng-model="product_warranty.serial" >
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['product_warrantys.' + $index + '.serial']">
                                                <strong><% errors['product_warrantys.' + $index + '.serial'][0] %></strong>
                                </span>
                            </div>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product_warranty.handover_acceptance_record_code %></span>
                        </td>
                        <td class="v-align-middle" colspan="3"></td>
                    </tr>
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.1</td>
                        <td class="text-left v-align-middle text-bold">
                            <b>Công tháo lắp sửa chữa thiết bị</b>
                        </td>
                        <td></td>
                        <td class="text-center v-align-middle"><% product_warranty.qty %></td>
                        <td class="text-center v-align-middle">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="completed_product_warranty<% $index %>" ng-model="product_warranty.is_completed" ng-disabled="show || product_warranty.qty == 0">
                                    <label class="border-checkbox-label m-0" for="completed_product_warranty<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="text-center v-align-middle"><% product_warranty.rate_effort | number %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_warranty.rate_effort_approve" ng-disabled="show" only-number decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_warrantys.' + $index + '.rate_effort_approve']">
                                <strong><% errors['product_warrantys.' + $index + '.rate_effort_approve'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle"><% (product_warranty.rate_effort * product_warranty.benefit_rate) | my_number %></td>
                        <td class="text-center v-align-middle"><% product_warranty.rate_effort_result | my_number %></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control" ng-model="product_warranty.note_approve_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_warrantys.' + $index + '.note_approve_result'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_warranty.note_import_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_warrantys.' + $index + '.note_import_result']">
                                <strong><% errors['product_warrantys.' + $index + '.note_import_result'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Dich vu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                        <td class="v-align-middle text-bold">Danh sách dịch vụ</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="service in product_warranty.services track by $index">
                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.2.<% $index + 1 %></td>
                        <td class="v-align-middle">
                            <span><% service.cost_name %></span>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="service.qty" ng-disabled="show"/>
                        </td>
                        <td class="text-right v-align-middle">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="product_warranty_service<% $index %>" ng-model="service.is_completed" ng-disabled="show || service.qty == 0">
                                    <label class="border-checkbox-label m-0" for="product_warranty_service<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle text-right"><% service.outsourcing_price | number:0 %></td>
                        <td class="v-align-middle">
                            <input type="text" class="form-control text-right" ng-model="service.payed_price" />
                        </td>
                        <td class="v-align-middle">
                            <input class="form-control" ng-model="service.note_approve_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_warrantys.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                            </span>
                        </td>
                        <td class="v-align-middle text-right"><% service.cost_price | number:0 %></td>
                        <td class="v-align-middle text-right"><% service.sell_price | number:0 %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.note_import_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors['product_warrantys.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Vat tu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                        <td class="v-align-middle text-bold">Danh sách vật tư</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="product_item in product_warranty.items track by $index">
                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.3.<% $index + 1 %></td>
                        <td class="v-align-middle"><% product_item.product_name %></td>
                        <td class="v-align-middle"><% product_item.unit_name %></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="product_item.qty" ng-disabled="show" />
                        </td>
                        <td class="text-right v-align-middle">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="product_warranty_item<% $index %>" ng-model="product_item.is_completed" ng-disabled="show || product_item.qty == 0">
                                    <label class="border-checkbox-label m-0" for="product_warranty_item<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle">
                            <input class="form-control" ng-model="product_item.note_approve_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_warrantys.' + parent.$index + '.items.' + $index +'.note_approve_result'][0] %></strong>
                            </span>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>

                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_item.note_import_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_warrantys.' + parent.$index + '.items.' + $index +'.note_import_result'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="form.product_warrantys.length == 0">
                        <td colspan="15">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="5">Tổng công định mức</td>
                        <td class="text-center"><% form.summary.rate_effort.warranty | number %></td>
                        <td class="text-center"><% form.summary.rate_effort.warranty_approve | my_number %></td>
                        <td class="text-center"></td>
                        <td class="text-center"><% form.summary.rate_effort.warranty_result | my_number %></td>
                    </tr>
                    </tbody>
                </table>
                <div class="form-group custom-group">
                    <label class="required-label">File đính kèm : </label>
                    <div class="d-flex flex-wrap">
                        <div class="document-item" ng-repeat="d in form.documents['pw']">
                            <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                <i class="fa fa-times"></i>
                            </a>
                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                        </div>
                        <div class="document-item" ng-repeat="d in addition_attachments['pw']"
                            title="<% d.name ? d.name : 'Chọn file' %>"
                            ng-class="{'error': errors && errors['attachments[pw].' + $index]}">
                            <a href="javascript:void(0)" class="remove" ng-click="removeFile('pw', $index)"><i
                                    class="fa fa-times"></i></a>
                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="pw_document<% $index %>" ng-if="!d.name"></label>
                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="pw_document<% $index %>" ng-if="d.name"></label>
                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                for="pw_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                            <input class="d-none attachments" data-key="pw" data-index="<% $index %>" type="file"
                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="pw_document<% $index %>" name="attachments[pw][]">
                        </div>
                        <div class="document-item" ng-if="!show">
                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                ng-click="addFile('pw')"></a>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']['pw']">
                        <strong><% errors['attachments.pw'][0] %></strong>
                    </span>
                </div>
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
                        <th class="space-normal">SL</th>
                        <th class="space-normal">Đã hoàn thành</th>
                        <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                        <th class="space-normal">Công khoán duyệt</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính (sau khi nhân hệ số)</th>
                        <th class="space-normal">Giá thuê ngoài</th>
                        <th class="space-normal">Giá đề xuất thanh toán</th>
                        <th class="space-normal">Giá duyệt</th>
                        <th class="space-normal">Ghi chú duyệt</th>
                        <th class="space-normal">Định mức giá vốn</th>
                        <th class="space-normal">Giá bán</th>
                        <th class="space-normal">Ghi chú trên phiếu nhập kết quả</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="(indexPR, product_repair) in form.product_repairs track by $index">
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                        <td class="v-align-middle" colspan="9">
                                <span class="text-bold">
                                    <% product_repair.product_name %> - <% product_repair.model_name %> - <% product_repair.product_code %>
                                </span>
                            <br><span>Thiết bị: <% product_repair.type_text %></span>
                            <br><span>Lỗi thiết bị: <% product_repair.device_error_name %></span>
                        </td>
                        <td class="v-align-middle" colspan="2">
                            <span class="text-bold" ng-if="!product_repair.add_serial">Serial: <% product_repair.serial %></span>
                            <div class="form-group" ng-if="product_repair.add_serial" ng-disabled='show'>
                                <label class="text-bold">Serial: </label>
                                <input class="form-control" type="text" ng-model="product_repair.serial" >
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['product_repairs.' + $index + '.serial']">
                                    <strong><% errors['product_repairs.' + $index + '.serial'][0] %></strong>
                                </span>
                            </div>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product_repair.handover_acceptance_record_code %></span>
                        </td>
                        <td class="v-align-middle" colspan="4"></td>
                    </tr>
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.1</td>
                        <td class="text-left v-align-middle text-bold">
                            <b>Công tháo lắp sửa chữa thiết bị</b>
                        </td>
                        <td></td>
                        <td class="text-center v-align-middle"><% product_repair.qty %></td>
                        <td class="text-center v-align-middle">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="product_repair<% indexPR %>" ng-model="product_repair.is_completed" ng-disabled="show || product_repair.qty == 0">
                                    <label class="border-checkbox-label m-0" for="product_repair<% indexPR %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="text-center v-align-middle"><% product_repair.rate_effort | number %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_repair.rate_effort_approve" ng-disabled="show" only-number decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_repairs.' + $index + '.rate_effort_approve']">
                                <strong><% errors['product_repairs.' + $index + '.rate_effort_approve'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle"><% (product_repair.rate_effort * product_repair.benefit_rate) | my_number %></td>
                        <td class="text-center v-align-middle"><% product_repair.rate_effort_result | my_number %></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control" ng-model="product_repair.note_approve_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_repairs.' + $index + '.note_approve_result'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_repair.note_import_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_repairs.' + $index + '.note_import_result']">
                                <strong><% errors['product_repairs.' + $index + '.note_import_result'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    {{-- Dich vu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.2</td>
                        <td class="v-align-middle text-bold">Danh sách dịch vụ</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="(indexS, service) in product_repair.services track by $index">
                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.2.<% $index + 1 %></td>
                        <td class="v-align-middle">
                            <span><% service.cost_name %></span>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="service.qty" ng-disabled="show"/>
                        </td>
                        <td class="text-center v-align-middle">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="product_repair_service<% indexPR %><% indexS %>" ng-model="service.is_completed" ng-disabled="show || service.qty == 0">
                                    <label class="border-checkbox-label m-0" for="product_repair_service<% indexPR %><% indexS %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle text-right"><% service.outsourcing_price %></td>
                        <td class="v-align-middle">
                            <input type="text" class="form-control text-right" ng-model="service.payed_price" ng-disabled="show" ng-change="form.calculateAllServices()"/>
                        </td>
                        @if ($object->canBKSApproveResult())
                            <td class="v-align-middle">
                                <input type="text" class="form-control text-right" ng-model="service.approve_price"/>
                            </td>
                            @else
                            <td class="v-align-middle"><% service.approve_price %></td>
                            @endif
                            <td class="v-align-middle">
                                <input class="form-control" ng-model="service.note_approve_result" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['product_repairs.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle text-right"><% service.cost_price | number:0 %></td>
                            <td class="v-align-middle text-right"><% service.sell_price | number:0 %></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="service.note_import_result" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% errors['product_repairs.' + parent.$index + '.services.' + $index +'.note'][0] %></strong>
                                </span>
                        </td>
                    </tr>
                    {{-- Vat tu --}}
                    <tr>
                        <td class="text-center v-align-middle text-bold"><% $index + 1 %>.3</td>
                        <td class="v-align-middle text-bold">Danh sách vật tư</td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                        <td class="text-center v-align-middle text-bold"></td>
                    </tr>
                    <tr ng-repeat="(indexPI, product_item) in product_repair.items track by $index">
                        <td class="text-center v-align-middle"><% parent.$index + 1 %>.3.<% $index + 1 %></td>
                        <td class="v-align-middle"><% product_item.product_name %></td>
                        <td class="v-align-middle"><% product_item.unit_name %></td>
                        <td class="text-right v-align-middle">
                            <input class="form-control text-center" type="text" ng-model="product_item.qty" ng-disabled="show" />
                        </td>
                        <td class="text-center v-align-middle">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="product_repair_item<% indexPR %><% indexPI %>" ng-model="product_item.is_completed" ng-disabled="show || product_item.qty == 0">
                                    <label class="border-checkbox-label m-0" for="product_repair_item<% indexPR %><% indexPI %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="v-align-middle"></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product_item.note_approve_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['product_repairs.' + parent.$index + '.items.' + $index +'.note_approve_result'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle"></td>
                            <td class="v-align-middle"></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product_item.note_import_result" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['product_repairs.' + parent.$index + '.items.' + $index +'.note_import_result'][0] %></strong>
                                </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="form.product_repairs.length == 0">
                        <td colspan="16">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="5">Tổng công định mức (I)</td>
                        <td class="text-center"><% form.summary.rate_effort.repair | number %></td>
                        <td class="text-center"><% form.summary.rate_effort.repair_approve | my_number %></td>
                        <td class="text-center"></td>
                        <td class="text-center"><% form.summary.rate_effort.repair_result | my_number %></td>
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
                        <th class="space-normal">SL</th>
                        <th class="space-normal">Đã hoàn thành</th>
                        <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                        <th class="space-normal">Công khoán duyệt</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính (sau khi nhân hệ số)</th>
                        <th class="space-normal">Ghi chú duyệt</th>
                        <th class="space-normal">Ghi chú trên phiếu nhập kết quả</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat-start="(indexP, product) in form.extend_products track by $index">
                            <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                            <td class="v-align-middle" colspan="3">
                                <span class="text-bold">
                                    <% product.product_name %> - <% product.model_name %> - <% product.product_code %>
                                </span>
                                <br><span>Thiết bị: <% type_text(product.type) %></span>
                            </td>
                            <td class="v-align-middle" colspan="2">
                                <span class="text-bold" ng-if="!product.add_serial">Serial: <% product.serial %></span>
                                <div class="form-group" ng-if="product.add_serial" ng-disabled='show'>
                                    <label class="text-bold">Serial: </label>
                                    <input class="form-control" type="text" ng-model="product.serial" >
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['extend_products.' + $index + '.serial']">
                                                    <strong><% errors['extend_products.' + $index + '.serial'][0] %></strong>
                                    </span>
                            </div>
                            <br><span>Số BBBGNT hoặc BBXNCV: <% product.handover_acceptance_record_code %></span>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr ng-repeat-start="(indexS, service) in product.services">
                        <td class="text-center v-align-middle"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                        <td class="v-align-middle"><% service.service_name %> (<% service.level_name %>)</td>
                        <td class="v-align-middle">Gói</td>
                        <td class="v-align-middle"><% service.qty %></td>
                        <td class="v-align-middle text-center">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="extend_product_service<% indexP %><% indexS %>" ng-model="service.is_completed" ng-disabled="show || service.qty == 0">
                                    <label class="border-checkbox-label m-0" for="extend_product_service<% indexP %><% indexS %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle text-center">
                            <% service.qty ? (service.rate_effort | number) : 0 %>
                        </td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="service.rate_effort_approve" ng-disabled="show" only-number decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['extend_products.' + parent.$index + '.services.' + $index +'.rate_effort_approve']">
                                <strong><% errors['extend_products.' + parent.$index + '.services.' + $index +'.rate_effort_approve'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle"><% (service.rate_effort * service.benefit_coefficient) | my_number %></td>
                        <td class="text-center v-align-middle"><% service.rate_effort_result | my_number %></td>
                        <td class="v-align-middle">
                            <input class="form-control" ng-model="service.note_approve_result" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['extend_products.' + parent.$index + '.services.' + $index +'.note_approve_result'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle">
                                <input class="form-control" ng-model="service.note_import_result" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['extend_products.' + parent.$index + '.services.' + $index +'.note_import_result'][0] %></strong>
                                </span>
                            </td>
                        </tr>
                        <tr ng-repeat="(indexI, product) in service.products">
                            <td class="text-center v-align-middle"><% $parent.$parent.$index + 1 %>.<% $parent.$index + 1 %>.<% $index + 1 %></td>
                            <td class="v-align-middle">
                                <% product.product_name %> <br>
                                Model: <% product.model_name || product.product.model.name %> <br>
                                Mã hàng: <% product.product_code %> <br>
                            </td>
                            <td class="v-align-middle"><% product.unit_name %></td>
                            <td class="v-align-middle">
                                <input class="form-control text-center " type="text" ng-model="product.qty" ng-disabled="show"/>
                            </td>
                            <td class="text-center v-align-middle">
                                <div class="border-checkbox-section" title="Đã hoàn thành">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="service_product<% indexP %><% indexS %><% indexI %>" ng-model="product.is_completed" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="service_product<% indexP %><% indexS %><% indexI %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td></td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product.note_approve_result" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index +'.note_approve_result'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <input class="form-control" ng-model="product.note_import_result" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['extend_products.' + $parent.$index + '.services.' + $parent.$index + '.products' + $index +'.note_import_result'][0] %></strong>
                                </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="form.extend_products.length == 0">
                        <td colspan="11">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="5">Tổng công định mức (II)</td>
                        <td class="text-center"><% form.summary.rate_effort.maintain | number %></td>
                        <td class="text-center"><% form.summary.rate_effort.maintain_approve | my_number %></td>
                        <td class="text-center"></td>
                        <td class="text-center"><% form.summary.rate_effort.maintain_result | my_number %></td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="5">Tổng công định mức (I + II)</td>
                        <td class="text-center"><% form.summary.rate_effort.repair_maintain | number %></td>
                        <td class="text-center"><% form.summary.rate_effort.repair_maintain_approve | my_number %></td>
                        <td class="text-center"></td>
                        <td class="text-center"><% form.summary.rate_effort.repair_maintain_result | my_number %></td>
                    </tr>
                    </tbody>
                </table>
                <div class="form-group custom-group">
                    <label class="required-label">File đính kèm : </label>
                    <div class="d-flex flex-wrap">
                        <div class="document-item" ng-repeat="d in form.documents['pr']">
                            <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                <i class="fa fa-times"></i>
                            </a>
                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                        </div>
                        <div class="document-item" ng-repeat="d in addition_attachments['pr']"
                            title="<% d.name ? d.name : 'Chọn file' %>"
                            ng-class="{'error': errors && errors['attachments[pr].' + $index]}">
                            <a href="javascript:void(0)" class="remove" ng-click="removeFile('pr', $index)"><i
                                    class="fa fa-times"></i></a>
                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="pr_document<% $index %>" ng-if="!d.name"></label>
                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="pr_document<% $index %>" ng-if="d.name"></label>
                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                for="pr_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                            <input class="d-none attachments" data-key="pr" data-index="<% $index %>" type="file"
                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="pr_document<% $index %>" name="attachments[pr][]">
                        </div>
                        <div class="document-item" ng-if="!show">
                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                ng-click="addFile('pr')"></a>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['attachments.pr'][0] %></strong>
                    </span>
                </div>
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
                        <th class="space-normal">Đã hoàn thành</th>
                        <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                        <th class="space-normal">Công khoán duyệt</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.revenue_costs track by $index">
                            <td class="text-center v-align-middle "><% $index + 1 %></td>
                            <td class="v-align-middle"><% product.cost_name %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section" title="Đã hoàn thành">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="revenue_cost<% $index %>" ng-model="product.is_completed" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="revenue_cost<% $index %>"></label>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle text-right">
                            <% product.rate_effort %>
                        </td>
                        <td class="v-align-middle text-right">
                            <input class="form-control text-right" ng-model="product.rate_effort_approve" ng-disabled="show" only-number decimal-upto-2="2">
                        </td>
                    </tr>
                    <tr ng-if="form.details.length == 0">
                        <td colspan="3">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td class="v-align-middle" colspan="3">Tổng cộng</td>
                        <td class="v-align-middle text-right"><% form.sum_rate_effort_revenue_cost | number %></td>
                    </tr>
                    </tbody>
                </table>
                <div class="form-group custom-group">
                    <label class="required-label">File đính kèm : </label>
                    <div class="d-flex flex-wrap">
                        <div class="document-item" ng-repeat="d in form.documents['rc']">
                            <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                <i class="fa fa-times"></i>
                            </a>
                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                        </div>
                        <div class="document-item" ng-repeat="d in addition_attachments['rc']"
                            title="<% d.name ? d.name : 'Chọn file' %>"
                            ng-class="{'error': errors && errors['attachments[rc].' + $index]}">
                            <a href="javascript:void(0)" class="remove" ng-click="removeFile('rc', $index)"><i
                                    class="fa fa-times"></i></a>
                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="rc_document<% $index %>" ng-if="!d.name"></label>
                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="rc_document<% $index %>" ng-if="d.name"></label>
                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                for="rc_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                            <input class="d-none attachments" data-key="rc" data-index="<% $index %>" type="file"
                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="rc_document<% $index %>" name="attachments[rc][]">
                        </div>
                        <div class="document-item" ng-if="!show">
                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                ng-click="addFile('rc')"></a>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']['rc']">
                        <strong><% errors['attachments.rc'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.assembly_request_id">
            <div class="card-header d-flex align-items-center">
                <h4>C - Lắp đặt bàn giao</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="td-width-300">Hàng hóa <span class="text-danger">(*)</span></th>
                        <th class="space-normal">Model</th>
                        <th class="space-normal">ĐVT</th>
                        <th class="space-normal">Serial </th>
                        <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                        <th class="space-normal">Công khoán duyệt</th>
                        <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                        <th class="space-normal" style="width: 180px">Công khoán duyệt (sau khi nhân hệ số)</th>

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
                        <td class="v-align-middle text-center"><% product.serial %></td>
                        <td class="v-align-middle text-right"><% product.rate_effort | number %></td>
                        <td class="text-center v-align-middle">
                            <input class="form-control" ng-model="product.rate_effort_approve" ng-disabled="show" only-number decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['assembly.' + $index + '.rate_effort_approve']">
                                <strong><% errors['assembly.' + $index + '.rate_effort_approve'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center v-align-middle"><% (product.rate_effort * product.benefit_rate) | my_number %></td>
                        <td class="text-center v-align-middle"><% product.rate_effort_result | my_number %></td>
                    </tr>
                    <tr>
                        <td colspan="9" ng-if="form.assembly.length == 0">
                            Không có dữ liệu
                        </td>
                    </tr>
                    <tr class="text-bold">
                        <td class="v-align-middle" colspan="4">Tổng cộng</td>
                        <td class="v-align-middle text-right"></td>
                        <td class="v-align-middle text-right"><% form.summary.rate_effort.assembly | number %></td>
                        <td class="v-align-middle text-right"><% form.summary.rate_effort.assembly_approve | number %></td>
                        <td class="v-align-middle text-right"></td>
                        <td class="v-align-middle text-center"><% form.summary.rate_effort.assembly_result | number %></td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="form.wr_service_contract_id">
            <div class="card-header d-flex align-items-center">
                <h4>D - Danh sách vật tư bán thêm</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="td-width-300">Tên vật tư <span class="text-danger">(*)</span></th>
                            <th class="space-normal">SL xuất kho</th>
                            <th class="space-normal">SL giao NV kỹ thuật</th>
                            <th class="space-normal">SL bàn giao khách hàng</th>
                            <th class="space-normal">SL NV kỹ thuật cần nhập lại</th>
                            <th class="space-normal">SL phòng cần nhập lại</th>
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
                            <td class="v-align-middle">
                                <input class="form-control" ng-model="product.export_warehouse_qty" ng-disabled="show" />
                            </td>
                            <td><% product.delivery_staff_qty | number:0 %></td>
                            <td><% product.delivery_customer_qty | number:0 %></td>
                            <td><% product.staff_reimport_qty | number:0 %></td>
                            <td><% product.department_reimport_qty | number:0 %></td>
                        </tr>
                        <tr>
                            <td colspan="7" ng-if="form.merchandises.length == 0">
                                Không có dữ liệu
                            </td>
                        </tr>
                        <tr class="text-bold">
                            <td class="v-align-middle" colspan="2">Tổng cộng</td>
                            <td class="v-align-middle text-right"><% form.sum_amount_merchandise_qty | number:0 %></td>
                        </tr>

                    </tbody>
                </table>
                <div class="form-group custom-group">
                    <label class="required-label">File đính kèm : </label>
                    <div class="d-flex flex-wrap">
                        <div class="document-item" ng-repeat="d in form.documents['ie']">
                            <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                <i class="fa fa-times"></i>
                            </a>
                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                        </div>
                        <div class="document-item" ng-repeat="d in addition_attachments['ie']"
                            title="<% d.name ? d.name : 'Chọn file' %>"
                            ng-class="{'error': errors && errors['attachments[ie].' + $index]}">
                            <a href="javascript:void(0)" class="remove" ng-click="removeFile('ie', $index)"><i
                                    class="fa fa-times"></i></a>
                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="ie_document<% $index %>" ng-if="!d.name"></label>
                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="ie_document<% $index %>" ng-if="d.name"></label>
                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                for="ie_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                            <input class="d-none attachments" data-key="ie" data-index="<% $index %>" type="file"
                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="ie_document<% $index %>" name="attachments[ie][]">
                        </div>
                        <div class="document-item" ng-if="!show">
                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                ng-click="addFile('ie')"></a>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['attachments.ie'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>E - CÔNG VIỆC PHỤ</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Tên công việc <span class="text-danger">(*)</span></th>
                        <th class="space-normal td-width-75">Công khoán phụ đề xuất duyệt</th>
                        <th class="space-normal td-width-75">Công khoán duyệt</th>
                        <th class="space-normal">Đã hoàn thành</th>
                        <th class="space-normal td-width-150">Ghi chú</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="work in form.work_p3">
                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                        <td class="v-align-middle">
                            <input class="form-control" type="text" ng-model="work.work_name" ng-disabled="show" />
                        </td>
                        <td class="v-align-middle td-width-75">
                            <input class="form-control text-right" ng-model="work.rate_effort" disabled/>
                        </td>
                        <td class="text-center v-align-middle">
                            <input class="form-control text-right" ng-model="work.rate_effort_approve" ng-disabled="show" only-number decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['work_p3.' + $index + '.rate_effort_approve']">
                                <strong><% errors['work_p3.' + $index + '.rate_effort_approve'][0] %></strong>
                            </span>
                        </td>
                        <td class="v-align-middle text-center">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="work<% $index %>" ng-model="work.is_completed" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="work<% $index %>"></label>
                                </div>
                            </td>
                            <td class="v-align-middle td-width-150">
                                <input class="form-control" ng-model="work.note" ng-disabled="show"/>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" ng-if="form.work_p3.length == 0">
                                Không có dữ liệu
                            </td>
                        </tr>
                        <tr class="text-bold">
                            <td class="v-align-middle" colspan="2">Tổng cộng</td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.work_p3 | number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.work_p3_approve | number %></td>
                            <td class="v-align-middle text-right"></td>
                            <td class="v-align-middle text-center"></td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group custom-group">
                    <label class="required-label">File đính kèm : </label>
                    <div class="d-flex flex-wrap">
                        <div class="document-item" ng-repeat="d in form.documents['w']">
                            <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                <i class="fa fa-times"></i>
                            </a>
                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                        </div>
                        <div class="document-item" ng-repeat="d in addition_attachments['w']"
                            title="<% d.name ? d.name : 'Chọn file' %>"
                            ng-class="{'error': errors && errors['attachments[w].' + $index]}">
                            <a href="javascript:void(0)" class="remove" ng-click="removeFile('w', $index)"><i
                                    class="fa fa-times"></i></a>
                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="w_document<% $index %>" ng-if="!d.name"></label>
                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="w_document<% $index %>" ng-if="d.name"></label>
                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                for="w_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                            <input class="d-none attachments" data-key="w" data-index="<% $index %>" type="file"
                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="w_document<% $index %>" name="attachments[w][]">
                        </div>
                        <div class="document-item" ng-if="!show">
                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                ng-click="addFile('w')"></a>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['attachments.w'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>F - TỔNG HỢP</h4>
            </div>
            <div class="card-header">
                <h4>1. Công khoán được tính</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="td-width-300">Loại công</th>
                            <th class="space-normal">Tổng công khoán đề xuất</th>
                            <th class="space-normal">Công khoán được duyệt</th>
                            <th class="space-normal">Công khoán được duyệt (theo nhóm hàng hóa)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="text-center v-align-middle">1</td>
                            <td class="v-align-middle">Công khoán chính</td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.repair_maintain | my_number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.repair_maintain_approve | my_number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.repair_maintain_result | my_number %></td>
                        </tr>
                        <tr>
                            <td class="text-center v-align-middle">2</td>
                            <td class="v-align-middle">Công khoán phụ</td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.work_p3 | my_number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.work_p3_approve | my_number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.work_p3_result | my_number %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="2" class="v-align-middle">Tổng công định mức (ngày)</td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.total | my_number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.total_approve | my_number %></td>
                            <td class="v-align-middle text-right"><% form.summary.rate_effort.total_result | my_number %></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- <div class="card-header d-flex align-items-center">
                <h4>2. Nhân sự tham gia</h4>
            </div>

            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Đơn giá công: </label>
                            <input class="form-control" type="text" value="<% form.work_price | number %>"  disabled/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hiệu suất công: </label>
                            <input class="form-control" type="text" value="<% form.performent_work | number:2 %>%" disabled/>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="td-width-300">Người thực hiện</th>
                            <th class="space-normal">Hệ số tay nghề</th>
                            <th class="space-normal">Công thực tế</th>
                            <th class="space-normal">Công thực tế quy đổi</th>
                            <th class="space-normal">Tỉ lệ hưởng (%)</th>
                            <th class="space-normal">Số công thực được nhận</th>
                            <th class="space-normal">Tiền công P3</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="item in form.executors">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td class="v-align-middle">
                                <% item.employee_name %>
                            </td>
                            <td class="v-align-middle text-right">
                                <input type="text" class="form-control" ng-model="item.rate_effort" ng-disabled="show"/>
                            </td>
                            <td class="v-align-middle text-right"><% item.real_work | number %></td>
                            <td class="v-align-middle text-right"><% item.real_work_exchange | number %></td>
                            <td class="v-align-middle text-right"><% item.rate_benefit | number %></td>
                            <td class="v-align-middle text-right"><% item.real_work_income | number %></td>
                            <td class="v-align-middle text-right"><% item.work_money_p3 | number %></td>
                        </tr>
                        <tr ng-if="form.executors.length == 0">
                            <td colspan="8">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-header">
                <h4>3. Công đi đường tính P1 + P2</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="td-width-200">
                                Nhân viên <span class="text-danger">(*)</span>
                            </th>
                            <th class="space-normal">Tuyến đường</th>
                            <th class="space-normal td-width-200">Phương tiện</th>
                            <th class="space-normal">Công đi đường</th>
                            <th class="v-align-middle" ng-if="!show">
                                <span class="text-primary cursor-pointer f-14" ng-click="form.chooseEmployee()"><i class="fa fa-plus"></i></span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="work in form.work_p12">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td class="v-align-middle td-width-200">
                                <span><% work.employee_name %></span>
                            </td>
                            <td class="v-align-middle">
                                <select class="form-control" ng-model="work.road_id" ng-change="work.onChange()" ng-disabled="show">
                                    <option value="">Chọn tuyến đường</option>
                                    <option ng-repeat="road in work.roads" ng-value="road.id" ng-selected="work.road_id == road.id">
                                        <% road.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['work_p12.'+ $index +'.road_id'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle td-width-200">
                                <select class="form-control" ng-model="work.transport_type_id" ng-change="work.onChange()" ng-disabled="show">
                                    <option value="">Chọn phương tiện</option>
                                    <option ng-repeat="type in work.types" ng-value="type.id" ng-selected="work.transport_type_id == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['work_p12.'+ $index +'.transport_type_id'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle text-right"><% work.rate_effort | number %></td>
                            <td class="v-align-middle text-center" ng-if="!show">
                                <span class="text-danger cursor-pointer f-14" ng-click="form.removeWorkP12($index)"><i class="fa fa-remove"></i></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" ng-if="form.work_p12.length == 0">
                                Không có dữ liệu
                            </td>
                        </tr>
                        <tr class="text-bold">
                            <td class="v-align-middle" colspan="4">Tổng cộng</td>
                            <td class="v-align-middle text-right"><% form.sum_rate_effort_work_p12 | number:0 %></td>
                            <td class="v-align-middle text-right" ng-if="!show"></td>
                        </tr>

                    </tbody>
                </table>
            </div> --}}

            {{-- tổng hợp dịch vụ trả tiền --}}
            <div ng-if="form.wr_service_contract_id">
                <div class="card-header d-flex align-items-center">
                    <h4>II. Tổng dịch vụ trả tiền</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" class="space-normal">STT</th>
                                <th rowspan="2" class="td-width-300">Tên dịch vụ</th>
                                <th colspan="2" class="space-normal" ng-if="form.has_warranty">Cho bảo hành</th>
                                <th colspan="2" class="space-normal" ng-if="form.has_repair">Cho SC - BH</th>
                                <th colspan="3" class="space-normal">Tổng cộng</th>
                                <th rowspan="2" class="space-normal">Giá đề xuất thanh toán</th>
                                <th rowspan="2" class="space-normal">File đính kèm</th>
                            </tr>
                            <tr>
                                <th ng-if="form.has_warranty">SL giao</th>
                                <th ng-if="form.has_warranty">SL hoàn thành</th>
                                <th ng-if="form.has_repair">SL giao</th>
                                <th ng-if="form.has_repair">SL hoàn thành</th>
                                <th>SL giao</th>
                                <th>SL hoàn thành</th>
                                <th>SL cần giao tiếp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="s in form.all_services">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% s.service_name %></td>
                                <td class="v-align-middle text-center" ng-if="form.has_warranty"><% s.warranty_qty | number %></td>
                                <td class="v-align-middle text-center" ng-if="form.has_warranty"><% s.warranty_qty_complete | number %></td>
                                <td class="v-align-middle text-center" ng-if="form.has_repair"><% s.repair_maintain_qty | number %></td>
                                <td class="v-align-middle text-center" ng-if="form.has_repair"><% s.repair_maintain_qty_complete | number %></td>
                                <td class="v-align-middle text-center"><% s.amount_qty | number %></td>
                                <td class="v-align-middle text-center"><% s.amount_qty_complete | number %></td>
                                <td class="v-align-middle text-center"><% (s.amount_qty - s.amount_qty_complete) | number %></td>
                                <td class="v-align-middle text-center"><% s.payed_price | number %></td>
                                <td class="v-align-middle text-center">
                                    <a href="<% s.attachment %>" ng-if="s.attachment" target="_blank" class="mt-1">Xem File</a>
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="v-align-middle">Tổng cộng</td>
                                <td ng-if="form.has_warranty"></td>
                                <td ng-if="form.has_warranty"></td>
                                <td ng-if="form.has_repair"></td>
                                <td ng-if="form.has_repair"></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="v-align-middle text-center"><% form.service_payed_price | number %></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- tổng hợp vật tư phải giao --}}
            <div ng-if="form.wr_service_contract_id">
                <div class="card-header d-flex align-items-center">
                    <h4>III. Tổng hợp vật tư phải giao</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="space-normal" rowspan="2">STT</th>
                                <th class="td-width-300" rowspan="2">Tên vật tư</th>
                                <th class="space-normal" rowspan="2">ĐVT</th>
                                <th class="space-normal" ng-if="form.has_warranty" colspan="2">SL bảo hành</th>
                                <th class="space-normal" ng-if="form.has_repair" colspan="2">SL SC - BD</th>
                                <th class="space-normal" colspan="2">SL bán thêm</th>
                                <th class="space-normal" colspan="2">Tổng cộng</th>
                            </tr>
                            <tr>
                                <th ng-if="form.has_warranty">SL lấy</th>
                                <th ng-if="form.has_warranty">SL giao lần này</th>
                                <th ng-if="form.has_repair">SL lấy</th>
                                <th ng-if="form.has_repair">SL giao lần này</th>
                                <th>SL lấy</th>
                                <th>SL giao lần này</th>
                                <th>SL lấy</th>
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
                                <td class="v-align-middle text-right" ng-if="form.has_warranty"><% item.warranty_qty | number %></td>
                                <td class="v-align-middle text-right" ng-if="form.has_warranty"><% item.delivery_customer_warranty_qty | number %></td>
                                <td class="v-align-middle text-right" ng-if="form.has_repair"><% item.repair_maintain_qty | number %></td>
                                <td class="v-align-middle text-right" ng-if="form.has_repair"><% item.delivery_customer_repair_maintain_qty | number %></td>
                                <td class="v-align-middle text-right"><% item.merchandise_qty | number %></td>
                                <td class="v-align-middle text-right"><% item.delivery_customer_merchandise_qty | number %></td>
                                <td class="v-align-middle text-right"><% item.amount_qty | number %></td>
                                <td class="v-align-middle text-right"><% item.amount_delivery_customer_qty | number %></td>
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

            {{-- tổng hợp chi phí --}}
            {{-- <div ng-if="form.wr_service_contract_id">
                <div class="card-header d-flex align-items-center">
                    <h4>IV - Tổng hợp chi phí</h4>
                </div>
                <div ng-if="form.delivery_costs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>1 - Chi phí vận chuyển</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên chi phí</th>
                                <th class="space-normal">Chi phí dự kiến</th>
                                <th class="space-normal">Chi phí thực tế</th>
                                <th class="space-normal">Chi phí đề xuất thanh toán</th>
                                <th class="space-normal">Chi phí duyệt</th>
                                <th class="space-normal">Ghi chú trên phiếu nhập kết quả</th>
                                <th class="space-normal">Ghi chú duyệt</th>
                                <th class="space-normal">File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="cost in form.delivery_costs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% cost.cost_name %></td>
                                <td class="v-align-middle text-right"><% cost.total_price | number %></td>
                                <td class="v-align-middle text-right"><% cost.real_price | number %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="cost.suggest_price" ng-disabled="show" />
                                </td>
                                @if($object->canBKSApproveResult())
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="cost.approve_price" />
                                </td>
                                @else
                                <td class="v-align-middle"><% cost.approve_price %></td>
                                @endif
                                <td class="v-align-middle"><% cost.note_import_result %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="cost.note_approve_result" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0" title="<% cost.file_name ? cost.file_name : 'Chọn file' %>" ng-if="!show">
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="dcost_document<% $index %>" ng-if="!cost.file_name"
                                                title="Chọn file"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="dcost_document<% $index %>" ng-if="cost.file_name"
                                                title="Chọn file"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="dcost_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                            <input class="d-none dcost_attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx"
                                                id="dcost_document<% $index %>">
                                        </div>
                                        <a href="<% cost.attachment %>" ng-if="cost.attachment" target="_blank" class="mt-1">Xem File</a>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['delivery_costs.' + $index + '.attachment']">
                                        <strong><% errors['delivery_costs.' + $index + '.attachment'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-if="form.delivery_costs.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="text-center">Tổng cộng (1)</td>
                                <td class="text-right"><% form.summary_costs.delivery_costs.expected_price | number %></td>
                                <td class="text-right"><% form.summary_costs.delivery_costs.real_price | number %></td>
                                <td class="text-right"><% form.summary_costs.delivery_costs.suggest_price | number %></td>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div ng-if="form.other_costs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>2 - Chi phí khác</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên chi phí</th>
                                <th class="space-normal">Chi phí dự kiến</th>
                                <th class="space-normal">Chi phí thực tế</th>
                                <th class="space-normal">Chi phí đề xuất thanh toán</th>
                                <th class="space-normal">Chi phí duyệt</th>
                                <th class="space-normal">Ghi chú trên phiếu nhập kết quả</th>
                                <th class="space-normal">Ghi chú duyệt</th>
                                <th class="space-normal">File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="cost in form.other_costs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% cost.cost_name %></td>
                                <td class="v-align-middle text-right"><% cost.total_price | number %></td>
                                <td class="v-align-middle text-right"><% cost.real_price | number %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="cost.suggest_price" ng-disabled="show" />
                                </td>
                                @if($object->canBKSApproveResult())
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="cost.approve_price" />
                                </td>
                                @else
                                <td class="v-align-middle"><% cost.approve_price %></td>
                                @endif
                                <td class="v-align-middle"><% cost.note_import_result %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="cost.note_approve_result" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0" title="<% cost.file_name ? cost.file_name : 'Chọn file' %>" ng-if="!show">
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="ocost_document<% $index %>" ng-if="!cost.file_name"
                                                title="Chọn file"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="ocost_document<% $index %>" ng-if="cost.file_name"
                                                title="Chọn file"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="ocost_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                            <input class="d-none ocost_attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx"
                                                id="ocost_document<% $index %>">
                                        </div>
                                        <a href="<% cost.attachment %>" ng-if="cost.attachment" target="_blank" class="mt-1">Xem File</a>
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['other_costs.' + $index + '.attachment']">
                                        <strong><% errors['other_costs.' + $index + '.attachment'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-if="form.other_costs.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <tr class="text-bold">
                                    <td colspan="2" class="text-center">Tổng cộng (2)</td>
                                    <td class="text-right"><% form.summary_costs.other_costs.expected_price | number %></td>
                                    <td class="text-right"><% form.summary_costs.other_costs.real_price | number %></td>
                                    <td class="text-right"><% form.summary_costs.other_costs.suggest_price | number %></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tr>
                            <tr class="text-bold">
                                <tr class="text-bold">
                                    <td colspan="2" class="text-center">Tổng cộng (1 + 2)</td>
                                    <td class="text-right"><% form.summary_costs.total.expected_price | number %></td>
                                    <td class="text-right"><% form.summary_costs.total.real_price | number %></td>
                                    <td class="text-right"><% form.summary_costs.total.suggest_price | number %></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="card-header d-flex align-items-center">
                        <h4>Ghi chú duyệt</h4>
                    </div>
                    <div class="card-block">
                        <textarea class="form-control" ng-model="form.approve_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['approve_comment'][0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-header d-flex align-items-center">
                        <h4>Ghi chú BKS duyệt</h4>
                    </div>
                    <div class="card-block">
                        <textarea class="form-control" ng-model="form.bks_approve_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['bks_approve_comment'][0] %></strong>
                        </span>
                    </div>
                </div>

            </div>

        </div>


    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(3)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show && (form.assembly_request_id || form.assign_other_request_id)" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
            <button ng-if="!show && form.wr_service_contract_id" type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
            <button ng-if="!show" type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @if ($object->canAccountingService())
                <a href="{{ route('WrAccountingService.create').'?wr_approve_result_id='.  $object->id }}" class="btn btn-success btn-cons">
                    Hạch toán dịch vụ
                </a>
                {{-- <button type="button" class="btn btn-danger btn-cons" ng-click="unApprove()"
                        ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button> --}}
            @endif
            <a href="{{ route('WrApproveResults.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="modal fade" id="checkProductExportError" role="dialog" aria-labelledby="checkProductExportError"
            aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 class="semi-bold">Cảnh báo !</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr ng-repeat="message in data_errors">
                                <td class="vertical-align-middle word-break"><% $index + 1 %>.&nbsp;</td>
                                <td class="vertical-align-middle word-break" ng-bind-html="trustAsHtml(message)"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchEmployee')
