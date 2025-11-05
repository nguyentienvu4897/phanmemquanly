<style>
	[data-toggle="collapse"] .fa:before {
		content: "\f1de";
	}

	[data-toggle="collapse"].collapsed .fa:before {
		content: "\f1de";
	}
</style>
<div class="modal fade" id="area-modal">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="area-modal-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm khu vực</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa khu vực</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên khu vực</label>
                                <input type="text" class="form-control" ng-model="form.name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['name']"><strong><% errors['name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Quốc gia</label>
                                <select class="form-control select2-in-modal" id="nation_id"  ng-model="form.nation_id">
                                    <option value="">Chọn quốc gia</option>
                                    <option ng-repeat="s in form.nations" ng-value="s.id" ng-selected="s.id == form.nation_id">
                                        <% s.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['nation_id']"><strong><% errors['nation_id'][0] %></strong>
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
