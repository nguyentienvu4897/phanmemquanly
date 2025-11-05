<div class="modal fade" id="createMajor" tabindex="-1" role="dialog" aria-hidden="true">
    <form method="POST" role="form" id="createMajorForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới chuyên ngành</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên Chuyên ngành</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Tài chính kế toán"</span>
                        <input class="form-control" type="text" name="name" ng-model="createMajor.name"  ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ghi chú</label>
                        <input class="form-control" type="text" name="description" ng-model="createMajor.description">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Lưu
                    </button>

                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                        <i class="fa fa-remove"></i> Hủy
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
