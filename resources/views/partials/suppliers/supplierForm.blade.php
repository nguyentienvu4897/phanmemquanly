<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin nhà cung cấp</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="is_customer" ng-model="supplier.is_customer">
                                    <label class="border-checkbox-label m-0" for="is_customer">Là khách hàng</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

{{--                <div ng-if="can_choose_customer">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-4">--}}
{{--                            <div class="form-group">--}}
{{--                                <div class="border-checkbox-section">--}}
{{--                                    <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                        <input class="border-checkbox" type="checkbox" id="choose_customer" ng-model="choose_customer">--}}
{{--                                        <label class="border-checkbox-label m-0" for="choose_customer">Tạo từ khách hàng</label>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-4" ng-show="choose_customer">--}}
{{--                            <div class="form-group">--}}
{{--                                <select class="select2-customers form-control"--}}
{{--                                    ng-model="customer.id" ng-change="chooseCustomer()">--}}
{{--                                    <option value="">Chọn khách hàng</option>--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div ng-show="!data_loading.customer">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nhà cung cấp <span class="text-danger">(*)</span></label>
                                <span class="help">VD: "Công ty TNHH Toyota Việt Nam"</span>
                                <input class="form-control uppercase"
                                    ng-class="{'is-invalid': errors && errors.fullname}" type="text"
                                    ng-model="supplier.fullname">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.fullname">
                                    <strong><% errors.fullname[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Đối tượng <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-model="supplier.type">
                                    <option value="">Chọn đối tượng</option>
                                    <option ng-repeat="type in supplier_types" ng-value="type.id" ng-selected="type.id == supplier.type">
                                        <% type.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.type">
                                    <strong><% errors.type[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nhóm <span
                                        class="text-danger">(*)</span></label>
                                <div class="input-group mb-0">
                                    <select class="select2 form-control" name="customer_group_id[]"
                                        ng-class="{'is-invalid': errors && errors.groups}"
                                        ng-model="supplier.groups" multiple>
                                        @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                    @if (Auth::user()->can('Nhóm khách hàng'))
                                    <span class="input-group-btn">
                                        <button class="btn btn-addon" type="button" data-toggle="modal"
                                            data-target="#createCustomerGroup"><i class="fa fa-plus"></i></button>
                                    </span>
                                    @endIf
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.groups">
                                    <strong><% errors.groups[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div ng-if="!supplier.type || supplier.type == 1">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.phones">
                                    <strong><% errors.phones[0] %></strong>
                                </span>
                                <div class="row">
                                    <div class="col-md-4" ng-repeat="phone in supplier.phones track by $index">
                                        <div class="form-group">
                                            <div class="input-group mb-0">
                                                <input class="form-control telephone-input"
                                                    ng-class="{'is-invalid': errors && errors['phones.' + $index]}"
                                                    type="text" ng-model="supplier.phones[$index]">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-addon text-danger" type="button"
                                                        ng-disabled="supplier.phones.length == 1"
                                                        ng-click="supplier.removePhone($index)">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['phones.' + $index][0]">
                                                <strong><% errors['phones.' + $index][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-primary mb-2" title="Thêm số điện thoại"
                                            ng-click="supplier.addPhone()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Tên viết tắt <span class="text-danger">(*)</span></label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.short_name}" type="text"
                                        ng-model="supplier.short_name" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.short_name">
                                        <strong><% errors.short_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Mã NCC <span class="text-danger">(*)</span></label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.code}" type="text"
                                        ng-model="supplier.code" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                                </div>
                            </div>
							<div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Phụ trách mua hàng</label>
									<select class="form-control select2-dynamic" ng-model="supplier.buyer_id">
										<option value="">Chọn nhân viên</option>
										<option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == supplier.buyer_id">
											<% e.name %>
										</option>
									</select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.buyer_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <!-- <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Website</label> <span class="help">VD:
                                        "https://domain.com"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.website}"
                                        type="text" ng-model="supplier.website">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.website">
                                        <strong><% errors.website[0] %></strong>
                                    </span>
                                </div>
                            </div> -->
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Chứng minh thư</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.identity_card_number}" type="text"
                                        ng-model="supplier.identity_card_number" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.identity_card_number">
                                        <strong><% errors.identity_card_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Email</label> <span class="help">VD:
                                        "mail@domain.com"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.email}"
                                        type="text" ng-model="supplier.email">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.email">
                                        <strong><% errors.email[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Sinh nhật</label>
                                    <input class="form-control date-model date"
                                        ng-class="{'is-invalid': errors && errors.date_of_birth}" type="text"
                                        data-model="date_of_birth" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.date_of_birth">
                                        <strong><% errors.date_of_birth[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getProvinces(supplier.nation_id, supplier, '#province_id')" name="nation_id"
                                        ng-class="{'is-invalid': errors && errors.nation_id}"
                                        ng-model="supplier.nation_id">
                                        <option value="">Chọn quốc gia</option>
                                        <option ng-repeat="nation in nations" ng-value="nation.id"
                                            ng-selected="supplier.nation_id == nation.id">
                                            <% nation.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.nation_id">
                                        <strong><% errors.nation_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        Tỉnh/Thành phố
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getDistricts(supplier.province_id, supplier, '#district_id')" name="province_id"
                                        ng-class="{'is-invalid': errors && errors.province_id}" id="province_id"
                                        ng-model="supplier.province_id">
                                        <option value="">Chọn tỉnh/thành phố</option>
                                        <option ng-repeat="province in provinces[supplier.nation_id]"
                                            ng-value="province.id"
                                            ng-selected="supplier.province_id == province.id">
                                            <% province.name %>
                                        </option>
                                        <option ng-if="data_loading.province" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.province_id">
                                        <strong><% errors.province_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Quận/Huyện/Thị xã <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getWards(supplier.district_id, supplier, '#ward_id')" name="district_id"
                                        ng-class="{'is-invalid': errors && errors.district_id}" id="district_id"
                                        ng-model="supplier.district_id">
                                        <option value="">Chọn quận/huyện</option>
                                        <option ng-repeat="district in districts[supplier.province_id]"
                                            ng-value="district.id"
                                            ng-selected="supplier.district_id == district.id">
                                            <% district.name %>
                                        </option>
                                        <option ng-if="data_loading.district" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.district_id">
                                        <strong><% errors.district_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Phường/Xã/Thị trấn <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control" name="ward_id"
                                        ng-change="getHamlets(supplier.ward_id, supplier, '#hamlet_id')" id="ward_id"
                                        ng-class="{'is-invalid': errors && errors.ward_id}"
                                        ng-model="supplier.ward_id">
                                        <option value="">Chọn phường/xã/thị trấn</option>
                                        <option ng-repeat="ward in wards[supplier.district_id]" ng-value="ward.id"
                                            ng-selected="supplier.ward_id == ward.id">
                                            <% ward.name %>
                                        </option>
                                        <option ng-if="data_loading.ward" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.ward_id">
                                        <strong><% errors.ward_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Đường phố/ Thôn/ Xóm/ Tổ</label>
                                    <div class="input-group mb-0">
                                        <select class="select2-dynamic form-control" name="hamlet_id"
                                            ng-class="{'is-invalid': errors && errors.hamlet_id}"
                                            ng-model="supplier.hamlet_id" id="hamlet_id">
                                            <option value="">Chọn đường phố/thôn/xóm/tổ</option>
                                            <option ng-repeat="hamlet in hamlets[supplier.ward_id]"
                                                ng-value="hamlet.id" ng-selected="supplier.hamlet_id == hamlet.id">
                                                <% hamlet.name %>
                                            </option>
                                            <option ng-if="data_loading.hamlet" disabled>
                                                Đang tải...
                                            </option>
                                        </select>
                                        <span class="input-group-btn">
                                            <button class="btn btn-addon" type="button"
                                                ng-click="createHamletModal(supplier)" ng-disabled="!canCreateHamlet(supplier)"><i
                                                    class="fa fa-plus"></i></button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.hamlet_id">
                                        <strong><% errors.hamlet_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số nhà</label>
                                    <input type="text" class="form-control"
                                        ng-class="{'is-invalid': errors && errors.apartment_number}"
                                        ng-model="supplier.apartment_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.apartment_number">
                                        <strong><% errors.apartment_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số tài khoản cá nhân</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.account_number}" type="text"
                                        ng-model="supplier.account_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.account_number">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Chủ tài khoản</label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.account_name}" type="text"
                                        ng-model="supplier.account_name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.account_name">
                                        <strong><% errors.account_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Ngân hàng</label> <span class="help">VD: "Ngân hàng
                                        TMCP Ngoại thương Việt Nam"</span>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.bank_name}" type="text"
                                        ng-model="supplier.bank_name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.bank_name">
                                        <strong><% errors.bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố</label>
                                    <select class="select2-dynamic form-control"
                                        ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                        ng-model="supplier.bank_province_id">
                                        <option value="" ng-selected="!supplier.bank_province_id">Chọn tỉnh/thành
                                            phố</option>
                                        <option ng-repeat="province in provinces[supplier.nation_id]" ng-value="province.id"
                                            ng-selected="supplier.bank_province_id == province.id">
                                            <% province.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.bank_province_id">
                                        <strong><% errors.bank_province_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Chi nhánh</label> <span class="help">VD: "Cầu
                                        Giấy"</span>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.bank_branch}" type="text"
                                        ng-model="supplier.bank_branch">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.bank_branch">
                                        <strong><% errors.bank_branch[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div ng-if="supplier.type == 2">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Tên viết tắt <span class="text-danger">(*)</span></label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.short_name}" type="text"
                                        ng-model="supplier.short_name" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.short_name">
                                        <strong><% errors.short_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Mã NCC <span class="text-danger">(*)</span></label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.code}" type="text"
                                        ng-model="supplier.code" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Mã số thuế <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.tax_code}"
                                        type="text" ng-model="supplier.tax_code" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.tax_code">
                                        <strong><% errors.tax_code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Email</label> <span class="help">VD:
                                        "mail@domain.com"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.email}"
                                        type="text" ng-model="supplier.email">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.email">
                                        <strong><% errors.email[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại bàn</label>
                                    <input class="form-control telephone-input"
                                        ng-class="{'is-invalid': errors && errors.mobile}" type="text"
                                        ng-model="supplier.mobile">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.mobile">
                                        <strong><% errors.mobile[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Fax</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.fax}"
                                        type="text" ng-model="supplier.fax">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.fax">
                                        <strong><% errors.fax[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Người đại diện <span
                                        class="text-danger">(*)</span></label>
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="text-center v-align-middle">Tên người đại diện</th>
                                            <th class="text-center v-align-middle">Chức vụ</th>
                                            <th class="text-center v-align-middle">
                                                <button class="btn btn-link text-success p-0" type="button"
                                                    ng-click="supplier.addDeputy()">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="deputy in supplier.deputies track by $index">
                                            <td>
                                                <input class="form-control uppercase"
                                                    ng-class="{'is-invalid': errors && errors['deputies.' + $index + '.name']}"
                                                    type="text" ng-model="deputy.name">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['deputies.' + $index + '.name']">
                                                    <strong><% errors['deputies.' + $index + '.name'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control"
                                                    ng-class="{'is-invalid': errors && errors['deputies.' + $index + '.role']}"
                                                    type="text" ng-model="deputy.role">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['deputies.' + $index + '.role']">
                                                    <strong><% errors['deputies.' + $index + '.role'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-link text-danger" type="button"
                                                    ng-click="supplier.removeDeputy($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!supplier.deputies || !supplier.deputies.length">
                                            <td class="p-2" colspan="3">Chưa có dữ liệu</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.deputies">
                                    <strong><% errors.deputies[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số tài khoản công ty</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.account_number}" type="text"
                                        ng-model="supplier.account_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.account_number">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Chủ tài khoản</label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.account_name}" type="text"
                                        ng-model="supplier.account_name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.account_name">
                                        <strong><% errors.account_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Ngân hàng</label> <span class="help">VD: "Ngân hàng
                                        TMCP Ngoại thương Việt Nam"</span>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.bank_name}" type="text"
                                        ng-model="supplier.bank_name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.bank_name">
                                        <strong><% errors.bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố</label>
                                    <select class="select2-dynamic form-control"
                                        ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                        ng-model="supplier.bank_province_id">
                                        <option value="" ng-selected="!supplier.bank_province_id">Chọn tỉnh/thành
                                            phố</option>
                                        <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                            ng-selected="supplier.bank_province_id == province.id">
                                            <% province.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.bank_province_id">
                                        <strong><% errors.bank_province_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Chi nhánh</label> <span class="help">VD: "Cầu
                                        Giấy"</span>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.bank_branch}" type="text"
                                        ng-model="supplier.bank_branch">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.bank_branch">
                                        <strong><% errors.bank_branch[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label d-block">Địa chỉ xuất hóa đơn <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.invoice_export_address}"
                                        type="text" ng-model="supplier.invoice_export_address">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.invoice_export_address">
                                        <strong><% errors.invoice_export_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
							<div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label d-block">Phụ trách mua hàng</label>
									<select class="form-control select2-dynamic" ng-model="supplier.buyer_id">
										<option value="">Chọn nhân viên</option>
										<option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == supplier.buyer_id">
											<% e.name %>
										</option>
									</select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.buyer_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Website</label> <span class="help">VD:
                                        "https://domain.com"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.website}"
                                        type="text" ng-model="supplier.website">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.website">
                                        <strong><% errors.website[0] %></strong>
                                    </span>
                                </div>
                            </div> -->
                        </div>
                        <hr>
                        <label class="form-label"><b>Địa chỉ công ty</b></label>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getProvinces(supplier.nation_id, supplier, '#province_id')" name="nation_id"
                                        ng-class="{'is-invalid': errors && errors.nation_id}"
                                        ng-model="supplier.nation_id">
                                        <option value="">Chọn quốc gia</option>
                                        <option ng-repeat="nation in nations" ng-value="nation.id"
                                            ng-selected="supplier.nation_id == nation.id">
                                            <% nation.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.nation_id">
                                        <strong><% errors.nation_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getDistricts(supplier.province_id, supplier, '#district_id')" name="province_id"
                                        ng-class="{'is-invalid': errors && errors.province_id}" id="province_id"
                                        ng-model="supplier.province_id">
                                        <option value="">Chọn tỉnh/thành phố</option>
                                        <option ng-repeat="province in provinces[supplier.nation_id]"
                                            ng-value="province.id"
                                            ng-selected="supplier.province_id == province.id">
                                            <% province.name %>
                                        </option>
                                        <option ng-if="data_loading.province" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.province_id">
                                        <strong><% errors.province_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Quận/Huyện/Thị xã <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getWards(supplier.district_id, supplier, '#ward_id')" name="district_id"
                                        ng-class="{'is-invalid': errors && errors.district_id}" id="district_id"
                                        ng-model="supplier.district_id">
                                        <option value="">Chọn quận/huyện</option>
                                        <option ng-repeat="district in districts[supplier.province_id]"
                                            ng-value="district.id"
                                            ng-selected="supplier.district_id == district.id">
                                            <% district.name %>
                                        </option>
                                        <option ng-if="data_loading.district" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.district_id">
                                        <strong><% errors.district_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Phường/Xã/Thị trấn <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control" name="ward_id"
                                        ng-change="getHamlets(supplier.ward_id, supplier, '#hamlet_id')"
                                        ng-class="{'is-invalid': errors && errors.ward_id}"
                                        ng-model="supplier.ward_id" id="ward_id">
                                        <option value="">Chọn phường/xã/thị trấn</option>
                                        <option ng-repeat="ward in wards[supplier.district_id]" ng-value="ward.id"
                                            ng-selected="supplier.ward_id == ward.id">
                                            <% ward.name %>
                                        </option>
                                        <option ng-if="data_loading.ward" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.ward_id">
                                        <strong><% errors.ward_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Đường phố/ Thôn/ Xóm/ Tổ</label>
                                    <div class="input-group mb-0">
                                        <select class="select2-dynamic form-control" name="hamlet_id"
                                            ng-class="{'is-invalid': errors && errors.hamlet_id}"
                                            ng-model="supplier.hamlet_id" id="hamlet_id">
                                            <option value="">Chọn đường phố/thôn/xóm/tổ</option>
                                            <option ng-repeat="hamlet in hamlets[supplier.ward_id]"
                                                ng-value="hamlet.id" ng-selected="supplier.hamlet_id == hamlet.id">
                                                <% hamlet.name %>
                                            </option>
                                            <option ng-if="data_loading.hamlet" disabled>
                                                Đang tải...
                                            </option>
                                        </select>
                                        <span class="input-group-btn">
                                            <button class="btn btn-addon" type="button"
                                                ng-click="createHamletModal(supplier)" ng-disabled="!canCreateHamlet(supplier)"><i
                                                    class="fa fa-plus"></i></button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.hamlet_id">
                                        <strong><% errors.hamlet_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số nhà</label>
                                    <input type="text" class="form-control"
                                        ng-class="{'is-invalid': errors && errors.apartment_number}"
                                        ng-model="supplier.apartment_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.apartment_number">
                                        <strong><% errors.apartment_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div ng-if="supplier.type == 3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Tên viết tắt <span class="text-danger">(*)</span></label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.short_name}" type="text"
                                        ng-model="supplier.short_name" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.short_name">
                                        <strong><% errors.short_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label d-block">Mã NCC <span class="text-danger">(*)</span></label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors.code}" type="text"
                                        ng-model="supplier.code" />
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.code">
                                        <strong><% errors.code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Email</label> <span class="help">VD:
                                        "mail@domain.com"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.email}"
                                        type="text" ng-model="supplier.email">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.email">
                                        <strong><% errors.email[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại bàn</label>
                                    <input class="form-control telephone-input"
                                        ng-class="{'is-invalid': errors && errors.mobile}" type="text"
                                        ng-model="supplier.mobile">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.mobile">
                                        <strong><% errors.mobile[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Fax</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.fax}"
                                        type="text" ng-model="supplier.fax">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.fax">
                                        <strong><% errors.fax[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label d-block">Địa chỉ <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors.address_text}"
                                        type="text" ng-model="supplier.address_text">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.address_text">
                                        <strong><% errors.address_text[0] %></strong>
                                    </span>
                                </div>
                            </div>
							<div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label d-block">Phụ trách mua hàng</label>
									<select class="form-control select2-dynamic" ng-model="supplier.buyer_id">
										<option value="">Chọn nhân viên</option>
										<option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == supplier.buyer_id">
											<% e.name %>
										</option>
									</select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.buyer_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Website</label> <span class="help">VD:
                                        "https://domain.com"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.website}"
                                        type="text" ng-model="supplier.website">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.website">
                                        <strong><% errors.website[0] %></strong>
                                    </span>
                                </div>
                            </div> -->
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Người đại diện <span
                                        class="text-danger">(*)</span></label>
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="text-center v-align-middle">Tên người đại diện</th>
                                            <th class="text-center v-align-middle">Chức vụ</th>
                                            <th class="text-center v-align-middle">
                                                <button class="btn btn-link text-success p-0" type="button"
                                                    ng-click="supplier.addDeputy()">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="deputy in supplier.deputies track by $index">
                                            <td>
                                                <input class="form-control uppercase"
                                                    ng-class="{'is-invalid': errors && errors['deputies.' + $index + '.name']}"
                                                    type="text" ng-model="deputy.name">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['deputies.' + $index + '.name']">
                                                    <strong><% errors['deputies.' + $index + '.name'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control"
                                                    ng-class="{'is-invalid': errors && errors['deputies.' + $index + '.role']}"
                                                    type="text" ng-model="deputy.role">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['deputies.' + $index + '.role']">
                                                    <strong><% errors['deputies.' + $index + '.role'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-link text-danger" type="button"
                                                    ng-click="supplier.removeDeputy($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!supplier.deputies || !supplier.deputies.length">
                                            <td class="p-2" colspan="3">Chưa có dữ liệu</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.deputies">
                                    <strong><% errors.deputies[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <hr>

                        <label>Ngân hàng</label>
                        <span class="text-danger">(*)</span>
                        <div class="border p-2 my-2" ng-repeat="bank in supplier.main_banks">
                            <div class="d-flex">
                                <label class="form-label mr-auto mb-0"><b>Ngân hàng <% $index + 1 %></b></label>
                                <button class="btn btn-link text-danger" ng-if="supplier.main_banks.length > 1"
                                    ng-click="supplier.removeMainBank($index)"><i class="fa fa-times"></i></button>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Số tài khoản</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.account_number']}"
                                            type="text" ng-model="bank.account_number">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.account_number']">
                                            <strong><% errors['main_banks.' + $index + '.account_number'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Chủ tài khoản</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control uppercase"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.account_name']}"
                                            type="text" ng-model="bank.account_name">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.account_name']">
                                            <strong><% errors['main_banks.' + $index + '.account_name'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Ngân hàng</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control uppercase"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.bank_name']}"
                                            type="text" ng-model="bank.bank_name">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.bank_name']">
                                            <strong><% errors['main_banks.' + $index + '.bank_name'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Địa chỉ</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.address']}"
                                            type="text" ng-model="bank.address">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.address']">
                                            <strong><% errors['main_banks.' + $index + '.address'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Swift Code</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.swift_code']}"
                                            type="text" ng-model="bank.swift_code">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.swift_code']">
                                            <strong><% errors['main_banks.' + $index + '.swift_code'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">BIC Code</label>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.bic_code']}"
                                            type="text" ng-model="bank.bic_code">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.bic_code']">
                                            <strong><% errors['main_banks.' + $index + '.bic_code'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">IBAN Number</label>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['main_banks.' + $index + '.iban']}"
                                            type="text" ng-model="bank.iban">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['main_banks.' + $index + '.iban']">
                                            <strong><% errors['main_banks.' + $index + '.iban'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors.main_banks">
                            <strong><% errors.main_banks[0] %></strong>
                        </span>
                        <a class="my-1 d-block" href="javascript:void(0)" ng-click="supplier.addMainBank()">
                            <i class="fa fa-plus"></i> Thêm ngân hàng
                        </a>

                        <hr>

                        <label>Ngân hàng trung gian</label>
                        <div class="border p-2 my-2" ng-repeat="bank in supplier.middle_banks">
                            <div class="d-flex">
                                <label class="form-label mr-auto mb-0"><b>Ngân hàng <% $index + 1 %></b></label>
                                <button class="btn btn-link text-danger" ng-click="supplier.removeMiddleBank($index)">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Số tài khoản</label>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.account_number']}"
                                            type="text" ng-model="bank.account_number">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['middle_banks.' + $index + '.account_number'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Chủ tài khoản</label>
                                        <input class="form-control uppercase"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.account_name']}"
                                            type="text" ng-model="bank.account_name">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['middle_banks.' + $index + '.account_name'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Ngân hàng</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control uppercase"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.bank_name']}"
                                            type="text" ng-model="bank.bank_name">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['middle_banks.' + $index + '.bank_name']">
                                            <strong><% errors['middle_banks.' + $index + '.bank_name'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Địa chỉ</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.address']}"
                                            type="text" ng-model="bank.address">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['middle_banks.' + $index + '.address']">
                                            <strong><% errors['middle_banks.' + $index + '.address'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Swift Code</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.swift_code']}"
                                            type="text" ng-model="bank.swift_code">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['middle_banks.' + $index + '.swift_code']">
                                            <strong><% errors['middle_banks.' + $index + '.swift_code'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">BIC Code</label>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.bic_code']}"
                                            type="text" ng-model="bank.bic_code">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['middle_banks.' + $index + '.bic_code']">
                                            <strong><% errors['middle_banks.' + $index + '.bic_code'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">IBAN Number</label>
                                        <input class="form-control"
                                            ng-class="{'is-invalid': errors && errors['middle_banks.' + $index + '.iban']}"
                                            type="text" ng-model="bank.iban">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['middle_banks.' + $index + '.iban']">
                                            <strong><% errors['middle_banks.' + $index + '.iban'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a class="my-1 d-block" href="javascript:void(0)" ng-click="supplier.addMiddleBank()">
                            <i class="fa fa-plus"></i> Thêm ngân hàng trung gian
                        </a>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <textarea class="form-control" rows="5" ng-model="supplier.note"></textarea>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                    <strong><% errors.note[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="supplier.type == 2 || supplier.type == 3">
            <div class="card-header">
                <h4>Người liên hệ <span class="text-danger">(*)</span></h4>
            </div>

            <div class="card-block">
                <div ng-if="!supplier.contacts || !supplier.contacts.length" class="mb-2">
                    Chưa có người liên hệ
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.contacts">
                    <strong><% errors.contacts[0] %></strong>
                </span>
                <div ng-if="supplier.contacts && supplier.contacts.length">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">Tên</th>
                                <th class="text-center v-align-middle">Số điện thoại</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="contact in supplier.contacts track by $index">
                                <td>
                                    <% contact.fullname %>
                                </td>
                                <td>
                                    <% contact.phones.join(", ") %>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="border p-2 my-2" ng-repeat="contact in supplier.contacts">
                        <div class="d-flex">
                            <label class="form-label mr-auto mb-0"><b>Người liên hệ <% $index + 1 %></b></label>
                            <button class="btn btn-link text-danger" ng-if="supplier.contacts.length > 1"
                                ng-click="supplier.removeContact($index)"><i class="fa fa-times"></i></button>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Họ tên <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.fullname']}"
                                        type="text" ng-model="contact.fullname">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.fullname']">
                                        <strong><% errors['contacts.' + $index + '.fullname'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">CMT</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.identity_card_number']}"
                                        type="text" ng-model="contact.identity_card_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.identity_card_number']">
                                        <strong><% errors['contacts.' + $index + '.identity_card_number'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.email']}"
                                        type="text" ng-model="contact.email">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.email']">
                                        <strong><% errors['contacts.' + $index + '.email'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Chức vụ <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.role']}"
                                        type="text" ng-model="contact.role">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.role']">
                                        <strong><% errors['contacts.' + $index + '.role'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Sinh nhật</label>
                                    <input class="form-control date-model date"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.date_of_birth']}"
                                        type="text" data-model="contacts.<% $index %>.date_of_birth">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.date_of_birth']">
                                        <strong><% errors['contacts.' + $index + '.date_of_birth'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['contacts.' + $index + '.phones']">
                            <strong><% errors['contacts.' + $index + '.phones'][0] %></strong>
                        </span>
                        <div class="row">
                            <div class="col-md-4" ng-repeat="phone in contact.phones track by $index">
                                <div class="form-group">
                                    <div class="input-group mb-0">
                                        <input class="form-control telephone-input"
                                            ng-class="{'is-invalid': errors && errors['contacts.' + $parent.$index + '.phones.' + $index]}"
                                            type="text" ng-model="contact.phones[$index]">
                                        <span class="input-group-btn">
                                            <button class="btn btn-addon text-danger" type="button"
                                                ng-click="removePhone(contact, $index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['contacts.' + $parent.$index + '.phones.' + $index][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-primary mb-2" title="Thêm số điện thoại"
                                    ng-click="addPhone(contact)">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row" ng-if="supplier.type == 2">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số tài khoản cá nhân</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.account_number']}"
                                        type="text" ng-model="contact.account_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.account_number']">
                                        <strong><% errors['contacts.' + $index + '.account_number'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Chủ tài khoản</label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.account_name']}"
                                        type="text" ng-model="contact.account_name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.account_name']">
                                        <strong><% errors['contacts.' + $index + '.account_name'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Ngân hàng</label>
                                    <input class="form-control uppercase"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.bank_name']}"
                                        type="text" ng-model="contact.bank_name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.bank_name']">
                                        <strong><% errors['contacts.' + $index + '.bank_name'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="supplier.type == 2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố</label>
                                    <select class="select2-dynamic form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.bank_province_id']}"
                                        ng-model="contact.bank_province_id">
                                        <option value="" ng-selected="!contact.bank_province_id">Chọn tỉnh/thành
                                            phố</option>
                                        <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                            ng-selected="contact.bank_province_id == province.id">
                                            <% province.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.bank_province_id']">
                                        <strong><% errors['contacts.' + $index + '.bank_province_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Chi nhánh</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.bank_branch']}"
                                        type="text" ng-model="contact.bank_branch">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.bank_branch']">
                                        <strong><% errors['contacts.' + $index + '.bank_branch'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary btn-sm my-1" type="button" ng-click="supplier.addContact()">
                    <i class="fa fa-plus"></i> Thêm người liên hệ
                </button>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
@include('partials.suppliers.createHamletModal.modal')
@include('partials.modals.deliveryPlace')
<div ng-if="data_loading.customer" ng-cloak>
    @include('partials.loading')
</div>
<script>
	var table;
</script>
