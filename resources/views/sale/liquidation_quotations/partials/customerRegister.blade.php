<div class="modal fade" id="customer-register-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Đăng ký khách hàng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div ng-if="loading.customer_register">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <div class="row" ng-if="!loading.customer_register && customer_register">
                    <div class="form-group col-md-6">
                        <label class="form-label">Số báo giá</label>
                        <input class="form-control" type="text" ng-value="customer_register.quotation_code" disabled>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label">Khách hàng</label>
                        <input class="form-control" type="text" ng-value="customer_register.customer.fullname" disabled>
                    </div>
                    <div class="form-group col-md-6" ng-if="customer_register.contact">
                        <label class="form-label">Người liên hệ</label>
                        <input class="form-control" type="text" ng-value="customer_register.contact.fullname" disabled>
                    </div>
                    <div class="form-group col-md-6" ng-if="customer_register.contact">
                        <label class="form-label">Chức vụ</label>
                        <input class="form-control" type="text" ng-value="customer_register.contact.role" disabled>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label">Người đăng ký</label>
                        <input class="form-control" type="text" ng-value="customer_register.employee" disabled>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label">Thời gian đăng ký</label>
                        <input class="form-control" type="text" ng-value="customer_register.customer_register_expiry" disabled>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="form-label">Ghi chú</label> <span class="text-danger">(*)</span>
                        <textarea class="form-control" rows="3" ng-model="customer_register.note"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors.customer_register && errors.customer_register.note">
                            <strong><% errors.customer_register.note[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-click="submit_customer_register()" ng-disabled="loading.submit_customer_register">
                    <i ng-if="!loading.submit_customer_register" class="fa fa-save"></i>
                    <i ng-if="loading.submit_customer_register" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fa fa-remove"></i>   Đóng
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
