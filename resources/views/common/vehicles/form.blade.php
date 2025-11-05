<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Biển số xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.license_plate_id">
                                <option value="">Chọn biển số xe</option>
                                <option ng-repeat="e in licensePlates" ng-value="e.id" ng-selected="e.id == form.license_plate_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.license_plate_id">
                                <strong><% errors.license_plate_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Dòng xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.vehicle_category_id">
                                <option value="">Chọn dòng xe</option>
                                <option ng-repeat="e in categories" ng-value="e.id" ng-selected="e.id == form.vehicle_category_id">
                                    <% e.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.vehicle_category_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tải trọng</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.vehicle_payload_id">
                                <option value="">Chọn tải trọng</option>
                                <option ng-repeat="e in payloads" ng-value="e.id" ng-selected="e.id == form.vehicle_payload_id">
                                    <% e.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.vehicle_payload_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Hãng xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.vehicle_manufact_id" ng-change="changeManufact(form)">
                                <option value="">Chọn hãng xe</option>
                                <option ng-repeat="e in vehicleManufacts" ng-value="e.id" ng-selected="e.id == form.vehicle_manufact_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vehicle_manufact_id">
                                <strong><% errors.vehicle_manufact_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Phân loại xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.vehicle_brand_id">
                                <option value="">Chọn phân loại xe</option>
                                <option ng-repeat="e in availableBrands(form)" ng-value="e.id" ng-selected="e.id == form.vehicle_brand_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vehicle_brand_id">
                                <strong><% errors.vehicle_brand_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Model xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.vehicle_model_id">
                                <option value="">Chọn Model xe</option>
                                <option ng-repeat="e in availableModels(form)" ng-value="e.id" ng-selected="e.id == form.vehicle_model_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vehicle_model_id">
                                <strong><% errors.vehicle_model_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Loại nhiên liệu</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.fuel_id">
                                <option value="" ng-selected="!form.fuel_id">Chọn loại nhiên liệu</option>
                                <option ng-repeat="e in fuels" ng-value="e.id" ng-selected="e.id == form.fuel_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.fuel_id">
                                <strong><% errors.fuel_id[0] %></strong>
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
                <h4>Sở hữu xe</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <div class="border-checkbox-section">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="delivery_tax_included"
                                ng-model="form.is_tanphat">
                            <label class="border-checkbox-label m-0" for="delivery_tax_included">Tân Phát sở hữu</label>
                        </div>
                    </div>
                </div>
                <div class="form-group" ng-if="form.is_tanphat">
                    <label class="form-label">Sở hữu xe</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2-dynamic" ng-model="form.company_id" ng-change="changeCompany(form)">
                        <option value="">Chọn công ty</option>
                        <option ng-repeat="c in companies" ng-value="c.id" ng-selected="form.company_id == c.id">
                            <% c.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.company_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-if="form.is_tanphat">
                    <label class="form-label">Phòng ban</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2-dynamic" ng-model="form.department_id">
                        <option value="">Chọn phòng ban</option>
                        <option ng-repeat="d in availableDepartments(form)" ng-value="d.id" ng-selected="form.department_id == d.id">
                            <% d.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.department_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-if="!form.is_tanphat">
                    <label class="form-label">Sở hữu xe</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2-dynamic" ng-model="form.owner">
                        <option value="">Chọn chủ xe</option>
                        <option ng-repeat="supplier in suppliers" ng-value="supplier.id" ng-selected="form.owner == supplier.id">
                            <% supplier.fullname %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.owner">
                        <strong><% errors.owner[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Lái xe</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <label class="form-label">Phân loại lái xe</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2-dynamic" ng-model="form.driver_type">
                        <option value="">Chọn phân loại</option>
                        <option ng-repeat="t in driver_types" ng-selected="form.driver_type == t.id" value="<% t.id %>"><% t.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.driver_type">
                        <strong><% errors.driver_type[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-show="form.driver_type == 1">
                    <label class="form-label">Lái xe</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.drivers" multiple>
                        <option ng-repeat="d in drivers" value="<% d.id %>" ng-selected="arrayInclude(form.drivers, d.id)">
                            <% d.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.drivers[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-show="form.driver_type == 2">
                    <label class="form-label">Lái xe</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.company_drivers" multiple>
                        <option ng-repeat="d in company_drivers" value="<% d.id %>" ng-selected="arrayInclude(form.company_drivers, d.id)">
                            <% d.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.company_drivers[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
