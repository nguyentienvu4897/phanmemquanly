<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn phiếu yêu cầu xuất hàng mượn</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProductExportRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu xuất hàng..."
                                    value="<% form.product_export_request.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_export_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ngày hẹn trả</label>
                            <input type="text" class="form-control" ng-value="form.return_date | date:'dd/MM/yyyy'" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ngày hẹn trả mới</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control date" ng-model="form.new_return_date">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['new_return_date']">
                                <strong><% errors['new_return_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm (PDF) </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                    title="<% d.name ? d.name : 'Chọn file' %>"
                                    ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                        for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file"
                                        accept=".pdf" id="document<% $index %>" name="attachments[]">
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
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.product_export_request">
                    <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên hàng hóa</th>
                        <th>Model</th>
                        <th>Mã hàng hóa</th>
                        <th>Thương hiệu</th>
                        <th>SL mượn</th>
                        <th>Đã trả</th>
                        <th>Đơn vị tính</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.product_export_request.products">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% product.product_name %></td>
                            <td><% product.model_name %></td>
                            <td><% product.code %></td>
                            <td><% product.brand_name %></td>
                            <td class="text-center"><% product.base_exported_qty / product.unit_coefficient | number %></td>
                            <td class="text-center"><% product.borrow_returned_qty / product.unit_coefficient | number %></td>
                            <td><% product.unit_name %></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                            <td class="text-center"><b><% form.sum_borrowed %></b></td>
                            <td class="text-center"><b><% form.sum_returned %></b></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <div ng-if="!form.product_export_request">Chưa chọn yêu cầu</div>
            </div>
        </div>
    </div>
</div>
