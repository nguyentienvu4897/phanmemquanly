<style>
	[data-toggle="collapse"] .fa:before {
		content: "\f1de";
	}

	[data-toggle="collapse"].collapsed .fa:before {
		content: "\f1de";
	}
</style>
<div class="modal fade" id="create-revenue-collection-agency">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form id="create-revenue-collection-agency-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm đơn vị thu ngân sách</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa đơn vị thu ngân sách</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Mã đơn vị thu</label>
                                <input type="text" class="form-control" ng-model="form.revenue_unit_code">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['revenue_unit_code']"><strong><% errors['revenue_unit_code'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên đơn vị thu</label>
                                <input type="text" class="form-control" ng-model="form.revenue_unit_name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['revenue_unit_name']"><strong><% errors['revenue_unit_name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Tên viết tắt</label>
                                <input type="text" class="form-control" ng-model="form.revenue_unit_short_name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Kho bạc</label>
                                <select class="form-control select2-in-modal" id="treasury_id"  ng-model="form.treasury_id">
                                    <option value="">Chọn kho bạc</option>
                                    <option ng-repeat="s in form.suppliers" ng-value="s.id" ng-selected="s.id == form.treasury_id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['treasury_id']"><strong><% errors['treasury_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label>Trạng thái</label>
                                <select class="form-control" ng-model="form.status">
                                    <option value="1" ng-selected="form.status == 1">Hoạt động</option>
                                    <option value="0" ng-selected="form.status == 0">Khóa</option>
                                </select>
                            </div>
                        </div>
                    </div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
						<i ng-if="!loading" class="fa fa-save"></i>
						<i ng-if="loading" class="fa fa-spin fa-spinner"></i>
						Lưu
					</button>
					<a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
						<i class="fa fa-remove"></i> Hủy
					</a>
				</div>
			</form>
		</div>
	</div>
</div>
