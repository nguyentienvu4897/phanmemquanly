<style>
	[data-toggle="collapse"] .fa:before {
		content: "\f1de";
	}

	[data-toggle="collapse"].collapsed .fa:before {
		content: "\f1de";
	}
</style>
<div class="modal fade" id="create-import-export-type">
	<div class="modal-dialog modal-lg" style="min-width: 80%">
		<div class="modal-content">
			<form id="create-import-export-type-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm loại hình XNK</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa loại hình XNK</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Mã loại hình</label>
                                <input type="text" class="form-control" ng-model="form.code">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['code']"><strong><% errors['code'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên loại hình</label>
                                <input type="text" class="form-control" ng-model="form.type_name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['type_name']"><strong><% errors['type_name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <div class="border-checkbox-section" title="Khai kết hợp">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="combined_declaration" ng-model="form.combined_declaration">
                                        <label class="border-checkbox-label m-0" for="combined_declaration">Khai kết hợp</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Trạng thái</label>
                                <select class="form-control" ng-model="form.status">
                                    <option value="1" ng-selected="form.status == 1">Hoạt động</option>
                                    <option value="0" ng-selected="form.status == 0">Khóa</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Hướng dẫn sử dụng</label>
                                <textarea class="form-control" rows="3" ng-model="form.instruct_using" ck-editor height="200"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <textarea class="form-control" rows="3" ng-model="form.note"></textarea>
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
