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
                            <label>Tên kho</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.name">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mã kho</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                <strong><% errors.code[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.address">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.address">
                                <strong><% errors.address[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select class="form-control select2" ng-model="form.status">
                                {{-- <option value="" ng-selected="!form.status">Chọn Trạng thái</option> --}}
                                <option ng-repeat="g in statuses" ng-value="g.id" ng-selected="form.status == g.id"><% g.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                <strong><% errors.status[0] %></strong>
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
                {{-- <div class="form-group">
                    <label>Loại kho</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.type" ng-disabled="form.id">
                        <option value="">Chọn loại kho</option>
                        <option ng-repeat="t in warehouse_types" value="<% t.id %>" ng-selected="t.id == form.type"><% t.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.stockers">
                        <strong><% errors.type[0] %></strong>
                    </span>
                </div> --}}
                <div class="form-group">
                    <label>Thủ kho</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.stockers" multiple>
                        <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="arrayInclude(form.stockers, e.id)"><% e.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.stockers">
                        <strong><% errors.stockers[0] %></strong>
                    </span>
                </div>
                <!-- <div class="form-group">
                    <label>Công ty</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.company_id">
                        <option ng-repeat="c in companies" ng-value="c.id" ng-selected="form.company_id == c.id"><% c.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.company_id">
                        <strong><% errors.company_id[0] %></strong>
                    </span>
                </div> -->
                <div class="form-group">
                    <label>Số nhà kho</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" ng-model="form.num_houses" type="number" step="1">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.num_houses">
                        <strong><% errors.num_houses[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
