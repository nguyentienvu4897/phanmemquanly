<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Tên điều khoản báo giá</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-model="form.title">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.title[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Loại báo giá</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.type">
                                <option value="" ng-selected="!form.type">Chọn loại báo giá</option>
                                <option ng-repeat="t in types" ng-value="t.value" ng-selected="t.value == form.type"><% t.title %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Điều khoản báo giá</label>
                            <span class="text-danger">(*)</span>
                            <textarea id="my-textarea" class="form-control" ck-editor rows="10" ng-model="form.content"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.content[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
