<div class="modal fade" id="createHamlet" tabindex="-1" role="dialog" aria-hidden="true">
    <form method="POST" role="form" id="createHamletDeliveryForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới Thôn/Ấp</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Quyết Tiến"</span>
                        <input class="form-control" type="text" ng-model="hamlet.name" ng-class="{'is-invalid': hamlet_errors && hamlet_errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="hamlet_errors && hamlet_errors.name">
                                <strong><% hamlet_errors.name[0] %></strong>
                            </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                        <select class="select2-create form-control" ng-class="{'is-invalid': hamlet_errors && hamlet_errors.nation_id}"
                            ng-model="hamlet.nation_id" ng-disabled="hamlet.nation_id">
                            <option value="">Chọn quốc gia</option>
                            <option ng-repeat="nation in nations" ng-value="nation.id" ng-selected="nation.id == hamlet.nation_id">
                                <% nation.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="hamlet_errors && hamlet_errors.nation_id">
                            <strong><% hamlet_errors.nation_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tỉnh/Thành phố <span class="text-danger">(*)</span></label>
                        <select class="select2-create form-control" ng-class="{'is-invalid': hamlet_errors && hamlet_errors.province_id}"
                            ng-model="hamlet.province_id" ng-disabled="hamlet.province_id">
                            <option value="">Chọn tỉnh/thành phố</option>
                            <option ng-repeat="province in provinces[hamlet.nation_id]" ng-value="province.id" ng-selected="province.id == hamlet.province_id">
                                <% province.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="hamlet_errors && hamlet_errors.province_id">
                            <strong><% hamlet_errors.province_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></label>
                        <select class="select2-create form-control" ng-class="{'is-invalid': hamlet_errors && hamlet_errors.district_id}"
                            ng-model="hamlet.district_id" ng-disabled="hamlet.district_id">
                            <option value="">Chọn quận/huyện</option>
                            <option ng-repeat="district in districts[hamlet.province_id]" ng-value="district.id" ng-selected="district.id == hamlet.district_id">
                                <% district.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="hamlet_errors && hamlet_errors.district_id">
                            <strong><% hamlet_errors.district_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn Phường/Xã</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Đoàn Kết"</span>
                        <select class="form-control select2-create"
                                ng-class="{'is-invalid': hamlet_errors && hamlet_errors.ward}"
                                ng-model="hamlet.ward" ng-disabled="hamlet.ward">
                            <option value="">Chọn Phường/Xã</option>
                            <option ng-repeat="ward in wards[hamlet.district_id]" ng-value="ward.id" ng-selected="ward.id == hamlet.ward">
                                <% ward.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="hamlet_errors && hamlet_errors.ward">
                            <strong><% hamlet_errors.ward[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-disabled="data_loading.create_hamlet" ng-click="submitCreateHamlet()">
                        <i ng-if="!data_loading.create_hamlet" class="fa fa-save"></i>
                        <i ng-if="data_loading.create_hamlet" class="fa fa-spin fa-spinner"></i>
                        Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="data_loading.create_hamlet"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>
