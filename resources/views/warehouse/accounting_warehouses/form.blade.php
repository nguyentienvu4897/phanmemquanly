<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tên kho</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.name">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Mã kho</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code" >
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                <strong><% errors.code[0] %></strong>
                            </span>
                        </div>
                    </div>




                    {{-- <div class="col-md-3" ng-show="!form.is_import_export_direct">
                        <div class="form-group">
                            <label>Kho vật lý</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.warehouse_id" >
                                <option value="">Chọn kho vật lý</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                    <% w.full_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warehouse_id">
                                <strong><% errors.warehouse_id[0] %></strong>
                            </span>
                        </div>
                    </div> --}}

                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="nhap_xuat_thang" ng-model="form.is_import_export_direct">
                                    <label class="border-checkbox-label" for="nhap_xuat_thang">Nhập xuất thẳng</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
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
            <div class="card-block" >
                <div class="form-group" ng-show="!form.is_import_export_direct">
                    <label>Kho vật lý</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control" ng-model="form.warehouse_id" >
                        <option value="">Chọn kho vật lý</option>
                        <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                            <% w.full_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warehouse_id">
                        <strong><% errors.warehouse_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-show="!form.is_import_export_direct">
                    <label>Địa chỉ</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" ng-model="form.address">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.address">
                        <strong><% errors.address[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label>Kế toán</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.accountants" multiple>
                        <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="arrayInclude(form.accountants, e.id)"><% e.name %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.accountants">
                        <strong><% errors.accountants[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
