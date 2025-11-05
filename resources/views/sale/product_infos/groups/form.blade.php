<style>
    .classify-section {
        height: 300px;
        max-height: 300px;
        overflow: auto;
        border: 1px solid #ccc;
        padding: 5px;
    }
</style>
<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Nhập thông tin</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <label class="form-label">Tên nhóm <span class="text-danger">(*)</span></label>
                    <span class="help">VD: "Bộ dụng cụ cách điện cho xe PCX"</span>
                    <input class="form-control" ng-model="group.name" type="text">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                        <strong><% errors.name[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Thuộc tính</label>
                    <select class="form-control select2" ng-model="group.group_attributes" multiple="multiple">
                        <option ng-repeat="a in attributes" ng-value="a.id" ng-selected="checkAttribute(group, a.id)"><% a.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.group_attributes">
                        <strong><% errors.group_attributes[0] %></strong>
                    </span>
                </div>
                <hr>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Cấu hình</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <div class="border-checkbox-section">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="must_serial" ng-model="group.must_serial">
                            <label class="border-checkbox-label m-0" for="must_serial">Bắt buộc nhập serial</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Vị trí</label>
                    <input type="number" ng-model="group.position" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Mẫu in barcode</label>
                    <select ng-model="group.barcode_template_type" class="select2 form-control">
                        <option value="1">Máy móc, thiết bị</option>
                        <option value="2">Dụng cụ cầm tay</option>
                        <option value="3">Hóa chất, dầu, mỡ </option>
                        <option value="4">Phụ tùng</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Thành phần</label>
                    <input type="text" ng-model="group.ingredient" class="form-control">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.ingredient">
                        <strong><% errors.ingredient[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Thông tin cảnh báo an toàn</label>
                    <input type="text" ng-model="group.warning" class="form-control">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warning">
                        <strong><% errors.warning[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Hướng dẫn sử dụng</label>
                    <input type="text" ng-model="group.user_manual" class="form-control">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.user_manual">
                        <strong><% errors.user_manual[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Trạng thái</label>
                    <select ng-model="group.status" class="select2 form-control">
                        <option value="1">Đang hoạt động</option>
                        <option value="0">Đang khóa</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
