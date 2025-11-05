<style>
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-lg-12">
                        
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">Gửi duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control"
                                            placeholder="chọn người duyệt biên bản..."
                                            value="<% form.approver.name || form.approver.fullname %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button"
                                                    ng-click="searchEmployeeModal()">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['approver_id']">
                                        <strong><% errors['approver_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">Ngày tính bảo hành</label>
                                    <div class="input-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control date-model date" type="text"
                                                ng-model="form.start_warranty_date">
                                            <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['start_warranty_date']">
                                            <strong><% errors['start_warranty_date'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">Phiếu xuất kho <span class="text-danger">(*)</span></label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!form.warehouse_exports || !form.warehouse_exports.length">Chưa chọn phiếu xuất kho</div>
                                        <div ng-if="form.warehouse_exports" ng-repeat="warehouse_export in form.warehouse_exports"
                                            class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" href="#"><% warehouse_export.code %></a>
                                            <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeWarehouseExport($index)">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                        <div class="m-1 quotation-item px-2 py-1">
                                            <a href="javascript:void(0)" class="text-light" title="Thêm phiếu" ng-click="searchWarehouseExport.open()">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['warehouse_exports_ids']">
                                        <strong><% errors['warehouse_exports_ids'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>File đính kèm: </label>
                                    <div class="d-flex">
                                        <div class="document-item" ng-repeat="d in form.attachments">
                                            <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
                                            <a href="javascript:void(0)" class="remove" ng-click="removeFileUploaded(d)"><i class="fa fa-times"></i></a>
                                        </div>
                                        <div class="document-item" ng-repeat="d in addition_attachments"
                                            title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                            <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                            <input class="d-none valid_approve_document" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="valid_approve_document[]">
                                        </div>
                                        <div class="document-item">
                                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['attachments']">
                                            <strong><% errors['attachments'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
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
                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.products">
                    <thead>
                    <tr>
                        <th>STT</th>
                        <th style="min-width: 250px">Tên hàng hóa</th>
                        <th>Model</th>
                        <th>Mã hàng hóa</th>
                        <th>Thương hiệu</th>
                        <th>Số lượng</th>
                        <th>Đơn vị tính</th>
                        <th>Hình ảnh tham khảo</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.selected}">
                        <td class="v-align-middle">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.selected">
                                    <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div><% product.product_name %></div>
                        </td>
                        <td><% product.model_name %></td>
                        <td><% product.code %></td>
                        <td><% product.brand_name %></td>
                        <td>
                            <input class="form-control short-quantity" type="number" ng-model="product.quantity" ng-disabled="!product.selected">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.quantity']">
                                    <strong><% errors['products.' + $index + '.quantity'][0] %></strong>
                                </span>
                        </td>
                        <td><% product.unit_name %></td>
                        <td class="text-center">
                            <img width="50" height="50" ng-src="<% product.avatar %>">
                        </td>
                    </tr>
                    <tr ng-if="!form.warehouse_exports || !form.warehouse_exports.length">
                        <td colspan="11">
                            <div class="no-item text-center">
                                <img src="{{ asset('images/no-product.svg') }}">
                                <p>Chưa chọn phiếu xuất kho</p>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert"
                      ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchEmployee')
