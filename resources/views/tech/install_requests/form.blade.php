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
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Phiếu yêu cầu xuất hàng</label>
                            <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn yêu cầu xuất hàng</div>
                                <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                    class="m-1 px-2 py-1 btn btn-info">
                                    <a class="text-light" target="_blank" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeRequest($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 px-2 py-1 btn btn-info">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm yêu cầu xuất hàng" ng-click="searchProductExportRequest.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_export_request_ids'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ngày BGNT</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control date" ng-model="form.hand_over_date">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['hand_over_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nội dung công việc</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control" ng-model="form.work_content">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['work_content'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                        <label>Kế hoạch thực hiện</label>
                            <input type="text" class="form-control" ng-model="form.plan">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['plan'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                        <label>Yêu cầu khác</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Mã khách hàng: </b><% form.customer.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.contract.customer_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>CMT/MST: </b><% form.contract.identity_card_number || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.customer.mobile || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.contract.customer_address || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Người liên hệ: </b><% form.contract.customer_contact_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Điện thoại liên hệ: </b><% form.contract.customer_contact_phone || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Địa chỉ giao hàng: </b><% form.delivery_place || '_____' %>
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
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th style="min-width: 250px">Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Đơn vị tính</th>
                                <th>Số lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td class="v-align-middle text-center"><% $index + 1 %></td>
                                <td>
                                    <div><b><% product.product_name %></b></div>
                                </td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center"><% product.qty | number %></td>
                            </tr>
                            <tr ng-if="form.products.length">
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-center"><b><% form.sum_qty %></b></td>
                            </tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="6">Không có hàng hóa</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('InstallRequest.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
