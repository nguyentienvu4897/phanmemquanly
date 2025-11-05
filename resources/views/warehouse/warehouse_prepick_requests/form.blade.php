<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="<% form.type != 99 ? 'col-md-6' : 'col-md-3' %>">
                        <div class="form-group">
                            <label class="form-label">Chọn phiếu yêu cầu xuất giữ</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProductPrepickRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu xuất giữ..."
                                    value="<% form.parent.code %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_prepick_request_id']">
                                <strong><% errors['product_prepick_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="<% form.type != 99 ? 'col-md-6' : 'col-md-3' %>">
                        <div class="form-group">
                            <label class="form-label">Loại đề nghị</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.type" disabled>
                                <option value="">Loại đề nghị</option>
                                <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 99">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <div class="form-control" disabled>
                                    <span disabled><% form.parent.customer.code %> - <% form.customer_name %></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 99">
                        <div class="form-group">
                            <label>Giữ đến ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.expire_date">
                                <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['expire_date']">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group"><b>Ngày lập:</b> <% form.created_time %></div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group"><b>Người lập:</b> <% form.creator %></div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 1">
                        <div class="form-group">
                            <b>Người yêu cầu:</b> <% form.parent.employee_create.info.fullname || '_____' %> - <% form.parent.employee_create.info.department.name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group">
                            <b>Mã khách hàng: </b><% form.parent.customer.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.customer_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer_type == 2 && form.type != 99">
                        <div class="form-group">
                            <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer_type == 2 && form.type != 99">
                        <div class="form-group">
                            <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group">
                            <b>Điạ chỉ giao hàng: </b><% form.delivery_place || '_____' %>
                        </div>
                    </div>
                </div>
                <hr ng-if="form.type != 99">
                <div class="row">
                    <div class="col-md-6" ng-if="form.type != 99">
                        <div class="form-group">
                            <label>Giữ đến ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.expire_date">
                                <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['expire_date']">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Người yêu cầu</label>
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" ng-model="form.parent.employee_create.info.fullname" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Phòng yêu cầu</label>
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" ng-model="form.parent.employee_create.info.department.name" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="<% form.type != 99 ? 'col-md-6' : 'col-md-6' %>">
                        <div class="form-group">
                        <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="<% form.type != 99 ? 'col-md-6' : 'col-md-12' %>">
                        <div class="form-group">
                            <label>File đính kèm:</label>
							<span class="text-danger" ng-if="form.type == 99">(*)</span>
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
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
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
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.parent.id && form.products">
                    <thead>
                    <tr>
                        <th>STT</th>
                        <th>Cần xuất</th>
                        <th>Tên hàng hóa</th>
                        <th>Model</th>
                        <th>Mã hàng hóa</th>
                        <th>Thương hiệu</th>
                        <th>SL có thể giữ</th>
                        <th>SL đề nghị</th>
                        <th>Đơn vị tính</th>
                        <th>Hình ảnh tham khảo</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export}">
                            <td><% $index + 1 %></td>
                            <td class="v-align-middle">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_export">
                                        <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td><div><% product.product_name %></div></td>
                            <td><% product.model_name %></td>
                            <td><% product.code %></td>
                            <td><% product.brand_name %></td>
                            <td>
                                <span ng-class="{'text-danger font-weight-bold': !product.valid}">
                                    <% product.in_stock %>
                                </span>
                            </td>
                            <td>
                                <input class="form-control short-quantity" type="number" ng-model="product.qty" ng-disabled="!product.need_export">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>
                            <td><% product.unit_name %></td>
                            <td class="text-center">
                                <img width="50" height="50" ng-src="<% product.avatar %>">
                            </td>
                        </tr>
                        <tr ng-if="form.products.length">
                            <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                            <td><b><% form.sum_stock %></b></td>
                            <td><b><% form.sum_qty %></b></td>
                            <td colspan="2"></td>
                        </tr>
                    </tbody>
                </table>
                <div ng-if="!form.parent.id">Chưa chọn phiếu yêu cầu</div>
                <div ng-if="form.parent.id && loading.product">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
