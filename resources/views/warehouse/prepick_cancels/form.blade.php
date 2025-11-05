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
                        <div class="form-group custom-group group-select">
                            <label class="form-label required-label">Chọn phiếu yêu cầu hủy hàng giữ</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="selectRequest()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu hủy hàng giữ..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['prepick_cancel_request_id']">
                                <strong><% errors['prepick_cancel_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Người yêu cầu</label>
                            <input type="text" class="form-control" value="<% form.parent.employee_create.info.fullname %>" disabled>
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="form-group"><b>Ngày lập:</b> <% form.created_time %></div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group"><b>Người lập:</b> <% form.creator %></div>
                    </div> -->
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.parent.customer.fullname %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                        <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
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
                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.parent.id">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Cần hủy</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th colspan="3" class="text-center">Số lượng</th>
                            <th rowspan="2">Đơn vị tính</th>
                        </tr>
                        <tr>
                            <th class="text-center">Có thể hủy</th>
                            <th class="text-center">Yêu cầu hủy</th>
                            <th class="text-center">Duyệt hủy</th>
                        </tr>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_cancel, 'invalid': !product.is_valid}">
                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_cancel">
                                        <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td class="v-align-middle">
                                <div><% product.product_name %></div>
                            </td>
                            <td><% product.model_name %></td>
                            <td><% product.code %></td>
                            <td><% product.brand_name %></td>
                            <td class="text-center"><% product.prepick_qty | number %></td>
                            <td class="text-center"><% product.request_qty | number %></td>
                            <td>
                                <input class="form-control" ng-model="product.qty" ng-disabled="!product.need_cancel">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>
                            <td><% product.unit_name %></td>
                        </tr>
                        <tr ng-if="!form.products.length">
                            <td colspan="10">Không có hàng hóa</td>
                        </tr>
                    </tbody>
                </table>
                <div ng-if="!form.parent.id">Chưa chọn phiếu yêu cầu</div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
