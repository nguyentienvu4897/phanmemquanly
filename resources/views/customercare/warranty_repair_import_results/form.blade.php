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
            <!-- <div class="card-header">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phiếu giao việc</label>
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
                            <label class="form-label required-label">Khách hàng</label>
                            <input type="text" class="form-control" placeholder="Khách hàng..."
                                value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                        </div>
                    </div>
                </div>
            </div> -->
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
                                <label class="form-label required-label">Phiếu giao việc</label>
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
                                <label class="form-label required-label">Khách hàng</label>
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    value="<% form.customer_code %> - <% form.customer_name %>" disabled>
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
                                <td class="text-center space-normal">
                                    <input class="form-control hourPicker" ng-change="calculateHourDifferenceAfterChange(p)" type="text" ng-model="p.checkin_actual" ng-disabled="show || p.checkin" />
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['wr_assign_task_timesheet.' + $index + '.checkin_actual']">
                                          <strong><% errors['wr_assign_task_timesheet.' + $index + '.checkin_actual'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center space-normal">
                                    <input class="form-control hourPicker"  ng-change="calculateHourDifferenceAfterChange(p)" type="text" ng-model="p.checkout_actual" ng-disabled="show || p.checkout" />
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['wr_assign_task_timesheet.' + $index + '.checkout_actual']">
                                          <strong><% errors['wr_assign_task_timesheet.' + $index + '.checkout_actual'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center space-normal"><% p.time_actual %></td>
                            </tr>
                        </tbody>
                    </table>
                    <div>
                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['wr_assign_task_timesheet']">
                                          <strong><% errors['wr_assign_task_timesheet'][0] %></strong>
                                    </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card" ng-if="form.wr_service_contract_id">
            <div class="card-header d-flex align-items-center">
                <h4>A - TÍNH CÔNG BẢO HÀNH SỬA CHỮA</h4>
            </div>
            <div class="row">
                <div class="col-md-12" ng-if="form.product_warrantys.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>I - Bảo hành</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Nội dung công việc</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Serial</th>
                                <th class="space-normal">Đã hoàn thành</th>
                                <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                                <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                                <th>Ghi chú</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="p in form.product_warrantys">
                                <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <span class="text-bold"><% p.product_name %></span>
                                    <div>Lỗi thiết bị: <% p.device_error_name %></div>
                                </td>
                                <td class="v-align-middle"><% p.model_name %></td>

                                <td class="v-align-middle">
                                    <input class="form-control product-name" type="text" ng-model="p.serial" ng-change="p.changeSerial(p)" ng-blur="p.chooseSerial(p)" ng-disabled="show">
                                    <div class='product-attributes d-none'>
                                        <div style='max-width: 300px'>
                                            <div class='mb-2'><u><b>Serial từ hợp đồng:</b></u></div><% p.serial_old %>
                                        </div>
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['product_warrantys.' + $index + '.serial'] && p.list_device_error_name">
                                    <strong><% errors['product_warrantys.' + $index + '.serial'][0] %></strong>
                                </td>
                                <td class="v-align-middle text-center">
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="completed_product_warranty<% $index %>" ng-model="p.is_completed" ng-disabled="show" ng-change="p.chooseSerial(p)">
                                            <label class="border-checkbox-label m-0" for="completed_product_warranty<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle text-center"><% p.rate_effort | number %></td>
                                <td class="v-align-middle text-center"><% (p.rate_effort * p.benefit_rate) | my_number %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="p.note" ng-disabled="show" />
                                </td>
                            </tr>
                            <tr ng-if="form.product_warrantys.length == 0">
                                <td colspan="8">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="5" class="text-center">Tổng công được tính</td>
                                <td class="text-center"><% form.amount_rate_effort_product_warranty | number %></td>
                                <td class="text-center"><% form.amount_rate_effort_benefit_product_warranty | my_number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>

                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm : </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents['pw']">
                                    <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'pw')">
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
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments.pw']">
                                <strong><% errors['attachments.pw'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-12" ng-if="form.product_repairs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>I - Sửa chữa - Bảo dưỡng</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Nội dung công việc</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Serial</th>
                                <th class="space-normal">Đã hoàn thành</th>
                                <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                                <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                                <th>Ghi chú</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="p in form.product_repairs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <span class="text-bold"><% p.product_name %></span>
                                    <div ng-if="p.list_device_error_name">Lỗi thiết bị: <% p.list_device_error_name %></div>
                                </td>
                                <td class="v-align-middle"><% p.model_name %></td>
                                <td class="v-align-middle">
                                    <input class="form-control product_name" type="text" ng-model="p.serial" ng-change="form.changeSerial(p)" ng-blur="p.chooseSerial(p)" ng-disabled="show">
                                    <div class='product-attributes d-none'>
                                        <div style='max-width: 300px'>
                                            <div class='mb-2'><span>Serial từ hợp đồng: </span><br><b><% p.serial_old %></b></div>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['product_repairs.' + $index + '.serial']">
                                    <strong><% errors['product_repairs.' + $index + '.serial'][0] %></strong>
                                </span>
                                </td>
                                <td class="v-align-middle text-center">
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="pr_completed<% $index %>" ng-model="p.is_completed" ng-disabled="show" ng-change="p.chooseSerial(p)">
                                            <label class="border-checkbox-label m-0" for="pr_completed<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle text-center"><% p.rate_effort | number %></td>
                                <td class="v-align-middle text-center"><% (p.rate_effort * p.benefit_rate) | my_number %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="p.note" ng-disabled="show" />
                                </td>
                            </tr>
                            <tr ng-if="form.product_repairs.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="5" class="text-center">Tổng công được tính</td>
                                <td class="text-center"><% form.amount_rate_effort_product_repair | number %></td>
                                <td class="text-center"><% form.amount_rate_effort_benefit_product_repair | my_number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm : </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents['pr']">
                                    <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'pr')">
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
            </div>
        </div>

        <div class="card" ng-if="form.assembly_request_id">
            <div class="card-header d-flex align-items-center">
                <h4>A - TÍNH CÔNG LẮP ĐẶT BÀN</h4>
            </div>
            <div class="row">
                <div class="col-md-12" ng-if="form.product_assembly.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>I - Lắp đặt, bàn giao</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Nội dung công việc</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Serial</th>
                                <th class="space-normal">Đã hoàn thành
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="assembly_completed" ng-model="form.assembly_completed" ng-change="form.changeAllAssemblyCompleted()" ng-disabled="show">
                                            <label class="border-checkbox-label m-0" for="assembly_completed"></label>
                                        </div>
                                    </div>
                                </th>
                                <th class="space-normal" style="width: 180px">Công khoán đề xuất duyệt (theo phiếu nhập kết quả)</th>
                                <th class="space-normal" style="width: 180px">Công khoán được tính dự kiến</th>
                                <th>Ghi chú</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="p in form.product_assembly">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <span class="text-bold"><% p.product_name %></span>
                                </td>
                                <td class="v-align-middle"><% p.model_name %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="p.serial" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['product_assembly.' + $index + '.serial']">
                                    <strong><% errors['product_assembly.' + $index + '.serial'][0] %></strong>
                                </span>
                                </td>
                                <td class="v-align-middle text-center">
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="pa_completed<% $index %>" ng-model="p.is_completed" ng-disabled="show" ng-change="p.changeAssemblyCompleted()">
                                            <label class="border-checkbox-label m-0" for="pa_completed<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle text-center"><% p.rate_effort | number %></td>
                                <td class="v-align-middle text-center"><% (p.rate_effort * p.benefit_rate) | my_number %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="p.note" ng-disabled="show"/>
                                </td>
                            </tr>
                            <tr ng-if="form.product_assembly.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="5" class="text-center">Tổng công được tính</td>
                                <td class="text-center"><% form.amount_rate_effort_product_assembly | number %></td>
                                <td class="text-center"><% form.amount_rate_effort_benefit_product_assembly | my_number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm : </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents['pa']">
                                    <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'pa')">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments['pa']"
                                    title="<% d.name ? d.name : 'Chọn file' %>"
                                    ng-class="{'error': errors && errors['attachments[pa].' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile('pa', $index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="pa_document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="pa_document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                        for="pa_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-key="pa" data-index="<% $index %>" type="file"
                                        accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="pa_document<% $index %>" name="attachments[pa][]">
                                </div>
                                <div class="document-item" ng-if="!show">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile('pa')"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['attachments.pa'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.assign_other_request_id">
            <div class="card-header d-flex align-items-center">
                <h4>A - TÍNH CÔNG DỊCH VỤ ĐÍNH KÈM</h4>
            </div>
            <div class="row">
                <div class="col-md-12" ng-if="form.revenue_costs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>I - Dịch vụ đính kèm</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Nội dung công việc</th>
                                <th class="space-normal">Đã hoàn thành</th>
                                <th class="space-normal">Công khoán đề xuất duyệt</th>
                                <th>Ghi chú</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="p in form.revenue_costs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <span class="text-bold"><% p.cost_name %></span>
                                </td>

                                <td class="v-align-middle text-center">
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="rc_completed<% $index %>" ng-model="p.is_completed" ng-disabled="show">
                                            <label class="border-checkbox-label m-0" for="rc_completed<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle text-center"><% p.rate_effort | number %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="p.note" ng-disabled="show"/>
                                </td>
                            </tr>
                            <tr ng-if="form.revenue_costs.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="3" class="text-center">Tổng công được tính</td>
                                <td class="text-center"><% form.amount_rate_effort_revenue_cost | number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm : </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents['rc']">
                                    <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'rc')">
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
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['attachments.rc'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="row">
                <div class="col-md-12">
                    <div class="card-header d-flex align-items-center">
                        <h4>II - Công việc phụ</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên công việc <span class="text-primary cursor-pointer f-14" ng-click="form.addWorkP3()"><i class="fa fa-plus"></i></span></th>
                                <th class="space-normal">Đã hoàn thành</th>
                                <th class="space-normal">Công khoán đề xuất duyệt</th>
                                <th class="space-normal">Ghi chú</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="w in form.works">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle" ng-if="!w.new">
                                    <% w.work_name %>
                                </td>
                                <td class="v-align-middle" ng-if="w.new">
                                    <div class="d-flex align-items-center">
                                        <input class="form-control" ng-model="w.work_name" ng-disabled="show" />
                                        <a href="javascript:void(0)" ng-if="w.new" class="fa fa-remove text-danger ml-2" ng-click="form.removeWorkP3($index)"></a>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['works.' + $index + '.work_name'][0] %></strong>
                                    </span>
                                </td>
                                <td class="v-align-middle text-center" ng-if="!w.new">
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="w_completed<% $index %>" ng-model="w.is_completed" ng-disabled="show">
                                            <label class="border-checkbox-label m-0" for="w_completed<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle text-center" ng-if="w.new">
                                    <div class="border-checkbox-section" title="Đã hoàn thành">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="w_completed<% $index %>" ng-model="w.is_completed" ng-checked="w.new" disabled>
                                            <label class="border-checkbox-label m-0" for="w_completed<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle text-center" ng-if="!w.new"><% w.rate_effort | number %></td>
                                <td class="v-align-middle text-center" ng-if="w.new">
                                    <input class="form-control text-right" ng-model="w.rate_effort" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="w.note" ng-disabled="show" />
                                </td>
                            </tr>
                            <tr ng-if="form.works.length == 0">
                                <td colspan="5">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold text-center">
                                <td colspan="3">Tổng công phụ được tính</td>
                                <td class="text-center"><% form.amount_rate_effort_work | number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm : </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents['w']">
                                    <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'w')">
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
                <div class="col-md-12">
                    <div class="card-header d-flex align-items-center">
                        <h4>III - Tổng hợp công khoán được tính</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Loại công</th>
                                <th class="space-normal">Tổng công khoán đề xuất</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center v-align-middle">1</td>
                                <td class="v-align-middle">Công khoán chính</td>
                                <td class="v-align-middle text-center"><% form.rate_effort_main | number %></td>
                            </tr>
                            <tr>
                                <td class="text-center v-align-middle">2</td>
                                <td class="v-align-middle">Công khoán phụ</td>
                                <td class="v-align-middle text-center"><% form.rate_effort_support | number %></td>
                            </tr>
                            <tr class="text-bold">
                                <td class="text-center" colspan="2">Tổng công định mức (ngày)</td>
                                <td class="text-center"><% form.sum_rate_effort_expected | number %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="col-md-12">
                    <div class="card-header d-flex align-items-center">
                        <h4>VI - Nhân sự tham gia</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Người thực hiện</th>
                                <th class="space-normal">Hệ số tay nghề</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="executor in form.executors">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% executor.employee_name %></td>
                                <td class="v-align-middle">
                                    <input type="text" class="form-control" ng-model="executor.rate_effort" ng-disabled="show" />
                                </td>
                            </tr>
                            <tr ng-if="form.executors.length == 0">
                                <td colspan="3">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div> --}}
            </div>
        </div>

        <div class="card" ng-if="form.wr_service_contract_id && (form.item_warrantys.length > 0 || form.item_repairs.length > 0 || form.item_extends.length > 0)">
            <div class="card-header d-flex align-items-center">
                <h4>B - DANH SÁCH GIAO NHẬN VẬT TƯ</h4>
            </div>
            <div class="row">
                <div class="col-md-12" ng-if="form.item_warrantys.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>I - Cho bảo hành</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên vật tư</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Mã hàng</th>
                                <th class="space-normal">ĐVT</th>
                                <th class="space-normal">Số lượng lấy</th>
                                <th class="space-normal">Số lượng giao cho khách</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="item in form.item_warrantys">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle text-bold"><% item.product_name %></td>
                                <td class="v-align-middle"><% item.model_name %></td>
                                <td class="v-align-middle"><% item.product_code %></td>
                                <td class="v-align-middle"><% item.unit_name %></td>
                                <td class="v-align-middle"><% item.qty %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="item.delivery_qty" ng-disabled="show" />

                                </td>
                            </tr>
                            <tr ng-if="form.item_warrantys.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-12" ng-if="form.item_repairs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>II - Cho sửa chữa - Bảo dưỡng</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên vật tư</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Mã hàng</th>
                                <th class="space-normal">ĐVT</th>
                                <th class="space-normal">Số lượng lấy</th>
                                <th class="space-normal">Số lượng giao cho khách</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="item in form.item_repairs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle text-bold"><% item.product_name %></td>
                                <td class="v-align-middle"><% item.model_name %></td>
                                <td class="v-align-middle"><% item.product_code %></td>
                                <td class="v-align-middle"><% item.unit_name %></td>
                                <td class="v-align-middle"><% item.qty %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="item.delivery_qty" ng-disabled="show"/>
                                </td>
                            </tr>
                            <tr ng-if="form.item_repairs.length == 0">
                                <td colspan="7">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm : </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents['ir']">
                                    <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'ir')">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments['ir']"
                                    title="<% d.name ? d.name : 'Chọn file' %>"
                                    ng-class="{'error': errors && errors['attachments[ir].' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile('ir', $index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="ir_document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="ir_document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                        for="ir_document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-key="ir" data-index="<% $index %>" type="file"
                                        accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="ir_document<% $index %>" name="attachments[ir][]">
                                </div>
                                <div class="document-item" ng-if="!show">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile('ir')"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors['attachments.ir'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12" ng-if="form.item_extends.length > 0">
                <div class="card-header d-flex align-items-center" >
                    <h4>III - Hàng bán thêm</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="space-normal">Tên vật tư</th>
                            <th class="space-normal">Model</th>
                            <th class="space-normal">Mã hàng</th>
                            <th class="space-normal">ĐVT</th>
                            <th class="space-normal">Số lượng lấy</th>
                            <th class="space-normal">Số lượng giao cho khách</th>
                        </tr>
                        </thead>
                        <tbody >
                        <tr ng-repeat="item in form.item_extends">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td class="v-align-middle text-bold"><% item.product_name %></td>
                            <td class="v-align-middle"><% item.model_name %></td>
                            <td class="v-align-middle"><% item.product_code %></td>
                            <td class="v-align-middle"><% item.unit_name %></td>
                            <td class="v-align-middle"><% item.qty %></td>
                            <td class="v-align-middle">
                                <input class="form-control" ng-model="item.delivery_qty" ng-disabled="show"/>
                            </td>
                        </tr>
                        <tr ng-if="form.item_extends.length == 0">
                            <td colspan="7">
                                Không có dữ liệu
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="form-group custom-group">
                        <label class="required-label">File đính kèm : </label>
                        <div class="d-flex flex-wrap">
                            <div class="document-item" ng-repeat="d in form.documents['ie']">
                                <a ng-if="!show" href="javascript:void(0)" class="remove" ng-click="deleteFile(d, 'ie')">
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
        </div>

        <div class="card"  ng-if="form.wr_service_contract_id && (form.service_warrantys.length > 0 || form.service_repairs.length > 0)">
            <div class="card-header d-flex align-items-center">
                <h4 ng-if="form.wr_service_contract_id && (form.item_warrantys.length > 0 || form.item_repairs.length > 0 || form.item_extends.length > 0)">C - DANH SÁCH DỊCH VỤ TRẢ TIỀN</h4>
                <h4 ng-if="form.wr_service_contract_id && (form.item_warrantys.length == 0 || form.item_repairs.length == 0 || form.item_extends.length == 0)">B - DANH SÁCH VỤ TRẢ TIỀN</h4>
            </div>
            <div class="row">
                <div class="col-md-12" ng-if="form.service_warrantys.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>I - Cho bảo hành</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên dịch vụ</th>
                                <th class="space-normal">Serial thiết bị</th>
                                <th class="space-normal">Giá làm thực tế</th>
                                <th class="space-normal">File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="s in form.service_warrantys">
                                <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                <td class="v-align-middle"><% s.service_name %></td>
                                <td class="v-align-middle"><% s.serial %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="s.price" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0" title="<% s.file_name ? s.file_name : 'Chọn file' %>" ng-if="!show">
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="sw_document<% $index %>" ng-if="!s.file_name"
                                                title="Chọn file"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="sw_document<% $index %>" ng-if="s.file_name"
                                                title="Chọn file"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="sw_document<% $index %>"><% s.file_name ? s.file_name : 'Chọn file' %></label>
                                            <input class="d-none sw_attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx"
                                                id="sw_document<% $index %>">
                                        </div>
                                        <a href="<% s.attachment %>" ng-if="s.attachment" target="_blank" class="mt-1">Xem File</a>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['service_warrantys.' + $index + '.attachment']">
                                        <strong><% errors['service_warrantys.' + $index + '.attachment'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-if="form.service_warrantys.length == 0">
                                <td colspan="5">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="3" class="text-center">Tổng cộng</td>
                                <td class="text-right"><% form.sum_price_service_warranty | number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-12" ng-if="form.service_repairs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>II - Cho sửa chữa</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên dịch vụ</th>
                                <th class="space-normal">Serial thiết bị</th>
                                <th class="space-normal">Giá làm thực tế</th>
                                <th class="space-normal">File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="s in form.service_repairs">
                                <td class="text-center v-align-middle text-bold"><% $index + 1 %></td>
                                <td class="v-align-middle"><% s.service_name %></td>
                                <td class="v-align-middle"><% s.serial %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="s.price" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0" title="<% s.file_name ? s.file_name : 'Chọn file' %>" ng-if="!show">
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="sr_document<% $index %>" ng-if="!s.file_name"
                                                title="Chọn file"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="sr_document<% $index %>" ng-if="s.file_name"
                                                title="Chọn file"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="sr_document<% $index %>"><% s.file_name ? s.file_name : 'Chọn file' %></label>
                                            <input class="d-none sr_attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx"
                                                id="sr_document<% $index %>">
                                        </div>
                                        <a href="<% s.attachment %>" ng-if="s.attachment" target="_blank" class="mt-1">Xem File</a>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['service_repairs.' + $index + '.attachment']">
                                        <strong><% errors['service_repairs.' + $index + '.attachment'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-if="form.service_repairs.length == 0">
                                <td colspan="5">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="3" class="text-center">Tổng cộng</td>
                                <td class="text-right"><% form.sum_price_service_repair | number %></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- <div class="card-header d-flex align-items-center">
                <h4>III - Các chi phí liên quan</h4>
            </div>
            <div class="row">
                <div class="col-md-6" ng-if="form.delivery_costs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>1 - Chi phí vận chuyển</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên chi phí</th>
                                <th class="space-normal">Chi phí thực tế</th>
                                <th class="space-normal">Ghi chú</th>
                                <th class="space-normal">File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="cost in form.delivery_costs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% cost.cost_name %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="cost.price" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="cost.note" ng-disabled="show" />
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
                                <td colspan="5">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="text-center">Tổng cộng (1)</td>
                                <td class="text-right"><% form.sum_delivery_cost | number %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6" ng-if="form.other_costs.length > 0">
                    <div class="card-header d-flex align-items-center">
                        <h4>2 - Chi phí khác</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="space-normal">STT</th>
                                <th class="space-normal">Tên chi phí</th>
                                <th class="space-normal">Chi phí thực tế</th>
                                <th class="space-normal">Ghi chú</th>
                                <th class="space-normal">File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody >
                            <tr ng-repeat="cost in form.other_costs">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% cost.cost_name %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="cost.price" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="cost.note" ng-disabled="show" />
                                </td>
                                <td class="v-align-middle">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0" title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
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
                                <td colspan="5">
                                    Không có dữ liệu
                                </td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="text-center">Tổng cộng (2)</td>
                                <td class="text-right"><% form.sum_other_cost | number %></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="2" class="text-center">Tổng cộng (1 + 2)</td>
                                <td class="text-right"><% form.total_cost | number %></td>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> --}}
        </div>

        @if (isset($object) && $object->canApproveResult())
            <div class="card" ng-if="show">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment">
                        </textarea>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['approve_comment']">
                            <strong><% errors['approve_comment'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        @else
            <div class="card" ng-if="show && form.approve_comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment" disabled>
                        </textarea>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi duyệt
            </button>
            @if (isset($object) && $object->canApproveResult())
                <button ng-if="show" type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                        ng-disabled="loading">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Không duyệt
                </button>
                <a href=" {{ route('WrApproveResults.create') . '?wr_import_result_id='.$object->id }}" title="Duyệt kết quả" class="btn btn-success btn-cons">
                    Duyệt kết quả
                </a>
            @endif
            <a href="{{ route('WrImportResults.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="modal fade" id="chooseSerialChange" role="dialog" aria-labelledby="chooseSerialChange"
            aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 id="searchProductLabel" class="semi-bold">Chọn serial cần ngưng</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Chọn serial</label>
                        <select class="form-control select2-in-modal select-change-serial" ng-model="change_serial_id"  ng-change="form.needChangeSerial(change_serial_id, form.product_current)">
                            <option value="">Chọn serial</option>
                            <option ng-value="s.id" ng-repeat="s in form.product_current.serials">
                                <% s.serial %>
                            </option>
                        </select>
                    </div>
                    <div class="text-danger">Lưu ý: <i>Nếu không chọn serial nào thì mặc định sẽ ngưng serial trên hợp đồng</i></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng
                    </button>
                </div>
            </div>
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
