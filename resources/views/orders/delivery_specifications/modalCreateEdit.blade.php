<style>
	[data-toggle="collapse"] .fa:before {
		content: "\f1de";
	}

	[data-toggle="collapse"].collapsed .fa:before {
		content: "\f1de";
	}
</style>
<div class="modal fade" id="create-delivery-specification">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="create-delivery-specification-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm quy cách vận chuyển</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa quy cách vận chuyển</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tên quy cách</label>
                                <input type="text" class="form-control" ng-model="form.name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['name']"><strong><% errors['name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">ĐVT</label>
                                <select class="form-control select2-in-modal" id="unit_id"  ng-model="form.unit_id" ng-disable="!form.units || form.units && form.units.length == 0" ng-change="form.chooseParent(form.unit_id)">
                                    <option value="">Chọn ĐVT</option>
                                    <option ng-repeat="u in form.units" ng-value="u.id" ng-selected="u.id == form.unit_id">
                                        <% u.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['unit_id']"><strong><% errors['unit_id'][0] %></strong>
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
