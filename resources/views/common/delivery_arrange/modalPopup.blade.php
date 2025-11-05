<div class="modal fade" id="create-arrange-delivery">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="create-arrange-delivery-form">
				<div class="modal-header">
					<h4 class="modal-title" ng-if="!titleModal">Thêm mới giá bốc xếp hàng hóa</h4>
					<h4 class="modal-title" ng-if="titleModal">Chỉnh sửa giá bốc xếp hàng hóa</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Loại bốc xếp <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control" ng-model="form.type_name">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['type_name']"><strong><% errors['type_name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Đơn giá công ty / Tấn <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control text-right" ng-model="form.company_price">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['company_price']"><strong><% errors['company_price'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Đơn giá thuê ngoài / Tấn <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control text-right" ng-model="form.price">
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['price']"><strong><% errors['price'][0] %></strong>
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
