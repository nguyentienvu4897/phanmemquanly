<div class="modal fade" id="form-modal-cost-debts" tabindex="-1" role="dialog" aria-hidden="true">
    <form method="POST" role="form" id="form-cost-debts">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">
                        Thêm nhanh mã phí
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Mã phí</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="editing.code" ng-class="{'is-invalid': errors && errors.code}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                            <strong>
                                <% errors.code[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tên phí</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="editing.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong>
                                <% errors.name[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ghi chú</label>
                        <input class="form-control" type="text" ng-model="editing.note"  ng-class="{'is-invalid': errors && errors.note}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                            <strong>
                                <% errors.note[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Trạng thái</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control" ng-model="editing.status">
                            <option value="1">Hoạt động</option>
                            <option value="2">Khóa</option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                            <strong>
                                <% errors.status[0] %>
                            </strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>