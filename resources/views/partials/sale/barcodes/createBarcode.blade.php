<div class="modal fade" id="createBarcode" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm mới code đặt hàng</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Hãng sản xuất</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2-in-modal" ng-model="new_barcode.manufacture_id" disabled>
                        <option value="">Chọn hãng</option>
                        <option ng-repeat="s in manufactures" ng-value="s.id" ng-selected="new_barcode.manufacture_id == s.id">
                            <% s.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="barcode_errors && barcode_errors.manufacture_id">
                        <strong><% barcode_errors.manufacture_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Code đặt hàng</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control uppercase" type="text" ng-model="new_barcode.name" ng-class="{'is-invalid': barcode_errors && barcode_errors.name}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="barcode_errors && barcode_errors.name">
                        <strong><% barcode_errors.name[0] %></strong>
                    </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-disabled="loadingBarcode" ng-click="submitCreateBarcode()">
                    <i class="fa fa-save" ng-if="!loadingBarcode"></i>
                    <i class="fa fa-spinner fa-spin" ng-if="loadingBarcode"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loadingBarcode"><i class="fa fa-remove"></i>   Hủy</button>
            </div>
        </div>
    </div>
</div>
