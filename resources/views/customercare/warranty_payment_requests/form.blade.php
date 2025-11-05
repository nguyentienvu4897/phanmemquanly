<style>
    .warranty-report-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .warranty-report-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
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
                            <label class="required-label">Loại chi</label>
                            <select class="form-control" ng-model="form.type">
                                <option value="">Chọn loại chi</option>
                                <option ng-repeat="l in types track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.type">
                                    <% l.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Hình thức thanh toán</label>
                            <select class="form-control" ng-model="form.type_payment" ng-change="form.changeForm()">
                                <option value="">Chọn hình thức thanh toán</option>
                                <option ng-repeat="l in type_payments track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.type_payment">
                                    <% l.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type_payment[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.type_money_id" ng-change="setExchangeRate()">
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
                                            <button class="btn btn-primary" type="button">VND</button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.exchange_rate[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input type="text" class="form-control" disabled ng-model="form.department_name"/>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lý do chi</label>
                            <input type="text" class="form-control" ng-model="form.reason" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.reason[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhân viên bảo hành</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhân viên bảo hành..."
                                       ng-value="form.employee_request.name || form.employee_request.info.fullname" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['employee_request_id']">
                                <strong><% errors['employee_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.employee_request.id">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Biên bản sửa chữa bảo hành</label>
                            <div class="p-2 warranty-report-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.warranty_report_lists || !form.warranty_report_lists.length">Chưa chọn BB sửa chữa BH</div>
                                <div ng-if="form.warranty_report_lists" ng-repeat="warranty_report in form.warranty_report_lists"
                                    class="m-1 warranty-report-item px-2 py-1">
                                    <a class="text-light" href="#"><% warranty_report.code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="removeWarrantyReport(warranty_report)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 warranty-report-item px-2 py-1">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm BB sửa chữa BH" ng-click="searchWarrantyReport.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['warranty_report_ids']">
                                <strong><% errors['warranty_report_ids'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <div class="input-group">
                                <textarea class="form-control" rows="3" ng-model="form.note"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">File đính kèm: </label>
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
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết theo biên bản</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th style="width: 60px">STT</th>
                        <th style="width: 350px">Biên bản bảo hành</th>
                        <th>Đối tác</th>
                        <th>Hàng hoá/Chi phí</th>
                        <th>Số lượng</th>
                        <th>VAT(%)</th>
                        <th>Thành tiền</th>
                        <th>Ghi chú</th>
                    </tr>
                    </thead>
                    <!--  ui-sortable ng-model="quotation.quotation_products"> -->
                    <tbody ng-repeat="item in form.warranty_reports track by $index">
                        <td class="text-center"><% $index + 1 %></td>
                        <td class="text-left"><% item.warranty_report_code %></td>
                        <td class="text-left"><% item.customer_name %></td>
                        <td class="text-left"><% item.name %></td>
                        <td class="text-right"><% item.quantity %></td>
                        <td class="text-right"><% item.vat_percent %></td>
                        <td class="text-right"><% formatCurrency(item.total_amount) %></td>
                        <td class="text-right"><% item.note %></td>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Chi phí chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Loại chi phí</th>
                                    <th>Số lượng <span class="text-danger">(*)</span></th>
                                    <th>Đơn giá <span class="text-danger">(*)</span></th>
                                    <th>VAT <span class="text-danger">(*)</span></th>
                                    <th>Thành tiền</th>
                                    <th>Ghi chú</th>
                                    <th>Đính kèm</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.costs">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                    </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.quantity">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['costs.' + $index + '.quantity'][0] %></strong>
                                    </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.price">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.vat_percent">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td><% formatCurrency(cost.total_amount) %></td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.note">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['costs.' + $index + '.note'][0] %></strong>
                                    </span>
                                    </td>
                                    <td>
                                        @include('partials.upload_files.v2.form', ['object_name' => 'cost', 'field_name' => 'attachments'])
                                        <strong><% errors['costs.' + $index + '.attachments'][0] %></strong>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="removeCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.costs.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                                <tr ng-if="form.costs.length">
                                    <td colspan="4"></td>
                                    <td>Tổng</td>
                                    <td><% formatCurrency(totalCost()) %></td>
                                    <td colspan="3"></td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="addCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['costs'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button type="button" class="btn btn-primary btn-cons" ng-click="submitData(1)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi duyệt
            </button>
            <a href="{{ route('warrantyPaymentRequest.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
