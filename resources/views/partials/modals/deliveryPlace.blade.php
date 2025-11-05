<div class="modal fade" id="deliveryPlaceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content">
            <div class="modal-header">
                <h4 ng-if="!place.id" class="semi-bold">Thêm địa chỉ giao hàng</h4>
                <h4 ng-if="place.id" class="semi-bold">Cập nhật địa chỉ giao hàng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" ng-if="!data_loading.location_info">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                            <select class="select2-modal-delivery-place form-control"
                                ng-change="getProvinces(place.nation_id, place, '#delivery_province')" name="nation_id"
                                ng-class="{'is-invalid': place_errors && place_errors.nation_id}"
                                ng-model="place.nation_id">
                                <option value="" ng-selected="!place.nation_id">Chọn quốc gia</option>
                                <option ng-repeat="nation in nations" ng-value="nation.id"
                                    ng-selected="place.nation_id == nation.id">
                                    <% nation.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="place_errors && place_errors.nation_id">
                                <strong><% place_errors.nation_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tỉnh/Thành phố <span
                                    class="text-danger">(*)</span></label>
                            <select class="select2-modal-delivery-place form-control"
                                ng-change="getDistricts(place.province_id, place, '#delivery_district')" name="province_id"
                                ng-class="{'is-invalid': place_errors && place_errors.province_id}" id="delivery_province"
                                ng-model="place.province_id">
                                <option value="" ng-selected="!place.province_id">Chọn tỉnh/thành phố</option>
                                <option ng-repeat="province in provinces[place.nation_id]"
                                    ng-value="province.id"
                                    ng-selected="place.province_id == province.id">
                                    <% province.name %>
                                </option>
                                <option ng-if="data_loading.province" disabled>
                                    Đang tải...
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="place_errors && place_errors.province_id">
                                <strong><% place_errors.province_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Quận/Huyện/Thị xã <span
                                    class="text-danger">(*)</span></label>
                            <select class="select2-modal-delivery-place form-control"
                                ng-change="getWards(place.district_id, place, '#delivery_ward')" name="district_id"
                                ng-class="{'is-invalid': place_errors && place_errors.district_id}" id="delivery_district"
                                ng-model="place.district_id">
                                <option value="" ng-selected="!place.district_id">Chọn quận/huyện</option>
                                <option ng-repeat="district in districts[place.province_id]"
                                    ng-value="district.id"
                                    ng-selected="place.district_id == district.id">
                                    <% district.name %>
                                </option>
                                <option ng-if="data_loading.district" disabled>
                                    Đang tải...
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="place_errors && place_errors.district_id">
                                <strong><% place_errors.district_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Phường/Xã/Thị trấn <span
                                    class="text-danger">(*)</span></label>
                            <select class="select2-modal-delivery-place form-control" name="ward_id"
                                ng-change="getHamlets(place.ward_id, place, '#delivery_hamlet')"
                                ng-class="{'is-invalid': place_errors && place_errors.ward_id}"
                                ng-model="place.ward_id" id="delivery_ward">
                                <option value="" ng-selected="!place.ward_id">Chọn phường/xã/thị trấn</option>
                                <option ng-repeat="ward in wards[place.district_id]" ng-value="ward.id"
                                    ng-selected="place.ward_id == ward.id">
                                    <% ward.name %>
                                </option>
                                <option ng-if="data_loading.ward" disabled>
                                    Đang tải...
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="place_errors && place_errors.ward_id">
                                <strong><% place_errors.ward_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Đường phố/ Thôn/ Xóm/ Tổ</label>
                            <div class="input-group mb-0">
                                <select class="select2-modal-delivery-place form-control" name="hamlet_id"
                                    ng-class="{'is-invalid': place_errors && place_errors.hamlet_id}"
                                    ng-model="place.hamlet_id" id="delivery_hamlet">
                                    <option value="" ng-selected="!place.hamlet_id">Chọn đường phố/thôn/xóm/tổ</option>
                                    <option ng-repeat="hamlet in hamlets[place.ward_id]"
                                        ng-value="hamlet.id" ng-selected="place.hamlet_id == hamlet.id">
                                        <% hamlet.name %>
                                    </option>
                                    <option ng-if="data_loading.hamlet" disabled>
                                        Đang tải...
                                    </option>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-addon" type="button"
                                        ng-click="createHamletModal(place)" ng-disabled="!canCreateHamlet(place)"><i
                                            class="fa fa-plus"></i></button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="place_errors && place_errors.hamlet_id">
                                <strong><% place_errors.hamlet_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số nhà</label>
                            <input type="text" class="form-control"
                                ng-class="{'is-invalid': place_errors && place_errors.apartment_number}"
                                ng-model="place.apartment_number">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="place_errors && place.apartment_number">
                                <strong><% place_errors.apartment_number[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body" ng-if="data_loading.location_info">
                <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success btn-cons" ng-click="submitPlace()" ng-disabled="data_loading.place">
                    <i ng-if="!data_loading.place" class="fa fa-save"></i>
                    <i ng-if="data_loading.place" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Hủy
                </a>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
