<style>
	[data-toggle="collapse"] .fa:before {
		content: "\f1de";
	}

	[data-toggle="collapse"].collapsed .fa:before {
		content: "\f1de";
	}
</style>
<div class="modal fade" id="create-revenue-collection-category">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form id="create-revenue-collection-category-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm thu nộp ngân sách</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa thu nộp ngân sách</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Loại hình nộp</label>
                                <input type="text" class="form-control" ng-model="form.type_name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['type_name']"><strong><% errors['type_name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tài khoản</label>
                                <input type="text" class="form-control" ng-model="form.account_number">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['account_number']"><strong><% errors['account_number'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Mã tiểu mục</label>
                                <input type="text" class="form-control" ng-model="form.subsection_code">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label>Mục cha</label>
                                <select class="form-control select2-in-modal" id="parent_id"  ng-model="form.parent_id" ng-disable="!form.parents || form.parents && form.parents.length == 0" ng-change="form.chooseParent(form.parent_id)">
                                    <option value="">Chọn mục cha</option>
                                    <option ng-repeat="p in form.parents" ng-value="p.id" ng-selected="p.id == form.parent_id">
                                        <% p.type_name %>
                                    </option>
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
