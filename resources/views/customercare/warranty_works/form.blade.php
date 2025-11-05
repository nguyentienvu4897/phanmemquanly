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
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['customer_id']">
                                    <strong><% errors['customer_id'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <input class="form-control" type="text" ng-model="form.customer_mobile" readonly>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['customer_mobile']">
                                    <strong><% errors['customer_mobile'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Địa chỉ"
                                   ng-model="form.customer_address" readonly>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['customer_address']">
                                <strong><% errors['customer_address'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nội dung yêu cầu</label>
                        <textarea class="form-control" rows="5" ng-model="form.description"></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" rows="2" ng-model="form.note"></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nhân viên phụ trách</label>
                        <span class="text-danger">(*)</span>
                        <div class="p-2 employee-area d-flex flex-wrap align-items-center">
                            <div ng-if="!form.employees || !form.employees.length">Chưa chọn nhân viên phụ trách</div>
                            <div ng-if="form.employees" ng-repeat="employee in form.employees"
                                 class="m-1 employee-item px-2 py-1">
                                <a class="text-light" href="#"><% employee.name || employee.fullname %> - <% employee.code %></a>
                                <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="removeEmployee(employee)">
                                    <i class="fa fa-times"></i>
                                </a>
                            </div>
                            <div class="m-1 employee-item px-2 py-1">
                                <a href="javascript:void(0)" class="text-light" title="Thêm nhân viên" ng-click="searchEmployee.open()">
                                    <i class="fa fa-plus"></i>
                                </a>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['employee_ids']">
                                <strong><% errors['employee_ids'][0] %></strong>
                            </span>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Trưởng nhóm</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2" ng-model="form.leader_id">
                            <option value="">Chọn trưởng nhóm</option>
                            <option ng-repeat="e in form.employees" value="<% e.id %>" ng-selected="e.id == form.leader_id">
                                <% e.name || e.fullname %> - <% e.code %>
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Thời gian yêu cầu</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control datetime" type="text" ng-model="form.request_time">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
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
                        </tr>
                        <tr ng-repeat-end></tr>
                        <tr ng-repeat-end></tr>
                    </tbody>
                </table>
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
            <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Duyệt
            </button>
            <a href="{{ route('warrantyWork.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
