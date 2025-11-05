<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại yêu cầu</label>
                            <div class="input-group mb-0">
                                <select class="form-control" ng-model="form.type" ng-disabled="show" ng-change="ClearType()">
                                    <option value="">Chọn loại yêu cầu</option>
                                    <option ng-repeat="s in types" value="<% s.id %>" ng-selected="s.id == form.type">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 5">
                        <div class="form-group custom-group">
                            <label class="form-labe required-labell">Phiếu xử lý hàng thiếu</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Phiếu xử lý hàng thiếu..."
                                       ng-model="form.inventory_discrepancy_handling_import_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseQuotationModal.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.inventory_discrepancy_handling_import_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="supplier_ids && !supplier_ids.length && form.type == 5">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhà cung cấp/KH</label>
                            <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="supplier_ids && supplier_ids.length && form.type == 5">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhà cung cấp/KH</label>
                            <div class="input-group mb-0">
                                <select id="supplier_ids" class="form-control" ng-model="form.supplier_id" ng-disabled="show">
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in supplier_ids" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Phiếu xác nhận bảo hành</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Phiếu xác nhận BH..."
                                       ng-model="form.firm_warranty_confirm_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseFirmWarrantyConfirm.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.firm_warranty_confirm_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đối tượng</label>
                            <div class="input-group mb-0">
                                <select id="object_type" class="form-control" ng-model="form.object_type" ng-change="changeObjectType()" ng-disabled="show">
                                    <option value="">Chọn đối tượng</option>
                                    <option value="1" ng-selected="form.object_type == 1">Nhà cung cấp</option>
                                    <option value="2" ng-selected="form.object_type == 2">Khách hàng</option>
                                    <option value="3" ng-selected="form.object_type == 3">Nhân viên</option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.object_type[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="(form.type == 4 && form.object_type == 1) || form.type == 3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhà cung cấp</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                       value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseSupplier.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 4 && form.object_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseCustomer.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.customer_id[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div class="col-md-3" ng-if="form.type == 4 && form.object_type == 3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhân viên</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhân viên..."
                                       value="<% form.employee_code %> - <% form.employee_name %>" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.employee_id[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div ng-if="form.type != 2 && form.type != 6" class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số tiền</label>
                            <input type="text" class="form-control text-right" placeholder="Số tiền..." ng-model="form.money"  ng-disabled="isShow === 'show'" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.money[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.type_money_id">
                                        <option value="">Loại tiền</option>
                                        <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                                ng-selected="t.id == form.type_money_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.type_money_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Tỷ giá</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Tỷ giá"
                                               ng-model="form.exchange_rate" ng-disabled="form.type_money_id == 1">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button"><% form.currency_name %></button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.exchange_rate[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.type != 2 && form.type != 6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Diễn giải</label>
                            <input type="text" class="form-control" placeholder="Diễn giải..." ng-model="form.note" ng-disabled="show" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm: </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!show">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}" ng-if="!show">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!show">
									<label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                                    <input class="d-none" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="attachments-chooser" multiple>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                @if(isset($object) && $object->canApprove())
                <div class="card">
                    <div class="card-header">
                        <h4>Ghi chú duyệt</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <textarea class="text-editor form-control" rows="3" ng-model="form.comment">
                            </textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['comment'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                @else
                <div class="card" ng-if="form.comment">
                    <div class="card-header">
                        <h4>Ghi chú duyệt</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <textarea class="text-editor form-control" rows="3" ng-model="form.comment" disabled>
                            </textarea>
                        </div>
                    </div>
                </div>
                @endIf
            </div>
        </div>
    </div>
    <div class="col-md-12" ng-if="form.type == 2">
        <div class="card">
            <div class="card-block" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border v-table">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="min-width: 50px;">STT</th>
                                        <th rowspan="2">Khách hàng <span class="text-danger">*</span>
                                            <i class="fa fa-plus text-primary"  ng-click="form.addDetail()" style="cursor: pointer;" ng-if="!show"></i>
                                        </th>
                                        <th rowspan="2">Hợp đồng bán <span class="text-danger">*</span></th>
                                        <th rowspan="2">Số tiền <span class="text-danger">*</span></th>
                                        <th rowspan="2">Ghi chú <span class="text-danger">*</span></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="(index, detail) in form.details">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <div class="form-group custom-group">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                                           value="<% detail.objectable_code %> - <% detail.objectable_name %>" disabled>
                                                    <span class="input-group-btn" ng-if="!show">
                                                        <button class="btn btn-default" type="button"
                                                                ng-click="detail.chooseCustomer()">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.objectable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <span ng-if="form.parent_id"><% detail.contractable_code %></span>
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Hợp đồng/Đơn hàng..."
                                                       ng-model="detail.contractable_code" disabled>
                                                <span class="input-group-btn" ng-if="!show">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseContract()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.contractable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <input class="form-control text-right" ng-model="detail.money" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.money'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <input class="form-control"  ng-model="detail.note" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.note'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <i class="fa fa-remove text-danger" ng-click="form.removeDetail(index)" style="cursor: pointer;" ng-if="!show"></i>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td colspan="6">Không có dữ liệu</td>
                                    </tr>

                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['details'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="col-md-12" ng-if="form.type == 6">
        <div class="card">
            <div class="card-block" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border v-table">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="min-width: 50px;">STT</th>
                                        <th rowspan="2">Nhà cung cấp <span class="text-danger">*</span>
                                            <i class="fa fa-plus text-primary"  ng-click="form.addDetail()" style="cursor: pointer;" ng-if="!show"></i>
                                        </th>
                                        <th rowspan="2">Hợp đồng mua <span class="text-danger">*</span></th>
                                        <th rowspan="2">Số tiền <span class="text-danger">*</span></th>
                                        <th rowspan="2">Ghi chú <span class="text-danger">*</span></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="(key, detail) in form.details">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <div class="form-group custom-group">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                                           value="<% detail.objectable_code %> - <% detail.objectable_name %>" disabled>
                                                    <span class="input-group-btn" ng-if="!show">
                                                        <button class="btn btn-default" type="button"
                                                                ng-click="detail.chooseCustomer()">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.objectable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <span ng-if="form.parent_id"><% detail.contractable_code %></span>
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Hợp đồng/Đơn hàng..."
                                                       ng-model="detail.contractable_code" disabled>
                                                <span class="input-group-btn" ng-if="!show">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseImportContract()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.contractable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <input class="form-control text-right" ng-model="detail.money" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.money'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <input class="form-control" ng-model="detail.note" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.note'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <i class="fa fa-remove text-danger" ng-click="form.removeDetail(key)" style="cursor: pointer;" ng-if="!show"></i>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td colspan="6">Không có dữ liệu</td>
                                    </tr>

                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['details'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
