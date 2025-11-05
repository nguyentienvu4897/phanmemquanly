<div class="card">
    <div class="card-header">
        <h4>Thông tin mua hàng</h4>
    </div>
    <div class="card-block">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group custom-group">
                    <label class="form-label">Tên khai báo hải quan</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.customs_name}"
                           type="text" ng-model="product.customs_name">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.customs_name">
                        <strong><% errors.customs_name[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">HS Code</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.hs_code}"
                           type="text" ng-model="product.hs_code">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.hs_code">
                        <strong><% errors.hs_code[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">% VAT </label>
                    <input type="number" ng-model="product.vat_percent" class="form-control">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.vat_percent">
                        <strong><% errors.vat_percent[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Thuế nhập khẩu</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.import_tax}"
                           type="number" min="0" ng-model="product.import_tax">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.import_tax">
                        <strong><% errors.import_tax[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">SL tối thiểu nhập mua</label>
                    <div class="input-group mb-0">
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.min_buy_qty}"
                               type="number" min="0" ng-model="product.min_buy_qty">
                        <span class="input-group-addon"><% product.base_unit_name %></span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.min_buy_qty">
                        <strong><% errors.min_buy_qty[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <div class="border-checkbox-section">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="need_environment_tax"
                                   ng-model="product.need_environment_tax">
                            <label class="border-checkbox-label m-0" for="need_environment_tax">Tính thuế
                                bảo vệ môi trường</label>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.need_environment_tax">
                        <strong><% errors.need_environment_tax[0] %></strong>
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group custom-group">
                    <label class="form-label">Hệ số tính thuế bảo vệ môi trường</label>
                    <input class="form-control"
                           ng-class="{'is-invalid': errors && errors.environment_tax_coefficient}"
                           type="number" min="0" ng-model="product.environment_tax_coefficient"
                           ng-disabled="!product.need_environment_tax">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.environment_tax_coefficient">
                        <strong><% errors.environment_tax_coefficient[0] %></strong>
                    </span>
                </div>

                <div class="form-group custom-group">
                    <label class="form-label">SL tồn kho tối thiểu</label>
                    <div class="input-group mb-0">
                        <input class="form-control"
                               ng-class="{'is-invalid': errors && errors.min_stock_qty}"
                               type="number" min="0" ng-model="product.min_stock_qty">
                        <span class="input-group-addon"><% product.base_unit_name %></span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.min_stock_qty">
                        <strong><% errors.min_stock_qty[0] %></strong>
                    </span>
                </div>

                <div class="form-group custom-group">
                    <label class="form-label">SL tồn kho tối đa</label>
                    <div class="input-group mb-0">
                        <input class="form-control"
                               ng-class="{'is-invalid': errors && errors.max_stock_qty}"
                               type="number" min="0" ng-model="product.max_stock_qty">
                        <span class="input-group-addon"><% product.base_unit_name %></span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.min_stock_qty">
                        <strong><% errors.max_stock_qty[0] %></strong>
                    </span>
                </div>

                <div class="form-group custom-group">
                    <label class="form-label">Code đặt hàng</label>
                    <div class="input-group mb-0">
                        <select ng-model="product.barcode_id" class="select2 form-control">
                            <option value="" ng-selected="!product.barcode_id">Chọn code đặt
                                hàng
                            </option>
                            <option ng-repeat="s in availableBarcode(product)" ng-value="s.id"
                                    ng-selected="product.barcode_id == s.id"><% s.name %>
                            </option>
                        </select>
                        <span class="input-group-btn">
                            <button class="btn btn-white" type="button" ng-disabled="!canCreateBarcode(product)"
                                    ng-click="createPIBarcodeModal(product)">
                                <i class="fa fa-plus"></i>
                            </button>
                        </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.barcode_id">
                        <strong><% errors.barcode_id[0] %></strong>
                    </span>
                </div>

                <div class="form-group custom-group">
                    <label class="form-label">Bảo hành</label>
                    <div class="input-group">
                        <input class="form-control"
                               ng-class="{'is-invalid': errors && errors.guarantee}"
                               ng-model="product.guarantee" type="number"
                               style="width: 70%">
                        <select ng-model="product.guarantee_type"
                                class="select2 form-control"
                                ng-class="{'is-invalid': errors && errors.guarantee_type}">
                            <option></option>
                            <option value="ngay"
                                    ng-selected="product.guarantee_type == 'ngay'">Ngày
                            </option>
                            <option value="thang"
                                    ng-selected="product.guarantee_type == 'thang'">
                                Tháng
                            </option>
                            <option value="nam"
                                    ng-selected="product.guarantee_type == 'nam'">Năm
                            </option>
                        </select>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.guarantee">
                                <strong><% errors.guarantee[0] %></strong>
                            </span>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.guarantee_type">
                                <strong><% errors.guarantee_type[0] %></strong>
                            </span>
                </div>

                <div class="form-group custom-group">
                    <label class="form-label">Barcode</label>
                    <input class="form-control"
                           ng-class="{'is-invalid': errors && errors.barcode}"
                           type="text" ng-model="product.barcode">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.barcode">
                                        <strong><% errors.barcode[0] %></strong>
                                    </span>
                </div>
            </div>
        </div>
    </div>



    <div class="form-group">
        <label class="form-label"><b>Phân loại</b></label>
        <div class="row">
            <div class="col-md-3">
                Lĩnh vực <span class="text-danger">(*)</span>:
                <div class="classify-section">
                    <div class="border-checkbox-section mb-1" ng-repeat="s in scopes track by $index">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="scope<% $index %>"
                                   name="scopes[]" ng-value="s.id" ng-click="toggleScope($event)" ng-checked="arrayInclude(product.scopes, s.id)">
                            <label class="border-checkbox-label m-0" for="scope<% $index %>"><% s.name %></label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                Chương <span class="text-danger">(*)</span>:
                <div class="classify-section">
                    <div ng-repeat="s in product.scopes track by $index">
                        <div class="border-bottom mb-1"><b><% findScope(s).name %></b></div>
                        <div class="border-checkbox-section mb-1" ng-repeat="c in scopeChapters(s) track by $index">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="chapter<% $parent.$index %><% $index %>"
                                       name="chapters[]" ng-value="c.id" ng-click="toggleChapter($event)" ng-checked="arrayInclude(product.chapters, c.id)">
                                <label class="border-checkbox-ll m-0" for="chapter<% $parent.$index %><% $index %>"><% c.name %></label>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="chapterError()">
                                <strong><% chapterError()[0] %></strong>
                            </span>abe
            </div>
            <div class="col-md-3">
                Nhóm công việc:
                <div class="classify-section">
                    <div ng-repeat="s in product.chapters track by $index">
                        <div class="border-bottom mb-1"><b><% findChapter(s).name %></b></div>
                        <div class="border-checkbox-section mb-1" ng-repeat="c in chapterGroups(s) track by $index">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="group<% $parent.$index %><% $index %>"
                                       name="groups[]" ng-value="c.id" ng-click="toggleGroup($event)" ng-checked="arrayInclude(product.job_groups, c.id)">
                                <label class="border-checkbox-label m-0" for="group<% $parent.$index %><% $index %>"><% c.name %></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                Cụm công việc:
                <div class="classify-section">
                    <div ng-repeat="s in product.job_groups track by $index">
                        <div class="border-bottom mb-1"><b><% findGroup(s).name %></b></div>
                        <div class="border-checkbox-section mb-1" ng-repeat="c in groupClusters(s) track by $index">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="cluster<% $parent.$index %><% $index %>"
                                       name="clusters[]" ng-value="c.id" ng-click="toggleCluster($event)" ng-checked="arrayInclude(product.job_clusters, c.id)">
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

