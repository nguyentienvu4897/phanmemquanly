<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tên vị trí</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.name">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mã vị trí</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                <strong><% errors.code[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Mô tả</label>
                            <textarea class="form-control" rows="3" ng-model="form.description"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.description">
                                <strong><% errors.description[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="form-group" ng-if="!form.id">
                    <label>Loại vị trí</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.type">
                        <option value="1">Thuộc khoang</option>
                        <option value="2">Tự do</option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type">
                        <strong><% errors.type[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label>Kho</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="form.id" ng-change="changeWarehouse(form)">
                        <option value="">Chọn kho</option>
                        <option ng-repeat="e in warehouses" ng-value="e.id" ng-selected="e.id == form.warehouse_id"><% e.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warehouse_id">
                        <strong><% errors.warehouse_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-hide="form.type != 1">
                    <label>Nhà</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.house_id" ng-disabled="form.id">
                        <option value="">Chọn nhà</option>
                        <option ng-repeat="e in availableHouses(form)" ng-value="e.id" ng-selected="e.id == form.house_id"><% e.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.house_id">
                        <strong><% errors.house_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-hide="form.type != 1">
                    <label>Dãy</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.row_id" ng-disabled="form.id">
                        <option value="">Chọn dãy</option>
                        <option ng-repeat="e in availableRows(form)" ng-value="e.id" ng-selected="e.id == form.row_id"><% e.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.row_id">
                        <strong><% errors.row_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-hide="form.type != 1">
                    <label>Khoang</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.space_id" ng-disabled="form.id">
                        <option value="">Chọn khoang</option>
                        <option ng-repeat="e in availableSpaces(form)" ng-value="e.id" ng-selected="e.id == form.space_id"><% e.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.space_id">
                        <strong><% errors.space_id[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
