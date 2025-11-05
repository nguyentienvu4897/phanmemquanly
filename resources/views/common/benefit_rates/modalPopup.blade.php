<div class="modal fade" id="create-benefit-rate">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="create-benefit-rate-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm mới tỷ lệ hưởng công khoán</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa tỷ lệ hưởng công khoán</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Loại tỷ lệ hưởng <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control" ng-model="form.name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['name']"><strong><% errors['name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Hệ số <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control text-right" ng-model="form.coefficient" only-number decimal-upto-2="2">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['coefficient']"><strong><% errors['coefficient'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Nhóm hàng hóa áp dụng <span class="text-danger">(*)</span></label>
                                <select class="form-control select2-in-modal product_groups" ng-model="form.product_groups" multiple>
                                    <option ng-repeat="e in groups" ng-value="e.id" ng-selected="arrayInclude(form.product_groups, e.id)"><% e.name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['product_groups']"><strong><% errors['product_groups'][0] %></strong>
                                </span>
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
