<style>
    .employee-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .employee-item {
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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       ng-value="form.customer.fullname" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <input class="form-control" type="text" ng-model="form.customer_mobile" readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Địa chỉ"
                                   ng-model="form.customer_address" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Nhân viên phụ trách</label>
                        <div class="p-2 employee-area d-flex flex-wrap align-items-center">
                            @foreach($warranty_work->employees as $employee)
                                <div class="m-1 employee-item px-2 py-1">
                                    <a class="text-light" href="#">{{ $employee->info->fullname }} - {{ $employee->info->code }}</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-12">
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
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết hàng hóa</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="width: 350px">Bộ</th>
                            <th style="width: 350px">Tên hàng</th>
                            <th>Mã hàng hóa</th>
                            <th>Model</th>
                            <th>Serial</th>
                            <th>Số HĐ</th>
                            <th>Ngày bàn giao</th>
                            <th>Thời gian BH của SP (ngày)</th>
                            <th>Ngày hết hạn bảo hành</th>
                            <th></th>
                        </tr>
                    </thead>
                    <!--  ui-sortable ng-model="quotation.quotation_products"> -->
                    <tbody >
                        <tr ng-repeat-start="product in form.products track by $index" ng-init="pi = $index">
                            <td class="text-center v-align-middle" rowspan="<% product.recipe_products.length %>"><% pi + 1 %></td>
                            <td class="v-align-middle" rowspan="<% product.recipe_products.length %>"><% product.base_product_name %></td>
                            <td><% product.recipe_products[0].product_name %></td>
                            <td><% product.recipe_products[0].product_code %></td>
                            <td><% product.recipe_products[0].model_name %></td>
                            <td><% product.recipe_products[0].serial_number %></td>
                            <td><% product.recipe_products[0].contract_code %></td>
                            <td><% product.recipe_products[0].handover_date %></td>
                            <td><% product.recipe_products[0].guarantee_day %></td>
                            <td><% product.recipe_products[0].guarantee_date_expired %></td>
                            <td>
                                <i class="fa fa-plus red-colors" ng-click="addReportProduct(product.recipe_products[0])"></i>
                            </td>
                        </tr>
                        <tr ng-repeat="recipe_product in product.recipe_products track by $index" ng-if="$index > 0">
                            <td><% recipe_product.product_name %></td>
                            <td><% recipe_product.product_code %></td>
                            <td><% recipe_product.model_name %></td>
                            <td><% recipe_product.serial_number %></td>
                            <td><% recipe_product.contract_code %></td>
                            <td><% recipe_product.handover_date %></td>
                            <td><% recipe_product.guarantee_day %></td>
                            <td><% recipe_product.guarantee_date_expired %></td>
                            <td>
                                <i class="fa fa-plus red-colors" ng-click="addReportProduct(recipe_product)"></i>
                            </td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        <tr ng-repeat-end></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Chi phí</h4>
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
                                    <td><% formatCurrency(cost.total_price) %></td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.note">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['costs.' + $index + '.note'][0] %></strong>
                                    </span>
                                    </td>
                                    <td>
                                        @include('partials.upload_files.v2.form', ['object_name' => 'cost', 'field_name' => 'attachments'])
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
            <a href="{{ route('warrantyReport.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>

<div class="modal fade" id="createDeviceError" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 999999999999999999">
    <form method="POST" role="form" id="createDeviceErrorForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm nhanh lỗi thiết bị</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group custom-group">
                        <label class="form-label required-label">Tên lỗi</label>
                        <input class="form-control" type="text" name="phone" ng-class="{'is-invalid': errors && errors.name}" ng-model="addError.name">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                    </div>

                    <div class="form-group custom-group">
                        <label class="form-label">Công định mức</label>
                        <input type="text" class="form-control text-right" only-number ng-model="addError.recipe_work_norm">
                    </div>

                    <div class="form-group custom-group">
                        <label class="form-label required-label">Mô tả hiện tượng</label>
                        <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                  ng-model="addError.description"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.description">
                                <strong><% errors.description[0] %></strong>
                            </span>
                    </div>

                    <div class="form-group custom-group">
                        <label class="form-label required-label">Nguyên nhân</label>
                        <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                  ng-model="addError.reason"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.reason">
                                <strong><% errors.reason[0] %></strong>
                            </span>
                    </div>

                    <div class="form-group custom-group">
                        <label class="form-label required-label">Biện pháp xử lý</label>
                        <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                  ng-model="addError.solution"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.solution">
                                <strong><% errors.solution[0] %></strong>
                            </span>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>

@include('partials.modals.addWarrantyReportProduct')
