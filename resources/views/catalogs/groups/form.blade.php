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
                <div class="form-group">
                    <label class="form-label"><b>Phân loại</b></label>
                    <div class="row">
                        <div class="col-md-3">
                            Lĩnh vực <span class="text-danger">(*)</span>:
                            <div class="classify-section">
                                <div class="border-checkbox-section mb-1" ng-repeat="s in scopes track by $index">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="scope<% $index %>"
                                            name="scopes[]" ng-value="s.id" ng-click="toggleScope($event)" ng-checked="arrayInclude(group.scopes, s.id)">
                                        <label class="border-checkbox-label m-0" for="scope<% $index %>"><% s.name %></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            Chương <span class="text-danger">(*)</span>:
                            <div class="classify-section">
                                <div ng-repeat="s in group.scopes track by $index">
                                    <div class="border-bottom mb-1"><b><% findScope(s).name %></b></div>
                                    <div class="border-checkbox-section mb-1" ng-repeat="c in scopeChapters(s) track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="chapter<% $parent.$index %><% $index %>"
                                                name="chapters[]" ng-value="c.id" ng-click="toggleChapter($event)" ng-checked="arrayInclude(group.chapters, c.id)">
                                            <label class="border-checkbox-label m-0" for="chapter<% $parent.$index %><% $index %>"><% c.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="chapterError()">
                                <strong><% chapterError()[0] %></strong>
                            </span>
                        </div>
                        <div class="col-md-3">
                            Nhóm công việc:
                            <div class="classify-section">
                                <div ng-repeat="s in group.chapters track by $index">
                                    <div class="border-bottom mb-1"><b><% findChapter(s).name %></b></div>
                                    <div class="border-checkbox-section mb-1" ng-repeat="c in chapterGroups(s) track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="group<% $parent.$index %><% $index %>"
                                                name="groups[]" ng-value="c.id" ng-click="toggleGroup($event)" ng-checked="arrayInclude(group.job_groups, c.id)">
                                            <label class="border-checkbox-label m-0" for="group<% $parent.$index %><% $index %>"><% c.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            Cụm công việc:
                            <div class="classify-section">
                                <div ng-repeat="s in group.job_groups track by $index">
                                    <div class="border-bottom mb-1"><b><% findGroup(s).name %></b></div>
                                    <div class="border-checkbox-section mb-1" ng-repeat="c in groupClusters(s) track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="cluster<% $parent.$index %><% $index %>"
                                                name="clusters[]" ng-value="c.id" ng-click="toggleCluster($event)" ng-checked="arrayInclude(group.job_clusters, c.id)">
                                            <label class="border-checkbox-label m-0" for="cluster<% $parent.$index %><% $index %>"><% c.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.classify">
                        <strong><% errors.classify[0] %></strong>
                    </span>
                </div>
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
                            <input class="border-checkbox" type="checkbox" id="can_retail" ng-model="group.can_retail">
                            <label class="border-checkbox-label m-0" for="can_retail">Có thể bán lẻ</label>
                        </div>
                    </div>
                </div>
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
                        <option value="2">Dụng cụ, cầm tay – Tem nhỏ</option>
                        <option value="3">Hóa chất, dầu mỡ - Tem to </option>
                        <option value="4">Phụ tùng</option>
                        <option value="5">Dụng cụ, cầm tay – Tem to</option>
                        <option value="6">Hóa chất, dầu mỡ - Tem nhỏ</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">% giảm giá thanh lý </label>
                    <input type="number" ng-model="group.rate_liquidation" class="form-control">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.rate_liquidation">
                        <strong><% errors.rate_liquidation[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">% VAT </label>
                    <input type="number" ng-model="group.vat_percent" class="form-control">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vat_percent">
                        <strong><% errors.vat_percent[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Số ngày tính tồn lâu </label>
                    <input type="number" min="0" step="1" ng-model="group.long_stock_days" class="form-control">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.long_stock_days">
                        <strong><% errors.long_stock_days[0] %></strong>
                    </span>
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
