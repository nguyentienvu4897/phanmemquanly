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
                            <label class="form-label">Phiếu yêu cầu</label>
                            <div class="input-group mb-0">
                                <div class="form-control">
                                    <a href="/admin/customer-care/warranty_repair_requests/<% form.wr_request_id %>/show"
                                        target="_blank">
                                        <% form.wr_request_code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người yêu cầu</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người yêu cầu..."
                                    value="<% form.requester %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng yêu cầu</label>
                            <input class="form-control" type="text" ng-value="form.request_department_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày nhận yêu cầu</label>
                            <input class="form-control" type="text" value="<% form.request_received_time ? (form.request_received_time | toDate | date:'dd/MM/yyyy') : '' %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    value="<% form.customer_code %> - <% form.customer_name %>"
                                    disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người liên hệ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                    ng-value="form.customer_contact_name" disabled>
                                <span class="input-group-btn">
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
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
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Danh sách thiết bị cần kiểm tra sửa chữa - bảo hành</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th class="space-normal">STT</th>
                            <th class="td-width-200">Tên hàng hóa <span class="text-danger">(*)</span></th>
                            <th class="space-normal">Thương hiệu</th>
                            <th class="space-normal">Model</th>
                            <th class="space-normal">Serial</th>
                            <th class="space-normal">Số BBBGNT hoặc BBXNCV</th>
                            <th class="td-width-200">Nội dung yêu cầu</th>
                            <th class="td-width-300">Nguyên nhân <span class="text-danger">(*)</span></th>
                            <th class="td-width-250">Hành động <span class="text-danger">(*)</span></th>
                            <th class="space-normal">File đính kèm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products track by $index">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td ng-if='product.type != "new"' class="v-align-middle">
                                <% product.product_no_sale_name || product.product_name %> <br>
                                <span ng-if="product.product_no_sale_name" style="font-weight: bold">Thiết bị tương đương: <% product.product_name  %></span>
                            </td>
                            <td ng-if='product.type == "new"' class="v-align-middle td-width-200">
                                <% product.product_name %>
                                <span class="cursor-pointer ml-1 f-14 text-primary" ng-if="!show"><i class="fa fa-edit"
                                        ng-click="setCurrentIndexProduct($index);searchProduct();"></i></span>
                            </td>
                            <td class="v-align-middle"><% product.product_no_sale_name ? '' : product.brand_name %></td>
                            <td class="v-align-middle"><%  product.product_no_sale_name ? '' : product.model_name %></td>
                            <td class="v-align-middle">
                                <% product.serial %>
                            </td>
                            <td class="v-align-middle">
                                <span class="cursor-pointer text-primary" ng-if="product.handover_acceptance_record_code " ng-click="product.can_update = 1">
                                    <% product.handover_acceptance_record_code %>
                                </span>
                                <input ng-if="(!product.handover_acceptance_record_code || product.can_update == 1) && !show" class="form-control" ng-model="product.handover_acceptance_record_code" ng-blur="product.can_update = 0" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.handover_acceptance_record_code'][0] %></strong>
                                </span>
                            </td>

                            <td class="v-align-middle">
                                <textarea class="form-control" ng-model="product.request_description" ng-disabled="show"></textarea>
                            </td>
                            <td class="v-align-middle td-width-200">
                                <select multiple="multiple" class="form-control select2 device_error_<% $index %>" ng-model="product.device_error_id" ng-disabled="show">
                                    <option ng-repeat="s in product.device_errors" value="<% s.id %>"
                                        ng-selected="arrayInclude(product.device_error_id, s.id)"><% s.name %></option>
                                </select>

                                <button type="button" class="btn btn-link btn-mini d-block product-note" ng-if="!show"
                                        ng-click="openModalCreateDeviceError(product)" >
                                    <i class="fa fa-plus"></i> Thêm nhanh
                                </button>

                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.device_error_id']">
                                    <strong><% errors['products.' + $index + '.device_error_id'][0] %></strong>
                                </span>
                            </td>

                            <td class="v-align-middle td-width-200">
                                <select class="form-control select2-dynamic" ng-model="product.action_id" ng-disabled="show">
                                    <option value="">Chọn hành động </option>
                                    <option ng-repeat="s in actions" value="<% s.id %>"
                                        ng-selected="product.action_id == s.id"><% s.name %></option>
                                </select>

                                <button type="button" class="btn btn-link btn-mini d-block product-note" ng-if="product.action_id == 1 && !show"
                                        ng-click="product.showNote = !product.showNote">
                                    <i class="fa fa-plus"></i> <% isEdit ? 'Sửa nội dung xử lý' : 'Thêm nội dung xử lý' %>
                                </button>

                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['products.' + $index + '.note']">
                                    <strong><% errors['products.' + $index + '.note'][0] %></strong>
                                </span>

                                <textarea class="form-control" rows="3"
                                          ng-if="product.action_id == 1 && product.showNote && !show"
                                          ng-model="product.note" ng-blur="product.showNote = false">
                                </textarea>

                                <textarea class="form-control" rows="3" ng-if="product.note && show" ng-model="product.note">
                                </textarea>

                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.action_id']">
                                    <strong><% errors['products.' + $index + '.action_id'][0] %></strong>
                                </span>
                            </td>

                            <td style="width: 150px">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="document-item m-0" ng-if="product.attachment && !show">
                                        <a href="javascript:void(0)" class="remove" ng-click="deleteFile(product, $index)">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% product.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% product.attachment %>" target="_blank" class="mt-1 text-ellipsis" title=>File</a>
                                    </div>

                                    <div class="document-item m-0" title="<% product.file_name ? product.file_name : 'Chọn file' %>" ng-if="!show && !product.attachment">
                                        <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="wr_document<% $index %>" ng-if="!product.file_name"
                                            title="Chọn file"></label>
                                        <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="wr_document<% $index %>" ng-if="product.file_name"
                                            title="Chọn file"></label>
                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                            for="wr_document<% $index %>"><% product.file_name ? product.file_name : 'Chọn file' %></label>
                                        <input class="d-none wr_attachments" data-index="<% $index %>" type="file"
                                            accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" multiple
                                            id="wr_document<% $index %>">
                                    </div>
                                    <div class="document-item" ng-if="show">
                                        <a href="<% product.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% product.attachment %>" target="_blank" class="mt-1">File</a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.attachment']">
                                    <strong><% errors['products.' + $index + '.attachment'][0] %></strong>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @if (isset($object))
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" ng-model="form.comment" @if (!$object->canCreateRepairInformation()) disabled @endif rows="3"></textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.comment[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    @endif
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
                Lưu & Gửi duyệt
            </button>
            @if (isset($object) && $object->canCreateRepairInformation())
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                ng-disabled="loading">
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            <a href="{{ route('warrantyRepairInformationRequest.create') }}?warranty_repair_handle_request_id={{ $object->id }}" class="btn btn-success btn-cons">
                Tạo phiếu cung cấp thông tin
            </a>
            @endif

            <a href="{{ route('warrantyRepairHandleRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchProduct')

