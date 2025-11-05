<div class="modal fade" id="addWarrantyReportProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Thông tin biên bản</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="col-md-12 p-b-15">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#infoTabModal"
                               role="tab" aria-expanded="true">Biên bản</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#productsTabModal" role="tab"
                               aria-expanded="false">Hàng mua ngoài</a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="infoTabModal">
                            <div class="col-md-12">

                                <div class="input-group mb-0">
                                    <select class="select2-modal-search-customer form-control" name="deviceErrors"
                                            ng-model="error_group_id"
                                            ng-disabled="disabled" ng-change="changeDeviceErrorGroup(error_group_id)"
                                    >
                                        <option value="">Chọn nhóm lỗi</option>
                                        <option ng-repeat="device_error_group in device_error_groups"
                                                ng-selected="form.descriptions[current_description_index].device_error_group_id == device_error_group.id"
                                                value="<% device_error_group.id %>">
                                            <% device_error_group.name %>
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-md-12">
                                <label class="form-label"></label>
                                <div class="input-group mb-0">
                                    <select class="select2-modal-search-customer form-control" name="deviceErrors"
                                            ng-disabled="disabled"
                                            ng-model="form.descriptions[current_description_index].device_error_id"
                                            ng-change="changeDeviceError()">
                                        <option value="">Chọn lỗi</option>
                                        <option ng-repeat="device_error in device_errors" value="<% device_error.id %>"
                                                ng-selected="form.descriptions[current_description_index].device_error_id == device_error.id">
                                            <% device_error.name %>
                                        </option>
                                    </select>

                                    <span class="input-group-btn">
                                        <button class="btn btn-addon" type="button" data-toggle="modal"
                                                data-target="#createDeviceError"><i class="fa fa-plus"></i>
                                        </button>
                                    </span>

                                </div>

                            </div>

                            <div class="col-md-12" > <label class="form-label"></label></div>

                            <div class="col-md-12">
                                <label class="form-label">Nội dung công việc</label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].description"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Mô tả hiện tượng</label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].description_problem"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Phân tích nguyên nhân</label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].cause_analysis"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Biện pháp xử lý</label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].how_to_fix"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Kết quả </label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].result"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Khắc phục phòng ngừa </label>
                                <select ng-disabled="disabled" class="form-control"
                                        ng-model="form.descriptions[current_description_index].to_improve_and_prevent">
                                    <option>Sửa đổi quy trình tài liệu</option>
                                    <option>Đào tạo lại nhân viên</option>
                                    <option>Phản hồi hãng SX cải tiến</option>
                                    <option>Tự cải tiến ở công ty</option>
                                    <option>Biện pháp khác</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Khuyến Cáo </label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].recommendation"></textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="hasErr && errors['recommendation']">
                                    <strong><% errors['recommendation'][0] %></strong>
                                </span>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Ý kiến khách hàng</label>
                                <textarea ng-disabled="disabled" class="form-control" rows="2"
                                          ng-model="form.descriptions[current_description_index].customer_review"></textarea>
                            </div>
                            <div class="col-md-12 mt-2">
                                <div class="form-group row">
                                    <label class="col-sm-2 form-label">Thời gian thực hiện</label>
                                    <div class="col-md-5">
                                        <input ng-disabled="disabled" class="form-control datetime"
                                               ng-model="form.descriptions[current_description_index].execution_time_start"
                                               placeholder="Bắt đầu">
                                    </div>
                                    <div class="col-md-4">
                                        <input ng-disabled="disabled" class="form-control datetime"
                                               ng-model="form.descriptions[current_description_index].execution_time_end"
                                               placeholder="Kết thúc">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="productsTabModal">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th style="width: 60px">STT</th>
                                    <th style="width: 350px">Tên hàng</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>VAT(%)</th>
                                    <th>Thành tiền</th>
                                    <th ng-if="!disabled"></th>
                                </tr>
                                </thead>
                                <!--  ui-sortable ng-model="quotation.quotation_products"> -->
                                <tbody>
                                <tr ng-repeat="product in form.external_products[current_external_product_index].external_products track by $index">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td><input ng-disabled="disabled" class="form-control" type="text"
                                               ng-model="product.product_name"></td>
                                    <td><input ng-disabled="disabled" class="form-control price"
                                               ng-change="updateTotalAmount(product)" ng-model="product.price"></td>
                                    <td><input ng-disabled="disabled" class="form-control" type="number"
                                               ng-change="updateTotalAmount(product)" ng-model="product.quantity"></td>
                                    <td><input ng-disabled="disabled" class="form-control" type="number"
                                               ng-change="updateTotalAmount(product)" ng-model="product.vat_percent">
                                    </td>
                                    <td><% product.total_amount ? formatCurrency(product.total_amount) : 0 %></td>
                                    <td ng-if="!disabled">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="removeExternalProduct($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td ng-if="!disabled">
                                        <button type="button" class="btn btn-primary" ng-click="addExternalProducts()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </td>
                                    <td colspan="3"></td>
                                    <td>Tổng tiền</td>
                                    <td>
                                        <% formatCurrency(totalAmount()) %>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>
