<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
					<div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn tổng hợp</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInstallSummary.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Tổng hợp..."
                                    value="<% form.install_summary.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['install_summary_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-4">
						<div class="form-group custom-group">
							<label class="form-label required-label">Số tiền</label>
							<input class="form-control" type="text" ng-model="form.money">
							<span class="invalid-feedback d-block" role="alert">
								<strong><% errors['money'][0] %></strong>
							</span>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group custom-group">
							<label class="form-label required-label">Thời hạn thanh toán</label>
							<input class="form-control" type="text" date-form ng-model="form.deadline">
							<span class="invalid-feedback d-block" role="alert">
								<strong><% errors['deadline'][0] %></strong>
							</span>
						</div>
					</div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
				<hr>
				<div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <b>Số hợp đồng: </b><% form.install_summary.req_contract.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <b>Mã khách hàng: </b><% form.install_summary.customer.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.install_summary.req_contract.customer_name || '_____' %>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('InstallAdvance.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
